<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Boutique : panier, adresses, codes promo, commandes, expéditions, remboursements, factures, réglages.
 * Une commande recopie tout ce qu'elle affiche (adresses, noms, prix) : elle ne bouge plus si le catalogue change.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_settings', function (Blueprint $table) {
            $table->string('key', 60)->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('shop_promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();      // toujours en majuscules
            $table->string('type', 10);                // percent | amount (HT)
            $table->decimal('value', 10, 2);
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();       // dernier jour compris
            $table->decimal('min_ht', 10, 2)->nullable();
            $table->unsignedInteger('max_uses')->nullable();
            $table->unsignedInteger('max_uses_per_user')->nullable();
            $table->boolean('active_flg')->default(true);
            $table->timestamps();
        });

        Schema::create('shop_carts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->foreignId('shop_promo_code_id')->nullable()->constrained('shop_promo_codes')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('shop_cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_cart_id')->constrained('shop_carts')->cascadeOnDelete();
            $table->foreignId('shop_product_variant_id')->constrained('shop_product_variants')->cascadeOnDelete();
            $table->unsignedInteger('quantity');
            $table->timestamps();
            $table->unique(['shop_cart_id', 'shop_product_variant_id'], 'shop_cart_items_unique');
        });

        Schema::create('shop_addresses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('name', 120);
            $table->string('company', 120)->nullable();
            $table->string('siren', 14)->nullable();       // SIREN ou SIRET, chiffres seulement
            $table->string('vat_number', 20)->nullable();
            $table->string('line1', 150);
            $table->string('line2', 150)->nullable();
            $table->string('postcode', 5);
            $table->string('city', 100);
            $table->string('phone', 25)->nullable();
            $table->timestamps();
        });

        Schema::create('shop_orders', function (Blueprint $table) {
            $table->id();
            $table->string('number', 30)->nullable()->unique(); // CMD-2026-000001, tiré de l'id
            $table->unsignedBigInteger('user_id')->index();
            $table->string('status', 20)->index();
            $table->json('shipping_address');
            $table->json('billing_address');
            $table->decimal('items_ht', 10, 2);
            $table->decimal('discount_ht', 10, 2)->default(0);
            $table->decimal('shipping_ht', 10, 2)->default(0);
            $table->decimal('total_ht', 10, 2);
            $table->decimal('vat', 10, 2);
            $table->decimal('total_ttc', 10, 2);
            $table->json('vat_lines');                      // [{rate, base, vat}]
            $table->foreignId('shop_promo_code_id')->nullable()->constrained('shop_promo_codes')->nullOnDelete();
            $table->string('promo_code', 40)->nullable();
            $table->string('stripe_payment_intent_id', 100)->nullable()->unique();
            $table->dateTime('expires_at')->nullable();     // fin de la réservation du stock
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('shop_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_order_id')->constrained('shop_orders')->cascadeOnDelete();
            $table->foreignId('shop_product_variant_id')->nullable()->constrained('shop_product_variants')->nullOnDelete();
            $table->string('name', 240);
            $table->string('sku', 60)->nullable();
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('returned_quantity')->default(0); // déjà remis en stock
            $table->decimal('unit_ht', 10, 2);
            $table->decimal('cost_ht', 10, 2)->nullable();            // CMS seulement
            $table->decimal('vat_rate', 4, 2);
        });

        Schema::create('shop_order_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_order_id')->constrained('shop_orders')->cascadeOnDelete();
            $table->string('text', 500);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('shop_shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_order_id')->unique()->constrained('shop_orders')->cascadeOnDelete();
            $table->string('carrier', 80);
            $table->string('tracking_number', 80)->nullable();
            $table->string('tracking_url', 500)->nullable();
            $table->dateTime('shipped_at');
            $table->dateTime('delivered_at')->nullable();
            $table->timestamps();
        });

        Schema::create('shop_refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_order_id')->constrained('shop_orders')->cascadeOnDelete();
            $table->decimal('amount_ttc', 10, 2);
            $table->string('reason', 200)->nullable();
            $table->string('status', 20);                  // pending | done | failed
            $table->string('stripe_refund_id', 100)->nullable()->unique();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
        });

        Schema::create('shop_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10);                    // invoice | credit
            $table->string('number', 30)->unique();
            $table->foreignId('shop_order_id')->constrained('shop_orders')->restrictOnDelete();
            $table->foreignId('shop_refund_id')->nullable()->unique()->constrained('shop_refunds')->restrictOnDelete();
            $table->decimal('total_ht', 10, 2);
            $table->decimal('vat', 10, 2);
            $table->decimal('total_ttc', 10, 2);
            $table->json('vat_lines');
            $table->unsignedBigInteger('odoo_id')->nullable(); // plus tard
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['invoices', 'refunds', 'shipments', 'order_events', 'order_items', 'orders', 'addresses', 'cart_items', 'carts', 'promo_codes', 'settings'] as $name) {
            Schema::dropIfExists('shop_' . $name);
        }
    }
};
