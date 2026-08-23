<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $is_connected = true;
        return view('admin.dashboard', ['is_connected' => $is_connected]);
    }

    public function produits(Request $request)
    {
        // Gérer la suppression de produit
        if ($request->has('supprimer_produit')) {
            $id = $request->input('id_produit');
            $produit = DB::table('produits')->where('id', $id)->first();
            if ($produit && $produit->image) {
                $path = str_replace('storage/', '', $produit->image);
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                } else if (file_exists(public_path($produit->image))) {
                    @unlink(public_path($produit->image));
                }
            }
            DB::table('produits')->where('id', $id)->delete();
            return redirect()->route('admin.produits.index')->with('success', 'Produit supprimé !');
        }

        // Gérer l'ajout de produit
        if ($request->has('ajouter_produit')) {
            $nom = $request->input('nom');
            $description = $request->input('description');
            $categorie = $request->input('categorie');
            
            $unite_mesure = $request->input('unite_mesure', 'unite');
            $quantite_mesure = (int)$request->input('quantite_mesure', 1);
            if ($categorie === 'Packs Sur Mesure' || $categorie === 'Packs') {
                $unite_mesure = 'unite';
                $quantite_mesure = 1;
            }
            
            $sous_categorie = null;
            $tarifs_json = null;
            $prix_final = (int)$request->input('prix_standard'); 

            if ($categorie === 'Viandes et Poissons') {
                $sous_categorie = $request->input('sous_categorie');
                if ($sous_categorie === 'viande') {
                    $data_tarifs = [
                        'male' => (int)$request->input('prix_male'),
                        'femelle' => (int)$request->input('prix_femelle'),
                        'abattu' => (int)$request->input('prix_abattu')
                    ];
                    $tarifs_json = json_encode($data_tarifs);
                    $prix_final = (int)$request->input('prix_abattu'); 
                }
            }

            $image_path = null;
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('produits', 'public');
                $image_path = 'storage/' . $path;
            }

            DB::table('produits')->insert([
                'nom' => $nom,
                'description' => $description,
                'prix' => $prix_final,
                'image' => $image_path,
                'categorie' => $categorie,
                'tarifs' => $tarifs_json,
                'sous_categorie' => $sous_categorie,
                'statut' => 'actif',
                'unite_mesure' => $unite_mesure,
                'quantite_mesure' => $quantite_mesure,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            return redirect()->route('admin.produits.index')->with('success', 'Produit ajouté avec succès !');
        }

        // Récupérer les produits pour l'affichage
        $produits = DB::table('produits')->get()->map(function($item) {
            return (array)$item;
        })->toArray();
        $categories = \App\Models\Category::all();

        return view('admin.produits.index', compact('produits', 'categories'));
    }

    public function slides()
    {
        $slides = DB::table('slides')->get()->toArray();
        return view('admin.slides.index', compact('slides'));
    }

    public function livreurs()
    {
        $livreurs = DB::table('livreurs')->orderByDesc('created_at')->get()->toArray();
        return view('admin.livreurs.index', compact('livreurs'));
    }

    public function ajouterLivreur(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:livreurs,email',
            'phone' => 'required|string',
            'password' => 'required|string|min:6'
        ]);

        DB::table('livreurs')->insert([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => \Illuminate\Support\Facades\Hash::make($request->input('password')),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Livreur ajouté avec succès et validé.');
    }

    public function statutLivreur($id)
    {
        $livreur = DB::table('livreurs')->where('id', $id)->first();
        if ($livreur) {
            DB::table('livreurs')->where('id', $id)->update(['is_active' => !$livreur->is_active]);
            return redirect()->back()->with('success', 'Statut du livreur mis à jour.');
        }
        return redirect()->back()->with('error', 'Livreur introuvable.');
    }

    public function supprimerLivreur($id)
    {
        DB::table('livreurs')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Livreur supprimé.');
    }

    public function promos()
    {
        $produits = \Illuminate\Support\Facades\DB::table('produits')->get()->map(function($item) {
            return (array)$item;
        })->toArray();
        return view('admin.promos.index', compact('produits'));
    }

    public function ajouterPromo(Request $request)
    {
        $request->validate([
            'produit_id' => 'required|integer',
            'nom_promo' => 'required|string|max:255',
            'pourcentage' => 'required|integer|min:1|max:99',
        ]);

        \Illuminate\Support\Facades\DB::table('produits')->where('id', $request->input('produit_id'))->update([
            'en_promo' => true,
            'nom_promo' => $request->input('nom_promo'),
            'pourcentage_promo' => $request->input('pourcentage'),
        ]);

        return redirect()->back()->with('success', 'Promotion appliquée au produit avec succès.');
    }

    public function retirerPromo($id)
    {
        \Illuminate\Support\Facades\DB::table('produits')->where('id', $id)->update([
            'en_promo' => false,
            'nom_promo' => null,
            'pourcentage_promo' => null,
        ]);

        return redirect()->back()->with('success', 'Promotion retirée avec succès.');
    }

    public function stats()
    {
        return view('admin.stats');
    }

    public function addAdmin()
    {
        return view('admin.utilisateurs.create');
    }

    public function toggleStatutProduit($id)
    {
        $produit = DB::table('produits')->where('id', $id)->first();
        if ($produit) {
            $newStatut = $produit->statut === 'actif' ? 'inactif' : 'actif';
            DB::table('produits')->where('id', $id)->update(['statut' => $newStatut]);
        }
        return redirect()->back()->with('success', 'Statut du produit mis à jour.');
    }

    public function toggleStockProduit($id)
    {
        $produit = DB::table('produits')->where('id', $id)->first();
        if ($produit) {
            $newStock = $produit->en_stock ? 0 : 1;
            DB::table('produits')->where('id', $id)->update(['en_stock' => $newStock]);
        }
        return redirect()->back()->with('success', 'Stock du produit mis à jour.');
    }

    public function ajouterSlide(Request $request)
    {
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('slides', 'public');
            DB::table('slides')->insert([
                'image' => 'storage/' . $path,
                'statut' => 'actif',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            return redirect()->back()->with('success', 'Slide ajouté avec succès !');
        }
        return redirect()->back()->with('error', 'Veuillez sélectionner une image.');
    }

    public function toggleStatutSlide($id)
    {
        $slide = DB::table('slides')->where('id', $id)->first();
        if ($slide) {
            $newStatut = $slide->statut === 'actif' ? 'inactif' : 'actif';
            DB::table('slides')->where('id', $id)->update(['statut' => $newStatut]);
        }
        return redirect()->back()->with('success', 'Statut du slide mis à jour.');
    }

    public function supprimerSlide($id)
    {
        $slide = DB::table('slides')->where('id', $id)->first();
        if ($slide && $slide->image) {
            $path = str_replace('storage/', '', $slide->image);
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }
        DB::table('slides')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Slide supprimé !');
    }
}
