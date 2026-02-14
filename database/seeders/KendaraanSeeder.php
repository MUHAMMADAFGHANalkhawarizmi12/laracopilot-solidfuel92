<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kendaraan;
use App\Models\User;

class KendaraanSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();

        $kendaraans = [
            ['plat_nomor' => 'B 1234 ABC', 'jenis_kendaraan' => 'motor', 'warna' => 'Merah', 'pemilik' => 'Budi Santoso', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 2345 DEF', 'jenis_kendaraan' => 'motor', 'warna' => 'Hitam', 'pemilik' => 'Ani Wijaya', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 3456 GHI', 'jenis_kendaraan' => 'motor', 'warna' => 'Biru', 'pemilik' => 'Candra Putra', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 4567 JKL', 'jenis_kendaraan' => 'mobil', 'warna' => 'Silver', 'pemilik' => 'Dewi Lestari', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 5678 MNO', 'jenis_kendaraan' => 'mobil', 'warna' => 'Putih', 'pemilik' => 'Eko Prasetyo', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 6789 PQR', 'jenis_kendaraan' => 'motor', 'warna' => 'Hijau', 'pemilik' => 'Fitri Handayani', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 7890 STU', 'jenis_kendaraan' => 'mobil', 'warna' => 'Abu-abu', 'pemilik' => 'Gunawan Setiawan', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 8901 VWX', 'jenis_kendaraan' => 'motor', 'warna' => 'Merah', 'pemilik' => 'Hana Pertiwi', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 9012 YZA', 'jenis_kendaraan' => 'mobil', 'warna' => 'Hitam', 'pemilik' => 'Irfan Hakim', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 1011 BCD', 'jenis_kendaraan' => 'motor', 'warna' => 'Biru', 'pemilik' => 'Joko Susilo', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 1112 EFG', 'jenis_kendaraan' => 'mobil', 'warna' => 'Silver', 'pemilik' => 'Kartika Sari', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 1213 HIJ', 'jenis_kendaraan' => 'motor', 'warna' => 'Putih', 'pemilik' => 'Lukman Hakim', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 1314 KLM', 'jenis_kendaraan' => 'mobil', 'warna' => 'Hitam', 'pemilik' => 'Maya Sinta', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 1415 NOP', 'jenis_kendaraan' => 'motor', 'warna' => 'Biru', 'pemilik' => 'Nanda Rizki', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 1516 QRS', 'jenis_kendaraan' => 'mobil', 'warna' => 'Merah', 'pemilik' => 'Oscar Wijaya', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 1617 TUV', 'jenis_kendaraan' => 'motor', 'warna' => 'Hijau', 'pemilik' => 'Putri Ayu', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 1718 WXY', 'jenis_kendaraan' => 'mobil', 'warna' => 'Abu-abu', 'pemilik' => 'Qori Ramadan', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 1819 ZAB', 'jenis_kendaraan' => 'lainnya', 'warna' => 'Kuning', 'pemilik' => 'Rina Melati', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 1920 CDE', 'jenis_kendaraan' => 'mobil', 'warna' => 'Coklat', 'pemilik' => 'Sandi Pratama', 'id_user' => $users->random()->id_user],
            ['plat_nomor' => 'B 2021 FGH', 'jenis_kendaraan' => 'motor', 'warna' => 'Merah', 'pemilik' => 'Tina Wulandari', 'id_user' => $users->random()->id_user]
        ];

        foreach ($kendaraans as $kendaraan) {
            Kendaraan::create($kendaraan);
        }
    }
}