<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SettingSeeder::class,
            BranchSeeder::class,
            ServiceSeeder::class,
            VehicleSeeder::class,
            PromoSeeder::class,
            AddressBookSeeder::class,
            ShipmentSeeder::class,
            TrackingHistorySeeder::class,
            PaymentSeeder::class,
            ComplaintSeeder::class,
        ]);
        // Create B2B Customer Wallet
        $pelanggan = \App\Models\User::where('role', 'Pelanggan')->first();
        if ($pelanggan) {
            $wallet = \App\Models\Wallet::create([
                'user_id' => $pelanggan->id,
                'balance' => 5000000 // 5 Juta
            ]);
            $wallet->transactions()->create([
                'type' => 'Credit',
                'amount' => 5000000,
                'description' => 'Initial Corporate Balance',
            ]);
        }

        // Add dummy coordinates to first 5 address books
        $addresses = \App\Models\AddressBook::take(5)->get();
        $dummyCoords = [
            [-6.200000, 106.816666], // Jkt 1
            [-6.21462, 106.84513],   // Jkt 2
            [-6.17511, 106.82715],   // Monas
            [-6.241586, 106.825542], // Blok M
            [-6.15545, 106.84279],   // Kemayoran
        ];
        
        foreach ($addresses as $index => $address) {
            if (isset($dummyCoords[$index])) {
                $address->update([
                    'latitude' => $dummyCoords[$index][0],
                    'longitude' => $dummyCoords[$index][1],
                ]);
            }
        }
    }
}
