<?php

namespace App\Models\Shop;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    const MAX_QUANTITY = 99;

    protected $table = 'shop_cart_items';

    protected $guarded = ['id'];

    public function cart()
    {
        return $this->belongsTo(Cart::class, 'shop_cart_id');
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'shop_product_variant_id');
    }

    /** Ce qui empêche de commander cette ligne ; null si tout va bien. */
    public function problem(): ?string
    {
        return match (true) {
            !$this->variant->isSellable()             => 'Ce produit n’est plus vendu.',
            $this->variant->stock < 1                 => 'Rupture de stock.',
            $this->variant->stock < $this->quantity   => "Il n’en reste que {$this->variant->stock}.",
            default                                   => null,
        };
    }
}
