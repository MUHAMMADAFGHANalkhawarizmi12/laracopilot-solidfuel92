@extends('layouts.app')

@section('title', 'Selamat Datang - Sistem Parkir')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="max-w-7xl mx-auto px-4 py-20 text-center">
        <i class="fas fa-parking text-6xl mb-6"></i>
        <h1 class="text-5xl font-bold mb-6">Sistem Manajemen Parkir Modern</h1>
        <p class="text-xl mb-8">Solusi cerdas untuk mengelola area parkir dengan efisien dan profesional</p>
        <div class="space-x-4">
            <a href="{{ route('login') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition inline-block">
                <i class="fas fa-sign-in-alt mr-2"></i>Login Sekarang
            </a>
            <a href="{{ route('register') }}" class="bg-blue-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-600 transition inline-block">
                <i class="fas fa-user-plus mr-2"></i>Daftar Gratis
            </a>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-center mb-12">Fitur Unggulan</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-lg shadow-lg text-center hover:shadow-xl transition">
            <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-chart-line text-3xl text-blue-600"></i>
            </div>
            <h3 class="text-xl font-bold mb-3">Monitoring Real-Time</h3>
            <p class="text-gray-600">Pantau status parkir secara real-time dengan dashboard interaktif yang mudah dipahami</p>
        </div>
        <div class="bg-white p-8 rounded-lg shadow-lg text-center hover:shadow-xl transition">
            <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-money-bill-wave text-3xl text-green-600"></i>
            </div>
            <h3 class="text-xl font-bold mb-3">Transaksi Otomatis</h3>
            <p class="text-gray-600">Sistem perhitungan tarif otomatis berdasarkan durasi parkir yang akurat</p>
        </div>
        <div class="bg-white p-8 rounded-lg shadow-lg text-center hover:shadow-xl transition">
            <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-file-invoice text-3xl text-purple-600"></i>
            </div>
            <h3 class="text-xl font-bold mb-3">Laporan Lengkap</h3>
            <p class="text-gray-600">Generate laporan transaksi harian, mingguan, dan bulanan dengan mudah</p>
        </div>
    </div>
</div>

<!-- About Section -->
<div class="bg-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold mb-6">Tentang Sistem Kami</h2>
                <p class="text-gray-700 mb-4">
                    Sistem Parkir adalah solusi manajemen parkir berbasis web yang dirancang untuk memudahkan pengelolaan area parkir modern. Dengan teknologi terkini, kami membantu bisnis parkir Anda menjadi lebih efisien dan profitable.
                </p>
                <p class="text-gray-700 mb-4">
                    Dilengkapi dengan fitur-fitur canggih seperti monitoring real-time, perhitungan otomatis, dan pelaporan komprehensif, sistem kami telah dipercaya oleh berbagai bisnis parkir di Indonesia.
                </p>
                <ul class="space-y-2">
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        Mudah digunakan untuk semua kalangan
                    </li>
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        Keamanan data terjamin
                    </li>
                    <li class="flex items-center text-gray-700">
                        <i class="fas fa-check-circle text-green-500 mr-3"></i>
                        Support 24/7 untuk pengguna
                    </li>
                </ul>
            </div>
            <div class="bg-white p-8 rounded-lg shadow-lg">
                <h3 class="text-2xl font-bold mb-6 text-center">Role Pengguna</h3>
                <div class="space-y-4">
                    <div class="flex items-center p-4 bg-blue-50 rounded-lg">
                        <i class="fas fa-user-shield text-3xl text-blue-600 mr-4"></i>
                        <div>
                            <h4 class="font-bold">Admin</h4>
                            <p class="text-sm text-gray-600">Kelola seluruh sistem dan pengguna</p>
                        </div>
                    </div>
                    <div class="flex items-center p-4 bg-green-50 rounded-lg">
                        <i class="fas fa-user-tie text-3xl text-green-600 mr-4"></i>
                        <div>
                            <h4 class="font-bold">Petugas</h4>
                            <p class="text-sm text-gray-600">Proses transaksi parkir harian</p>
                        </div>
                    </div>
                    <div class="flex items-center p-4 bg-purple-50 rounded-lg">
                        <i class="fas fa-crown text-3xl text-purple-600 mr-4"></i>
                        <div>
                            <h4 class="font-bold">Owner</h4>
                            <p class="text-sm text-gray-600">Pantau pendapatan dan laporan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Section -->
<div class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-center mb-12">Statistik Sistem</h2>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-lg text-center">
            <i class="fas fa-building text-4xl mb-3"></i>
            <div class="text-3xl font-bold">50+</div>
            <div class="text-sm">Lokasi Parkir</div>
        </div>
        <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-lg text-center">
            <i class="fas fa-car text-4xl mb-3"></i>
            <div class="text-3xl font-bold">10K+</div>
            <div class="text-sm">Kendaraan Terdaftar</div>
        </div>
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-lg text-center">
            <i class="fas fa-users text-4xl mb-3"></i>
            <div class="text-3xl font-bold">200+</div>
            <div class="text-sm">Pengguna Aktif</div>
        </div>
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-6 rounded-lg text-center">
            <i class="fas fa-exchange-alt text-4xl mb-3"></i>
            <div class="text-3xl font-bold">50K+</div>
            <div class="text-sm">Transaksi Selesai</div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Siap Memulai?</h2>
        <p class="text-xl mb-8">Bergabunglah dengan sistem parkir modern dan tingkatkan efisiensi bisnis Anda</p>
        <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition inline-block text-lg">
            <i class="fas fa-rocket mr-2"></i>Mulai Sekarang Gratis
        </a>
    </div>
</div>
@endsection
