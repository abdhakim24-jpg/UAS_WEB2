<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Tamus Tahir',
                'email' => 'tamus@gmail.com',
                'role' => 'Superadmin',
                'phone_number' => '08111111111',
                'address' => 'Jl. Superadmin No. 1'
            ],
            [
                'name' => 'Admin Cabang 1',
                'email' => 'admin1@gmail.com',
                'role' => 'Admin',
                'phone_number' => '08222222221',
                'address' => 'Jl. Admin Cabang 1'
            ],
            [
                'name' => 'Admin Cabang 2',
                'email' => 'admin2@gmail.com',
                'role' => 'Admin',
                'phone_number' => '08222222222',
                'address' => 'Jl. Admin Cabang 2'
            ],
        ];

        foreach ($users as $user) {
            if (User::where('email', $user['email'])->exists()) {
                continue;
            }

            User::factory()->create([
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
                'phone_number' => $user['phone_number'],
                'address' => $user['address'],
            ]);
        }

        // Generate 3 Kurir
        User::factory()->count(3)->create([
            'role' => 'Kurir'
        ]);

        // Generate 5 Pelanggan
        User::factory()->count(5)->create([
            'role' => 'Pelanggan'
        ]);
    }
}
