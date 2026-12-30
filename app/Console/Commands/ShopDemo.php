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
 * php artisan shop:demo            crée les 6 rayons et 12 produits d'exemple (références DEMO-…)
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

    /** [rayon, nom, présentation, zones, images, versions [nom, prix, achat, stock, image]] */
    private const PRODUCTS = [
        ['Présentoirs', 'Présentoir de comptoir à 3 niveaux', 'Trois niveaux pour exposer orthèses, boîtes et échantillons à hauteur de regard, au comptoir ou en vitrine.', [], ['presentoir', 'presentoir-vide', 'presentoir-bois', 'presentoir-bois-vide'], [['Blanc', 65, 28, 12, 'presentoir'], ['Bois', 79, 36, 2, 'presentoir-bois']]],
        ['Affiches et fiches', 'Affiche anatomique du genou', 'Os, ligaments et ménisques légendés, à accrocher dans l’espace conseil.', ['genou'], ['affiche'], [['40 × 60 cm', 12.50, 3.20, 40, null], ['60 × 80 cm', 19, 5.10, 15, null]]],
        ['Modèles anatomiques', 'Modèle de genou avec muscles et ligaments', 'Muscles, os et ligaments sur une même pièce, pour montrer au patient l’origine de sa douleur.', ['genou'], ['genou', 'gen-lat', 'gen-med'], [[null, 89, 34, 8, null]]],
        ['Outils de formation', 'Jeu de cartes quiz pour l’équipe', 'Des questions courtes sur l’orthopédie, pour réviser en équipe pendant une pause.', [], ['cartes'], [[null, 19, 6, 25, null]]],
        ['Présentoirs', 'Jambe d’exposition pour orthèses', 'Présente une genouillère ou une chevillère en volume, telle que le patient la portera.', ['genou', 'cheville'], ['jambe-expo'], [[null, 95, 41, 5, null]]],
        ['Affiches et fiches', 'Lot de fiches conseil plastifiées', 'Des fiches solides à garder au comptoir : rachis, main, pied.', ['rachis', 'main', 'pied'], ['fiches'], [[null, 24, 7.50, 30, null]]],
        ['Présentoirs', 'Support de tablette pour comptoir', 'Tient une tablette face au patient pour lancer une vidéo pendant le conseil.', [], ['tablette'], [[null, 48, 19, 0, null]]],
        ['Kits OrthoMaster', 'Kit genou : modèle, fiche et vidéo', 'Un modèle de genou, sa fiche explicative et un QR code vers la vidéo OrthoMaster.', ['genou'], ['kit'], [[null, 149, 58, 6, null]]],
        ['Présentoirs', 'Porte-brochures à 3 cases', 'Trois formats de brochures, visibles et faciles à prendre.', [], ['brochures'], [[null, 22, 8, 18, null]]],
        ['Vitrine et décoration', 'Sticker de vitrine Conseil orthopédie', 'Annonce le conseil en orthopédie dès l’entrée de la pharmacie.', [], ['vitro'], [[null, 9, 2.10, 60, null]]],
        ['Modèles anatomiques', 'Modèle osseux du pied', 'Tous les os du pied et de la cheville, assemblés.', ['pied', 'cheville'], ['pied'], [[null, 49, 17, 10, null]]],
        ['Modèles anatomiques', 'Modèle de rachis cervical', 'Vertèbres, muscles et nerfs du cou.', ['rachis'], ['cervical'], [[null, 75, 29, 3, null]]],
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

        if ($existing->isNotEmpty()) {
            $this->info('Les produits d’exemple existent déjà.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($stock) {
            $categories = [];
            $position = 0;
            foreach (self::CATEGORIES as $name => $image) {
                $categories[$name] = Category::firstOrCreate(['slug' => \Illuminate\Support\Str::slug($name)], [
                    'name' => $name, 'image' => $this->image($image), 'position' => ++$position, 'active_flg' => true,
                ]);
            }

            foreach (self::PRODUCTS as $i => [$category, $name, $summary, $zones, $images, $variants]) {
                $product = Product::create([
                    'shop_category_id' => $categories[$category]->id,
                    'name'         => $name,
                    'slug'         => Product::uniqueSlug($name),
                    'summary'      => $summary,
                    'specs'        => [['name' => 'Dimensions', 'value' => 'à compléter'], ['name' => 'Matière', 'value' => 'à compléter']],
                    'body_zones'   => $zones,
                    'vat_rate'     => 20,
                    'status'       => Product::STATUS_ONLINE,
                    'featured_flg' => $i < 8,
                    'position'     => $i + 1,
                ]);

                $byImage = [];
                foreach ($variants as $j => [$label, $price, $cost, $quantity, $image]) {
                    $variant = ProductVariant::create([
                        'shop_product_id' => $product->id, 'name' => $label, 'sku' => sprintf('DEMO-%02d-%d', $i + 1, $j + 1),
                        'price_ht' => $price, 'cost_ht' => $cost, 'position' => $j,
                    ]);
                    $stock->move($variant->id, $quantity, 'initial', 'Produit d’exemple');
                    if ($image) {
                        $byImage[$image] = $variant->id;
                    }
                }

                foreach ($images as $j => $image) {
                    ProductImage::create(['shop_product_id' => $product->id, 'shop_product_variant_id' => $byImage[$image] ?? null, 'path' => $this->image($image), 'position' => $j + 1]);
                }
            }
        });

        $this->info(count(self::PRODUCTS) . ' produits d’exemple créés.');

        return self::SUCCESS;
    }

    private function image(string $name): string
    {
        return ProductImage::DEMO_PREFIX . $name . '.webp';
    }
}
