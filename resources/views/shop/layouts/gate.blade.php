{{-- Pages hors boutique : connexion, accès refusé, erreurs --}}
@extends('shop.layouts.base')
@php use App\Support\Shop\ShopUrl; @endphp

@section('body')
    <main class="gate">
        <div class="gate-box">
            <span class="logo"><img src="{{ ShopUrl::asset('logo-orange.png') }}" alt="">OrthoShop</span>
            @yield('content')
        </div>
    </main>
@endsection
