<?php

namespace App\Http\Middleware;

use App\Support\Shop\ShopUrl;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pages de la boutique : connexion obligatoire, puis accès accordé dans le CMS.
 * Vérifié à chaque requête : un accès retiré s'applique tout de suite, même à une session ouverte.
 */
class EnsureShopAccess
{
    /** Page demandée avant connexion. Clé propre à la boutique : en local, la session est partagée avec le CMS. */
    public const INTENDED_KEY = 'shop.intended';

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user) {
            if ($request->isMethod('GET') && !$request->expectsJson()) {
                $request->session()->put(self::INTENDED_KEY, $request->fullUrl());
            }

            return $request->expectsJson()
                ? response()->json(['message' => 'Veuillez vous connecter.'], 401)
                : redirect(ShopUrl::to('login'));
        }

        if (!$user->canAccessShop()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Votre compte n’a pas accès à la boutique.'], 403)
                : response()->view('shop.auth.denied', ['user' => $user], 403);
        }

        return $next($request);
    }
}
