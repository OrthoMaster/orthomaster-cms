@extends('shop.layouts.app')
@php use App\Support\Shop\Money; use App\Support\Shop\ShopUrl; @endphp
@section('title', 'Paiement')

@section('content')
    <div class="wrap page">
        <h1>Paiement</h1>
        @include('shop.partials.messages')
        <div class="split">
            <div class="stack">
                @if ($secret)
                    <p>Votre commande est réservée jusqu’à <strong>{{ $order->expires_at->timezone('Europe/Paris')->format('H\hi') }}</strong>.</p>
                    <form id="pay" class="stack">
                        <div id="card"><p class="muted">Chargement du paiement…</p></div>
                        <p class="alert" id="pay-error" role="alert" hidden></p>
                        <button class="btn btn-wide" type="submit" disabled>Payer {{ Money::format($order->total_ttc) }}</button>
                        <p class="muted">Paiement sécurisé par Stripe. OrthoMaster ne voit pas votre numéro de carte.</p>
                    </form>
                @else
                    <p class="alert" role="alert">{{ $down }}</p>
                    <a class="btn" href="{{ ShopUrl::to('checkout.pay', $order) }}">Réessayer</a>
                @endif
            </div>
            <aside class="summary" aria-label="Récapitulatif">
                <h2>Commande {{ $order->number }}</h2>
                @include('shop.partials.order-lines')
                @include('shop.partials.totals', ['items' => $order->items_ht, 'discount' => $order->discount_ht, 'shipping' => $order->shipping_ht, 'vatLines' => $order->vat_lines, 'total' => $order->total_ttc, 'promo' => $order->promo_code])
                <div><h3>Livraison</h3>@include('shop.partials.address', ['address' => $order->shipping_address])</div>
                <form method="post" action="{{ ShopUrl::to('checkout.abandon', $order) }}">@csrf<button class="link" type="submit">Modifier la commande</button></form>
            </aside>
        </div>
    </div>
@endsection

@section('scripts')
    @if ($secret)
        <script src="https://js.stripe.com/v3/"></script>
        <script>
            (function () {
                var form = document.getElementById('pay'), button = form.querySelector('button'), box = document.getElementById('pay-error');
                function fail(message) { box.textContent = message; box.hidden = false; button.disabled = false; }

                if (!window.Stripe) { fail(@json($down)); button.disabled = true; document.getElementById('card').innerHTML = ''; return; }

                var stripe = Stripe(@json(config('services.stripe.key')), { locale: 'fr' });
                var elements = stripe.elements({ clientSecret: @json($secret), appearance: { variables: { colorPrimary: '#24606F', colorText: '#2B2620', colorDanger: '#C62828', borderRadius: '8px', fontSizeBase: '16px' } } });
                var card = elements.create('payment');
                document.getElementById('card').innerHTML = '';
                card.mount('#card');
                card.on('ready', function () { button.disabled = false; });
                card.on('loaderror', function () { fail(@json($down)); button.disabled = true; });

                form.addEventListener('submit', function (event) {
                    event.preventDefault();
                    if (button.disabled) return;
                    button.disabled = true;
                    box.hidden = true;
                    // En cas de succès, Stripe renvoie le navigateur vers la page de retour ; ici on ne voit que les erreurs.
                    stripe.confirmPayment({ elements: elements, confirmParams: { return_url: @json(ShopUrl::to('checkout.return', $order)) } })
                        .then(function (result) { if (result.error) fail(result.error.message || 'Le paiement n’a pas abouti.'); });
                });
            })();
        </script>
    @endif
@endsection
