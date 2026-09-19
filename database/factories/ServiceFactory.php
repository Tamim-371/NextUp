<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'barber_id' => Barber::factory(),
            'name' => fake()->randomElement(['Haircut', 'Beard Trim', 'Fade', 'Shave']),
            'description' => fake()->optional()->sentence(),
            'duration_minutes' => fake()->numberBetween(15, 90),
            'price' => fake()->randomFloat(2, 10, 100),
            'active' => true,
        ];
    }
}
