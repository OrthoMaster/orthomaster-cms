@extends('shop.admin.layout', ['title' => $product->exists ? $product->name : 'Nouveau produit'])
@php
    use App\Models\Shop\Product;
    $rows = old('variants', $product->variants->where('active_flg', true)->map->only(['id', 'name', 'sku', 'price_ht', 'cost_ht', 'stock', 'stock_alert'])->values()->all());
    if (!$rows) { $rows = [['stock_alert' => 3]]; }
    $zones = old('body_zones', $product->body_zones ?? []);
@endphp

@section('actions')
    @if ($product->exists && $product->isOnline())
        <a class="btn btn-primary" href="{{ url('/shop/produits/' . $product->slug) }}" target="_blank" rel="noopener">Voir dans la boutique</a>
    @endif
@stop

@section('body')
    <form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('shop.admin.products.update', $product) : route('shop.admin.products.store') }}">
        @csrf
        @if ($product->exists) @method('PUT') @endif

        <div class="row">
            <div class="col-md-8">
                <div class="panel panel-bordered">
                    <div class="panel-heading"><h4 class="panel-title">Produit</h4></div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label for="name">Nom</label>
                            <input class="form-control" id="name" name="name" maxlength="150" required value="{{ old('name', $product->name) }}">
                        </div>
                        <div class="form-group">
                            <label for="summary">Phrase de présentation</label>
                            <textarea class="form-control" id="summary" name="summary" rows="2" maxlength="300">{{ old('summary', $product->summary) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="5">{{ old('description', $product->description) }}</textarea>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="box_items">Dans la boîte <small>(un élément par ligne)</small></label>
                                <textarea class="form-control" id="box_items" name="box_items" rows="4">{{ old('box_items', implode("\n", $product->box_items ?? [])) }}</textarea>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="specs">Caractéristiques <small>(Nom : valeur, une par ligne)</small></label>
                                <textarea class="form-control" id="specs" name="specs" rows="4" placeholder="Dimensions : 40 × 30 × 25 cm">{{ old('specs', collect($product->specs ?? [])->map(fn ($s) => $s['name'] . ' : ' . $s['value'])->join("\n")) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="panel panel-bordered">
                    <div class="panel-heading"><h4 class="panel-title">Versions, prix et stock</h4></div>
                    <div class="panel-body">
                        <p>Une seule ligne si le produit existe en une version. Prix hors taxes ; le prix d'achat n'est jamais montré aux clients.</p>
                        <div class="table-responsive">
                            <table class="table" id="variants">
                                <thead><tr><th>Nom</th><th>Référence</th><th>Prix HT (€)</th><th>Achat HT (€)</th><th>Stock</th><th>Alerte à</th><th></th></tr></thead>
                                <tbody>
                                    @foreach ($rows as $i => $row)
                                        @include('shop.admin.products.variant-row', ['i' => $i, 'row' => $row])
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-default" id="add-variant">Ajouter une version</button>
                        <template id="variant-template">@include('shop.admin.products.variant-row', ['i' => '__i__', 'row' => ['stock_alert' => 3]])</template>
                    </div>
                </div>

                <div class="panel panel-bordered">
                    <div class="panel-heading"><h4 class="panel-title">Images</h4></div>
                    <div class="panel-body">
                        @if ($product->images->isNotEmpty())
                            <table class="table">
                                <thead><tr><th></th><th>Ordre</th><th>Version</th><th>Supprimer</th></tr></thead>
                                <tbody>
                                    @foreach ($product->images as $image)
                                        <tr>
                                            <td><img class="shop-thumb" style="width: 90px; height: 90px" src="{{ $image->url() }}" alt=""></td>
                                            <td><input class="form-control" style="width: 80px" type="number" min="0" name="current[{{ $image->id }}][position]" value="{{ $image->position }}" aria-label="Ordre"></td>
                                            <td>
                                                <select class="form-control" name="current[{{ $image->id }}][variant]" aria-label="Version montrée">
                                                    <option value="">Toutes</option>
                                                    @foreach ($product->variants->where('active_flg', true)->whereNotNull('name') as $variant)
                                                        <option value="{{ $variant->id }}" @selected($image->shop_product_variant_id === $variant->id)>{{ $variant->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td><input type="checkbox" name="current[{{ $image->id }}][delete]" value="1" aria-label="Supprimer cette image"></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                        <div class="form-group">
                            <label for="images">Ajouter des images <small>(JPG, PNG ou WebP, 8 Mo max.)</small></label>
                            <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/png,image/webp">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="panel panel-bordered">
                    <div class="panel-heading"><h4 class="panel-title">Publication</h4></div>
                    <div class="panel-body">
                        <div class="form-group">
                            <label for="status">État</label>
                            <select class="form-control" id="status" name="status">
                                <option value="draft" @selected(old('status', $product->status) === 'draft')>Brouillon (invisible)</option>
                                <option value="online" @selected(old('status', $product->status) === 'online')>En ligne</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="category">Rayon</label>
                            <select class="form-control" id="category" name="shop_category_id" required>
                                <option value="">Choisir…</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('shop_category_id', $product->shop_category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @if ($categories->isEmpty())<p class="help-block">Créez d'abord un <a href="{{ route('shop.admin.categories.index') }}">rayon</a>.</p>@endif
                        </div>
                        <div class="form-group">
                            <label for="vat_rate">TVA</label>
                            <select class="form-control" id="vat_rate" name="vat_rate">
                                @foreach (['20' => '20 %', '10' => '10 %', '5.5' => '5,5 %', '2.1' => '2,1 %', '0' => '0 %'] as $rate => $label)
                                    <option value="{{ $rate }}" @selected((float) old('vat_rate', $product->vat_rate) === (float) $rate)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="position">Ordre d'affichage</label>
                            <input class="form-control" id="position" name="position" type="number" min="0" value="{{ old('position', $product->position ?? 0) }}">
                        </div>
                        <div class="checkbox"><label><input type="checkbox" name="featured_flg" value="1" @checked(old('_token') ? old('featured_flg') : $product->featured_flg)> Mettre en avant sur l'accueil</label></div>
                    </div>
                    <div class="panel-footer"><button class="btn btn-success" type="submit">Enregistrer</button></div>
                </div>

                <div class="panel panel-bordered">
                    <div class="panel-heading"><h4 class="panel-title">Zone du corps <small>(filtre du catalogue)</small></h4></div>
                    <div class="panel-body">
                        @foreach (Product::BODY_ZONES as $key => $label)
                            <div class="checkbox" style="margin: 4px 0"><label><input type="checkbox" name="body_zones[]" value="{{ $key }}" @checked(in_array($key, $zones, true))> {{ $label }}</label></div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </form>

    @if ($product->exists)
        <form method="post" action="{{ route('shop.admin.products.destroy', $product) }}" onsubmit="return confirm('Supprimer ce produit ? Il disparaît de la boutique.')">
            @csrf @method('DELETE')
            <button class="btn btn-danger" type="submit">Supprimer le produit</button>
        </form>
    @endif
@stop

@section('javascript')
    <script>
        (function () {
            var body = document.querySelector('#variants tbody');
            var next = {{ count($rows) + 1000 }};
            document.getElementById('add-variant').addEventListener('click', function () {
                var html = document.getElementById('variant-template').innerHTML.replace(/__i__/g, next++);
                body.insertAdjacentHTML('beforeend', html);
                body.lastElementChild.querySelector('input:not([type=hidden])').focus();
            });
            body.addEventListener('click', function (e) {
                var button = e.target.closest('.remove-variant');
                if (!button) return;
                if (body.children.length === 1) { alert('Le produit doit garder au moins une version.'); return; }
                button.closest('tr').remove();
            });
        })();
    </script>
@stop
