<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Livreur;
use App\Support\StatutCommande;
use App\Support\TarifLivraison;

class AdminSuiviController extends Controller
{
    public function index()
    {
        return view('admin.suivi.index', [
            'boutique' => ['lat' => TarifLivraison::BOUTIQUE_LAT, 'lon' => TarifLivraison::BOUTIQUE_LON],
        ]);
    }

    /**
     * Position des livreurs qui ont une course en cours.
     * Repli si le GPS se coupe : on garde la dernière position connue, on affiche son ancienneté,
     * la dernière étape franchie (acceptée, à la boutique, commande récupérée) et un lien pour l'appeler.
     */
    public function donnees()
    {
        $maintenant = now()->timestamp;
        $liste = [];

        foreach (Livreur::whereIn('statut', ['actif', 'suspendu'])->get() as $l) {
            $mission = Commande::where('livreur_id', $l->id)->whereIn('status', StatutCommande::MISSION)->latest('updated_at')->first();
            if (!$mission) {
                continue;
            }

            $age = $l->derniere_position_at ? max(0, $maintenant - $l->derniere_position_at->timestamp) : null;
            $etat = $age === null ? 'inconnu' : ($age <= 30 ? 'direct' : ($age <= 300 ? 'faible' : 'perdu'));

            $etape = match (true) {
                $mission->recupere_at !== null => 'a récupéré la commande à '.$mission->recupere_at->format('H:i'),
                $mission->a_la_boutique_at !== null => 'est arrivé à la boutique à '.$mission->a_la_boutique_at->format('H:i'),
                $mission->accepte_at !== null => 'a accepté la course à '.$mission->accepte_at->format('H:i'),
                default => 'course assignée à '.$mission->updated_at->format('H:i'),
            };

            $liste[] = [
                'id' => $l->id,
                'nom' => $l->name,
                'telephone' => $l->phone,
                'lat' => $l->derniere_lat !== null ? (float) $l->derniere_lat : null,
                'lon' => $l->derniere_lon !== null ? (float) $l->derniere_lon : null,
                'precision' => $l->derniere_precision,
                'age' => $age,
                'etat' => $etat,
                'etape' => $etape,
                'mission' => [
                    'id' => $mission->id,
                    'statut' => $mission->status,
                    'adresse' => $mission->shipping_address,
                    'lat' => $mission->latitude !== null ? (float) $mission->latitude : null,
                    'lon' => $mission->longitude !== null ? (float) $mission->longitude : null,
                ],
            ];
        }

        return response()->json(['livreurs' => $liste, 'serveur' => $maintenant]);
    }
}
