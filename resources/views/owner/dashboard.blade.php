@extends('layouts.owner')

@section('title', 'Owner Dashboard')
@section('page-title', 'Dashboard Owner')

@section('content')
<!-- KPI Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Pendapatan Hari Ini</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-calendar-day text-2xl text-blue-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Pendapatan Bulan Ini</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-calendar-alt text-2xl text-green-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Pendapatan Tahun Ini</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($yearRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="bg-purple-100 p-3 rounded-full">
                <i class="fas fa-chart-line text-2xl text-purple-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Transaksi</p>
                <p class="text-3xl font-bold text-gray-800">{{ number_format($totalTransactions, 0, ',', '.') }}</p>
            </div>
            <div class="bg-orange-100 p-3 rounded-full">
                <i class="fas fa-exchange-alt text-2xl text-orange-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Revenue Chart Info -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold mb-4">Ringkasan Pendapatan</h3>
        <div class="space-y-4">
            <div class="flex justify-between items-center p-4 bg-blue-50 rounded">
                <div>
                    <p class="text-sm text-gray-600">Hari Ini</p>
                    <p class="text-xl font-bold text-blue-600">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                </div>
                <i class="fas fa-arrow-up text-blue-600 text-2xl"></i>
            </div>
            <div class="flex justify-between items-center p-4 bg-green-50 rounded">
                <div>
                    <p class="text-sm text-gray-600">Bulan Ini</p>
                    <p class="text-xl font-bold text-green-600">Rp {{ number_format($monthRevenue, 0, ',', '.') }}</p>
                </div>
                <i class="fas fa-chart-bar text-green-600 text-2xl"></i>
            </div>
            <div class="flex justify-between items-center p-4 bg-purple-50 rounded">
                <div>
                    <p class="text-sm text-gray-600">Tahun Ini</p>
                    <p class="text-xl font-bold text-purple-600">Rp {{ number_format($yearRevenue, 0, ',', '.') }}</p>
                </div>
                <i class="fas fa-trophy text-purple-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold mb-4">Statistik Transaksi</h3>
        <div class="space-y-4">
            <div class="p-4 bg-gray-50 rounded">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm text-gray-600">Total Transaksi Selesai</span>
                    <span class="font-bold text-lg">{{ number_format($totalTransactions, 0, ',', '.') }}</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-green-600 h-2 rounded-full" style="width: 100%"></div>
                </div>
            </div>
            <div class="text-center py-8">
                <i class="fas fa-chart-pie text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">Grafik statistik tersedia di menu Rekap Transaksi</p>
                <a href="{{ route('owner.rekap.index') }}" class="inline-block mt-4 bg-purple-600 text-white px-6 py-2 rounded hover:bg-purple-700 transition">
                    <i class="fas fa-file-invoice mr-2"></i>Lihat Rekap Lengkap
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Access -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <a href="{{ route('owner.rekap.index') }}" class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
        <i class="fas fa-file-invoice text-4xl mb-3"></i>
        <h3 class="text-2xl font-bold mb-2">Rekap Transaksi</h3>
        <p class="opacity-90">Lihat laporan lengkap transaksi parkir</p>
    </a>

    <a href="{{ route('owner.rekap.filter') }}?period=today" class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
        <i class="fas fa-filter text-4xl mb-3"></i>
        <h3 class="text-2xl font-bold mb-2">Filter Laporan</h3>
        <p class="opacity-90">Filter transaksi berdasarkan periode</p>
    </a>
</div>
@endsection
