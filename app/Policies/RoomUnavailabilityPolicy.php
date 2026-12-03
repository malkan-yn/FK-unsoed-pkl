<?php

namespace App\Policies;

use App\Models\RoomUnavailability;
use App\Models\User;

class RoomUnavailabilityPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, RoomUnavailability $roomUnavailability): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, RoomUnavailability $roomUnavailability): bool
    {
        return $user->isAdmin();
    }
}
