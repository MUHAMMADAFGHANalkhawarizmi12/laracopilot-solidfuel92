<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tarif;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $tarifs = Tarif::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.tarif.index', compact('tarifs'));
    }

    public function create()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        return view('admin.tarif.create');
    }

    public function store(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam' => 'required|numeric|min:0'
        ]);

        $tarif = Tarif::create([
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'tarif_per_jam' => $request->tarif_per_jam
        ]);

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => 'Menambah tarif: ' . ucfirst($tarif->jenis_kendaraan) . ' - Rp ' . number_format($tarif->tarif_per_jam, 0, ',', '.'),
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil ditambahkan!');
    }

    public function edit($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $tarif = Tarif::findOrFail($id);
        return view('admin.tarif.edit', compact('tarif'));
    }

    public function update(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam' => 'required|numeric|min:0'
        ]);

        $tarif = Tarif::findOrFail($id);
        $tarif->update([
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'tarif_per_jam' => $request->tarif_per_jam
        ]);

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => 'Mengupdate tarif: ' . ucfirst($tarif->jenis_kendaraan),
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil diupdate!');
    }

    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $tarif = Tarif::findOrFail($id);
        $tarifName = ucfirst($tarif->jenis_kendaraan);
        $tarif->delete();

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => 'Menghapus tarif: ' . $tarifName,
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil dihapus!');
    }
}