@extends('shop.layouts.app')
@php use App\Support\Shop\Money; use App\Support\Shop\ShopUrl; @endphp
@section('title', 'Commande confirmée')

@section('content')
    <div class="wrap page">
        <h1>Merci, votre commande est confirmée</h1>
        <p>Commande <strong>{{ $order->number }}</strong>, {{ Money::format($order->total_ttc) }} TTC. Un e-mail de confirmation part à {{ auth()->user()->email }}.</p>
        <div class="actions"><a class="btn" href="{{ ShopUrl::to('orders.show', $order) }}">Suivre ma commande</a><a class="btn btn-second" href="{{ ShopUrl::to('catalog') }}">Continuer mes achats</a></div>
    </div>
@endsection
