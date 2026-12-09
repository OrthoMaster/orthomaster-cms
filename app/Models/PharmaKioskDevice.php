<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Écran rattaché à un kiosque. Supprimer la ligne suffit à le détacher :
 * son jeton ne répond plus et l'écran revient à l'écran d'accueil.
 */
class PharmaKioskDevice extends Model
{
    /** Sans signe de vie depuis ce délai, l'écran est affiché hors ligne (il appelle toutes les ~60 s, l'heure est écrite au plus toutes les 2 min). */
    public const ONLINE_MINUTES = 4;

    protected $guarded = ['id'];

    protected $casts = [
        'paired_at'    => 'datetime',
        'last_seen_at' => 'datetime',
        'reload_requested_at' => 'datetime',
    ];

    public function kiosk()
    {
        return $this->belongsTo(PharmaKiosk::class, 'pharma_kiosk_id');
    }

    public function pairedBy()
    {
        return $this->belongsTo(User::class, 'paired_by');
    }

    public function isOnline(): bool
    {
        return $this->last_seen_at && $this->last_seen_at->gt(now()->subMinutes(self::ONLINE_MINUTES));
    }
}
