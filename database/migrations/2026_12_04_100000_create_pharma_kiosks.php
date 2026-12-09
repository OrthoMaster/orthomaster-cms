<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Écrans Pharma : une entreprise (companies) a plusieurs points de vente (« kiosques »),
 * chaque kiosque a ses écrans au comptoir. Les droits se donnent par kiosque, aux membres de l'entreprise.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharma_kiosks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->index();
            $table->string('name', 150);
            // Chemin S3 relatif, comme les autres visuels.
            $table->string('logo')->nullable();
            // Code du menu caché des écrans (appui long sur le logo). En clair : le CMS doit pouvoir l'afficher.
            $table->char('staff_pin', 6);
            $table->boolean('active_flg')->default(true);
            $table->timestamps();
        });

        Schema::create('pharma_kiosk_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pharma_kiosk_id');
            $table->unsignedBigInteger('user_id')->index();
            $table->boolean('can_unlock')->default(false);
            $table->boolean('can_view')->default(false);
            $table->boolean('can_manage')->default(false);
            $table->timestamps();

            $table->unique(['pharma_kiosk_id', 'user_id']);
        });

        Schema::create('pharma_kiosk_devices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pharma_kiosk_id')->index();
            $table->string('name', 60);
            // Empreinte du jeton ; le jeton lui-même ne reste que sur l'écran.
            $table->char('token_hash', 64)->unique();
            $table->unsignedBigInteger('paired_by')->nullable();
            $table->timestamp('paired_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharma_kiosk_devices');
        Schema::dropIfExists('pharma_kiosk_users');
        Schema::dropIfExists('pharma_kiosks');
    }
};
