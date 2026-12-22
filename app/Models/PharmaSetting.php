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

    public const BANNER_TEXT = 'Demandez conseil à votre pharmacien pour prise en charge en Espace Mobilité';

    /**
     * Bandeau du pied de page des écrans, ou null s'il est masqué (ou migration du 22/12 pas encore passée).
     *
     * @return array{text: string, bg: string, fg: string}|null
     */
    public function banner(): ?array
    {
        if (!array_key_exists('banner_enabled', $this->getAttributes())) {
            return null;
        }
        $text = trim((string) $this->banner_text);
        if (!$this->banner_enabled || $text === '') {
            return null;
        }

        return ['text' => $text, 'bg' => $this->banner_bg ?: '#F5C518', 'fg' => $this->banner_fg ?: '#0E2841'];
    }

    public function videoUrl(): ?string
    {
        return $this->screensaver_video ? Storage::disk('s3')->url($this->screensaver_video) : null;
    }
}
