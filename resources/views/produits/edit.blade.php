@extends('layouts.app')

@section('content')

<h3>Modifier Produit</h3>

<form action="{{ route('produits.update',$produit->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Design</label>
        <input type="text" name="design" value="{{ $produit->design }}" class="form-control">
    </div>

    <button class="btn btn-primary">Mettre à jour</button>
</form>

@endsection