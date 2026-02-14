<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama_lengkap' => 'Admin Parkir',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'status_aktif' => true,
            ],
            [
                'nama_lengkap' => 'Petugas Parkir 1',
                'username' => 'petugas1',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
                'status_aktif' => true,
            ],
            [
                'nama_lengkap' => 'Petugas Parkir 2',
                'username' => 'petugas2',
                'password' => Hash::make('petugas123'),
                'role' => 'petugas',
                'status_aktif' => true,
            ],
            [
                'nama_lengkap' => 'Owner Parkir',
                'username' => 'owner',
                'password' => Hash::make('owner123'),
                'role' => 'owner',
                'status_aktif' => true,
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }

        User::factory()->count(16)->create();
    }
}