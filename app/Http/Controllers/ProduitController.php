<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::all();

        return view('produits.index', compact('produits'));
    }

    public function create()
{
    return view('produits.create');
}

public function store(Request $request)
{
    $donnees = $request->validate([
        'designation_p' => 'required|string|max:255',
        'type_p' => 'required|string|max:255',
        'prix_ht' => 'required|numeric|min:0',
        'stock_p' => 'required|integer|min:0',
        'ppromo' => 'nullable|numeric|min:0|max:100',
        'date_in' => 'required|date',
    ]);

    $donnees['ppromo'] = $donnees['ppromo'] ?? 0;
    $donnees['times_in'] = now();

    Produit::create($donnees);

    return redirect('/produits')
        ->with('success', 'Produit ajouté avec succès !');
}
public function edit(Produit $produit)
{
    return view('produits.edit', compact('produit'));
}

public function update(Request $request, Produit $produit)
{
    $donnees = $request->validate([
        'designation_p' => 'required|string|max:255',
        'type_p' => 'required|string|max:255',
        'prix_ht' => 'required|numeric|min:0',
        'stock_p' => 'required|integer|min:0',
        'ppromo' => 'nullable|numeric|min:0|max:100',
        'date_in' => 'required|date',
    ]);

    $donnees['ppromo'] = $donnees['ppromo'] ?? 0;

    $produit->update($donnees);

    return redirect('/produits')
        ->with('success', 'Produit modifié avec succès !');
}

public function destroy(Produit $produit)
{
    $produit->delete();

    return redirect('/produits')
        ->with('success', 'Produit supprimé avec succès !');
}



}