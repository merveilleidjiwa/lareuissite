<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use App\Models\Commande;
use App\Models\Slide;
use App\Models\User;
use App\Support\Acces;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    public function index()
    {
        $slides = Slide::where('statut', 'actif')->get();
        $categories = Categorie::all();

        return view('index', compact('slides', 'categories'));
    }

    public function apropos()
    {
        return view('client.apropos');
    }

    public function contact()
    {
        return view('client.contact');
    }

    public function loginForm()
    {
        return view('client.auth.login', ['activeTab' => 'login']);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            $request->session()->regenerate();
            Acces::connecter('client', $user->id, $user->prenom);

            // Retour à la facture demandée avant la connexion, si elle est bien à ce client
            $voulue = $request->session()->pull('facture_voulue');
            $facture = $voulue ? Commande::where('user_id', $user->id)->find($voulue)?->lienFacture() : null;

            return $facture ? redirect($facture) : redirect()->route('produits.index');
        }

        return redirect()->back()->withInput($request->only('email'))->with('erreur', 'Identifiants incorrects.');
    }

    public function registerForm()
    {
        return view('client.auth.login', ['activeTab' => 'signup']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'required|string|max:30',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'email' => 'Adresse email invalide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'password.min' => 'Le mot de passe doit contenir au moins 6 caractères.',
            'password.confirmed' => 'Les deux mots de passe ne sont pas identiques.',
            'max' => 'Le champ :attribute est trop long.',
        ], [
            'prenom' => 'prénom', 'nom' => 'nom', 'email' => 'email',
            'telephone' => 'téléphone', 'password' => 'mot de passe',
        ]);

        $user = User::create([
            'prenom' => $request->prenom,
            'nom' => $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password),
            'role' => 'client',
        ]);

        $request->session()->regenerate();
        Acces::connecter('client', $user->id, $user->prenom);

        return redirect()->route('produits.index');
    }

    /** Appelé par le tiroir « Mon espace » (script.js). */
    public function userInfo()
    {
        $user = Acces::connecte('client') ? User::find(Acces::id('client')) : null;

        if (!$user) {
            return response()->json(['error' => 'non connecté'], 401);
        }

        return response()->json([
            'nom' => trim($user->prenom.' '.$user->nom),
            'email' => $user->email,
            'telephone' => $user->telephone,
        ]);
    }

    public function profil()
    {
        $user = User::find(Acces::id('client'));

        if (!$user) {
            Acces::deconnecter('client');

            return redirect()->route('login');
        }

        $commandes = Commande::where('user_id', $user->id)->latest()->get();

        return view('client.dashboard.profil', compact('user', 'commandes'));
    }

    public function majProfil(Request $request)
    {
        $user = User::findOrFail(Acces::id('client'));

        $data = $request->validate([
            'prenom' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'telephone' => 'required|string|max:30',
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'email' => 'Adresse email invalide.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
            'max' => 'Le champ :attribute est trop long.',
        ], ['prenom' => 'prénom', 'telephone' => 'téléphone']);

        $emailChange = mb_strtolower($data['email']) !== mb_strtolower($user->email);
        if ($emailChange && !Hash::check((string) $request->current_password, $user->password)) {
            return back()->withInput($request->except('current_password'))
                ->withErrors(['current_password' => 'Pour changer votre adresse email, saisissez votre mot de passe actuel correct.']);
        }

        $user->update($data);
        Acces::connecter('client', $user->id, $user->prenom);

        return back()->with('success', 'Vos informations ont été mises à jour.');
    }

    public function majMotDePasse(Request $request)
    {
        $user = User::findOrFail(Acces::id('client'));

        $request->validate([
            'ancien_mot_de_passe' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'ancien_mot_de_passe.required' => 'Saisissez votre mot de passe actuel.',
            'password.required' => 'Saisissez le nouveau mot de passe.',
            'password.min' => 'Le nouveau mot de passe doit contenir au moins 6 caractères.',
            'password.confirmed' => 'Les deux nouveaux mots de passe ne sont pas identiques.',
        ]);

        if (!Hash::check($request->ancien_mot_de_passe, $user->password)) {
            return back()->withErrors(['ancien_mot_de_passe' => 'Mot de passe actuel incorrect.']);
        }

        $user->password = $request->password; // haché par le modèle
        $user->save();
        $request->session()->regenerate();
        if ($request->boolean('deconnecter_autres')) {
            Acces::couper('client', $user->id);
            Acces::garder('client');
        }

        return back()->with('success', 'Votre mot de passe a été modifié.');
    }

    /** Fragment HTML rechargé automatiquement sur la page profil. */
    public function commandesPartial()
    {
        $commandes = Commande::where('user_id', Acces::id('client'))->latest()->get();

        return view('client.dashboard._commandes', compact('commandes'));
    }

    public function logout(Request $request)
    {
        Acces::deconnecter('client');
        $request->session()->regenerateToken();

        return redirect()->route('index');
    }
}
