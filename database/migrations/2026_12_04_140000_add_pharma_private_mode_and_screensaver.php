<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Mode privé (pharmacien) et économiseur d'écran.
 *  - pharma_settings : une seule ligne, commune à toutes les pharmacies (clé du QR pharmacien, vidéo et délais par défaut).
 *  - pharma_kiosks : vidéo et délais propres à une pharmacie ; null = valeur commune.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharma_settings', function (Blueprint $table) {
            $table->id();
            // Contenu du QR pharmacien : le même pour toutes les pharmacies, changeable depuis le CMS.
            $table->string('private_key', 64);
            $table->string('screensaver_video')->nullable();
            $table->unsignedSmallInteger('screensaver_minutes')->default(3);
            $table->unsignedSmallInteger('home_return_minutes')->default(3);
            $table->timestamps();
        });

        DB::table('pharma_settings')->insert([
            'private_key' => Str::random(40),
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);

        Schema::table('pharma_kiosks', function (Blueprint $table) {
            $table->string('screensaver_video')->nullable()->after('logo');
            $table->unsignedSmallInteger('screensaver_minutes')->nullable()->after('screensaver_video');
            $table->unsignedSmallInteger('home_return_minutes')->nullable()->after('screensaver_minutes');
        });
    }

    public function down(): void
    {
        Schema::table('pharma_kiosks', function (Blueprint $table) {
            $table->dropColumn(['screensaver_video', 'screensaver_minutes', 'home_return_minutes']);
        });

        Schema::dropIfExists('pharma_settings');
    }
};
