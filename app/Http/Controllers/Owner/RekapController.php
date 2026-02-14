<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RekapController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'owner') {
            return redirect()->route('login');
        }

        $transaksis = Transaksi::with(['kendaraan', 'areaParkir', 'petugas'])
            ->whereNotNull('waktu_keluar')
            ->orderBy('waktu_keluar', 'desc')
            ->paginate(15);

        $totalRevenue = $transaksis->sum('total_bayar');

        return view('owner.rekap.index', compact('transaksis', 'totalRevenue'));
    }

    public function filter(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'owner') {
            return redirect()->route('login');
        }

        $query = Transaksi::with(['kendaraan', 'areaParkir', 'petugas'])
            ->whereNotNull('waktu_keluar');

        if ($request->filled('start_date')) {
            $query->whereDate('waktu_keluar', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('waktu_keluar', '<=', $request->end_date);
        }

        if ($request->filled('period')) {
            switch ($request->period) {
                case 'today':
                    $query->whereDate('waktu_keluar', today());
                    break;
                case 'week':
                    $query->whereBetween('waktu_keluar', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('waktu_keluar', Carbon::now()->month)
                          ->whereYear('waktu_keluar', Carbon::now()->year);
                    break;
                case 'year':
                    $query->whereYear('waktu_keluar', Carbon::now()->year);
                    break;
            }
        }

        $transaksis = $query->orderBy('waktu_keluar', 'desc')->paginate(15);
        $totalRevenue = $query->sum('total_bayar');

        return view('owner.rekap.index', compact('transaksis', 'totalRevenue'));
    }
}