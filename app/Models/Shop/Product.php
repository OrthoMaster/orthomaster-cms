<?php

namespace App\Models\Shop;

use App\Support\Shop\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/** Produit de la boutique. Le prix et le stock sont sur ses variantes. */
class Product extends Model
{
    use SoftDeletes;

    const STATUS_DRAFT = 'draft';
    const STATUS_ONLINE = 'online';

    const BODY_ZONES = [
        'rachis'   => 'Rachis',
        'epaule'   => 'Épaule',
        'coude'    => 'Coude',
        'main'     => 'Main et poignet',
        'hanche'   => 'Hanche',
        'genou'    => 'Genou',
        'cheville' => 'Cheville',
        'pied'     => 'Pied',
    ];

    protected $table = 'shop_products';

    protected $guarded = ['id'];

    protected $casts = [
        'box_items'    => 'array',
        'specs'        => 'array',
        'body_zones'   => 'array',
        'vat_rate'     => 'float',
        'featured_flg' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'shop_category_id');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class, 'shop_product_id')->orderBy('position')->orderBy('id');
    }

    public function activeVariants()
    {
        return $this->variants()->where('active_flg', true);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'shop_product_id')->orderBy('position')->orderBy('id');
    }

    /** Visible par les clients : en ligne, avec au moins une variante active. */
    public function scopeOnline(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ONLINE)
            ->whereHas('variants', fn ($q) => $q->where('active_flg', true));
    }

    public function isOnline(): bool
    {
        return $this->status === self::STATUS_ONLINE;
    }

    /** Image de la variante si elle en a une, sinon la première du produit. */
    public function mainImage(?ProductVariant $variant = null): ?ProductImage
    {
        return ($variant ? $this->images->firstWhere('shop_product_variant_id', $variant->id) : null)
            ?? $this->images->first();
    }

    /** Variante la moins chère parmi les actives, en préférant celles en stock. */
    public function displayVariant(): ?ProductVariant
    {
        return $this->activeVariants
            ->sortBy(fn ($v) => [$v->stock > 0 ? 0 : 1, (float) $v->price_ht, $v->position])
            ->first();
    }

    public function hasSeveralPrices(): bool
    {
        return $this->activeVariants->pluck('price_ht')->unique()->count() > 1;
    }

    public function priceTtc(float|string $priceHt): float
    {
        return Money::withVat($priceHt, $this->vat_rate);
    }

    /** Adresse lisible, unique, y compris parmi les produits supprimés. */
    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::limit(Str::slug($name) ?: 'produit', 150, '');
        $slug = $base;

        for ($i = 2; self::withTrashed()->where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists(); $i++) {
            $slug = $base . '-' . $i;
        }

        return $slug;
    }
}
