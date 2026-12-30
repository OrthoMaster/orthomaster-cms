<?php

namespace App\Services\Shop;

use App\Mail\ShopOrderMail;
use App\Models\Shop\Order;
use App\Models\Shop\Refund;
use App\Models\Shop\Setting;
use App\Support\Shop\Money;
use App\Support\Shop\ShopUrl;
use Illuminate\Support\Facades\Mail;

/** E-mails de commande. Un envoi raté est signalé au journal, il ne bloque jamais la commande. */
class OrderMailer
{
    public function paid(Order $order): void
    {
        $this->toCustomer($order, "Commande {$order->number} confirmée", ['Merci pour votre commande. Nous avons bien reçu votre paiement.', 'Votre facture est disponible dans votre compte.'], true);

        if ($email = Setting::read('notify_email')) {
            $this->send($email, new ShopOrderMail("Nouvelle commande {$order->number}", $order, ['Une nouvelle commande vient d’être payée sur la boutique.'], true, 'Voir la commande dans le CMS', route('shop.admin.orders.show', $order)));
        }
    }

    public function shipped(Order $order): void
    {
        $shipment = $order->shipment;
        $lines = ["Votre commande est partie avec {$shipment->carrier}."];
        if ($shipment->tracking_number) {
            $lines[] = "Numéro de suivi : {$shipment->tracking_number}";
        }

        $this->toCustomer($order, "Commande {$order->number} expédiée", $lines);
    }

    public function refunded(Refund $refund): void
    {
        $this->toCustomer($refund->order, "Remboursement de la commande {$refund->order->number}", [
            'Nous vous avons remboursé ' . Money::format($refund->amount_ttc) . ' sur la carte utilisée pour payer.',
            'Selon votre banque, le montant apparaît sous 5 à 10 jours. L’avoir est disponible dans votre compte.',
        ]);
    }

    private function toCustomer(Order $order, string $subject, array $lines, bool $withItems = false): void
    {
        if (!$order->user) {
            return; // compte supprimé depuis
        }

        $this->send($order->user->email, new ShopOrderMail($subject, $order, $lines, $withItems, 'Voir ma commande', ShopUrl::external('orders.show', $order)));
    }

    private function send(string $email, ShopOrderMail $mail): void
    {
        try {
            Mail::to($email)->queue($mail);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
