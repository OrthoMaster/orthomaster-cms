<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Numéro de version lisible des écrans (« v0.012 ») : augmente de 1 chaque fois que l'empreinte
 * des fichiers Pharma change (voir PharmaScreenController::release()).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pharma_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('pharma_settings', 'screen_version')) {
                $table->string('screen_version', 40)->nullable();
                $table->unsignedInteger('screen_build')->default(0);
                $table->timestamp('screen_built_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pharma_settings', function (Blueprint $table) {
            $table->dropColumn(['screen_version', 'screen_build', 'screen_built_at']);
        });
    }
};
