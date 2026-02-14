<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\LogActivity;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $kendaraans = Kendaraan::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        return view('admin.kendaraan.create');
    }

    public function store(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'nomor_polisi' => 'required|string|max:20|unique:kendaraans,nomor_polisi',
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'merk' => 'required|string|max:255',
            'warna' => 'required|string|max:50'
        ]);

        $kendaraan = Kendaraan::create($validated);

        LogActivity::create([
            'user_id' => session('user_id'),
            'activity' => 'Kendaraan created',
            'description' => "Admin added vehicle {$kendaraan->nomor_polisi}"
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan');
    }

    public function edit($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $kendaraan = Kendaraan::findOrFail($id);
        return view('admin.kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $kendaraan = Kendaraan::findOrFail($id);

        $validated = $request->validate([
            'nomor_polisi' => 'required|string|max:20|unique:kendaraans,nomor_polisi,' . $id,
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'merk' => 'required|string|max:255',
            'warna' => 'required|string|max:50'
        ]);

        $kendaraan->update($validated);

        LogActivity::create([
            'user_id' => session('user_id'),
            'activity' => 'Kendaraan updated',
            'description' => "Admin updated vehicle {$kendaraan->nomor_polisi}"
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil diupdate');
    }

    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $kendaraan = Kendaraan::findOrFail($id);
        $nomorPolisi = $kendaraan->nomor_polisi;
        $kendaraan->delete();

        LogActivity::create([
            'user_id' => session('user_id'),
            'activity' => 'Kendaraan deleted',
            'description' => "Admin deleted vehicle {$nomorPolisi}"
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil dihapus');
    }
}