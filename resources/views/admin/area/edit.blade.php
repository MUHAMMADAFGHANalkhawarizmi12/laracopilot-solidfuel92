@extends('layouts.admin')

@section('title', 'Edit Area Parkir')
@section('page-title', 'Edit Area Parkir')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-lg shadow-md p-8">
        <div class="mb-6">
            <a href="{{ route('admin.area.index') }}" class="text-blue-600 hover:underline">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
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

        <form action="{{ route('admin.area.update', $area->id_area) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Nama Area</label>
                <input type="text" name="nama_area" value="{{ old('nama_area', $area->nama_area) }}" 
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Kapasitas</label>
                <input type="number" name="kapasitas" value="{{ old('kapasitas', $area->kapasitas) }}" 
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-blue-500" 
                       min="1" required>
            </div>

            <div class="mb-6 bg-blue-50 p-4 rounded">
                <p class="text-sm text-gray-700"><strong>Terisi saat ini:</strong> {{ $area->terisi }} kendaraan</p>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('admin.area.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded hover:bg-gray-400 transition">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-2"></i>Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
