<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Pharma',
                'email' => 'admin@pharmacontrol.com',
                'employee_id' => 'PC-00001',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+57 300 000 0001',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Sarah Connor',
                'email' => 'sarah.connor@pharmacontrol.com',
                'employee_id' => 'PC-00002',
                'password' => Hash::make('password'),
                'role' => 'farmaceutico',
                'phone' => '+57 300 000 0002',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Aris Thorne',
                'email' => 'aris.thorne@pharmacontrol.com',
                'employee_id' => 'PC-00003',
                'password' => Hash::make('password'),
                'role' => 'farmaceutico',
                'phone' => '+57 300 000 0003',
                'is_active' => true,
            ],
            [
                'name' => 'Dr. Elena Fisher',
                'email' => 'elena.fisher@pharmacontrol.com',
                'employee_id' => 'PC-00004',
                'password' => Hash::make('password'),
                'role' => 'farmaceutico',
                'phone' => '+57 300 000 0004',
                'is_active' => true,
            ],
            [
                'name' => 'María Cajera',
                'email' => 'maria.cajera@pharmacontrol.com',
                'employee_id' => 'PC-00005',
                'password' => Hash::make('password'),
                'role' => 'cajero',
                'phone' => '+57 300 000 0005',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
