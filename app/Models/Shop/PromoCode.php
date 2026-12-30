<?php

namespace App\Models\Shop;

use App\Support\Shop\Money;
use Illuminate\Database\Eloquent\Model;

/** Code promo. La remise porte sur les produits, jamais sur la livraison. */
class PromoCode extends Model
{
    const TYPE_PERCENT = 'percent';
    const TYPE_AMOUNT = 'amount';

    protected $table = 'shop_promo_codes';

    protected $guarded = ['id'];

    protected $casts = [
        'starts_on'  => 'date',
        'ends_on'    => 'date',
        'active_flg' => 'boolean',
    ];

    public static function normalize(string $code): string
    {
        return mb_strtoupper(preg_replace('/\s+/', '', $code));
    }

    /** Commandes qui comptent comme une utilisation : tout sauf les annulées. */
    public function uses()
    {
        return $this->hasMany(Order::class, 'shop_promo_code_id')->where('status', '!=', Order::STATUS_CANCELLED);
    }

    /** Pourquoi ce code ne s'applique pas à ce client et ce montant ; null s'il s'applique. */
    public function refusal(int $userId, int $itemsCents): ?string
    {
        $today = now('Europe/Paris')->toDateString();

        return match (true) {
            !$this->active_flg                                             => 'Ce code n’est pas valable.',
            $this->starts_on && $today < $this->starts_on->toDateString()  => 'Ce code n’est pas encore valable.',
            $this->ends_on && $today > $this->ends_on->toDateString()      => 'Ce code a expiré.',
            $this->max_uses !== null && $this->uses()->count() >= $this->max_uses => 'Ce code a déjà été utilisé le nombre de fois prévu.',
            $this->max_uses_per_user !== null && $this->uses()->where('user_id', $userId)->count() >= $this->max_uses_per_user => 'Vous avez déjà utilisé ce code.',
            $this->min_ht !== null && $itemsCents < Money::cents($this->min_ht) => 'Ce code s’applique à partir de ' . Money::format($this->min_ht) . ' HT de produits.',
            default => null,
        };
    }

    public function discountCents(int $itemsCents): int
    {
        return $this->type === self::TYPE_PERCENT
            ? Money::percent($itemsCents, (float) $this->value)
            : min($itemsCents, Money::cents($this->value));
    }

    public function label(): string
    {
        return $this->type === self::TYPE_PERCENT
            ? '−' . rtrim(rtrim(number_format((float) $this->value, 2, ',', ''), '0'), ',') . ' %'
            : '−' . Money::format($this->value) . ' HT';
    }
}
