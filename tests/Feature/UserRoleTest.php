<?php

use App\Models\User;
use App\UserRole;

it('defaults new users to customer', function () {
    $user = User::factory()->create();

    expect($user->role)->toBe(UserRole::Customer)
        ->and($user->isCustomer())->toBeTrue()
        ->and($user->isBarber())->toBeFalse();
});

it('can create a barber user', function () {
    $user = User::factory()->barber()->create();

    expect($user->role)->toBe(UserRole::Barber)
        ->and($user->isBarber())->toBeTrue()
        ->and($user->isCustomer())->toBeFalse();
});

it('can create an administrator user', function () {
    $user = User::factory()->administrator()->create();

    expect($user->role)->toBe(UserRole::Administrator)
        ->and($user->isCustomer())->toBeFalse()
        ->and($user->isBarber())->toBeFalse();
});
