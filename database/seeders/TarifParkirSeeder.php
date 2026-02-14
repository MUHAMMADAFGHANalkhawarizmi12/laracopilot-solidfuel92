<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TarifParkir;

class TarifParkirSeeder extends Seeder
{
    public function run()
    {
        $tarifs = [
            [
                'jenis_kendaraan' => 'motor',
                'tarif_per_jam' => 2000,
                'denda_kehilangan' => 500000
            ],
            [
                'jenis_kendaraan' => 'mobil',
                'tarif_per_jam' => 5000,
                'denda_kehilangan' => 1000000
            ]
        ];

        foreach ($tarifs as $tarif) {
            TarifParkir::create($tarif);
        }
    }
}