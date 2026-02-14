<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kendaraan;
use App\Models\User;

class KendaraanSeeder extends Seeder
{
    public function run(): void
    {
        Kendaraan::factory()->count(30)->create();
    }
}