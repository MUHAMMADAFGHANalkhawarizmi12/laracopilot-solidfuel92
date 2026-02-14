<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\AreaParkir;

class PetugasController extends Controller
{
    public function dashboard()
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $activeParking = Transaksi::whereNull('waktu_keluar')->count();
        $todayCheckin = Transaksi::whereDate('waktu_masuk', today())->count();
        $todayCheckout = Transaksi::whereDate('waktu_keluar', today())->count();
        $todayRevenue = Transaksi::whereDate('waktu_keluar', today())
            ->whereNotNull('waktu_keluar')
            ->sum('total_bayar');

        $recentTransactions = Transaksi::with(['kendaraan', 'areaParkir'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('petugas.dashboard', compact(
            'activeParking', 'todayCheckin', 'todayCheckout', 
            'todayRevenue', 'recentTransactions'
        ));
    }
}