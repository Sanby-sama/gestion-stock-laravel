<x-app-layout>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Modifier un approvisionnement
    </h2>
</x-slot>

<div class="py-6">
<div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

<div class="bg-white shadow-lg rounded-xl p-6">

<h3 class="text-lg font-semibold text-gray-700 mb-6">
    Modifier les informations
</h3>

<form action="{{ route('approvisionnements.update', $approvisionnement->id) }}" method="POST">

@csrf
@method('PUT')

{{-- Produit --}}
<div class="mb-4">
<label class="block text-sm font-medium text-gray-700 mb-2">
Produit
</label>

<select name="produit_id"
class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">

@foreach($produits as $produit)

<option value="{{ $produit->id }}"
{{ $produit->id == $approvisionnement->produit_id ? 'selected' : '' }}>

{{ $produit->design }}

</option>

@endforeach

</select>

@error('produit_id')
<p class="text-red-500 text-sm mt-1">{{ $message }}</p>
@enderror

</div>

{{-- Fournisseur --}}
<div class="mb-4">
<label class="block text-sm font-medium text-gray-700 mb-2">
Fournisseur
</label>

<select name="fournisseur_id"
class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">

@foreach($fournisseurs as $fournisseur)

<option value="{{ $fournisseur->id }}"
{{ $fournisseur->id == $approvisionnement->fournisseur_id ? 'selected' : '' }}>

{{ $fournisseur->nom }}

</option>

@endforeach

</select>

@error('fournisseur_id')
<p class="text-red-500 text-sm mt-1">{{ $message }}</p>
@enderror

</div>

{{-- Quantité --}}
<div class="mb-6">
<label class="block text-sm font-medium text-gray-700 mb-2">
Quantité
</label>

<input type="number"
name="qteentree"
value="{{ $approvisionnement->qteentree }}"
min="1"
class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">

@error('qteentree')
<p class="text-red-500 text-sm mt-1">{{ $message }}</p>
@enderror

</div>

{{-- Boutons --}}
<div class="flex justify-end space-x-3">

<a href="{{ route('approvisionnements.index') }}"
class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
Annuler
</a>

<button type="submit"
class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition shadow">
Mettre à jour
</button>

</div>

</form>

</div>

</div>
</div>

</x-app-layout>