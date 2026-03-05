<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            ➕ Nouvel Approvisionnement
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto">

            <div class="bg-white shadow-lg rounded-xl p-8">

                <!-- Affichage erreurs -->
                @if ($errors->any())
                    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('approvisionnements.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Produit -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Produit
                        </label>

                        <select name="produit_id"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                                required>

                            <option value="">-- Choisir un produit --</option>

                            @foreach($produits as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->design }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Fournisseur -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Fournisseur
                        </label>

                        <select name="fournisseur_id"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                                required>

                            <option value="">-- Choisir un fournisseur --</option>

                            @foreach($fournisseurs as $f)
                                <option value="{{ $f->id }}">
                                    {{ $f->nom }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Quantité -->
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">
                            Quantité
                        </label>

                        <input type="number"
                               name="qteentree"
                               placeholder="Entrer la quantité"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                               required>
                    </div>

                    <!-- Boutons -->
                    <div class="flex justify-between items-center pt-4">

                        <a href="{{ route('approvisionnements.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                            Retour
                        </a>

                        <button type="submit"
                                class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition shadow">
                            💾 Enregistrer
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>