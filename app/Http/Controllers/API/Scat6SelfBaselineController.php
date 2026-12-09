<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\ScatPatient;
use App\Models\ScatSelfBaseline;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * SCAT6 › Baselines envoyées par le patient (médecins seulement — middleware `doctor`).
 *
 * L'application patient met le résultat de sa baseline dans un QR « SCAT6:2: » (et dans le PDF). Le médecin le
 * scanne (mobile) ou importe le PDF (web) ; l'application OrthoMaster décode, vérifie la version, l'année de
 * naissance (avertissement), puis envoie le contenu ici. Le serveur vérifie la forme des données, la propriété du
 * patient, et refuse un doublon (même baseline déjà importée pour ce patient, D38).
 * Indicatif : jamais comparé aux examens SCAT6 du médecin (pas d'effet sur has_baseline ni sur l'état du patient).
 */
class Scat6SelfBaselineController extends Controller
{
    /** Étapes que le patient peut passer, et nombre de raisons proposées (index dans le QR). */
    private const SKIPPABLE = ['orientation', 'memoire', 'concentration', 'memoire-differee'];
    private const SKIP_REASONS = 2;

    /**
     * POST /scat/patients/{id}/self-baselines  { payload: { k, id, cv, d, … } }
     * 201 : la baseline importée · 409 : déjà importée pour ce patient.
     */
    public function store(Request $request, int $id): JsonResponse
    {
        $patient = ScatPatient::where('user_id', $request->user()->id)->findOrFail($id);
        $p = $this->validatePayload($request);

        $exists = ScatSelfBaseline::where('scat_patient_id', $patient->id)->where('qr_id', $p['id'])->exists();
        if ($exists) {
            return $this->duplicate();
        }

        try {
            $row = ScatSelfBaseline::create([
                'scat_patient_id' => $patient->id,
                'user_id'         => $request->user()->id,
                'qr_id'           => $p['id'],
                'content_version' => $p['cv'],
                'completed_at'    => Carbon::parse($p['d']),
                'payload'         => $p,
            ]);
        } catch (QueryException $e) {
            // Deux envois simultanés de la même baseline : l'index unique tranche.
            if (str_contains($e->getMessage(), 'Duplicate') || str_contains($e->getMessage(), 'UNIQUE')) {
                return $this->duplicate();
            }
            throw $e;
        }

        return response()->json(['success' => true, 'data' => self::row($row)], 201);
    }

    /**
     * Retirer une baseline importée par erreur (mauvais patient…).
     * DELETE /scat/self-baselines/{id}
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $row = ScatSelfBaseline::where('user_id', $request->user()->id)->whereHas('patient')->findOrFail($id);
        $row->delete();

        return response()->json(['success' => true]);
    }

    /** Ligne renvoyée à l'application (aussi dans GET /scat/patients/{id} › self_baselines). */
    public static function row(ScatSelfBaseline $b): array
    {
        return [
            'id'              => (int) $b->id,
            'patient_id'      => (int) $b->scat_patient_id,
            'qr_id'           => $b->qr_id,
            'content_version' => $b->content_version,
            'completed_at'    => $b->completed_at?->toIso8601String(),
            'imported_at'     => $b->created_at?->toIso8601String(),
            'payload'         => $b->payload,
        ];
    }

    private function duplicate(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error'   => 'Cette baseline a déjà été importée pour ce patient.',
        ], 409);
    }

    /** Même forme que le décodeur de l'application (scat-app › share/qr-payload.ts). */
    private function validatePayload(Request $request): array
    {
        $year = (int) now()->year;
        $validator = Validator::make($request->all(), [
            'payload'       => ['required', 'array'],
            'payload.k'     => ['required', Rule::in(['b'])],
            'payload.id'    => ['required', 'string', 'max:64'],
            'payload.cv'    => ['required', 'string', 'max:40'],
            'payload.d'     => ['required', 'date'],
            'payload.by'    => ['present', 'nullable', 'integer', 'min:1900', 'max:' . $year],
            'payload.sp'    => ['present', 'nullable', 'array', 'size:2'],
            'payload.sp.0'  => ['required_with:payload.sp', 'string', 'max:30'],
            'payload.sp.1'  => ['nullable', 'string', 'max:30'],
            'payload.l'     => ['required', Rule::in(['A', 'B', 'C'])],
            'payload.sy'    => ['required', 'string', 'regex:/^[0-6-]{22}$/'],
            'payload.o'     => ['present', 'nullable', 'string', 'regex:/^[01]{5}$/'],
            'payload.m'     => ['present', 'nullable', 'array', 'size:3'],
            'payload.m.*'   => ['integer', 'min:0', 'max:10'],
            'payload.cd'    => ['present', 'nullable', 'integer', 'min:0', 'max:4'],
            'payload.cm'    => ['present', 'nullable', 'array', 'size:2'],
            'payload.cm.0'  => ['required_with:payload.cm', 'integer', 'min:0', 'max:99'],
            'payload.cm.1'  => ['required_with:payload.cm', 'numeric', 'min:0', 'max:3599'],
            'payload.dr'    => ['present', 'nullable', 'integer', 'min:0', 'max:10'],
            'payload.sk'    => ['present', 'array'],
            'payload.sk.*'  => ['nullable', 'integer', 'min:0', 'max:' . (self::SKIP_REASONS - 1)],
        ]);
        // Un seul message : le médecin ne peut rien corriger dans un QR, seulement en scanner un autre.
        $invalid = fn () => abort(response()->json(['success' => false, 'error' => 'Données de baseline invalides.'], 422));
        if ($validator->fails()) {
            $invalid();
        }

        $p = $validator->validated()['payload'];
        if (array_diff(array_keys($p['sk'] ?? []), self::SKIPPABLE)) {
            $invalid();
        }

        // Seules les clés connues sont gardées.
        return array_intersect_key($p, array_flip(['k', 'id', 'cv', 'd', 'by', 'sp', 'l', 'sy', 'o', 'm', 'cd', 'cm', 'dr', 'sk']));
    }
}
