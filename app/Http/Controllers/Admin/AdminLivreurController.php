<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livreur;
use App\Support\Recherche;
use App\Support\Acces;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * L'admin consulte les dossiers et décide (valider / refuser / suspendre / supprimer).
 * Il ne crée pas de livreur et ne modifie ni ses informations ni son mot de passe :
 * le livreur s'inscrit lui-même et gère son profil.
 */
class AdminLivreurController extends Controller
{
    public const MOTIFS = [
        'illisible' => 'Photos illisibles ou floues',
        'visage' => 'Le visage ne correspond pas à la pièce d\'identité',
        'expiree' => 'Pièce d\'identité expirée ou invalide',
        'nom' => 'Le nom ne correspond pas à celui de l\'inscription',
        'autre' => 'Autre raison',
    ];

    public function index()
    {
        // Les dossiers à valider d'abord
        $livreurs = Recherche::appliquer(Livreur::query(), (string) request('q'), ['name', 'email'], 'phone')
            ->orderByRaw("CASE WHEN statut = 'en_attente' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.livreurs.index', ['livreurs' => $livreurs, 'motifs' => self::MOTIFS]);
    }

    public function toggleStatut(Livreur $livreur)
    {
        if (!in_array($livreur->statut, ['actif', 'suspendu'], true)) {
            return back()->with('error', 'Seul un livreur validé peut être suspendu ou réactivé.');
        }

        $livreur->update(['statut' => $livreur->statut === 'actif' ? 'suspendu' : 'actif']);

        if ($livreur->statut === 'suspendu' && $livreur->enMission()) {
            return back()->with('success', 'Livreur suspendu : aucune nouvelle course. Il peut terminer celle en cours (ou reprenez-la depuis Commandes).');
        }

        return back()->with('success', 'Statut du livreur mis à jour.');
    }

    /** Validation : l'identité a été comparée aux photos, puis les documents sont supprimés. */
    public function valider(Request $request, Livreur $livreur)
    {
        if ($livreur->statut !== 'en_attente') {
            return back()->with('error', 'Cette candidature a déjà été traitée.');
        }

        $request->validate([
            'verif_lisible' => 'accepted',
            'verif_nom' => 'accepted',
            'verif_visage' => 'accepted',
            'verif_appel' => 'accepted',
        ], ['accepted' => 'Cochez toutes les vérifications avant de valider.']);

        $livreur->supprimerDocuments();
        $livreur->update([
            'statut' => 'actif',
            'disponible' => true,
            'motif_refus' => null,
            'identite_verifiee_at' => now(),
            'identite_verifiee_par' => Acces::id('admin'),
        ]);

        return back()->with('success', 'Livreur validé. Ses documents ont été supprimés.');
    }

    /** Refus : le livreur est invité à reprendre ses photos ; les anciennes sont supprimées. */
    public function refuser(Request $request, Livreur $livreur)
    {
        if ($livreur->statut !== 'en_attente') {
            return back()->with('error', 'Cette candidature a déjà été traitée.');
        }

        $request->validate([
            'motif' => 'required|in:'.implode(',', array_keys(self::MOTIFS)),
            'precision' => 'nullable|string|max:150',
        ], ['motif.required' => 'Choisissez un motif de refus.']);

        $texte = self::MOTIFS[$request->motif];
        if ($request->filled('precision')) {
            $texte .= ' — '.$request->precision;
        }

        $livreur->supprimerDocuments();
        $livreur->update(['statut' => 'refuse', 'motif_refus' => $texte]);

        return back()->with('success', 'Candidature refusée : le livreur sera invité à reprendre ses photos.');
    }

    /** Consultation d'un document, possible tant que la candidature n'est pas traitée. */
    public function voirDocument(Livreur $livreur, string $type)
    {
        abort_unless(in_array($type, ['photo_id', 'photo_selfie']), 404);

        $path = $livreur->{$type};
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path);
    }

    public function destroy(Livreur $livreur)
    {
        if ($livreur->enMission()) {
            return back()->with('error', 'Ce livreur a une course en cours : reprenez-la (page Commandes) avant de le supprimer.');
        }

        $livreur->supprimerDocuments();
        $livreur->delete();

        return redirect()->route('admin.livreurs.index')->with('success', 'Livreur supprimé.');
    }
}
