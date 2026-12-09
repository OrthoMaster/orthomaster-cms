<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SCAT6 › Baselines envoyées par le patient (auto-évaluation faite dans l'application patient, QR « SCAT6:2: »
 * scanné ou PDF importé par le médecin). Indicatives : jamais comparées aux examens SCAT6 du médecin.
 * Données telles que lues dans le QR (pas de nom) ; les scores sont recalculés par l'application.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scat_self_baselines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('scat_patient_id')->index();
            // Médecin qui l'a importée (propriétaire du patient).
            $table->unsignedBigInteger('user_id')->index();
            // Identifiant de la baseline dans l'application patient (champ « id » du QR).
            $table->string('qr_id', 64);
            $table->string('content_version', 40);
            // Fin de la baseline chez le patient (champ « d » du QR).
            $table->timestamp('completed_at');
            // Contenu du QR (k, id, cv, d, by, sp, l, sy, o, m, cd, cm, dr, sk).
            $table->json('payload');
            $table->timestamps();

            // Une baseline n'est importée qu'une fois par patient (D38).
            $table->unique(['scat_patient_id', 'qr_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scat_self_baselines');
    }
};
