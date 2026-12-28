<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Livreur;
use App\Support\StatutCommande;
use Illuminate\Http\Request;

class AdminCommandeController extends Controller
{
    private function donnees(): array
    {
        return [
            'commandes' => Commande::with(['user', 'livreur'])->latest()->get(),
            'livreurs' => Livreur::where('statut', 'actif')->where('disponible', true)->orderBy('name')->get(),
        ];
    }

    public function index()
    {
        return view('admin.commandes.index', $this->donnees());
    }

    /** Fragment HTML rechargé automatiquement toutes les 5 s. */
    public function liste()
    {
        return view('admin.commandes._liste', $this->donnees());
    }

    public function assigner(Request $request, Commande $commande)
    {
        $request->validate(['livreur_id' => 'required|exists:livreurs,id']);

        if (!in_array($commande->status, [StatutCommande::EN_ATTENTE, StatutCommande::ASSIGNEE], true)) {
            return back()->with('error', 'Cette commande ne peut plus être (ré)assignée : elle est '.mb_strtolower($commande->status).'.');
        }

        if ($commande->paiementAVerifier()) {
            return back()->with('error', 'Paiement Mobile Money non vérifié : confirmez-le d\'abord (bouton « Confirmer le paiement »).');
        }

        $livreur = Livreur::findOrFail($request->livreur_id);
        if ($livreur->statut !== 'actif') {
            return back()->with('error', 'Ce livreur n\'est pas actif.');
        }
        if (!$livreur->disponible) {
            return back()->with('error', 'Ce livreur s\'est mis hors service.');
        }

        $commande->update(['livreur_id' => $livreur->id, 'status' => StatutCommande::ASSIGNEE]);

        return back()->with('success', "Commande #{$commande->id} assignée à {$livreur->name}.");
    }

    /** Confirmation manuelle après contrôle dans le tableau de bord Kkiapay. */
    public function confirmerPaiement(Commande $commande)
    {
        $commande->update(['paye' => true, 'paiement_verifie_at' => now()]);

        return back()->with('success', "Paiement de la commande #{$commande->id} confirmé.");
    }

    public function annuler(Commande $commande)
    {
        if ($commande->status === StatutCommande::LIVREE) {
            return back()->with('error', 'Une commande livrée ne peut pas être annulée.');
        }

        $commande->update(['status' => StatutCommande::ANNULEE]);

        return back()->with('success', "Commande #{$commande->id} annulée.");
    }
}
