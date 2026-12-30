<?php

namespace App\Models\Shop;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** Rayon de la boutique. */
class Category extends Model
{
    protected $table = 'shop_categories';

    protected $guarded = ['id'];

    protected $casts = ['active_flg' => 'boolean'];

    public function products()
    {
        return $this->hasMany(Product::class, 'shop_category_id');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('name');
    }

    /** Rayons affichés aux clients : actifs et contenant au moins un produit en ligne. */
    public static function forShop()
    {
        return self::where('active_flg', true)
            ->whereHas('products', fn ($q) => $q->online())
            ->ordered()
            ->get();
    }

    public function imageUrl(): ?string
    {
        return ProductImage::urlFor($this->image);
    }
}
