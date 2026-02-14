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

        $validated = $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam' => 'required|numeric|min:0'
        ]);

        $tarif = Tarif::create($validated);

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => "Admin menambah tarif {$tarif->jenis_kendaraan}",
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif parkir berhasil ditambahkan');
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

        $tarif = Tarif::findOrFail($id);

        $validated = $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam' => 'required|numeric|min:0'
        ]);

        $tarif->update($validated);

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => "Admin mengupdate tarif {$tarif->jenis_kendaraan}",
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif parkir berhasil diupdate');
    }

    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $tarif = Tarif::findOrFail($id);
        $jenisKendaraan = $tarif->jenis_kendaraan;
        $tarif->delete();

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => "Admin menghapus tarif {$jenisKendaraan}",
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif parkir berhasil dihapus');
    }
}