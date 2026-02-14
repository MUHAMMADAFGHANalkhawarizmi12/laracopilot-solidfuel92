<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Carbon\Carbon;

class OwnerController extends Controller
{
    public function dashboard()
    {
        if (!session('user_logged_in') || session('user_role') !== 'owner') {
            return redirect()->route('login');
        }

        $todayRevenue = Transaksi::whereDate('waktu_keluar', today())
            ->where('status', 'selesai')
            ->sum('biaya_total');

        $monthRevenue = Transaksi::whereMonth('waktu_keluar', Carbon::now()->month)
            ->whereYear('waktu_keluar', Carbon::now()->year)
            ->where('status', 'selesai')
            ->sum('biaya_total');

        $yearRevenue = Transaksi::whereYear('waktu_keluar', Carbon::now()->year)
            ->where('status', 'selesai')
            ->sum('biaya_total');

        $totalTransactions = Transaksi::where('status', 'selesai')->count();

        return view('owner.dashboard', compact(
            'todayRevenue', 'monthRevenue', 'yearRevenue', 'totalTransactions'
        ));
    }
}