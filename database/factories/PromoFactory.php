<?php

namespace Database\Factories;

use App\Models\Promo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Promo>
 */
class PromoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'promo_code' => strtoupper(fake()->bothify('PROMO-####-???')),
            'discount_amount' => fake()->randomElement([5000, 10000, 15000, 20000]),
            'valid_until' => fake()->dateTimeBetween('-1 month', '+3 months'),
        ];
    }
}
