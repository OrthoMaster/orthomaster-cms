<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Symptôme des écrans Pharma (une tuile de l'accueil), avec ses quatre rubriques.
 */
class PharmaSymptom extends Model
{
    protected $guarded = ['id'];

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
