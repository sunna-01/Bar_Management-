<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-boxes mr-2"></i>
                Rapport de stock
            </h2>
            <a href="{{ route('reports.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <!-- Résumé -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-gray-500 text-sm">Stock total</p>
                <p class="text-2xl font-bold">{{ number_format($totalStock, 0, ',', ' ') }} bouteilles</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-gray-500 text-sm">Valeur totale du stock</p>
                <p class="text-2xl font-bold">{{ number_format($totalValue, 0, ',', ' ') }} FCFA</p>
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-gray-500 text-sm">Produits en stock bas</p>
                <p class="text-2xl font-bold text-red-600">{{ $lowStockProducts->count() }}</p>
            </div>
        </div>

        <!-- Tableau des produits -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Prix vente</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Valeur</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td class="px-6 py-4">{{ $product->name }}</td>
                        <td class="px-6 py-4 text-right">{{ $product->stock_quantity }}</td>
                        <td class="px-6 py-4 text-right">{{ number_format($product->selling_price, 0, ',', ' ') }} FCFA</td>
                        <td class="px-6 py-4 text-right">{{ number_format($product->stock_quantity * $product->selling_price, 0, ',', ' ') }} FCFA</td>
                        <td class="px-6 py-4">
                            @if($product->stock_quantity <= $product->alert_threshold)
                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs">Stock bas</span>
                            @else
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Disponible</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-sidebar-layout>