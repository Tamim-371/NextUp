<?php

use App\Models\User;
use App\UserRole;
use Laravel\Sanctum\Sanctum;

it('registers a customer and returns a token', function () {
    $response = $this->postJson('/api/auth/register', [
        'name' => 'Test Customer',
        'email' => 'customer@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'customer',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.user.role', 'customer')
        ->assertJsonStructure(['data' => ['token', 'token_type', 'user']]);

    expect(User::query()->where('email', 'customer@example.com')->first()->role)
        ->toBe(UserRole::Customer);
});

it('registers a barber with the barber role', function () {
    $this->postJson('/api/auth/register', [
        'name' => 'Test Barber',
        'email' => 'barber@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'barber',
    ])->assertCreated()->assertJsonPath('data.user.role', 'barber');

    expect(User::query()->where('email', 'barber@example.com')->first()->role)
        ->toBe(UserRole::Barber);
});

it('rejects administrator as a public registration role', function () {
    $this->postJson('/api/auth/register', [
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'administrator',
    ])->assertUnprocessable()->assertJsonValidationErrors(['role']);

    expect(User::query()->where('email', 'admin@example.com')->exists())->toBeFalse();
});

it('logs in and returns a token', function () {
    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'password',
    ]);

    $this->postJson('/api/auth/login', [
        'email' => 'login@example.com',
        'password' => 'password',
    ])
        ->assertOk()
        ->assertJsonPath('data.user.id', $user->id)
        ->assertJsonStructure(['data' => ['token', 'user']]);
});

it('rejects invalid login credentials', function () {
    User::factory()->create(['email' => 'login@example.com']);

    $this->postJson('/api/auth/login', [
        'email' => 'login@example.com',
        'password' => 'wrong-password',
    ])->assertUnprocessable()->assertJsonValidationErrors(['email']);
});

it('returns the authenticated user', function () {
    $user = User::factory()->barber()->create();

    Sanctum::actingAs($user);

    $this->getJson('/api/users/me')
        ->assertOk()
        ->assertJsonPath('data.role', 'barber')
        ->assertJsonPath('data.email', $user->email);
});

it('requires authentication for the current user endpoint', function () {
    $this->getJson('/api/users/me')->assertUnauthorized();
});
