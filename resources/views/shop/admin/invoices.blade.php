@extends('shop.admin.layout', ['title' => 'Factures'])
@php use App\Support\Shop\Money; @endphp

@section('body')
    <div class="alert alert-warning">Numéros provisoires, en attendant Odoo. Ces documents ne remplacent pas les factures définitives.</div>
    <div class="panel panel-bordered"><div class="panel-body table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Document</th><th>Date</th><th>Commande</th><th>Client</th><th class="shop-num">HT</th><th class="shop-num">TVA</th><th class="shop-num">TTC</th></tr></thead>
            <tbody>
                @forelse ($invoices as $invoice)
                    @php $sign = $invoice->isCredit() ? '−' : ''; $to = $invoice->order->billing_address; @endphp
                    <tr>
                        <td><a href="{{ route('shop.admin.invoices.show', $invoice) }}" target="_blank"><strong>{{ $invoice->label() }}</strong></a></td>
                        <td>{{ $invoice->created_at->timezone('Europe/Paris')->format('d/m/Y') }}</td>
                        <td><a href="{{ route('shop.admin.orders.show', $invoice->order) }}">{{ $invoice->order->number }}</a></td>
                        <td>{{ $to['company'] ?: $to['name'] }}</td>
                        <td class="shop-num">{{ $sign }}{{ Money::format($invoice->total_ht) }}</td><td class="shop-num">{{ $sign }}{{ Money::format($invoice->vat) }}</td><td class="shop-num">{{ $sign }}{{ Money::format($invoice->total_ttc) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7">Aucune facture.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $invoices->links('pagination::bootstrap-4') }}
    </div></div>
@stop
