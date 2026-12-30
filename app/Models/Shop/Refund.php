<?php

namespace App\Models\Shop;

use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    const STATUS_PENDING = 'pending';
    const STATUS_DONE = 'done';
    const STATUS_FAILED = 'failed';

    const STATUSES = [
        self::STATUS_PENDING => 'En cours',
        self::STATUS_DONE    => 'Fait',
        self::STATUS_FAILED  => 'Échec',
    ];

    protected $table = 'shop_refunds';

    protected $guarded = ['id'];

    public function order()
    {
        return $this->belongsTo(Order::class, 'shop_order_id');
    }
}
