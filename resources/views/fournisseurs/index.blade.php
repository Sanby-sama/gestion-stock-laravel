<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Liste des Fournisseurs
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

<a href="{{ route('fournisseurs.create') }}" class="btn btn-primary mb-3">Ajouter</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($fournisseurs as $f)
        <tr>
            <td>{{ $f->id }}</td>
            <td>{{ $f->nom }}</td>
            <td>
                <a href="{{ route('fournisseurs.edit',$f->id) }}" class="btn btn-warning btn-sm">Modifier</a>

                <form action="{{ route('fournisseurs.destroy',$f->id) }}" method="POST" class="d-inline">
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