<x-sidebar-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-edit mr-2"></i>
                Modifier le conditionnement
            </h2>
            <a href="{{ route('packagings.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-arrow-left mr-2"></i>Retour
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="bg-white rounded-lg shadow p-6">
            <form action="{{ route('packagings.update', $packaging) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nom du conditionnement *</label>
                        <input type="text" name="name" value="{{ old('name', $packaging->name) }}" class="w-full border-gray-300 rounded-lg" required>
                        <p class="text-xs text-gray-500 mt-1">Ex: Casier, Carton, Pack de 6, Bouteille</p>
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Unités par conditionnement *</label>
                        <input type="number" name="unit_per_pack" value="{{ old('unit_per_pack', $packaging->unit_per_pack) }}" class="w-full border-gray-300 rounded-lg" min="1" required>
                        <p class="text-xs text-gray-500 mt-1">Ex: 24 pour un casier, 12 pour un carton, 6 pour un pack</p>
                        @error('unit_per_pack') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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