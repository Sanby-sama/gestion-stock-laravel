@extends('layouts.app')

@section('content')

<h3>Ajouter Fournisseur</h3>

<form action="{{ route('fournisseurs.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" class="form-control" required>
    </div>

    <button class="btn btn-success">Enregistrer</button>
</form>

@endsection