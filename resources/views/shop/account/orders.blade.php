@extends('shop.layouts.app')
@php use App\Support\Shop\Money; use App\Support\Shop\ShopUrl; @endphp
@section('title', 'Mes commandes')

@section('content')
    <div class="wrap page">
        <h1>Mon compte</h1>
        @include('shop.account.nav')
        @include('shop.partials.messages')
        @forelse ($orders as $order)
            <article class="order-card">
                <div class="order-head">
                    <h2><a href="{{ ShopUrl::to('orders.show', $order) }}">{{ $order->number }}</a></h2>
                    <span class="status status-{{ $order->status }}">{{ $order->statusLabel() }}</span>
                </div>
                <p class="muted">{{ $order->created_at->timezone('Europe/Paris')->format('d/m/Y') }}, {{ Money::format($order->total_ttc) }} TTC</p>
                <div class="order-photos">@foreach ($order->items->take(6) as $item)<span class="photo">@if ($image = $item->image())<img src="{{ $image->url() }}" alt="{{ $item->name }}">@endif</span>@endforeach</div>
                @if ($order->status === 'awaiting_payment')<a class="btn" href="{{ ShopUrl::to('checkout.pay', $order) }}">Payer</a>@endif
            </article>
        @empty
            <div class="empty"><p>Vous n’avez pas encore de commande.</p><a class="btn" href="{{ ShopUrl::to('catalog') }}">Voir les produits</a></div>
        @endforelse
        @if ($orders->hasPages())
            <nav class="pages" aria-label="Pages">
                @if ($orders->previousPageUrl())<a href="{{ $orders->previousPageUrl() }}">Précédente</a>@endif
                <span>Page {{ $orders->currentPage() }} sur {{ $orders->lastPage() }}</span>
                @if ($orders->nextPageUrl())<a href="{{ $orders->nextPageUrl() }}">Suivante</a>@endif
            </nav>
        @endif
    </div>
@endsection
