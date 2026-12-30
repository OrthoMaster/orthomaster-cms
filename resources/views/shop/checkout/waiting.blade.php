@extends('shop.layouts.app')
@php use App\Support\Shop\Money; use App\Support\Shop\ShopUrl; @endphp
@section('title', 'Paiement en cours')
@section('head')<meta http-equiv="refresh" content="5">@endsection

@section('content')
    <div class="wrap page">
        <h1>Vérification du paiement</h1>
        <p role="status">Votre banque traite le paiement de la commande {{ $order->number }}. Cette page se met à jour toute seule. Ne payez pas une deuxième fois.</p>
        <p><a href="{{ ShopUrl::to('orders') }}">Voir mes commandes</a></p>
    </div>
@endsection
