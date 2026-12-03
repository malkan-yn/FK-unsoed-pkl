<?php

namespace App\Policies;

use App\Models\TimeSlot;
use App\Models\User;

class TimeSlotPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, TimeSlot $timeSlot): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, TimeSlot $timeSlot): bool
    {
        return $user->isAdmin();
    }
}
