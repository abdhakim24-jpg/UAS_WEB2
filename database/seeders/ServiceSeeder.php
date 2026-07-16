<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['service_name' => 'Reguler', 'base_price' => 15000, 'estimated_days' => 3],
            ['service_name' => 'Kargo', 'base_price' => 50000, 'estimated_days' => 5],
            ['service_name' => 'Express', 'base_price' => 35000, 'estimated_days' => 1],
        ];

        foreach ($services as $svc) {
            \App\Models\Service::create($svc);
        }
    }
}
