<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier Fournisseur
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

<form action="{{ route('produits.update',$produit->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Design</label>
        <input type="text" name="design" value="{{ $produit->design }}" class="form-control">
    </div>

    <button class="btn btn-primary">Mettre à jour</button>
</form>

</div>
</x-app-layout>