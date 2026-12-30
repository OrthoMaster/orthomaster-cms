@extends('shop.layouts.app')
@php use App\Support\Shop\Money; use App\Support\Shop\ShopUrl; @endphp
@php $title = $address->exists ? 'Modifier l’adresse' : 'Nouvelle adresse'; @endphp
@section('title', $title)

@section('content')
    <div class="wrap page page-narrow">
        <h1>{{ $title }}</h1>
        <form class="stack" method="post" action="{{ $address->exists ? ShopUrl::to('addresses.update', $address->id) : ShopUrl::to('addresses.store') }}">
            @csrf
            @include('shop.partials.address-fields', ['prefix' => 'address'])
            <div class="actions"><button class="btn" type="submit">Enregistrer</button><a href="{{ ShopUrl::to('addresses') }}">Annuler</a></div>
        </form>
    </div>
@endsection
