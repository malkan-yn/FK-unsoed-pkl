<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoomRequest;
use App\Models\Building;
use App\Models\Facility;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Room::class);

        $search = trim((string) $request->input('search'));
        $buildingId = $request->input('building_id');
        $roomType = $request->input('room_type');
        $status = $request->input('status');

        $rooms = Room::query()
            ->with(['building', 'facilities'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($buildingId, fn ($q) => $q->where('building_id', $buildingId))
            ->when($roomType, fn ($q) => $q->where('room_type', $roomType))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy('building_id')
            ->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        $buildings = Building::orderBy('name')->get();
        $roomTypes = Room::ROOM_TYPES;
        $statuses = Room::STATUSES;

        return view('admin.rooms.index', compact('rooms', 'buildings', 'roomTypes', 'statuses'));
    }

    public function create(): View
    {
        $this->authorize('create', Room::class);

        $room = new Room(['status' => Room::STATUS_ACTIVE, 'capacity' => 30]);
        $buildings = Building::orderBy('name')->get();
        $facilities = Facility::orderBy('name')->get();
        $roomTypes = Room::ROOM_TYPES;
        $statuses = Room::STATUSES;

        return view('admin.rooms.form', compact('room', 'buildings', 'facilities', 'roomTypes', 'statuses'));
    }

    public function store(RoomRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $facilityIds = $data['facilities'] ?? [];
        unset($data['facilities'], $data['remove_image']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room = Room::create($data);
        $room->facilities()->sync($this->mapFacilities($facilityIds));

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        $this->authorize('update', $room);

        $room->load('facilities');
        $buildings = Building::orderBy('name')->get();
        $facilities = Facility::orderBy('name')->get();
        $roomTypes = Room::ROOM_TYPES;
        $statuses = Room::STATUSES;

        return view('admin.rooms.form', compact('room', 'buildings', 'facilities', 'roomTypes', 'statuses'));
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        $this->authorize('update', $room);

        $data = $request->validated();
        $facilityIds = $data['facilities'] ?? [];
        $removeImage = $request->boolean('remove_image');
        unset($data['facilities'], $data['remove_image']);

        if ($request->hasFile('image')) {
            if ($room->image && Storage::disk('public')->exists($room->image)) {
                Storage::disk('public')->delete($room->image);
            }
            $data['image'] = $request->file('image')->store('rooms', 'public');
        } elseif ($removeImage && $room->image) {
            if (Storage::disk('public')->exists($room->image)) {
                Storage::disk('public')->delete($room->image);
            }
            $data['image'] = null;
        }

        $room->update($data);
        $room->facilities()->sync($this->mapFacilities($facilityIds));

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $this->authorize('delete', $room);

        if ($room->bookings()->exists()) {
            return back()->with('error', 'Ruangan tidak dapat dihapus karena memiliki riwayat booking. Ubah status menjadi Nonaktif sebagai gantinya.');
        }

        if ($room->image && Storage::disk('public')->exists($room->image)) {
            Storage::disk('public')->delete($room->image);
        }

        $room->delete();

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil dihapus.');
    }

    /**
     * @param list<int> $facilityIds
     * @return array<int, array<string, int>>
     */
    protected function mapFacilities(array $facilityIds): array
    {
        $mapped = [];
        foreach ($facilityIds as $id) {
            $mapped[(int) $id] = ['quantity' => 1];
        }

        return $mapped;
    }
}
