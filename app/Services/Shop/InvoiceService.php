<?php

namespace App\Services\Shop;

use App\Models\Shop\Invoice;
use App\Models\Shop\Order;
use App\Models\Shop\Refund;
use App\Models\Shop\Setting;
use App\Support\Shop\Money;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

/**
 * Factures et avoirs provisoires (TMP-, TMPR-), en attendant Odoo.
 * Pour brancher Odoo : remplacer nextNumber() et envoyer le document après sa création.
 */
class InvoiceService
{
    /** Facture d'une commande payée. À appeler dans la transaction qui la marque payée. */
    public function forOrder(Order $order): Invoice
    {
        return $order->invoices()->where('type', Invoice::TYPE_INVOICE)->first() ?? Invoice::create([
            'type'          => Invoice::TYPE_INVOICE,
            'number'        => $this->nextNumber('TMP'),
            'shop_order_id' => $order->id,
            'total_ht'      => $order->total_ht,
            'vat'           => $order->vat,
            'total_ttc'     => $order->total_ttc,
            'vat_lines'     => $order->vat_lines,
        ]);
    }

    /** Avoir d'un remboursement fait. À appeler dans la transaction qui le marque fait. */
    public function forRefund(Refund $refund): Invoice
    {
        $order = $refund->order;
        $previous = $order->invoices()->where('type', Invoice::TYPE_CREDIT)->get();
        $before = $previous->sum(fn ($i) => Money::cents($i->total_ttc));

        // Différence entre deux cumuls : une commande remboursée en plusieurs fois retombe au centime près.
        $from = $this->share($order, $before);
        $lines = [];
        foreach ($this->share($order, $before + Money::cents($refund->amount_ttc)) as $i => $line) {
            $lines[] = ['rate' => $line['rate'], 'base' => ($line['base'] - $from[$i]['base']) / 100, 'vat' => ($line['vat'] - $from[$i]['vat']) / 100];
        }
        $vat = array_sum(array_map(fn ($l) => Money::cents($l['vat']), $lines));

        return Invoice::create([
            'type'           => Invoice::TYPE_CREDIT,
            'number'         => $this->nextNumber('TMPR'),
            'shop_order_id'  => $order->id,
            'shop_refund_id' => $refund->id,
            'total_ht'       => (Money::cents($refund->amount_ttc) - $vat) / 100,
            'vat'            => $vat / 100,
            'total_ttc'      => $refund->amount_ttc,
            'vat_lines'      => $lines,
        ]);
    }

    public function pdf(Invoice $invoice)
    {
        return Pdf::loadView('shop.pdf.invoice', [
            'invoice' => $invoice->load(['order.items', 'refund']),
            'order'   => $invoice->order,
            'seller'  => Setting::read('seller'),
        ])->setPaper('a4');
    }

    /** Part de chaque taux dans un montant TTC de la commande, en centimes. */
    private function share(Order $order, int $ttc): array
    {
        $total = Money::cents($order->total_ttc);
        $seen = $given = 0;

        return array_map(function ($line) use ($ttc, $total, &$seen, &$given) {
            $base = Money::cents($line['base']);
            $vat = Money::cents($line['vat']);
            $seen += $base + $vat;
            $upTo = intdiv($ttc * $seen, $total);
            $part = $upTo - $given;
            $given = $upTo;
            $partVat = $base + $vat > 0 ? (int) round($part * $vat / ($base + $vat)) : 0;

            return ['rate' => $line['rate'], 'base' => $part - $partVat, 'vat' => $partVat];
        }, $order->vat_lines);
    }

    /** Numéro suivant, sans trou ni doublon : le compteur est verrouillé jusqu'à la fin de la transaction. */
    private function nextNumber(string $prefix): string
    {
        return DB::transaction(function () use ($prefix) {
            $year = now('Europe/Paris')->year;
            $key = "counter.{$prefix}-{$year}";

            DB::table('shop_settings')->insertOrIgnore(['key' => $key, 'value' => '0', 'created_at' => now(), 'updated_at' => now()]);
            $next = (int) Setting::whereKey($key)->lockForUpdate()->value('value') + 1;
            Setting::put($key, (string) $next);

            return sprintf('%s-%d-%05d', $prefix, $year, $next);
        });
    }
}
