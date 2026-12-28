<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Produit;

class ProduitController extends Controller
{
    public function index()
    {
        $categories = Categorie::all();
        $produits = Produit::where('statut', 'actif')->get();

        return view('client.produits.index', compact('categories', 'produits'));
    }

    public function promos()
    {
        $produits = Produit::where('statut', 'actif')->where('en_promo', true)->get();

        return view('client.promos.index', compact('produits'));
    }
}
