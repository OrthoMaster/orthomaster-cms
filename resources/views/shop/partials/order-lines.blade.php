{{-- Lignes d'une commande : $order --}}
@php use App\Support\Shop\Money; use App\Support\Shop\ShopUrl; @endphp
<ul class="lines lines-small">
    @foreach ($order->items as $item)
        <li>
            <span class="photo">@if ($image = $item->image())<img src="{{ $image->url() }}" alt="">@endif</span>
            <span class="line-name">{{ $item->name }}<small>Quantité : {{ $item->quantity }}</small></span>
            <span class="line-price">{{ Money::format($item->totalHt()) }} <small>HT</small></span>
        </li>
    @endforeach
</ul>
