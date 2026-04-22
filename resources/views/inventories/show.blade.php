<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-receipt mr-2"></i>
                Détail de l'inventaire
            </h2>
            <a href="{{ route('inventories.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-gray-500 text-sm">Date de l'inventaire</p>
                    <p class="font-semibold">{{ $inventory->inventory_date->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Réalisé par</p>
                    <p class="font-semibold">{{ $inventory->user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Statut</p>
                    @if($totalDifference == 0)
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-sm">Aucun écart</span>
                    @else
                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-sm">Écarts détectés</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Stock théorique</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Stock réel</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Écart</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($inventory->items as $item)
                    <tr>
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $item->product->name }}</td>
                        <td class="px-6 py-4 text-right text-gray-500">{{ $item->theoretical_stock }}</td>
                        <td class="px-6 py-4 text-right text-gray-500">{{ $item->actual_stock }}</td>
                        <td class="px-6 py-4 text-right">
                            @if($item->difference > 0)
                                <span class="text-red-600 font-semibold">-{{ $item->difference }}</span>
                            @elseif($item->difference < 0)
                                <span class="text-green-600 font-semibold">+{{ abs($item->difference) }}</span>
                            @else
                                <span class="text-gray-500">0</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $item->notes ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td class="px-6 py-4 font-bold text-gray-900">TOTAL</td>
                        <td class="px-6 py-4 text-right font-bold">{{ $totalTheoretical }}</td>
                        <td class="px-6 py-4 text-right font-bold">{{ $totalActual }}</td>
                        <td class="px-6 py-4 text-right font-bold">
                            @if($totalDifference > 0)
                                <span class="text-red-600">-{{ $totalDifference }}</span>
                            @elseif($totalDifference < 0)
                                <span class="text-green-600">+{{ abs($totalDifference) }}</span>
                            @else
                                <span class="text-gray-600">0</span>
                            @endif
                        </td>
                        <td class="px-6 py-4"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($inventory->notes)
        <div class="bg-white rounded-lg shadow p-6 mt-6">
            <p class="text-gray-500 text-sm">Notes générales</p>
            <p class="mt-1">{{ $inventory->notes }}</p>
        </div>
        @endif
    </div>
</x-sidebar-layout>