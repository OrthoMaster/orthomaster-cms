<?php

namespace App\Http\Controllers;

use App\Support\Pharma\PharmaKioskService;
use Illuminate\Http\Request;
use App\Models\PharmaSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Page des écrans Pharma (PWA au comptoir) : pharma.orthomaster.fr, ou /pharma en local.
 * Une seule page : l'état (vierge ou rattaché) se décide côté écran, selon le jeton qu'il garde.
 */
class PharmaScreenController extends Controller
{
    /**
     * Fichiers dont dépend la page des écrans : en changer un change la version.
     * Les écrans comparent leur version à celle du serveur à chaque signe de vie et se rechargent d'eux-mêmes.
     */
    private const VERSION_SOURCES = [
        'resources/views/pharma',
        'public/js/pharma',
        'public/js/congres/qrcode.js',
        'public/pharma-app',
        'app/Http/Controllers/PharmaScreenController.php',
    ];

    /**
     * Version de la page : PHARMA_VERSION (suivi de l'empreinte du contenu CMS) si défini, sinon empreinte des fichiers de VERSION_SOURCES
     * (contenu pour les fichiers ≤ 1 Mo, taille au-delà). Basée sur le contenu et non sur les dates :
     * identique d'un serveur à l'autre et d'un déploiement à l'autre tant que rien n'a changé. Ex. « p-3f9a2c71d0 ».
     * Gardée une minute : le calcul parcourt quelques centaines de fichiers.
     */
    public static function version(): string
    {
        // Contenu géré dans le CMS (catégories, vidéos, quiz, bilan) : toute modification change la version et les
        // écrans se rechargent comme après un déploiement. Relu toutes les 15 s, pour suivre aussi une modification
        // faite hors du CMS (seeder, SQL) ; une sauvegarde dans le CMS le relit tout de suite (PharmaContentService::touch).
        $content = Cache::remember('pharma.screen-content', 15, fn () => \App\Support\Pharma\PharmaContentService::stamp());

        $fixed = config('pharma.version');
        if (is_string($fixed) && $fixed !== '') {
            return $fixed . '-' . substr(md5($content), 0, 6);
        }

        $files = Cache::remember('pharma.screen-files', 60, function () {
            $root = base_path() . DIRECTORY_SEPARATOR;
            $parts = [];
            foreach (self::VERSION_SOURCES as $rel) {
                $path = base_path($rel);
                $files = is_dir($path)
                    ? iterator_to_array(new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS)), false)
                    : (is_file($path) ? [new \SplFileInfo($path)] : []);
                foreach ($files as $file) {
                    if (!$file->isFile()) {
                        continue;
                    }
                    $name = str_replace('\\', '/', substr($file->getPathname(), strlen($root)));
                    $sig = $file->getSize() <= 1048576 ? md5_file($file->getPathname()) : 's' . $file->getSize();
                    $parts[] = $name . ':' . $sig;
                }
            }
            sort($parts);

            return md5(implode('|', $parts));
        });

        return 'p-' . substr(md5($files . '|content:' . $content), 0, 10);
    }

    /**
     * Numéro lisible de la version, pour l'affichage (pied de page des écrans, CMS) : « v0.012 ».
     * Il augmente de 1 chaque fois que version() change, c'est-à-dire à la première requête qui voit
     * les nouveaux fichiers après un déploiement où un fichier Pharma a changé (une seule fois, même avec plusieurs serveurs :
     * la base partagée garde l'empreinte et le numéro). Déployer sans changer de fichier Pharma ne l'augmente pas.
     *
     * @return array{label: string, build: int|null, date: \Illuminate\Support\Carbon|null}
     */
    public static function release(): array
    {
        $version = self::version();

        return Cache::remember('pharma.screen-release.' . $version, 60, function () use ($version) {
            // Migration du 08/12 pas encore passée : l'empreinte courte tient lieu de numéro.
            if (!Schema::hasColumn('pharma_settings', 'screen_build')) {
                return ['label' => $version, 'build' => null, 'date' => null];
            }
            $setting = PharmaSetting::current();
            if ($setting->screen_version !== $version) {
                // Atomique : si deux serveurs voient la nouvelle version en même temps, un seul augmente le numéro.
                DB::table('pharma_settings')
                    ->where('id', $setting->id)
                    ->where(fn ($q) => $q->whereNull('screen_version')->orWhere('screen_version', '!=', $version))
                    ->update([
                        'screen_version'  => $version,
                        'screen_build'    => DB::raw('screen_build + 1'),
                        'screen_built_at' => now(),
                    ]);
                $setting->refresh();
            }

            return [
                // « v0.NNN » : version 0 tant que l'application n'est pas sortie officiellement ;
                // NNN = numéro de mise à jour sur au moins 3 chiffres (v0.001, v0.012, v0.1234).
                'label' => 'v0.' . str_pad((string) $setting->screen_build, 3, '0', STR_PAD_LEFT),
                'build' => (int) $setting->screen_build,
                'date'  => $setting->screen_built_at ? \Illuminate\Support\Carbon::parse($setting->screen_built_at) : null,
            ];
        });
    }

    /** Fichier public avec la version en paramètre (?v=) : changer de version = nouvelle adresse, aucun cache ne sert l'ancien. */
    public static function asset(string $path): string
    {
        return asset($path) . '?v=' . rawurlencode(self::version());
    }

    /**
     * GET /  (sous-domaine) · GET /pharma (ailleurs)
     */
    public function show(Request $request)
    {
        return response()
            ->view('pharma.screen', [
                'base'       => PharmaKioskService::basePath($request),
                // Thème sombre : grand logo en dégradé clair, petit logo (pied de page, cartes) en blanc.
                'appLogoDark'  => self::asset(PharmaKioskService::APP_LOGO_DARK),
                'appLogoWhite' => self::asset(PharmaKioskService::APP_LOGO_WHITE),
                'version'    => self::version(),
                'versionLabel' => self::release()['label'],
                // Bandeau du pied de page (CMS > Réglages), null s'il est masqué.
                'banner'     => PharmaSetting::current()->banner(),
                // Symptômes et contenu des rubriques (CMS) : lus par l'écran au chargement.
                'symptoms'   => app(\App\Support\Pharma\PharmaContentService::class)->screenSymptoms(),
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
                'version' => self::version(),
                // Mêmes adresses que dans la page (avec ?v=) : une nouvelle version ne réutilise jamais un ancien fichier.
                'assets'  => array_map(fn ($a) => self::asset($a), [
                    PharmaKioskService::APP_LOGO_DARK,
                    PharmaKioskService::APP_LOGO_WHITE,
                    'pharma-app/favicon-32.png',
                    'pharma-app/favicon-64.png',
                    'js/congres/qrcode.js',
                    'js/pharma/jsQR.js',
                ]),
            ])
            ->header('Content-Type', 'application/javascript; charset=utf-8')
            // Portée « /pharma » (sans « / ») : la page elle-même est /pharma, hors de la portée par défaut /pharma/.
            ->header('Service-Worker-Allowed', $base ?: '/')
            ->header('Cache-Control', 'no-cache');
    }
}
