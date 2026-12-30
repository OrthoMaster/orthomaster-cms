<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Boutique : choix d'un produit (couleur, taille…). Une variante devient une combinaison de valeurs,
 * et une image se rattache à une valeur (« Bois ») au lieu d'une seule variante.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shop_products', function (Blueprint $table) {
            $table->json('options')->nullable()->after('body_zones'); // [{key, name, display, values: [{key, label, color}]}]
        });
        Schema::table('shop_product_variants', function (Blueprint $table) {
            $table->json('option_keys')->nullable()->after('name');   // une clé de valeur par choix, dans le même ordre
        });
        Schema::table('shop_product_images', function (Blueprint $table) {
            $table->string('option_key', 12)->nullable()->after('shop_product_variant_id');
        });

        // Les versions déjà nommées deviennent un choix « Version ».
        foreach (DB::table('shop_product_variants')->whereNotNull('name')->orderBy('position')->orderBy('id')->get()->groupBy('shop_product_id') as $productId => $variants) {
            $values = [];
            foreach ($variants as $variant) {
                $key = 'v' . $variant->id;
                $values[] = ['key' => $key, 'label' => $variant->name, 'color' => null];
                DB::table('shop_product_variants')->where('id', $variant->id)->update(['option_keys' => json_encode([$key])]);
                DB::table('shop_product_images')->where('shop_product_variant_id', $variant->id)->update(['option_key' => $key]);
            }
            DB::table('shop_products')->where('id', $productId)->update(['options' => json_encode([['key' => 'o1', 'name' => 'Version', 'display' => 'button', 'values' => $values]])]);
        }

        Schema::table('shop_product_images', function (Blueprint $table) {
            $table->dropConstrainedForeignId('shop_product_variant_id');
        });
    }

    public function down(): void
    {
        Schema::table('shop_product_images', function (Blueprint $table) {
            $table->foreignId('shop_product_variant_id')->nullable()->constrained('shop_product_variants')->nullOnDelete();
            $table->dropColumn('option_key');
        });
        Schema::table('shop_product_variants', fn (Blueprint $table) => $table->dropColumn('option_keys'));
        Schema::table('shop_products', fn (Blueprint $table) => $table->dropColumn('options'));
    }
};
