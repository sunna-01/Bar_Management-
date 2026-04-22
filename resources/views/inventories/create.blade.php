<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-plus-circle mr-2"></i>
                Nouvel inventaire
            </h2>
            <a href="{{ route('inventories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded">
            <p class="text-sm text-blue-700">
                <i class="fas fa-info-circle mr-2"></i>
                Comptez physiquement les bouteilles en stock et saisissez les quantités réelles. 
                Les écarts seront automatiquement calculés et le stock sera mis à jour.
            </p>
        </div>

        <form action="{{ route('inventories.store') }}" method="POST">
            @csrf

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock théorique</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock réel *</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Écart</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($products as $product)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $product->name }}</div>
                                <div class="text-sm text-gray-500">{{ $product->packaging->name ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-center font-semibold text-gray-900">
                                {{ $product->stock_quantity }}
                            </td>
                            <td class="px-6 py-4">
                                <input type="number" 
                                       name="items[{{ $product->id }}][actual_stock]" 
                                       value="{{ $product->stock_quantity }}"
                                       class="actual-stock w-32 border-gray-300 rounded-lg text-center"
                                       min="0"
                                       data-theoretical="{{ $product->stock_quantity }}">
                                <input type="hidden" name="items[{{ $product->id }}][product_id]" value="{{ $product->id }}">
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="difference-value font-semibold">0</span>
                            </td>
                            <td class="px-6 py-4">
                                <input type="text" name="items[{{ $product->id }}][notes]" class="w-full border-gray-300 rounded-lg text-sm" placeholder="Optionnel">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Notes générales</label>
                <textarea name="notes" rows="2" class="w-full border-gray-300 rounded-lg"></textarea>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg transition">
                    <i class="fas fa-save mr-2"></i>Enregistrer l'inventaire
                </button>
            </div>
        </form>
    </div>

    <script>
        document.querySelectorAll('.actual-stock').forEach(input => {
            function updateDifference() {
                const theoretical = parseInt(input.dataset.theoretical) || 0;
                const actual = parseInt(input.value) || 0;
                const difference = theoretical - actual;
                const diffSpan = input.closest('tr').querySelector('.difference-value');
                
                diffSpan.textContent = difference;
                if (difference > 0) {
                    diffSpan.className = 'difference-value font-semibold text-red-600';
                    diffSpan.textContent = '-' + difference;
                } else if (difference < 0) {
                    diffSpan.className = 'difference-value font-semibold text-green-600';
                    diffSpan.textContent = '+' + Math.abs(difference);
                } else {
                    diffSpan.className = 'difference-value font-semibold text-gray-600';
                    diffSpan.textContent = '0';
                }
            }
            
            input.addEventListener('input', updateDifference);
            updateDifference();
        });
    </script>
</x-sidebar-layout>