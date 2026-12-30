<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Boutique : rayons, produits, variantes (prix et stock), images, mouvements de stock.
 * Un produit a toujours au moins une variante : c'est elle qui porte le prix et le stock.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('slug', 100)->unique();
            $table->string('image')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('active_flg')->default(true);
            $table->timestamps();
        });

        Schema::create('shop_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_category_id')->constrained('shop_categories')->restrictOnDelete();
            $table->string('name', 150);
            $table->string('slug', 170)->unique();
            $table->string('summary', 300)->nullable();
            $table->text('description')->nullable();
            $table->json('box_items')->nullable();   // « Dans la boîte » : liste de textes
            $table->json('specs')->nullable();       // [{name, value}]
            $table->json('body_zones')->nullable();  // clés de Product::BODY_ZONES
            $table->decimal('vat_rate', 4, 2)->default(20);
            $table->string('status', 20)->default('draft'); // draft | online
            $table->boolean('featured_flg')->default(false);
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'shop_category_id']);
        });

        Schema::create('shop_product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_product_id')->constrained('shop_products')->cascadeOnDelete();
            $table->string('name', 80)->nullable(); // vide si le produit n'a qu'une version
            $table->string('sku', 60)->nullable()->unique();
            $table->decimal('price_ht', 10, 2);
            $table->decimal('cost_ht', 10, 2)->nullable(); // visible dans le CMS seulement
            $table->integer('stock')->default(0);
            $table->unsignedInteger('stock_alert')->default(3);
            $table->unsignedInteger('position')->default(0);
            $table->boolean('active_flg')->default(true);
            $table->timestamps();
        });

        Schema::create('shop_product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_product_id')->constrained('shop_products')->cascadeOnDelete();
            $table->foreignId('shop_product_variant_id')->nullable()->constrained('shop_product_variants')->nullOnDelete();
            $table->string('path');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        // Journal : on n'y modifie rien, on ajoute.
        Schema::create('shop_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_product_variant_id')->constrained('shop_product_variants')->cascadeOnDelete();
            $table->integer('quantity');    // signé
            $table->integer('stock_after');
            $table->string('reason', 20);   // StockMovement::REASONS
            $table->string('note', 200)->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('shop_order_id')->nullable()->index();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        foreach (['shop_stock_movements', 'shop_product_images', 'shop_product_variants', 'shop_products', 'shop_categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
