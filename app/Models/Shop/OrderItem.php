<?php

namespace App\Models\Shop;

use App\Support\Shop\Money;
use Illuminate\Database\Eloquent\Model;

/** Ligne de commande : nom et prix du jour de l'achat. */
class OrderItem extends Model
{
    public $timestamps = false;

    protected $table = 'shop_order_items';

    protected $guarded = ['id'];

    protected $casts = ['vat_rate' => 'float'];

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'shop_product_variant_id');
    }

    public function totalHt(): float
    {
        return Money::cents($this->unit_ht) * $this->quantity / 100;
    }

    public function image(): ?ProductImage
    {
        return $this->variant?->product?->mainImage($this->variant);
    }
}
