{{-- Pages de la boutique, utilisateur connecté --}}
@extends('shop.layouts.base')
@php
    use App\Support\Shop\ShopUrl;
    $cartCount = \App\Models\Shop\Cart::countFor(auth()->id());
@endphp

@section('body-class', 'has-tabs')

@section('body')
    <a class="skip" href="#contenu">Aller au contenu</a>

    <header class="top">
        <div class="wrap">
            <a class="logo" href="{{ ShopUrl::to('home') }}">
                <img src="{{ ShopUrl::asset('logo-brun.png') }}" alt="">OrthoMaster Shop
            </a>
            <form class="search" method="get" action="{{ ShopUrl::to('catalog') }}" role="search">
                <label class="sr" for="q">Rechercher un produit</label>
                <input id="q" name="q" type="search" maxlength="100" placeholder="Rechercher un produit" value="{{ is_string(request('q')) ? request('q') : '' }}">
                <button type="submit" aria-label="Lancer la recherche">@include('shop.partials.icon', ['name' => 'search'])</button>
            </form>
            <div class="top-links">
                <a href="{{ ShopUrl::to('orders') }}">@include('shop.partials.icon', ['name' => 'user'])Mon compte</a>
                <a href="{{ ShopUrl::to('cart') }}">@include('shop.partials.icon', ['name' => 'cart'])Panier @if ($cartCount)<b class="badge">{{ $cartCount }}</b>@endif</a>
            </div>
        </div>
        @if (($menu = \App\Models\Shop\Category::forShop())->isNotEmpty())
            <nav class="aisle-nav" aria-label="Rayons">
                <div class="wrap">
                    @foreach ($menu as $category)
                        <a href="{{ ShopUrl::to('catalog', ['rayon' => [$category->slug]]) }}" @if (request('rayon') === [$category->slug]) aria-current="page" @endif>{{ $category->name }}</a>
                    @endforeach
                </div>
            </nav>
        @endif
    </header>

    <main id="contenu">@yield('content')</main>

    <footer class="foot">
        <div class="wrap">
            <span>OrthoMaster Shop</span>
            @if (\App\Models\Shop\Setting::read('shipping_page'))<a href="{{ ShopUrl::to('page.shipping') }}">Livraison et retours</a>@endif
            @if (\App\Models\Shop\Setting::read('terms_page'))<a href="{{ ShopUrl::to('page.terms') }}">Conditions de vente</a>@endif
            <a href="mailto:{{ config('shop.contact_email') }}">{{ config('shop.contact_email') }}</a>
            @if (app()->environment('local'))<small>Images d’exemple : Z-Anatomy / BodyParts3D, CC BY-SA.</small>@endif
        </div>
    </footer>

    <nav class="tabs" aria-label="Navigation principale">
        <a href="{{ ShopUrl::to('home') }}" @if (ShopUrl::is('home')) aria-current="page" @endif>@include('shop.partials.icon', ['name' => 'home'])Accueil</a>
        <a href="{{ ShopUrl::to('catalog') }}" @if (ShopUrl::is('catalog', 'product')) aria-current="page" @endif>@include('shop.partials.icon', ['name' => 'list'])Catalogue</a>
        <a href="{{ ShopUrl::to('cart') }}" @if (ShopUrl::is('cart', 'checkout', 'checkout.*')) aria-current="page" @endif>@include('shop.partials.icon', ['name' => 'cart'])<span>Panier @if ($cartCount)<b class="badge">{{ $cartCount }}</b>@endif</span></a>
        <a href="{{ ShopUrl::to('orders') }}" @if (ShopUrl::is('orders', 'orders.*', 'addresses', 'addresses.*')) aria-current="page" @endif>@include('shop.partials.icon', ['name' => 'user'])Compte</a>
    </nav>
@endsection
