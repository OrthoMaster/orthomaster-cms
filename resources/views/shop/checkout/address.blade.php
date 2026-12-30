@extends('shop.layouts.app')
@php use App\Support\Shop\Money; use App\Support\Shop\ShopUrl; @endphp
@section('title', 'Livraison')

@section('content')
    <div class="wrap page">
        <h1>Livraison</h1>
        @include('shop.partials.messages')
        <form class="split" method="post" action="{{ ShopUrl::to('checkout.store') }}">
            @csrf
            <div class="stack">
                <fieldset class="choice" data-choice>
                    <legend>Adresse de livraison</legend>
                    @include('shop.checkout.address-choice', ['prefix' => 'shipping'])
                </fieldset>
                <label class="tick"><input type="hidden" name="billing_same" value="0"><input type="checkbox" name="billing_same" value="1" id="billing-same" @checked(old('billing_same', '1') === '1')> Même adresse pour la facture</label>
                <fieldset class="choice" data-choice id="billing">
                    <legend>Adresse de facturation</legend>
                    @include('shop.checkout.address-choice', ['prefix' => 'billing'])
                </fieldset>
                <p class="muted">Livraison en France uniquement.</p>
            </div>
            <aside class="summary" aria-label="Récapitulatif">
                <h2>Récapitulatif</h2>
                <ul class="mini">@foreach ($cart->items as $item)<li><span>{{ $item->quantity }} × {{ $item->variant->fullName() }}</span></li>@endforeach</ul>
                @include('shop.partials.totals', ['items' => $quote->items / 100, 'discount' => $quote->discount / 100, 'shipping' => $quote->shipping / 100, 'vatLines' => $quote->vatLines, 'total' => $quote->total / 100, 'promo' => $cart->promoCode?->code])
                @if ($terms)<label class="tick"><input type="checkbox" name="terms" value="1" required> <span>J’accepte les <a href="{{ ShopUrl::to('page.terms') }}" target="_blank">conditions de vente</a></span></label>@endif
                <button class="btn btn-wide" type="submit">Passer au paiement</button>
                <a href="{{ ShopUrl::to('cart') }}">Modifier le panier</a>
            </aside>
        </form>
    </div>
@endsection

@section('scripts')
    <script>
        // Un groupe caché est désactivé : ses champs obligatoires ne bloquent pas l'envoi.
        function toggle(box, on) { box.hidden = !on; box.disabled = !on; }
        document.querySelectorAll('[data-choice]').forEach(function (group) {
            var fields = group.querySelector('[data-new]');
            function sync() { var picked = group.querySelector('input[type=radio]:checked'); toggle(fields, !picked || picked.value === 'new'); }
            group.addEventListener('change', sync);
            sync();
        });
        var same = document.getElementById('billing-same'), billing = document.getElementById('billing');
        function syncBilling() { toggle(billing, !same.checked); }
        same.addEventListener('change', syncBilling);
        syncBilling();
    </script>
@endsection
