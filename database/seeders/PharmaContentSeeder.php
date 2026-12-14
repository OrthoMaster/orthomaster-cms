<?php

namespace Database\Seeders;

use App\Support\Pharma\PharmaContentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

/**
 * Contenu de départ des écrans Pharma (database/data/pharma_content.json) : les six symptômes, leurs quatre
 * rubriques et la démonstration « Mal de dos » (vidéos, bilan, quiz, Conseils au quotidien).
 *
 *   php artisan db:seed --class=PharmaContentSeeder
 *
 * Sans risque à relancer : crée ce qui manque et remplit seulement les rubriques vides ; ne modifie ni ne supprime
 * un contenu déjà saisi dans le CMS. Les écrans se rechargent ensuite d'eux-mêmes.
 */
class PharmaContentSeeder extends Seeder
{
    public function run(PharmaContentService $content): void
    {
        if (!Schema::hasTable('pharma_symptoms')) {
            $this->command?->error('Tables absentes : lancez d\'abord « php artisan migrate ».');

            return;
        }

        $done = $content->seedDefaults(true);

        $this->command?->info(sprintf(
            'Contenu Pharma : %d symptôme(s) créé(s), %d rubrique(s) remplie(s).',
            $done['symptoms'],
            $done['rubrics']
        ));
    }
}
