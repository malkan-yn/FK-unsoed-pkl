<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;
use App\Services\SettingService;

class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $booking->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isMahasiswa()) {
            return app(SettingService::class)->allowMahasiswaBooking();
        }

        return true;
    }

    public function approve(User $user, Booking $booking): bool
    {
        return $user->isAdmin() && $booking->isPending();
    }

    public function reject(User $user, Booking $booking): bool
    {
        return $user->isAdmin() && $booking->isPending();
    }

    public function cancel(User $user, Booking $booking): bool
    {
        if (! in_array($booking->status, Booking::ACTIVE_RESERVATION_STATUSES, true)) {
            return false;
        }

        return $user->isAdmin() || $booking->user_id === $user->id;
    }

    public function complete(User $user, Booking $booking): bool
    {
        return $user->isAdmin() && $booking->isApproved();
    }
}
