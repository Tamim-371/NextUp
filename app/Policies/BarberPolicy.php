<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Barber;

class BarberPolicy
{
    public function create(User $user): bool
    {
        return $user->isBarber();
    }

    public function update(User $user, Barber $barber): bool
    {
        return $user->id === $barber->user_id;
    }
}
