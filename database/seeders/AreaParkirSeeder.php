<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AreaParkir;

class AreaParkirSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            ['nama_area' => 'Area A - Motor', 'kapasitas' => 50, 'terisi' => 0],
            ['nama_area' => 'Area B - Motor', 'kapasitas' => 50, 'terisi' => 0],
            ['nama_area' => 'Area C - Mobil', 'kapasitas' => 30, 'terisi' => 0],
            ['nama_area' => 'Area D - Mobil', 'kapasitas' => 30, 'terisi' => 0],
            ['nama_area' => 'Area E - VIP', 'kapasitas' => 20, 'terisi' => 0],
        ];

        foreach ($areas as $area) {
            AreaParkir::create($area);
        }
    }
}