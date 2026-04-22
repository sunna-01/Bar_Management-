<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-receipt mr-2"></i>
                Détail de l'entrée de stock
            </h2>
            <a href="{{ route('stock-ins.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-500 text-sm">Date d'entrée</p>
                    <p class="font-semibold">{{ $stockIn->entry_date->format('d/m/Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Enregistré par</p>
                    <p class="font-semibold">{{ $stockIn->user->name }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Produit</p>
                    <p class="font-semibold">{{ $stockIn->product->name }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Fournisseur</p>
                    <p class="font-semibold">{{ $stockIn->supplier->name }}</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Quantité reçue</p>
                    <p class="font-semibold">{{ $stockIn->quantity }} bouteilles</p>
                    @if($stockIn->pack_quantity)
                        <p class="text-sm text-gray-500">({{ $stockIn->pack_quantity }} casiers/cartons)</p>
                    @endif
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Prix unitaire</p>
                    <p class="font-semibold">{{ number_format($stockIn->unit_price, 0, ',', ' ') }} FCFA</p>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total</p>
                    <p class="font-semibold text-green-600">{{ number_format($stockIn->total_price, 0, ',', ' ') }} FCFA</p>
                </div>
            </div>

            @if($stockIn->notes)
            <div class="border-t mt-6 pt-4">
                <p class="text-gray-500 text-sm">Notes</p>
                <p class="mt-1">{{ $stockIn->notes }}</p>
            </div>
            @endif
        </div>
    </div>
</x-sidebar-layout>