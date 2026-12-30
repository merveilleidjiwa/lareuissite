<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Support\Acces;
use App\Support\Kkiapay;
use App\Support\PrixPanier;
use App\Support\StatutCommande;
use App\Support\TarifLivraison;
use Illuminate\Http\Request;
use InvalidArgumentException;

/**
 * Tunnel de commande appelé par public/script.js.
 * Le navigateur envoie uniquement les produits et leurs options : les prix, les frais
 * de livraison et le statut « payé » sont tous décidés ici, côté serveur.
 */
class CommandeController extends Controller
{
    private const REGLES_PANIER = [
        'lignes' => 'required|array|min:1|max:50',
        'lignes.*.product_id' => 'required|integer',
        'lignes.*.options' => 'required|array',
        'latitude' => 'nullable|numeric|between:-90,90',
        'longitude' => 'nullable|numeric|between:-180,180',
    ];

    /** Montants exacts que le client verra et paiera (appelé avant le paiement). */
    public function estimation(Request $request)
    {
        $data = $request->validate(self::REGLES_PANIER);

        try {
            $panier = PrixPanier::calculer($data['lignes']);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $livraison = TarifLivraison::calculer($data['latitude'] ?? null, $data['longitude'] ?? null);

        if ($refus = $this->horsZone($livraison)) {
            return $refus;
        }

        return response()->json([
            'sous_total' => $panier['sous_total'],
            'frais' => $livraison['frais'],
            'distance' => $livraison['distance'],
            'position' => $livraison['position'],
            'total' => $panier['sous_total'] + $livraison['frais'],
            // Argent : articles = boutique (en ligne) ; livraison = livreur (espèces)
            'a_payer_en_ligne' => $panier['sous_total'],
            'livraison_en_especes' => $livraison['frais'],
            'paiement_livraison_possible' => (bool) config('livraison.paiement_a_la_livraison'),
        ]);
    }

    private function horsZone(array $livraison)
    {
        $max = config('livraison.distance_max_km');
        if ($max <= 0 || $livraison['distance'] === null || $livraison['distance'] <= $max) {
            return null;
        }

        return response()->json([
            'message' => "Désolé, nous livrons jusqu'à {$max} km de la boutique (vous êtes à {$livraison['distance']} km).",
        ], 422);
    }

    public function store(Request $request)
    {
        $data = $request->validate(self::REGLES_PANIER + [
            'reference' => 'required|string|max:50',
            'mode' => 'required|in:livraison,mobile_money',
            'transaction_id' => 'required_if:mode,mobile_money|nullable|string|max:100',
            'total_attendu' => 'nullable|numeric',
            'repere' => 'nullable|string|max:150',
        ]);

        try {
            $panier = PrixPanier::calculer($data['lignes']);
        } catch (InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $livraison = TarifLivraison::calculer($data['latitude'] ?? null, $data['longitude'] ?? null);
        $total = $panier['sous_total'] + $livraison['frais'];

        if ($data['mode'] === 'livraison' && !config('livraison.paiement_a_la_livraison')) {
            return response()->json(['message' => 'Le paiement des articles à la livraison n\'est pas disponible : payez-les en ligne.'], 422);
        }

        if ($data['mode'] === 'livraison' && ($refus = $this->horsZone($livraison))) {
            return $refus;
        }

        // Paiement à la livraison : on refuse si les prix ont changé depuis l'affichage.
        if ($data['mode'] === 'livraison' && isset($data['total_attendu']) && abs($data['total_attendu'] - $total) > 1) {
            return response()->json(['message' => 'Les prix ont changé. Merci de relancer la commande.', 'total' => $total], 409);
        }

        $paye = false;
        $verifieAt = null;

        if ($data['mode'] === 'mobile_money') {
            if (Commande::where('transaction_id', $data['transaction_id'])->exists()) {
                return response()->json(['message' => 'Ce paiement a déjà été utilisé pour une autre commande.'], 422);
            }

            $verif = Kkiapay::verifier($data['transaction_id']);

            if ($verif !== null && $verif['status'] === 'FAILED') {
                return response()->json(['message' => 'Kkiapay indique que ce paiement a échoué.'], 422);
            }

            // « payé » uniquement si Kkiapay confirme le succès ET le montant. Sinon : à vérifier par l'admin.
            if ($verif !== null && $verif['status'] === 'SUCCESS' && $verif['amount'] + 0.5 >= $panier['sous_total']) {
                $paye = true;
                $verifieAt = now();
            }
        }

        $commande = Commande::create([
            'reference' => $data['reference'],
            'user_id' => Acces::id('client'),
            'total_amount' => $total,
            'sous_total' => $panier['sous_total'],
            'frais_livraison' => $livraison['frais'],
            'distance_km' => $livraison['distance'],
            'status' => StatutCommande::EN_ATTENTE,
            'paye' => $paye,
            'mode_paiement' => $data['mode'],
            'transaction_id' => $data['mode'] === 'mobile_money' ? $data['transaction_id'] : null,
            'paiement_verifie_at' => $verifieAt,
            'shipping_address' => trim(($data['repere'] ?? '').($livraison['position'] ? ' ('.$livraison['distance'].' km)' : ' (position non partagée)')),
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'details' => $panier['lignes'],
            'code_confirmation' => (string) random_int(100000, 999999),
        ]);

        return response()->json([
            'ok' => true,
            'id' => $commande->id,
            'total' => $total,
            'paye' => $paye,
            'a_verifier' => $data['mode'] === 'mobile_money' && !$paye,
        ]);
    }

    /** État de mes dernières commandes (interrogé toutes les 5 s par le site). */
    public function etat()
    {
        $commandes = Commande::where('user_id', Acces::id('client'))->latest()->take(10)->get()
            ->map(fn (Commande $c) => [
                'id' => $c->id,
                'reference' => $c->reference,
                'status' => $c->status,
                'label' => StatutCommande::libelleClient($c->status),
                'code' => StatutCommande::codeVisible($c->status) ? $c->code_confirmation : null,
                'paye' => $c->paye,
                'total' => (int) $c->total_amount,
                'annulable' => in_array($c->status, StatutCommande::ANNULABLE, true),
                'facture' => $c->lienFacture(),
                'pdf' => $c->lienPdf(),
            ]);

        return response()->json(['commandes' => $commandes]);
    }

    public function annuler(Request $request, Commande $commande)
    {
        abort_unless((int) $commande->user_id === Acces::id('client'), 403);

        if (!in_array($commande->status, StatutCommande::ANNULABLE, true)) {
            $msg = 'Cette commande ne peut plus être annulée : elle est déjà en préparation.';

            return $request->expectsJson()
                ? response()->json(['message' => $msg], 409)
                : back()->with('erreur', $msg);
        }

        $ok = Commande::whereKey($commande->id)->whereIn('status', StatutCommande::ANNULABLE)
            ->update(['status' => StatutCommande::ANNULEE]);
        if (!$ok) {
            $msg = 'Trop tard : la préparation vient de commencer.';

            return $request->expectsJson()
                ? response()->json(['message' => $msg], 409)
                : back()->with('erreur', $msg);
        }

        $msg = $commande->paye
            ? 'Commande annulée. Pour être remboursé, faites votre réclamation depuis la page Contact.'
            : 'Commande annulée.';

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'message' => $msg])
            : back()->with('success', $msg);
    }

    /** Ancien endpoint, conservé : statut en texte brut. */
    public function statut(Request $request)
    {
        if (!Acces::connecte('client')) {
            return response('', 200)->header('Content-Type', 'text/plain');
        }

        $commande = Commande::where('reference', $request->query('id'))
            ->where('user_id', Acces::id('client'))
            ->first();

        return response($commande?->status ?? '', 200)->header('Content-Type', 'text/plain');
    }
}
