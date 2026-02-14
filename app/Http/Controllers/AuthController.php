<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:tb_user,username',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,petugas,owner'
        ]);

        $user = User::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status_aktif' => true
        ]);

        LogAktivitas::create([
            'id_user' => $user->id_user,
            'aktivitas' => 'User melakukan registrasi',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required'
        ]);

        $user = User::where('username', $credentials['username'])->where('status_aktif', true)->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            session([
                'user_logged_in' => true,
                'user_id' => $user->id_user,
                'user_name' => $user->nama_lengkap,
                'username' => $user->username,
                'user_role' => $user->role
            ]);

            LogAktivitas::create([
                'id_user' => $user->id_user,
                'aktivitas' => 'User login ke sistem',
                'waktu_aktivitas' => now()
            ]);

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'petugas') {
                return redirect()->route('petugas.dashboard');
            } else {
                return redirect()->route('owner.dashboard');
            }
        }

        return back()->withErrors(['username' => 'Username atau password salah'])->withInput();
    }

    public function logout()
    {
        if (session('user_logged_in')) {
            $userId = session('user_id');
            
            LogAktivitas::create([
                'id_user' => $userId,
                'aktivitas' => 'User logout dari sistem',
                'waktu_aktivitas' => now()
            ]);
        }

        session()->flush();
        return redirect()->route('login')->with('success', 'Berhasil logout');
    }
}