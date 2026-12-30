<?php

namespace App\Services\Shop;

use App\Models\Shop\ProductVariant;

/** Quantité demandée supérieure au stock. */
class StockException extends \RuntimeException
{
    public function __construct(public readonly ProductVariant $variant)
    {
        parent::__construct("Stock insuffisant : il reste {$variant->stock} unité(s).");
    }
}
