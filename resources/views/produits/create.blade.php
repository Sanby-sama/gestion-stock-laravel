@extends('layouts.app')

@section('content')

<h3>Ajouter Produit</h3>

<form action="{{ route('produits.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Design</label>
        <input type="text" name="design" class="form-control" required>
    </div>

    <button class="btn btn-success">Enregistrer</button>
</form>

@endsection