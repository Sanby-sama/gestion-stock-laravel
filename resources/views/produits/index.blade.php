<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Liste des Produits
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">


<a href="{{ route('produits.create') }}" class="btn btn-primary mb-3">Ajouter</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Design</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produits as $produit)
        <tr>
            <td>{{ $produit->id }}</td>
            <td>{{ $produit->design }}</td>
            <td>{{ $produit->stock }}</td>
            <td>
                <a href="{{ route('produits.edit',$produit->id) }}" class="btn btn-warning btn-sm">Modifier</a>

                <form action="{{ route('produits.destroy',$produit->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</div>
</x-app-layout>