<?php

namespace App\Http\Middleware;

use App\Support\Shop\ShopUrl;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sous-domaine de la boutique (config shop.domain) : seules ses pages y répondent.
 * Un client ne doit pas pouvoir atteindre le CMS ou une autre page par ce domaine.
 */
class RestrictShopDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        if (ShopUrl::onShopDomain($request)) {
            $name = (string) $request->route()?->getName();

            // « shop.admin. » = CMS, « shop.local. » = même boutique sous /shop : jamais par ce domaine.
            abort_unless(str_starts_with($name, 'shop.') && !str_starts_with($name, 'shop.local.') && !str_starts_with($name, 'shop.admin.'), 404);
        }

        return $next($request);
    }
}
