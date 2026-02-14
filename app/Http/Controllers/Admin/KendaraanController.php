<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class KendaraanController extends Controller
{
    public function index()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $kendaraans = Kendaraan::with('user')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $users = User::where('status_aktif', true)->get();
        return view('admin.kendaraan.create', compact('users'));
    }

    public function store(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'plat_nomor' => 'required|string|max:20|unique:tb_kendaraan,plat_nomor',
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'warna' => 'required|string|max:50',
            'pemilik' => 'required|string|max:255',
            'id_user' => 'required|exists:tb_user,id_user'
        ]);

        $kendaraan = Kendaraan::create($validated);

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => "Admin menambah kendaraan {$kendaraan->plat_nomor}",
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan');
    }

    public function edit($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $kendaraan = Kendaraan::findOrFail($id);
        $users = User::where('status_aktif', true)->get();
        return view('admin.kendaraan.edit', compact('kendaraan', 'users'));
    }

    public function update(Request $request, $id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $kendaraan = Kendaraan::findOrFail($id);

        $validated = $request->validate([
            'plat_nomor' => 'required|string|max:20|unique:tb_kendaraan,plat_nomor,' . $id . ',id_kendaraan',
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'warna' => 'required|string|max:50',
            'pemilik' => 'required|string|max:255',
            'id_user' => 'required|exists:tb_user,id_user'
        ]);

        $kendaraan->update($validated);

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => "Admin mengupdate kendaraan {$kendaraan->plat_nomor}",
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil diupdate');
    }

    public function destroy($id)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $kendaraan = Kendaraan::findOrFail($id);
        $platNomor = $kendaraan->plat_nomor;
        $kendaraan->delete();

        LogAktivitas::create([
            'id_user' => session('user_id'),
            'aktivitas' => "Admin menghapus kendaraan {$platNomor}",
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil dihapus');
    }
}