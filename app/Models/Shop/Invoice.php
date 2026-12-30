<?php

namespace App\Models\Shop;

use Illuminate\Database\Eloquent\Model;

/** Facture ou avoir provisoire. Le PDF est fabriqué à la demande depuis la commande, qui ne change plus. */
class Invoice extends Model
{
    const TYPE_INVOICE = 'invoice';
    const TYPE_CREDIT = 'credit';

    protected $table = 'shop_invoices';

    protected $guarded = ['id'];

    protected $casts = ['vat_lines' => 'array'];

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'shop_order_id');
    }

    public function refund()
    {
        return $this->belongsTo(Refund::class, 'shop_refund_id');
    }

    public function isCredit(): bool
    {
        return $this->type === self::TYPE_CREDIT;
    }

    public function label(): string
    {
        return ($this->isCredit() ? 'Avoir ' : 'Facture ') . $this->number;
    }
}
