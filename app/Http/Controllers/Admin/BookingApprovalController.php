<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RejectBookingRequest;
use App\Models\Booking;
use App\Models\Building;
use App\Models\Room;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingApprovalController extends Controller
{
    public function __construct(
        protected BookingService $bookingService
    ) {
    }

    public function index(Request $request): View
    {
        $status = $request->input('status');
        $buildingId = $request->input('building_id');
        $roomId = $request->input('room_id');
        $search = trim((string) $request->input('search'));

        $bookings = Booking::query()
            ->with(['user', 'room.building', 'timeSlots', 'approver'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($roomId, fn ($q) => $q->where('room_id', $roomId))
            ->when($buildingId, fn ($q) => $q->whereHas('room', fn ($r) => $r->where('building_id', $buildingId)))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('booking_code', 'like', "%{$search}%")
                        ->orWhere('activity_name', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'all' => Booking::count(),
            'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'approved' => Booking::where('status', Booking::STATUS_APPROVED)->count(),
            'rejected' => Booking::where('status', Booking::STATUS_REJECTED)->count(),
            'cancelled' => Booking::where('status', Booking::STATUS_CANCELLED)->count(),
            'completed' => Booking::where('status', Booking::STATUS_COMPLETED)->count(),
        ];

        $buildings = Building::orderBy('name')->get();
        $rooms = Room::orderBy('code')->get();
        $statuses = Booking::STATUSES;

        return view('admin.bookings.index', compact(
            'bookings',
            'counts',
            'buildings',
            'rooms',
            'statuses'
        ));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'room.building', 'room.facilities', 'timeSlots', 'approver', 'logs.user', 'reservations']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Request $request, Booking $booking): RedirectResponse
    {
        $this->authorize('approve', $booking);

        $this->bookingService->approveBooking($booking, $request->user());

        return back()->with('success', "Pengajuan {$booking->booking_code} berhasil disetujui.");
    }

    public function reject(RejectBookingRequest $request, Booking $booking): RedirectResponse
    {
        $this->authorize('reject', $booking);

        $this->bookingService->rejectBooking(
            $booking,
            $request->user(),
            $request->validated('rejection_reason')
        );

        return back()->with('success', "Pengajuan {$booking->booking_code} ditolak dan slot waktu telah dilepaskan kembali.");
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

        return back()->with('success', "Booking {$booking->booking_code} berhasil dibatalkan dan slot telah dilepaskan.");
    }
}
