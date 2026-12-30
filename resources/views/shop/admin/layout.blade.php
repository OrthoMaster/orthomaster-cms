{{-- Pages « Boutique » du CMS : même en-tête et mêmes onglets partout --}}
@extends('voyager::master')

@section('page_title', 'Boutique · ' . $title)

@section('page_header')
    <h1 class="page-title"><i class="voyager-basket"></i> Boutique</h1>
    @yield('actions')
@stop

@section('content')
    <div class="page-content container-fluid">
        @include('voyager::alerts')
        <ul class="nav nav-tabs shop-tabs">
            @foreach ([
                'orders'     => 'Commandes',
                'products'   => 'Produits',
                'categories' => 'Rayons',
                'stock'      => 'Stock',
                'promos'     => 'Codes promo',
                'invoices'   => 'Factures',
                'settings'   => 'Réglages',
            ] as $key => $label)
                <li class="{{ request()->routeIs("shop.admin.$key.*") ? 'active' : '' }}"><a href="{{ route("shop.admin.$key.index") }}">{{ $label }}</a></li>
            @endforeach
        </ul>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 18px">
                    @foreach (array_unique($errors->all()) as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        @yield('body')
    </div>
@stop

@section('css')
    <style>
        .shop-tabs { margin-bottom: 20px; }
        .shop-thumb { width: 52px; height: 52px; object-fit: contain; background: #F7F3ED; border-radius: 4px; }
        .shop-filters { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 15px; }
        .shop-filters .form-control { width: auto; }
        .shop-num { text-align: right; white-space: nowrap; }
        .table > tbody > tr > td { vertical-align: middle; }
    </style>
    @yield('shop_css')
@stop
