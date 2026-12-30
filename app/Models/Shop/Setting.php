<?php

namespace App\Models\Shop;

use Illuminate\Database\Eloquent\Model;

/** Réglages de la boutique, modifiés dans le CMS. */
class Setting extends Model
{
    const DEFAULTS = [
        'shipping_ht'        => '8.00',
        'free_shipping_from' => null,  // HT, après remise ; vide = jamais offerte
        'notify_email'       => null,  // reçoit chaque nouvelle commande ; vide = personne
        'seller'             => null,  // coordonnées du vendeur sur la facture
        'shipping_page'      => null,  // pages affichées seulement si elles ont un texte
        'terms_page'         => null,
    ];

    protected $table = 'shop_settings';
    protected $primaryKey = 'key';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $guarded = [];

    public static function read(string $key): ?string
    {
        $row = self::find($key);

        return $row ? $row->value : self::DEFAULTS[$key];
    }

    public static function put(string $key, ?string $value): void
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
