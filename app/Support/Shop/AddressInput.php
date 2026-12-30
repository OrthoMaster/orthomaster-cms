<?php

namespace App\Support\Shop;

use App\Models\Shop\Address;
use Illuminate\Http\Request;

/** Champs d'adresse d'un formulaire, groupés sous un préfixe : shipping[name], billing[name]… */
class AddressInput
{
    public static function rules(string $prefix): array
    {
        return [
            "$prefix.name"       => 'required|string|max:120',
            "$prefix.company"    => 'nullable|string|max:120',
            "$prefix.siren"      => ['nullable', 'regex:/^(\d[\s.]*){9}((\d[\s.]*){5})?$/'],
            "$prefix.vat_number" => ['nullable', 'regex:/^[A-Za-z]{2}[A-Za-z0-9 ]{2,18}$/'],
            "$prefix.line1"      => 'required|string|max:150',
            "$prefix.line2"      => 'nullable|string|max:150',
            "$prefix.postcode"   => ['required', 'regex:/^\d{5}$/'],
            "$prefix.city"       => 'required|string|max:100',
            "$prefix.phone"      => ['nullable', 'regex:/^[0-9+(). -]{6,25}$/'],
        ];
    }

    /** Commande : une adresse enregistrée (son id) ou une nouvelle (« new » et ses champs). */
    public static function choiceRules(Request $request, string $prefix): array
    {
        return $request->input("{$prefix}_id") === 'new'
            ? ["{$prefix}_id" => 'required'] + self::rules($prefix)
            : ["{$prefix}_id" => 'required|integer'];
    }

    public static function messages(string $prefix): array
    {
        return [
            "{$prefix}_id.*"              => 'Choisissez une adresse.',
            "$prefix.name.required"       => 'Indiquez le nom du destinataire.',
            "$prefix.siren.regex"         => 'Le SIREN a 9 chiffres, le SIRET en a 14.',
            "$prefix.vat_number.regex"    => 'Le numéro de TVA commence par deux lettres, par exemple FR.',
            "$prefix.line1.required"      => 'Indiquez l’adresse.',
            "$prefix.postcode.required"   => 'Indiquez le code postal.',
            "$prefix.postcode.regex"      => 'Le code postal a 5 chiffres.',
            "$prefix.city.required"       => 'Indiquez la ville.',
            "$prefix.phone.regex"         => 'Ce numéro de téléphone n’est pas valable.',
        ];
    }

    public static function clean(array $data): array
    {
        $data = array_intersect_key($data, array_flip(Address::FIELDS));
        $data['siren'] = preg_replace('/\D/', '', $data['siren'] ?? '') ?: null;
        $data['vat_number'] = strtoupper(str_replace(' ', '', $data['vat_number'] ?? '')) ?: null;

        return $data;
    }

    /** Adresse choisie à la commande, prête à être recopiée. Une nouvelle est gardée dans le compte. */
    public static function resolve(array $data, string $prefix, int $userId): array
    {
        $address = $data["{$prefix}_id"] === 'new'
            ? Address::firstOrCreate(['user_id' => $userId] + self::clean($data[$prefix]))
            : Address::where('user_id', $userId)->findOrFail($data["{$prefix}_id"]);

        return $address->snapshot();
    }
}
