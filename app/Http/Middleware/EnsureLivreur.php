<?php

namespace App\Http\Middleware;

use App\Support\Acces;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureLivreur
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Acces::connecte('livreur')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Connexion requise (livreur).'], 401);
            }

            return redirect()->route('livreur.login')->with('error', 'Veuillez vous connecter.');
        }

        return $next($request);
    }
}
