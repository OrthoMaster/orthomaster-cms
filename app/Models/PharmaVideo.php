<?php

namespace App\Models;

use App\Support\Pharma\PharmaContentService;
use Illuminate\Database\Eloquent\Model;

/**
 * Vidéo d'une rubrique (lien S3) : élément d'une liste de vidéos, ou réponse d'une question des Conseils au quotidien.
 */
class PharmaVideo extends Model
{
    protected $guarded = ['id'];

    public function rubric()
    {
        return $this->belongsTo(PharmaRubric::class, 'rubric_id');
    }

    public function thumbnailUrl(): ?string
    {
        return PharmaContentService::fileUrl($this->thumbnail);
    }

    /** Chapitres lisibles par l'écran : [{ t: secondes, title }]. */
    public function chapterList(): array
    {
        return PharmaContentService::parseChapters($this->chapters);
    }
}
