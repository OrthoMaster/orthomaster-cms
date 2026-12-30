<?php

namespace App\Console\Commands;

use App\Services\Shop\OrderService;
use Illuminate\Console\Command;

/** php artisan shop:expire-orders : annule les commandes non payées à temps et rend leur stock. */
class ShopExpireOrders extends Command
{
    protected $signature = 'shop:expire-orders';

    protected $description = 'Boutique : rend le stock des commandes non payées à temps';

    public function handle(OrderService $orders): int
    {
        $this->info($orders->expireOverdue() . ' commande(s) traitée(s).');

        return self::SUCCESS;
    }
}
