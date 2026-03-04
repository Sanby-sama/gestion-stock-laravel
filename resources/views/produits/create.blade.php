<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ajouter Produit
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">


<form action="{{ route('produits.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Design</label>
        <input type="text" name="design" class="form-control" required>
    </div>

    <button class="btn btn-success">Enregistrer</button>
</form>

</div>
</x-app-layout>