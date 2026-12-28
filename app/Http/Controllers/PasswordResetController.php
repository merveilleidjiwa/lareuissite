<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Livreur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/**
 * Mot de passe oublié pour les trois types de compte (client, livreur, admin).
 * Chaque type a son propre « broker » (config/auth.php) et sa table de jetons.
 */
class PasswordResetController extends Controller
{
    private function config(string $type): array
    {
        return match ($type) {
            'client' => ['broker' => 'users', 'model' => User::class, 'login' => 'login', 'label' => 'client'],
            'livreur' => ['broker' => 'livreurs', 'model' => Livreur::class, 'login' => 'livreur.login', 'label' => 'livreur'],
            'admin' => ['broker' => 'admins', 'model' => Admin::class, 'login' => 'admin.login', 'label' => 'administrateur'],
            default => abort(404),
        };
    }

    public function requestForm(string $type)
    {
        $c = $this->config($type);

        return view('client.auth.forgot', ['type' => $type, 'label' => $c['label'], 'loginRoute' => $c['login']]);
    }

    public function sendLink(Request $request, string $type)
    {
        $c = $this->config($type);
        $request->validate(['email' => 'required|email']);

        $user = $c['model']::where('email', $request->email)->first();

        if ($user) {
            $token = Password::broker($c['broker'])->createToken($user);
            $url = route('password.reset', ['type' => $type, 'token' => $token, 'email' => $user->email]);

            // Avec MAIL_MAILER=log (réglage de test), le lien se retrouve dans storage/logs/laravel.log
            Log::info("LIEN REINITIALISATION ({$type}) pour {$user->email} : {$url}");

            try {
                Mail::raw(
                    "Bonjour,\n\nPour choisir un nouveau mot de passe sur La Réussite, ouvrez ce lien (valable 60 minutes) :\n{$url}\n\nSi vous n'êtes pas à l'origine de cette demande, ignorez ce message.",
                    fn ($message) => $message->to($user->email)->subject('Réinitialisation de votre mot de passe — La Réussite')
                );
            } catch (\Throwable $e) {
                Log::warning('Envoi du mail de réinitialisation impossible : '.$e->getMessage());
            }
        }

        // Même réponse que l'email existe ou non (pas de fuite d'information)
        return back()->with('success', 'Si cette adresse correspond à un compte, un lien de réinitialisation vient d\'être envoyé.');
    }

    public function resetForm(Request $request, string $type, string $token)
    {
        $c = $this->config($type);

        return view('client.auth.reset', ['type' => $type, 'token' => $token, 'email' => $request->query('email')]);
    }

    public function reset(Request $request, string $type)
    {
        $c = $this->config($type);

        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $status = Password::broker($c['broker'])->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                $user->forceFill(['password' => $password])->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route($c['login'])->with('success', 'Mot de passe modifié. Vous pouvez vous connecter.');
        }

        $messages = [
            Password::INVALID_TOKEN => 'Ce lien est invalide ou a expiré. Refaites une demande.',
            Password::INVALID_USER => 'Aucun compte ne correspond à cette adresse.',
            Password::RESET_THROTTLED => 'Trop de tentatives. Patientez un instant.',
        ];

        return back()->withErrors(['email' => $messages[$status] ?? 'Réinitialisation impossible.']);
    }
}
