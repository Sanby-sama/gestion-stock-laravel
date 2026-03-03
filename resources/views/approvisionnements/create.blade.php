@extends('layouts.app')

@section('content')

<h3>Nouvel Approvisionnement</h3>

<form action="{{ route('approvisionnements.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Produit</label>
        <select name="produit_id" class="form-control">
            @foreach($produits as $p)
                <option value="{{ $p->id }}">{{ $p->design }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Fournisseur</label>
        <select name="fournisseur_id" class="form-control">
            @foreach($fournisseurs as $f)
                <option value="{{ $f->id }}">{{ $f->nom }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Quantité</label>
        <input type="number" name="qteentree" class="form-control">
    </div>

    <button class="btn btn-success">Enregistrer</button>
</form>

@endsection