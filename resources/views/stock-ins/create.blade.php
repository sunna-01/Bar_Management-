<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-plus-circle mr-2"></i>
                Nouvelle entrée de stock
            </h2>
            <a href="{{ route('stock-ins.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('stock-ins.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Produit *</label>
                        <select name="product_id" class="w-full border-gray-300 rounded-lg" required>
                            <option value="">Sélectionner un produit</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-stock="{{ $product->stock_quantity }}">
                                    {{ $product->name }} (Stock actuel: {{ $product->stock_quantity }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Fournisseur *</label>
                        <select name="supplier_id" class="w-full border-gray-300 rounded-lg" required>
                            <option value="">Sélectionner un fournisseur</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                        @error('supplier_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Quantité (bouteilles) *</label>
                        <input type="number" name="quantity" id="quantity" value="{{ old('quantity') }}" class="w-full border-gray-300 rounded-lg" min="0" required>
                        @error('quantity') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nombre de casiers/cartons</label>
                        <input type="number" name="pack_quantity" id="pack_quantity" value="{{ old('pack_quantity') }}" class="w-full border-gray-300 rounded-lg" min="0">
                        <p class="text-xs text-gray-500 mt-1">Optionnel</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prix d'achat unitaire (FCFA) *</label>
                        <input type="number" name="unit_price" id="unit_price" value="{{ old('unit_price') }}" class="w-full border-gray-300 rounded-lg" step="1" required>
                        @error('unit_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Total à payer</label>
                        <input type="text" id="total_price" class="w-full border-gray-300 rounded-lg bg-gray-100" readonly>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Date d'entrée *</label>
                        <input type="date" name="entry_date" value="{{ old('entry_date', now()->format('Y-m-d')) }}" class="w-full border-gray-300 rounded-lg" required>
                        @error('entry_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                        <textarea name="notes" rows="3" class="w-full border-gray-300 rounded-lg">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg transition">
                        <i class="fas fa-save mr-2"></i>Enregistrer l'entrée
                    </button>
                </div>
            </form>
        </div>
    </div>

 <script>
    const quantity = document.getElementById('quantity');
    const packQuantity = document.getElementById('pack_quantity');
    const unitPrice = document.getElementById('unit_price');
    const totalPrice = document.getElementById('total_price');
    const productSelect = document.querySelector('select[name="product_id"]');

    // Données des conditionnements
    const packSizes = {
        @foreach($products as $product)
            {{ $product->id }}: {{ $product->packaging->unit_per_pack ?? 1 }},
        @endforeach
    };

    function calculateTotal() {
        const qty = parseFloat(quantity.value) || 0;
        const packQty = parseFloat(packQuantity.value) || 0;
        const price = parseFloat(unitPrice.value) || 0;
        
        const selectedProductId = productSelect.value;
        const bottlesPerPack = packSizes[selectedProductId] || 1;
        
        const totalBottles = qty + (packQty * bottlesPerPack);
        const total = totalBottles * price;
        
        totalPrice.value = total.toLocaleString() + ' FCFA';
        
        // Afficher le détail pour information
        if (packQty > 0 && bottlesPerPack > 1) {
            console.log('Bouteilles: ' + qty + ' + (' + packQty + ' x ' + bottlesPerPack + ') = ' + totalBottles);
        }
    }

    quantity.addEventListener('input', calculateTotal);
    packQuantity.addEventListener('input', calculateTotal);
    unitPrice.addEventListener('input', calculateTotal);
    productSelect.addEventListener('change', calculateTotal);
    calculateTotal();
</script>
</x-sidebar-layout>