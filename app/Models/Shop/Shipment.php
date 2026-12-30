<?php

namespace App\Models\Shop;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $table = 'shop_shipments';

    protected $guarded = ['id'];

    protected $casts = ['shipped_at' => 'datetime', 'delivered_at' => 'datetime'];
}
