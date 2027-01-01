<?php

namespace App\Http\Middleware;

use App\Support\Acces;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Facture visible par le client propriétaire ou par l'admin, personne d'autre. */
class EnsureAccesFacture
{
    public function handle(Request $request, Closure $next): Response
    {
        $commande = $request->route('commande');

        if (Acces::connecte('admin') || (Acces::connecte('client') && (int) $commande->user_id === Acces::id('client'))) {
            return $next($request);
        }

        session(['facture_voulue' => $commande->id]);

        return redirect()->route('login')->with('erreur', Acces::connecte('client')
            ? 'Cette facture appartient à un autre compte client. Connectez-vous avec le bon compte.'
            : 'Connectez-vous avec un compte client pour voir votre facture.');
    }
}
