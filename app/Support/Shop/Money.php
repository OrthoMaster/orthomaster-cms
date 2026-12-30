<?php

namespace App\Support\Shop;

/**
 * Montants de la boutique. Calculs en centimes entiers : jamais d'addition de flottants.
 */
class Money
{
    public static function cents(float|string|null $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    /** Prix TTC d'un montant HT, arrondi au centime. */
    public static function withVat(float|string $ht, float $rate): float
    {
        return round(self::cents($ht) * (100 + $rate) / 100) / 100;
    }

    /** « 1 234,50 € », avec des espaces insécables. */
    public static function format(float|string|null $amount): string
    {
        return number_format((float) $amount, 2, ',', "\u{202F}") . "\u{00A0}€";
    }
}
