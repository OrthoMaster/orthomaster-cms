@php
    use App\Support\Shop\Money;
    // DejaVu n'a pas l'espace fine insécable : elle sortirait en carré.
    $m = fn ($v) => str_replace("\u{202F}", "\u{00A0}", Money::format($v));
    $rate = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', ''), '0'), ',') . ' %';
    $to = $order->billing_address;
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->label() }}</title>
    <style>
        @page { margin: 42px 46px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; line-height: 1.5; color: #2B2620; }
        h1 { margin: 0; font-size: 21px; color: #3A2408; }
        table { width: 100%; border-collapse: collapse; }
        td, th { vertical-align: top; text-align: left; }
        .warn { margin: 0 0 22px; padding: 8px 12px; background: #FFF3E0; border-left: 4px solid #FF9600; }
        .parties { margin: 22px 0 26px; }
        .parties td { width: 50%; padding-right: 16px; }
        .parties strong { color: #3A2408; }
        .lines th { padding: 7px 6px; background: #3A2408; color: #fff; font-weight: normal; }
        .lines td { padding: 8px 6px; border-bottom: 1px solid #E9DFD1; }
        .n { text-align: right; white-space: nowrap; }
        .totals { width: 52%; margin: 18px 0 0 48%; }
        .totals td { padding: 4px 6px; }
        .totals .main td { padding-top: 8px; border-top: 2px solid #3A2408; font-size: 14px; font-weight: bold; }
        .note { margin-top: 28px; color: #6B5F50; }
    </style>
</head>
<body>
    <p class="warn"><strong>Document provisoire.</strong> Il ne remplace pas {{ $invoice->isCredit() ? 'l’avoir définitif' : 'la facture définitive' }}.</p>
    <h1>{{ $invoice->label() }}</h1>
    <p>Date : {{ $invoice->created_at->timezone('Europe/Paris')->format('d/m/Y') }}<br>
        Commande {{ $order->number }} du {{ $order->created_at->timezone('Europe/Paris')->format('d/m/Y') }}
        @if ($invoice->isCredit() && ($source = $order->invoices()->where('type', 'invoice')->value('number')))<br>Facture d’origine : {{ $source }}@endif</p>

    <table class="parties"><tr>
        <td><strong>Vendeur</strong><br>{!! $seller ? nl2br(e($seller)) : 'OrthoMaster' !!}</td>
        <td><strong>Client</strong><br>@if ($to['company']){{ $to['company'] }}<br>@endif{{ $to['name'] }}<br>{{ $to['line1'] }}<br>@if ($to['line2']){{ $to['line2'] }}<br>@endif{{ $to['postcode'] }} {{ $to['city'] }}
            @if ($to['siren'])<br>{{ strlen($to['siren']) === 14 ? 'SIRET' : 'SIREN' }} {{ $to['siren'] }}@endif
            @if ($to['vat_number'])<br>TVA {{ $to['vat_number'] }}@endif</td>
    </tr></table>

    <table class="lines">
        @if ($invoice->isCredit())
            <tr><th>Remboursement</th><th class="n">TVA</th><th class="n">Montant HT</th></tr>
            @foreach ($invoice->vat_lines as $line)
                @if ($line['base'] != 0 || $line['vat'] != 0)<tr><td>{{ $invoice->refund->reason ?: 'Commande ' . $order->number }}</td><td class="n">{{ $rate($line['rate']) }}</td><td class="n">{{ $m($line['base']) }}</td></tr>@endif
            @endforeach
        @else
            <tr><th>Désignation</th><th>Référence</th><th class="n">Qté</th><th class="n">Prix HT</th><th class="n">TVA</th><th class="n">Total HT</th></tr>
            @foreach ($order->items as $item)
                <tr><td>{{ $item->name }}</td><td>{{ $item->sku }}</td><td class="n">{{ $item->quantity }}</td><td class="n">{{ $m($item->unit_ht) }}</td><td class="n">{{ $rate($item->vat_rate) }}</td><td class="n">{{ $m($item->totalHt()) }}</td></tr>
            @endforeach
            @if ($order->discount_ht > 0)<tr><td colspan="5">Remise, code {{ $order->promo_code }}</td><td class="n">−{{ $m($order->discount_ht) }}</td></tr>@endif
            @if ($order->shipping_ht > 0)<tr><td colspan="4">Livraison</td><td class="n">{{ $rate(\App\Services\Shop\Quote::SHIPPING_VAT) }}</td><td class="n">{{ $m($order->shipping_ht) }}</td></tr>@endif
        @endif
    </table>

    <table class="totals">
        <tr><td>Total HT</td><td class="n">{{ $m($invoice->total_ht) }}</td></tr>
        @foreach ($invoice->vat_lines as $line)<tr><td>TVA {{ $rate($line['rate']) }} sur {{ $m($line['base']) }}</td><td class="n">{{ $m($line['vat']) }}</td></tr>@endforeach
        <tr class="main"><td>{{ $invoice->isCredit() ? 'Total remboursé' : 'Total TTC' }}</td><td class="n">{{ $m($invoice->total_ttc) }}</td></tr>
    </table>
    <p class="note">@if ($invoice->isCredit()) Remboursé sur la carte utilisée pour payer. @else Payée par carte bancaire le {{ $order->paid_at->timezone('Europe/Paris')->format('d/m/Y') }}. @endif</p>
</body>
</html>
