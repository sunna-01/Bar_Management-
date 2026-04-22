<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-edit mr-2"></i>
                Modifier le produit
            </h2>
            <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('products.update', $product) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom du produit *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                        <input type="text" name="category" value="{{ old('category', $product->category) }}" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Conditionnement *</label>
                        <select name="packaging_id" class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" required>
                            @foreach($packagings as $packaging)
                                <option value="{{ $packaging->id }}" {{ ($product->packaging_id == $packaging->id) ? 'selected' : '' }}>
                                    {{ $packaging->name }} ({{ $packaging->unit_per_pack }} unités)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex space-x-2">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Contenance</label>
                            <input type="number" name="volume" value="{{ old('volume', $product->volume) }}" step="any" class="w-full border-gray-300 rounded-lg">
                        </div>
                        <div class="w-24">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Unité</label>
                            <select name="volume_unit" class="w-full border-gray-300 rounded-lg">
                                <option value="cl" {{ $product->volume_unit == 'cl' ? 'selected' : '' }}>cl</option>
                                <option value="ml" {{ $product->volume_unit == 'ml' ? 'selected' : '' }}>ml</option>
                                <option value="l" {{ $product->volume_unit == 'l' ? 'selected' : '' }}>l</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prix d'achat (FCFA) *</label>
                        <input type="number" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" step="1" class="w-full border-gray-300 rounded-lg" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prix de vente (FCFA) *</label>
                        <input type="number" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" step="1" class="w-full border-gray-300 rounded-lg" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Fournisseur *</label>
                        <select name="supplier_id" class="w-full border-gray-300 rounded-lg" required>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ $product->supplier_id == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Seuil d'alerte (bouteilles) *</label>
                        <input type="number" name="alert_threshold" value="{{ old('alert_threshold', $product->alert_threshold) }}" class="w-full border-gray-300 rounded-lg" required>
                        <p class="text-xs text-gray-500 mt-1">Stock actuel: {{ $product->stock_quantity }} bouteilles</p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition">
                        <i class="fas fa-save mr-2"></i>Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-sidebar-layout>