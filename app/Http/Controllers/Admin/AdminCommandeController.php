<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Livreur;
use App\Support\Kkiapay;
use App\Support\Recherche;
use Illuminate\Support\Facades\RateLimiter;
use App\Support\StatutCommande;

class AdminCommandeController extends Controller
{
    private function donnees(): array
    {
        $q = trim((string) request('q'));
        return [
            // Celles à traiter d'abord, les terminées ensuite
            'commandes' => Commande::with(['user', 'livreur'])
                // « #47 » ou « 47 » : numéro de commande ; sinon nom ou téléphone du client
                ->when($q !== '', fn ($liste) => $liste->where(function ($w) use ($q) {
                    $numero = ltrim($q, '#');
                    $w->whereHas('user', fn ($u) => Recherche::appliquer($u, $q, ['prenom', 'nom'], 'telephone'));
                    if (ctype_digit($numero)) {
                        $w->orWhere('id', (int) $numero);
                    }
                }))
                ->orderByRaw('CASE WHEN status IN (?, ?) OR (status = ? AND paye = 0) THEN 1 ELSE 0 END', [StatutCommande::LIVREE, StatutCommande::REMBOURSEE, StatutCommande::ANNULEE])
                ->latest()->orderByDesc('id')
                ->paginate(6)
                ->withQueryString()
                ->withPath(route('admin.commandes.index', [], false)),
            // Pour les alertes : calculé sur toutes les commandes, pas seulement la page affichée
            'derniere' => (int) Commande::max('id'),
            'enRetard' => Commande::where('status', StatutCommande::PROPOSEE)
                ->where('updated_at', '<=', now()->subMinutes(StatutCommande::DELAI_ALERTE))
                ->pluck('id'),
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

    /** La boutique confirme avoir donné le colis : le livreur peut alors partir. */
    public function colisRemis(Commande $commande)
    {
        $ok = Commande::whereKey($commande->id)->where('status', StatutCommande::A_LA_BOUTIQUE)
            ->update(['status' => StatutCommande::COLIS_REMIS]);

        return $ok
            ? back()->with('success', "Colis de la commande #{$commande->id} remis au livreur.")
            : back()->with('error', 'Impossible : la commande a changé.');
    }

    /** Colis pas encore remis : la course repart chez tous les livreurs. */
    public function reprendre(Commande $commande)
    {
        $ok = Commande::whereKey($commande->id)
            ->whereIn('status', [StatutCommande::VERS_BOUTIQUE, StatutCommande::A_LA_BOUTIQUE])
            ->update(['status' => StatutCommande::PROPOSEE, 'livreur_id' => null, 'accepte_at' => null, 'a_la_boutique_at' => null]);

        return $ok
            ? back()->with('success', "Course #{$commande->id} reprise et proposée de nouveau aux livreurs.")
            : back()->with('error', 'Impossible : la commande a changé.');
    }

    /** Colis déjà remis : à n'utiliser qu'une fois le colis revenu (ou refait) à la boutique. */
    public function colisRevenu(Commande $commande)
    {
        $ok = Commande::whereKey($commande->id)
            ->whereIn('status', [StatutCommande::COLIS_REMIS, StatutCommande::EN_LIVRAISON])
            ->update(['status' => StatutCommande::PREPARATION, 'livreur_id' => null, 'accepte_at' => null, 'a_la_boutique_at' => null, 'recupere_at' => null]);

        return $ok
            ? back()->with('success', "Commande #{$commande->id} remise en préparation.")
            : back()->with('error', 'Impossible : la commande a changé.');
    }

    /**
     * Rembourse via Kkiapay puis marque la commande. Sans confirmation de Kkiapay, rien ne change.
     * « manuel » : remboursement déjà fait à la main, à taper en toutes lettres.
     */
    public function rembourser(Commande $commande)
    {
        if (!$commande->remboursable()) {
            return back()->with('error', 'Cette commande ne peut pas être remboursée.');
        }

        if (request()->boolean('manuel')) {
            if (mb_strtoupper(trim((string) request('confirmation'))) !== 'REMBOURSE') {
                return back()->with('error', 'Rien n\'a changé : il fallait taper REMBOURSE.');
            }
        } else {
            // Un seul appel par minute et par commande (double clic)
            if (!RateLimiter::attempt('remboursement:'.$commande->id, 1, fn () => true, 60)) {
                return back()->with('error', 'Remboursement déjà demandé : attendez une minute.');
            }
            if (!$commande->transaction_id || !Kkiapay::rembourser($commande->transaction_id)) {
                return back()->with('error', "Commande #{$commande->id} NON remboursée : Kkiapay n'a pas confirmé. Vérifiez dans le tableau de bord Kkiapay.");
            }
        }

        Commande::whereKey($commande->id)->update(['status' => StatutCommande::REMBOURSEE]);

        return back()->with('success', "Commande #{$commande->id} remboursée.");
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
