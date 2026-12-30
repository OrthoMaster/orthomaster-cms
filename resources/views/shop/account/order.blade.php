@extends('shop.layouts.app')
@php use App\Support\Shop\Money; use App\Support\Shop\ShopUrl; @endphp
@php
    $steps = ['paid' => 'Payée', 'preparing' => 'En préparation', 'shipped' => 'Expédiée', 'delivered' => 'Livrée'];
    $reached = array_search($order->status, array_keys($steps), true);
    $refunds = $order->refunds->where('status', 'done');
@endphp
@section('title', 'Commande ' . $order->number)

@section('content')
    <div class="wrap page">
        <nav class="crumbs" aria-label="Fil d’Ariane"><a href="{{ ShopUrl::to('orders') }}">Mes commandes</a></nav>
        <div class="order-head"><h1>Commande <span class="nowrap">{{ $order->number }}</span></h1><span class="status status-{{ $order->status }}">{{ $order->statusLabel() }}</span></div>
        <p class="muted">Passée le {{ $order->created_at->timezone('Europe/Paris')->format('d/m/Y à H\hi') }}</p>

        @if ($reached !== false)
            <ol class="steps">@foreach (array_values($steps) as $i => $label)<li class="{{ $i <= $reached ? 'on' : '' }}" @if ($i === $reached) aria-current="step" @endif>{{ $label }}</li>@endforeach</ol>
        @endif
        @if ($order->status === 'awaiting_payment')<div><a class="btn" href="{{ ShopUrl::to('checkout.pay', $order) }}">Payer {{ Money::format($order->total_ttc) }}</a></div>@endif

        <div class="split">
            <div class="stack">
                @if ($order->shipment)
                    <section><h2>Suivi</h2>
                        <p>{{ $order->shipment->carrier }}, expédiée le {{ $order->shipment->shipped_at->timezone('Europe/Paris')->format('d/m/Y') }}
                            @if ($order->shipment->tracking_number)<br>Numéro : {{ $order->shipment->tracking_number }}@endif
                            @if ($order->shipment->tracking_url)<br><a href="{{ $order->shipment->tracking_url }}" target="_blank" rel="noopener noreferrer">Suivre le colis</a>@endif</p>
                    </section>
                @endif
                <section><h2>Produits</h2>@include('shop.partials.order-lines')</section>
            </div>
            <aside class="summary" aria-label="Détails">
                @include('shop.partials.totals', ['items' => $order->items_ht, 'discount' => $order->discount_ht, 'shipping' => $order->shipping_ht, 'vatLines' => $order->vat_lines, 'total' => $order->total_ttc, 'promo' => $order->promo_code])
                @if ($refunds->isNotEmpty())<p>Remboursé : <strong>{{ Money::format($refunds->sum('amount_ttc')) }}</strong></p>@endif
                @if ($order->invoices->isNotEmpty())
                    <div><h3>Documents</h3>@foreach ($order->invoices as $invoice)<p><a href="{{ ShopUrl::to('invoice', $invoice) }}">{{ $invoice->label() }}</a></p>@endforeach</div>
                @endif
                <div><h3>Livraison</h3>@include('shop.partials.address', ['address' => $order->shipping_address])</div>
                <div><h3>Facturation</h3>@include('shop.partials.address', ['address' => $order->billing_address])</div>
            </aside>
        </div>
        <p class="muted">Un problème avec cette commande ? Écrivez à <a href="mailto:{{ config('shop.contact_email') }}?subject={{ rawurlencode('Commande ' . $order->number) }}">{{ config('shop.contact_email') }}</a>.</p>
    </div>
@endsection
