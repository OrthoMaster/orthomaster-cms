<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sous-domaine des écrans Pharma (config pharma.domain) : seules la page des écrans et /api/pharma/* y répondent.
 * Un écran au comptoir ne doit pas pouvoir atteindre le CMS ou une autre page par ce domaine.
 */
class RestrictPharmaDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $domain = config('pharma.domain');

        if ($domain && strcasecmp($request->getHost(), $domain) === 0) {
            $name = (string) $request->route()?->getName();
            $allowed = str_starts_with($name, 'pharma.') || $request->is('api/pharma/*');

            abort_unless($allowed, 404);
        }

        return $next($request);
    }
}
