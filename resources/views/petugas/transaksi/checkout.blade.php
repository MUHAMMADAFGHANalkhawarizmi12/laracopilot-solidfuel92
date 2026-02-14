@extends('layouts.petugas')

@section('title', 'Check-out Kendaraan')
@section('page-title', 'Check-out Kendaraan')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="mb-6">
            <a href="{{ route('petugas.transaksi.index') }}" class="text-blue-600 hover:underline">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>

        <div class="mb-6 text-center">
            <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-sign-out-alt text-4xl text-blue-600"></i>
            </div>
            <h2 class="text-2xl font-bold">Proses Check-out Kendaraan</h2>
            <p class="text-gray-600">Verifikasi data kendaraan dan hitung biaya parkir</p>
        </div>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Detail Kendaraan -->
        <div class="bg-gray-50 rounded-lg p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Detail Kendaraan</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Plat Nomor</p>
                    <p class="font-bold text-lg">{{ $transaksi->kendaraan->plat_nomor }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Jenis Kendaraan</p>
                    <p class="font-bold">{{ ucfirst($transaksi->kendaraan->jenis_kendaraan) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Warna</p>
                    <p class="font-bold">{{ $transaksi->kendaraan->warna }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Pemilik</p>
                    <p class="font-bold">{{ $transaksi->kendaraan->pemilik }}</p>
                </div>
            </div>
        </div>

        <!-- Detail Parkir -->
        <div class="bg-gray-50 rounded-lg p-6 mb-6">
            <h3 class="text-lg font-bold mb-4">Detail Parkir</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-600">Area Parkir:</span>
                    <span class="font-bold">{{ $transaksi->areaParkir->nama_area }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Waktu Masuk:</span>
                    <span class="font-bold">{{ $transaksi->waktu_masuk->format('d/m/Y H:i:s') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Waktu Keluar:</span>
                    <span class="font-bold text-blue-600">{{ now()->format('d/m/Y H:i:s') }}</span>
                </div>
                @php
                    $waktuKeluar = now();
                    $waktuMasuk = $transaksi->waktu_masuk;
                    $durasiJam = ceil($waktuKeluar->diffInHours($waktuMasuk));
                    $durasiJam = $durasiJam < 1 ? 1 : $durasiJam;
                    $biayaTotal = $transaksi->tarif->tarif_per_jam * $durasiJam;
                @endphp
                <div class="flex justify-between border-t pt-3">
                    <span class="text-gray-600">Durasi Parkir:</span>
                    <span class="font-bold">{{ $durasiJam }} jam</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Tarif per Jam:</span>
                    <span class="font-bold">Rp {{ number_format($transaksi->tarif->tarif_per_jam, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between border-t pt-3">
                    <span class="text-xl font-bold text-gray-800">Total Biaya:</span>
                    <span class="text-2xl font-bold text-green-600">Rp {{ number_format($biayaTotal, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <form action="{{ route('petugas.transaksi.process', $transaksi->id_parkir) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="flex justify-end space-x-3">
                <a href="{{ route('petugas.transaksi.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400 transition">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                    <i class="fas fa-check mr-2"></i>Proses Check-out
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
