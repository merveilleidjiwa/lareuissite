<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Commande;
use App\Models\Livreur;
use App\Support\Acces;
use App\Support\StatutCommande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;

class LivreurController extends Controller
{
    public function registerForm()
    {
        return view('client.auth.sign_up_livreur');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:livreurs,email',
            'phone' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
            'photo_id' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'photo_selfie' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
            'password.confirmed' => 'Les deux mots de passe ne sont pas identiques.',
            'uploaded' => 'Le fichier « :attribute » n\'a pas pu être envoyé (trop lourd ?).',
            'image' => 'Le fichier « :attribute » doit être une image.',
            'mimes' => 'Le fichier « :attribute » doit être au format JPG ou PNG.',
            'max' => 'Le fichier « :attribute » dépasse 5 Mo.',
        ], [
            'name' => 'nom', 'phone' => 'téléphone', 'password' => 'mot de passe',
            'photo_id' => 'pièce d\'identité', 'photo_selfie' => 'selfie',
        ]);

        // On crée d'abord le livreur sans les photos pour obtenir son id,
        // qui sert de nom de dossier unique pour ses deux documents.
        $livreur = Livreur::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'statut' => 'en_attente',
        ]);

        $dossier = "livreurs/{$livreur->id}";

        // Documents d'identité : disque privé, jamais exposé par URL publique.
        $photoIdPath = $request->file('photo_id')->store($dossier, 'local');
        $photoSelfiePath = $request->file('photo_selfie')->store($dossier, 'local');

        $livreur->update([
            'photo_id' => $photoIdPath,
            'photo_selfie' => $photoSelfiePath,
        ]);

        return redirect()->route('livreur.login')
            ->with('success', 'Dès que votre profil sera confirmé vous pourrez accéder aux livraisons. Vous pouvez vous connecter pour suivre votre statut.');
    }

    public function loginForm()
    {
        return view('client.auth.sign_in_livreur');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $livreur = Livreur::where('email', $request->email)->first();

        if ($livreur && Hash::check($request->password, $livreur->password)) {
            // Un livreur en attente peut se connecter : son tableau de bord affiche
            // son statut et bloque l'accès aux missions.
            $request->session()->regenerate();
            Acces::connecter('livreur', $livreur->id, $livreur->name);

            return redirect()->route('livreur');
        }

        return redirect()->back()->with('erreur', 'Identifiants incorrects.');
    }

    public function logout(Request $request)
    {
        Acces::deconnecter('livreur');
        $request->session()->regenerateToken();

        return redirect()->route('livreur.login');
    }

    private function livreurConnecte(): Livreur
    {
        $livreur = Livreur::find(Acces::id('livreur'));
        abort_unless($livreur, 401);

        return $livreur;
    }

    private function missionsDe(Livreur $livreur)
    {
        if (!$livreur->peutTravailler()) {
            return collect();
        }

        return Commande::with('user')
            ->where('livreur_id', $livreur->id)
            ->whereIn('status', StatutCommande::MISSION)
            ->orderBy('updated_at')
            ->get();
    }

    /** Courses proposées : seulement à un livreur en service et sans course en cours. */
    private function offresPour(Livreur $livreur, $missions)
    {
        if (!$livreur->isActif() || !$livreur->disponible || $missions->isNotEmpty()) {
            return collect();
        }

        return Commande::where('status', StatutCommande::PROPOSEE)->orderBy('updated_at')->get();
    }

    /** Rémunération du livreur = frais de livraison des courses terminées. */
    private function gains(Livreur $livreur): array
    {
        $livrees = fn () => Commande::where('livreur_id', $livreur->id)->where('status', StatutCommande::LIVREE);

        return [
            'aujourdhui' => (int) $livrees()->whereDate('livree_at', today())->sum('frais_livraison'),
            'semaine' => (int) $livrees()->where('livree_at', '>=', now()->subDays(7))->sum('frais_livraison'),
            'total' => (int) $livrees()->sum('frais_livraison'),
            'nombre' => $livrees()->count(),
            'dernieres' => $livrees()->latest('livree_at')->take(5)->get(['id', 'frais_livraison', 'livree_at']),
        ];
    }

    public function dashboard()
    {
        $livreur = $this->livreurConnecte();
        $isActive = $livreur->peutTravailler();
        $missions = $this->missionsDe($livreur);
        $gains = $this->gains($livreur);

        $offres = $this->offresPour($livreur, $missions);

        return view('client.dashboard.livreur', compact('isActive', 'livreur', 'missions', 'gains', 'offres'));
    }

    /** Position GPS envoyée régulièrement par le téléphone du livreur pendant une course. */
    public function position(Request $request)
    {
        $d = $request->validate([
            'lat' => 'required|numeric|between:-90,90',
            'lon' => 'required|numeric|between:-180,180',
            'precision' => 'nullable|numeric|min:0|max:100000',
        ]);

        Livreur::whereKey(Acces::id('livreur'))->update([
            'derniere_lat' => $d['lat'],
            'derniere_lon' => $d['lon'],
            'derniere_precision' => isset($d['precision']) ? (int) $d['precision'] : null,
            'derniere_position_at' => now(),
        ]);

        return response()->json(['ok' => true]);
    }

    /** Fragment HTML rechargé automatiquement sur le tableau de bord. */
    public function missions()
    {
        $livreur = $this->livreurConnecte();
        $missions = $this->missionsDe($livreur);
        $gains = $this->gains($livreur);

        $offres = $this->offresPour($livreur, $missions);

        return view('client.dashboard._missions', compact('missions', 'gains', 'offres'));
    }

    /** Fait passer une mission d'un statut à l'autre, si elle appartient bien à ce livreur. */
    private function transition(Commande $commande, array $depuis, string $vers, array $extra = [])
    {
        abort_unless((int) $commande->livreur_id === Acces::id('livreur'), 403);

        if (!in_array($commande->status, $depuis, true)) {
            return redirect()->route('livreur')->with('error', 'Cette étape n\'est plus possible (la commande a changé).');
        }

        // mise à jour conditionnelle : la boutique a pu reprendre la course entre-temps
        Commande::whereKey($commande->id)->where('livreur_id', Acces::id('livreur'))
            ->whereIn('status', $depuis)->update(['status' => $vers] + $extra);

        return redirect()->route('livreur');
    }

    /** Premier arrivé, premier servi ; une seule course à la fois. */
    public function accepter(Commande $commande)
    {
        $message = DB::transaction(function () use ($commande) {
            // verrou sur le livreur : deux clics simultanés ne donnent pas deux courses
            $livreur = Livreur::whereKey(Acces::id('livreur'))->lockForUpdate()->firstOrFail();

            if (!$livreur->isActif() || !$livreur->disponible) {
                return 'Passez en service pour accepter une course.';
            }
            if (Commande::where('livreur_id', $livreur->id)->whereIn('status', StatutCommande::MISSION)->exists()) {
                return 'Terminez votre course avant d\'en accepter une autre.';
            }

            $prise = Commande::whereKey($commande->id)->where('status', StatutCommande::PROPOSEE)->whereNull('livreur_id')
                ->update(['livreur_id' => $livreur->id, 'status' => StatutCommande::VERS_BOUTIQUE, 'accepte_at' => now()]);

            return $prise ? null : 'Trop tard : un autre livreur a pris cette course.';
        });

        return $message
            ? redirect()->route('livreur')->with('error', $message)
            : redirect()->route('livreur');
    }

    public function arriveBoutique(Commande $commande)
    {
        return $this->transition($commande, [StatutCommande::VERS_BOUTIQUE], StatutCommande::A_LA_BOUTIQUE, ['a_la_boutique_at' => now()]);
    }

    public function commandeRecue(Commande $commande)
    {
        return $this->transition($commande, [StatutCommande::COLIS_REMIS], StatutCommande::EN_LIVRAISON, ['recupere_at' => now()]);
    }

    public function finaliserLivraison(Request $request, Commande $commande)
    {
        abort_unless((int) $commande->livreur_id === Acces::id('livreur'), 403);

        if ($commande->status !== StatutCommande::EN_LIVRAISON) {
            return redirect()->route('livreur')->with('error', 'Cette commande n\'est pas en cours de livraison.');
        }

        $request->validate(['code' => 'required|digits:6']);

        // 5 erreurs sur une commande : saisie bloquée 15 minutes
        $cle = 'code-livraison:'.$commande->id;
        if (RateLimiter::tooManyAttempts($cle, 5)) {
            $minutes = (int) ceil(RateLimiter::availableIn($cle) / 60);

            return back()->withErrors(['code' => "Commande #{$commande->id} bloquée après 5 erreurs. Réessayez dans {$minutes} min."]);
        }

        // Preuve de livraison : le client donne son code de confirmation au livreur.
        if (!hash_equals((string) $commande->code_confirmation, (string) $request->code)) {
            RateLimiter::hit($cle, 900);
            $reste = RateLimiter::remaining($cle, 5);

            return back()->withErrors(['code' => "Code incorrect pour la commande #{$commande->id}. ".($reste ? "Il reste {$reste} essai(s)." : 'Saisie bloquée 15 minutes.')]);
        }

        RateLimiter::clear($cle);
        $commande->update(['status' => StatutCommande::LIVREE, 'livree_at' => now()]);

        return redirect()->route('livreur')->with('success', 'Livraison confirmée.');
    }

    // --- Profil du livreur ---

    public function profil()
    {
        $livreur = $this->livreurConnecte();
        $gains = $this->gains($livreur);
        $historique = Commande::where('livreur_id', $livreur->id)->where('status', StatutCommande::LIVREE)
            ->latest('livree_at')->take(30)->get(['id', 'shipping_address', 'frais_livraison', 'livree_at']);
        $enMission = Commande::where('livreur_id', $livreur->id)->whereIn('status', StatutCommande::MISSION)->exists();

        return view('client.dashboard.livreur_profil', compact('livreur', 'gains', 'historique', 'enMission'));
    }

    /** Le livreur peut changer son téléphone et son email ; le nom reste celui de sa pièce d'identité. */
    public function majProfil(Request $request)
    {
        $livreur = $this->livreurConnecte();

        $request->validate([
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:255|unique:livreurs,email,'.$livreur->id,
            'current_password' => 'nullable|string',
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'email' => 'Adresse email invalide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'max' => 'Le champ :attribute est trop long.',
        ], ['phone' => 'téléphone', 'email' => 'email']);

        $emailChange = mb_strtolower($request->email) !== mb_strtolower($livreur->email);
        if ($emailChange && !Hash::check((string) $request->current_password, $livreur->password)) {
            return back()->withInput()->withErrors(['current_password' => 'Pour changer votre adresse email, saisissez votre mot de passe actuel correct.']);
        }

        $livreur->update(['phone' => $request->phone, 'email' => $request->email]);

        return back()->with('success', 'Vos informations ont été mises à jour.');
    }

    public function majMotDePasse(Request $request)
    {
        $livreur = $this->livreurConnecte();

        $request->validate([
            'ancien_mot_de_passe' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'ancien_mot_de_passe.required' => 'Saisissez votre mot de passe actuel.',
            'password.required' => 'Saisissez le nouveau mot de passe.',
            'password.min' => 'Le nouveau mot de passe doit contenir au moins 6 caractères.',
            'password.confirmed' => 'Les deux nouveaux mots de passe ne sont pas identiques.',
        ]);

        if (!Hash::check($request->ancien_mot_de_passe, $livreur->password)) {
            return back()->withErrors(['ancien_mot_de_passe' => 'Mot de passe actuel incorrect.']);
        }

        $livreur->password = $request->password;   // haché automatiquement par le modèle
        $livreur->save();
        $request->session()->regenerate();
        if ($request->boolean('deconnecter_autres')) {
            Acces::couper('livreur', $livreur->id);
            Acces::garder('livreur');
        }

        return back()->with('success', 'Mot de passe modifié.');
    }

    /** « En service » / « Hors service » : un livreur hors service ne reçoit plus de courses. */
    public function disponibilite(Request $request)
    {
        $livreur = $this->livreurConnecte();

        if (!$livreur->isActif()) {
            return back()->with('error', 'Votre compte doit d\'abord être validé par la boutique.');
        }

        $veut = $request->boolean('disponible');

        if (!$veut && Commande::where('livreur_id', $livreur->id)->whereIn('status', StatutCommande::MISSION)->exists()) {
            return back()->with('error', 'Terminez vos courses en cours avant de vous mettre hors service.');
        }

        $livreur->update(['disponible' => $veut]);

        return back()->with('success', $veut
            ? 'Vous êtes en service : vous pouvez recevoir des courses.'
            : 'Vous êtes hors service : aucune course ne vous sera assignée.');
    }

    // --- Reprise des documents après un refus ---

    public function documentsForm()
    {
        $livreur = $this->livreurConnecte();

        if ($livreur->statut !== 'refuse') {
            return redirect()->route('livreur.profil')->with('error', 'Vous n\'avez pas de documents à renvoyer.');
        }

        return view('client.dashboard.livreur_documents', compact('livreur'));
    }

    public function documentsStore(Request $request)
    {
        $livreur = $this->livreurConnecte();
        abort_unless($livreur->statut === 'refuse', 403);

        $request->validate([
            'photo_id' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'photo_selfie' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ], [
            'required' => 'Le fichier « :attribute » est obligatoire.',
            'uploaded' => 'Le fichier « :attribute » n\'a pas pu être envoyé (trop lourd ?).',
            'image' => 'Le fichier « :attribute » doit être une image.',
            'mimes' => 'Le fichier « :attribute » doit être au format JPG ou PNG.',
            'max' => 'Le fichier « :attribute » dépasse 5 Mo.',
        ], ['photo_id' => 'pièce d\'identité', 'photo_selfie' => 'selfie']);

        $dossier = "livreurs/{$livreur->id}";
        $livreur->supprimerDocuments();
        $livreur->update([
            'photo_id' => $request->file('photo_id')->store($dossier, 'local'),
            'photo_selfie' => $request->file('photo_selfie')->store($dossier, 'local'),
            'statut' => 'en_attente',
            'motif_refus' => null,
        ]);

        return redirect()->route('livreur')->with('success', 'Merci ! Vos nouvelles photos ont été envoyées. La boutique va les vérifier.');
    }
}
