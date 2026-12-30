@extends('shop.admin.layout', ['title' => 'Commandes'])
@php use App\Models\Shop\Order; use App\Support\Shop\Money; @endphp

@section('body')
    <form class="shop-filters" method="get">
        <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Numéro, nom ou e-mail" aria-label="Rechercher">
        <select class="form-control" name="status" aria-label="Statut">
            <option value="">Tous les statuts</option>
            @foreach (Order::STATUSES as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }} ({{ $counts[$key] ?? 0 }})</option>@endforeach
        </select>
        <button class="btn btn-primary" type="submit">Filtrer</button>
    </form>
    <div class="panel panel-bordered"><div class="panel-body table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Commande</th><th>Date</th><th>Client</th><th class="shop-num">Articles</th><th class="shop-num">Total TTC</th><th>Statut</th></tr></thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td><a href="{{ route('shop.admin.orders.show', $order) }}"><strong>{{ $order->number }}</strong></a></td>
                        <td>{{ $order->created_at->timezone('Europe/Paris')->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->user ? trim($order->user->first_name . ' ' . $order->user->name) : 'Compte supprimé' }}@if ($order->shipping_address['company'])<br><small>{{ $order->shipping_address['company'] }}</small>@endif</td>
                        <td class="shop-num">{{ $order->units }}</td>
                        <td class="shop-num">{{ Money::format($order->total_ttc) }}</td>
                        <td>@include('shop.admin.orders.status')</td>
                    </tr>
                @empty
                    <tr><td colspan="6">Aucune commande.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $orders->links('pagination::bootstrap-4') }}
    </div></div>
@stop
