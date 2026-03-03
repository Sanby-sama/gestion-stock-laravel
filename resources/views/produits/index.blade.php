@extends('layouts.app')

@section('content')

<h3>Liste des Produits</h3>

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

@endsection