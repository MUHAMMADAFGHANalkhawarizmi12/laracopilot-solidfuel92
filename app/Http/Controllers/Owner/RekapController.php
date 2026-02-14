<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'owner') {
            return redirect()->route('login');
        }

        $transaksis = Transaksi::with(['kendaraan', 'areaParkir', 'user'])
            ->where('status', 'selesai')
            ->orderBy('waktu_keluar', 'desc')
            ->paginate(20);

        $totalRevenue = Transaksi::where('status', 'selesai')->sum('biaya_total');

        return view('owner.rekap.index', compact('transaksis', 'totalRevenue'));
    }

    public function filter(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'owner') {
            return redirect()->route('login');
        }

        $query = Transaksi::with(['kendaraan', 'areaParkir', 'user'])
            ->where('status', 'selesai');

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('waktu_keluar', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        } elseif ($request->filled('period')) {
            switch ($request->period) {
                case 'today':
                    $query->whereDate('waktu_keluar', today());
                    break;
                case 'week':
                    $query->whereBetween('waktu_keluar', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ]);
                    break;
                case 'month':
                    $query->whereMonth('waktu_keluar', now()->month)
                        ->whereYear('waktu_keluar', now()->year);
                    break;
                case 'year':
                    $query->whereYear('waktu_keluar', now()->year);
                    break;
            }
        }

        $transaksis = $query->orderBy('waktu_keluar', 'desc')->paginate(20);
        $totalRevenue = $query->sum('biaya_total');

        return view('owner.rekap.index', compact('transaksis', 'totalRevenue'));
    }
}