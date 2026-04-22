<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-chart-line mr-2"></i>
                Rapport de bénéfices
            </h2>
            <a href="{{ route('reports.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <!-- Bénéfice total -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="text-center">
                <p class="text-gray-500 text-sm">Bénéfice total estimé</p>
                <p class="text-4xl font-bold text-green-600">{{ number_format($totalProfit, 0, ',', ' ') }} FCFA</p>
            </div>
        </div>

        <!-- Détail par produit -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité vendue</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">CA (FCFA)</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Coût (FCFA)</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Bénéfice</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Marge</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($profitData as $item)
                    <tr>
                        <td class="px-6 py-4">{{ $item->name }}</td>
                        <td class="px-6 py-4 text-right">{{ $item->total_sold }}</td>
                        <td class="px-6 py-4 text-right">{{ number_format($item->total_revenue, 0, ',', ' ') }}</td>
                        <td class="px-6 py-4 text-right">{{ number_format($item->total_cost, 0, ',', ' ') }}</td>
                        <td class="px-6 py-4 text-right text-green-600 font-semibold">{{ number_format($item->profit, 0, ',', ' ') }}</td>
                        <td class="px-6 py-4 text-right">{{ number_format($item->margin_percent, 1) }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-sidebar-layout>