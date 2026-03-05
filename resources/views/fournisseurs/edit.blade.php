<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier le fournisseur
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-lg rounded-xl p-6">

                <h3 class="text-lg font-semibold text-gray-700 mb-6">
                    Mettre à jour les informations du fournisseur
                </h3>

                <form action="{{ route('fournisseurs.update', $fournisseur->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nom --}}
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nom
                        </label>
                        <input type="text" name="nom"
                               value="{{ old('nom', $fournisseur->nom) }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                               required>
                        @error('nom')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Boutons --}}
                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('fournisseurs.index') }}"
                           class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                            Annuler
                        </a>

                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow">
                            Mettre à jour
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>