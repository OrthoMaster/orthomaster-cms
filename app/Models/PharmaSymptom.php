<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Symptôme des écrans Pharma (une tuile de l'accueil), avec ses quatre rubriques.
 */
class PharmaSymptom extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['visible' => 'boolean'];

    /** Nombre de catégories affichées au plus sur l'accueil (5 + 5). */
    public const MAX_VISIBLE = 10;

    /** Pictogrammes disponibles pour les tuiles (dessinés dans la page des écrans, SYMPTOM_ICONS). */
    public const ICONS = [
        'traumatologie' => 'Traumatologie (os)',
        'entorses'      => 'Entorses (pied)',
        'dos'           => 'Mal de dos (colonne)',
        'arthrose'      => 'Arthrose (genou)',
        'neuro-rhumato' => 'Neuro / Rhumato (main)',
        'pediatrie'     => 'Pédiatrie (enfant)',
        'phlebologie'   => 'Phlébologie (jambe)',
        'podologie'     => 'Podologie (empreinte)',
        'maternite'     => 'Maternité (femme enceinte)',
        'performance'   => 'Performance (coureur)',
    ];

    public function rubrics()
    {
        return $this->hasMany(PharmaRubric::class, 'symptom_id');
    }

    /** Rubrique d'un emplacement (eval, solutions, what, daily). */
    public function rubric(string $slot): ?PharmaRubric
    {
        return $this->rubrics->firstWhere('slot', $slot);
    }
}
