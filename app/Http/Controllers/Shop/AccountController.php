<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Shop\Address;
use App\Models\Shop\Invoice;
use App\Models\Shop\Order;
use App\Models\Shop\Setting;
use App\Services\Shop\InvoiceService;
use App\Support\Shop\AddressInput;
use App\Support\Shop\ShopUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** « Mon compte » : commandes, factures, adresses. Chacun ne voit que les siennes. */
class AccountController extends Controller
{
    /** GET /compte */
    public function orders()
    {
        return view('shop.account.orders', [
            // Une commande jamais payée puis annulée n'intéresse pas le client.
            'orders' => Order::with('items.variant.product.images')->where('user_id', Auth::id())
                ->where(fn ($q) => $q->whereNotNull('paid_at')->orWhere('status', Order::STATUS_AWAITING_PAYMENT))
                ->latest('id')->paginate(10),
        ]);
    }

    /** GET /compte/commandes/{order} */
    public function order(Order $order)
    {
        abort_unless((int) $order->user_id === (int) Auth::id(), 404);

        return view('shop.account.order', ['order' => $order->load(['items.variant.product.images', 'shipment', 'refunds', 'invoices'])]);
    }

    /** GET /compte/factures/{invoice} */
    public function invoice(Invoice $invoice, InvoiceService $invoices)
    {
        abort_unless((int) $invoice->order->user_id === (int) Auth::id(), 404);

        return $invoices->pdf($invoice)->download($invoice->number . '.pdf');
    }

    /** GET /compte/adresses */
    public function addresses()
    {
        return view('shop.account.addresses', ['addresses' => Address::where('user_id', Auth::id())->latest('id')->get()]);
    }

    /** GET /compte/adresses/nouvelle et /compte/adresses/{address} */
    public function editAddress(?int $address = null)
    {
        return view('shop.account.address', ['address' => $address ? $this->address($address) : new Address()]);
    }

    /** POST /compte/adresses et /compte/adresses/{address} */
    public function saveAddress(Request $request, ?int $address = null)
    {
        $data = $request->validate(AddressInput::rules('address'), AddressInput::messages('address'))['address'];

        ($address ? $this->address($address) : new Address(['user_id' => Auth::id()]))->fill(AddressInput::clean($data))->save();

        return redirect(ShopUrl::to('addresses'))->with('notice', 'Adresse enregistrée.');
    }

    /** DELETE /compte/adresses/{address} */
    public function deleteAddress(int $address)
    {
        $this->address($address)->delete();

        return redirect(ShopUrl::to('addresses'))->with('notice', 'Adresse supprimée.');
    }

    /** GET /livraison et /conditions : visibles seulement quand le texte est écrit dans le CMS. */
    public function page(Request $request)
    {
        [$key, $title] = ShopUrl::is('page.shipping') ? ['shipping_page', 'Livraison et retours'] : ['terms_page', 'Conditions de vente'];
        abort_unless($text = Setting::read($key), 404);

        return view('shop.page', compact('title', 'text'));
    }

    private function address(int $id): Address
    {
        return Address::where('user_id', Auth::id())->findOrFail($id);
    }
}
