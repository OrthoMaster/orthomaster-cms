<?php

namespace App\Services\Shop;

use App\Models\Shop\Cart;
use App\Models\Shop\CartItem;
use App\Models\Shop\ProductVariant;
use App\Models\Shop\PromoCode;
use App\Models\Shop\Setting;
use App\Support\Shop\Money;

/** Panier d'un utilisateur. Les prix sont toujours ceux du catalogue au moment de l'affichage. */
class CartService
{
    public function for(int $userId): Cart
    {
        return Cart::firstOrCreate(['user_id' => $userId])
            ->load(['items.variant.product.category', 'items.variant.product.images', 'promoCode']);
    }

    /** Ajoute au panier, sans dépasser le stock. Renvoie la quantité réellement ajoutée. */
    public function add(int $userId, ProductVariant $variant, int $quantity): int
    {
        if (!$variant->isSellable() || !$variant->inStock()) {
            throw new OrderException('Ce produit n’est pas disponible.');
        }

        $item = CartItem::firstOrNew(['shop_cart_id' => $this->for($userId)->id, 'shop_product_variant_id' => $variant->id], ['quantity' => 0]);
        $before = $item->quantity;
        $item->quantity = max($before, $this->allowed($variant, $before + $quantity));
        $item->save();

        return $item->quantity - $before;
    }

    /** Change une quantité ; 0 retire la ligne. */
    public function setQuantity(CartItem $item, int $quantity): void
    {
        if ($quantity < 1) {
            $item->delete();

            return;
        }

        $item->update(['quantity' => max(1, $this->allowed($item->variant, $quantity))]);
    }

    public function applyPromo(int $userId, string $code): void
    {
        $cart = $this->for($userId);
        $promo = PromoCode::where('code', PromoCode::normalize($code))->first();

        // Même message pour un code inconnu et un code désactivé.
        if (!$promo) {
            throw new OrderException('Ce code n’est pas valable.');
        }
        if ($refusal = $promo->refusal($userId, $this->itemsCents($cart))) {
            throw new OrderException($refusal);
        }

        $cart->promoCode()->associate($promo)->save();
    }

    /** Pourquoi le code gardé par le panier ne s'applique plus ; null s'il s'applique ou s'il n'y en a pas. */
    public function promoRefusal(Cart $cart): ?string
    {
        return $cart->promoCode?->refusal($cart->user_id, $this->itemsCents($cart));
    }

    public function quote(Cart $cart): Quote
    {
        $items = $this->itemsCents($cart);
        $discount = $cart->promoCode && !$this->promoRefusal($cart) ? $cart->promoCode->discountCents($items) : 0;

        $free = Setting::read('free_shipping_from');
        $shipping = $free !== null && $items - $discount >= Money::cents($free) ? 0 : Money::cents(Setting::read('shipping_ht'));

        return new Quote(
            $cart->items->map(fn ($i) => ['cents' => Money::cents($i->variant->price_ht) * $i->quantity, 'rate' => $i->variant->product->vat_rate])->all(),
            $discount,
            $cart->items->isEmpty() ? 0 : $shipping,
        );
    }

    private function itemsCents(Cart $cart): int
    {
        return $cart->items->sum(fn ($i) => Money::cents($i->variant->price_ht) * $i->quantity);
    }

    private function allowed(ProductVariant $variant, int $quantity): int
    {
        return min($quantity, $variant->stock, CartItem::MAX_QUANTITY);
    }
}
