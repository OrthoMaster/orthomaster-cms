@extends('shop.layouts.app')
@php use App\Support\Shop\ShopUrl; @endphp

@section('title', 'Accueil')

@section('content')
    <section class="hero">
        <div class="wrap">
            <h1>Tout pour équiper votre espace conseil</h1>
            <p>Présentoirs, affiches, outils de formation et modèles anatomiques, choisis pour l’officine.</p>
            <a class="btn" href="{{ ShopUrl::to('catalog') }}">Voir les produits</a>
        </div>
    </section>

    @if ($categories->isNotEmpty())
        <section class="wrap block">
            <h2>Nos rayons</h2>
            <ul class="aisles">
                @foreach ($categories as $category)
                    <li><a href="{{ ShopUrl::to('catalog', ['rayon' => [$category->slug]]) }}">
                        <span class="photo">@if ($category->image)<img src="{{ $category->imageUrl() }}" alt="" loading="lazy">@endif</span>{{ $category->name }}
                    </a></li>
                @endforeach
            </ul>
        </section>
    @endif

    <section class="wrap block">
        @if ($products->isNotEmpty())
            <div class="block-head"><h2>Sélection pour l’officine</h2><a href="{{ ShopUrl::to('catalog') }}">Tout voir</a></div>
            <div class="cards">@foreach ($products as $product) @include('shop.partials.product-card') @endforeach</div>
        @else
            <p>Les premiers produits arrivent bientôt.</p>
        @endif
    </section>
@endsection
