<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::orderBy('created_at','desc')->get();
        return view('produits.index', compact('produits'));
    }

    public function create()
    {
        return view('produits.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'design' => 'required|string|max:255'
        ]);

        Produit::create([
            'design' => $request->design,
            'stock' => 0
        ]);

        return redirect()->route('produits.index')
            ->with('success','Produit ajouté avec succès.');
    }

    public function edit($id)
    {
        $produit = Produit::findOrFail($id);
        return view('produits.edit', compact('produit'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'design' => 'required|string|max:255'
        ]);

        $produit = Produit::findOrFail($id);
        $produit->update([
            'design' => $request->design
        ]);

        return redirect()->route('produits.index')
            ->with('success','Produit modifié avec succès.');
    }

    public function destroy($id)
    {
        $produit = Produit::findOrFail($id);
        $produit->delete();

        return redirect()->route('produits.index')
            ->with('success','Produit supprimé.');
    }
}