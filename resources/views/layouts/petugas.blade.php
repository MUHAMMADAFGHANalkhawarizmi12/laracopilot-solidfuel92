<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Petugas Panel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-green-600 to-green-800 text-white">
            <div class="p-6 border-b border-green-700">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-user-tie text-3xl"></i>
                    <div>
                        <h2 class="text-xl font-bold">Petugas Panel</h2>
                        <p class="text-xs text-green-200">Sistem Parkir</p>
                    </div>
                </div>
            </div>
            <nav class="mt-6">
                <a href="{{ route('petugas.dashboard') }}" class="flex items-center px-6 py-3 hover:bg-green-700 transition {{ request()->routeIs('petugas.dashboard') ? 'bg-green-700 border-l-4 border-white' : '' }}">
                    <i class="fas fa-home w-6"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('petugas.transaksi.index') }}" class="flex items-center px-6 py-3 hover:bg-green-700 transition {{ request()->routeIs('petugas.transaksi.*') ? 'bg-green-700 border-l-4 border-white' : '' }}">
                    <i class="fas fa-exchange-alt w-6"></i>
                    <span>Transaksi Parkir</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="mt-6 px-6">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-3 bg-red-600 hover:bg-red-700 rounded transition">
                        <i class="fas fa-sign-out-alt w-6"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <header class="bg-white shadow-sm">
                <div class="px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-gray-600 text-sm">{{ session('user_name') }} - Petugas Parkir</p>
                </div>
            </header>
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
