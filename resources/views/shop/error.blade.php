@extends('shop.layouts.gate')
@php use App\Support\Shop\ShopUrl; @endphp

@section('title', $message)

@section('content')
    <h1>{{ $message }}</h1>
    <a class="btn btn-wide" href="{{ ShopUrl::to('home') }}">Revenir à la boutique</a>
@endsection
