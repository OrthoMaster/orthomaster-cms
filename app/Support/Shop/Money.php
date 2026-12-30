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

    /** Pourcentage d'un montant en centimes, arrondi au centime le plus proche. */
    public static function percent(int $cents, float $rate): int
    {
        return intdiv($cents * (int) round($rate * 100) + 5000, 10000);
    }

    /** Prix TTC d'un montant HT, arrondi au centime. */
    public static function withVat(float|string $ht, float $rate): float
    {
        $cents = self::cents($ht);

        return ($cents + self::percent($cents, $rate)) / 100;
    }

    /** Montant tapé dans un formulaire : « 12,50 » ou « 12.50 ». */
    public static function parse(?string $amount): ?string
    {
        $amount = str_replace([' ', "\u{00A0}", "\u{202F}", ','], ['', '', '', '.'], trim((string) $amount));

        return $amount === '' ? null : $amount;
    }

    /** « 1 234,50 € », avec des espaces insécables. */
    public static function format(float|string|null $amount): string
    {
        return number_format((float) $amount, 2, ',', "\u{202F}") . "\u{00A0}€";
    }
}
