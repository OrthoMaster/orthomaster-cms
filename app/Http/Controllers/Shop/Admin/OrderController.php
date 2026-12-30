<?php

namespace App\Http\Controllers\Shop\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop\Invoice;
use App\Models\Shop\Order;
use App\Models\Shop\Refund;
use App\Services\Shop\InvoiceService;
use App\Services\Shop\OrderException;
use App\Services\Shop\OrderService;
use App\Support\Shop\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/** Commandes et factures de la boutique (CMS). */
class OrderController extends Controller
{
    public function __construct(private OrderService $orders)
    {
    }

    /** GET /admin/shop/orders */
    public function index(Request $request)
    {
        $filters = $request->validate(['q' => 'nullable|string|max:100', 'status' => ['nullable', Rule::in(array_keys(Order::STATUSES))]]);
        $search = trim($filters['q'] ?? '');

        return view('shop.admin.orders.index', [
            'orders' => Order::with('user')->withSum('items as units', 'quantity')
                ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status), fn ($q) => $q
                    // Par défaut, sans les paniers jamais payés.
                    ->where(fn ($w) => $w->whereNotNull('paid_at')->orWhere('status', Order::STATUS_AWAITING_PAYMENT)))
                ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                    ->where('number', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%")->orWhere('first_name', 'like', "%{$search}%"))))
                ->latest('id')->paginate(50)->withQueryString(),
            'counts' => Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    /** GET /admin/shop/orders/{order} */
    public function show(Order $order)
    {
        return view('shop.admin.orders.show', ['order' => $order->load(['user', 'items.variant.product.images', 'events.user', 'shipment', 'refunds', 'invoices'])]);
    }

    public function prepare(Order $order)
    {
        return $this->run(fn () => $this->orders->prepare($order, Auth::id()), 'Commande en préparation.');
    }

    public function ship(Request $request, Order $order)
    {
        $data = $request->validate([
            'carrier'         => 'required|string|max:80',
            'tracking_number' => 'nullable|string|max:80',
            'tracking_url'    => 'nullable|url:http,https|max:500',
        ], ['carrier.required' => 'Indiquez le transporteur.', 'tracking_url.url' => 'Le lien de suivi doit commencer par https://.']);

        return $this->run(fn () => $this->orders->ship($order, $data, Auth::id()), 'Commande expédiée, le client est prévenu.');
    }

    public function deliver(Order $order)
    {
        return $this->run(fn () => $this->orders->deliver($order, Auth::id()), 'Commande livrée.');
    }

    public function cancel(Request $request, Order $order)
    {
        $data = $request->validate(['reason' => 'nullable|string|max:200']);

        return $this->run(fn () => $order->isPaid()
            ? $this->orders->cancelPaid($order, $data['reason'] ?? null, Auth::id())
            : $this->orders->abandon($order, 'Annulée depuis le CMS', Auth::id()), 'Commande annulée.');
    }

    public function refund(Request $request, Order $order)
    {
        $request->merge(['amount' => Money::parse($request->input('amount'))]);
        $data = $request->validate([
            'amount'    => 'required|numeric|decimal:0,2',
            'reason'    => 'nullable|string|max:200',
            'returns'   => 'nullable|array',
            'returns.*' => 'nullable|integer|min:0',
        ], ['amount.*' => 'Indiquez un montant, par exemple 12,50.', 'returns.*' => 'Les quantités remises en stock doivent être des nombres entiers.']);

        return $this->run(fn () => $this->orders->refund($order, Money::cents($data['amount']), $data['reason'] ?? null, array_map('intval', $data['returns'] ?? []), Auth::id()), 'Remboursement fait.');
    }

    public function retryRefund(Refund $refund)
    {
        return $this->run(fn () => $this->orders->retryRefund($refund), 'Remboursement fait.');
    }

    /** GET /admin/shop/invoices */
    public function invoices()
    {
        return view('shop.admin.invoices', ['invoices' => Invoice::with('order.user')->latest('id')->paginate(50)]);
    }

    /** GET /admin/shop/invoices/{invoice} */
    public function invoice(Invoice $invoice, InvoiceService $invoices)
    {
        return $invoices->pdf($invoice)->stream($invoice->number . '.pdf');
    }

    private function run(callable $action, string $done)
    {
        try {
            $action();
        } catch (OrderException $e) {
            return back()->withInput()->withErrors(['order' => $e->getMessage()]);
        } catch (\Stripe\Exception\ApiErrorException $e) {
            report($e);

            return back()->withInput()->withErrors(['order' => 'Stripe ne répond pas. Réessayez plus tard.']);
        }

        return back()->with(['message' => $done, 'alert-type' => 'success']);
    }
}
