@extends('layouts.app')

@section('content')

<h3>Liste des Approvisionnements</h3>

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

@endsection