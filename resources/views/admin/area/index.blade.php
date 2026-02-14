@extends('layouts.admin')

@section('title', 'Kelola Area Parkir')
@section('page-title', 'Kelola Area Parkir')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b flex justify-between items-center">
        <h2 class="text-xl font-bold">Daftar Area Parkir</h2>
        <a href="{{ route('admin.area.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            <i class="fas fa-plus mr-2"></i>Tambah Area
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Area</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kapasitas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Terisi</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($areas as $area)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">{{ $area->id_area }}</td>
                    <td class="px-6 py-4 font-semibold">{{ $area->nama_area }}</td>
                    <td class="px-6 py-4">{{ $area->kapasitas }}</td>
                    <td class="px-6 py-4">{{ $area->terisi }}</td>
                    <td class="px-6 py-4">
                        @php
                            $percentage = $area->kapasitas > 0 ? ($area->terisi / $area->kapasitas) * 100 : 0;
                        @endphp
                        <div class="flex items-center">
                            <div class="w-32 bg-gray-200 rounded-full h-2.5 mr-2">
                                <div class="h-2.5 rounded-full {{ $percentage >= 80 ? 'bg-red-600' : ($percentage >= 50 ? 'bg-yellow-500' : 'bg-green-600') }}" 
                                     style="width: {{ $percentage }}%"></div>
                            </div>
                            <span class="text-sm">{{ number_format($percentage, 0) }}%</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.area.edit', $area->id_area) }}" class="text-blue-600 hover:underline mr-3">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.area.destroy', $area->id_area) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Yakin ingin menghapus area ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-2"></i>
                        <p>Belum ada data area parkir</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6">
        {{ $areas->links() }}
    </div>
</div>
@endsection
