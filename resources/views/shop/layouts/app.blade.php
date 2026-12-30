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
            <div class="top-links">
                <span>{{ trim(auth()->user()->first_name . ' ' . auth()->user()->name) }}</span>
                <form method="post" action="{{ ShopUrl::to('logout') }}">
                    @csrf
                    <button type="submit">@include('shop.partials.icon', ['name' => 'logout'])Se déconnecter</button>
                </form>
            </div>
        </div>
    </header>

    <main id="contenu">@yield('content')</main>

    <footer class="foot">
        <div class="wrap">
            <span>OrthoMaster Shop</span>
            <a href="mailto:{{ config('shop.contact_email') }}">{{ config('shop.contact_email') }}</a>
        </div>
    </footer>

    <nav class="tabs" aria-label="Navigation principale">
        <a href="{{ ShopUrl::to('home') }}" @if (ShopUrl::is('home')) aria-current="page" @endif>@include('shop.partials.icon', ['name' => 'home'])Accueil</a>
        <form method="post" action="{{ ShopUrl::to('logout') }}">
            @csrf
            <button type="submit">@include('shop.partials.icon', ['name' => 'logout'])Se déconnecter</button>
        </form>
    </nav>
@endsection
