<?php

namespace Database\Factories;

use App\Models\Barber;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Barber>
 */
class BarberFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->barber(),
            'bio' => fake()->optional()->sentence(),
            'latitude' => fake()->optional()->latitude(),
            'longitude' => fake()->optional()->longitude(),
            'address' => fake()->optional()->address(),
            'walk_ins_enabled' => fake()->boolean(),
            'home_visits_enabled' => fake()->boolean(),
        ];
    }
}
