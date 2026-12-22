<?php

namespace Database\Seeders;

use App\Support\Pharma\PharmaContentService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

/**
 * Contenu de départ des écrans Pharma (database/data/pharma_content.json) : les dix catégories de l'accueil,
 * leurs quatre rubriques, les bilans et quiz, et la démonstration « Mal de dos » (vidéos, Conseils au quotidien).
 *
 *   php artisan migrate
 *   php artisan db:seed --class=PharmaContentSeeder
 *
 * Met une base existante à jour, sans risque à relancer :
 *  - les six anciens symptômes deviennent des catégories, contenu gardé (tendinites → Neuro / Rhumato,
 *    entorse → Entorses, retour veineux → Phlébologie, hallux valgus → Podologie) ;
 *  - pictogramme ajouté là où il manque, Mal de dos et Arthrose recolorés s'ils ont encore leur couleur d'origine ;
 *  - catégories absentes créées (Traumatologie, Pédiatrie, Maternité, Performance : masquées tant qu'elles sont vides) ;
 *  - rubriques manquantes créées, rubriques vides remplies (bilans et quiz des catégories existantes).
 * Ne modifie ni ne supprime un contenu déjà saisi dans le CMS. Les écrans se rechargent ensuite d'eux-mêmes.
 */
class PharmaContentSeeder extends Seeder
{
    public function run(PharmaContentService $content): void
    {
        if (!Schema::hasTable('pharma_symptoms') || !Schema::hasColumn('pharma_symptoms', 'visible')) {
            $this->command?->error('Base pas à jour : lancez d\'abord « php artisan migrate ».');

            return;
        }

        $up = $content->upgradeToCategories();
        $done = $content->seedDefaults(true);

        $this->command?->info(sprintf(
            'Contenu Pharma : %d symptôme(s) renommé(s) en catégorie, %d catégorie(s) mise(s) à jour, %d catégorie(s) créée(s), %d rubrique(s) remplie(s).',
            $up['renamed'],
            $up['updated'],
            $done['symptoms'],
            $done['rubrics']
        ));
    }
}
