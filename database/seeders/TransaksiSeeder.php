<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\AreaParkir;
use App\Models\User;
use Carbon\Carbon;

class TransaksiSeeder extends Seeder
{
    public function run()
    {
        $kendaraans = Kendaraan::all();
        $areas = AreaParkir::all();
        $petugas = User::where('role', 'petugas')->get();

        for ($i = 0; $i < 15; $i++) {
            $waktuMasuk = Carbon::now()->subDays(rand(1, 10))->subHours(rand(1, 8));
            $waktuKeluar = (clone $waktuMasuk)->addHours(rand(1, 6));
            $durasiJam = $waktuKeluar->diffInHours($waktuMasuk);
            $durasiJam = $durasiJam < 1 ? 1 : $durasiJam;
            
            $kendaraan = $kendaraans->random();
            $tarifPerJam = $kendaraan->jenis_kendaraan === 'motor' ? 2000 : 5000;
            $totalBayar = $tarifPerJam * $durasiJam;

            Transaksi::create([
                'kendaraan_id' => $kendaraan->id,
                'area_parkir_id' => $areas->random()->id,
                'petugas_id' => $petugas->random()->id,
                'waktu_masuk' => $waktuMasuk,
                'waktu_keluar' => $waktuKeluar,
                'durasi_jam' => $durasiJam,
                'total_bayar' => $totalBayar,
                'status' => 'completed'
            ]);
        }

        for ($i = 0; $i < 5; $i++) {
            Transaksi::create([
                'kendaraan_id' => $kendaraans->random()->id,
                'area_parkir_id' => $areas->random()->id,
                'petugas_id' => $petugas->random()->id,
                'waktu_masuk' => Carbon::now()->subHours(rand(1, 3)),
                'waktu_keluar' => null,
                'durasi_jam' => null,
                'total_bayar' => null,
                'status' => 'active'
            ]);
        }
    }
}