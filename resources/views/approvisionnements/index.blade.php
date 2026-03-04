<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Liste des Approvisionnements
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

<a href="{{ route('approvisionnements.create') }}" class="btn btn-primary mb-3">Ajouter</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Produit</th>
            <th>Fournisseur</th>
            <th>Quantité</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($approvisionnements as $a)
        <tr>
            <td>{{ $a->id }}</td>
            <td>{{ $a->produit->design }}</td>
            <td>{{ $a->fournisseur->nom }}</td>
            <td>{{ $a->qteentree }}</td>
            <td>{{ $a->created_at }}</td>
            <td>
                <a href="{{ route('approvisionnements.edit',$a->id) }}" class="btn btn-warning btn-sm">Modifier</a>

                <form action="{{ route('approvisionnements.destroy',$a->id) }}" method="POST" class="d-inline">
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