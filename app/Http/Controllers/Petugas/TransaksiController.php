<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\AreaParkir;
use App\Models\TarifParkir;
use App\Models\LogActivity;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $transaksis = Transaksi::with(['kendaraan', 'areaParkir'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('petugas.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $kendaraans = Kendaraan::all();
        $areas = AreaParkir::all();

        return view('petugas.transaksi.create', compact('kendaraans', 'areas'));
    }

    public function store(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'kendaraan_id' => 'required|exists:kendaraans,id',
            'area_parkir_id' => 'required|exists:area_parkirs,id'
        ]);

        $transaksi = Transaksi::create([
            'kendaraan_id' => $validated['kendaraan_id'],
            'area_parkir_id' => $validated['area_parkir_id'],
            'petugas_id' => session('user_id'),
            'waktu_masuk' => now(),
            'status' => 'active'
        ]);

        LogActivity::create([
            'user_id' => session('user_id'),
            'activity' => 'Check-in processed',
            'description' => "Petugas processed check-in for transaction #{$transaksi->id}"
        ]);

        return redirect()->route('petugas.transaksi.index')->with('success', 'Kendaraan berhasil masuk parkir');
    }

    public function checkout($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $transaksi = Transaksi::with(['kendaraan', 'areaParkir'])->findOrFail($id);

        if ($transaksi->waktu_keluar) {
            return redirect()->route('petugas.transaksi.index')->with('error', 'Transaksi sudah selesai');
        }

        return view('petugas.transaksi.checkout', compact('transaksi'));
    }

    public function processCheckout(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $transaksi = Transaksi::with('kendaraan')->findOrFail($id);

        if ($transaksi->waktu_keluar) {
            return redirect()->route('petugas.transaksi.index')->with('error', 'Transaksi sudah selesai');
        }

        $waktuKeluar = now();
        $waktuMasuk = Carbon::parse($transaksi->waktu_masuk);
        $durasiJam = $waktuKeluar->diffInHours($waktuMasuk);
        $durasiJam = $durasiJam < 1 ? 1 : $durasiJam;

        $tarif = TarifParkir::where('jenis_kendaraan', $transaksi->kendaraan->jenis_kendaraan)->first();
        $totalBayar = $tarif ? $tarif->tarif_per_jam * $durasiJam : 0;

        $transaksi->update([
            'waktu_keluar' => $waktuKeluar,
            'durasi_jam' => $durasiJam,
            'total_bayar' => $totalBayar,
            'status' => 'completed'
        ]);

        LogActivity::create([
            'user_id' => session('user_id'),
            'activity' => 'Check-out processed',
            'description' => "Petugas processed check-out for transaction #{$transaksi->id}, total: Rp " . number_format($totalBayar)
        ]);

        return redirect()->route('petugas.transaksi.struk', $transaksi->id);
    }

    public function printStruk($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $transaksi = Transaksi::with(['kendaraan', 'areaParkir', 'petugas'])->findOrFail($id);

        return view('petugas.transaksi.struk', compact('transaksi'));
    }
}