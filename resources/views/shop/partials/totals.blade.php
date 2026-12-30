{{-- Récapitulatif : $items, $discount, $shipping, $vatLines, $total en euros ; $promo facultatif --}}
@php use App\Support\Shop\Money; use App\Support\Shop\ShopUrl; @endphp
<dl class="totals">
    <div><dt>Produits HT</dt><dd>{{ Money::format($items) }}</dd></div>
    @if ($discount > 0)<div><dt>Code {{ $promo }}</dt><dd>−{{ Money::format($discount) }}</dd></div>@endif
    <div><dt>Livraison HT</dt><dd>{{ $shipping > 0 ? Money::format($shipping) : 'Offerte' }}</dd></div>
    @foreach ($vatLines as $line)
        <div><dt>TVA {{ rtrim(rtrim(number_format($line['rate'], 2, ',', ''), '0'), ',') }} %</dt><dd>{{ Money::format($line['vat']) }}</dd></div>
    @endforeach
    <div class="totals-main"><dt>Total TTC</dt><dd>{{ Money::format($total) }}</dd></div>
</dl>
