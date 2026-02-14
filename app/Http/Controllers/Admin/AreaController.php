<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AreaParkir;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class AreaController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $areas = AreaParkir::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.area.index', compact('areas'));
    }

    public function create()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        return view('admin.area.create');
    }

    public function store(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $request->validate([
            'nama_area' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1'
        ]);

        $area = AreaParkir::create([
            'nama_area' => $request->nama_area,
            'kapasitas' => $request->kapasitas,
            'terisi' => 0
        ]);

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => 'Menambah area parkir: ' . $area->nama_area,
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.area.index')->with('success', 'Area parkir berhasil ditambahkan!');
    }

    public function edit($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $area = AreaParkir::findOrFail($id);
        return view('admin.area.edit', compact('area'));
    }

    public function update(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $request->validate([
            'nama_area' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1'
        ]);

        $area = AreaParkir::findOrFail($id);
        $area->update([
            'nama_area' => $request->nama_area,
            'kapasitas' => $request->kapasitas
        ]);

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => 'Mengupdate area parkir: ' . $area->nama_area,
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.area.index')->with('success', 'Area parkir berhasil diupdate!');
    }

    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $area = AreaParkir::findOrFail($id);
        $areaName = $area->nama_area;
        $area->delete();

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => 'Menghapus area parkir: ' . $areaName,
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.area.index')->with('success', 'Area parkir berhasil dihapus!');
    }
}