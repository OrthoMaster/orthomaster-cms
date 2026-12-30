@extends('shop.admin.layout', ['title' => 'Produits'])
@php use App\Support\Shop\Money; @endphp

@section('actions')
    <a href="{{ route('shop.admin.products.create') }}" class="btn btn-success"><i class="voyager-plus"></i> Nouveau produit</a>
@stop

@section('body')
    <form class="shop-filters" method="get">
        <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Nom ou référence" aria-label="Rechercher">
        <select class="form-control" name="category" aria-label="Rayon">
            <option value="">Tous les rayons</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select class="form-control" name="status" aria-label="État">
            <option value="">Tous les états</option>
            <option value="online" @selected(request('status') === 'online')>En ligne</option>
            <option value="draft" @selected(request('status') === 'draft')>Brouillon</option>
        </select>
        <button class="btn btn-primary" type="submit">Filtrer</button>
    </form>

    <div class="panel panel-bordered">
        <div class="panel-body table-responsive">
            <table class="table table-hover">
                <thead><tr><th></th><th>Produit</th><th>Rayon</th><th class="shop-num">Prix HT</th><th class="shop-num">Stock</th><th>État</th><th></th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        @php $variants = $product->variants->where('active_flg', true); @endphp
                        <tr>
                            <td>@if ($image = $product->images->first())<img class="shop-thumb" src="{{ $image->url() }}" alt="">@endif</td>
                            <td><a href="{{ route('shop.admin.products.edit', $product) }}"><strong>{{ $product->name }}</strong></a>
                                @if ($variants->count() > 1)<br><small>{{ $variants->pluck('name')->join(', ') }}</small>@endif</td>
                            <td>{{ $product->category->name }}</td>
                            <td class="shop-num">{{ $variants->isEmpty() ? '—' : ($product->hasSeveralPrices() ? 'dès ' : '') . Money::format($variants->min('price_ht')) }}</td>
                            <td class="shop-num">{{ $variants->sum('stock') }}
                                @if ($variants->contains(fn ($v) => $v->isLow()))<span class="label label-warning">bas</span>@endif</td>
                            <td><span class="label label-{{ $product->isOnline() ? 'success' : 'default' }}">{{ $product->isOnline() ? 'En ligne' : 'Brouillon' }}</span></td>
                            <td class="shop-num"><a class="btn btn-sm btn-primary" href="{{ route('shop.admin.products.edit', $product) }}">Modifier</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Aucun produit. <a href="{{ route('shop.admin.products.create') }}">Créer le premier</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
            {{ $products->links('pagination::bootstrap-4') }}
        </div>
    </div>
@stop
