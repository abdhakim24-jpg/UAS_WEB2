<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ShipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $senders = \App\Models\User::where('role', 'Sender')->get();
        $receivers = \App\Models\User::where('role', 'Pelanggan')->get(); // receivers are customers or sender
        if ($senders->isEmpty()) $senders = \App\Models\User::where('role', 'Pelanggan')->get();
        if ($receivers->isEmpty()) $receivers = \App\Models\User::where('role', 'Pelanggan')->get();
        $services = \App\Models\Service::all();

        foreach (range(1, 30) as $index) {
            $sender = $senders->random();
            $receiver = $receivers->random();
            $service = $services->random();
            $weight = rand(1, 20);
            $totalCost = $service->base_price + ($weight * $service->per_kg_price);
            $createdAt = \Carbon\Carbon::now()->subDays(rand(0, 30));

            $hasInsurance = fake()->boolean(20); // 20%
            
            \App\Models\Shipment::create([
                'tracking_number' => 'AWB-' . date('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(4)),
                'sender_id' => $sender->id,
                'receiver_id' => $receiver->id,
                'origin_branch_id' => \App\Models\Branch::inRandomOrder()->first()->id,
                'service_id' => $service->id,
                'weight_kg' => $weight,
                'total_cost' => $totalCost + ($hasInsurance ? 5000 : 0), // simply add 5000 for insurance dummy
                'current_status' => fake()->randomElement(['Pending', 'Processing', 'In Transit', 'Delivered', 'Cancelled']),
                'has_insurance' => $hasInsurance,
                'insurance_value' => $hasInsurance ? 500000 : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt->copy()->addHours(rand(1, 48)),
            ]);
        }
    }
}
