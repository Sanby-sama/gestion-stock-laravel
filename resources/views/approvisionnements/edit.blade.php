<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier Approvisionnement
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

<form action="{{ route('approvisionnements.update', $approvisionnement->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Produit</label>
        <select name="produit_id" class="form-control" required>
            @foreach($produits as $produit)
                <option value="{{ $produit->id }}"
                    {{ $produit->id == $approvisionnement->produit_id ? 'selected' : '' }}>
                    {{ $produit->design }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Fournisseur</label>
        <select name="fournisseur_id" class="form-control" required>
            @foreach($fournisseurs as $fournisseur)
                <option value="{{ $fournisseur->id }}"
                    {{ $fournisseur->id == $approvisionnement->fournisseur_id ? 'selected' : '' }}>
                    {{ $fournisseur->nom }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Quantité</label>
        <input type="number"
               name="qteentree"
               class="form-control"
               value="{{ $approvisionnement->qteentree }}"
               min="1"
               required>
    </div>

    <button type="submit" class="btn btn-primary">
        Mettre à jour
    </button>

    <a href="{{ route('approvisionnements.index') }}" class="btn btn-secondary">
        Retour
    </a>

</form>

</div>
</x-app-layout>