<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\PharmaKiosk;
use App\Support\Pharma\PharmaKioskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Côté application OrthoMaster (auth:sanctum) : le membre habilité rattache un écran
 * en scannant le QR (« OMPHARMA:CODE ») ou en saisissant le code affiché.
 */
class PharmaAppController extends Controller
{
    public function __construct(private PharmaKioskService $service)
    {
    }

    /**
     * Kiosques que l'utilisateur peut déverrouiller (vide : l'application masque l'entrée Pharma).
     * GET /api/pharma/kiosks
     */
    public function kiosks(Request $request): JsonResponse
    {
        $kiosks = $this->service->unlockableKiosks($request->user()->id);

        return response()->json([
            'success' => true,
            'data'    => $kiosks->map(fn (PharmaKiosk $k) => [
                'id'                  => $k->id,
                'name'                => $k->name,
                'company'             => $k->company->name ?? null,
                'logo_url'            => $k->logoUrl(),
                'devices_count'       => $k->devices()->count(),
                'default_device_name' => $this->service->defaultDeviceName($k),
            ])->values(),
        ]);
    }

    /**
     * POST /api/pharma/attach   { code, kiosk_id, name? }
     */
    public function attach(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code'     => ['required', 'string', 'max:40'],
            'kiosk_id' => ['required', 'integer'],
            'name'     => ['nullable', 'string', 'max:60'],
        ]);

        $userId = $request->user()->id;
        $kiosk  = $this->service->unlockableKiosks($userId)->firstWhere('id', (int) $data['kiosk_id']);

        if (!$kiosk) {
            return response()->json(['success' => false, 'error' => 'Vous n\'avez pas le droit de déverrouiller ce kiosque.'], 403);
        }

        try {
            $device = $this->service->attachByCode($data['code'], $kiosk, $data['name'] ?? null, $userId);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'data'    => ['id' => $device->id, 'name' => $device->name, 'kiosk' => ['id' => $kiosk->id, 'name' => $kiosk->name]],
        ]);
    }
}
