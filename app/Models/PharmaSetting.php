<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Réglages communs à toutes les pharmacies (une seule ligne).
 */
class PharmaSetting extends Model
{
    /** Préfixe du QR pharmacien : distingue ce QR de celui de rattachement (OMPHARMA:). */
    public const KEY_PREFIX = 'OMPHARMA-PRO:';

    protected $guarded = ['id'];

    public static function current(): self
    {
        return static::query()->first()
            ?? static::create(['private_key' => Str::random(40)]);
    }

    /** Contenu exact du QR à imprimer pour les pharmaciens. */
    public function qrContent(): string
    {
        return self::KEY_PREFIX . $this->private_key;
    }

    public function videoUrl(): ?string
    {
        return $this->screensaver_video ? Storage::disk('s3')->url($this->screensaver_video) : null;
    }
}
