<?php

namespace App\Support\Pharma;

use App\Models\PharmaKiosk;
use App\Models\PharmaKioskDevice;
use App\Models\PharmaKioskUser;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

/**
 * Règles communes au CMS et aux écrans Pharma.
 */
class PharmaKioskService
{
    /** Logo des écrans Pharma (logo OrthoMaster recoloré en bleu), servi depuis public/. */
    public const APP_LOGO = 'pharma-app/logo-pharma.png';
    public const ORTHOMASTER_LOGO_URL = 'https://content-orthomaster-prod.s3.eu-west-1.amazonaws.com/application-data/logo-v2/bimi/logo_orange_mail_bimi.svg';

    private const LOGO_FOLDER = 'pharma-kiosks';
    /** Le logo s'affiche au plus à ~120 px sur l'écran : inutile de garder plus. */
    private const LOGO_MAX_SIZE = 512;

    /* ===================== DOMAINE ===================== */

    /**
     * Sur le sous-domaine, la page est à la racine ; ailleurs (local, cms.) sous /pharma.
     */
    public static function basePath(Request $request): string
    {
        $domain = config('pharma.domain');

        return $domain && strcasecmp($request->getHost(), $domain) === 0 ? '' : '/pharma';
    }

    /* ===================== CODES ===================== */

    public function newPin(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * @return array{0:string, 1:string} [jeton remis à l'écran, empreinte stockée]
     */
    public function newDeviceToken(): array
    {
        $token = Str::random(64);

        return [$token, hash('sha256', $token)];
    }

    public function deviceFromToken(?string $token): ?PharmaKioskDevice
    {
        if (!$token) {
            return null;
        }

        return PharmaKioskDevice::where('token_hash', hash('sha256', $token))
            ->with('kiosk')
            ->first();
    }

    /* ===================== DROITS ===================== */

    /**
     * Kiosques actifs que l'utilisateur peut déverrouiller. Il doit être encore membre de l'entreprise :
     * quitter l'entreprise retire les droits sans avoir à les décocher.
     */
    public function unlockableKiosks(int $userId): Collection
    {
        return PharmaKiosk::query()
            ->where('active_flg', true)
            ->whereExists(fn ($q) => $q->from('pharma_kiosk_users as a')
                ->whereColumn('a.pharma_kiosk_id', 'pharma_kiosks.id')
                ->where('a.user_id', $userId)
                ->where('a.can_unlock', true)
                ->selectRaw('1'))
            ->whereExists(fn ($q) => $q->from('company_user as cu')
                ->whereColumn('cu.company_id', 'pharma_kiosks.company_id')
                ->where('cu.user_id', $userId)
                ->selectRaw('1'))
            ->with('company:id,name')
            ->orderBy('name')
            ->get();
    }

    /**
     * Enregistre la grille des droits telle que cochée. « Gérer » inclut « Voir ».
     * Seuls les membres de l'entreprise du kiosque sont acceptés ; une ligne sans aucun droit est supprimée.
     *
     * @param array<int|string, array{unlock?:mixed, view?:mixed, manage?:mixed}> $rows indexé par user_id
     */
    public function syncAccess(PharmaKiosk $kiosk, array $rows): void
    {
        $members = $this->memberIds($kiosk->company_id);

        DB::transaction(function () use ($kiosk, $rows, $members) {
            foreach ($members as $userId) {
                $row    = $rows[$userId] ?? [];
                $manage = !empty($row['manage']);
                $flags  = [
                    'can_unlock' => !empty($row['unlock']),
                    'can_view'   => $manage || !empty($row['view']),
                    'can_manage' => $manage,
                ];

                if (in_array(true, $flags, true)) {
                    PharmaKioskUser::updateOrCreate(
                        ['pharma_kiosk_id' => $kiosk->id, 'user_id' => $userId],
                        $flags
                    );
                } else {
                    PharmaKioskUser::where('pharma_kiosk_id', $kiosk->id)->where('user_id', $userId)->delete();
                }
            }

            $this->pruneAccess($kiosk);
        });
    }

    /**
     * Après un changement d'entreprise, les anciens membres perdent leurs droits.
     */
    public function pruneAccess(PharmaKiosk $kiosk): void
    {
        PharmaKioskUser::where('pharma_kiosk_id', $kiosk->id)
            ->whereNotIn('user_id', $this->memberIds($kiosk->company_id))
            ->delete();
    }

    /** @return int[] */
    public function memberIds(int $companyId): array
    {
        return DB::table('company_user')
            ->where('company_id', $companyId)
            ->pluck('user_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    /* ===================== LOGO ===================== */

    /**
     * Redimensionné en PNG : garde la transparence des logos de pharmacie.
     */
    public function storeLogo(UploadedFile $file): string
    {
        $path = self::LOGO_FOLDER . '/' . Str::uuid()->toString() . '.png';

        $image = Image::make($file->getRealPath())
            ->resize(self::LOGO_MAX_SIZE, self::LOGO_MAX_SIZE, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->encode('png');

        Storage::disk('s3')->put($path, (string) $image);

        return $path;
    }

    public function deleteLogo(?string $path): void
    {
        if (!$path) {
            return;
        }

        try {
            Storage::disk('s3')->delete($path);
        } catch (\Throwable $e) {
            Log::error($e->getMessage(), ['pharma-kiosk-logo-delete', $path]);
        }
    }
}
