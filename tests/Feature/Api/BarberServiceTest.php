<?php

use App\Models\Barber;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('creates a barber profile when a barber registers', function () {
    $this->postJson('/api/auth/register', [
        'name' => 'Test Barber',
        'email' => 'barber@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'barber',
    ])->assertCreated();

    $user = User::query()->where('email', 'barber@example.com')->first();

    expect($user->barber)->not->toBeNull();
});

it('does not create a barber profile when a customer registers', function () {
    $this->postJson('/api/auth/register', [
        'name' => 'Test Customer',
        'email' => 'customer@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'customer',
    ])->assertCreated();

    $user = User::query()->where('email', 'customer@example.com')->first();

    expect($user->barber)->toBeNull();
});

it('lets a barber add a service', function () {
    $user = User::factory()->barber()->create();
    $barber = Barber::factory()->for($user)->create();
    Sanctum::actingAs($user);

    $this->postJson("/api/barbers/{$barber->id}/services", [
        'name' => 'Haircut',
        'duration_minutes' => 30,
        'price' => 50,
    ])->assertCreated()->assertJsonPath('data.name', 'Haircut');
});

it('forbids a customer from updating a barber', function () {
    $barber = Barber::factory()->create();
    Sanctum::actingAs(User::factory()->create());

    $this->patchJson("/api/barbers/{$barber->id}", ['bio' => 'nope'])
        ->assertForbidden();
});

it('lists barbers without auth', function () {
    Barber::factory()->count(2)->create();

    $this->getJson('/api/barbers')->assertOk()->assertJsonCount(2, 'data');
});

it('rejects a second barber profile for the same user', function () {
    $user = User::factory()->barber()->create();
    Barber::factory()->for($user)->create();
    Sanctum::actingAs($user);

    $this->postJson('/api/barbers')->assertUnprocessable();
});
