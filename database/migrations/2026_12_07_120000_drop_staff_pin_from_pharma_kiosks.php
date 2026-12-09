<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Le menu du personnel (code à 6 chiffres sur l'écran) est supprimé : le code n'a plus d'usage.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('pharma_kiosks', 'staff_pin')) {
            Schema::table('pharma_kiosks', function (Blueprint $table) {
                $table->dropColumn('staff_pin');
            });
        }
    }

    public function down(): void
    {
        Schema::table('pharma_kiosks', function (Blueprint $table) {
            $table->char('staff_pin', 6)->default('000000');
        });
    }
};
