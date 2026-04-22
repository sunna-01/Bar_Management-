<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-tachometer-alt mr-2"></i>
                Tableau de bord
            </h2>
            <div class="text-sm text-gray-500">
                {{ now()->format('l d F Y') }}
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <!-- Message de bienvenue -->
        <div class="mb-8">
            <p class="text-gray-600">Bienvenue, <strong>{{ Auth::user()->name }}</strong> !</p>
        </div>

        <!-- Cartes de statistiques (existantes) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Stock total -->
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-full">
                        <i class="fas fa-box text-blue-500 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Stock total</p>
                        <p class="text-2xl font-bold">{{ number_format($totalStock, 0, ',', ' ') }} <span class="text-sm font-normal">bouteilles</span></p>
                    </div>
                </div>
            </div>

            <!-- Valeur du stock -->
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-money-bill-wave text-green-500 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Valeur du stock</p>
                        <p class="text-2xl font-bold">{{ number_format($totalStockValue, 0, ',', ' ') }} <span class="text-sm font-normal">FCFA</span></p>
                    </div>
                </div>
            </div>

            <!-- Ventes du jour -->
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-full">
                        <i class="fas fa-shopping-cart text-purple-500 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Ventes aujourd'hui</p>
                        <p class="text-2xl font-bold">{{ number_format($todaySales, 0, ',', ' ') }} <span class="text-sm font-normal">FCFA</span></p>
                        <p class="text-xs text-gray-400">{{ $todaySalesCount }} transaction(s)</p>
                    </div>
                </div>
            </div>

            <!-- Alertes stock -->
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
                <div class="flex items-center">
                    <div class="p-3 bg-red-100 rounded-full">
                        <i class="fas fa-bell text-red-500 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Alertes stock</p>
                        <p class="text-2xl font-bold {{ $lowStockCount > 0 ? 'text-red-600' : 'text-green-600' }}">
                            {{ $lowStockCount }}
                        </p>
                        <p class="text-xs text-gray-400">{{ $outOfStock }} en rupture</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Graphique ventes 7 jours -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-chart-line text-blue-500 mr-2"></i>
                    Ventes des 7 derniers jours
                </h3>
                <canvas id="salesChart" height="200"></canvas>
            </div>

            <!-- Graphique top produits -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-chart-pie text-green-500 mr-2"></i>
                    Top 5 produits vendus
                </h3>
                <canvas id="topProductsChart" height="200"></canvas>
            </div>
        </div>

        <!-- Deuxième ligne : produits les plus vendus et alertes -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Produits les plus vendus (tableau) -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-chart-line text-blue-500 mr-2"></i>
                        Top 5 produits les plus vendus (30 jours)
                    </h3>
                </div>
                <div class="p-6">
                    @if($topProducts->count() > 0)
                        <div class="space-y-4">
                            @foreach($topProducts as $product)
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-gray-700">{{ $product->name }}</span>
                                        <span class="font-semibold text-blue-600">{{ $product->total_sold }} vendus</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        @php
                                            $maxSold = $topProducts->first()->total_sold;
                                            $percentage = $maxSold > 0 ? ($product->total_sold / $maxSold) * 100 : 0;
                                        @endphp
                                        <div class="bg-blue-500 h-2 rounded-full" style="width: {{ min(100, $percentage) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 text-center py-4">
                            <i class="fas fa-info-circle mr-2"></i>
                            Aucune vente enregistrée
                        </p>
                    @endif
                </div>
            </div>

            <!-- Alertes stock détaillées -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-exclamation-triangle text-orange-500 mr-2"></i>
                        Produits en stock bas
                    </h3>
                </div>
                <div class="p-6">
                    @if($stockAlerts->count() > 0)
                        <div class="space-y-3">
                            @foreach($stockAlerts as $alert)
                                <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $alert->name }}</p>
                                        <p class="text-sm text-gray-500">Seuil: {{ $alert->alert_threshold }} | Stock: {{ $alert->stock_quantity }}</p>
                                    </div>
                                    <a href="{{ route('stock-ins.create') }}?product_id={{ $alert->id }}" class="px-2 py-1 bg-orange-200 text-orange-800 rounded-full text-xs hover:bg-orange-300 transition">
                                        <i class="fas fa-hourglass-half mr-1"></i>Commander
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-green-600 text-center py-4">
                            <i class="fas fa-check-circle mr-2"></i>
                            Tous les stocks sont suffisants
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Troisième ligne : indicateurs supplémentaires -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            
            <!-- Nombre de produits -->
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <i class="fas fa-cubes text-3xl text-blue-500 mb-2"></i>
                <p class="text-2xl font-bold">{{ $totalProducts }}</p>
                <p class="text-gray-500">Produits référencés</p>
            </div>

            <!-- CA mensuel -->
            <div class="bg-white rounded-lg shadow p-4 text-center">
                <i class="fas fa-chart-bar text-3xl text-green-500 mb-2"></i>
                <p class="text-2xl font-bold">{{ number_format($monthlyRevenue, 0, ',', ' ') }} <span class="text-sm font-normal">FCFA</span></p>
                <p class="text-gray-500">Chiffre d'affaires du mois</p>
            </div>

            <!-- Actions rapides -->
            <div class="bg-white rounded-lg shadow p-4">
                <p class="font-semibold text-gray-700 mb-3">
                    <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                    Actions rapides
                </p>
                <div class="flex flex-col space-y-2">
                    <a href="{{ route('sales.create') }}" class="text-blue-600 hover:text-blue-800 transition">
                        <i class="fas fa-plus-circle mr-2"></i>Nouvelle vente
                    </a>
                    <a href="{{ route('stock-ins.create') }}" class="text-blue-600 hover:text-blue-800 transition">
                        <i class="fas fa-truck mr-2"></i>Enregistrer livraison
                    </a>
                    <a href="{{ route('inventories.create') }}" class="text-blue-600 hover:text-blue-800 transition">
                        <i class="fas fa-clipboard-list mr-2"></i>Faire inventaire
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Graphique des ventes des 7 derniers jours
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Ventes (FCFA)',
                    data: @json($chartData),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.3,
                    fill: true,
                    pointBackgroundColor: 'rgb(59, 130, 246)',
                    pointBorderColor: 'white',
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.raw.toLocaleString() + ' FCFA';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString() + ' FCFA';
                            }
                        }
                    }
                }
            }
        });

        // Graphique des top produits
        const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
        new Chart(topProductsCtx, {
            type: 'bar',
            data: {
                labels: @json($topProductsLabels),
                datasets: [{
                    label: 'Quantité vendue',
                    data: @json($topProductsValues),
                    backgroundColor: 'rgba(34, 197, 94, 0.7)',
                    borderColor: 'rgb(34, 197, 94)',
                    borderWidth: 1,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.raw + ' unités';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</x-sidebar-layout>