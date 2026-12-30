<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Shop\Category;
use App\Models\Shop\Product;
use App\Models\Shop\ProductVariant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Catalogue : recherche, filtres, tri, et fiche produit.
 */
class CatalogController extends Controller
{
    private const PER_PAGE = 24;

    /** Tranches de prix HT : clé => [libellé, min inclus, max exclu]. */
    public const PRICES = [
        'moins-25' => ['Moins de 25 €', 0, 25],
        '25-75'    => ['25 à 75 €', 25, 75],
        'plus-75'  => ['75 € et plus', 75, 1000000],
    ];

    public const SORTS = [
        'pertinence' => 'Pertinence',
        'prix'       => 'Prix croissant',
        'prix-desc'  => 'Prix décroissant',
        'nouveautes' => 'Nouveautés',
    ];

    /** GET /produits */
    public function index(Request $request)
    {
        $categories = Category::forShop();
        $filters = $this->filters($request, $categories->pluck('slug')->all());

        $query = $this->visible()->with(['activeVariants', 'images']);
        $this->applyFilters($query, $filters);
        $this->applySort($query, $filters['tri']);

        return view('shop.catalog.index', [
            'products'   => $query->paginate(self::PER_PAGE)->withQueryString(),
            'categories' => $categories,
            'filters'    => $filters,
            'title'      => $this->title($filters, $categories),
        ]);
    }

    /** GET /produits/{product:slug} */
    public function show(Request $request, Product $product)
    {
        $product->load(['category', 'activeVariants', 'images']);
        abort_unless($product->isOnline() && $product->activeVariants->isNotEmpty() && $product->category->active_flg, 404);

        $others = $this->visible()
            ->with(['activeVariants', 'images'])
            ->where('id', '!=', $product->id)
            // Même rayon d'abord, puis le reste.
            ->orderByRaw('case when shop_category_id = ? then 0 else 1 end', [$product->shop_category_id])
            ->orderBy('position')->limit(4)->get();

        return view('shop.catalog.show', [
            'product' => $product,
            'variant' => $product->activeVariants->firstWhere('id', $request->integer('v')) ?? $product->displayVariant(),
            'others'  => $others,
        ]);
    }

    /* ===================== FILTRES ===================== */

    private function visible(): Builder
    {
        return Product::online()->whereHas('category', fn ($q) => $q->where('active_flg', true));
    }

    /** Valeurs connues seulement : une adresse modifiée à la main ne casse pas la page. */
    private function filters(Request $request, array $categorySlugs): array
    {
        $list = fn (string $key, array $allowed) => array_values(array_intersect(
            array_filter((array) $request->query($key, []), 'is_string'),
            $allowed
        ));
        $sort = $request->query('tri');
        $search = $request->query('q');

        return [
            'q'     => is_string($search) ? mb_substr(trim($search), 0, 100) : '',
            'rayon' => $list('rayon', $categorySlugs),
            'prix'  => $list('prix', array_keys(self::PRICES)),
            'zone'  => $list('zone', array_keys(Product::BODY_ZONES)),
            'stock' => $request->boolean('stock'),
            'tri'   => is_string($sort) && isset(self::SORTS[$sort]) ? $sort : 'pertinence',
        ];
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        // Chaque mot doit se trouver quelque part : nom, présentation, rayon ou référence.
        foreach (preg_split('/\s+/', $filters['q'], -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $like = '%' . addcslashes($word, '%_\\') . '%';
            $query->where(fn ($q) => $q
                ->where('name', 'like', $like)
                ->orWhere('summary', 'like', $like)
                ->orWhereHas('category', fn ($c) => $c->where('name', 'like', $like))
                ->orWhereHas('variants', fn ($v) => $v->where('active_flg', true)->where(fn ($w) => $w->where('sku', 'like', $like)->orWhere('name', 'like', $like))));
        }

        if ($filters['rayon']) {
            $query->whereHas('category', fn ($q) => $q->whereIn('slug', $filters['rayon']));
        }

        if ($filters['zone']) {
            $query->where(function ($q) use ($filters) {
                foreach ($filters['zone'] as $zone) {
                    $q->orWhereJsonContains('body_zones', $zone);
                }
            });
        }

        // Prix et stock portent sur la même version : « moins de 25 € en stock » ne mélange pas deux versions.
        if ($filters['prix'] || $filters['stock']) {
            $query->whereHas('variants', function ($q) use ($filters) {
                $q->where('active_flg', true);
                if ($filters['stock']) {
                    $q->where('stock', '>', 0);
                }
                if ($filters['prix']) {
                    $q->where(function ($p) use ($filters) {
                        foreach ($filters['prix'] as $key) {
                            [, $min, $max] = self::PRICES[$key];
                            $p->orWhere(fn ($r) => $r->where('price_ht', '>=', $min)->where('price_ht', '<', $max));
                        }
                    });
                }
            });
        }
    }

    private function applySort(Builder $query, string $sort): void
    {
        $lowest = ProductVariant::selectRaw('min(price_ht)')->whereColumn('shop_product_id', 'shop_products.id')->where('active_flg', true);

        match ($sort) {
            'prix'       => $query->orderBy($lowest),
            'prix-desc'  => $query->orderByDesc($lowest),
            'nouveautes' => $query->latest(),
            default      => $query->orderByDesc('featured_flg')->orderBy('position'),
        };
        $query->orderByDesc('id');
    }

    private function title(array $filters, $categories): string
    {
        return match (true) {
            $filters['q'] !== ''           => 'Résultats pour « ' . $filters['q'] . ' »',
            count($filters['rayon']) === 1 => $categories->firstWhere('slug', $filters['rayon'][0])->name,
            default                        => 'Tous les produits',
        };
    }
}
