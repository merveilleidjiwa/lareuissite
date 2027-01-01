<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Support\Acces;
use App\Models\Commande;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'produits' => Produit::count(),
            'commandes' => Commande::count(),
            'clients' => User::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function stats()
    {
        $commandes = Commande::latest()->get();

        return view('admin.stats', [
            'commandes' => $commandes,
            // Articles des commandes livrées seulement : la livraison revient au livreur
            'totalCA' => $commandes->where('status', \App\Support\StatutCommande::LIVREE)
                ->sum(fn ($c) => $c->sous_total ?: $c->total_amount - $c->frais_livraison),
            'nbCmd' => $commandes->count(),
            'nbLivreursActifs' => \App\Models\Livreur::where('statut', 'actif')->count(),
        ]);
    }

    public function adminsIndex()
    {
        $admins = Admin::orderBy('name')->get();

        $principal = Admin::principal();

        return view('admin.utilisateurs.index', compact('admins', 'principal'));
    }

    public function supprimerAdmin(Admin $admin)
    {
        $principal = Admin::principal();
        abort_unless($principal && $principal->id === Acces::id('admin'), 403, 'Réservé à l\'administrateur principal.');

        if ($admin->id === $principal->id) {
            return back()->with('error', 'Le compte principal ne peut pas être supprimé.');
        }

        $admin->delete();

        return back()->with('success', "Administrateur {$admin->name} supprimé.");
    }

    public function addAdminForm()
    {
        return view('admin.utilisateurs.create');
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.admins.index')->with('success', 'Administrateur créé.');
    }
}
