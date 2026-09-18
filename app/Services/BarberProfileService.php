<?php

namespace App\Services;

class BarberService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        /**
     * Create an empty barber profile for a user who has just become a barber.
     * Relies on the unique constraint on barbers.user_id to prevent duplicates —
     * callers should let a QueryException surface as a 422 rather than
     * pre-checking existence themselves.
     */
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
}
