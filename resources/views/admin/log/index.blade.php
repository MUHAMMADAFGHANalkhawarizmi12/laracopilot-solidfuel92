@extends('layouts.admin')

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas Sistem')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold">Riwayat Log Aktivitas</h2>
        <p class="text-gray-600 text-sm">Pantau semua aktivitas pengguna dalam sistem</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aktivitas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Waktu</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($logs as $log)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">{{ $log->id_log }}</td>
                    <td class="px-6 py-4">
                        @if($log->user)
                            <div>
                                <p class="font-semibold">{{ $log->user->nama_lengkap }}</p>
                                <p class="text-xs text-gray-500">{{ $log->user->username }} ({{ ucfirst($log->user->role) }})</p>
                            </div>
                        @else
                            <span class="text-gray-400">User dihapus</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-sm">{{ $log->aktivitas }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $log->waktu_aktivitas->format('d/m/Y H:i:s') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-2"></i>
                        <p>Belum ada log aktivitas</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6">
        {{ $logs->links() }}
    </div>
</div>
@endsection
