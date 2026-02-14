@extends('layouts.petugas')

@section('title', 'Petugas Dashboard')
@section('page-title', 'Dashboard Petugas')

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Parkir Aktif</p>
                <p class="text-3xl font-bold text-gray-800">{{ $activeParking }}</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-parking text-2xl text-green-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Check-in Hari Ini</p>
                <p class="text-3xl font-bold text-gray-800">{{ $todayCheckin }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-sign-in-alt text-2xl text-blue-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Check-out Hari Ini</p>
                <p class="text-3xl font-bold text-gray-800">{{ $todayCheckout }}</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="fas fa-sign-out-alt text-2xl text-purple-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Pendapatan Hari Ini</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-orange-100 p-3 rounded-full">
                <i class="fas fa-money-bill-wave text-2xl text-orange-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <a href="{{ route('petugas.transaksi.create') }}" class="bg-gradient-to-br from-green-500 to-green-600 text-white p-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
        <i class="fas fa-car text-4xl mb-3"></i>
        <h3 class="text-2xl font-bold mb-2">Check-in Kendaraan</h3>
        <p class="opacity-90">Proses kendaraan masuk parkir</p>
    </a>

    <a href="{{ route('petugas.transaksi.index') }}" class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
        <i class="fas fa-list text-4xl mb-3"></i>
        <h3 class="text-2xl font-bold mb-2">Daftar Transaksi</h3>
        <p class="opacity-90">Lihat semua transaksi parkir</p>
    </a>
</div>

<!-- Recent Transactions -->
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold">Transaksi Terbaru</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Plat Nomor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Area</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu Masuk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($recentTransactions as $transaksi)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-bold">{{ $transaksi->kendaraan->plat_nomor ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $transaksi->areaParkir->nama_area ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm">{{ $transaksi->waktu_masuk->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            {{ $transaksi->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($transaksi->status) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
