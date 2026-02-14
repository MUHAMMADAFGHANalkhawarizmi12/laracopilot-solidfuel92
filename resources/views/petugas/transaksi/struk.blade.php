<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Parkir #{{ $transaksi->id_parkir }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 20px; }
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto my-8">
        <!-- Print Button -->
        <div class="no-print mb-4 flex justify-between">
            <a href="{{ route('petugas.transaksi.index') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                <i class="fas fa-print mr-2"></i>Cetak Struk
            </button>
        </div>

        <!-- Struk Content -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <!-- Header -->
            <div class="text-center border-b-2 border-dashed pb-4 mb-4">
                <h1 class="text-2xl font-bold">SISTEM PARKIR</h1>
                <p class="text-sm text-gray-600">Struk Pembayaran Parkir</p>
                <p class="text-xs text-gray-500 mt-1">Jl. Contoh No. 123, Jakarta</p>
                <p class="text-xs text-gray-500">Telp: (021) 1234-5678</p>
            </div>

            <!-- Transaction Info -->
            <div class="mb-4">
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">No. Transaksi:</span>
                    <span class="font-bold">#{{ $transaksi->id_parkir }}</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">Tanggal:</span>
                    <span class="font-bold">{{ $transaksi->waktu_keluar->format('d/m/Y') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Petugas:</span>
                    <span class="font-bold">{{ $transaksi->user->nama_lengkap }}</span>
                </div>
            </div>

            <div class="border-t-2 border-dashed py-4 mb-4">
                <h3 class="font-bold mb-3">Detail Kendaraan</h3>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">Plat Nomor:</span>
                    <span class="font-bold">{{ $transaksi->kendaraan->plat_nomor }}</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">Jenis:</span>
                    <span class="font-bold">{{ ucfirst($transaksi->kendaraan->jenis_kendaraan) }}</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">Warna:</span>
                    <span class="font-bold">{{ $transaksi->kendaraan->warna }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Area Parkir:</span>
                    <span class="font-bold">{{ $transaksi->areaParkir->nama_area }}</span>
                </div>
            </div>

            <div class="border-t-2 border-dashed py-4 mb-4">
                <h3 class="font-bold mb-3">Detail Parkir</h3>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">Waktu Masuk:</span>
                    <span class="font-bold">{{ $transaksi->waktu_masuk->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">Waktu Keluar:</span>
                    <span class="font-bold">{{ $transaksi->waktu_keluar->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-gray-600">Durasi:</span>
                    <span class="font-bold">{{ $transaksi->durasi_jam }} jam</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Tarif per Jam:</span>
                    <span class="font-bold">Rp {{ number_format($transaksi->tarif->tarif_per_jam, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="border-t-2 border-gray-800 pt-4">
                <div class="flex justify-between items-center">
                    <span class="text-xl font-bold">TOTAL BAYAR:</span>
                    <span class="text-2xl font-bold text-green-600">Rp {{ number_format($transaksi->biaya_total, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="border-t-2 border-dashed mt-4 pt-4 text-center">
                <p class="text-xs text-gray-600 mb-2">Terima kasih atas kunjungan Anda</p>
                <p class="text-xs text-gray-600">Simpan struk ini sebagai bukti pembayaran</p>
                <p class="text-xs text-gray-500 mt-3">{{ now()->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
