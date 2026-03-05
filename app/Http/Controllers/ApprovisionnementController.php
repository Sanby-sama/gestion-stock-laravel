<?php

namespace App\Http\Controllers;

use App\Models\Approvisionnement;
use App\Models\Produit;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovisionnementController extends Controller
{
    public function index()
    {
        $approvisionnements = Approvisionnement::with(['produit','fournisseur'])
            ->orderBy('created_at','desc')
            ->get();

        return view('approvisionnements.index', compact('approvisionnements'));
    }

    public function create()
    {
        $produits = Produit::all();
        $fournisseurs = Fournisseur::all();

        return view('approvisionnements.create', compact('produits','fournisseurs'));
    }

    public function store(Request $request)
{
    $request->validate([
        'produit_id' => 'required|exists:produits,id',
        'fournisseur_id' => 'required|exists:fournisseurs,id',
        'qteentree' => 'required|integer|min:1',
    ]);

    Approvisionnement::create([
        'produit_id' => $request->produit_id,
        'fournisseur_id' => $request->fournisseur_id,
        'qteentree' => $request->qteentree,
        'user_id' => Auth::id()
    ]);

    return redirect()->route('approvisionnements.index')
        ->with('success','Approvisionnement ajouté.');
}

    public function edit($id)
    {
        $approvisionnement = Approvisionnement::findOrFail($id);
        $produits = Produit::all();
        $fournisseurs = Fournisseur::all();

        return view('approvisionnements.edit', compact(
            'approvisionnement','produits','fournisseurs'
        ));
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'produit_id' => 'required|exists:produits,id',
        'fournisseur_id' => 'required|exists:fournisseurs,id',
        'qteentree' => 'required|integer|min:1',
    ]);

    $approvisionnement = Approvisionnement::findOrFail($id);

    $approvisionnement->update([
        'produit_id' => $request->produit_id,
        'fournisseur_id' => $request->fournisseur_id,
        'qteentree' => $request->qteentree,
        'user_id' => Auth::id()
    ]);

    return redirect()->route('approvisionnements.index')
        ->with('success','Approvisionnement modifié.');
}

    public function destroy($id)
    {
        $approvisionnement = Approvisionnement::findOrFail($id);
        $approvisionnement->delete();

        return redirect()->route('approvisionnements.index')
            ->with('success','Approvisionnement supprimé.');
    }
}