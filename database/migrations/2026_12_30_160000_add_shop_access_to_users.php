<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Accès à la boutique, accordé utilisateur par utilisateur depuis le CMS (fiche compte, carte « Shop »).
 * Les administrateurs y ont toujours accès, sans cette option (User::canAccessShop).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('shop_access_flg')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('shop_access_flg');
        });
    }
};
