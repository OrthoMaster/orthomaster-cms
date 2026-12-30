<?php

namespace App\Services\Shop;

use App\Models\Shop\ProductVariant;
use App\Models\Shop\StockMovement;
use Illuminate\Support\Facades\DB;

/**
 * Seul endroit qui change un stock : la ligne est verrouillée et chaque changement est journalisé.
 */
class StockService
{
    /**
     * Ajoute (positif) ou retire (négatif) des unités.
     *
     * @throws StockException si le stock deviendrait négatif
     */
    public function move(int $variantId, int $quantity, string $reason, ?string $note = null, ?int $userId = null, ?int $orderId = null): ProductVariant
    {
        return DB::transaction(function () use ($variantId, $quantity, $reason, $note, $userId, $orderId) {
            // Verrou : deux commandes simultanées ne peuvent pas prendre la même dernière pièce.
            $variant = ProductVariant::whereKey($variantId)->lockForUpdate()->firstOrFail();
            $after = $variant->stock + $quantity;

            if ($after < 0) {
                throw new StockException($variant);
            }

            if ($quantity !== 0) {
                $variant->forceFill(['stock' => $after])->save();

                StockMovement::create([
                    'shop_product_variant_id' => $variant->id,
                    'quantity'      => $quantity,
                    'stock_after'   => $after,
                    'reason'        => $reason,
                    'note'          => $note,
                    'user_id'       => $userId,
                    'shop_order_id' => $orderId,
                ]);
            }

            return $variant;
        });
    }
}
