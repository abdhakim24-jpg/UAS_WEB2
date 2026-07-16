<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shipments = \App\Models\Shipment::all();
        $subjects = [
            'Barang Rusak Saat Diterima',
            'Kurir Terlalu Lama Mengantar',
            'Status Terkirim Tapi Barang Belum Ada',
            'Alamat Tidak Ditemukan Oleh Kurir',
            'Paket Tertukar Dengan Orang Lain',
            'Kemasan Paket Terbuka'
        ];

        // Create 15 random complaints
        for ($i = 0; $i < 15; $i++) {
            $shipment = $shipments->random();
            $status = fake()->randomElement(['Open', 'Investigating', 'Closed']);
            
            $isClaim = $shipment->has_insurance && fake()->boolean(50);

            \App\Models\Complaint::create([
                'shipment_id' => $shipment->id,
                'user_id' => $shipment->sender_id, // usually sender complains, or receiver
                'subject' => fake()->randomElement($subjects),
                'description' => fake()->paragraph(3),
                'status' => $status,
                'is_claim' => $isClaim,
                'claim_amount' => $isClaim ? $shipment->insurance_value : null,
                'claim_status' => $isClaim ? fake()->randomElement(['Pending', 'Approved', 'Rejected', 'Paid']) : null,
                'created_at' => $shipment->created_at->copy()->addDays(rand(1, 3)),
                'updated_at' => $shipment->created_at->copy()->addDays(rand(3, 5)),
            ]);
        }
    }
}
