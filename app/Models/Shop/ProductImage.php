<?php

namespace App\Models\Shop;

use App\Support\Shop\ShopUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    /** Images d'exemple livrées avec le code (public/shop-app/demo). */
    const DEMO_PREFIX = 'demo/';

    protected $table = 'shop_product_images';

    protected $guarded = ['id'];

    public function url(): string
    {
        return self::urlFor($this->path);
    }

    public static function urlFor(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        return str_starts_with($path, self::DEMO_PREFIX)
            ? ShopUrl::asset($path)
            : Storage::disk(config('shop.image_disk'))->url($path);
    }

    /** Supprime le fichier envoyé (jamais une image d'exemple). */
    public static function deleteFile(?string $path): void
    {
        if ($path && !str_starts_with($path, self::DEMO_PREFIX)) {
            Storage::disk(config('shop.image_disk'))->delete($path);
        }
    }
}
