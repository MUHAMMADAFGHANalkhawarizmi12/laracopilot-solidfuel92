<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\AreaParkir;
use App\Models\Tarif;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $transaksis = Transaksi::with(['kendaraan', 'areaParkir', 'tarif'])
            ->orderBy('waktu_masuk', 'desc')
            ->paginate(15);

        return view('petugas.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $kendaraans = Kendaraan::all();
        $areas = AreaParkir::whereRaw('terisi < kapasitas')->get();
        $tarifs = Tarif::all();

        return view('petugas.transaksi.create', compact('kendaraans', 'areas', 'tarifs'));
    }

    public function store(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $request->validate([
            'id_kendaraan' => 'required|exists:kendaraan,id_kendaraan',
            'id_area' => 'required|exists:area_parkir,id_area',
            'id_tarif' => 'required|exists:tarif,id_tarif'
        ]);

        $area = AreaParkir::findOrFail($request->id_area);
        if ($area->terisi >= $area->kapasitas) {
            return back()->withErrors(['id_area' => 'Area parkir sudah penuh!']);
        }

        $transaksi = Transaksi::create([
            'id_kendaraan' => $request->id_kendaraan,
            'id_area' => $request->id_area,
            'id_tarif' => $request->id_tarif,
            'id_user' => session('user_id'),
            'waktu_masuk' => now(),
            'status' => 'aktif'
        ]);

        $area->increment('terisi');

        $kendaraan = Kendaraan::find($request->id_kendaraan);
        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => 'Check-in kendaraan: ' . $kendaraan->plat_nomor . ' di ' . $area->nama_area,
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('petugas.transaksi.index')->with('success', 'Kendaraan berhasil di-check-in!');
    }

    public function checkout($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $transaksi = Transaksi::with(['kendaraan', 'areaParkir', 'tarif'])->findOrFail($id);

        if ($transaksi->status !== 'aktif') {
            return redirect()->route('petugas.transaksi.index')
                ->with('error', 'Transaksi sudah selesai!');
        }

        return view('petugas.transaksi.checkout', compact('transaksi'));
    }

    public function processCheckout($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $transaksi = Transaksi::with(['kendaraan', 'areaParkir', 'tarif'])->findOrFail($id);

        if ($transaksi->status !== 'aktif') {
            return redirect()->route('petugas.transaksi.index')
                ->with('error', 'Transaksi sudah selesai!');
        }

        $waktuKeluar = now();
        $waktuMasuk = $transaksi->waktu_masuk;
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
            'aktivitas' => 'Check-out kendaraan: ' . $transaksi->kendaraan->plat_nomor . ' - Rp ' . number_format($biayaTotal, 0, ',', '.'),
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('petugas.transaksi.struk', $transaksi->id_parkir)
            ->with('success', 'Kendaraan berhasil di-check-out!');
    }

    public function struk($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'petugas') {
            return redirect()->route('login');
        }

        $transaksi = Transaksi::with(['kendaraan', 'areaParkir', 'tarif', 'user'])->findOrFail($id);

        if ($transaksi->status !== 'selesai') {
            return redirect()->route('petugas.transaksi.index')
                ->with('error', 'Transaksi belum selesai!');
        }

        return view('petugas.transaksi.struk', compact('transaksi'));
    }
}