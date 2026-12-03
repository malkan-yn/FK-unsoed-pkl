<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\User;
use App\Notifications\BookingStatusNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    public function __construct(
        protected SettingService $settings
    ) {
    }

    public function notifyBookingSubmitted(Booking $booking): void
    {
        $booking->loadMissing(['user', 'room', 'timeSlots']);

        if ($booking->user) {
            $booking->user->notify(new BookingStatusNotification(
                booking: $booking,
                title: 'Pengajuan Booking Berhasil Dikirim',
                message: "Pengajuan {$booking->booking_code} untuk {$booking->room->name} pada {$booking->booking_date->format('d M Y')} berhasil dikirim dan menunggu persetujuan Admin.",
                category: 'submitted'
            ));
        }

        if ($this->settings->notifyAdminOnNewBooking()) {
            $admins = User::where('role', User::ROLE_ADMIN)->where('is_active', true)->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new BookingStatusNotification(
                    booking: $booking,
                    title: 'Pengajuan Booking Baru Menunggu Persetujuan',
                    message: "{$booking->user->name} mengajukan {$booking->room->name} ({$booking->booking_date->format('d M Y')}) untuk kegiatan \"{$booking->activity_name}\".",
                    category: 'pending_approval'
                ));
            }
        }
    }

    public function notifyBookingApproved(Booking $booking): void
    {
        if (! $this->settings->notifyUserOnStatusChange()) {
            return;
        }

        $booking->loadMissing(['user', 'room']);

        if ($booking->user) {
            $booking->user->notify(new BookingStatusNotification(
                booking: $booking,
                title: 'Booking Ruangan Disetujui',
                message: "Pengajuan {$booking->booking_code} untuk {$booking->room->name} pada {$booking->booking_date->format('d M Y')} telah disetujui.",
                category: 'approved'
            ));
        }
    }

    public function notifyBookingRejected(Booking $booking): void
    {
        if (! $this->settings->notifyUserOnStatusChange()) {
            return;
        }

        $booking->loadMissing(['user', 'room']);

        if ($booking->user) {
            $booking->user->notify(new BookingStatusNotification(
                booking: $booking,
                title: 'Booking Ruangan Ditolak',
                message: "Pengajuan {$booking->booking_code} untuk {$booking->room->name} ditolak. Alasan: {$booking->rejection_reason}",
                category: 'rejected'
            ));
        }
    }

    public function notifyBookingCancelled(Booking $booking, User $actor): void
    {
        $booking->loadMissing(['user', 'room']);

        if ($booking->user && $this->settings->notifyUserOnStatusChange()) {
            $byAdmin = $actor->isAdmin() && $actor->id !== $booking->user_id;
            $booking->user->notify(new BookingStatusNotification(
                booking: $booking,
                title: 'Booking Ruangan Dibatalkan',
                message: $byAdmin
                    ? "Booking {$booking->booking_code} ({$booking->room->name}) dibatalkan oleh Admin."
                    : "Booking {$booking->booking_code} ({$booking->room->name}) telah berhasil Anda batalkan.",
                category: 'cancelled'
            ));
        }

        if ($actor->id === $booking->user_id && $this->settings->notifyAdminOnNewBooking()) {
            $admins = User::where('role', User::ROLE_ADMIN)->where('is_active', true)->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new BookingStatusNotification(
                    booking: $booking,
                    title: 'Booking Dibatalkan oleh Pemohon',
                    message: "{$booking->user->name} membatalkan booking {$booking->booking_code} ({$booking->room->name} - {$booking->booking_date->format('d M Y')}). Slot telah dilepaskan.",
                    category: 'cancelled'
                ));
            }
        }
    }

    /**
     * Send upcoming activity reminders for approved bookings within configured reminder window.
     */
    public function sendUpcomingReminders(): int
    {
        $hours = $this->settings->upcomingReminderHours();
        $now = now();
        $cutoff = $now->copy()->addHours($hours);

        $bookings = Booking::with(['user', 'room', 'timeSlots'])
            ->where('status', Booking::STATUS_APPROVED)
            ->whereDate('booking_date', '>=', $now->toDateString())
            ->whereDate('booking_date', '<=', $cutoff->toDateString())
            ->get();

        $sentCount = 0;

        foreach ($bookings as $booking) {
            if (! $booking->user || $booking->timeSlots->isEmpty()) {
                continue;
            }

            $earliestSlot = $booking->timeSlots->sortBy('start_time')->first();
            $startAt = Carbon::parse($booking->booking_date->toDateString() . ' ' . $earliestSlot->start_time);

            if ($startAt->lessThan($now) || $startAt->greaterThan($cutoff)) {
                continue;
            }

            $alreadyReminded = $booking->user->notifications()
                ->where('data->booking_id', $booking->id)
                ->where('data->category', 'reminder')
                ->exists();

            if ($alreadyReminded) {
                continue;
            }

            $booking->user->notify(new BookingStatusNotification(
                booking: $booking,
                title: 'Pengingat Kegiatan Mendatang',
                message: "Kegiatan \"{$booking->activity_name}\" di {$booking->room->name} dijadwalkan pada {$booking->booking_date->format('d M Y')} pukul {$earliestSlot->startTimeShort()}.",
                category: 'reminder'
            ));

            $sentCount++;
        }

        return $sentCount;
    }
}
