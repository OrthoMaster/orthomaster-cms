<?php

namespace App\Models\Shop;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/** Historique d'une commande, visible dans le CMS seulement. */
class OrderEvent extends Model
{
    const UPDATED_AT = null;

    protected $table = 'shop_order_events';

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
