<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoomUnavailabilityRequest;
use App\Models\Room;
use App\Models\RoomUnavailability;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomUnavailabilityController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', RoomUnavailability::class);

        $roomId = $request->input('room_id');
        $type = $request->input('type');

        $unavailabilities = RoomUnavailability::query()
            ->with(['room.building', 'creator'])
            ->when($roomId, fn ($q) => $q->where('room_id', $roomId))
            ->when($type, fn ($q) => $q->where('type', $type))
            ->orderByDesc('start_date')
            ->paginate(12)
            ->withQueryString();

        $rooms = Room::with('building')->orderBy('building_id')->orderBy('code')->get();
        $types = RoomUnavailability::TYPES;

        return view('admin.unavailabilities.index', compact('unavailabilities', 'rooms', 'types'));
    }

    public function store(RoomUnavailabilityRequest $request): RedirectResponse
    {
        $this->authorize('create', RoomUnavailability::class);

        $data = $request->validated();
        $data['start_time'] = ! empty($data['start_time']) ? $data['start_time'] . ':00' : null;
        $data['end_time'] = ! empty($data['end_time']) ? $data['end_time'] . ':00' : null;
        $data['created_by'] = $request->user()->id;

        RoomUnavailability::create($data);

        return back()->with('success', 'Jadwal maintenance / pemblokiran ruangan berhasil disimpan.');
    }

    public function update(RoomUnavailabilityRequest $request, RoomUnavailability $unavailability): RedirectResponse
    {
        $this->authorize('update', $unavailability);

        $data = $request->validated();
        $data['start_time'] = ! empty($data['start_time']) ? $data['start_time'] . ':00' : null;
        $data['end_time'] = ! empty($data['end_time']) ? $data['end_time'] . ':00' : null;

        $unavailability->update($data);

        return back()->with('success', 'Jadwal maintenance / pemblokiran berhasil diperbarui.');
    }

    public function destroy(RoomUnavailability $unavailability): RedirectResponse
    {
        $this->authorize('delete', $unavailability);

        $unavailability->delete();

        return back()->with('success', 'Jadwal pemblokiran ruangan berhasil dihapus.');
    }
}
