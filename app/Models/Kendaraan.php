<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    protected $fillable = [
        'nomor_polisi',
        'jenis_kendaraan',
        'merk',
        'warna'
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}