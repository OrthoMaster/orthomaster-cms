<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Shop\CartItem;
use App\Models\Shop\ProductVariant;
use App\Services\Shop\CartService;
use App\Services\Shop\OrderException;
use App\Support\Shop\ShopUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function __construct(private CartService $carts)
    {
    }

    /** GET /panier */
    public function show()
    {
        $cart = $this->carts->for(Auth::id());

        return view('shop.cart', [
            'cart'         => $cart,
            'quote'        => $this->carts->quote($cart),
            'promoRefusal' => $this->carts->promoRefusal($cart),
            'blocked'      => $cart->items->contains(fn ($i) => $i->problem() !== null),
        ]);
    }

    /** POST /panier */
    public function add(Request $request)
    {
        $data = $request->validate([
            'variant'  => 'required|integer',
            'quantity' => 'required|integer|between:1,' . CartItem::MAX_QUANTITY,
        ], ['quantity.*' => 'Indiquez une quantité entre 1 et ' . CartItem::MAX_QUANTITY . '.']);

        try {
            $added = $this->carts->add(Auth::id(), ProductVariant::findOrFail($data['variant']), $data['quantity']);
        } catch (OrderException $e) {
            return back()->withErrors(['quantity' => $e->getMessage()]);
        }

        // « Acheter maintenant » : droit à la livraison, sauf si la quantité a dû être réduite.
        if ($request->boolean('buy') && $added === (int) $data['quantity']) {
            return redirect(ShopUrl::to('checkout'));
        }

        return redirect(ShopUrl::to('cart'))->with('notice', match (true) {
            $added === 0                 => 'Tout le stock disponible est déjà dans votre panier.',
            $added < $data['quantity']   => "Il n’en restait que {$added} à ajouter : quantité ajustée.",
            default                      => 'Produit ajouté au panier.',
        });
    }

    /** PATCH /panier/{item} */
    public function update(Request $request, int $item)
    {
        $data = $request->validate(['quantity' => 'required|integer|between:0,' . CartItem::MAX_QUANTITY], ['quantity.*' => 'Indiquez une quantité entre 0 et ' . CartItem::MAX_QUANTITY . '.']);
        $row = $this->item($item);
        $this->carts->setQuantity($row, $data['quantity']);

        return redirect(ShopUrl::to('cart'))->with('notice', $data['quantity'] > 0 && $row->quantity < $data['quantity']
            ? "Quantité ajustée : il n’en reste que {$row->variant->stock}."
            : null);
    }

    /** DELETE /panier/{item} */
    public function remove(int $item)
    {
        $this->item($item)->delete();

        return redirect(ShopUrl::to('cart'));
    }

    /** POST /panier/code */
    public function applyPromo(Request $request)
    {
        $data = $request->validate(['code' => 'required|string|max:40'], ['code.*' => 'Saisissez un code.']);

        try {
            $this->carts->applyPromo(Auth::id(), $data['code']);
        } catch (OrderException $e) {
            return redirect(ShopUrl::to('cart'))->withInput()->withErrors(['code' => $e->getMessage()]);
        }

        return redirect(ShopUrl::to('cart'));
    }

    /** DELETE /panier/code */
    public function removePromo()
    {
        $this->carts->for(Auth::id())->update(['shop_promo_code_id' => null]);

        return redirect(ShopUrl::to('cart'));
    }

    /** Ligne du panier de l'utilisateur connecté, jamais celle d'un autre. */
    private function item(int $id): CartItem
    {
        return CartItem::whereHas('cart', fn ($q) => $q->where('user_id', Auth::id()))->findOrFail($id);
    }
}
