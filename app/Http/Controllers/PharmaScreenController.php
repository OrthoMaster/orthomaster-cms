<?php

namespace App\Http\Controllers;

use App\Support\Pharma\PharmaKioskService;
use Illuminate\Http\Request;

/**
 * Page des écrans Pharma (PWA au comptoir) : pharma.orthomaster.fr, ou /pharma en local.
 * Une seule page : l'état (vierge ou rattaché) se décide côté écran, selon le jeton qu'il garde.
 */
class PharmaScreenController extends Controller
{
    /** À changer quand la page change : l'écran remplace alors sa copie hors ligne. */
    public const VERSION = '2026-12-08.14';

    /**
     * GET /  (sous-domaine) · GET /pharma (ailleurs)
     */
    public function show(Request $request)
    {
        return response()
            ->view('pharma.screen', [
                'base'       => PharmaKioskService::basePath($request),
                // Thème sombre : grand logo en dégradé clair, petit logo (pied de page, cartes) en blanc.
                'appLogoDark'  => asset(PharmaKioskService::APP_LOGO_DARK),
                'appLogoWhite' => asset(PharmaKioskService::APP_LOGO_WHITE),
                'version'    => self::VERSION,
                // Bouton « passer sans scanner » de la fenêtre du QR pharmacien : en local seulement.
                'devMode'    => app()->environment('local'),
                'keyPrefix'  => \App\Models\PharmaSetting::KEY_PREFIX,
                // Racine des fichiers Voyager (S3) : les fiches mémo donnent un chemin relatif (« pathology-summaries/… »).
                'storageUrl' => rtrim(\Illuminate\Support\Facades\Storage::disk(config('voyager.storage.disk', 's3'))->url(''), '/') . '/',
            ])
            // Toujours relue quand le réseau répond ; la copie hors ligne est celle du service worker.
            ->header('Cache-Control', 'no-cache');
    }

    /**
     * GET /manifest.webmanifest
     */
    public function manifest(Request $request)
    {
        $base = PharmaKioskService::basePath($request);

        return response()->json([
            'name'             => 'OrthoMaster Pharma',
            'short_name'       => 'Pharma',
            // Sans « / » final : Laravel redirige /pharma/ vers /pharma.
            'start_url'        => $base ?: '/',
            'scope'            => $base ?: '/',
            'display'          => 'fullscreen',
            'display_override' => ['fullscreen', 'standalone'],
            'orientation'      => 'landscape',
            'background_color' => '#0E2841',
            'theme_color'      => '#0E2841',
            'icons'            => [
                ['src' => asset('pharma-app/icon-192.png'), 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any maskable'],
                ['src' => asset('pharma-app/icon-512.png'), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable'],
            ],
        ], 200, ['Content-Type' => 'application/manifest+json']);
    }

    /**
     * Servi par Laravel (et non depuis public/) : sa portée doit couvrir la page, à la racine comme sous /pharma.
     * GET /sw.js
     */
    public function serviceWorker(Request $request)
    {
        $base = PharmaKioskService::basePath($request);

        return response()
            ->view('pharma.sw', [
                'base'    => $base,
                'version' => self::VERSION,
                'assets'  => [
                    asset(PharmaKioskService::APP_LOGO_DARK),
                    asset(PharmaKioskService::APP_LOGO_WHITE),
                    asset('pharma-app/favicon-32.png'),
                    asset('pharma-app/favicon-64.png'),
                    asset('js/pharma/jsQR.js'),
                ],
            ])
            ->header('Content-Type', 'application/javascript; charset=utf-8')
            // Portée « /pharma » (sans « / ») : la page elle-même est /pharma, hors de la portée par défaut /pharma/.
            ->header('Service-Worker-Allowed', $base ?: '/')
            ->header('Cache-Control', 'no-cache');
    }
}
