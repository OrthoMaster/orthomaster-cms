<?php

namespace App\Exceptions;

use App\Support\Shop\ShopUrl;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Http\Request;

class CustomExceptionHandler
{
    public static function handle(HttpException $e, Request $request)
    {
        $statusCode = $e->getStatusCode();
        $message = $e->getMessage();

        // API request - no customize
        if ($request->expectsJson() || $request->is('api/*')) {
            return null;
        }

        // With Shop (avant le reste : en local, la boutique est sous /shop du même domaine)
        if (ShopUrl::isShopRequest($request)) {
            return self::handleShopException($statusCode);
        }

        $host = $request->getHost();
        // With CMS
        if (str_starts_with($host, 'cms.')) {
            return null;
        }

        // With Expert
        if (str_starts_with($host, 'expert.')) {
            return null;
        }

        // Short link domain
        if (str_starts_with($host, 'go.')) {
            return redirect()->away('https://orthomaster.fr');
        }

        // With Auth
        return self::handleAuthPageException($statusCode, $message);
    }

    private static function handleShopException($statusCode)
    {
        // Formulaire resté ouvert trop longtemps : on recommence au lieu d'afficher une erreur.
        if ($statusCode === 419) {
            return redirect(ShopUrl::to('login'))
                ->withErrors(['email' => 'La page avait expiré. Veuillez recommencer.']);
        }

        return response()->view('shop.error', [
            'statusCode' => $statusCode,
            'message'    => self::getDefaultMessage($statusCode),
        ], $statusCode);
    }

    private static function handleAuthPageException($statusCode, $message)
    {
        if (view()->exists("landingpage.template.error")) {
            return response()->view("landingpage.template.error", [
                'message' => $message ?: self::getDefaultMessage($statusCode),
                'statusCode' => $statusCode
            ], $statusCode);
        }

        return null;
    }

    private static function getDefaultMessage($code)
    {
        return match ($code) {
            404 => 'Page introuvable',
            403 => 'Vous n’avez pas l’autorisation d’accéder à cette page',
            401 => 'Veuillez vous connecter',
            500 => 'Erreur interne du serveur',
            503 => 'Le système est en maintenance',
            default => 'Une erreur est survenue'
        };
    }
}
