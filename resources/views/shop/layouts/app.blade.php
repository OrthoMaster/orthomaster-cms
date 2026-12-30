{{-- Pages de la boutique, utilisateur connecté --}}
@extends('shop.layouts.base')
@php use App\Support\Shop\ShopUrl; @endphp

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
                <span>{{ trim(auth()->user()->first_name . ' ' . auth()->user()->name) }}</span>
                <form method="post" action="{{ ShopUrl::to('logout') }}">
                    @csrf
                    <button type="submit">@include('shop.partials.icon', ['name' => 'logout'])Se déconnecter</button>
                </form>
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
            <a href="mailto:{{ config('shop.contact_email') }}">{{ config('shop.contact_email') }}</a>
            @if (app()->environment('local'))<small>Images d’exemple : Z-Anatomy / BodyParts3D, CC BY-SA.</small>@endif
        </div>
    </footer>

    <nav class="tabs" aria-label="Navigation principale">
        <a href="{{ ShopUrl::to('home') }}" @if (ShopUrl::is('home')) aria-current="page" @endif>@include('shop.partials.icon', ['name' => 'home'])Accueil</a>
        <a href="{{ ShopUrl::to('catalog') }}" @if (ShopUrl::is('catalog', 'product')) aria-current="page" @endif>@include('shop.partials.icon', ['name' => 'list'])Catalogue</a>
        <form method="post" action="{{ ShopUrl::to('logout') }}">
            @csrf
            <button type="submit">@include('shop.partials.icon', ['name' => 'logout'])Se déconnecter</button>
        </form>
    </nav>
@endsection
