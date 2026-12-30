<?php

namespace App\Models\Shop;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    const REASONS = [
        'initial'    => 'Stock de départ',
        'reception'  => 'Réception',
        'correction' => 'Correction d’inventaire',
        'loss'       => 'Perte ou casse',
        'sale'       => 'Vente',
        'release'    => 'Commande annulée',
        'return'     => 'Retour client',
    ];

    /** Motifs proposés à la main dans le CMS ; les autres viennent des commandes. */
    const MANUAL_REASONS = ['reception', 'correction', 'loss', 'return'];

    const UPDATED_AT = null;

    protected $table = 'shop_stock_movements';

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'shop_product_variant_id');
    }
}
