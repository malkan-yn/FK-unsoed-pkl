<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Building;
use App\Models\Room;
use App\Models\RoomSlotReservation;
use App\Models\TimeSlot;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected BookingService $bookingService
    ) {
    }

    public function index(Request $request): View
    {
        $this->bookingService->completePastBookings();

        $user = $request->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        return $this->userDashboard($user->id);
    }

    protected function adminDashboard(): View
    {
        $today = now()->toDateString();
        $currentTime = now()->format('H:i:s');

        $stats = [
            'total_rooms' => Room::count(),
            'active_rooms' => Room::where('status', Room::STATUS_ACTIVE)->count(),
            'total_buildings' => Building::count(),
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'approved_bookings' => Booking::where('status', Booking::STATUS_APPROVED)->count(),
            'rejected_bookings' => Booking::where('status', Booking::STATUS_REJECTED)->count(),
        ];

        $activeSlotIds = TimeSlot::where('start_time', '<=', $currentTime)
            ->where('end_time', '>', $currentTime)
            ->pluck('id');

        $roomsInUse = RoomSlotReservation::with(['room.building', 'booking.user', 'timeSlot'])
            ->whereDate('booking_date', $today)
            ->whereIn('time_slot_id', $activeSlotIds)
            ->whereHas('booking', fn ($q) => $q->where('status', Booking::STATUS_APPROVED))
            ->get();

        $roomUsageStats = Booking::query()
            ->select('room_id', DB::raw('COUNT(*) as total_bookings'))
            ->whereIn('status', [Booking::STATUS_APPROVED, Booking::STATUS_COMPLETED])
            ->groupBy('room_id')
            ->with('room.building')
            ->orderByDesc('total_bookings')
            ->limit(6)
            ->get();

        $recentBookings = Booking::with(['user', 'room.building', 'timeSlots'])
            ->latest()
            ->limit(8)
            ->get();

        $pendingQueue = Booking::with(['user', 'room.building', 'timeSlots'])
            ->where('status', Booking::STATUS_PENDING)
            ->orderBy('booking_date')
            ->limit(6)
            ->get();

        // 7-day central calendar strip for Admin workspace
        $weekStart = now()->startOfDay();
        $weekEnd = now()->addDays(6)->endOfDay();
        $weeklyBookings = Booking::with(['user', 'room.building', 'timeSlots'])
            ->whereBetween('booking_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED])
            ->orderBy('booking_date')
            ->get()
            ->groupBy(fn (Booking $b) => $b->booking_date->toDateString());

        $upcomingBookings = Booking::with(['user', 'room.building', 'timeSlots'])
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED])
            ->whereDate('booking_date', '>=', $today)
            ->orderBy('booking_date')
            ->limit(10)
            ->get();

        $totalSlotsPossibleToday = max(1, $stats['active_rooms'] * max(1, TimeSlot::active()->count()));
        $reservedTodayCount = RoomSlotReservation::whereDate('booking_date', $today)->count();
        $todayOccupancyPercent = min(100, round(($reservedTodayCount / $totalSlotsPossibleToday) * 100));

        return view('dashboard.admin', compact(
            'stats',
            'roomsInUse',
            'roomUsageStats',
            'recentBookings',
            'pendingQueue',
            'weeklyBookings',
            'upcomingBookings',
            'todayOccupancyPercent',
            'reservedTodayCount'
        ));
    }

    protected function userDashboard(int $userId): View
    {
        $today = now()->toDateString();

        $stats = [
            'total' => Booking::where('user_id', $userId)->count(),
            'pending' => Booking::where('user_id', $userId)->where('status', Booking::STATUS_PENDING)->count(),
            'approved' => Booking::where('user_id', $userId)->where('status', Booking::STATUS_APPROVED)->count(),
            'rejected' => Booking::where('user_id', $userId)->where('status', Booking::STATUS_REJECTED)->count(),
        ];

        $upcomingBookings = Booking::with(['room.building', 'timeSlots'])
            ->where('user_id', $userId)
            ->whereIn('status', [Booking::STATUS_PENDING, Booking::STATUS_APPROVED])
            ->whereDate('booking_date', '>=', $today)
            ->orderBy('booking_date')
            ->limit(6)
            ->get();

        $recentBookings = Booking::with(['room.building', 'timeSlots'])
            ->where('user_id', $userId)
            ->latest()
            ->limit(6)
            ->get();

        $buildings = Building::active()->orderBy('name')->get();
        $featuredRooms = Room::with(['building', 'facilities'])
            ->where('status', Room::STATUS_ACTIVE)
            ->whereHas('building', fn ($q) => $q->where('is_active', true))
            ->orderByDesc('capacity')
            ->limit(4)
            ->get();
        $timeSlots = TimeSlot::active()->ordered()->get();
        $todayReservations = RoomSlotReservation::whereDate('booking_date', $today)->get()->groupBy('room_id');
        $roomTypes = Room::ROOM_TYPES;

        return view('dashboard.user', compact(
            'stats',
            'upcomingBookings',
            'recentBookings',
            'buildings',
            'featuredRooms',
            'timeSlots',
            'todayReservations',
            'roomTypes'
        ));
    }
}
