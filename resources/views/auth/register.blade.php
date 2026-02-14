@extends('layouts.app')

@section('title', 'Register - Sistem Parkir')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-lg shadow-xl p-8">
            <div class="text-center mb-8">
                <i class="fas fa-user-plus text-5xl text-blue-600 mb-4"></i>
                <h2 class="text-3xl font-bold text-gray-900">Buat Akun Baru</h2>
                <p class="text-gray-600 mt-2">Daftar untuk menggunakan sistem</p>
            </div>

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" 
                           class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-blue-500" 
                           placeholder="Masukkan nama lengkap" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" 
                           class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-blue-500" 
                           placeholder="Masukkan username" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Password</label>
                    <input type="password" name="password" 
                           class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-blue-500" 
                           placeholder="Minimal 6 karakter" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" 
                           class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-blue-500" 
                           placeholder="Ulangi password" required>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Role</label>
                    <select name="role" class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:border-blue-500" required>
                        <option value="">Pilih Role</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="petugas" {{ old('role') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                        <option value="owner" {{ old('role') == 'owner' ? 'selected' : '' }}>Owner</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-600">Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-semibold">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
