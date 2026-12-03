<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Building;
use App\Models\Room;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(
        protected BookingService $bookingService,
        protected AvailabilityService $availabilityService,
        protected SettingService $settings
    ) {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Booking::class);

        $user = $request->user();
        $status = $request->input('status');
        $search = trim((string) $request->input('search'));

        $bookings = Booking::query()
            ->with(['room.building', 'timeSlots', 'approver'])
            ->where('user_id', $user->id)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('booking_code', 'like', "%{$search}%")
                        ->orWhere('activity_name', 'like', "%{$search}%")
                        ->orWhereHas('room', fn ($r) => $r->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('bookings.index', [
            'bookings' => $bookings,
            'statuses' => Booking::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', Booking::class);

        $buildings = Building::active()->orderBy('name')->get();
        $rooms = Room::with('building')
            ->where('status', Room::STATUS_ACTIVE)
            ->whereHas('building', fn ($q) => $q->where('is_active', true))
            ->orderBy('building_id')
            ->orderBy('name')
            ->get();

        $selectedRoomId = $request->input('room_id', $rooms->first()?->id);
        $selectedDate = $request->input('date', now()->toDateString());
        $preselectedSlots = array_values(array_filter(array_map('intval', (array) $request->input('slots', []))));
        $selectedRoom = $rooms->firstWhere('id', (int) $selectedRoomId);

        $availability = $selectedRoom
            ? $this->availabilityService->getRoomAvailabilityForDate($selectedRoom, $selectedDate, $request->user())
            : null;

        $policy = [
            'max_slots' => $this->settings->maxSlotsPerBooking(),
            'min_date' => now()->addDays($this->settings->minBookingDaysAhead())->toDateString(),
            'max_date' => now()->addDays($this->settings->maxBookingDaysAhead())->toDateString(),
        ];

        return view('bookings.create', compact(
            'buildings',
            'rooms',
            'selectedRoomId',
            'selectedDate',
            'preselectedSlots',
            'availability',
            'policy'
        ));
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $booking = $this->bookingService->createBooking($request->user(), $request->validated());

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', "Pengajuan booking {$booking->booking_code} berhasil dikirim dan slot telah ditahan menunggu persetujuan Admin.");
    }

    public function show(Booking $booking): View
    {
        $this->authorize('view', $booking);

        $booking->load(['user', 'room.building', 'room.facilities', 'timeSlots', 'approver', 'logs.user', 'reservations']);

        return view('bookings.show', compact('booking'));
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('cancel', $booking);

        $validated = $request->validate([
            'cancellation_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $this->bookingService->cancelBooking(
            $booking,
            $request->user(),
            $validated['cancellation_reason'] ?? null
        );

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', "Booking {$booking->booking_code} berhasil dibatalkan dan slot waktu telah dilepaskan.");
    }
}
