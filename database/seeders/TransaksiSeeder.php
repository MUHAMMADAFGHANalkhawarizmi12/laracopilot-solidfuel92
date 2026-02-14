<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\AreaParkir;
use App\Models\User;
use App\Models\Tarif;
use Carbon\Carbon;

class TransaksiSeeder extends Seeder
{
    public function run()
    {
        $kendaraans = Kendaraan::all();
        $areas = AreaParkir::all();
        $petugas = User::where('role', 'petugas')->get();
        $tarifs = Tarif::all();

        for ($i = 0; $i < 15; $i++) {
            $waktuMasuk = Carbon::now()->subDays(rand(1, 10))->subHours(rand(1, 8));
            $waktuKeluar = (clone $waktuMasuk)->addHours(rand(1, 6));
            $durasiJam = ceil($waktuKeluar->diffInHours($waktuMasuk));
            $durasiJam = $durasiJam < 1 ? 1 : $durasiJam;
            
            $kendaraan = $kendaraans->random();
            $tarif = $tarifs->where('jenis_kendaraan', $kendaraan->jenis_kendaraan)->first();
            $biayaTotal = $tarif->tarif_per_jam * $durasiJam;

            Transaksi::create([
                'id_kendaraan' => $kendaraan->id_kendaraan,
                'id_area' => $areas->random()->id_area,
                'id_user' => $petugas->random()->id_user,
                'id_tarif' => $tarif->id_tarif,
                'waktu_masuk' => $waktuMasuk,
                'waktu_keluar' => $waktuKeluar,
                'durasi_jam' => $durasiJam,
                'biaya_total' => $biayaTotal,
                'status' => 'selesai'
            ]);
        }

        for ($i = 0; $i < 5; $i++) {
            $kendaraan = $kendaraans->random();
            $tarif = $tarifs->where('jenis_kendaraan', $kendaraan->jenis_kendaraan)->first();
            $area = $areas->random();

            Transaksi::create([
                'id_kendaraan' => $kendaraan->id_kendaraan,
                'id_area' => $area->id_area,
                'id_user' => $petugas->random()->id_user,
                'id_tarif' => $tarif->id_tarif,
                'waktu_masuk' => Carbon::now()->subHours(rand(1, 3)),
                'waktu_keluar' => null,
                'durasi_jam' => null,
                'biaya_total' => null,
                'status' => 'aktif'
            ]);

            $area->increment('terisi');
        }
    }
}