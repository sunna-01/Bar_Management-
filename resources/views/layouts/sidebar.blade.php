@php use Illuminate\Support\Facades\Auth; @endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Bar Management') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="flex h-screen">
        
        <!-- Sidebar gauche -->
        <aside class="w-64 bg-gray-900 text-white flex flex-col shadow-lg">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-800">
                <h1 class="text-xl font-bold">
                    <i class="fas fa-glass-cheers mr-2 text-yellow-500"></i>
                    Bar Management
                </h1>
                <p class="text-xs text-gray-400 mt-1">Système de gestion</p>
            </div>
            <!-- Menu utilisateur -->
            <div class="p-4 border-b border-gray-800">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-sm">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-400">
                                @if(Auth::user()->role == 'admin')
                                    Administrateur
                                @elseif(Auth::user()->role == 'gerant')
                                    Gérant
                                @else
                                    Caissier
                                @endif
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('notifications.index') }}" class="relative">
                        <i class="fas fa-bell text-gray-400 hover:text-white text-xl"></i>
                        <span id="notification-badge" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center hidden">0</span>
                    </a>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-600' : 'hover:bg-gray-800' }} transition">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span>Tableau de bord</span>
                </a>

                @can('view products')
                <a href="{{ route('products.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('products.*') ? 'bg-blue-600' : '' }}">
                    <i class="fas fa-box w-5"></i>
                    <span>Produits</span>
                </a>
                @endcan

                @can('view suppliers')
                <a href="{{ route('suppliers.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('suppliers.*') ? 'bg-blue-600' : '' }}">
                    <i class="fas fa-truck w-5"></i>
                    <span>Fournisseurs</span>
                </a>
                @endcan

                @can('view products')
                <a href="{{ route('packagings.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('packagings.*') ? 'bg-blue-600' : '' }}">
                    <i class="fas fa-cubes w-5"></i>
                    <span>Conditionnements</span>
                </a>
                @endcan

                @can('create sales')
                <a href="{{ route('sales.create') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('sales.*') ? 'bg-blue-600' : '' }}">
                    <i class="fas fa-shopping-cart w-5"></i>
                    <span>Ventes</span>
                </a>
                @endcan

                @can('view stock_ins')
                <a href="{{ route('stock-ins.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('stock-ins.*') ? 'bg-blue-600' : '' }}">
                    <i class="fas fa-arrow-down w-5"></i>
                    <span>Entrées de stock</span>
                </a>
                @endcan

                @can('view inventories')
                <a href="{{ route('inventories.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('inventories.*') ? 'bg-blue-600' : '' }}">
                    <i class="fas fa-clipboard-list w-5"></i>
                    <span>Inventaire</span>
                </a>
                @endcan

                @can('view reports')
                <a href="{{ route('reports.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('reports.*') ? 'bg-blue-600' : '' }}">
                    <i class="fas fa-chart-bar w-5"></i>
                    <span>Rapports</span>
                </a>
                @endcan

                @can('view users')
                <a href="{{ route('users.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('users.*') ? 'bg-blue-600' : '' }}">
                    <i class="fas fa-users w-5"></i>
                    <span>Utilisateurs</span>
                </a>
                @endcan
                <a href="{{ route('guide') }}" target="_blank" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 transition">
                    <i class="fas fa-book w-5"></i>
                    <span>Guide d'utilisation</span>
                </a>
            </nav>

            <!-- Footer sidebar -->
            <div class="p-4 border-t border-gray-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center space-x-3 px-4 py-3 w-full rounded-lg hover:bg-gray-800 transition text-left">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Contenu principal -->
        <main class="flex-1 overflow-y-auto">
            <div class="p-6">
                @isset($header)
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">{{ $header }}</h2>
                    </div>
                @endisset

                {{ $slot }}
            </div>
        </main>
    </div>
        <script>
        function updateNotificationBadge() {
            fetch('{{ route("notifications.unread-count") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.getElementById('notification-badge');
                    if (data.count > 0) {
                        badge.textContent = data.count > 99 ? '99+' : data.count;
                        badge.classList.remove('hidden');
                    } else {
                        badge.classList.add('hidden');
                    }
                });
        }
        
        // Mettre à jour toutes les 30 secondes
        setInterval(updateNotificationBadge, 30000);
        updateNotificationBadge();
    </script>
</body>
</html>

