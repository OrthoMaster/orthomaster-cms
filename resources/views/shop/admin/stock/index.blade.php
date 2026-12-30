@extends('shop.admin.layout', ['title' => 'Stock'])

@section('body')
    <form class="shop-filters" method="get">
        <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Nom ou référence" aria-label="Rechercher">
        <label style="margin: 0"><input type="checkbox" name="low" value="1" @checked(request('low'))> Stock bas seulement</label>
        <button class="btn btn-primary" type="submit">Filtrer</button>
    </form>
    <div class="panel panel-bordered"><div class="panel-body table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Produit</th><th>Référence</th><th class="shop-num">Stock</th><th class="shop-num">Alerte à</th><th></th></tr></thead>
            <tbody>
                @forelse ($variants as $variant)
                    <tr>
                        <td>{{ $variant->fullName() }}</td>
                        <td>{{ $variant->sku ?? '—' }}</td>
                        <td class="shop-num"><strong>{{ $variant->stock }}</strong>
                            @if (!$variant->inStock())<span class="label label-danger">rupture</span>@elseif ($variant->isLow())<span class="label label-warning">bas</span>@endif</td>
                        <td class="shop-num">{{ $variant->stock_alert }}</td>
                        <td class="shop-num"><a class="btn btn-sm btn-primary" href="{{ route('shop.admin.stock.show', $variant) }}">Ajuster</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5">Aucun résultat.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $variants->links('pagination::bootstrap-4') }}
    </div></div>
@stop
