<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nouvel Approvisionnement
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

        <form action="{{ route('approvisionnements.store') }}" method="POST">
            @csrf

            <!-- Produit -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Produit</label>
                <select name="produit_id" class="w-full border-gray-300 rounded">
                    @foreach($produits as $p)
                        <option value="{{ $p->id }}">{{ $p->design }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Fournisseur -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Fournisseur</label>
                <select name="fournisseur_id" class="w-full border-gray-300 rounded">
                    @foreach($fournisseurs as $f)
                        <option value="{{ $f->id }}">{{ $f->nom }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Quantité -->
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Quantité</label>
                <input type="number" name="qteentree" class="w-full border-gray-300 rounded">
            </div>

            <div class="mt-6">
                <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Enregistrer
                </button>
            </div>

        </form>

    </div>
</x-app-layout>