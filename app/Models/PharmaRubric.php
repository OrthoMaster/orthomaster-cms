<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Rubrique d'un symptôme : J'évalue (bilan + quiz), liste de vidéos, ou Conseils au quotidien (questions en vidéo).
 */
class PharmaRubric extends Model
{
    /** Emplacements de l'écran du symptôme, dans l'ordre d'affichage, et type de contenu de chacun. */
    public const SLOTS = [
        'eval'      => 'eval',
        'solutions' => 'videos',
        'what'      => 'videos',
        'daily'     => 'faq',
    ];

    public const TYPE_LABELS = [
        'eval'   => 'Bilan personnel et quiz',
        'videos' => 'Liste de vidéos',
        'faq'    => 'Questions en vidéo',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'bilan' => 'array',
    ];

    public function symptom()
    {
        return $this->belongsTo(PharmaSymptom::class, 'symptom_id');
    }

    public function videos()
    {
        return $this->hasMany(PharmaVideo::class, 'rubric_id')->orderBy('position')->orderBy('id');
    }

    public function questions()
    {
        return $this->hasMany(PharmaQuizQuestion::class, 'rubric_id')->orderBy('position')->orderBy('id');
    }

    public function typeLabel(): string
    {
        return self::TYPE_LABELS[$this->type] ?? $this->type;
    }
}
