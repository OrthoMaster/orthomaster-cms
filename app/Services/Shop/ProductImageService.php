<?php

namespace App\Services\Shop;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;

/** Images envoyées depuis le CMS : redressées, réduites, enregistrées en JPEG sur fond blanc. */
class ProductImageService
{
    public const MAX_KB = 8192;
    public const MAX_EDGE = 1600;

    /** Règles de validation d'un fichier image. */
    public static function rules(): array
    {
        return ['file', 'mimes:jpg,jpeg,png,webp', 'max:' . self::MAX_KB];
    }

    /** Enregistre l'image et renvoie son chemin. */
    public function store(UploadedFile $file, string $folder): string
    {
        $manager = new ImageManager(['driver' => 'gd']);
        $image = $manager->make($file->getRealPath());
        $image->orientate()->resize(self::MAX_EDGE, self::MAX_EDGE, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        // Un PNG transparent deviendrait noir en JPEG.
        $canvas = $manager->canvas($image->width(), $image->height(), '#ffffff');
        $canvas->insert($image);

        $path = "shop-products/{$folder}/" . Str::uuid() . '.jpg';

        if (!Storage::disk(config('shop.image_disk'))->put($path, (string) $canvas->encode('jpg', 86), 'public')) {
            throw new \RuntimeException('Enregistrement de l’image impossible.');
        }

        return $path;
    }
}
