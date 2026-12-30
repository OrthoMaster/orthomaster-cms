<?php

namespace App\Support\Shop;

use Illuminate\Http\Request;

/**
 * La boutique répond à deux adresses : la racine du sous-domaine (shop.*) et /shop ailleurs (shop.local.*).
 * Les vues et contrôleurs passent par ici pour rester sur l'adresse en cours.
 */
class ShopUrl
{
    /** La requête arrive-t-elle par le sous-domaine de la boutique ? */
    public static function onShopDomain(?Request $request = null): bool
    {
        $domain = config('shop.domain');

        return $domain && strcasecmp(($request ?? request())->getHost(), $domain) === 0;
    }

    /** La requête vise-t-elle la boutique, quelle que soit l'adresse ? */
    public static function isShopRequest(Request $request): bool
    {
        return self::onShopDomain($request) || $request->is('shop', 'shop/*');
    }

    /** Lien vers une page de la boutique, ex. to('login'). */
    public static function to(string $name, mixed $parameters = []): string
    {
        return route((self::onShopDomain() ? 'shop.' : 'shop.local.') . $name, $parameters);
    }

    /** Lien pour un e-mail : il peut partir d'une commande ou d'un webhook, hors de la boutique. */
    public static function external(string $name, mixed $parameters = []): string
    {
        return route((app()->environment('local') ? 'shop.local.' : 'shop.') . $name, $parameters);
    }

    /** La page en cours porte-t-elle un de ces noms ? */
    public static function is(string ...$names): bool
    {
        foreach ($names as $name) {
            if (request()->routeIs('shop.' . $name, 'shop.local.' . $name)) {
                return true;
            }
        }

        return false;
    }

    /** Fichier de public/shop-app, avec sa date : le navigateur le recharge quand il change. */
    public static function asset(string $path): string
    {
        $file = public_path('shop-app/' . $path);

        return asset('shop-app/' . $path) . (is_file($file) ? '?v=' . filemtime($file) : '');
    }
}
