@extends('layouts.petugas')

@section('title', 'Check-in Kendaraan')
@section('page-title', 'Check-in Kendaraan')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="mb-6">
            <a href="{{ route('petugas.transaksi.index') }}" class="text-blue-600 hover:underline">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>

        <div class="mb-6 text-center">
            <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-car text-4xl text-green-600"></i>
            </div>
            <h2 class="text-2xl font-bold">Proses Check-in Kendaraan</h2>
            <p class="text-gray-600">Masukkan data kendaraan yang akan parkir</p>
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

        <form action="{{ route('petugas.transaksi.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Pilih Kendaraan</label>
                <select name="id_kendaraan" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-green-500" required>
                    <option value="">-- Pilih Kendaraan --</option>
                    @foreach($kendaraans as $kendaraan)
                        <option value="{{ $kendaraan->id_kendaraan }}" {{ old('id_kendaraan') == $kendaraan->id_kendaraan ? 'selected' : '' }}>
                            {{ $kendaraan->plat_nomor }} - {{ ucfirst($kendaraan->jenis_kendaraan) }} ({{ $kendaraan->pemilik }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Pilih Area Parkir</label>
                <select name="id_area" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-green-500" required>
                    <option value="">-- Pilih Area Parkir --</option>
                    @foreach($areas as $area)
                        <option value="{{ $area->id_area }}" {{ old('id_area') == $area->id_area ? 'selected' : '' }}>
                            {{ $area->nama_area }} ({{ $area->terisi }}/{{ $area->kapasitas }})
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Hanya area dengan slot tersedia yang ditampilkan</p>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Pilih Tarif</label>
                <select name="id_tarif" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-green-500" required>
                    <option value="">-- Pilih Tarif --</option>
                    @foreach($tarifs as $tarif)
                        <option value="{{ $tarif->id_tarif }}" {{ old('id_tarif') == $tarif->id_tarif ? 'selected' : '' }}>
                            {{ ucfirst($tarif->jenis_kendaraan) }} - Rp {{ number_format($tarif->tarif_per_jam, 0, ',', '.') }}/jam
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="bg-blue-50 p-4 rounded mb-6">
                <p class="text-sm text-gray-700"><i class="fas fa-info-circle text-blue-600 mr-2"></i>Kendaraan akan di-check-in pada waktu: <strong>{{ now()->format('d/m/Y H:i:s') }}</strong></p>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('petugas.transaksi.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400 transition">
                    Batal
                </a>
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">
                    <i class="fas fa-check mr-2"></i>Check-in Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
