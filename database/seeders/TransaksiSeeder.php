<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\AreaParkir;
use App\Models\Tarif;
use App\Models\User;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $kendaraans = Kendaraan::all();
        $areas = AreaParkir::all();
        $tarifs = Tarif::all();
        $petugas = User::where('role', 'petugas')->get();

        for ($i = 0; $i < 50; $i++) {
            $kendaraan = $kendaraans->random();
            $area = $areas->random();
            
            $tarifType = match($kendaraan->jenis_kendaraan) {
                'motor' => 'motor',
                'mobil' => 'mobil',
                default => 'lainnya'
            };
            $tarif = $tarifs->where('jenis_kendaraan', $tarifType)->first();
            
            $waktuMasuk = now()->subDays(rand(0, 30))->subHours(rand(1, 10));
            $status = rand(1, 10) > 3 ? 'selesai' : 'aktif';
            
            $transaksi = [
                'id_kendaraan' => $kendaraan->id_kendaraan,
                'id_area' => $area->id_area,
                'id_tarif' => $tarif->id_tarif,
                'id_user' => $petugas->random()->id_user,
                'waktu_masuk' => $waktuMasuk,
                'status' => $status,
            ];

            if ($status === 'selesai') {
                $durasiJam = rand(1, 8);
                $waktuKeluar = $waktuMasuk->copy()->addHours($durasiJam);
                $biayaTotal = $tarif->tarif_per_jam * $durasiJam;
                
                $transaksi['waktu_keluar'] = $waktuKeluar;
                $transaksi['durasi_jam'] = $durasiJam;
                $transaksi['biaya_total'] = $biayaTotal;
            } else {
                $area->increment('terisi');
            }

            Transaksi::create($transaksi);
        }
    }
}