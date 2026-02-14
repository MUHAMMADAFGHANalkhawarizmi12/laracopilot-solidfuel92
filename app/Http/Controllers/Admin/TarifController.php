<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TarifParkir;
use App\Models\LogActivity;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $tarifs = TarifParkir::orderBy('created_at', 'desc')->paginate(15);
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
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'tarif_per_jam' => 'required|numeric|min:0',
            'denda_kehilangan' => 'required|numeric|min:0'
        ]);

        $tarif = TarifParkir::create($validated);

        LogActivity::create([
            'user_id' => session('user_id'),
            'activity' => 'Tarif created',
            'description' => "Admin created tarif for {$tarif->jenis_kendaraan}"
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif parkir berhasil ditambahkan');
    }

    public function edit($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $tarif = TarifParkir::findOrFail($id);
        return view('admin.tarif.edit', compact('tarif'));
    }

    public function update(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $tarif = TarifParkir::findOrFail($id);

        $validated = $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'tarif_per_jam' => 'required|numeric|min:0',
            'denda_kehilangan' => 'required|numeric|min:0'
        ]);

        $tarif->update($validated);

        LogActivity::create([
            'user_id' => session('user_id'),
            'activity' => 'Tarif updated',
            'description' => "Admin updated tarif for {$tarif->jenis_kendaraan}"
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif parkir berhasil diupdate');
    }

    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $tarif = TarifParkir::findOrFail($id);
        $jenisKendaraan = $tarif->jenis_kendaraan;
        $tarif->delete();

        LogActivity::create([
            'user_id' => session('user_id'),
            'activity' => 'Tarif deleted',
            'description' => "Admin deleted tarif for {$jenisKendaraan}"
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif parkir berhasil dihapus');
    }
}