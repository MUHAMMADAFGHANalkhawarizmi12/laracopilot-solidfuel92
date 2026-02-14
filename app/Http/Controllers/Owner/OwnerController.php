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
            ->whereNotNull('waktu_keluar')
            ->sum('total_bayar');

        $monthRevenue = Transaksi::whereMonth('waktu_keluar', Carbon::now()->month)
            ->whereYear('waktu_keluar', Carbon::now()->year)
            ->whereNotNull('waktu_keluar')
            ->sum('total_bayar');

        $yearRevenue = Transaksi::whereYear('waktu_keluar', Carbon::now()->year)
            ->whereNotNull('waktu_keluar')
            ->sum('total_bayar');

        $totalTransactions = Transaksi::whereNotNull('waktu_keluar')->count();

        return view('owner.dashboard', compact(
            'todayRevenue', 'monthRevenue', 'yearRevenue', 'totalTransactions'
        ));
    }
}