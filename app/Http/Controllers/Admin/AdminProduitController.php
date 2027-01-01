<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Produit;
use App\Models\Slide;
use App\Support\Recherche;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProduitController extends Controller
{
    // --- Produits ---

    public function index()
    {
        $produits = Recherche::appliquer(Produit::query(), (string) request('q'), ['nom', 'categorie', 'sous_categorie'])
            ->latest()->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.produits.index', compact('produits'));
    }

    public function create()
    {
        $categories = Categorie::all();

        return view('admin.produits.create', compact('categories'));
    }

    private function regles(): array
    {
        return [
            'nom' => 'required|string|max:255',
            'categorie' => 'required|string',
            'description' => 'nullable|string',
            'prix_standard' => 'nullable|integer|min:0',
            'prix_male' => 'nullable|integer|min:0',
            'prix_femelle' => 'nullable|integer|min:0',
            'prix_abattu' => 'nullable|integer|min:0',
            'sous_categorie' => 'nullable|in:viande,poisson',
            'unite_mesure' => 'nullable|in:g,kg,unite',
            'quantite_mesure' => 'nullable|integer|min:1',
        ];
    }

    /** Champs du produit déduits du formulaire (identique à l'ajout et à la modification). */
    private function champs(Request $request): array
    {
        $unite = $request->input('unite_mesure', 'unite');
        $quantite = (int) $request->input('quantite_mesure', 1);
        if (in_array($request->categorie, ['Packs Sur Mesure', 'Packs', 'Packs Promo'], true)) {
            $unite = 'unite';
            $quantite = 1;
        }

        $sousCategorie = null;
        $tarifs = null;
        $prix = (int) $request->input('prix_standard');

        if ($request->categorie === 'Viandes et Poissons') {
            $sousCategorie = $request->input('sous_categorie');
            if ($sousCategorie === 'viande') {
                $tarifs = [
                    'male' => (int) $request->input('prix_male'),
                    'femelle' => (int) $request->input('prix_femelle'),
                    'abattu' => (int) $request->input('prix_abattu'),
                ];
                $prix = (int) $request->input('prix_abattu');
            }
        }

        return [
            'nom' => $request->nom,
            'description' => $request->description,
            'prix' => $prix,
            'categorie' => $request->categorie,
            'sous_categorie' => $sousCategorie,
            'tarifs' => $tarifs,
            'unite_mesure' => $unite,
            'quantite_mesure' => $quantite,
        ];
    }

    public function store(Request $request)
    {
        $request->validate($this->regles() + ['image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120']);

        $champs = $this->champs($request);
        if ($champs['prix'] <= 0) {
            return back()->withInput()->with('error', 'Indiquez un prix supérieur à 0.');
        }

        $produit = Produit::create($champs + ['statut' => 'actif']);

        if ($request->hasFile('image')) {
            $produit->update(['image' => $request->file('image')->store("produits/{$produit->id}", 'public')]);
        }

        return redirect()->route('admin.produits.index')->with('success', 'Produit ajouté avec succès !');
    }

    public function edit(Produit $produit)
    {
        $categories = Categorie::all();

        return view('admin.produits.edit', compact('produit', 'categories'));
    }

    public function update(Request $request, Produit $produit)
    {
        $request->validate($this->regles() + [
            'statut' => 'required|in:actif,inactif',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $champs = $this->champs($request);
        if ($champs['prix'] <= 0) {
            return back()->withInput()->with('error', 'Indiquez un prix supérieur à 0.');
        }

        $champs['statut'] = $request->statut;
        $champs['en_stock'] = $request->boolean('en_stock');

        if ($request->hasFile('image')) {
            if ($produit->image) {
                Storage::disk('public')->delete($produit->image);
            }
            $champs['image'] = $request->file('image')->store("produits/{$produit->id}", 'public');
        }

        $produit->update($champs);

        return redirect()->route('admin.produits.index')->with('success', 'Produit modifié.');
    }

    public function destroy(Produit $produit)
    {
        if ($produit->image) {
            Storage::disk('public')->delete($produit->image);
        }
        $produit->delete();

        return redirect()->route('admin.produits.index')->with('success', 'Produit supprimé !');
    }

    public function toggleStatut(Produit $produit)
    {
        $produit->update(['statut' => $produit->statut === 'actif' ? 'inactif' : 'actif']);

        return redirect()->back()->with('success', 'Statut du produit mis à jour.');
    }

    public function toggleStock(Produit $produit)
    {
        $produit->update(['en_stock' => !$produit->en_stock]);

        return redirect()->back()->with('success', 'Stock du produit mis à jour.');
    }

    // --- Promos ---

    public function promosIndex()
    {
        // Les promos en cours d'abord
        $produits = Recherche::appliquer(Produit::query(), (string) request('q'), ['nom', 'categorie'])
            ->orderByDesc('en_promo')->latest()->orderByDesc('id')->paginate(12)->withQueryString();

        return view('admin.promos.index', compact('produits'));
    }

    public function ajouterPromo(Request $request)
    {
        $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'nom_promo' => 'required|string|max:255',
            'pourcentage' => 'required|integer|min:1|max:99',
        ]);

        Produit::find($request->produit_id)->update([
            'en_promo' => true,
            'nom_promo' => $request->nom_promo,
            'pourcentage_promo' => $request->pourcentage,
        ]);

        return redirect()->back()->with('success', 'Promotion appliquée au produit avec succès.');
    }

    public function retirerPromo(Produit $produit)
    {
        $produit->update(['en_promo' => false, 'nom_promo' => null, 'pourcentage_promo' => null]);

        return redirect()->back()->with('success', 'Promotion retirée avec succès.');
    }

    // --- Slides (bannières page d'accueil) ---

    public function slidesIndex()
    {
        return view('admin.slides.index', ['slides' => Slide::latest()->get()]);
    }

    public function slidesCreate()
    {
        return view('admin.slides.create');
    }

    public function ajouterSlide(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'image_mobile' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $slide = Slide::create(['image' => '', 'statut' => 'actif']);
        $slide->update(['image' => $request->file('image')->store("slides/{$slide->id}", 'public')]);
        if ($request->hasFile('image_mobile')) {
            $request->file('image_mobile')->store("slides/{$slide->id}/mobile", 'public');
        }

        return redirect()->route('admin.slides.index')->with('success', 'Slide ajouté avec succès !');
    }

    public function toggleStatutSlide(Slide $slide)
    {
        $slide->update(['statut' => $slide->statut === 'actif' ? 'inactif' : 'actif']);

        return redirect()->back()->with('success', 'Statut du slide mis à jour.');
    }

    public function supprimerSlide(Slide $slide)
    {
        if ($slide->image) {
            Storage::disk('public')->delete($slide->image);
        }
        Storage::disk('public')->deleteDirectory("slides/{$slide->id}/mobile");
        $slide->delete();

        return redirect()->back()->with('success', 'Slide supprimé !');
    }
}
