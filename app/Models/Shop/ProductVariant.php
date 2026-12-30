<?php

namespace App\Models\Shop;

use App\Support\Shop\ProductOptions;
use Illuminate\Database\Eloquent\Model;

/** Version vendable d'un produit : prix, référence, stock. Le stock ne change que par StockService. */
class ProductVariant extends Model
{
    protected $table = 'shop_product_variants';

    protected $guarded = ['id', 'stock'];

    protected $casts = [
        'option_keys' => 'array',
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

    /** Choix faits, ex. [['Couleur', 'Blanc'], ['Taille', 'M']]. */
    public function chosen(): array
    {
        $options = $this->product->options ?? [];
        $labels = ProductOptions::labels($options, $this->option_keys ?? []) ?? [];

        return array_map(null, array_slice(array_column($options, 'name'), 0, count($labels)), $labels);
    }

    /** Encore vendable : version active d'un produit en ligne, dans un rayon ouvert. */
    public function isSellable(): bool
    {
        $product = $this->product;

        return $this->active_flg && $product && !$product->trashed() && $product->isOnline() && $product->category->active_flg;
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
