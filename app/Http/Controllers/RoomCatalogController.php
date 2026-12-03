<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Room;
use App\Models\RoomSlotReservation;
use App\Models\TimeSlot;
use App\Services\AvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomCatalogController extends Controller
{
    public function __construct(
        protected AvailabilityService $availabilityService
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Room::class);

        $search = trim((string) $request->input('search'));
        $buildingId = $request->input('building_id');
        $roomType = $request->input('room_type');
        $minCapacity = $request->input('min_capacity');

        $rooms = Room::query()
            ->with(['building', 'facilities'])
            ->whereHas('building', fn ($q) => $q->where('is_active', true))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($buildingId, fn ($q) => $q->where('building_id', $buildingId))
            ->when($roomType, fn ($q) => $q->where('room_type', $roomType))
            ->when($minCapacity, fn ($q) => $q->where('capacity', '>=', (int) $minCapacity))
            ->orderBy('building_id')
            ->orderBy('code')
            ->paginate(9)
            ->withQueryString();

        $buildings = Building::active()->orderBy('name')->get();
        $roomTypes = Room::ROOM_TYPES;
        $totalActiveSlots = TimeSlot::active()->count();
        $todayReservations = RoomSlotReservation::whereDate('booking_date', now()->toDateString())
            ->get()
            ->groupBy('room_id');

        return view('rooms.catalog', compact('rooms', 'buildings', 'roomTypes', 'totalActiveSlots', 'todayReservations'));
    }

    public function show(Request $request, Room $room): View
    {
        $this->authorize('view', $room);

        $room->load(['building', 'facilities', 'unavailabilities' => function ($q) {
            $q->whereDate('end_date', '>=', now()->toDateString())->orderBy('start_date');
        }]);

        $selectedDate = $request->input('date', now()->toDateString());
        $availability = $this->availabilityService->getRoomAvailabilityForDate($room, $selectedDate, $request->user());

        return view('rooms.show', compact('room', 'selectedDate', 'availability'));
    }

    public function availability(Request $request, Room $room): JsonResponse
    {
        $this->authorize('view', $room);

        $request->validate([
            'date' => ['required', 'date'],
        ]);

        $availability = $this->availabilityService->getRoomAvailabilityForDate(
            $room,
            $request->input('date'),
            $request->user()
        );

        return response()->json($availability);
    }
}
