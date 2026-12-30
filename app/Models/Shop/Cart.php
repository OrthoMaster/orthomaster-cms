<?php

namespace App\Models\Shop;

use Illuminate\Database\Eloquent\Model;

/** Panier : un par utilisateur, donc le même sur tous ses appareils. */
class Cart extends Model
{
    protected $table = 'shop_carts';

    protected $guarded = ['id'];

    public function items()
    {
        return $this->hasMany(CartItem::class, 'shop_cart_id')->orderBy('id');
    }

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class, 'shop_promo_code_id');
    }

    /** Nombre d'articles affiché dans l'en-tête. */
    public static function countFor(int $userId): int
    {
        return (int) CartItem::whereHas('cart', fn ($q) => $q->where('user_id', $userId))->sum('quantity');
    }
}
