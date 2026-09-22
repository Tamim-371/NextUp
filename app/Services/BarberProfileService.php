<?php

namespace App\Services;

use App\Models\Barber;
use App\Models\User;

class BarberProfileService
{
    public function createEmptyProfile(User $user): Barber
    {
        return $user->barber()->create([
            'bio' => null,
            'latitude' => null,
            'longitude' => null,
            'address' => null,
            'walk_ins_enabled' => false,
            'home_visits_enabled' => false,
        ]);
    }
}
