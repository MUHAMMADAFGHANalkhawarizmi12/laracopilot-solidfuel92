<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AreaParkir;

class AreaParkirSeeder extends Seeder
{
    public function run()
    {
        $areas = [
            ['nama_area' => 'Area A - Motor', 'kapasitas' => 50, 'terisi' => 0],
            ['nama_area' => 'Area B - Motor', 'kapasitas' => 50, 'terisi' => 0],
            ['nama_area' => 'Area C - Mobil', 'kapasitas' => 30, 'terisi' => 0],
            ['nama_area' => 'Area D - Mobil', 'kapasitas' => 30, 'terisi' => 0],
            ['nama_area' => 'Area E - VIP', 'kapasitas' => 20, 'terisi' => 0],
            ['nama_area' => 'Area F - Motor', 'kapasitas' => 40, 'terisi' => 0],
            ['nama_area' => 'Area G - Mobil', 'kapasitas' => 25, 'terisi' => 0],
            ['nama_area' => 'Area H - Motor', 'kapasitas' => 35, 'terisi' => 0],
            ['nama_area' => 'Area I - Mobil', 'kapasitas' => 20, 'terisi' => 0],
            ['nama_area' => 'Area J - Mixed', 'kapasitas' => 45, 'terisi' => 0]
        ];

        foreach ($areas as $area) {
            AreaParkir::create($area);
        }
    }
}