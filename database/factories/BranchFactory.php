<?php

namespace Database\Factories;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Branch>
 */
class BranchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'branch_name' => fake()->city() . ' ' . fake()->randomElement(['Hub', 'Agent']),
            'branch_type' => fake()->randomElement(['hub', 'agent']),
            'city' => fake()->city(),
            'address' => fake()->address(),
        ];
    }
}
