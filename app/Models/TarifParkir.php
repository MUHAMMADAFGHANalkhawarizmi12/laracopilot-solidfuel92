<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifParkir extends Model
{
    protected $fillable = [
        'jenis_kendaraan',
        'tarif_per_jam',
        'denda_kehilangan'
    ];

    protected $casts = [
        'tarif_per_jam' => 'decimal:2',
        'denda_kehilangan' => 'decimal:2'
    ];
}