<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AreaParkir;
use App\Models\Kendaraan;
use App\Models\Transaksi;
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
        $totalTransaksi = Transaksi::count();
        $activeParking = Transaksi::where('status', 'aktif')->count();
        $todayRevenue = Transaksi::where('status', 'selesai')
            ->whereDate('waktu_keluar', today())
            ->sum('biaya_total');

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAreas',
            'totalKendaraan',
            'totalTransaksi',
            'activeParking',
            'todayRevenue'
        ));
    }

    public function profile()
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $user = User::find(session('user_id'));
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        if (!session('user_logged_in') || session('user_role') !== 'admin') {
            return redirect()->route('login');
        }

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . session('user_id') . ',id_user',
            'password' => 'nullable|min:6|confirmed'
        ]);

        $user = User::find(session('user_id'));
        $user->nama_lengkap = $request->nama_lengkap;
        $user->username = $request->username;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        session(['user_name' => $user->nama_lengkap]);

        return redirect()->route('admin.profile')->with('success', 'Profile berhasil diupdate!');
    }
}