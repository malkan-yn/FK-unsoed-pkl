<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Building;
use App\Models\Room;
use App\Models\RoomUnavailability;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $viewMode = in_array($request->input('view'), ['month', 'week'], true)
            ? $request->input('view')
            : 'month';

        $referenceDate = $request->filled('date')
            ? Carbon::parse($request->input('date'))
            : now();

        $buildingId = $request->input('building_id');
        $roomId = $request->input('room_id');
        $statusFilter = $request->input('status');

        if ($viewMode === 'week') {
            $periodStart = $referenceDate->copy()->startOfWeek(Carbon::MONDAY);
            $periodEnd = $referenceDate->copy()->endOfWeek(Carbon::SUNDAY);
            $prevDate = $periodStart->copy()->subWeek()->toDateString();
            $nextDate = $periodStart->copy()->addWeek()->toDateString();
        } else {
            $monthStart = $referenceDate->copy()->startOfMonth();
            $monthEnd = $referenceDate->copy()->endOfMonth();
            $periodStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
            $periodEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);
            $prevDate = $monthStart->copy()->subMonth()->toDateString();
            $nextDate = $monthStart->copy()->addMonth()->toDateString();
        }

        $bookings = Booking::query()
            ->with(['room.building', 'timeSlots', 'user'])
            ->whereBetween('booking_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->when($statusFilter, fn ($q) => $q->where('status', $statusFilter), function ($q) {
                $q->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED, Booking::STATUS_COMPLETED]);
            })
            ->when($roomId, fn ($q) => $q->where('room_id', $roomId))
            ->when($buildingId, fn ($q) => $q->whereHas('room', fn ($r) => $r->where('building_id', $buildingId)))
            ->orderBy('booking_date')
            ->get();

        $unavailabilities = RoomUnavailability::query()
            ->with('room.building')
            ->whereDate('start_date', '<=', $periodEnd->toDateString())
            ->whereDate('end_date', '>=', $periodStart->toDateString())
            ->when($roomId, fn ($q) => $q->where('room_id', $roomId))
            ->when($buildingId, fn ($q) => $q->whereHas('room', fn ($r) => $r->where('building_id', $buildingId)))
            ->get();

        $isAdmin = $request->user()->isAdmin();
        $currentUserId = $request->user()->id;

        $eventsByDate = [];
        $activeSlotsTotal = TimeSlot::active()->count();

        $cursor = $periodStart->copy();
        while ($cursor->lessThanOrEqualTo($periodEnd)) {
            $dateKey = $cursor->toDateString();
            $dayBookings = $bookings->filter(fn (Booking $b) => $b->booking_date->toDateString() === $dateKey);
            $dayBlocks = $unavailabilities->filter(
                fn (RoomUnavailability $u) => $u->start_date->toDateString() <= $dateKey && $u->end_date->toDateString() >= $dateKey
            );

            $mappedBookings = $dayBookings->map(function (Booking $b) use ($isAdmin, $currentUserId) {
                $canViewSensitive = $isAdmin || $b->user_id === $currentUserId;

                return [
                    'id' => $b->id,
                    'booking_code' => $b->booking_code,
                    'status' => $b->status,
                    'status_label' => $b->statusLabel(),
                    'room_name' => $b->room?->name ?? '-',
                    'room_code' => $b->room?->code ?? '-',
                    'building_name' => $b->room?->building?->name ?? '-',
                    'slots' => $b->timeSlots->map(fn ($s) => $s->name . ' (' . $s->formattedRange() . ')')->values()->all(),
                    'activity_name' => $canViewSensitive ? $b->activity_name : 'Ruangan Terpakai (' . $b->statusLabel() . ')',
                    'requester' => $canViewSensitive ? ($b->user?->name ?? '-') : 'Terbatas (Privasi Pemohon)',
                    'unit' => $canViewSensitive ? ($b->user?->unit ?? '-') : '-',
                    'can_open' => $canViewSensitive,
                    'url' => $canViewSensitive ? ($isAdmin ? route('admin.bookings.show', $b) : route('bookings.show', $b)) : null,
                ];
            })->values()->all();

            $mappedBlocks = $dayBlocks->map(fn (RoomUnavailability $u) => [
                'id' => $u->id,
                'room_name' => $u->room?->name ?? '-',
                'type_label' => $u->typeLabel(),
                'reason' => $u->reason,
                'time' => $u->isFullDay()
                    ? 'Seharian'
                    : substr((string) $u->start_time, 0, 5) . '–' . substr((string) $u->end_time, 0, 5),
            ])->values()->all();

            $eventsByDate[$dateKey] = [
                'date' => $dateKey,
                'bookings' => $mappedBookings,
                'blocks' => $mappedBlocks,
            ];

            $cursor->addDay();
        }

        $buildings = Building::active()->orderBy('name')->get();
        $rooms = Room::with('building')->orderBy('building_id')->orderBy('code')->get();
        $statuses = Booking::STATUSES;

        return view('calendar.index', compact(
            'viewMode',
            'referenceDate',
            'periodStart',
            'periodEnd',
            'prevDate',
            'nextDate',
            'eventsByDate',
            'buildings',
            'rooms',
            'statuses',
            'activeSlotsTotal'
        ));
    }
}
