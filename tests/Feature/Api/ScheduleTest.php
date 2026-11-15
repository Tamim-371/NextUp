<?php

use App\Models\Barber;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('rejects a lunch break outside working hours', function () {
    $user = User::factory()->barber()->create();
    $barber = Barber::factory()->for($user)->create();
    Sanctum::actingAs($user);

    $this->putJson("/api/barbers/{$barber->id}/schedule", [
        'hours' => [['day_of_week' => 1, 'start_time' => '09:00', 'end_time' => '17:00']],
        'breaks' => [['day_of_week' => 1, 'start_time' => '07:00', 'end_time' => '08:00']],
    ])->assertUnprocessable();
});

it('replaces weekly hours and breaks', function () {
    $user = User::factory()->barber()->create();
    $barber = Barber::factory()->for($user)->create();
    Sanctum::actingAs($user);

    $this->putJson("/api/barbers/{$barber->id}/schedule", [
        'hours' => [['day_of_week' => 1, 'start_time' => '09:00', 'end_time' => '17:00']],
        'breaks' => [['day_of_week' => 1, 'start_time' => '12:00', 'end_time' => '13:00']],
    ])
        ->assertOk()
        ->assertJsonPath('data.hours.0.start_time', '09:00')
        ->assertJsonPath('data.breaks.0.start_time', '12:00');
});

it('lets anyone read a barber schedule', function () {
    $barber = Barber::factory()->create();

    $this->getJson("/api/barbers/{$barber->id}/schedule")
        ->assertOk()
        ->assertJsonStructure(['data' => ['hours', 'breaks', 'blocked_times']]);
});

it('forbids a customer from replacing a schedule', function () {
    $barber = Barber::factory()->create();
    Sanctum::actingAs(User::factory()->create());

    $this->putJson("/api/barbers/{$barber->id}/schedule", [
        'hours' => [['day_of_week' => 1, 'start_time' => '09:00', 'end_time' => '17:00']],
        'breaks' => [],
    ])->assertForbidden();
});

it('rejects a blocked time that ends before it starts', function () {
    $user = User::factory()->barber()->create();
    $barber = Barber::factory()->for($user)->create();
    Sanctum::actingAs($user);

    $this->postJson("/api/barbers/{$barber->id}/blocked-times", [
        'start_time' => '2026-10-02T16:00:00Z',
        'end_time' => '2026-10-02T14:00:00Z',
    ])->assertUnprocessable();
});

it('lets the owner create and delete a blocked time', function () {
    $user = User::factory()->barber()->create();
    $barber = Barber::factory()->for($user)->create();
    Sanctum::actingAs($user);

    $response = $this->postJson("/api/barbers/{$barber->id}/blocked-times", [
        'start_time' => '2026-10-02T14:00:00Z',
        'end_time' => '2026-10-02T16:00:00Z',
        'reason' => 'Holiday',
    ])->assertCreated();

    $blockId = $response->json('data.id');

    $this->deleteJson("/api/barbers/{$barber->id}/blocked-times/{$blockId}")
        ->assertNoContent();
});

it('forbids another user from deleting a blocked time', function () {
    $owner = User::factory()->barber()->create();
    $barber = Barber::factory()->for($owner)->create();
    Sanctum::actingAs($owner);

    $blockId = $this->postJson("/api/barbers/{$barber->id}/blocked-times", [
        'start_time' => '2026-10-02T14:00:00Z',
        'end_time' => '2026-10-02T16:00:00Z',
    ])->assertCreated()->json('data.id');

    Sanctum::actingAs(User::factory()->create());

    $this->deleteJson("/api/barbers/{$barber->id}/blocked-times/{$blockId}")
        ->assertForbidden();
});
