<?php

namespace App\Services\Shop;

use App\Support\Shop\Money;

/**
 * Totaux d'un panier, en centimes. La TVA est calculée par taux, sur la base après remise.
 */
class Quote
{
    /** TVA de la livraison. */
    public const SHIPPING_VAT = 20.0;

    public int $totalHt;
    public int $vat = 0;
    public int $total;
    /** @var array<int, array{rate: float, base: float, vat: float}> */
    public array $vatLines = [];

    /** @param array<int, array{cents: int, rate: float}> $lines montant HT et taux de chaque ligne */
    public function __construct(array $lines, public readonly int $discount, public readonly int $shipping)
    {
        $this->items = array_sum(array_column($lines, 'cents'));

        $bases = [];
        foreach ($lines as $line) {
            $key = number_format($line['rate'], 2, '.', '');
            $bases[$key] = ($bases[$key] ?? 0) + $line['cents'];
        }
        ksort($bases, SORT_NUMERIC);

        // Remise répartie au prorata des bases ; le calcul cumulé évite de perdre un centime.
        $seen = $given = 0;
        foreach ($bases as $key => $base) {
            $seen += $base;
            $upTo = $this->items > 0 ? intdiv($discount * $seen, $this->items) : 0;
            $bases[$key] = $base - ($upTo - $given);
            $given = $upTo;
        }

        if ($shipping > 0) {
            $key = number_format(self::SHIPPING_VAT, 2, '.', '');
            $bases[$key] = ($bases[$key] ?? 0) + $shipping;
        }

        foreach ($bases as $rate => $base) {
            $vat = Money::percent($base, (float) $rate);
            $this->vat += $vat;
            $this->vatLines[] = ['rate' => (float) $rate, 'base' => $base / 100, 'vat' => $vat / 100];
        }

        $this->totalHt = $this->items - $discount + $shipping;
        $this->total = $this->totalHt + $this->vat;
    }

    public int $items;
}
