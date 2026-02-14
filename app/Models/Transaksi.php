<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'kendaraan_id',
        'area_parkir_id',
        'petugas_id',
        'waktu_masuk',
        'waktu_keluar',
        'durasi_jam',
        'total_bayar',
        'status'
    ];

    protected $casts = [
        'waktu_masuk' => 'datetime',
        'waktu_keluar' => 'datetime',
        'durasi_jam' => 'integer',
        'total_bayar' => 'decimal:2'
    ];

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function areaParkir()
    {
        return $this->belongsTo(AreaParkir::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}