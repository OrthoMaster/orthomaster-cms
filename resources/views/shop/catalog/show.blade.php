@extends('shop.layouts.app')
@php
    use App\Support\Shop\Money;
    use App\Support\Shop\ShopUrl;
    $main = $product->mainImage($variant);
    $images = $product->imagesFor($variant);
    $shipping = \App\Models\Shop\Setting::read('shipping_ht');
    $freeFrom = \App\Models\Shop\Setting::read('free_shipping_from');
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
                @if ($images->count() > 1)
                    <div class="thumbs">
                        @foreach ($images as $image)
                            <button type="button" class="photo" data-src="{{ $image->url() }}" aria-label="Photo {{ $loop->iteration }}" aria-pressed="{{ $image->is($main) ? 'true' : 'false' }}"><img src="{{ $image->url() }}" alt=""></button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="product-info">
                <h1>{{ $product->name }}</h1>
                @if ($product->summary)<p class="lead">{{ $product->summary }}</p>@endif

                @foreach ($product->choicesFor($variant) as $n => $choice)
                    <div class="choice-row" role="group" aria-label="{{ $choice['name'] }}">
                        <p>{{ $choice['name'] }} : <strong>{{ $choice['selected']['label'] ?? '' }}</strong></p>
                        @if ($choice['values']->count() > 1)
                            <div class="choice-values choice-{{ $choice['display'] }}">
                                @foreach ($choice['values'] as $value)
                                    <a href="{{ ShopUrl::to('product', ['product' => $product, 'v' => $value['variant']->id]) }}" data-choice="{{ $n }}-{{ $value['key'] }}" @if ($value['selected']) aria-current="true" @endif
                                       class="{{ $value['available'] ? '' : 'out' }}" title="{{ $value['label'] }}{{ $value['available'] ? '' : ', indisponible avec les autres choix' }}">
                                        @if ($choice['display'] === 'color')<span class="dot" style="background: {{ $value['color'] ?? '#ffffff' }}"></span>
                                        @elseif ($choice['display'] === 'photo' && $value['image'])<img src="{{ $value['image']->url() }}" alt="">@endif
                                        <span class="{{ $choice['display'] === 'color' ? 'sr' : 'choice-label' }}">{{ $value['label'] }}</span>
                                        @if (!$value['available'])<span class="sr">, indisponible avec les autres choix</span>@endif
                                        @if ($choice['prices'])<small>{{ Money::format($value['variant']->price_ht) }}</small>@endif
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <aside class="buy" aria-label="Prix et disponibilité">
                <div>
                    <p class="price price-big">{{ Money::format($variant->price_ht) }} <small>HT</small></p>
                    <p class="price-ttc">{{ Money::format($product->priceTtc($variant->price_ht)) }} TTC</p>
                </div>
                <p class="delivery">{{ (float) $shipping > 0 ? 'Livraison ' . Money::format($shipping) . ' HT' : 'Livraison offerte' }}@if ((float) $shipping > 0 && $freeFrom !== null), offerte dès {{ Money::format($freeFrom) }} HT d’achat @endif</p>
                <p class="stock {{ $variant->inStock() ? '' : 'stock-out' }}">
                    @if (!$variant->inStock()) Rupture de stock
                    @elseif ($variant->isLow()) Plus que {{ $variant->stock }} en stock
                    @else En stock @endif
                </p>
                @if ($variant->inStock())
                    <form class="add" method="post" action="{{ ShopUrl::to('cart.add') }}">
                        @csrf
                        <input type="hidden" name="variant" value="{{ $variant->id }}">
                        <label class="pick"><span>Quantité :</span>
                            <select id="quantity" name="quantity">@for ($q = 1; $q <= min(\App\Models\Shop\CartItem::MAX_QUANTITY, $variant->stock); $q++)<option value="{{ $q }}">{{ $q }}</option>@endfor</select></label>
                        <button class="btn btn-wide" type="submit">Ajouter au panier</button>
                        <button class="btn btn-second btn-wide" type="submit" name="buy" value="1">Acheter maintenant</button>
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
    <script src="{{ ShopUrl::asset('shop.js') }}"></script>
@endsection
