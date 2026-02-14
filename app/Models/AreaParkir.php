<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaParkir extends Model
{
    protected $fillable = [
        'nama_area',
        'kapasitas',
        'lokasi'
    ];

    protected $casts = [
        'kapasitas' => 'integer'
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}