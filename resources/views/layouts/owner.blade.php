<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Owner Panel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-purple-600 to-purple-800 text-white">
            <div class="p-6 border-b border-purple-700">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-crown text-3xl"></i>
                    <div>
                        <h2 class="text-xl font-bold">Owner Panel</h2>
                        <p class="text-xs text-purple-200">Sistem Parkir</p>
                    </div>
                </div>
            </div>
            <nav class="mt-6">
                <a href="{{ route('owner.dashboard') }}" class="flex items-center px-6 py-3 hover:bg-purple-700 transition {{ request()->routeIs('owner.dashboard') ? 'bg-purple-700 border-l-4 border-white' : '' }}">
                    <i class="fas fa-home w-6"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('owner.rekap.index') }}" class="flex items-center px-6 py-3 hover:bg-purple-700 transition {{ request()->routeIs('owner.rekap.*') ? 'bg-purple-700 border-l-4 border-white' : '' }}">
                    <i class="fas fa-chart-line w-6"></i>
                    <span>Rekap Transaksi</span>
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
                    <p class="text-gray-600 text-sm">{{ session('user_name') }} - Owner</p>
                </div>
            </header>
            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
