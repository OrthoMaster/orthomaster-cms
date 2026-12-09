<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Baseline envoyée par le patient (auto-évaluation de l'application patient, QR « SCAT6:2: »).
 * Indicative : jamais utilisée comme baseline de référence d'un examen SCAT6 du médecin.
 */
class ScatSelfBaseline extends Model
{
    protected $table = 'scat_self_baselines';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'payload'      => 'array',
            'completed_at' => 'datetime',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(ScatPatient::class, 'scat_patient_id');
    }
}
