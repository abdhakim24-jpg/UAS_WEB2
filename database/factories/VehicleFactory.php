<?php

namespace Database\Factories;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'plate_number' => strtoupper(fake()->bothify('? #### ??')),
            'vehicle_type' => fake()->randomElement(['Motor', 'Mobil', 'Truk']),
            'max_capacity_kg' => fake()->randomFloat(1, 20, 3000),
        ];
    }
}
