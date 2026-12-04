<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Point de vente Pharma (une pharmacie d'une entreprise), avec ses écrans au comptoir.
 */
class PharmaKiosk extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'active_flg' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function accesses()
    {
        return $this->hasMany(PharmaKioskUser::class);
    }

    public function devices()
    {
        return $this->hasMany(PharmaKioskDevice::class)->orderBy('name');
    }

    public function logoUrl(): ?string
    {
        return $this->logo ? Storage::disk('s3')->url($this->logo) : null;
    }

    public function videoUrl(): ?string
    {
        return $this->screensaver_video ? Storage::disk('s3')->url($this->screensaver_video) : null;
    }
}
