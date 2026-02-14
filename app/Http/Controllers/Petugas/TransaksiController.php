<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\AreaParkir;
use App\Models\Tarif;
use App\Models\LogAktivitas;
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
        $areas = AreaParkir::where('terisi', '<', AreaParkir::raw('kapasitas'))->get();
        $tarifs = Tarif::all();

        return view('petugas.transaksi.create', compact('kendaraans', 'areas', 'tarifs'));
    }

    public function store(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'id_kendaraan' => 'required|exists:tb_kendaraan,id_kendaraan',
            'id_area' => 'required|exists:tb_area_parkir,id_area',
            'id_tarif' => 'required|exists:tb_tarif,id_tarif'
        ]);

        $area = AreaParkir::findOrFail($validated['id_area']);
        
        if ($area->terisi >= $area->kapasitas) {
            return back()->withErrors(['id_area' => 'Area parkir penuh'])->withInput();
        }

        $transaksi = Transaksi::create([
            'id_kendaraan' => $validated['id_kendaraan'],
            'id_area' => $validated['id_area'],
            'id_tarif' => $validated['id_tarif'],
            'id_user' => session('user_id'),
            'waktu_masuk' => now(),
            'status' => 'aktif'
        ]);

        $area->increment('terisi');

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => "Petugas memproses check-in transaksi #{$transaksi->id_parkir}",
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('petugas.transaksi.index')->with('success', 'Kendaraan berhasil masuk parkir');
    }

    public function checkout($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $transaksi = Transaksi::with(['kendaraan', 'areaParkir', 'tarif'])->findOrFail($id);

        if ($transaksi->status === 'selesai') {
            return redirect()->route('petugas.transaksi.index')->with('error', 'Transaksi sudah selesai');
        }

        return view('petugas.transaksi.checkout', compact('transaksi'));
    }

    public function processCheckout(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $transaksi = Transaksi::with(['kendaraan', 'tarif', 'areaParkir'])->findOrFail($id);

        if ($transaksi->status === 'selesai') {
            return redirect()->route('petugas.transaksi.index')->with('error', 'Transaksi sudah selesai');
        }

        $waktuKeluar = now();
        $waktuMasuk = Carbon::parse($transaksi->waktu_masuk);
        $durasiJam = ceil($waktuKeluar->diffInHours($waktuMasuk));
        $durasiJam = $durasiJam < 1 ? 1 : $durasiJam;

        $biayaTotal = $transaksi->tarif->tarif_per_jam * $durasiJam;

        $transaksi->update([
            'waktu_keluar' => $waktuKeluar,
            'durasi_jam' => $durasiJam,
            'biaya_total' => $biayaTotal,
            'status' => 'selesai'
        ]);

        $transaksi->areaParkir->decrement('terisi');

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => "Petugas memproses check-out transaksi #{$transaksi->id_parkir}",
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('petugas.transaksi.struk', $transaksi->id_parkir);
    }

    public function printStruk($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $transaksi = Transaksi::with(['kendaraan', 'areaParkir', 'user', 'tarif'])->findOrFail($id);

        return view('petugas.transaksi.struk', compact('transaksi'));
    }
}