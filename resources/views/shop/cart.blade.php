@extends('shop.layouts.app')
@php use App\Support\Shop\Money; use App\Support\Shop\ShopUrl; @endphp
@section('title', 'Panier')

@section('content')
    <div class="wrap page">
        <h1>Panier</h1>
        @include('shop.partials.messages')

        @if ($cart->items->isEmpty())
            <div class="empty"><p>Votre panier est vide.</p><a class="btn" href="{{ ShopUrl::to('catalog') }}">Voir les produits</a></div>
        @else
            <div class="split">
                <ul class="lines">
                    @foreach ($cart->items as $item)
                        @php $variant = $item->variant; $product = $variant->product; $image = $product->mainImage($variant); $problem = $item->problem(); @endphp
                        <li>
                            <a class="photo" href="{{ ShopUrl::to('product', ['product' => $product, 'v' => $variant->id]) }}" tabindex="-1" aria-hidden="true">@if ($image)<img src="{{ $image->url() }}" alt="">@endif</a>
                            <div class="line-name">
                                <a href="{{ ShopUrl::to('product', ['product' => $product, 'v' => $variant->id]) }}">{{ $product->name }}</a>
                                @foreach ($variant->chosen() as [$name, $value])<small>{{ $name }} : {{ $value }}</small>@endforeach
                                <small>{{ Money::format($variant->price_ht) }} HT l’unité</small>
                                @if ($problem)<p class="field-error">{{ $problem }}</p>@endif
                                <div class="line-tools">
                                    @if ($variant->isSellable() && $variant->inStock())
                                        <form method="post" action="{{ ShopUrl::to('cart.update', $item->id) }}" class="quantity">
                                            @csrf @method('PATCH')
                                            <label class="sr" for="q-{{ $item->id }}">Quantité de {{ $variant->fullName() }}</label>
                                            <div class="stepper">
                                                <button type="button" data-step="-1" aria-label="{{ $item->quantity > 1 ? 'Un de moins' : 'Retirer du panier' }}" hidden>@include('shop.partials.icon', ['name' => $item->quantity > 1 ? 'minus' : 'trash'])</button>
                                                <input id="q-{{ $item->id }}" name="quantity" type="number" inputmode="numeric" min="0" max="{{ min(99, $variant->stock) }}" value="{{ $item->quantity }}" required>
                                                <button type="button" data-step="1" aria-label="Un de plus" @disabled($item->quantity >= min(99, $variant->stock)) hidden>@include('shop.partials.icon', ['name' => 'plus'])</button>
                                            </div>
                                            <button type="submit">Mettre à jour</button>
                                        </form>
                                    @endif
                                    <form method="post" action="{{ ShopUrl::to('cart.remove', $item->id) }}">@csrf @method('DELETE')<button class="link" type="submit" aria-label="Retirer {{ $variant->fullName() }}">Retirer</button></form>
                                </div>
                            </div>
                            <span class="line-price">{{ Money::format(Money::cents($variant->price_ht) * $item->quantity / 100) }} <small>HT</small></span>
                        </li>
                    @endforeach
                </ul>

                <aside class="summary" aria-label="Récapitulatif">
                    <h2>Récapitulatif</h2>
                    @if ($cart->promoCode)
                        <div class="promo-on">
                            <span><strong>{{ $cart->promoCode->code }}</strong> {{ $cart->promoCode->label() }}</span>
                            <form method="post" action="{{ ShopUrl::to('cart.promo.remove') }}">@csrf @method('DELETE')<button class="link" type="submit" aria-label="Retirer le code {{ $cart->promoCode->code }}">Retirer</button></form>
                        </div>
                        @if ($promoRefusal)<p class="field-error">{{ $promoRefusal }}</p>@endif
                    @else
                        <form class="promo" method="post" action="{{ ShopUrl::to('cart.promo') }}">
                            @csrf
                            <label for="code">Code promo</label>
                            <div><input id="code" name="code" value="{{ is_string(old('code')) ? old('code') : '' }}" maxlength="40" autocomplete="off" autocapitalize="characters" required><button class="btn btn-second" type="submit">Appliquer</button></div>
                        </form>
                    @endif
                    @include('shop.partials.totals', ['items' => $quote->items / 100, 'discount' => $quote->discount / 100, 'shipping' => $quote->shipping / 100, 'vatLines' => $quote->vatLines, 'total' => $quote->total / 100, 'promo' => $cart->promoCode?->code])
                    @if ($blocked || $promoRefusal)
                        <p class="field-error">{{ $blocked ? 'Corrigez les produits signalés pour commander.' : 'Retirez le code promo pour commander.' }}</p>
                    @else
                        <a class="btn btn-wide" href="{{ ShopUrl::to('checkout') }}">Commander</a>
                    @endif
                </aside>
            </div>
        @endif
    </div>
@endsection

@section('scripts')
    <script src="{{ ShopUrl::asset('shop.js') }}"></script>
@endsection
