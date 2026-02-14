<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kendaraan;

class KendaraanSeeder extends Seeder
{
    public function run()
    {
        $kendaraans = [
            ['nomor_polisi' => 'B 1234 ABC', 'jenis_kendaraan' => 'motor', 'merk' => 'Honda Beat', 'warna' => 'Merah'],
            ['nomor_polisi' => 'B 2345 DEF', 'jenis_kendaraan' => 'motor', 'merk' => 'Yamaha Mio', 'warna' => 'Hitam'],
            ['nomor_polisi' => 'B 3456 GHI', 'jenis_kendaraan' => 'motor', 'merk' => 'Suzuki Satria', 'warna' => 'Biru'],
            ['nomor_polisi' => 'B 4567 JKL', 'jenis_kendaraan' => 'mobil', 'merk' => 'Toyota Avanza', 'warna' => 'Silver'],
            ['nomor_polisi' => 'B 5678 MNO', 'jenis_kendaraan' => 'mobil', 'merk' => 'Honda Jazz', 'warna' => 'Putih'],
            ['nomor_polisi' => 'B 6789 PQR', 'jenis_kendaraan' => 'motor', 'merk' => 'Kawasaki Ninja', 'warna' => 'Hijau'],
            ['nomor_polisi' => 'B 7890 STU', 'jenis_kendaraan' => 'mobil', 'merk' => 'Suzuki Ertiga', 'warna' => 'Abu-abu'],
            ['nomor_polisi' => 'B 8901 VWX', 'jenis_kendaraan' => 'motor', 'merk' => 'Honda Vario', 'warna' => 'Merah'],
            ['nomor_polisi' => 'B 9012 YZA', 'jenis_kendaraan' => 'mobil', 'merk' => 'Daihatsu Xenia', 'warna' => 'Hitam'],
            ['nomor_polisi' => 'B 1011 BCD', 'jenis_kendaraan' => 'motor', 'merk' => 'Yamaha Nmax', 'warna' => 'Biru'],
            ['nomor_polisi' => 'B 1112 EFG', 'jenis_kendaraan' => 'mobil', 'merk' => 'Toyota Innova', 'warna' => 'Silver'],
            ['nomor_polisi' => 'B 1213 HIJ', 'jenis_kendaraan' => 'motor', 'merk' => 'Honda PCX', 'warna' => 'Putih'],
            ['nomor_polisi' => 'B 1314 KLM', 'jenis_kendaraan' => 'mobil', 'merk' => 'Mitsubishi Pajero', 'warna' => 'Hitam'],
            ['nomor_polisi' => 'B 1415 NOP', 'jenis_kendaraan' => 'motor', 'merk' => 'Suzuki GSX', 'warna' => 'Biru'],
            ['nomor_polisi' => 'B 1516 QRS', 'jenis_kendaraan' => 'mobil', 'merk' => 'Honda CRV', 'warna' => 'Merah'],
            ['nomor_polisi' => 'B 1617 TUV', 'jenis_kendaraan' => 'motor', 'merk' => 'Yamaha Aerox', 'warna' => 'Hijau'],
            ['nomor_polisi' => 'B 1718 WXY', 'jenis_kendaraan' => 'mobil', 'merk' => 'Toyota Fortuner', 'warna' => 'Abu-abu'],
            ['nomor_polisi' => 'B 1819 ZAB', 'jenis_kendaraan' => 'motor', 'merk' => 'Kawasaki KLX', 'warna' => 'Kuning'],
            ['nomor_polisi' => 'B 1920 CDE', 'jenis_kendaraan' => 'mobil', 'merk' => 'Nissan Livina', 'warna' => 'Coklat'],
            ['nomor_polisi' => 'B 2021 FGH', 'jenis_kendaraan' => 'motor', 'merk' => 'Honda Supra', 'warna' => 'Merah']
        ];

        foreach ($kendaraans as $kendaraan) {
            Kendaraan::create($kendaraan);
        }
    }
}