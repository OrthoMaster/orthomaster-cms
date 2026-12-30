<?php

namespace App\Models\Shop;

use App\Models\User;
use App\Support\Shop\Money;
use Illuminate\Database\Eloquent\Model;

/**
 * Commande. Les statuts ne changent que par OrderService.
 */
class Order extends Model
{
    const STATUS_AWAITING_PAYMENT = 'awaiting_payment';
    const STATUS_PAID = 'paid';
    const STATUS_PREPARING = 'preparing';
    const STATUS_SHIPPED = 'shipped';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_CANCELLED = 'cancelled';

    const STATUSES = [
        self::STATUS_AWAITING_PAYMENT => 'En attente de paiement',
        self::STATUS_PAID             => 'Payée',
        self::STATUS_PREPARING        => 'En préparation',
        self::STATUS_SHIPPED          => 'Expédiée',
        self::STATUS_DELIVERED        => 'Livrée',
        self::STATUS_CANCELLED        => 'Annulée',
    ];

    protected $table = 'shop_orders';

    protected $guarded = ['id'];

    protected $casts = [
        'shipping_address' => 'array',
        'billing_address'  => 'array',
        'vat_lines'        => 'array',
        'expires_at'       => 'datetime',
        'paid_at'          => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'shop_order_id')->orderBy('id');
    }

    public function events()
    {
        return $this->hasMany(OrderEvent::class, 'shop_order_id')->orderByDesc('id');
    }

    public function shipment()
    {
        return $this->hasOne(Shipment::class, 'shop_order_id');
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class, 'shop_order_id')->orderBy('id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'shop_order_id')->orderBy('id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status];
    }

    public function isPaid(): bool
    {
        return $this->paid_at !== null;
    }

    /** Remboursé ou en cours de remboursement, en centimes. */
    public function refundedCents(): int
    {
        return $this->refunds()->whereIn('status', [Refund::STATUS_DONE, Refund::STATUS_PENDING])->get()
            ->sum(fn ($r) => Money::cents($r->amount_ttc));
    }

    public function refundableCents(): int
    {
        return $this->isPaid() ? Money::cents($this->total_ttc) - $this->refundedCents() : 0;
    }

    public function log(string $text, ?int $userId = null): void
    {
        OrderEvent::create(['shop_order_id' => $this->id, 'text' => $text, 'user_id' => $userId]);
    }
}
