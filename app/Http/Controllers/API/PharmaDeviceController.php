<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\PharmaKiosk;
use App\Models\PharmaKioskDevice;
use App\Models\User;
use App\Support\Pharma\PharmaKioskService;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Écrans Pharma au comptoir. Sans CSRF ni session : la page reste ouverte des jours entiers,
 * un jeton de session aurait expiré. L'écran s'identifie par son jeton (en-tête X-Device-Token).
 */
class PharmaDeviceController extends Controller
{
    /** Le ticket évite de renvoyer le mot de passe entre l'identification et le choix du kiosque. */
    private const TICKET_MINUTES = 10;

    public function __construct(private PharmaKioskService $service)
    {
    }

    /* ===================== DÉVERROUILLAGE ===================== */

    /**
     * Identification d'un membre habilité, sur l'écran encore vierge.
     * POST /api/pharma/unlock/login
     */
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['error' => 'Adresse e-mail ou mot de passe incorrect.'], 422);
        }

        $kiosks = $this->service->unlockableKiosks($user->id);

        if ($kiosks->isEmpty()) {
            return response()->json(['error' => 'Votre compte n\'a le droit de déverrouiller aucun écran Pharma.'], 403);
        }

        return response()->json([
            'ticket' => Crypt::encryptString(json_encode([
                'u'   => $user->id,
                'exp' => now()->addMinutes(self::TICKET_MINUTES)->timestamp,
            ])),
            'user'   => ['name' => $user->name],
            'kiosks' => $kiosks->map(fn (PharmaKiosk $k) => [
                'id'            => $k->id,
                'name'          => $k->name,
                'company'       => $k->company->name ?? null,
                'logo_url'      => $k->logoUrl(),
                'devices_count' => $k->devices()->count(),
            ])->values(),
        ]);
    }

    /**
     * Rattache cet écran au kiosque choisi ; le jeton n'est remis qu'une fois.
     * POST /api/pharma/unlock/pair
     */
    public function pair(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ticket'   => ['required', 'string'],
            'kiosk_id' => ['required', 'integer'],
            'name'     => ['required', 'string', 'max:60'],
        ]);

        $userId = $this->ticketUser($data['ticket']);
        if (!$userId) {
            return response()->json(['error' => 'Session expirée, identifiez-vous de nouveau.'], 401);
        }

        // Droits relus : ils ont pu être retirés depuis l'identification.
        $kiosk = $this->service->unlockableKiosks($userId)->firstWhere('id', (int) $data['kiosk_id']);
        if (!$kiosk) {
            return response()->json(['error' => 'Vous n\'avez pas le droit de déverrouiller ce kiosque.'], 403);
        }

        [$token, $hash] = $this->service->newDeviceToken();

        $device = PharmaKioskDevice::create([
            'pharma_kiosk_id' => $kiosk->id,
            'name'            => trim($data['name']),
            'token_hash'      => $hash,
            'paired_by'       => $userId,
            'paired_at'       => now(),
            'last_seen_at'    => now(),
            'user_agent'      => Str::limit((string) $request->userAgent(), 250, ''),
        ]);

        return response()->json(['token' => $token] + $this->state($device, $kiosk));
    }

    private function ticketUser(string $ticket): ?int
    {
        try {
            $payload = json_decode(Crypt::decryptString($ticket), true);
        } catch (DecryptException) {
            return null;
        }

        if (!is_array($payload) || ($payload['exp'] ?? 0) < now()->timestamp) {
            return null;
        }

        return (int) $payload['u'];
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

        $device->forceFill([
            'last_seen_at' => now(),
            'user_agent'   => Str::limit((string) $request->userAgent(), 250, ''),
        ])->save();

        return response()->json($this->state($device, $device->kiosk));
    }

    /**
     * Code du menu du personnel.
     * POST /api/pharma/device/pin
     */
    public function checkPin(Request $request): JsonResponse
    {
        $device = $this->deviceOrNull($request);
        if (!$device) {
            return response()->json(['error' => 'Écran non rattaché.'], 401);
        }

        $pin = (string) $request->input('pin', '');

        if (!hash_equals((string) $device->kiosk->staff_pin, $pin)) {
            return response()->json(['error' => 'Code incorrect.'], 422);
        }

        return response()->json(['ok' => true]);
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
        ];
    }
}
