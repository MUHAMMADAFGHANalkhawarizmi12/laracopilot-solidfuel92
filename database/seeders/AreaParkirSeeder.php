<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AreaParkir;

class AreaParkirSeeder extends Seeder
{
    public function run()
    {
        $areas = [
            ['nama_area' => 'Area A - Motor', 'kapasitas' => 50, 'lokasi' => 'Lantai 1 Sebelah Utara'],
            ['nama_area' => 'Area B - Motor', 'kapasitas' => 50, 'lokasi' => 'Lantai 1 Sebelah Selatan'],
            ['nama_area' => 'Area C - Mobil', 'kapasitas' => 30, 'lokasi' => 'Lantai 2 Sebelah Barat'],
            ['nama_area' => 'Area D - Mobil', 'kapasitas' => 30, 'lokasi' => 'Lantai 2 Sebelah Timur'],
            ['nama_area' => 'Area E - VIP', 'kapasitas' => 20, 'lokasi' => 'Lantai 3 Khusus'],
            ['nama_area' => 'Area F - Motor', 'kapasitas' => 40, 'lokasi' => 'Basement 1'],
            ['nama_area' => 'Area G - Mobil', 'kapasitas' => 25, 'lokasi' => 'Basement 2'],
            ['nama_area' => 'Area H - Motor', 'kapasitas' => 35, 'lokasi' => 'Outdoor Timur'],
            ['nama_area' => 'Area I - Mobil', 'kapasitas' => 20, 'lokasi' => 'Outdoor Barat'],
            ['nama_area' => 'Area J - Mixed', 'kapasitas' => 45, 'lokasi' => 'Outdoor Utara']
        ];

        foreach ($areas as $area) {
            AreaParkir::create($area);
        }
    }
}