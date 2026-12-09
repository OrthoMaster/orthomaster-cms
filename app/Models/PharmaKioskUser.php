<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Droits d'un membre de l'entreprise sur un kiosque.
 */
class PharmaKioskUser extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'can_unlock' => 'boolean',
        'can_view'   => 'boolean',
        'can_manage' => 'boolean',
    ];

    public function kiosk()
    {
        return $this->belongsTo(PharmaKiosk::class, 'pharma_kiosk_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
