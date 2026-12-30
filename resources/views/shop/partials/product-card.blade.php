@php
    use App\Support\Shop\Money;
    use App\Support\Shop\ShopUrl;
    $variant = $product->displayVariant();
    $image = $product->mainImage($variant);
    $available = $product->activeVariants->contains(fn ($v) => $v->inStock());
@endphp
<article class="card">
    <a class="card-link" href="{{ ShopUrl::to('product', $product) }}">
        <span class="photo">@if ($image)<img src="{{ $image->url() }}" alt="" loading="lazy">@endif</span>
        <span class="card-name">{{ $product->name }}</span>
    </a>
    @php $colors = collect($product->options ?? [])->firstWhere('display', 'color'); $versions = $product->activeVariants->count(); @endphp
    @if ($colors)
        <p class="dots">@foreach (array_slice($colors['values'], 0, 6) as $value)<span class="dot" style="background: {{ $value['color'] ?? '#ffffff' }}" title="{{ $value['label'] }}"></span>@endforeach<span class="sr">{{ $colors['name'] }} : {{ collect($colors['values'])->pluck('label')->join(', ') }}</span></p>
    @elseif ($versions > 1)
        <p class="muted versions-count">{{ $versions }} versions</p>
    @endif
    <p class="price">@if ($product->hasSeveralPrices())<small>dès</small> @endif{{ Money::format($variant->price_ht) }} <small>HT</small></p>
    <p class="price-ttc">{{ Money::format($product->priceTtc($variant->price_ht)) }} TTC</p>
    <p class="stock {{ $available ? '' : 'stock-out' }}">{{ $available ? 'En stock' : 'Rupture de stock' }}</p>
</article>
