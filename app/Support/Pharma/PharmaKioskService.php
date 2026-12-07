<?php

namespace App\Support\Pharma;

use App\Models\PharmaKiosk;
use App\Models\PharmaKioskDevice;
use App\Models\PharmaSetting;
use App\Models\PharmaKioskUser;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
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
    /**
     * Thème sombre (fond #0E2841), pas encore branché : l'écran est toujours sur fond clair.
     * Grand format : dégradé #88BAFF → #4A90F0. Petit format (< 32 px, pied de page) et dans la grille des cartes : blanc.
     * Favicon, apple-touch-icon et icônes du manifeste restent inchangés.
     */
    public const APP_LOGO_DARK = 'pharma-app/logo-pharma-dark.png';
    public const APP_LOGO_WHITE = 'pharma-app/logo-pharma-white.png';
    public const ORTHOMASTER_LOGO_URL = 'https://content-orthomaster-prod.s3.eu-west-1.amazonaws.com/application-data/logo-v2/bimi/logo_orange_mail_bimi.svg';

    /** Préfixe du QR affiché par un écran vierge, lu par l'application OrthoMaster. */
    public const QR_PREFIX = 'OMPHARMA:';
    /** Durée de vie d'un code de rattachement ; l'écran en demande un nouveau à l'expiration. */
    public const CLAIM_SECONDS = 600;
    /** Pas d'I, O, 0 ni 1 : le code peut aussi être saisi à la main. */
    private const CLAIM_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    private const CLAIM_LENGTH = 6;

    private const LOGO_FOLDER = 'pharma-kiosks';
    private const VIDEO_FOLDER = 'pharma-screensavers';
    /** Vidéo d'économiseur : 200 Mo au plus (vérifier aussi upload_max_filesize / post_max_size de PHP). */
    public const VIDEO_MAX_KB = 204800;
    /** Bornes des délais réglables, en minutes. */
    public const MINUTES_MIN = 1;
    public const MINUTES_MAX = 120;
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

    /* ===================== RATTACHEMENT PAR CODE ===================== */

    /*
     * Un écran vierge n'a ni compte ni clavier : il affiche un code (et son QR), un membre habilité
     * le saisit ou le scanne depuis l'application OrthoMaster (ou un admin depuis le CMS).
     * Le code vit en cache ; seul l'écran qui l'a demandé (il garde le secret) peut récupérer le jeton.
     */

    /**
     * @return array{code:string, secret:string, expires_in:int}
     */
    public function newClaim(?string $userAgent): array
    {
        do {
            $code = '';
            for ($i = 0; $i < self::CLAIM_LENGTH; $i++) {
                $code .= self::CLAIM_ALPHABET[random_int(0, strlen(self::CLAIM_ALPHABET) - 1)];
            }
        } while (Cache::has($this->claimKey($code)));

        $secret = Str::random(40);

        Cache::put($this->claimKey($code), [
            'secret_hash' => hash('sha256', $secret),
            'expires_at'  => now()->addSeconds(self::CLAIM_SECONDS)->timestamp,
            'user_agent'  => Str::limit((string) $userAgent, 250, ''),
            'token'       => null,
            'device_id'   => null,
        ], self::CLAIM_SECONDS);

        return ['code' => $code, 'secret' => $secret, 'expires_in' => self::CLAIM_SECONDS];
    }

    /**
     * Interrogé en boucle par l'écran. Le jeton n'est remis qu'une fois, puis le code est effacé.
     *
     * @return array{status:string, token?:string, device?:PharmaKioskDevice}
     */
    public function claimStatus(string $code, string $secret): array
    {
        $key   = $this->claimKey($code);
        $claim = Cache::get($key);

        // Code inconnu et mauvais secret donnent la même réponse : rien à apprendre en essayant.
        if (!$claim || !hash_equals($claim['secret_hash'], hash('sha256', $secret))) {
            return ['status' => 'expired'];
        }

        if (!$claim['token']) {
            return ['status' => 'waiting'];
        }

        Cache::forget($key);
        $device = PharmaKioskDevice::with('kiosk')->find($claim['device_id']);

        if (!$device || !$device->kiosk) {
            return ['status' => 'expired'];
        }

        return ['status' => 'paired', 'token' => Crypt::decryptString($claim['token']), 'device' => $device];
    }

    /**
     * Rattache l'écran qui affiche ce code. Les droits sont vérifiés par l'appelant.
     *
     * @throws \RuntimeException message affichable
     */
    public function attachByCode(string $code, PharmaKiosk $kiosk, ?string $name, ?int $pairedBy): PharmaKioskDevice
    {
        $code  = $this->normalizeCode($code);
        $key   = $this->claimKey($code);
        $claim = Cache::get($key);

        if (!$claim) {
            throw new \RuntimeException('Code inconnu ou expiré. Vérifiez le code affiché sur l\'écran.');
        }
        if ($claim['token']) {
            throw new \RuntimeException('Cet écran vient déjà d\'être rattaché.');
        }
        if (!$kiosk->active_flg) {
            throw new \RuntimeException('Ce kiosque est désactivé.');
        }

        [$token, $hash] = $this->newDeviceToken();

        $device = PharmaKioskDevice::create([
            'pharma_kiosk_id' => $kiosk->id,
            'name'            => trim((string) $name) ?: $this->defaultDeviceName($kiosk),
            'token_hash'      => $hash,
            'paired_by'       => $pairedBy,
            'paired_at'       => now(),
            'last_seen_at'    => now(),
            'user_agent'      => $claim['user_agent'] ?: null,
        ]);

        // Même échéance que le code : l'écran a jusque-là pour venir chercher son jeton.
        $claim['token']     = Crypt::encryptString($token);
        $claim['device_id'] = $device->id;
        Cache::put($key, $claim, max(30, $claim['expires_at'] - now()->timestamp));

        return $device;
    }

    /**
     * Accepte le code saisi à la main comme le contenu brut du QR.
     */
    public function normalizeCode(string $code): string
    {
        $code = strtoupper(trim($code));
        if (str_starts_with($code, self::QR_PREFIX)) {
            $code = substr($code, strlen(self::QR_PREFIX));
        }

        return preg_replace('/[^A-Z0-9]/', '', $code);
    }

    public function defaultDeviceName(PharmaKiosk $kiosk): string
    {
        return 'Comptoir ' . ($kiosk->devices()->count() + 1);
    }

    private function claimKey(string $code): string
    {
        return 'pharma-claim:' . $code;
    }

    /* ===================== DROITS ===================== */

    /*
     * Règle unique : un droit ne vaut que si l'utilisateur est ENCORE membre de l'entreprise du kiosque.
     * Retirer quelqu'un de l'entreprise (app, CMS, SQL, suppression du compte) coupe donc ses droits Pharma
     * immédiatement, sans dépendre du chemin qui l'a retiré. Les lignes orphelines restantes sont
     * nettoyées ensuite (pruneOrphans, commande pharma:prune-access) ; elles ne donnent déjà plus rien.
     * Toute vérification de droit passe par kiosksWhereUserCan() ou userCan().
     */

    public const PERMISSIONS = ['unlock' => 'can_unlock', 'view' => 'can_view', 'manage' => 'can_manage'];

    /**
     * Kiosques sur lesquels l'utilisateur a ce droit (unlock | view | manage).
     */
    public function kiosksWhereUserCan(int $userId, string $permission)
    {
        $column = self::PERMISSIONS[$permission] ?? throw new \InvalidArgumentException($permission);

        return PharmaKiosk::query()
            ->whereExists(fn ($q) => $q->from('pharma_kiosk_users as a')
                ->whereColumn('a.pharma_kiosk_id', 'pharma_kiosks.id')
                ->where('a.user_id', $userId)
                ->where('a.' . $column, true)
                ->selectRaw('1'))
            ->whereExists(fn ($q) => $q->from('company_user as cu')
                ->whereColumn('cu.company_id', 'pharma_kiosks.company_id')
                ->where('cu.user_id', $userId)
                ->selectRaw('1'));
    }

    public function userCan(int $userId, int $kioskId, string $permission): bool
    {
        return $this->kiosksWhereUserCan($userId, $permission)->whereKey($kioskId)->exists();
    }

    /**
     * Kiosques actifs que l'utilisateur peut déverrouiller.
     */
    public function unlockableKiosks(int $userId): Collection
    {
        return $this->kiosksWhereUserCan($userId, 'unlock')
            ->where('active_flg', true)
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

    /**
     * Supprime les droits des utilisateurs qui ne sont plus membres de l'entreprise du kiosque
     * (ou dont le kiosque n'existe plus). Renvoie le nombre de lignes supprimées.
     */
    public function pruneOrphans(): int
    {
        $ids = DB::table('pharma_kiosk_users as a')
            ->leftJoin('pharma_kiosks as k', 'k.id', '=', 'a.pharma_kiosk_id')
            ->where(fn ($q) => $q->whereNull('k.id')
                ->orWhereNotExists(fn ($sub) => $sub->from('company_user as cu')
                    ->whereColumn('cu.company_id', 'k.company_id')
                    ->whereColumn('cu.user_id', 'a.user_id')
                    ->selectRaw('1')))
            ->pluck('a.id');

        return $ids->isEmpty() ? 0 : DB::table('pharma_kiosk_users')->whereIn('id', $ids)->delete();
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

    /* ===================== MODE PRIVÉ ET ÉCONOMISEUR ===================== */

    /**
     * Accepte le contenu brut du QR (« OMPHARMA-PRO:… ») comme la clé seule.
     */
    public function isPrivateKey(?string $value): bool
    {
        $value = trim((string) $value);
        if (str_starts_with($value, PharmaSetting::KEY_PREFIX)) {
            $value = substr($value, strlen(PharmaSetting::KEY_PREFIX));
        }

        return $value !== '' && hash_equals(PharmaSetting::current()->private_key, $value);
    }

    /** Durée d'une session Pro (mode pharmacien) ; l'écran revient de toute façon au mode client après 5 min sans contact. */
    public const PRO_TOKEN_HOURS = 12;

    /**
     * Jeton remis à l'écran passé en mode Pro : ouvre les API Que choisir (EnsurePharmaPro) pour cet écran seulement.
     */
    public function newProToken(PharmaKioskDevice $device): string
    {
        return Crypt::encryptString(json_encode([
            'd'   => $device->id,
            'exp' => now()->addHours(self::PRO_TOKEN_HOURS)->timestamp,
        ]));
    }

    public function proTokenValid(?string $token, PharmaKioskDevice $device): bool
    {
        if (!$token) {
            return false;
        }

        try {
            $payload = json_decode(Crypt::decryptString($token), true);
        } catch (\Throwable) {
            return false;
        }

        return is_array($payload)
            && (int) ($payload['d'] ?? 0) === (int) $device->id
            && (int) ($payload['exp'] ?? 0) >= now()->timestamp;
    }

    /**
     * Réglages envoyés à l'écran : ceux de la pharmacie, sinon les valeurs communes.
     */
    public function screenSettings(PharmaKiosk $kiosk): array
    {
        $common = PharmaSetting::current();

        return [
            'screensaver_url'     => $kiosk->videoUrl() ?? $common->videoUrl(),
            'screensaver_minutes' => (int) ($kiosk->screensaver_minutes ?? $common->screensaver_minutes),
            'home_return_minutes' => (int) ($kiosk->home_return_minutes ?? $common->home_return_minutes),
        ];
    }

    /**
     * Envoyée telle quelle (pas de réencodage) : MP4 H.264 conseillé, seul format lu partout (iPad compris).
     */
    public function storeVideo(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'mp4');

        return Storage::disk('s3')->putFileAs(self::VIDEO_FOLDER, $file, Str::uuid()->toString() . '.' . $extension);
    }

    public function deleteFile(?string $path): void
    {
        $this->deleteLogo($path);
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
