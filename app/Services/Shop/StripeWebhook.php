<?php

namespace App\Services\Shop;

use App\Models\Shop\Order;
use Stripe\Event;

/**
 * Événements Stripe de la boutique : filet de sécurité si le client ferme la page juste après avoir payé.
 * Stripe peut répéter un événement ou les envoyer dans le désordre : chaque action supporte d'être rejouée.
 */
class StripeWebhook
{
    public function __construct(private OrderService $orders)
    {
    }

    /** Traite l'événement s'il concerne la boutique ; renvoie false sinon (cours, rendez-vous). */
    public function handle(Event $event): bool
    {
        $object = $event->data->object;
        if (($object->metadata->type ?? null) !== 'shop') {
            return false;
        }

        $intentId = $event->type === 'charge.refunded' ? $object->payment_intent : $object->id;
        $order = Order::where('stripe_payment_intent_id', $intentId)->first();

        if ($order) {
            match ($event->type) {
                'payment_intent.succeeded' => $this->orders->markPaid($order, $object),
                'payment_intent.canceled'  => $this->orders->release($order, 'Paiement annulé dans Stripe, stock rendu'),
                'charge.refunded'          => $this->orders->syncRefunds($order, (int) $object->amount_refunded),
                default                    => null,
            };
        }

        return true;
    }
}
