@extends('shop.admin.layout', ['title' => $order->number])
@php
    use App\Models\Shop\Order;
    use App\Models\Shop\Refund;
    use App\Support\Shop\Money;
    $refundable = $order->refundableCents();
    $open = in_array($order->status, [Order::STATUS_PAID, Order::STATUS_PREPARING], true);
    $cost = $order->items->every(fn ($i) => $i->cost_ht !== null) ? $order->items->sum(fn ($i) => $i->cost_ht * $i->quantity) : null;
@endphp

@section('body')
    <h3 style="margin-top: 0">{{ $order->number }} @include('shop.admin.orders.status')</h3>
    <p>{{ $order->created_at->timezone('Europe/Paris')->format('d/m/Y H:i') }}@if ($order->user), <a href="{{ url('/admin/accounts/' . $order->user_id) }}">{{ trim($order->user->first_name . ' ' . $order->user->name) }}</a>, {{ $order->user->email }}@endif</p>

    <div class="row">
        <div class="col-md-8">
            <div class="panel panel-bordered"><div class="panel-heading"><h4 class="panel-title">Produits</h4></div><div class="panel-body table-responsive">
                <table class="table" id="order-items">
                    <thead><tr><th></th><th>Produit</th><th class="shop-num">Qté</th><th class="shop-num">Prix HT</th><th class="shop-num">Total HT</th></tr></thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>@if ($image = $item->image())<img class="shop-thumb" src="{{ $image->url() }}" alt="">@endif</td>
                                <td>{{ $item->name }}<br><small>{{ $item->sku }}</small></td>
                                <td class="shop-num">{{ $item->quantity }}@if ($item->returned_quantity)<br><small>{{ $item->returned_quantity }} remis en stock</small>@endif</td>
                                <td class="shop-num">{{ Money::format($item->unit_ht) }}</td>
                                <td class="shop-num">{{ Money::format($item->totalHt()) }}</td>
                            </tr>
                        @endforeach
                        @if ($order->discount_ht > 0)<tr><td></td><td colspan="3">Code {{ $order->promo_code }}</td><td class="shop-num">−{{ Money::format($order->discount_ht) }}</td></tr>@endif
                        <tr><td></td><td colspan="3">Livraison</td><td class="shop-num">{{ Money::format($order->shipping_ht) }}</td></tr>
                        <tr><td></td><td colspan="3">Total HT</td><td class="shop-num">{{ Money::format($order->total_ht) }}</td></tr>
                        <tr><td></td><td colspan="3">TVA</td><td class="shop-num">{{ Money::format($order->vat) }}</td></tr>
                        <tr><td></td><td colspan="3"><strong>Total TTC</strong></td><td class="shop-num"><strong>{{ Money::format($order->total_ttc) }}</strong></td></tr>
                    </tbody>
                </table>
                @if ($cost !== null)<p class="help-block">Marge sur les produits, avant livraison et remboursements : {{ Money::format($order->items_ht - $order->discount_ht - $cost) }} HT.</p>@endif
            </div></div>

            @if ($order->refunds->isNotEmpty())
                <div class="panel panel-bordered"><div class="panel-heading"><h4 class="panel-title">Remboursements</h4></div><div class="panel-body">
                    <table class="table"><tbody>
                        @foreach ($order->refunds as $refund)
                            <tr><td>{{ $refund->created_at->timezone('Europe/Paris')->format('d/m/Y H:i') }}</td><td>{{ $refund->reason }}</td><td>{{ Refund::STATUSES[$refund->status] }}</td><td class="shop-num">{{ Money::format($refund->amount_ttc) }}</td>
                                <td>@if ($refund->status === Refund::STATUS_PENDING)<form method="post" action="{{ route('shop.admin.orders.refund.retry', $refund) }}">@csrf<button class="btn btn-sm btn-primary" type="submit">Réessayer</button></form>@endif</td></tr>
                        @endforeach
                    </tbody></table>
                </div></div>
            @endif

            @if ($refundable > 0)
                <form class="panel panel-bordered" method="post" action="{{ route('shop.admin.orders.refund', $order) }}" id="refund" onsubmit="return confirm('Rembourser ' + this.amount.value + ' € au client ? Cette action est définitive.')">
                    @csrf
                    <div class="panel-heading"><h4 class="panel-title">Rembourser</h4></div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="form-group col-sm-4"><label for="amount">Montant TTC (€)</label><input class="form-control" id="amount" name="amount" inputmode="decimal" value="{{ old('amount') }}" required><p class="help-block">{{ Money::format($refundable / 100) }} au plus.</p></div>
                            <div class="form-group col-sm-8"><label for="refund-reason">Motif, visible sur l’avoir</label><input class="form-control" id="refund-reason" name="reason" maxlength="200" value="{{ old('reason') }}"></div>
                        </div>
                        <p><strong>Articles rendus à remettre en stock</strong></p>
                        @foreach ($order->items as $item)
                            @if (($left = $item->quantity - $item->returned_quantity) > 0 && $item->shop_product_variant_id)
                                <div class="shop-filters"><input class="form-control" style="width: 80px" type="number" min="0" max="{{ $left }}" name="returns[{{ $item->id }}]" id="r-{{ $item->id }}" value="{{ old("returns.{$item->id}", 0) }}"><label for="r-{{ $item->id }}" style="margin: 0">{{ $item->name }} (sur {{ $left }})</label></div>
                            @endif
                        @endforeach
                    </div>
                    <div class="panel-footer"><button class="btn btn-danger" type="submit">Rembourser</button></div>
                </form>
            @endif

            <div class="panel panel-bordered"><div class="panel-heading"><h4 class="panel-title">Historique</h4></div><div class="panel-body">
                <table class="table" id="order-events"><tbody>
                    @foreach ($order->events as $event)<tr><td style="white-space: nowrap">{{ $event->created_at->timezone('Europe/Paris')->format('d/m/Y H:i') }}</td><td>{{ $event->text }}</td><td>{{ $event->user ? trim($event->user->first_name . ' ' . $event->user->name) : '' }}</td></tr>@endforeach
                </tbody></table>
            </div></div>
        </div>

        <div class="col-md-4">
            @if ($open)
                <form class="panel panel-bordered" method="post" action="{{ route('shop.admin.orders.ship', $order) }}" id="ship">
                    @csrf
                    <div class="panel-heading"><h4 class="panel-title">Expédier</h4></div>
                    <div class="panel-body">
                        <div class="form-group"><label for="carrier">Transporteur</label><input class="form-control" id="carrier" name="carrier" maxlength="80" value="{{ old('carrier') }}" required></div>
                        <div class="form-group"><label for="tracking_number">Numéro de suivi</label><input class="form-control" id="tracking_number" name="tracking_number" maxlength="80" value="{{ old('tracking_number') }}"></div>
                        <div class="form-group"><label for="tracking_url">Lien de suivi</label><input class="form-control" id="tracking_url" name="tracking_url" type="url" maxlength="500" value="{{ old('tracking_url') }}"></div>
                        <p class="help-block">Le client reçoit un e-mail avec ces informations.</p>
                    </div>
                    <div class="panel-footer"><button class="btn btn-success" type="submit">Marquer expédiée</button></div>
                </form>
            @endif
            @if ($order->status === Order::STATUS_PAID)<form method="post" action="{{ route('shop.admin.orders.prepare', $order) }}">@csrf<button class="btn btn-primary btn-block" type="submit">Mettre en préparation</button></form>@endif
            @if ($order->status === Order::STATUS_SHIPPED)<form method="post" action="{{ route('shop.admin.orders.deliver', $order) }}">@csrf<button class="btn btn-success btn-block" type="submit">Marquer livrée</button></form>@endif

            @if ($order->shipment)
                <div class="panel panel-bordered"><div class="panel-heading"><h4 class="panel-title">Expédition</h4></div><div class="panel-body">
                    {{ $order->shipment->carrier }} {{ $order->shipment->tracking_number }}<br>Expédiée le {{ $order->shipment->shipped_at->timezone('Europe/Paris')->format('d/m/Y H:i') }}
                    @if ($order->shipment->delivered_at)<br>Livrée le {{ $order->shipment->delivered_at->timezone('Europe/Paris')->format('d/m/Y H:i') }}@endif
                    @if ($order->shipment->tracking_url)<br><a href="{{ $order->shipment->tracking_url }}" target="_blank" rel="noopener noreferrer">Suivre le colis</a>@endif
                </div></div>
            @endif
            <div class="panel panel-bordered"><div class="panel-heading"><h4 class="panel-title">Livraison</h4></div><div class="panel-body">@include('shop.partials.address', ['address' => $order->shipping_address])</div></div>
            <div class="panel panel-bordered"><div class="panel-heading"><h4 class="panel-title">Facturation</h4></div><div class="panel-body">@include('shop.partials.address', ['address' => $order->billing_address])</div></div>
            @if ($order->invoices->isNotEmpty())
                <div class="panel panel-bordered"><div class="panel-heading"><h4 class="panel-title">Documents</h4></div><div class="panel-body">@foreach ($order->invoices as $invoice)<p><a href="{{ route('shop.admin.invoices.show', $invoice) }}" target="_blank">{{ $invoice->label() }}</a></p>@endforeach</div></div>
            @endif
            @if ($open || $order->status === Order::STATUS_AWAITING_PAYMENT)
                <form class="panel panel-bordered" method="post" action="{{ route('shop.admin.orders.cancel', $order) }}" id="cancel" onsubmit="return confirm('{{ $open ? 'Annuler la commande et rembourser le client ? Cette action est définitive.' : 'Annuler cette commande ?' }}')">
                    @csrf
                    <div class="panel-heading"><h4 class="panel-title">Annuler</h4></div>
                    <div class="panel-body">
                        <p>{{ $open ? 'Rembourse tout ce qui reste dû et remet les articles en stock.' : 'Remet les articles en stock. Le client n’a pas payé.' }}</p>
                        @if ($open)<div class="form-group"><label for="cancel-reason">Motif, visible sur l’avoir</label><input class="form-control" id="cancel-reason" name="reason" maxlength="200"></div>@endif
                    </div>
                    <div class="panel-footer"><button class="btn btn-danger" type="submit">Annuler la commande</button></div>
                </form>
            @endif
        </div>
    </div>
@stop
