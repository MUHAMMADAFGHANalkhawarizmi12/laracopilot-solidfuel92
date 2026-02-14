<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AreaParkir;
use App\Models\LogActivity;
use Illuminate\Http\Request;

class AreaParkirController extends Controller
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

        $validated = $request->validate([
            'nama_area' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'lokasi' => 'required|string|max:255'
        ]);

        $area = AreaParkir::create($validated);

        LogActivity::create([
            'user_id' => session('user_id'),
            'activity' => 'Area parkir created',
            'description' => "Admin created parking area {$area->nama_area}"
        ]);

        return redirect()->route('admin.area.index')->with('success', 'Area parkir berhasil ditambahkan');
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

        $area = AreaParkir::findOrFail($id);

        $validated = $request->validate([
            'nama_area' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'lokasi' => 'required|string|max:255'
        ]);

        $area->update($validated);

        LogActivity::create([
            'user_id' => session('user_id'),
            'activity' => 'Area parkir updated',
            'description' => "Admin updated parking area {$area->nama_area}"
        ]);

        return redirect()->route('admin.area.index')->with('success', 'Area parkir berhasil diupdate');
    }

    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $area = AreaParkir::findOrFail($id);
        $namaArea = $area->nama_area;
        $area->delete();

        LogActivity::create([
            'user_id' => session('user_id'),
            'activity' => 'Area parkir deleted',
            'description' => "Admin deleted parking area {$namaArea}"
        ]);

        return redirect()->route('admin.area.index')->with('success', 'Area parkir berhasil dihapus');
    }
}