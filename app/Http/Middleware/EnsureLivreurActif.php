<?php

namespace App\Http\Middleware;

use App\Models\Livreur;
use App\Support\Acces;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureLivreurActif
{
    public function handle(Request $request, Closure $next): Response
    {
        $livreur = Acces::connecte('livreur') ? Livreur::find(Acces::id('livreur')) : null;

        if (!$livreur || $livreur->statut !== 'actif') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Compte livreur non actif.'], 403);
            }

            return redirect()->route('livreur.login')
                ->with('error', 'Votre compte livreur n\'est pas actif ou votre session a expiré.');
        }

        return $next($request);
    }
}
