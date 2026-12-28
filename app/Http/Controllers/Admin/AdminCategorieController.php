<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminCategorieController extends Controller
{
    /** Ces noms pilotent la logique du site (prix viande/poisson, packs) : on ne les touche pas. */
    public const PROTEGEES = ['Viandes et Poissons', 'Packs', 'Packs Sur Mesure', 'Packs Promo'];

    public function index()
    {
        $categories = Categorie::orderBy('name')->get()->each(
            fn ($c) => $c->nb_produits = Produit::where('categorie', $c->name)->count()
        );

        return view('admin.categories.index', ['categories' => $categories, 'protegees' => self::PROTEGEES]);
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100|unique:categories,name']);

        Categorie::create(['name' => $request->name, 'slug' => Str::slug($request->name)]);

        return redirect()->route('admin.categories.index')->with('success', 'Catégorie ajoutée.');
    }

    public function update(Request $request, Categorie $categorie)
    {
        if (in_array($categorie->name, self::PROTEGEES, true)) {
            return back()->with('error', 'Cette catégorie est liée au fonctionnement du site : elle ne peut pas être renommée.');
        }

        $request->validate(['name' => 'required|string|max:100|unique:categories,name,'.$categorie->id]);

        DB::transaction(function () use ($request, $categorie) {
            Produit::where('categorie', $categorie->name)->update(['categorie' => $request->name]);
            $categorie->update(['name' => $request->name, 'slug' => Str::slug($request->name)]);
        });

        return back()->with('success', 'Catégorie renommée (les produits suivent).');
    }

    public function destroy(Categorie $categorie)
    {
        if (in_array($categorie->name, self::PROTEGEES, true)) {
            return back()->with('error', 'Cette catégorie est liée au fonctionnement du site : elle ne peut pas être supprimée.');
        }

        if (Produit::where('categorie', $categorie->name)->exists()) {
            return back()->with('error', 'Cette catégorie contient encore des produits : déplacez-les d\'abord.');
        }

        $categorie->delete();

        return back()->with('success', 'Catégorie supprimée.');
    }
}
