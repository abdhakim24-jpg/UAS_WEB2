<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddressBookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = \App\Models\User::where('role', 'Customer')->get();
        foreach ($customers as $customer) {
            \App\Models\AddressBook::factory(rand(1, 3))->create([
                'user_id' => $customer->id
            ]);
        }
    }
}
