<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;

class OwnerController extends Controller
{
    public function dashboard()
    {
        if (!session('user_logged_in') || session('user_role') !== 'owner') {
            return redirect()->route('login');
        }

        $todayRevenue = Transaksi::where('status', 'selesai')
            ->whereDate('waktu_keluar', today())
            ->sum('biaya_total');

        $monthRevenue = Transaksi::where('status', 'selesai')
            ->whereMonth('waktu_keluar', now()->month)
            ->whereYear('waktu_keluar', now()->year)
            ->sum('biaya_total');

        $yearRevenue = Transaksi::where('status', 'selesai')
            ->whereYear('waktu_keluar', now()->year)
            ->sum('biaya_total');

        $totalTransactions = Transaksi::where('status', 'selesai')->count();

        return view('owner.dashboard', compact(
            'todayRevenue',
            'monthRevenue',
            'yearRevenue',
            'totalTransactions'
        ));
    }
}