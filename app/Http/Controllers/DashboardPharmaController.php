<?php

namespace App\Http\Controllers;

use App\Models\PharmaKiosk;
use App\Models\PharmaKioskDevice;
use App\Models\PharmaSetting;
use App\Support\Pharma\PharmaKioskService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Kiosques Pharma : points de vente des entreprises, droits des membres, écrans rattachés.
 */
class DashboardPharmaController extends Controller
{
    public function __construct(private PharmaKioskService $service)
    {
    }

    /* ===================== KIOSQUES ===================== */

    /**
     * GET /admin/dashboard/pharma?company_id=
     */
    public function index(Request $request)
    {
        $onlineSince = now()->subMinutes(PharmaKioskDevice::ONLINE_MINUTES);
        $companyId   = $request->integer('company_id') ?: null;

        $kiosks = DB::table('pharma_kiosks as k')
            ->leftJoin('companies as c', 'c.id', '=', 'k.company_id')
            ->when($companyId, fn ($q) => $q->where('k.company_id', $companyId))
            ->select('k.id', 'k.name', 'k.logo', 'k.active_flg', 'k.company_id', 'c.name as company_name')
            // Seuls les membres actuels de l'entreprise comptent : les autres n'ont plus aucun droit.
            ->selectSub(
                DB::table('pharma_kiosk_users as a')->whereColumn('a.pharma_kiosk_id', 'k.id')
                    ->whereExists(fn ($q) => $q->from('company_user as cu')
                        ->whereColumn('cu.company_id', 'k.company_id')
                        ->whereColumn('cu.user_id', 'a.user_id')
                        ->selectRaw('1'))
                    ->selectRaw('COUNT(*)'),
                'users_count'
            )
            ->selectSub(
                DB::table('pharma_kiosk_devices as d')->whereColumn('d.pharma_kiosk_id', 'k.id')->selectRaw('COUNT(*)'),
                'devices_count'
            )
            ->selectSub(
                DB::table('pharma_kiosk_devices as d')->whereColumn('d.pharma_kiosk_id', 'k.id')
                    ->where('d.last_seen_at', '>=', $onlineSince)->selectRaw('COUNT(*)'),
                'online_count'
            )
            ->orderBy('c.name')
            ->orderBy('k.name')
            ->get()
            ->map(function ($k) {
                $k->logo_url = (new PharmaKiosk(['logo' => $k->logo]))->logoUrl();

                return $k;
            });

        return view('dashboard.pharma.index', [
            'kiosks'  => $kiosks,
            'company' => $companyId ? DB::table('companies')->select('id', 'name')->find($companyId) : null,
        ]);
    }

    /**
     * GET /admin/dashboard/pharma/create
     */
    public function create(Request $request)
    {
        $kiosk = new PharmaKiosk(['active_flg' => true]);

        // Depuis la fiche d'une entreprise : entreprise déjà choisie.
        if ($request->filled('company_id')) {
            $kiosk->company_id = (int) $request->query('company_id');
        }

        return view('dashboard.pharma.form', ['kiosk' => $kiosk, 'common' => PharmaSetting::current()]);
    }

    /**
     * POST /admin/dashboard/pharma
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        $kiosk = PharmaKiosk::create([
            'company_id' => $data['company_id'],
            'name'       => $data['name'],
            'active_flg' => $request->boolean('active_flg'),
            'logo'       => $request->hasFile('logo') ? $this->service->storeLogo($request->file('logo')) : null,
            'screensaver_video'   => $request->hasFile('screensaver_video') ? $this->service->storeVideo($request->file('screensaver_video')) : null,
            'screensaver_minutes' => $data['screensaver_minutes'] ?? null,
            'home_return_minutes' => $data['home_return_minutes'] ?? null,
        ]);

        return redirect()->route('dashboard.pharma.edit', $kiosk)
            ->with(['message' => 'Kiosque créé. Donnez maintenant les accès aux membres.', 'alert-type' => 'success']);
    }

    /**
     * GET /admin/dashboard/pharma/{kiosk}/edit
     */
    public function edit(PharmaKiosk $kiosk)
    {
        // Droits des membres sortis de l'entreprise depuis la dernière visite : retirés de la grille.
        $this->service->pruneAccess($kiosk);
        $kiosk->load('company:id,name', 'devices.pairedBy:id,name,email');

        $accesses = $kiosk->accesses()->get()->keyBy('user_id');

        $members = DB::table('company_user as cu')
            ->join('users as u', 'u.id', '=', 'cu.user_id')
            ->where('cu.company_id', $kiosk->company_id)
            ->select('u.id', 'u.name', 'u.email', 'cu.manager_flg')
            ->orderByDesc('cu.manager_flg')
            ->orderBy('u.name')
            ->get();

        return view('dashboard.pharma.form', [
            'kiosk'    => $kiosk,
            'members'  => $members,
            'accesses' => $accesses,
            'common'   => PharmaSetting::current(),
            // Version actuelle de la page : comparée à celle que chaque écran fait tourner.
            'screenVersion' => \App\Http\Controllers\PharmaScreenController::version(),
            'screenRelease' => \App\Http\Controllers\PharmaScreenController::release(),
        ]);
    }

    /**
     * PUT /admin/dashboard/pharma/{kiosk}
     */
    public function update(Request $request, PharmaKiosk $kiosk)
    {
        $data = $this->validated($request);
        $oldLogo = $kiosk->logo;
        $oldVideo = $kiosk->screensaver_video;

        $kiosk->fill([
            'company_id' => $data['company_id'],
            'name'       => $data['name'],
            'active_flg' => $request->boolean('active_flg'),
            // Vide = valeur commune.
            'screensaver_minutes' => $data['screensaver_minutes'] ?? null,
            'home_return_minutes' => $data['home_return_minutes'] ?? null,
        ]);

        if ($request->hasFile('screensaver_video')) {
            $kiosk->screensaver_video = $this->service->storeVideo($request->file('screensaver_video'));
        } elseif ($request->boolean('remove_screensaver_video')) {
            $kiosk->screensaver_video = null;
        }

        if ($request->hasFile('logo')) {
            $kiosk->logo = $this->service->storeLogo($request->file('logo'));
        } elseif ($request->boolean('remove_logo')) {
            $kiosk->logo = null;
        }

        $companyChanged = $kiosk->isDirty('company_id');
        $kiosk->save();

        if ($oldLogo !== $kiosk->logo) {
            $this->service->deleteLogo($oldLogo);
        }
        if ($oldVideo !== $kiosk->screensaver_video) {
            $this->service->deleteFile($oldVideo);
        }
        if ($companyChanged) {
            $this->service->pruneAccess($kiosk);
        }

        return redirect()->route('dashboard.pharma.edit', $kiosk)
            ->with(['message' => 'Kiosque enregistré.', 'alert-type' => 'success']);
    }

    /**
     * Les écrans rattachés reviennent à l'écran d'accueil à leur prochain appel.
     * DELETE /admin/dashboard/pharma/{kiosk}
     */
    public function destroy(PharmaKiosk $kiosk)
    {
        DB::transaction(function () use ($kiosk) {
            $kiosk->devices()->delete();
            $kiosk->accesses()->delete();
            $kiosk->delete();
        });

        $this->service->deleteLogo($kiosk->logo);
        $this->service->deleteFile($kiosk->screensaver_video);

        return redirect()->route('dashboard.pharma')
            ->with(['message' => 'Kiosque supprimé.', 'alert-type' => 'success']);
    }

    /**
     * Autocomplete des entreprises (table companies), par nom ou par id.
     * GET /admin/dashboard/pharma/search-companies?q=
     */
    public function searchCompanies(Request $request)
    {
        $term = trim((string) $request->query('q', ''));

        $results = DB::table('companies')
            // Plusieurs entreprises portent le même nom : l'id les distingue (et se recherche aussi).
            ->select('id')
            ->selectRaw("CONCAT(name, ' (#', id, ')') as text")
            ->when($term !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', '%' . $term . '%')
                ->when(ctype_digit(ltrim($term, '#')), fn ($w) => $w->orWhere('id', (int) ltrim($term, '#')))))
            ->orderBy('name')
            ->limit(20)
            ->get();

        return response()->json($results);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'company_id' => ['required', 'integer', 'exists:companies,id'],
            'name'       => ['required', 'string', 'max:150'],
            'logo'       => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
        ] + $this->screensaverRules(), [
            'company_id.required' => 'Choisissez l\'entreprise.',
            'logo.image'          => 'Le logo doit être une image (PNG, JPG ou WebP).',
        ] + $this->screensaverMessages());
    }

    private function screensaverRules(bool $required = false): array
    {
        $minutes = [$required ? 'required' : 'nullable', 'integer', 'between:' . PharmaKioskService::MINUTES_MIN . ',' . PharmaKioskService::MINUTES_MAX];

        return [
            'screensaver_video'   => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:' . PharmaKioskService::VIDEO_MAX_KB],
            'screensaver_minutes' => $minutes,
            'home_return_minutes' => $minutes,
        ];
    }

    private function screensaverMessages(): array
    {
        return [
            'screensaver_video.mimetypes' => 'La vidéo doit être au format MP4 (H.264 conseillé) ou WebM.',
            'screensaver_video.max'       => 'La vidéo dépasse 200 Mo.',
            'screensaver_video.uploaded'  => 'Envoi de la vidéo impossible : fichier trop lourd pour le serveur.',
            'screensaver_minutes.between' => 'Délai entre ' . PharmaKioskService::MINUTES_MIN . ' et ' . PharmaKioskService::MINUTES_MAX . ' minutes.',
            'home_return_minutes.between' => 'Délai entre ' . PharmaKioskService::MINUTES_MIN . ' et ' . PharmaKioskService::MINUTES_MAX . ' minutes.',
        ];
    }

    /* ===================== RÉGLAGES COMMUNS ===================== */

    /**
     * Clé du QR pharmacien, vidéo et délais par défaut, communs à toutes les pharmacies.
     * GET /admin/dashboard/pharma/settings
     */
    public function settings()
    {
        return view('dashboard.pharma.settings', [
            'settings' => PharmaSetting::current(),
            'screenVersion' => \App\Http\Controllers\PharmaScreenController::version(),
            'screenRelease' => \App\Http\Controllers\PharmaScreenController::release(),
        ]);
    }

    /**
     * POST /admin/dashboard/pharma/settings
     */
    public function saveSettings(Request $request)
    {
        $data = $request->validate($this->screensaverRules(true), $this->screensaverMessages());
        $settings = PharmaSetting::current();
        $oldVideo = $settings->screensaver_video;

        $settings->fill([
            'screensaver_minutes' => $data['screensaver_minutes'],
            'home_return_minutes' => $data['home_return_minutes'],
        ]);

        if ($request->hasFile('screensaver_video')) {
            $settings->screensaver_video = $this->service->storeVideo($request->file('screensaver_video'));
        } elseif ($request->boolean('remove_screensaver_video')) {
            $settings->screensaver_video = null;
        }

        $settings->save();

        if ($oldVideo !== $settings->screensaver_video) {
            $this->service->deleteFile($oldVideo);
        }

        return redirect()->route('dashboard.pharma.settings')
            ->with(['message' => 'Réglages enregistrés.', 'alert-type' => 'success']);
    }

    /**
     * Bandeau du pied de page des écrans : texte, couleurs, affiché ou non.
     * POST /admin/dashboard/pharma/settings/banner
     */
    public function saveBanner(Request $request)
    {
        $color = ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'];
        $data = $request->validate([
            'banner_text' => ['nullable', 'string', 'max:200'],
            'banner_bg'   => $color,
            'banner_fg'   => $color,
        ], [
            'banner_text.max' => 'Le texte du bandeau fait 200 caractères au plus.',
            'banner_bg.regex' => 'Couleur de fond au format #RRGGBB.',
            'banner_fg.regex' => 'Couleur du texte au format #RRGGBB.',
        ]);

        PharmaSetting::current()->fill([
            'banner_enabled' => $request->boolean('banner_enabled'),
            'banner_text'    => trim((string) ($data['banner_text'] ?? '')),
            'banner_bg'      => strtoupper($data['banner_bg']),
            'banner_fg'      => strtoupper($data['banner_fg']),
        ])->save();

        // Nouvelle version : les écrans se rechargent et affichent le bandeau à jour.
        app(\App\Support\Pharma\PharmaContentService::class)->touch();

        return redirect()->route('dashboard.pharma.settings')
            ->with(['message' => 'Bandeau enregistré.', 'alert-type' => 'success']);
    }

    /* ===================== ACCÈS ===================== */

    /**
     * POST /admin/dashboard/pharma/{kiosk}/access
     */
    public function saveAccess(Request $request, PharmaKiosk $kiosk)
    {
        $this->service->syncAccess($kiosk, (array) $request->input('access', []));

        return redirect()->to(route('dashboard.pharma.edit', $kiosk) . '#access')
            ->with(['message' => 'Accès enregistrés.', 'alert-type' => 'success']);
    }

    /* ===================== ÉCRANS ===================== */

    /**
     * Rattache l'écran qui affiche ce code (même règle que depuis l'application, sans contrôle des droits : admin).
     * POST /admin/dashboard/pharma/{kiosk}/devices
     */
    public function attachDevice(Request $request, PharmaKiosk $kiosk)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40'],
            'name' => ['nullable', 'string', 'max:60'],
        ]);

        try {
            $device = $this->service->attachByCode($data['code'], $kiosk, $data['name'] ?? null, $request->user()->id);
        } catch (\RuntimeException $e) {
            return redirect()->to(route('dashboard.pharma.edit', $kiosk) . '#devices')
                ->withInput()
                ->with(['message' => $e->getMessage(), 'alert-type' => 'error']);
        }

        return redirect()->to(route('dashboard.pharma.edit', $kiosk) . '#devices')
            ->with(['message' => 'Écran « ' . $device->name . ' » rattaché.', 'alert-type' => 'success']);
    }

    /**
     * PUT /admin/dashboard/pharma/{kiosk}/devices/{device}
     */
    public function renameDevice(Request $request, PharmaKiosk $kiosk, PharmaKioskDevice $device)
    {
        abort_unless((int) $device->pharma_kiosk_id === (int) $kiosk->id, 404);

        $data = $request->validate(['name' => ['required', 'string', 'max:60']]);
        $device->update(['name' => $data['name']]);

        return redirect()->to(route('dashboard.pharma.edit', $kiosk) . '#devices')
            ->with(['message' => 'Écran renommé.', 'alert-type' => 'success']);
    }

    /**
     * L'écran revient à l'écran d'accueil à son prochain appel (au plus une minute).
     * DELETE /admin/dashboard/pharma/{kiosk}/devices/{device}
     */
    public function detachDevice(PharmaKiosk $kiosk, PharmaKioskDevice $device)
    {
        abort_unless((int) $device->pharma_kiosk_id === (int) $kiosk->id, 404);

        $device->delete();

        return redirect()->to(route('dashboard.pharma.edit', $kiosk) . '#devices')
            ->with(['message' => 'Écran détaché.', 'alert-type' => 'success']);
    }

    /**
     * « Recharger » : l'écran recharge sa page au prochain signe de vie (≈ 1 min), dès qu'il est au repos
     * (mode client, accueil ou veille, personne ne le touche). Pour forcer une mise à jour ou débloquer un écran.
     * POST /admin/dashboard/pharma/{kiosk}/devices/{device}/reload
     */
    public function reloadDevice(PharmaKiosk $kiosk, PharmaKioskDevice $device)
    {
        abort_unless((int) $device->pharma_kiosk_id === (int) $kiosk->id, 404);

        $device->forceFill(['reload_requested_at' => now()])->save();

        return redirect()->to(route('dashboard.pharma.edit', $kiosk) . '#devices')
            ->with(['message' => 'L\'écran « ' . $device->name . ' » va se recharger dans la minute (dès qu\'il est au repos).', 'alert-type' => 'success']);
    }

    /**
     * « Recharger tous les écrans » du kiosque.
     * POST /admin/dashboard/pharma/{kiosk}/reload
     */
    public function reloadDevices(PharmaKiosk $kiosk)
    {
        $count = $kiosk->devices()->update(['reload_requested_at' => now()]);

        return redirect()->to(route('dashboard.pharma.edit', $kiosk) . '#devices')
            ->with(['message' => $count . ' écran' . ($count > 1 ? 's vont' : ' va') . ' se recharger dans la minute (dès qu\'ils sont au repos).', 'alert-type' => 'success']);
    }
}
