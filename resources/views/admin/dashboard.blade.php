@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Users</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalUsers }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-users text-2xl text-blue-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Area Parkir</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalAreas }}</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-map-marked-alt text-2xl text-green-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Kendaraan</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalKendaraan }}</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="fas fa-car text-2xl text-purple-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Transaksi</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalTransaksi }}</p>
            </div>
            <div class="bg-yellow-100 p-3 rounded-full">
                <i class="fas fa-exchange-alt text-2xl text-yellow-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Parkir Aktif</p>
                <p class="text-3xl font-bold text-gray-800">{{ $activeParking }}</p>
            </div>
            <div class="bg-red-100 p-3 rounded-full">
                <i class="fas fa-parking text-2xl text-red-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-indigo-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Pendapatan Hari Ini</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-indigo-100 p-3 rounded-full">
                <i class="fas fa-money-bill-wave text-2xl text-indigo-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <a href="{{ route('admin.users.create') }}" class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
        <i class="fas fa-user-plus text-3xl mb-3"></i>
        <h3 class="text-lg font-bold">Tambah User</h3>
        <p class="text-sm opacity-90">Buat user baru</p>
    </a>

    <a href="{{ route('admin.tarif.create') }}" class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
        <i class="fas fa-tags text-3xl mb-3"></i>
        <h3 class="text-lg font-bold">Tambah Tarif</h3>
        <p class="text-sm opacity-90">Atur tarif parkir</p>
    </a>

    <a href="{{ route('admin.area.create') }}" class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
        <i class="fas fa-map-marker-alt text-3xl mb-3"></i>
        <h3 class="text-lg font-bold">Tambah Area</h3>
        <p class="text-sm opacity-90">Area parkir baru</p>
    </a>

    <a href="{{ route('admin.kendaraan.create') }}" class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-6 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
        <i class="fas fa-car text-3xl mb-3"></i>
        <h3 class="text-lg font-bold">Tambah Kendaraan</h3>
        <p class="text-sm opacity-90">Daftarkan kendaraan</p>
    </a>
</div>
@endsection
