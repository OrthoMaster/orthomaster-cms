<?php

namespace App\Services\Shop;

use App\Models\Shop\Cart;
use App\Models\Shop\CartItem;
use App\Models\Shop\Order;
use App\Models\Shop\OrderItem;
use App\Models\Shop\PromoCode;
use App\Models\Shop\Refund;
use App\Models\Shop\Shipment;
use App\Support\Shop\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\ApiConnectionException;
use Stripe\Exception\ApiErrorException;
use Stripe\PaymentIntent;

/**
 * Vie d'une commande : seul endroit qui change son statut.
 *
 * Le stock est retiré dès la création de la commande et rendu si elle n'est pas payée à temps.
 * Stripe fait foi : une commande n'est abandonnée qu'une fois son paiement annulé chez Stripe,
 * pour ne jamais encaisser une commande dont le stock a été rendu.
 */
class OrderService
{
    public const HOLD_MINUTES = 30;

    /** Montant minimum accepté par Stripe, en centimes. */
    public const MIN_TOTAL = 50;

    public function __construct(
        private CartService $carts,
        private StockService $stock,
        private PaymentGateway $gateway,
        private InvoiceService $invoices,
        private OrderMailer $mailer,
    ) {
    }

    /* ===================== ACHAT ===================== */

    /** Crée la commande depuis le panier et réserve le stock. */
    public function place(int $userId, array $shipping, array $billing): Order
    {
        return DB::transaction(function () use ($userId, $shipping, $billing) {
            // Verrou : un double clic ne crée pas deux commandes en même temps.
            Cart::where('user_id', $userId)->lockForUpdate()->first();
            $cart = $this->carts->for($userId);

            if ($cart->items->isEmpty()) {
                throw new OrderException('Votre panier est vide.');
            }
            if ($cart->promoCode) {
                // Verrou : deux clients ne prennent pas la dernière utilisation du même code.
                PromoCode::whereKey($cart->promoCode->id)->lockForUpdate()->first();
                if ($refusal = $this->carts->promoRefusal($cart)) {
                    throw new OrderException($refusal . ' Retirez-le du panier pour continuer.');
                }
            }

            $quote = $this->carts->quote($cart);
            if ($quote->total < self::MIN_TOTAL) {
                throw new OrderException('Le montant à payer doit être d’au moins ' . Money::format(self::MIN_TOTAL / 100) . '.');
            }

            $order = Order::create([
                'user_id'            => $userId,
                'status'             => Order::STATUS_AWAITING_PAYMENT,
                'shipping_address'   => $shipping,
                'billing_address'    => $billing,
                'items_ht'           => $quote->items / 100,
                'discount_ht'        => $quote->discount / 100,
                'shipping_ht'        => $quote->shipping / 100,
                'total_ht'           => $quote->totalHt / 100,
                'vat'                => $quote->vat / 100,
                'total_ttc'          => $quote->total / 100,
                'vat_lines'          => $quote->vatLines,
                'shop_promo_code_id' => $cart->promoCode?->id,
                'promo_code'         => $cart->promoCode?->code,
                'expires_at'         => now()->addMinutes(self::HOLD_MINUTES),
            ]);
            $order->update(['number' => sprintf('CMD-%d-%06d', now('Europe/Paris')->year, $order->id)]);

            // Toujours dans le même ordre : deux commandes croisées ne se bloquent pas.
            foreach ($cart->items->sortBy('shop_product_variant_id') as $item) {
                if ($problem = $item->problem()) {
                    throw new OrderException($item->variant->fullName() . ' : ' . lcfirst($problem));
                }
                try {
                    $this->stock->move($item->shop_product_variant_id, -$item->quantity, 'sale', $order->number, $userId, $order->id);
                } catch (StockException $e) {
                    throw new OrderException($item->variant->fullName() . ' : il n’en reste que ' . $e->variant->stock . '.');
                }

                $order->items()->create([
                    'shop_product_variant_id' => $item->shop_product_variant_id,
                    'name'     => $item->variant->fullName(),
                    'sku'      => $item->variant->sku,
                    'quantity' => $item->quantity,
                    'unit_ht'  => $item->variant->price_ht,
                    'cost_ht'  => $item->variant->cost_ht,
                    'vat_rate' => $item->variant->product->vat_rate,
                ]);
            }

            $order->log('Commande créée, stock réservé', $userId);

            return $order;
        });
    }

    /** Paiement Stripe de la commande, créé au premier passage puis réutilisé. */
    public function payment(Order $order): PaymentIntent
    {
        if ($order->stripe_payment_intent_id) {
            return $this->gateway->retrieve($order->stripe_payment_intent_id);
        }

        $intent = $this->gateway->create($order);
        $saved = Order::whereKey($order->id)->where('status', Order::STATUS_AWAITING_PAYMENT)->update(['stripe_payment_intent_id' => $intent->id]);

        // Commande abandonnée entre-temps : ce paiement ne doit plus pouvoir aboutir.
        if (!$saved) {
            $this->gateway->cancel($intent->id);
            throw new OrderException('Cette commande n’est plus à payer.');
        }
        $order->stripe_payment_intent_id = $intent->id;

        return $intent;
    }

    /** Demande à Stripe où en est le paiement et met la commande à jour. */
    public function refreshPayment(Order $order): ?PaymentIntent
    {
        if ($order->status !== Order::STATUS_AWAITING_PAYMENT || !$order->stripe_payment_intent_id) {
            return null;
        }

        $intent = $this->gateway->retrieve($order->stripe_payment_intent_id);
        if ($intent->status === 'succeeded') {
            $this->markPaid($order, $intent);
        }

        return $intent;
    }

    /** Paiement reçu. Sans effet si la commande est déjà payée (retour du client et webhook arrivent tous les deux). */
    public function markPaid(Order $order, $intent): void
    {
        $paid = DB::transaction(function () use ($order, $intent) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();

            if ($locked->isPaid()) {
                return false;
            }
            if ($locked->status !== Order::STATUS_AWAITING_PAYMENT || $intent->currency !== 'eur' || (int) $intent->amount_received !== Money::cents($locked->total_ttc)) {
                Log::critical("Boutique : paiement {$intent->id} reçu mais non rattaché à {$locked->number}, à vérifier à la main");
                $locked->log("Paiement {$intent->id} reçu alors que la commande ne l’attendait plus, ou montant différent : à vérifier dans Stripe");

                return false;
            }

            $locked->update(['status' => Order::STATUS_PAID, 'paid_at' => now(), 'expires_at' => null]);
            $locked->log('Paiement reçu');
            $this->invoices->forOrder($locked);
            $this->takeOutOfCart($locked);

            return true;
        });

        $order->refresh();
        if ($paid) {
            $this->mailer->paid($order);
        }
    }

    /** Abandonne une commande non payée et rend le stock. Si elle vient d'être payée, elle est enregistrée comme payée. */
    public function abandon(Order $order, string $reason, ?int $userId = null): void
    {
        if ($order->status !== Order::STATUS_AWAITING_PAYMENT) {
            return;
        }

        if ($order->stripe_payment_intent_id) {
            $intent = $this->gateway->cancel($order->stripe_payment_intent_id);
            if ($intent->status === 'succeeded') {
                $this->markPaid($order, $intent);

                return;
            }
            if ($intent->status !== 'canceled') {
                throw new OrderException('Le paiement est en cours de traitement. Réessayez dans quelques minutes.');
            }
        }

        $this->release($order, $reason, $userId);
    }

    /** Paiement déjà annulé chez Stripe : rend le stock. */
    public function release(Order $order, string $reason, ?int $userId = null): void
    {
        DB::transaction(function () use ($order, $reason, $userId) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();
            if ($locked->status !== Order::STATUS_AWAITING_PAYMENT) {
                return;
            }

            $locked->update(['status' => Order::STATUS_CANCELLED, 'expires_at' => null]);
            $this->restock($locked, 'release', $userId);
            $locked->log($reason, $userId);
        });
        $order->refresh();
    }

    /** Rend le stock des commandes non payées à temps. Une erreur Stripe sur l'une n'arrête pas les autres. */
    public function expireOverdue(): int
    {
        $count = 0;
        foreach (Order::where('status', Order::STATUS_AWAITING_PAYMENT)->where('expires_at', '<', now())->orderBy('id')->get() as $order) {
            try {
                $this->abandon($order, 'Non payée à temps, stock rendu');
                $count++;
            } catch (ApiErrorException | OrderException $e) {
                Log::warning("Boutique : {$order->number} non expirée ({$e->getMessage()})");
            }
        }

        return $count;
    }

    /* ===================== TRAITEMENT (CMS) ===================== */

    public function prepare(Order $order, int $userId): void
    {
        $this->move($order, [Order::STATUS_PAID], Order::STATUS_PREPARING, 'En préparation', $userId);
    }

    public function ship(Order $order, array $shipment, int $userId): void
    {
        $this->move($order, [Order::STATUS_PAID, Order::STATUS_PREPARING], Order::STATUS_SHIPPED, 'Expédiée par ' . $shipment['carrier'], $userId, function ($locked) use ($shipment) {
            Shipment::create($shipment + ['shop_order_id' => $locked->id, 'shipped_at' => now()]);
        });
        $this->mailer->shipped($order);
    }

    public function deliver(Order $order, int $userId): void
    {
        $this->move($order, [Order::STATUS_SHIPPED], Order::STATUS_DELIVERED, 'Livrée', $userId, fn ($locked) => $locked->shipment->update(['delivered_at' => now()]));
    }

    /** Annule une commande payée mais pas encore expédiée : rembourse tout et rend le stock. */
    public function cancelPaid(Order $order, ?string $reason, int $userId): void
    {
        if (!in_array($order->status, [Order::STATUS_PAID, Order::STATUS_PREPARING], true)) {
            throw new OrderException('Cette commande ne peut plus être annulée. Utilisez un remboursement.');
        }

        if ($order->refundableCents() > 0) {
            $this->refund($order, $order->refundableCents(), $reason, [], $userId);
        }
        $this->move($order, [Order::STATUS_PAID, Order::STATUS_PREPARING], Order::STATUS_CANCELLED, 'Commande annulée', $userId, fn ($locked) => $this->restock($locked, 'release', $userId));
    }

    /**
     * Rembourse une partie ou la totalité, et remet éventuellement des articles en stock.
     *
     * @param array<int, int> $returns id de ligne => quantité remise en stock
     */
    public function refund(Order $order, int $cents, ?string $reason, array $returns, int $userId): Refund
    {
        $refund = DB::transaction(function () use ($order, $cents, $reason, $returns, $userId) {
            // Verrou : deux remboursements simultanés ne dépassent pas le montant payé.
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();
            if ($cents < 1 || $cents > $locked->refundableCents()) {
                throw new OrderException('Le montant doit être compris entre 0,01 € et ' . Money::format($locked->refundableCents() / 100) . '.');
            }
            foreach ($returns as $itemId => $quantity) {
                $item = $locked->items()->find($itemId);
                if (!$item || $quantity < 0 || $quantity > $item->quantity - $item->returned_quantity) {
                    throw new OrderException('La quantité remise en stock dépasse la quantité vendue.');
                }
            }

            return Refund::create(['shop_order_id' => $locked->id, 'amount_ttc' => $cents / 100, 'reason' => $reason, 'status' => Refund::STATUS_PENDING, 'user_id' => $userId]);
        });

        try {
            $stripe = $this->gateway->refund($refund);
        } catch (ApiErrorException $e) {
            report($e);
            if ($this->isUnclear($e)) {
                // Le remboursement est peut-être parti. Il reste « en cours », le webhook ou « Réessayer » tranchera.
                throw new OrderException('Stripe ne répond pas. Le remboursement reste « En cours » : réessayez-le depuis la commande.');
            }
            $refund->update(['status' => Refund::STATUS_FAILED]);
            $order->log('Remboursement de ' . Money::format($cents / 100) . ' refusé par Stripe', $userId);
            throw new OrderException('Stripe a refusé le remboursement. Rien n’a été remboursé.');
        }

        $this->finishRefund($refund, $stripe->id);

        DB::transaction(function () use ($order, $returns, $userId) {
            foreach (array_filter($returns) as $itemId => $quantity) {
                $item = $order->items()->lockForUpdate()->find($itemId);
                $this->giveBack($item, $quantity, 'return', $order, $userId);
            }
        });

        return $refund;
    }

    /** Relance un remboursement resté « en cours ». La clé d'idempotence évite de rembourser deux fois. */
    public function retryRefund(Refund $refund): void
    {
        if ($refund->status !== Refund::STATUS_PENDING) {
            return;
        }

        try {
            $this->finishRefund($refund, $this->gateway->refund($refund)->id);
        } catch (ApiErrorException $e) {
            report($e);
            throw new OrderException($this->isUnclear($e)
                ? 'Stripe ne répond pas. Réessayez plus tard.'
                : 'Stripe a refusé. Vérifiez ce paiement dans le tableau de bord Stripe.');
        }
    }

    /** Erreur qui ne dit pas si l'action a eu lieu : réseau coupé ou panne chez Stripe. */
    private function isUnclear(ApiErrorException $e): bool
    {
        return $e instanceof ApiConnectionException || (int) $e->getHttpStatus() >= 500;
    }

    /** Total remboursé annoncé par Stripe : termine les remboursements en cours, ajoute ceux faits dans son tableau de bord. */
    public function syncRefunds(Order $order, int $stripeCents): void
    {
        if (!$order->isPaid() || $stripeCents < $order->refundedCents()) {
            return;
        }

        foreach ($order->refunds()->where('status', Refund::STATUS_PENDING)->get() as $refund) {
            $this->finishRefund($refund);
        }

        $refund = DB::transaction(function () use ($order, $stripeCents) {
            $missing = $stripeCents - Order::whereKey($order->id)->lockForUpdate()->first()->refundedCents();

            return $missing > 0
                ? Refund::create(['shop_order_id' => $order->id, 'amount_ttc' => $missing / 100, 'reason' => 'Fait dans Stripe', 'status' => Refund::STATUS_PENDING])
                : null;
        });
        if ($refund) {
            $this->finishRefund($refund);
        }
    }

    /* ===================== INTERNE ===================== */

    /** Remboursement confirmé : avoir, historique, e-mail. Sans effet s'il est déjà terminé. */
    private function finishRefund(Refund $refund, ?string $stripeId = null): void
    {
        $done = DB::transaction(function () use ($refund, $stripeId) {
            // La commande d'abord : les avoirs d'une même commande se calculent l'un après l'autre.
            Order::whereKey($refund->shop_order_id)->lockForUpdate()->first();
            $locked = Refund::whereKey($refund->id)->lockForUpdate()->first();
            if ($stripeId) {
                $locked->update(['stripe_refund_id' => $stripeId]);
            }
            if ($locked->status === Refund::STATUS_DONE) {
                return false;
            }

            $locked->update(['status' => Refund::STATUS_DONE]);
            $this->invoices->forRefund($locked);
            $locked->order->log('Remboursement de ' . Money::format($locked->amount_ttc) . ($locked->reason ? ' : ' . $locked->reason : ''), $locked->user_id);

            return true;
        });

        $refund->refresh();
        if ($done) {
            $this->mailer->refunded($refund);
        }
    }

    private function move(Order $order, array $from, string $to, string $event, int $userId, ?callable $also = null): void
    {
        DB::transaction(function () use ($order, $from, $to, $event, $userId, $also) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();
            if (!in_array($locked->status, $from, true)) {
                throw new OrderException('Cette commande est maintenant « ' . $locked->statusLabel() . ' ». Rechargez la page.');
            }

            $locked->update(['status' => $to]);
            if ($also) {
                $also($locked);
            }
            $locked->log($event, $userId);
        });
        $order->refresh();
    }

    /** Remet en stock tout ce qui ne l'a pas encore été. */
    private function restock(Order $order, string $reason, ?int $userId): void
    {
        foreach ($order->items()->lockForUpdate()->get()->sortBy('shop_product_variant_id') as $item) {
            $this->giveBack($item, $item->quantity - $item->returned_quantity, $reason, $order, $userId);
        }
    }

    private function giveBack(OrderItem $item, int $quantity, string $reason, Order $order, ?int $userId): void
    {
        if ($quantity < 1) {
            return;
        }

        $item->increment('returned_quantity', $quantity);
        if ($item->shop_product_variant_id) {
            $this->stock->move($item->shop_product_variant_id, $quantity, $reason, $order->number, $userId, $order->id);
        }
    }

    /** Retire du panier ce qui vient d'être payé ; garde ce qui a été ajouté depuis. */
    private function takeOutOfCart(Order $order): void
    {
        $cart = Cart::where('user_id', $order->user_id)->first();
        if (!$cart) {
            return;
        }

        foreach ($order->items as $line) {
            $item = CartItem::where('shop_cart_id', $cart->id)->where('shop_product_variant_id', $line->shop_product_variant_id)->first();
            if ($item) {
                $item->quantity > $line->quantity ? $item->decrement('quantity', $line->quantity) : $item->delete();
            }
        }
        $cart->update(['shop_promo_code_id' => null]);
    }
}
