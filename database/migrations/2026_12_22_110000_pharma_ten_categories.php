<?php

use App\Support\Pharma\PharmaContentService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Écrans Pharma : dix grandes catégories (au lieu de six symptômes), chacune avec son pictogramme et
 * affichable ou masquable depuis le CMS.
 *
 * Les six symptômes existants deviennent des catégories (leur contenu est gardé) :
 *   dos → Mal de dos, entorse → Entorses, arthrose → Arthrose, tendinites → Neuro / Rhumato,
 *   retour-veineux → Phlébologie, hallux-valgus → Podologie.
 * Les quatre nouvelles (Traumatologie, Pédiatrie, Maternité, Performance) sont créées masquées, sans contenu.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pharma_symptoms', function (Blueprint $table) {
            // Pictogramme de la tuile (clé de PharmaSymptom::ICONS) ; null = logo de l'application.
            $table->string('icon', 30)->nullable()->after('color');
            $table->boolean('visible')->default(true)->after('icon');
        });

        $content = app(PharmaContentService::class);

        // Base toute neuve : la migration du 11/12 a déjà créé les dix catégories, mais sans colonne « visible »
        // (toutes affichées) ; on masque celles que le fichier de départ livre masquées (encore vides).
        foreach ($content->defaults()['symptoms'] ?? [] as $s) {
            if (($s['visible'] ?? true) === false) {
                DB::table('pharma_symptoms')->where('key', $s['key'])->update(['visible' => false]);
            }
        }

        // Renomme les six symptômes (contenu gardé), puis crée les catégories absentes (masquées) et prévient les écrans.
        $content->upgradeToCategories();
        $content->seedDefaults();
    }

    public function down(): void
    {
        foreach (PharmaContentService::RENAMED_KEYS as $new => $old) {
            DB::table('pharma_symptoms')->where('key', $new)->update(['key' => $old]);
        }
        Schema::table('pharma_symptoms', function (Blueprint $table) {
            $table->dropColumn(['icon', 'visible']);
        });
    }
};
