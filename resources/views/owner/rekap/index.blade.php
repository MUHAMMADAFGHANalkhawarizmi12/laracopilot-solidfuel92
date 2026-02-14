@extends('layouts.owner')

@section('title', 'Rekap Transaksi')
@section('page-title', 'Rekap Transaksi')

@section('content')
<!-- Filter Form -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h3 class="text-lg font-bold mb-4">Filter Laporan</h3>
    <form action="{{ route('owner.rekap.filter') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-purple-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-purple-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Periode Cepat</label>
            <select name="period" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-purple-500">
                <option value="">Pilih Periode</option>
                <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                <option value="year" {{ request('period') == 'year' ? 'selected' : '' }}>Tahun Ini</option>
            </select>
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
        </div>
    </form>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-90">Total Pendapatan</p>
                <p class="text-3xl font-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <i class="fas fa-money-bill-wave text-4xl opacity-50"></i>
        </div>
    </div>

    <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-90">Total Transaksi</p>
                <p class="text-3xl font-bold">{{ $transaksis->total() }}</p>
            </div>
            <i class="fas fa-exchange-alt text-4xl opacity-50"></i>
        </div>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm opacity-90">Rata-rata per Transaksi</p>
                <p class="text-2xl font-bold">
                    Rp {{ $transaksis->total() > 0 ? number_format($totalRevenue / $transaksis->total(), 0, ',', '.') : 0 }}
                </p>
            </div>
            <i class="fas fa-chart-bar text-4xl opacity-50"></i>
        </div>
    </div>
</div>

<!-- Transaction Table -->
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold">Daftar Transaksi</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Plat Nomor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Area</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Petugas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu Masuk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu Keluar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durasi</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Biaya</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($transaksis as $transaksi)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">#{{ $transaksi->id_parkir }}</td>
                    <td class="px-6 py-4 font-bold">{{ $transaksi->kendaraan->plat_nomor ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $transaksi->areaParkir->nama_area ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $transaksi->user->nama_lengkap ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm">{{ $transaksi->waktu_masuk->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 text-sm">{{ $transaksi->waktu_keluar->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4">{{ $transaksi->durasi_jam }} jam</td>
                    <td class="px-6 py-4 text-right font-bold text-green-600">
                        Rp {{ number_format($transaksi->biaya_total, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-2"></i>
                        <p>Tidak ada transaksi pada periode ini</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6">
        {{ $transaksis->links() }}
    </div>
</div>
@endsection
