<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-chart-bar mr-2"></i>
                Tableau de bord des rapports
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('reports.export-sales') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-file-excel mr-2"></i>Export Ventes
                </a>
                <a href="{{ route('reports.export-stock') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-file-excel mr-2"></i>Export Stock
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <!-- Cartes statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-full">
                        <i class="fas fa-shopping-cart text-blue-500 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Total ventes</p>
                        <p class="text-2xl font-bold">{{ $totalSales }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-money-bill-wave text-green-500 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Chiffre d'affaires</p>
                        <p class="text-2xl font-bold">{{ number_format($totalRevenue, 0, ',', ' ') }} FCFA</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-full">
                        <i class="fas fa-cubes text-purple-500 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Produits</p>
                        <p class="text-2xl font-bold">{{ $totalProducts }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-yellow-100 rounded-full">
                        <i class="fas fa-box text-yellow-500 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-gray-500 text-sm">Valeur stock</p>
                        <p class="text-2xl font-bold">{{ number_format($totalStockValue, 0, ',', ' ') }} FCFA</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Ventes mensuelles -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Ventes mensuelles (12 mois)</h3>
                <canvas id="monthlyChart" height="200"></canvas>
            </div>
            
            <!-- Ventes quotidiennes -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Ventes quotidiennes (30 jours)</h3>
                <canvas id="dailyChart" height="200"></canvas>
            </div>
        </div>

        <!-- Top produits -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Top 10 produits les plus vendus</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-2">Produit</th>
                            <th class="text-right py-2">Quantité vendue</th>
                            <th class="text-right py-2">Chiffre d'affaires</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topProducts as $product)
                        <tr class="border-b">
                            <td class="py-2">{{ $product->name }}</td>
                            <td class="text-right py-2">{{ $product->total_quantity }}</td>
                            <td class="text-right py-2">{{ number_format($product->total_revenue, 0, ',', ' ') }} FCFA</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Ventes mensuelles
        const monthlyData = @json($monthlySales);
        const monthlyLabels = monthlyData.map(item => item.month);
        const monthlyValues = monthlyData.map(item => item.total);
        
        new Chart(document.getElementById('monthlyChart'), {
            type: 'line',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Chiffre d\'affaires (FCFA)',
                    data: monthlyValues,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'top' }
                }
            }
        });
        
        // Ventes quotidiennes
        const dailyData = @json($dailySales);
        const dailyLabels = dailyData.map(item => item.date);
        const dailyValues = dailyData.map(item => item.total);
        
        new Chart(document.getElementById('dailyChart'), {
            type: 'bar',
            data: {
                labels: dailyLabels,
                datasets: [{
                    label: 'Ventes (FCFA)',
                    data: dailyValues,
                    backgroundColor: 'rgb(34, 197, 94)',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'top' }
                }
            }
        });
    </script>
</x-sidebar-layout>