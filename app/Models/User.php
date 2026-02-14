<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime'
    ];

    public function logActivities()
    {
        return $this->hasMany(LogActivity::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'petugas_id');
    }
}