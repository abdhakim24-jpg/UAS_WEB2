<?php

namespace Database\Factories;

use App\Models\AddressBook;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AddressBook>
 */
class AddressBookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => 1, // Will be overridden by seeder
            'contact_name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'full_address' => fake()->address(),
        ];
    }
}
