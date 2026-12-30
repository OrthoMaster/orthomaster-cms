@extends('shop.admin.layout', ['title' => $product->exists ? $product->name : 'Nouveau produit'])
@php
    use App\Models\Shop\Product;
    use App\Support\Shop\ProductOptions;
    $options = old('options') !== null ? (json_decode((string) old('options'), true) ?: []) : ($product->options ?? []);
    // Toutes les variantes connues, désactivées comprises : les recocher retrouve leur stock.
    $rows = $product->variants->map(fn ($v) => ['keys' => implode('|', $v->option_keys ?? []), 'active' => $v->active_flg] + $v->only(['id', 'sku', 'price_ht', 'cost_ht', 'stock', 'stock_alert']))->all();
    if (is_array(old('variants'))) {
        $typed = collect(old('variants'))->map(fn ($v) => ['active' => true] + $v)->values();
        $rows = array_merge($typed->all(), collect($rows)->map(fn ($v) => ['active' => false] + $v)->whereNotIn('id', $typed->pluck('id')->filter()->map(fn ($id) => (int) $id))->values()->all());
    }
    $editor = ['options' => $options, 'rows' => $rows, 'isNew' => !$rows, 'displays' => ProductOptions::DISPLAYS, 'maxOptions' => ProductOptions::MAX_OPTIONS, 'stockUrl' => route('shop.admin.stock.show', 0)];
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
                    <div class="panel-heading"><h4 class="panel-title">Choix du client</h4></div>
                    <div class="panel-body">
                        <p>Couleur, taille, matière… Laissez vide si le produit existe en un seul modèle.</p>
                        <input type="hidden" name="options" id="options-json">
                        <div id="options"></div>
                        <button type="button" class="btn btn-default" id="add-option">Ajouter un choix</button>
                        <datalist id="option-names">@foreach (['Couleur', 'Taille', 'Matière', 'Côté', 'Format', 'Modèle'] as $name)<option value="{{ $name }}">@endforeach</datalist>
                    </div>
                </div>

                <div class="panel panel-bordered">
                    <div class="panel-heading"><h4 class="panel-title">Prix et stock</h4></div>
                    <div class="panel-body">
                        <p>Prix hors taxes. Le prix d'achat n'est jamais montré aux clients. <span id="combo-help">Décochez une combinaison que vous ne vendez pas.</span></p>
                        <div class="table-responsive">
                            <table class="table" id="variants">
                                <thead><tr><th class="combo">Vendu</th><th class="combo">Version</th><th>Référence</th><th>Prix HT (€)</th><th>Achat HT (€)</th><th>Stock</th><th>Alerte à</th></tr></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <button type="button" class="btn btn-default combo" id="copy-price">Mettre le premier prix partout</button>
                    </div>
                </div>

                <div class="panel panel-bordered">
                    <div class="panel-heading"><h4 class="panel-title">Images</h4></div>
                    <div class="panel-body">
                        @if ($product->images->isNotEmpty())
                            <table class="table">
                                <thead><tr><th></th><th>Ordre</th><th>Montre</th><th>Supprimer</th></tr></thead>
                                <tbody>
                                    @foreach ($product->images as $image)
                                        <tr>
                                            <td><img class="shop-thumb" style="width: 90px; height: 90px" src="{{ $image->url() }}" alt=""></td>
                                            <td><input class="form-control" style="width: 80px" type="number" min="0" name="current[{{ $image->id }}][position]" value="{{ $image->position }}" aria-label="Ordre"></td>
                                            <td>
                                                <select class="form-control" name="current[{{ $image->id }}][option]" aria-label="Choix montré">
                                                    <option value="">Tous</option>
                                                    @foreach ($product->options ?? [] as $option)
                                                        @foreach ($option['values'] as $value)
                                                            <option value="{{ $value['key'] }}" @selected($image->option_key === $value['key'])>{{ $option['name'] }} : {{ $value['label'] }}</option>
                                                        @endforeach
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
        window.shopProduct = @json($editor);
    </script>
    <script src="{{ \App\Support\Shop\ShopUrl::asset('admin-product.js') }}"></script>
@stop

@section('shop_css')
    <style>
        .option-box { margin-bottom: 14px; padding: 14px; border: 1px solid #e4eaec; border-radius: 4px; }
        .option-head, .option-values { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        .option-head { margin-bottom: 12px; }
        .option-head .form-control { width: 200px; }
        .option-value { display: flex; align-items: center; gap: 4px; }
        .option-value input[type=text] { width: 130px; }
        .option-value input[type=color] { width: 38px; height: 34px; padding: 2px; border: 1px solid #e4eaec; border-radius: 3px; background: #fff; }
        .option-value button { border: 0; background: none; font-size: 20px; line-height: 1; color: #888; }
        #variants .off td:not(:first-child) { opacity: .4; }
        .simple .combo, #add-option[hidden] { display: none; }
    </style>
@stop
