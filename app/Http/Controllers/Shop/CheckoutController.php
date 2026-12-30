<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Shop\Address;
use App\Models\Shop\Order;
use App\Models\Shop\Setting;
use App\Services\Shop\CartService;
use App\Services\Shop\OrderException;
use App\Services\Shop\OrderService;
use App\Support\Shop\AddressInput;
use App\Support\Shop\ShopUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Stripe\Exception\ApiErrorException;

/** De l'adresse au paiement. */
class CheckoutController extends Controller
{
    private const STRIPE_DOWN = 'Le paiement est indisponible pour le moment. Réessayez dans quelques minutes.';

    public function __construct(private CartService $carts, private OrderService $orders)
    {
    }

    /** GET /commande */
    public function show()
    {
        $cart = $this->carts->for(Auth::id());
        if ($cart->items->isEmpty() || $cart->items->contains(fn ($i) => $i->problem() !== null) || $this->carts->promoRefusal($cart)) {
            return redirect(ShopUrl::to('cart'));
        }

        return view('shop.checkout.address', [
            'cart'      => $cart,
            'quote'     => $this->carts->quote($cart),
            'addresses' => Address::where('user_id', Auth::id())->latest('id')->get(),
            'terms'     => Setting::read('terms_page') !== null,
        ]);
    }

    /** POST /commande */
    public function store(Request $request)
    {
        $same = $request->boolean('billing_same');
        $rules = AddressInput::choiceRules($request, 'shipping') + ($same ? [] : AddressInput::choiceRules($request, 'billing'));
        if (Setting::read('terms_page') !== null) {
            $rules['terms'] = 'accepted';
        }
        $data = $request->validate($rules, AddressInput::messages('shipping') + AddressInput::messages('billing') + ['terms.accepted' => 'Acceptez les conditions de vente pour continuer.']);

        try {
            // Une seule commande à payer à la fois : la précédente rend son stock avant de compter celui-ci.
            foreach (Order::where('user_id', Auth::id())->where('status', Order::STATUS_AWAITING_PAYMENT)->get() as $previous) {
                $this->orders->abandon($previous, 'Remplacée par une nouvelle commande', Auth::id());
                if ($previous->isPaid()) {
                    return redirect(ShopUrl::to('checkout.done', $previous));
                }
            }
            $this->orders->expireOverdue();

            $shipping = AddressInput::resolve($data, 'shipping', Auth::id());
            $order = $this->orders->place(Auth::id(), $shipping, $same ? $shipping : AddressInput::resolve($data, 'billing', Auth::id()));
        } catch (OrderException $e) {
            return redirect(ShopUrl::to('cart'))->withErrors(['cart' => $e->getMessage()]);
        } catch (ApiErrorException $e) {
            report($e);

            return back()->withInput()->withErrors(['payment' => self::STRIPE_DOWN]);
        }

        return redirect(ShopUrl::to('checkout.pay', $order));
    }

    /** GET /commande/{order}/paiement */
    public function pay(Order $order)
    {
        $this->own($order);
        if ($order->isPaid()) {
            return redirect(ShopUrl::to('checkout.done', $order));
        }
        if ($order->status !== Order::STATUS_AWAITING_PAYMENT) {
            return redirect(ShopUrl::to('cart'))->withErrors(['cart' => 'Le délai de paiement est dépassé. Votre panier est toujours là, vous pouvez recommencer.']);
        }

        $secret = null;
        try {
            $intent = $this->orders->payment($order);
            if (in_array($intent->status, ['succeeded', 'processing'], true)) {
                return redirect(ShopUrl::to('checkout.return', $order));
            }
            $secret = $intent->client_secret;
        } catch (OrderException) {
            return redirect(ShopUrl::to('cart'));
        } catch (ApiErrorException $e) {
            report($e);
        }

        return view('shop.checkout.pay', ['order' => $order->load('items.variant.product.images'), 'secret' => $secret, 'down' => self::STRIPE_DOWN]);
    }

    /** GET /commande/{order}/retour : le navigateur revient de Stripe. On demande l'état à Stripe, jamais à l'adresse. */
    public function back(Order $order)
    {
        $this->own($order);

        try {
            $intent = $this->orders->refreshPayment($order);
        } catch (ApiErrorException $e) {
            report($e);

            return view('shop.checkout.waiting', ['order' => $order]);
        }

        if ($order->isPaid()) {
            return redirect(ShopUrl::to('checkout.done', $order));
        }
        if ($intent?->status === 'processing') {
            return view('shop.checkout.waiting', ['order' => $order]);
        }

        return redirect(ShopUrl::to('checkout.pay', $order))->withErrors(['payment' => 'Le paiement n’a pas abouti. Vérifiez votre carte ou essayez-en une autre.']);
    }

    /** POST /commande/{order}/abandon */
    public function abandon(Order $order)
    {
        $this->own($order);

        try {
            $this->orders->abandon($order, 'Abandonnée par le client', Auth::id());
        } catch (OrderException $e) {
            return back()->withErrors(['payment' => $e->getMessage()]);
        } catch (ApiErrorException $e) {
            report($e);

            return back()->withErrors(['payment' => self::STRIPE_DOWN]);
        }

        return redirect(ShopUrl::to($order->isPaid() ? 'checkout.done' : 'cart', $order->isPaid() ? $order : []));
    }

    /** GET /commande/{order}/merci */
    public function done(Order $order)
    {
        $this->own($order);
        abort_unless($order->isPaid(), 404);

        return view('shop.checkout.done', ['order' => $order]);
    }

    private function own(Order $order): void
    {
        abort_unless((int) $order->user_id === (int) Auth::id(), 404);
    }
}
