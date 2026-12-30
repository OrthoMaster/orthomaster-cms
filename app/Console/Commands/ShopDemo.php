<?php

namespace App\Console\Commands;

use App\Models\Shop\Category;
use App\Models\Shop\Product;
use App\Models\Shop\ProductImage;
use App\Models\Shop\ProductVariant;
use App\Services\Shop\StockService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * php artisan shop:demo            crée les 6 rayons et 13 produits d'exemple (références DEMO-…)
 * php artisan shop:demo --remove   les retire
 * En local seulement. Prix et produits sont inventés.
 */
class ShopDemo extends Command
{
    protected $signature = 'shop:demo {--remove : Retire les produits d’exemple}';

    protected $description = 'Produits d’exemple de la boutique (local)';

    /** nom => image */
    private const CATEGORIES = [
        'Présentoirs'           => 'presentoir',
        'Affiches et fiches'    => 'affiche',
        'Outils de formation'   => 'cartes',
        'Modèles anatomiques'   => 'cervical',
        'Vitrine et décoration' => 'vitro',
        'Kits OrthoMaster'      => 'kit',
    ];

    /** [rayon, nom, présentation, zones, images (nom => valeur montrée), versions [valeurs, prix, achat, stock], choix (nom => [affichage, valeurs (libellé => couleur)])] */
    private const PRODUCTS = [
        ['Présentoirs', 'Présentoir de comptoir à 3 niveaux', 'Trois niveaux pour exposer orthèses, boîtes et échantillons à hauteur de regard, au comptoir ou en vitrine.', [], ['presentoir' => 'Blanc', 'presentoir-vide' => 'Blanc', 'presentoir-bois' => 'Bois', 'presentoir-bois-vide' => 'Bois'], [['Blanc', 65, 28, 12], ['Bois', 79, 36, 2]], ['Finition' => ['photo', ['Blanc' => null, 'Bois' => null]]]],
        ['Affiches et fiches', 'Affiche anatomique du genou', 'Os, ligaments et ménisques légendés, à accrocher dans l’espace conseil.', ['genou'], ['affiche'], [['40 × 60 cm', 12.50, 3.20, 40], ['60 × 80 cm', 19, 5.10, 15]], ['Format' => ['button', ['40 × 60 cm' => null, '60 × 80 cm' => null]]]],
        ['Modèles anatomiques', 'Modèle de genou avec muscles et ligaments', 'Muscles, os et ligaments sur une même pièce, pour montrer au patient l’origine de sa douleur.', ['genou'], ['genou', 'gen-lat', 'gen-med'], [['', 89, 34, 8]]],
        ['Outils de formation', 'Jeu de cartes quiz pour l’équipe', 'Des questions courtes sur l’orthopédie, pour réviser en équipe pendant une pause.', [], ['cartes'], [['', 19, 6, 25]]],
        ['Présentoirs', 'Jambe d’exposition pour orthèses', 'Présente une genouillère ou une chevillère en volume, telle que le patient la portera.', ['genou', 'cheville'], ['jambe-expo'], [['', 95, 41, 5]]],
        ['Affiches et fiches', 'Lot de fiches conseil plastifiées', 'Des fiches solides à garder au comptoir : rachis, main, pied.', ['rachis', 'main', 'pied'], ['fiches'], [['', 24, 7.50, 30]]],
        ['Présentoirs', 'Support de tablette pour comptoir', 'Tient une tablette face au patient pour lancer une vidéo pendant le conseil.', [], ['tablette'], [['', 48, 19, 0]]],
        ['Kits OrthoMaster', 'Kit genou : modèle, fiche et vidéo', 'Un modèle de genou, sa fiche explicative et un QR code vers la vidéo OrthoMaster.', ['genou'], ['kit'], [['', 149, 58, 6]]],
        ['Présentoirs', 'Porte-brochures à 3 cases', 'Trois formats de brochures, visibles et faciles à prendre.', [], ['brochures'], [['', 22, 8, 18]]],
        ['Vitrine et décoration', 'Sticker de vitrine Conseil orthopédie', 'Annonce le conseil en orthopédie dès l’entrée de la pharmacie.', [], ['vitro'], [['', 9, 2.10, 60]]],
        ['Modèles anatomiques', 'Modèle osseux du pied', 'Tous les os du pied et de la cheville, assemblés.', ['pied', 'cheville'], ['pied'], [['', 49, 17, 10]]],
        ['Modèles anatomiques', 'Modèle de rachis cervical', 'Vertèbres, muscles et nerfs du cou.', ['rachis'], ['cervical'], [['', 75, 29, 3]]],
        ['Présentoirs', 'Bac de rangement empilable', 'Range les petites orthèses sous le comptoir. Les bacs d’une même taille s’empilent.', [], ['bac-blanc' => 'Blanc', 'bac-petrole' => 'Pétrole', 'bac-orange' => 'Orange'], [
            ['Blanc|Petit', 9, 3.10, 30], ['Blanc|Moyen', 14, 4.90, 24], ['Blanc|Grand', 19, 6.80, 12],
            ['Pétrole|Petit', 9, 3.10, 18], ['Pétrole|Moyen', 14, 4.90, 0], ['Pétrole|Grand', 19, 6.80, 3],
            ['Orange|Petit', 9, 3.10, 20], ['Orange|Moyen', 14, 4.90, 9],
        ], ['Couleur' => ['color', ['Blanc' => '#F4F1EA', 'Pétrole' => '#24606F', 'Orange' => '#FF9600']], 'Taille' => ['button', ['Petit' => null, 'Moyen' => null, 'Grand' => null]]]],
    ];

    public function handle(StockService $stock): int
    {
        if (!app()->environment('local', 'testing') || !ShopDoctor::isLocalDatabase()) {
            $this->error('Refusé : seulement en local.');

            return self::FAILURE;
        }

        $existing = Product::withTrashed()->whereHas('variants', fn ($q) => $q->where('sku', 'like', 'DEMO-%'))->get();

        if ($this->option('remove')) {
            DB::transaction(function () use ($existing) {
                $existing->each->forceDelete();
                Category::whereIn('name', array_keys(self::CATEGORIES))->where('image', 'like', ProductImage::DEMO_PREFIX . '%')->whereDoesntHave('products', fn ($q) => $q->withTrashed())->delete();
            });
            $this->info($existing->count() . ' produit(s) d’exemple retiré(s).');

            return self::SUCCESS;
        }

        // Relancée après une mise à jour, la commande n'ajoute que les produits d'exemple qui manquent.
        $missing = array_filter(self::PRODUCTS, fn ($i) => !ProductVariant::where('sku', 'like', sprintf('DEMO-%02d-%%', $i + 1))->exists(), ARRAY_FILTER_USE_KEY);
        if (!$missing) {
            $this->info('Les produits d’exemple existent déjà.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($stock, $missing) {
            $categories = [];
            $position = 0;
            foreach (self::CATEGORIES as $name => $image) {
                $categories[$name] = Category::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($name)], [
                    'name' => $name, 'image' => $this->image($image), 'position' => ++$position, 'active_flg' => true,
                ]);
            }

            foreach ($missing as $i => $row) {
                [$category, $name, $summary, $zones, $images, $variants] = $row;

                $options = [];
                $keys = []; // « rang du choix : libellé » => clé
                foreach ($row[6] ?? [] as $label => [$display, $values]) {
                    $n = count($options);
                    $options[] = ['key' => "o{$n}", 'name' => $label, 'display' => $display, 'values' => array_map(function ($value) use ($n, $values, &$keys) {
                        $key = 'v' . $n . count($keys);
                        $keys["{$n}:{$value}"] = $key;

                        return ['key' => $key, 'label' => $value, 'color' => $values[$value]];
                    }, array_keys($values))];
                }

                $product = Product::create([
                    'shop_category_id' => $categories[$category]->id,
                    'name'         => $name,
                    'slug'         => Product::uniqueSlug($name),
                    'summary'      => $summary,
                    'specs'        => [['name' => 'Dimensions', 'value' => 'à compléter'], ['name' => 'Matière', 'value' => 'à compléter']],
                    'body_zones'   => $zones,
                    'options'      => $options,
                    'vat_rate'     => 20,
                    'status'       => Product::STATUS_ONLINE,
                    'featured_flg' => $i < 7 || $i === 12,
                    'position'     => $i === 12 ? 2 : $i + 1,
                ]);

                foreach ($variants as $j => [$labels, $price, $cost, $quantity]) {
                    $labels = $labels === '' ? [] : explode('|', $labels);
                    $variant = ProductVariant::create([
                        'shop_product_id' => $product->id, 'name' => implode(', ', $labels) ?: null, 'sku' => sprintf('DEMO-%02d-%d', $i + 1, $j + 1),
                        'option_keys' => array_map(fn ($n, $label) => $keys["{$n}:{$label}"], array_keys($labels), $labels),
                        'price_ht' => $price, 'cost_ht' => $cost, 'position' => $j,
                    ]);
                    $stock->move($variant->id, $quantity, 'initial', 'Produit d’exemple');
                }

                $position = 0;
                foreach ($images as $image => $label) {
                    [$image, $key] = is_int($image) ? [$label, null] : [$image, $keys["0:{$label}"]];
                    ProductImage::create(['shop_product_id' => $product->id, 'option_key' => $key, 'path' => $this->image($image), 'position' => ++$position]);
                }
            }
        });

        $this->info(count($missing) . ' produits d’exemple créés.');

        return self::SUCCESS;
    }

    private function image(string $name): string
    {
        return ProductImage::DEMO_PREFIX . $name . '.webp';
    }
}
