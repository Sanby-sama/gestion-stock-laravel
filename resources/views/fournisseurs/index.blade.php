@extends('layouts.app')

@section('content')

<h3>Liste des Fournisseurs</h3>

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

@endsection