<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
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
            'totalCA' => $commandes->sum('total_amount'),
            'nbCmd' => $commandes->count(),
            'nbLivreursActifs' => \App\Models\Livreur::where('statut', 'actif')->count(),
        ]);
    }

    public function adminsIndex()
    {
        $admins = Admin::orderBy('name')->get();

        return view('admin.utilisateurs.index', compact('admins'));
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
