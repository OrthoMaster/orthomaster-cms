<?php

namespace App\Mail;

use App\Models\Shop\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** E-mail d'une commande de la boutique. Contenu préparé par OrderMailer. */
class ShopOrderMail extends Mailable
{
    use Queueable, SerializesModels;

    /** @param array<int, string> $lines paragraphes en texte brut */
    public function __construct(
        public string $subjectLine,
        public Order $order,
        public array $lines,
        public bool $withItems,
        public string $actionText,
        public string $actionUrl,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->subjectLine);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.shop-order');
    }
}
