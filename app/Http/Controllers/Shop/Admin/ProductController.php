<?php

namespace App\Http\Controllers\Shop\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop\Category;
use App\Models\Shop\Product;
use App\Models\Shop\ProductImage;
use App\Models\Shop\ProductVariant;
use App\Services\Shop\ProductImageService;
use App\Services\Shop\StockService;
use App\Support\Shop\ProductOptions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Produits de la boutique (CMS) : fiche, variantes, images. */
class ProductController extends Controller
{
    private const MAX_IMAGES = 10;

    public function __construct(private ProductImageService $images, private StockService $stock)
    {
    }

    /* ===================== LISTE ===================== */

    /** GET /admin/shop/products */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $products = Product::with(['category', 'variants', 'images'])
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$search}%")
                ->orWhereHas('variants', fn ($v) => $v->where('sku', 'like', "%{$search}%"))))
            ->when($request->integer('category'), fn ($q, $id) => $q->where('shop_category_id', $id))
            ->when(in_array($request->query('status'), [Product::STATUS_DRAFT, Product::STATUS_ONLINE], true), fn ($q) => $q->where('status', $request->query('status')))
            ->orderBy('position')->orderByDesc('id')
            ->paginate(30)->withQueryString();

        return view('shop.admin.products.index', [
            'products'   => $products,
            'categories' => Category::ordered()->get(),
        ]);
    }

    /* ===================== FICHE ===================== */

    /** GET /admin/shop/products/create */
    public function create()
    {
        return $this->form(new Product(['vat_rate' => 20, 'status' => Product::STATUS_DRAFT]));
    }

    /** POST /admin/shop/products */
    public function store(Request $request)
    {
        return $this->save($request, new Product());
    }

    /** GET /admin/shop/products/{product}/edit */
    public function edit(Product $product)
    {
        return $this->form($product);
    }

    /** PUT /admin/shop/products/{product} */
    public function update(Request $request, Product $product)
    {
        return $this->save($request, $product);
    }

    /** DELETE /admin/shop/products/{product} */
    public function destroy(Product $product)
    {
        // Suppression douce : les commandes passées gardent leur lien.
        $product->update(['status' => Product::STATUS_DRAFT]);
        $product->delete();

        return redirect()->route('shop.admin.products.index')->with(['message' => 'Produit supprimé.', 'alert-type' => 'success']);
    }

    private function form(Product $product)
    {
        return view('shop.admin.products.form', [
            'product'    => $product->load(['variants', 'images']),
            'categories' => Category::ordered()->get(),
        ]);
    }

    /* ===================== ENREGISTREMENT ===================== */

    private function save(Request $request, Product $product)
    {
        // « 12,50 » est la saisie naturelle ici.
        // Les combinaisons décochées ne sont pas en vente : leurs champs vides ne comptent pas.
        $request->merge(['variants' => collect($request->input('variants', []))->filter(fn ($v) => !empty($v['active']))->map(fn ($v) => array_merge((array) $v, [
            'price_ht' => self::decimal($v['price_ht'] ?? null),
            'cost_ht'  => self::decimal($v['cost_ht'] ?? null),
        ]))->all()]);

        $data = $request->validate([
            'name'                   => 'required|string|max:150',
            'shop_category_id'       => 'required|exists:shop_categories,id',
            'summary'                => 'nullable|string|max:300',
            'description'            => 'nullable|string|max:10000',
            'box_items'              => 'nullable|string|max:3000',
            'specs'                  => 'nullable|string|max:3000',
            'body_zones'             => 'nullable|array',
            'body_zones.*'           => Rule::in(array_keys(Product::BODY_ZONES)),
            'vat_rate'               => ['required', Rule::in(['20', '10', '5.5', '2.1', '0'])],
            'status'                 => ['required', Rule::in([Product::STATUS_DRAFT, Product::STATUS_ONLINE])],
            'position'               => 'nullable|integer|min:0|max:9999',
            'variants'               => 'required|array|min:1|max:100',
            'variants.*.id'          => 'nullable|integer',
            'variants.*.keys'        => 'nullable|string|max:60',
            'variants.*.sku'         => 'nullable|string|max:60|distinct:ignore_case',
            'variants.*.price_ht'    => 'required|numeric|min:0.01|max:99999',
            'variants.*.cost_ht'     => 'nullable|numeric|min:0|max:99999',
            'variants.*.stock'       => 'nullable|integer|min:0|max:99999',
            'variants.*.stock_alert' => 'nullable|integer|min:0|max:99999',
            'images'                 => 'nullable|array|max:' . self::MAX_IMAGES,
            'images.*'               => ProductImageService::rules(),
            'current'                => 'nullable|array',
        ], [
            'name.required'                => 'Indiquez le nom du produit.',
            'shop_category_id.required'    => 'Choisissez un rayon.',
            'variants.required'            => 'Le produit doit avoir au moins une version en vente.',
            'variants.max'                 => 'Trop de combinaisons : 100 au maximum.',
            'variants.*.price_ht.required' => 'Indiquez le prix HT de chaque version.',
            'variants.*.price_ht.numeric'  => 'Le prix HT doit être un nombre.',
            'variants.*.price_ht.min'      => 'Le prix HT doit être supérieur à 0.',
            'variants.*.cost_ht.numeric'   => 'Le prix d’achat doit être un nombre.',
            'variants.*.sku.distinct'      => 'Deux versions ont la même référence.',
            'images.*.mimes'               => 'Images : JPG, PNG ou WebP.',
            'images.*.max'                 => 'Chaque image doit faire 8 Mo au maximum.',
            'images.*.uploaded'            => 'Une image n’a pas pu être envoyée (trop lourde pour le serveur ?).',
        ]);

        $options = ProductOptions::fromJson($request->input('options'));
        $data['variants'] = $this->combine($options, $data['variants']);
        $this->checkSkus($data['variants']);

        // Les fichiers partent avant la transaction : un envoi lent ne doit pas garder la base verrouillée.
        $paths = array_map(fn ($file) => $this->images->store($file, 'produits'), $request->file('images', []));
        $removed = [];

        DB::transaction(function () use ($request, $product, $data, $options, $paths, &$removed) {
            $product->fill([
                'shop_category_id' => $data['shop_category_id'],
                'name'             => trim($data['name']),
                'summary'          => $data['summary'] ?? null,
                'description'      => $data['description'] ?? null,
                'box_items'        => self::lines($data['box_items'] ?? null),
                'specs'            => self::specs($data['specs'] ?? null),
                'body_zones'       => array_values($data['body_zones'] ?? []),
                'options'          => $options,
                'vat_rate'         => $data['vat_rate'],
                'status'           => $data['status'],
                'featured_flg'     => $request->boolean('featured_flg'),
                'position'         => $data['position'] ?? 0,
            ]);
            // L'adresse ne change plus une fois créée : un lien déjà partagé reste valable.
            $product->slug ??= Product::uniqueSlug($product->name);
            $product->save();

            $this->saveVariants($product, array_values($data['variants']));
            $removed = $this->saveImages($product, $request->input('current', []), $paths, $options);
        });

        array_map([ProductImage::class, 'deleteFile'], $removed);

        return redirect()->route('shop.admin.products.edit', $product)->with(['message' => 'Produit enregistré.', 'alert-type' => 'success']);
    }

    /** Rattache chaque ligne à sa combinaison (« Blanc, M ») et refuse les doublons. */
    private function combine(array $options, array $rows): array
    {
        $seen = [];

        return array_values(array_map(function ($row) use ($options, &$seen) {
            $keys = array_values(array_filter(explode('|', (string) ($row['keys'] ?? ''))));
            $labels = ProductOptions::labels($options, $keys);
            if ($labels === null || isset($seen[implode('|', $keys)])) {
                throw ValidationException::withMessages(['variants' => 'Les versions ne correspondent plus aux choix. Rechargez la page et recommencez.']);
            }
            $seen[implode('|', $keys)] = true;

            return ['option_keys' => $keys, 'name' => implode(', ', $labels) ?: null] + $row;
        }, $rows));
    }

    private function checkSkus(array $variants): void
    {
        foreach ($variants as $variant) {
            $sku = trim((string) ($variant['sku'] ?? ''));
            if ($sku !== '' && ProductVariant::where('sku', $sku)->when($variant['id'] ?? null, fn ($q, $id) => $q->where('id', '!=', $id))->exists()) {
                throw ValidationException::withMessages(['variants' => "La référence « {$sku} » est déjà utilisée."]);
            }
        }
    }

    private function saveVariants(Product $product, array $rows): void
    {
        $kept = [];

        foreach ($rows as $position => $row) {
            // Recherche dans ce produit seulement : un identifiant d'un autre produit serait ignoré.
            $variant = !empty($row['id']) ? $product->variants()->find($row['id']) : null;
            $isNew = !$variant;
            $variant ??= new ProductVariant(['shop_product_id' => $product->id]);

            $variant->fill([
                'name'        => $row['name'],
                'option_keys' => $row['option_keys'],
                'sku'         => trim((string) ($row['sku'] ?? '')) ?: null,
                'price_ht'    => $row['price_ht'],
                'cost_ht'     => $row['cost_ht'] ?? null,
                'stock_alert' => $row['stock_alert'] ?? 3,
                'position'    => $position,
                'active_flg'  => true,
            ])->save();

            if ($isNew && !empty($row['stock'])) {
                $this->stock->move($variant->id, (int) $row['stock'], 'initial', null, Auth::id());
            }

            $kept[] = $variant->id;
        }

        // Une version retirée est désactivée, pas supprimée : son journal de stock et ses ventes restent lisibles.
        foreach ($product->variants()->whereNotIn('id', $kept)->get() as $variant) {
            if (!$variant->movements()->exists()) {
                $variant->delete();
                continue;
            }
            // Combinaison qui n'existe plus : sa référence redevient libre.
            $gone = ProductOptions::labels($product->options ?? [], $variant->option_keys ?? []) === null;
            $variant->update(['active_flg' => false] + ($gone ? ['sku' => null] : []));
        }
    }

    /** @return string[] fichiers à supprimer après l'enregistrement */
    private function saveImages(Product $product, array $current, array $paths, array $options): array
    {
        $removed = [];
        $keys = collect($options)->pluck('values')->collapse()->pluck('key')->all();

        foreach ($product->images()->get() as $image) {
            $row = $current[$image->id] ?? null;
            if (!$row) {
                continue;
            }

            if (!empty($row['delete'])) {
                $removed[] = $image->path;
                $image->delete();
                continue;
            }

            $image->update([
                'position'   => max(0, (int) ($row['position'] ?? 0)),
                'option_key' => in_array($row['option'] ?? '', $keys, true) ? $row['option'] : null,
            ]);
        }

        $position = (int) $product->images()->max('position');
        foreach ($paths as $path) {
            ProductImage::create(['shop_product_id' => $product->id, 'path' => $path, 'position' => ++$position]);
        }

        return $removed;
    }

    /* ===================== SAISIE ===================== */

    private static function decimal(mixed $value): ?string
    {
        $value = str_replace([',', ' ', "\u{00A0}", "\u{202F}", '€'], ['.', '', '', '', ''], trim((string) $value));

        return $value === '' ? null : $value;
    }

    /** Une ligne = un élément. */
    private static function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $text)), fn ($line) => $line !== ''));
    }

    /** « Nom : valeur » par ligne. */
    private static function specs(?string $text): array
    {
        return array_map(function ($line) {
            [$name, $value] = array_pad(array_map('trim', explode(':', $line, 2)), 2, '');

            return ['name' => $name, 'value' => $value];
        }, self::lines($text));
    }
}
