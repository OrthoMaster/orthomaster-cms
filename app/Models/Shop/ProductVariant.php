<?php

namespace App\Models\Shop;

use Illuminate\Database\Eloquent\Model;

/** Version vendable d'un produit : prix, référence, stock. Le stock ne change que par StockService. */
class ProductVariant extends Model
{
    protected $table = 'shop_product_variants';

    protected $guarded = ['id', 'stock'];

    protected $casts = [
        'price_ht'   => 'decimal:2',
        'cost_ht'    => 'decimal:2',
        'stock'      => 'integer',
        'active_flg' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'shop_product_id')->withTrashed();
    }

    public function movements()
    {
        return $this->hasMany(StockMovement::class, 'shop_product_variant_id')->orderByDesc('id');
    }

    /** Nom complet, ex. « Présentoir de comptoir, Bois ». */
    public function fullName(): string
    {
        return $this->product->name . ($this->name ? ', ' . $this->name : '');
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    public function isLow(): bool
    {
        return $this->stock <= $this->stock_alert;
    }
}
