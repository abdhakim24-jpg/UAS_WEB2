<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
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
            'service_name' => fake()->randomElement(['Reguler', 'Kargo', 'Express', 'Sameday', 'Nextday']),
            'base_price' => fake()->randomFloat(2, 5000, 50000),
            'estimated_days' => fake()->numberBetween(1, 5),
        ];
    }
}
