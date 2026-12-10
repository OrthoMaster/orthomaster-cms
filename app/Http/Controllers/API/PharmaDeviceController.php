<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PharmaScreenController;
use App\Models\PharmaKiosk;
use App\Models\PharmaKioskDevice;
use App\Support\Pharma\PharmaKioskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Écrans Pharma au comptoir. Sans CSRF ni session : la page reste ouverte des jours entiers,
 * un jeton de session aurait expiré. L'écran s'identifie par son jeton (en-tête X-Device-Token).
 * Personne ne se connecte sur l'écran : il est rattaché depuis l'application OrthoMaster (PharmaAppController).
 */
class PharmaDeviceController extends Controller
{
    public function __construct(private PharmaKioskService $service)
    {
    }

    /* ===================== ÉCRAN VIERGE ===================== */

    /**
     * Code (et QR) à afficher ; l'écran garde le secret pour récupérer son jeton.
     * POST /api/pharma/claim
     */
    public function claim(Request $request): JsonResponse
    {
        $claim = $this->service->newClaim($request->userAgent());

        return response()->json($claim + ['qr' => PharmaKioskService::QR_PREFIX . $claim['code']]);
    }

    /**
     * Interrogé toutes les 3 s par l'écran vierge : waiting | expired | paired (avec le jeton, une seule fois).
     * GET /api/pharma/claim/{code}   (en-tête X-Claim-Secret)
     */
    public function claimStatus(Request $request, string $code): JsonResponse
    {
        $result = $this->service->claimStatus(strtoupper($code), (string) $request->header('X-Claim-Secret'));

        if ($result['status'] !== 'paired') {
            return response()->json(['status' => $result['status']]);
        }

        return response()->json(['status' => 'paired', 'token' => $result['token']]
            + $this->state($result['device'], $result['device']->kiosk));
    }

    /* ===================== ÉCRAN RATTACHÉ ===================== */

    /**
     * Appelé à l'ouverture puis toutes les 60 s : sert de signe de vie pour le CMS.
     * 401 = écran détaché (ou kiosque supprimé) ; l'écran efface son jeton et revient à l'accueil.
     * GET /api/pharma/device
     */
    public function show(Request $request): JsonResponse
    {
        $device = $this->deviceOrNull($request);
        if (!$device) {
            return response()->json(['error' => 'Écran non rattaché.'], 401);
        }

        // Signe de vie : écrit au plus toutes les 2 min (l'écran appelle toutes les ~60 s ; « en ligne » = vu depuis 4 min),
        // ou tout de suite si la version de la page a changé. La plupart des appels ne font donc que lire.
        $pageVersion = Str::limit((string) $request->header('X-Pharma-Version'), 40, '') ?: null;
        // Colonnes de la migration du 08/12 : ignorées tant qu'elle n'est pas passée (la ligne est lue en entier).
        $tracked = array_key_exists('app_version', $device->getAttributes());
        $reload = $tracked && $device->reload_requested_at !== null;
        $changes = [];
        if (!$device->last_seen_at || $device->last_seen_at->lt(now()->subMinutes(2))) {
            $changes['last_seen_at'] = now();
            $changes['user_agent'] = Str::limit((string) $request->userAgent(), 250, '');
        }
        if ($tracked && $pageVersion && $pageVersion !== $device->app_version) {
            $changes['app_version'] = $pageVersion;
            $changes['last_seen_at'] = now();
        }
        // « Recharger » du CMS : remis à zéro dès qu'il est transmis ; l'écran le garde jusqu'au bon moment.
        if ($reload) {
            $changes['reload_requested_at'] = null;
        }
        if ($changes) {
            $device->forceFill($changes)->save();
        }

        return response()->json($this->state($device, $device->kiosk) + ['reload' => $reload]);
    }

    /**
     * Passage en mode Pro (pharmacien) : la clé lue dans le QR est vérifiée ici, elle n'est jamais dans la page.
     * En local, { dev: true } suffit (bouton de test de la fenêtre de scan).
     * POST /api/pharma/device/private   { key } | { dev: true }
     */
    public function enterPrivate(Request $request): JsonResponse
    {
        $device = $this->deviceOrNull($request);
        if (!$device) {
            return response()->json(['error' => 'Écran non rattaché.'], 401);
        }

        $devBypass = $request->boolean('dev') && app()->environment('local');

        if (!$devBypass && !$this->service->isPrivateKey($request->input('key'))) {
            return response()->json(['error' => 'Ce QR n\'est pas une carte pharmacien valide.'], 422);
        }

        // Le jeton Pro ouvre les API Que choisir (/api/pharma/pro/*) ; l'écran le garde en mémoire seulement.
        return response()->json(['ok' => true, 'pro_token' => $this->service->newProToken($device)]);
    }

    /**
     * GET /api/pharma/device/screensaver — header X-Device-Token.
     * Le fichier vidéo de l'économiseur (celui du kiosque, sinon le commun), en entier, depuis S3.
     * L'écran le range dans son cache (pharmamedia) puis le lit sans réseau ; il ne l'appelle que lorsque
     * l'adresse de la vidéo change (nouvelle vidéo = nouveau nom de fichier sur S3).
     */
    public function screensaver(Request $request)
    {
        $device = $this->deviceOrNull($request);
        if (!$device) {
            return response()->json(['error' => 'Écran non rattaché.'], 401);
        }

        $kiosk = $device->kiosk;
        $path = $kiosk->screensaver_video ?: \App\Models\PharmaSetting::current()->screensaver_video;
        $disk = \Illuminate\Support\Facades\Storage::disk('s3');
        if (!$path || !$disk->exists($path)) {
            return response()->json(['error' => 'Aucune vidéo.'], 404);
        }

        $stream = $disk->readStream($path);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return response()->stream(function () use ($stream) {
            fpassthru($stream);
            if (is_resource($stream)) {
                fclose($stream);
            }
        }, 200, [
            'Content-Type'   => $ext === 'webm' ? 'video/webm' : 'video/mp4',
            'Content-Length' => (string) $disk->size($path),
            'Cache-Control'  => 'no-store',
            'X-Saver-Path'   => basename($path),
        ]);
    }

    private function deviceOrNull(Request $request): ?PharmaKioskDevice
    {
        $device = $this->service->deviceFromToken($request->header('X-Device-Token'));

        return $device && $device->kiosk ? $device : null;
    }

    private function state(PharmaKioskDevice $device, PharmaKiosk $kiosk): array
    {
        return [
            'device' => ['id' => $device->id, 'name' => $device->name],
            'kiosk'  => [
                'id'       => $kiosk->id,
                'name'     => $kiosk->name,
                'logo_url' => $kiosk->logoUrl(),
            ],
            // Relus à chaque signe de vie : un changement dans le CMS arrive sur l'écran en moins d'une minute.
            'settings' => $this->service->screenSettings($kiosk),
            // Version de la page sur le serveur : différente de celle de l'écran = il se recharge au prochain moment calme.
            'app_version' => PharmaScreenController::version(),
        ];
    }
}
