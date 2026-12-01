<?php

namespace App\Http\Middleware;

use App\Support\Features;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Module désactivé dans Voyager (system.<module> faux ou absent) : l'API répond 403,
 * même si l'application (ancienne version, lien direct) affiche encore l'écran.
 * Usage : ->middleware('feature:scat6')
 */
class EnsureFeature
{
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        if (! Features::enabled($feature)) {
            return response()->json([
                'success' => false,
                'error'   => 'Ce module n’est pas disponible pour le moment.',
            ], 403);
        }

        return $next($request);
    }
}
