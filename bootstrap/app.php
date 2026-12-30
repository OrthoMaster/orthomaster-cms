<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Exceptions\CustomExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'cmsAdmin' => \App\Http\Middleware\CmsAdminMiddleware::class,
            'doctor' => \App\Http\Middleware\EnsureDoctor::class,
            // Module activé dans Voyager (system.booking, system.scat6) : 'feature:scat6'
            'feature' => \App\Http\Middleware\EnsureFeature::class,
        ]);

        // Sous-domaine des pages partenaires : uniquement ces pages (404 pour le reste).
        $middleware->web(append: [\App\Http\Middleware\RestrictExpertDomain::class]);
        $middleware->api(append: [\App\Http\Middleware\RestrictExpertDomain::class]);
        // Sous-domaine des écrans Pharma : idem.
        $middleware->web(append: [\App\Http\Middleware\RestrictPharmaDomain::class]);
        $middleware->api(append: [\App\Http\Middleware\RestrictPharmaDomain::class]);

        // Sous-domaine de la boutique : idem.
        $middleware->web(append: [\App\Http\Middleware\RestrictShopDomain::class]);
        $middleware->api(append: [\App\Http\Middleware\RestrictShopDomain::class]);

        // Except csrf with Stripe webhook
        $middleware->validateCsrfTokens(except: [
            'api/webhooks/stripe',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (HttpException $e, $request) {
            return CustomExceptionHandler::handle($e, $request);
        });
    })->create();
