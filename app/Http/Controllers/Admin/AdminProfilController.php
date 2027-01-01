<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Support\Acces;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminProfilController extends Controller
{
    private function admin(): Admin
    {
        return Admin::findOrFail(Acces::id('admin'));
    }

    public function index()
    {
        return view('admin.profil', ['admin' => $this->admin()]);
    }

    public function update(Request $request)
    {
        $admin = $this->admin();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:admins,email,'.$admin->id,
            'current_password' => 'nullable|string',
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'email.unique' => 'Cette adresse email est déjà utilisée.',
        ], ['name' => 'nom', 'email' => 'email']);

        if (mb_strtolower($request->email) !== mb_strtolower($admin->email)
            && !Hash::check((string) $request->current_password, $admin->password)) {
            return back()->withInput()->withErrors(['current_password' => 'Pour changer votre email, saisissez votre mot de passe actuel correct.']);
        }

        $admin->update($request->only('name', 'email'));
        Acces::connecter('admin', $admin->id, $admin->name);

        return back()->with('success', 'Profil mis à jour.');
    }

    public function motDePasse(Request $request)
    {
        $admin = $this->admin();

        $request->validate([
            'ancien_mot_de_passe' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'ancien_mot_de_passe.required' => 'Saisissez votre mot de passe actuel.',
            'password.min' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les deux nouveaux mots de passe ne sont pas identiques.',
        ]);

        if (!Hash::check($request->ancien_mot_de_passe, $admin->password)) {
            return back()->withErrors(['ancien_mot_de_passe' => 'Mot de passe actuel incorrect.']);
        }

        $admin->password = $request->password;
        $admin->save();
        $request->session()->regenerate();
        if ($request->boolean('deconnecter_autres')) {
            Acces::couper('admin', $admin->id);
            Acces::garder('admin');
        }

        return back()->with('success', 'Mot de passe modifié.');
    }
}
