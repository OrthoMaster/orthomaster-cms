<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Correction des conventions OPCO-EP signées en décembre (fin de formation au 30/12, facture sur l'année) :
 *  - contracts.devis_corrected_at / devis_previous_document : devis refait avec les bonnes dates, ancien fichier gardé ;
 *  - invoices.replaced_by_id : ancienne facture (datée de l'année suivante) remplacée par la nouvelle,
 *    à supprimer à la main dans Odoo.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            if (!Schema::hasColumn('contracts', 'devis_corrected_at')) {
                $table->timestamp('devis_corrected_at')->nullable();
            }
            if (!Schema::hasColumn('contracts', 'devis_previous_document')) {
                $table->string('devis_previous_document', 500)->nullable();
            }
        });

        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'replaced_by_id')) {
                $table->unsignedBigInteger('replaced_by_id')->nullable()->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn(['devis_corrected_at', 'devis_previous_document']);
        });
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn('replaced_by_id');
        });
    }
};
