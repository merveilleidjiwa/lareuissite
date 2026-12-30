<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Livreur;
use App\Support\StatutCommande;

class AdminCommandeController extends Controller
{
    private function donnees(): array
    {
        return [
            'commandes' => Commande::with(['user', 'livreur'])->latest()->get(),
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

    /** La commande est proposée à tous les livreurs : le premier qui accepte la prend. */
    public function envoyer(Commande $commande)
    {
        if ($commande->paiementAVerifier()) {
            return back()->with('error', 'Paiement Mobile Money non vérifié : confirmez-le d\'abord.');
        }

        $ok = Commande::whereKey($commande->id)
            ->whereIn('status', [StatutCommande::PREPARATION, StatutCommande::ASSIGNEE])
            ->update(['status' => StatutCommande::PROPOSEE, 'livreur_id' => null]);

        if (!$ok) {
            return back()->with('error', 'Impossible : la commande a changé.');
        }

        return Livreur::where('statut', 'actif')->where('disponible', true)->exists()
            ? back()->with('success', "Commande #{$commande->id} envoyée aux livreurs.")
            : back()->with('error', "Commande #{$commande->id} envoyée, mais aucun livreur n'est en service.");
    }

    /** Confirmation manuelle après contrôle dans le tableau de bord Kkiapay. */
    public function confirmerPaiement(Commande $commande)
    {
        $commande->update(['paye' => true, 'paiement_verifie_at' => now()]);

        return back()->with('success', "Paiement de la commande #{$commande->id} confirmé.");
    }

    /** Dès ce clic, le client ne peut plus annuler. */
    public function preparer(Commande $commande)
    {
        if ($commande->paiementAVerifier()) {
            return back()->with('error', 'Paiement Mobile Money non vérifié : confirmez-le d\'abord.');
        }

        // mise à jour conditionnelle : si le client vient d'annuler, rien ne change
        $ok = Commande::whereKey($commande->id)->where('status', StatutCommande::EN_ATTENTE)
            ->update(['status' => StatutCommande::PREPARATION]);

        return $ok
            ? back()->with('success', "Commande #{$commande->id} en préparation.")
            : back()->with('error', 'Impossible : la commande a changé (annulée par le client ?).');
    }
}
