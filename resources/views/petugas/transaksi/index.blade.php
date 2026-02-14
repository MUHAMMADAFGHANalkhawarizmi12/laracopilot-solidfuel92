@extends('layouts.petugas')

@section('title', 'Transaksi Parkir')
@section('page-title', 'Daftar Transaksi Parkir')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b flex justify-between items-center">
        <h2 class="text-xl font-bold">Semua Transaksi</h2>
        <a href="{{ route('petugas.transaksi.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
            <i class="fas fa-plus mr-2"></i>Check-in Kendaraan
        </a>
    </div>

    @if(session('success'))
        <div class="m-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Plat Nomor</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Area</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu Masuk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu Keluar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Biaya</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($transaksis as $transaksi)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">#{{ $transaksi->id_parkir }}</td>
                    <td class="px-6 py-4 font-bold">{{ $transaksi->kendaraan->plat_nomor ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $transaksi->areaParkir->nama_area ?? '-' }}</td>
                    <td class="px-6 py-4 text-sm">{{ $transaksi->waktu_masuk->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 text-sm">
                        {{ $transaksi->waktu_keluar ? $transaksi->waktu_keluar->format('d/m/Y H:i') : '-' }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $transaksi->biaya_total ? 'Rp ' . number_format($transaksi->biaya_total, 0, ',', '.') : '-' }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            {{ $transaksi->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($transaksi->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if($transaksi->status === 'aktif')
                            <a href="{{ route('petugas.transaksi.checkout', $transaksi->id_parkir) }}" 
                               class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition">
                                <i class="fas fa-sign-out-alt mr-1"></i>Check-out
                            </a>
                        @else
                            <a href="{{ route('petugas.transaksi.struk', $transaksi->id_parkir) }}" 
                               class="text-blue-600 hover:underline text-sm">
                                <i class="fas fa-receipt mr-1"></i>Lihat Struk
                            </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-2"></i>
                        <p>Belum ada transaksi parkir</p>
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
