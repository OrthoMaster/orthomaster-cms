@extends('shop.layouts.gate')
@php use App\Support\Shop\ShopUrl; @endphp

@section('title', 'Accès réservé')

@section('content')
    <h1>Votre compte n’a pas encore accès à la boutique</h1>
    <p>L’accès est ouvert par l’équipe OrthoMaster. Écrivez-nous depuis l’adresse <strong>{{ $user->email }}</strong> pour le demander.</p>
    <a class="btn btn-wide" href="mailto:{{ config('shop.contact_email') }}?subject=Acc%C3%A8s%20%C3%A0%20OrthoMaster%20Shop">Demander l’accès</a>

    @auth
        <form method="post" action="{{ ShopUrl::to('logout') }}">
            @csrf
            <button class="btn btn-second btn-wide" type="submit">Changer de compte</button>
        </form>
    @else
        <a href="{{ ShopUrl::to('login') }}">Se connecter avec un autre compte</a>
    @endauth
@endsection
