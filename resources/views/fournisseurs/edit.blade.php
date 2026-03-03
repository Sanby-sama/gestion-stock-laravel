@extends('layouts.app')

@section('content')

<h3>Modifier Fournisseur</h3>

<form action="{{ route('fournisseurs.update',$fournisseur->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nom" value="{{ $fournisseur->nom }}" class="form-control">
    </div>

    <button class="btn btn-primary">Mettre à jour</button>
</form>

@endsection