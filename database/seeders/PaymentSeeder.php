<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shipments = \App\Models\Shipment::all();
        $promos = \App\Models\Promo::all();

        foreach ($shipments as $shipment) {
            $isPaid = rand(0, 1);
            if ($shipment->current_status == 'Delivered') $isPaid = 1;
            if ($shipment->current_status == 'Cancelled') $isPaid = 0;

            if ($isPaid) {
                $usePromo = rand(0, 1) && $promos->count() > 0;
                $promo = $usePromo ? $promos->random() : null;
                $discount = $promo ? $promo->discount_amount : 0;
                $finalAmount = max(0, $shipment->total_cost - $discount);

                $isCod = fake()->boolean(30); // 30% chance is COD
                
                \App\Models\Payment::create([
                    'shipment_id' => $shipment->id,
                    'promo_id' => $promo ? $promo->id : null,
                    'amount_paid' => $finalAmount,
                    'payment_method' => $isCod ? 'Cash' : fake()->randomElement(['Cash', 'Transfer', 'E-Wallet']),
                    'status' => 'Paid',
                    'is_cod' => $isCod,
                    'cod_collected_by' => $isCod ? \App\Models\User::where('role', 'Admin')->inRandomOrder()->first()->id : null,
                    'is_reconciled' => $isCod ? fake()->boolean(50) : false,
                    'created_at' => $shipment->created_at,
                    'updated_at' => $shipment->created_at->copy()->addMinutes(rand(5, 60)),
                ]);
            } else {
                \App\Models\Payment::create([
                    'shipment_id' => $shipment->id,
                    'amount_paid' => 0,
                    'status' => 'Pending',
                    'is_cod' => fake()->boolean(30), // pending can also be COD
                    'created_at' => $shipment->created_at,
                    'updated_at' => $shipment->created_at,
                ]);
            }
        }
    }
}
