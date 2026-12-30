@extends('shop.layouts.app')
@php
    use App\Support\Shop\Money;
    use App\Support\Shop\ShopUrl;
    $main = $product->mainImage($variant);
    $named = $product->activeVariants->whereNotNull('name');
@endphp

@section('title', $product->name)

@section('content')
    <div class="wrap">
        <nav class="crumbs" aria-label="Fil d’Ariane">
            <a href="{{ ShopUrl::to('home') }}">Accueil</a><span aria-hidden="true">/</span>
            <a href="{{ ShopUrl::to('catalog', ['rayon' => [$product->category->slug]]) }}">{{ $product->category->name }}</a>
        </nav>

        <div class="product">
            <div class="gallery">
                <div class="photo photo-main">@if ($main)<img id="photo" src="{{ $main->url() }}" alt="{{ $product->name }}">@endif</div>
                @if ($product->images->count() > 1)
                    <div class="thumbs">
                        @foreach ($product->images as $image)
                            <button type="button" class="photo" data-src="{{ $image->url() }}" aria-label="Photo {{ $loop->iteration }}" aria-pressed="{{ $image->is($main) ? 'true' : 'false' }}"><img src="{{ $image->url() }}" alt=""></button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="product-info">
                <h1>{{ $product->name }}</h1>
                @if ($product->summary)<p class="lead">{{ $product->summary }}</p>@endif

                @if ($named->count() > 1)
                    <div class="versions" role="group" aria-label="Version">
                        <p><strong>Version :</strong> {{ $variant->name }}</p>
                        <div>
                            @foreach ($named as $option)
                                <a href="{{ ShopUrl::to('product', ['product' => $product, 'v' => $option->id]) }}" @if ($option->is($variant)) aria-current="true" @endif class="{{ $option->inStock() ? '' : 'out' }}">{{ $option->name }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="buy" aria-label="Prix et disponibilité">
                <div>
                    <p class="price price-big">{{ Money::format($variant->price_ht) }} <small>HT</small></p>
                    <p class="price-ttc">{{ Money::format($product->priceTtc($variant->price_ht)) }} TTC</p>
                </div>
                <p class="stock {{ $variant->inStock() ? '' : 'stock-out' }}">
                    @if (!$variant->inStock()) Rupture de stock
                    @elseif ($variant->isLow()) Plus que {{ $variant->stock }} en stock
                    @else En stock @endif
                </p>
                @if ($variant->inStock())
                    <form class="add" method="post" action="{{ ShopUrl::to('cart.add') }}">
                        @csrf
                        <input type="hidden" name="variant" value="{{ $variant->id }}">
                        <div class="quantity auto"><label for="quantity">Quantité</label><input id="quantity" name="quantity" type="number" inputmode="numeric" min="1" max="{{ min(99, $variant->stock) }}" value="1" required></div>
                        <button class="btn btn-wide" type="submit">Ajouter au panier</button>
                    </form>
                @endif
                @error('quantity')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                <p class="muted">Paiement par carte bancaire. Facture disponible dans votre compte.</p>
            </aside>

            <div class="product-more">
                @if ($product->description)<div class="text">{!! nl2br(e($product->description)) !!}</div>@endif
                @if ($product->box_items)
                    <h2>Dans la boîte</h2>
                    <ul>@foreach ($product->box_items as $item)<li>{{ $item }}</li>@endforeach</ul>
                @endif
                @if ($product->specs || $variant->sku)
                    <h2>Caractéristiques</h2>
                    <dl class="specs">
                        @foreach ($product->specs ?? [] as $spec)<div><dt>{{ $spec['name'] }}</dt><dd>{{ $spec['value'] }}</dd></div>@endforeach
                        @if ($variant->sku)<div><dt>Référence</dt><dd>{{ $variant->sku }}</dd></div>@endif
                    </dl>
                @endif
            </div>
        </div>

        @if ($others->isNotEmpty())
            <section class="block"><h2>À voir aussi</h2><div class="cards">@foreach ($others as $product) @include('shop.partials.product-card') @endforeach</div></section>
        @endif
    </div>
@endsection

@section('scripts')
    <script>
        document.querySelectorAll('.thumbs button').forEach(function (button, i, all) {
            button.addEventListener('click', function () {
                document.getElementById('photo').src = button.dataset.src;
                all.forEach(function (b) { b.setAttribute('aria-pressed', b === button); });
            });
        });
    </script>
@endsection
