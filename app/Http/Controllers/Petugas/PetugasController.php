<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;

class PetugasController extends Controller
{
    public function dashboard()
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $activeParking = Transaksi::where('status', 'aktif')->count();
        $todayCheckin = Transaksi::whereDate('waktu_masuk', today())->count();
        $todayCheckout = Transaksi::where('status', 'selesai')
            ->whereDate('waktu_keluar', today())
            ->count();
        $todayRevenue = Transaksi::where('status', 'selesai')
            ->whereDate('waktu_keluar', today())
            ->sum('biaya_total');
        $recentTransactions = Transaksi::with(['kendaraan', 'areaParkir'])
            ->orderBy('waktu_masuk', 'desc')
            ->take(10)
            ->get();

        return view('petugas.dashboard', compact(
            'activeParking',
            'todayCheckin',
            'todayCheckout',
            'todayRevenue',
            'recentTransactions'
        ));
    }
}