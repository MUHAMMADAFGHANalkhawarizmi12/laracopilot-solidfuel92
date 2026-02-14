<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'name' => 'Admin Parkir',
                'email' => 'admin@parkir.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin'
            ],
            [
                'name' => 'Petugas Parkir 1',
                'email' => 'petugas1@parkir.com',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas'
            ],
            [
                'name' => 'Petugas Parkir 2',
                'email' => 'petugas2@parkir.com',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas'
            ],
            [
                'name' => 'Owner Parkir',
                'email' => 'owner@parkir.com',
                'password' => Hash::make('owner123'),
                'role' => 'owner'
            ]
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}