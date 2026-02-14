<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\AreaParkir;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $totalUsers = User::count();
        $totalAreas = AreaParkir::count();
        $totalKendaraan = Kendaraan::count();
        $totalTransaksi = Transaksi::where('status', 'selesai')->count();
        $activeParking = Transaksi::where('status', 'aktif')->count();
        $todayRevenue = Transaksi::whereDate('waktu_keluar', today())
            ->where('status', 'selesai')
            ->sum('biaya_total');

        return view('admin.dashboard', compact(
            'totalUsers', 'totalAreas', 'totalKendaraan', 
            'totalTransaksi', 'activeParking', 'todayRevenue'
        ));
    }

    public function profile()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $user = User::findOrFail(session('user_id'));
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $user = User::findOrFail(session('user_id'));

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:tb_user,username,' . $user->id_user . ',id_user',
            'password' => 'nullable|min:6|confirmed'
        ]);

        $user->nama_lengkap = $validated['nama_lengkap'];
        $user->username = $validated['username'];
        
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        session(['user_name' => $user->nama_lengkap, 'username' => $user->username]);

        return redirect()->route('admin.profile')->with('success', 'Profile berhasil diupdate');
    }
}