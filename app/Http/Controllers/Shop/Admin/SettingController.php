<?php

namespace App\Http\Controllers\Shop\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop\Setting;
use App\Support\Shop\Money;
use Illuminate\Http\Request;

/** Réglages de la boutique (CMS). */
class SettingController extends Controller
{
    public function edit()
    {
        return view('shop.admin.settings', ['settings' => collect(Setting::DEFAULTS)->map(fn ($default, $key) => Setting::read($key))]);
    }

    public function update(Request $request)
    {
        $request->merge(['shipping_ht' => Money::parse($request->input('shipping_ht')), 'free_shipping_from' => Money::parse($request->input('free_shipping_from'))]);

        $data = $request->validate([
            'shipping_ht'        => 'required|numeric|decimal:0,2|min:0|max:9999',
            'free_shipping_from' => 'nullable|numeric|decimal:0,2|min:0|max:99999',
            'notify_email'       => 'nullable|email|max:190',
            'seller'             => 'nullable|string|max:1000',
            'shipping_page'      => 'nullable|string|max:60000',
            'terms_page'         => 'nullable|string|max:60000',
        ], [
            'shipping_ht.*'        => 'Les frais de livraison doivent être un montant, 0 pour les offrir.',
            'free_shipping_from.*' => 'Le seuil de livraison offerte doit être un montant.',
            'notify_email.email'   => 'Cette adresse e-mail n’est pas valable.',
        ]);

        foreach (array_keys(Setting::DEFAULTS) as $key) {
            Setting::put($key, $data[$key] ?? null);
        }

        return back()->with(['message' => 'Réglages enregistrés.', 'alert-type' => 'success']);
    }
}
