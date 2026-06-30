<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;

class AllSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@mail.com',
                'password' => Hash::make('password'),
                'phone_number' => '081111111111',
                'role' => 'admin',
                'status' => 'active',
            ],
            [
                'name' => 'PIC User',
                'email' => 'pic@mail.com',
                'password' => Hash::make('password'),
                'phone_number' => '082222222222',
                'role' => 'pic',
                'status' => 'active',
            ],
            [
                'name' => 'Staff User 1',
                'email' => 'staff1@mail.com',
                'password' => Hash::make('password'),
                'phone_number' => '083333333333',
                'role' => 'staff',
                'status' => 'active',
            ],
            [
                'name' => 'Staff User 2',
                'email' => 'staff2@mail.com',
                'password' => Hash::make('password'),
                'phone_number' => '083333333333',
                'role' => 'staff',
                'status' => 'active',
            ],
            [
                'name' => 'Staff User 3',
                'email' => 'staff3@mail.com',
                'password' => Hash::make('password'),
                'phone_number' => '083333333333',
                'role' => 'staff',
                'status' => 'active',
            ],
            [
                'name' => 'Guest User',
                'email' => 'guest@mail.com',
                'password' => Hash::make('password'),
                'phone_number' => '084444444444',
                'role' => 'guest',
                'status' => 'active',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
