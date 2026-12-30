@php use App\Support\Shop\ShopUrl; @endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Boutique à accès réservé : rien à montrer aux moteurs de recherche --}}
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#FF9600">
    <title>@hasSection('title')@yield('title') · @endif OrthoMaster Shop</title>
    <link rel="icon" href="{{ ShopUrl::asset('logo-orange.png') }}">
    <link rel="stylesheet" href="{{ ShopUrl::asset('shop.css') }}">
    @yield('head')
</head>
<body class="@yield('body-class')">
    @yield('body')
    @yield('scripts')
</body>
</html>
