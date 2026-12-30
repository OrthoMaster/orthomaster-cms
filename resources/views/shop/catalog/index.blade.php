@extends('shop.layouts.app')
@php
    use App\Http\Controllers\Shop\CatalogController;
    use App\Models\Shop\Product;
    use App\Support\Shop\ShopUrl;
    $active = count($filters['rayon']) + count($filters['prix']) + count($filters['zone']) + (int) $filters['stock'];
@endphp

@section('title', $title)

@section('content')
    <div class="wrap catalog">
        <form class="filters" id="filters" method="get" action="{{ ShopUrl::to('catalog') }}" aria-label="Filtres">
            @if ($filters['q'] !== '')<input type="hidden" name="q" value="{{ $filters['q'] }}">@endif
            <fieldset>
                <legend>Rayon</legend>
                @foreach ($categories as $category)
                    <label class="tick"><input type="checkbox" name="rayon[]" value="{{ $category->slug }}" @checked(in_array($category->slug, $filters['rayon'], true))>{{ $category->name }}</label>
                @endforeach
            </fieldset>
            <fieldset>
                <legend>Prix HT</legend>
                @foreach (CatalogController::PRICES as $key => [$label])
                    <label class="tick"><input type="checkbox" name="prix[]" value="{{ $key }}" @checked(in_array($key, $filters['prix'], true))>{{ $label }}</label>
                @endforeach
            </fieldset>
            <fieldset>
                <legend>Disponibilité</legend>
                <label class="tick"><input type="checkbox" name="stock" value="1" @checked($filters['stock'])>En stock</label>
            </fieldset>
            <fieldset>
                <legend>Zone du corps</legend>
                @foreach (Product::BODY_ZONES as $key => $label)
                    <label class="tick"><input type="checkbox" name="zone[]" value="{{ $key }}" @checked(in_array($key, $filters['zone'], true))>{{ $label }}</label>
                @endforeach
            </fieldset>
            <button class="btn btn-wide filters-apply" type="submit">Afficher les résultats</button>
        </form>

        <div class="results">
            <div class="results-head">
                <div>
                    <h1>{{ $title }}</h1>
                    <p class="muted" role="status">{{ $products->total() }} produit{{ $products->total() > 1 ? 's' : '' }}
                        @if ($active || $filters['q'] !== '') · <a href="{{ ShopUrl::to('catalog') }}">Tout effacer</a>@endif</p>
                </div>
                <div class="results-tools">
                    <button class="btn btn-second filters-toggle" type="button" aria-controls="filters" aria-expanded="false">Filtrer{{ $active ? " ($active)" : '' }}</button>
                    <label class="sort"><span>Trier par</span>
                        <select name="tri" form="filters">
                            @foreach (CatalogController::SORTS as $key => $label)<option value="{{ $key }}" @selected($filters['tri'] === $key)>{{ $label }}</option>@endforeach
                        </select>
                    </label>
                </div>
            </div>

            @if ($products->isEmpty())
                <div class="empty">
                    <h2>Aucun produit ne correspond</h2>
                    <p>Essayez un autre mot ou retirez un filtre.</p>
                    <a class="btn" href="{{ ShopUrl::to('catalog') }}">Voir tous les produits</a>
                </div>
            @else
                <div class="cards">@foreach ($products as $product) @include('shop.partials.product-card') @endforeach</div>
                @if ($products->hasPages())
                    <nav class="pages" aria-label="Pages">
                        @if ($products->previousPageUrl())<a class="btn btn-second" rel="prev" href="{{ $products->previousPageUrl() }}">Précédent</a>@endif
                        <span>Page {{ $products->currentPage() }} sur {{ $products->lastPage() }}</span>
                        @if ($products->nextPageUrl())<a class="btn btn-second" rel="next" href="{{ $products->nextPageUrl() }}">Suivant</a>@endif
                    </nav>
                @endif
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        (function () {
            var form = document.getElementById('filters'), toggle = document.querySelector('.filters-toggle');
            var wide = window.matchMedia('(min-width: 761px)');
            toggle.addEventListener('click', function () {
                var open = form.classList.toggle('open');
                toggle.setAttribute('aria-expanded', open);
                if (open) form.querySelector('input:not([type=hidden])').focus();
            });
            // Ordinateur : effet immédiat. Téléphone : on choisit plusieurs filtres, puis on valide.
            form.addEventListener('change', function () { if (wide.matches) form.submit(); });
            // Le tri est hors du formulaire (attribut form) : son changement n'y remonte pas.
            document.querySelector('select[name=tri]').addEventListener('change', function () { form.submit(); });
        })();
    </script>
@endsection
