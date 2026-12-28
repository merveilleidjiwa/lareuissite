<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\TarifLivraison;
use Illuminate\Http\Request;

class AdminLivraisonController extends Controller
{
    public function index()
    {
        return view('admin.livraison.index', ['prixKm' => TarifLivraison::prixKm()]);
    }

    public function tarif(Request $request)
    {
        $request->validate(['prix_km' => 'required|integer|min:0']);

        TarifLivraison::definir((int) $request->prix_km);

        return back()->with('success', 'Tarif de livraison mis à jour.');
    }
}
