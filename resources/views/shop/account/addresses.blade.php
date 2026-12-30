@extends('shop.layouts.app')
@php use App\Support\Shop\Money; use App\Support\Shop\ShopUrl; @endphp
@section('title', 'Mes adresses')

@section('content')
    <div class="wrap page">
        <h1>Mon compte</h1>
        @include('shop.account.nav')
        @include('shop.partials.messages')
        <div class="address-grid">
            @foreach ($addresses as $address)
                <div class="order-card">
                    @include('shop.partials.address')
                    <div class="line-tools"><a href="{{ ShopUrl::to('addresses.edit', $address->id) }}">Modifier</a>
                        <form method="post" action="{{ ShopUrl::to('addresses.delete', $address->id) }}">@csrf @method('DELETE')<button class="link" type="submit" aria-label="Supprimer l’adresse de {{ $address->name }}">Supprimer</button></form></div>
                </div>
            @endforeach
        </div>
        <div><a class="btn" href="{{ ShopUrl::to('addresses.create') }}">Ajouter une adresse</a></div>
    </div>
@endsection
