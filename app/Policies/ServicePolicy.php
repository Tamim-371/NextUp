<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Barber;
use App\Models\Service;

class ServicePolicy
{
    public function create(User $user, Barber $barber): bool
    {
        return $user->id === $barber->user_id;
    }

    public function update(User $user, Service $service): bool
    {
        return $user->id === $service->barber->user_id;
    }

    public function delete(User $user, Service $service): bool
    {
        return $user->id === $service->barber->user_id;
    }
}
