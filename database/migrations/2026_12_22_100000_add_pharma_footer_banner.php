<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Bandeau en pied de page des écrans Pharma (accueil, fiche, mode Pro) : texte et couleurs réglables dans le CMS.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pharma_settings', function (Blueprint $table) {
            $table->boolean('banner_enabled')->default(true);
            $table->string('banner_text', 200)->nullable()
                ->default('Demandez conseil à votre pharmacien pour prise en charge en Espace Mobilité');
            $table->string('banner_bg', 7)->default('#F5C518');
            $table->string('banner_fg', 7)->default('#0E2841');
        });
    }

    public function down(): void
    {
        Schema::table('pharma_settings', function (Blueprint $table) {
            $table->dropColumn(['banner_enabled', 'banner_text', 'banner_bg', 'banner_fg']);
        });
    }
};
