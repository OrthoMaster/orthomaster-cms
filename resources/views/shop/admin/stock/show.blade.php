@extends('shop.admin.layout', ['title' => 'Stock'])
@php use App\Models\Shop\StockMovement; @endphp

@section('body')
    <div class="row">
        <div class="col-md-4">
            <form class="panel panel-bordered" method="post" action="{{ route('shop.admin.stock.move', $variant) }}">
                @csrf
                <div class="panel-heading"><h4 class="panel-title">{{ $variant->fullName() }}</h4></div>
                <div class="panel-body">
                    <p>En stock : <strong id="stock-now">{{ $variant->stock }}</strong></p>
                    <div class="form-group">
                        <label for="reason">Motif</label>
                        <select class="form-control" id="reason" name="reason">
                            @foreach (StockMovement::MANUAL_REASONS as $reason)
                                <option value="{{ $reason }}" @selected(old('reason') === $reason)>{{ StockMovement::REASONS[$reason] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantité</label>
                        <input class="form-control" id="quantity" name="quantity" type="number" required value="{{ old('quantity') }}">
                        <p class="help-block">Réception et retour ajoutent, perte retire. Pour une correction, mettez un signe moins pour retirer.</p>
                    </div>
                    <div class="form-group"><label for="note">Note</label><input class="form-control" id="note" name="note" maxlength="200" value="{{ old('note') }}"></div>
                </div>
                <div class="panel-footer"><button class="btn btn-success" type="submit">Enregistrer</button> <a class="btn btn-default" href="{{ route('shop.admin.products.edit', $variant->shop_product_id) }}">Fiche produit</a></div>
            </form>
        </div>
        <div class="col-md-8">
            <div class="panel panel-bordered"><div class="panel-heading"><h4 class="panel-title">Historique</h4></div><div class="panel-body table-responsive">
                <table class="table">
                    <thead><tr><th>Date</th><th>Motif</th><th class="shop-num">Quantité</th><th class="shop-num">Stock après</th><th>Par</th><th>Note</th></tr></thead>
                    <tbody>
                        @forelse ($movements as $m)
                            <tr>
                                <td>{{ $m->created_at->timezone('Europe/Paris')->format('d/m/Y H:i') }}</td>
                                <td>{{ StockMovement::REASONS[$m->reason] ?? $m->reason }}</td>
                                <td class="shop-num">{{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}</td>
                                <td class="shop-num">{{ $m->stock_after }}</td>
                                <td>{{ $m->user ? trim($m->user->first_name . ' ' . $m->user->name) : '—' }}</td>
                                <td>{{ $m->note }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6">Aucun mouvement.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $movements->links('pagination::bootstrap-4') }}
            </div></div>
        </div>
    </div>
@stop
