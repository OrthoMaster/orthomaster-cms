<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Mise à jour des écrans :
 *  - app_version : version de la page que l'écran fait tourner (envoyée à chaque signe de vie) ;
 *  - reload_requested_at : « Recharger » demandé depuis le CMS, remis à null dès que l'écran l'a reçu.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pharma_kiosk_devices', function (Blueprint $table) {
            if (!Schema::hasColumn('pharma_kiosk_devices', 'app_version')) {
                $table->string('app_version', 40)->nullable()->after('user_agent');
            }
            if (!Schema::hasColumn('pharma_kiosk_devices', 'reload_requested_at')) {
                $table->timestamp('reload_requested_at')->nullable()->after('app_version');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pharma_kiosk_devices', function (Blueprint $table) {
            $table->dropColumn(['app_version', 'reload_requested_at']);
        });
    }
};
