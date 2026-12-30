<?php

namespace App\Models\Shop;

use Illuminate\Database\Eloquent\Model;

/** Adresse enregistrée par un client. France seulement. */
class Address extends Model
{
    const FIELDS = ['name', 'company', 'siren', 'vat_number', 'line1', 'line2', 'postcode', 'city', 'phone'];

    protected $table = 'shop_addresses';

    protected $guarded = ['id'];

    /** Copie gardée par la commande. */
    public function snapshot(): array
    {
        return $this->only(self::FIELDS);
    }
}
