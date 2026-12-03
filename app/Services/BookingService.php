<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingLog;
use App\Models\Room;
use App\Models\RoomUnavailability;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(
        protected AvailabilityService $availabilityService,
        protected ReservationService $reservationService,
        protected NotificationService $notificationService,
        protected SettingService $settings
    ) {
    }

    /**
     * Create a new pending booking and lock selected time slots atomically.
     *
     * @param array<string, mixed> $data
     */
    public function createBooking(User $user, array $data): Booking
    {
        $room = Room::with('building')->findOrFail($data['room_id']);
        $date = Carbon::parse($data['booking_date'])->toDateString();
        $slotIds = $data['time_slot_ids'] ?? [];
        $participantCount = (int) ($data['participant_count'] ?? 0);

        $booking = DB::transaction(function () use ($user, $room, $date, $slotIds, $participantCount, $data) {
            $slots = $this->availabilityService->validateBookingInputs(
                room: $room,
                date: $date,
                timeSlotIds: $slotIds,
                participantCount: $participantCount,
                user: $user
            );

            $booking = Booking::create([
                'booking_code' => $this->generateUniqueBookingCode(),
                'user_id' => $user->id,
                'room_id' => $room->id,
                'booking_date' => $date,
                'activity_name' => $data['activity_name'],
                'participant_count' => $participantCount,
                'purpose' => $data['purpose'],
                'notes' => $data['notes'] ?? null,
                'status' => Booking::STATUS_PENDING,
            ]);

            $booking->timeSlots()->attach($slots->pluck('id')->all());

            $this->reservationService->acquireReservations($booking, $room, $date, $slots);

            BookingLog::create([
                'booking_id' => $booking->id,
                'user_id' => $user->id,
                'old_status' => null,
                'new_status' => Booking::STATUS_PENDING,
                'description' => 'Pengajuan booking dibuat dan slot ditahan sementara menunggu persetujuan Admin.',
            ]);

            return $booking;
        });

        $booking->load(['user', 'room.building', 'timeSlots']);
        $this->notificationService->notifyBookingSubmitted($booking);

        return $booking;
    }

    public function approveBooking(Booking $booking, User $admin): Booking
    {
        $updated = DB::transaction(function () use ($booking, $admin) {
            /** @var Booking $locked */
            $locked = Booking::with(['room', 'timeSlots'])->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isPending()) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pengajuan berstatus Pending yang dapat disetujui.',
                ]);
            }

            if (! $this->reservationService->hasValidReservations($locked)) {
                throw ValidationException::withMessages([
                    'status' => 'Booking tidak dapat disetujui karena reservasi slot sudah tidak valid atau telah dilepaskan.',
                ]);
            }

            if (! $locked->room || ! $locked->room->isActive()) {
                throw ValidationException::withMessages([
                    'status' => 'Ruangan saat ini tidak berstatus aktif.',
                ]);
            }

            // Ensure no new maintenance block was added over this slot
            $unavailabilities = RoomUnavailability::query()
                ->where('room_id', $locked->room_id)
                ->whereDate('start_date', '<=', $locked->booking_date->toDateString())
                ->whereDate('end_date', '>=', $locked->booking_date->toDateString())
                ->get();

            foreach ($locked->timeSlots as $slot) {
                $blocking = $unavailabilities->first(fn (RoomUnavailability $u) => $u->overlapsTimeSlot($slot));
                if ($blocking) {
                    throw ValidationException::withMessages([
                        'status' => "Tidak dapat menyetujui karena ada jadwal {$blocking->typeLabel()}: {$blocking->reason}.",
                    ]);
                }
            }

            $oldStatus = $locked->status;
            $locked->update([
                'status' => Booking::STATUS_APPROVED,
                'approved_by' => $admin->id,
                'approved_at' => now(),
                'rejection_reason' => null,
            ]);

            BookingLog::create([
                'booking_id' => $locked->id,
                'user_id' => $admin->id,
                'old_status' => $oldStatus,
                'new_status' => Booking::STATUS_APPROVED,
                'description' => "Pengajuan disetujui oleh {$admin->name}.",
            ]);

            return $locked;
        });

        $updated->load(['user', 'room', 'approver', 'timeSlots']);
        $this->notificationService->notifyBookingApproved($updated);

        return $updated;
    }

    public function rejectBooking(Booking $booking, User $admin, string $reason): Booking
    {
        $trimmedReason = trim($reason);
        if ($trimmedReason === '') {
            throw ValidationException::withMessages([
                'rejection_reason' => 'Alasan penolakan wajib diisi.',
            ]);
        }

        $updated = DB::transaction(function () use ($booking, $admin, $trimmedReason) {
            /** @var Booking $locked */
            $locked = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isPending()) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pengajuan berstatus Pending yang dapat ditolak.',
                ]);
            }

            $oldStatus = $locked->status;
            $locked->update([
                'status' => Booking::STATUS_REJECTED,
                'rejection_reason' => $trimmedReason,
                'approved_by' => $admin->id,
                'approved_at' => now(),
            ]);

            $this->reservationService->releaseReservations($locked);

            BookingLog::create([
                'booking_id' => $locked->id,
                'user_id' => $admin->id,
                'old_status' => $oldStatus,
                'new_status' => Booking::STATUS_REJECTED,
                'description' => "Pengajuan ditolak oleh {$admin->name}. Alasan: {$trimmedReason}",
            ]);

            return $locked;
        });

        $updated->load(['user', 'room', 'approver', 'timeSlots']);
        $this->notificationService->notifyBookingRejected($updated);

        return $updated;
    }

    public function cancelBooking(Booking $booking, User $actor, ?string $reason = null): Booking
    {
        $updated = DB::transaction(function () use ($booking, $actor, $reason) {
            /** @var Booking $locked */
            $locked = Booking::with('timeSlots')->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, Booking::ACTIVE_RESERVATION_STATUSES, true)) {
                throw ValidationException::withMessages([
                    'status' => 'Booking dengan status ' . $locked->statusLabel() . ' tidak dapat dibatalkan.',
                ]);
            }

            if (! $actor->isAdmin() && $locked->user_id !== $actor->id) {
                throw ValidationException::withMessages([
                    'status' => 'Anda tidak berwenang membatalkan pengajuan ini.',
                ]);
            }

            if (! $actor->isAdmin() && $locked->isApproved()) {
                $deadlineHours = $this->settings->cancellationDeadlineHours();
                $earliestSlot = $locked->timeSlots->sortBy('start_time')->first();
                if ($earliestSlot) {
                    $startAt = Carbon::parse($locked->booking_date->toDateString() . ' ' . $earliestSlot->start_time);
                    $latestAllowed = $startAt->copy()->subHours($deadlineHours);
                    if (now()->greaterThan($latestAllowed)) {
                        throw ValidationException::withMessages([
                            'status' => "Pembatalan booking yang sudah disetujui hanya diperbolehkan maksimal {$deadlineHours} jam sebelum jadwal dimulai.",
                        ]);
                    }
                }
            }

            $oldStatus = $locked->status;
            $cleanReason = trim((string) $reason) ?: ($actor->isAdmin() ? 'Dibatalkan oleh Admin Fakultas.' : 'Dibatalkan oleh pemohon.');

            $locked->update([
                'status' => Booking::STATUS_CANCELLED,
                'cancellation_reason' => $cleanReason,
                'cancelled_at' => now(),
            ]);

            $this->reservationService->releaseReservations($locked);

            BookingLog::create([
                'booking_id' => $locked->id,
                'user_id' => $actor->id,
                'old_status' => $oldStatus,
                'new_status' => Booking::STATUS_CANCELLED,
                'description' => "Booking dibatalkan oleh {$actor->name}. Keterangan: {$cleanReason}",
            ]);

            return $locked;
        });

        $updated->load(['user', 'room', 'timeSlots']);
        $this->notificationService->notifyBookingCancelled($updated, $actor);

        return $updated;
    }

    public function completePastBookings(): int
    {
        $now = now();

        $approvedBookings = Booking::with('timeSlots')
            ->where('status', Booking::STATUS_APPROVED)
            ->whereDate('booking_date', '<=', $now->toDateString())
            ->get();

        $completedCount = 0;

        foreach ($approvedBookings as $booking) {
            $latestSlot = $booking->timeSlots->sortByDesc('end_time')->first();
            $endAt = $latestSlot
                ? Carbon::parse($booking->booking_date->toDateString() . ' ' . $latestSlot->end_time)
                : $booking->booking_date->copy()->endOfDay();

            if ($now->greaterThan($endAt)) {
                DB::transaction(function () use ($booking) {
                    $locked = Booking::whereKey($booking->id)->lockForUpdate()->first();
                    if (! $locked || ! $locked->isApproved()) {
                        return;
                    }

                    $locked->update(['status' => Booking::STATUS_COMPLETED]);
                    $this->reservationService->releaseReservations($locked);

                    BookingLog::create([
                        'booking_id' => $locked->id,
                        'user_id' => null,
                        'old_status' => Booking::STATUS_APPROVED,
                        'new_status' => Booking::STATUS_COMPLETED,
                        'description' => 'Jadwal kegiatan telah selesai dan status booking diperbarui otomatis menjadi Selesai.',
                    ]);
                });

                $completedCount++;
            }
        }

        return $completedCount;
    }

    protected function generateUniqueBookingCode(): string
    {
        $prefix = 'BK-' . now()->format('Ymd') . '-';

        do {
            $code = $prefix . strtoupper(Str::random(5));
        } while (Booking::where('booking_code', $code)->exists());

        return $code;
    }
}
