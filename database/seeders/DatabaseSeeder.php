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
    }
}
