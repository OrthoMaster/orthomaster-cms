<?php

namespace App\Services\Shop;

use App\Models\Shop\Order;
use App\Models\Shop\Refund;
use App\Support\Shop\Money;
use Stripe\Exception\InvalidRequestException;
use Stripe\PaymentIntent;
use Stripe\Refund as StripeRefund;
use Stripe\Stripe;

/**
 * Stripe pour la boutique : carte seulement. Les erreurs Stripe remontent (ApiErrorException).
 * Les clés d'idempotence empêchent un double débit ou un double remboursement si un appel est répété.
 */
class PaymentGateway
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function create(Order $order): PaymentIntent
    {
        return PaymentIntent::create([
            'amount'               => Money::cents($order->total_ttc),
            'currency'             => 'eur',
            'description'          => $order->number,
            'payment_method_types' => ['card'],
            // « type » : le webhook reconnaît la boutique parmi les cours et les rendez-vous.
            'metadata'             => ['type' => 'shop', 'shop_order_id' => $order->id, 'user_id' => $order->user_id],
        ], ['idempotency_key' => $this->key('order', $order)]);
    }

    public function retrieve(string $id): PaymentIntent
    {
        return PaymentIntent::retrieve($id);
    }

    /** Annule le paiement. S'il n'est plus annulable (déjà payé), renvoie son état réel. */
    public function cancel(string $id): PaymentIntent
    {
        try {
            return $this->retrieve($id)->cancel();
        } catch (InvalidRequestException) {
            return $this->retrieve($id);
        }
    }

    public function refund(Refund $refund): StripeRefund
    {
        return StripeRefund::create([
            'payment_intent' => $refund->order->stripe_payment_intent_id,
            'amount'         => Money::cents($refund->amount_ttc),
            'metadata'       => ['type' => 'shop', 'shop_refund_id' => $refund->id],
        ], ['idempotency_key' => $this->key('refund', $refund)]);
    }

    /** La date évite qu'une base locale recréée retombe sur la clé d'une ancienne commande de même id. */
    private function key(string $kind, $model): string
    {
        return "shop-{$kind}-{$model->id}-{$model->created_at->timestamp}";
    }
}
