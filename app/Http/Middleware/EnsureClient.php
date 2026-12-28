<?php

namespace App\Http\Middleware;

use App\Support\Acces;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureClient
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Acces::connecte('client')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Connexion requise (client).'], 401);
            }

            return redirect()->route('login')->with('erreur', 'Veuillez vous connecter pour continuer.');
        }

        return $next($request);
    }
}
