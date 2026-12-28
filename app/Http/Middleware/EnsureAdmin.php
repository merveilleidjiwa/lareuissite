<?php

namespace App\Http\Middleware;

use App\Support\Acces;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Acces::connecte('admin')) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Connexion requise (admin).'], 401);
            }

            return redirect()->route('admin.login')->with('error', 'Veuillez vous connecter.');
        }

        return $next($request);
    }
}
