<?php

namespace App\Models;

use App\Support\Pharma\PharmaContentService;
use Illuminate\Database\Eloquent\Model;

/**
 * Question du quiz d'une rubrique « J'évalue » : texte, image facultative, quatre réponses, une bonne, explication.
 */
class PharmaQuizQuestion extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'answers' => 'array',
        'correct' => 'integer',
    ];

    public function rubric()
    {
        return $this->belongsTo(PharmaRubric::class, 'rubric_id');
    }

    public function imageUrl(): ?string
    {
        return PharmaContentService::fileUrl($this->image);
    }
}
