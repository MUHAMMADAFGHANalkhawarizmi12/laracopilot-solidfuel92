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
        $totalTransaksi = Transaksi::whereNotNull('waktu_keluar')->count();
        $activeParking = Transaksi::whereNull('waktu_keluar')->count();
        $todayRevenue = Transaksi::whereDate('created_at', today())
            ->whereNotNull('waktu_keluar')
            ->sum('total_bayar');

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
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6|confirmed'
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        session(['user_name' => $user->name, 'user_email' => $user->email]);

        return redirect()->route('admin.profile')->with('success', 'Profile berhasil diupdate');
    }
}