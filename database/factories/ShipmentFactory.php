<?php

namespace Database\Factories;

use App\Models\Shipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Shipment>
 */
class ShipmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $service = \App\Models\Service::inRandomOrder()->first() ?? \App\Models\Service::factory()->create();
        $weight = fake()->randomFloat(2, 1, 50); // 1 to 50 kg
        $cost = $service->base_price + ($weight * ($service->base_price / 10));

        return [
            'tracking_number' => 'AWB-' . date('Ymd') . '-' . fake()->unique()->numerify('####'),
            'sender_id' => \App\Models\User::inRandomOrder()->first()->id ?? 1,
            'receiver_id' => \App\Models\User::inRandomOrder()->first()->id ?? 2,
            'origin_branch_id' => \App\Models\Branch::inRandomOrder()->first()->id ?? 1,
            'service_id' => $service->id,
            'weight_kg' => $weight,
            'total_cost' => $cost,
            'current_status' => fake()->randomElement(['Pending', 'Processing', 'In Transit', 'Delivered', 'Cancelled']),
        ];
    }
}
