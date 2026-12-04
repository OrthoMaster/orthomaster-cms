<?php

namespace App\Http\Middleware;

use App\Support\Pharma\PharmaKioskService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * API Que choisir pour les écrans Pharma en mode Pro : écran rattaché (X-Device-Token)
 * et jeton Pro valide pour cet écran (X-Pro-Token, remis après lecture du QR pharmacien).
 * Les écrans n'ont pas de compte utilisateur : c'est ce couple qui remplace auth:sanctum.
 */
class EnsurePharmaPro
{
    public function __construct(private PharmaKioskService $service)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $device = $this->service->deviceFromToken($request->header('X-Device-Token'));

        if (!$device || !$device->kiosk) {
            return response()->json(['error' => 'Écran non rattaché.', 'reason' => 'device'], 401);
        }

        if (!$this->service->proTokenValid($request->header('X-Pro-Token'), $device)) {
            return response()->json(['error' => 'Session Pro expirée.', 'reason' => 'pro'], 401);
        }

        return $next($request);
    }
}
