<?php

namespace App\Support\Shop;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Choix d'un produit saisis dans le CMS : [{key, name, display, values: [{key, label, color}]}].
 * Les clés ne changent jamais : renommer « Blanc » garde la variante, son stock et ses images.
 */
class ProductOptions
{
    public const MAX_OPTIONS = 3;
    public const MAX_VALUES = 20;

    public const DISPLAYS = [
        'button' => 'Boutons',
        'color'  => 'Pastilles de couleur',
        'photo'  => 'Photos',
    ];

    public static function fromJson(?string $json): array
    {
        $options = json_decode($json ?: '[]', true);
        $key = ['required', 'string', 'regex:/^[a-z0-9]{1,12}$/'];

        Validator::make(['options' => $options], [
            'options'                   => 'present|array|max:' . self::MAX_OPTIONS,
            'options.*.key'             => [...$key, 'distinct'],
            'options.*.name'            => 'required|string|max:40|distinct:ignore_case',
            'options.*.display'         => ['required', Rule::in(array_keys(self::DISPLAYS))],
            'options.*.values'          => 'required|array|min:1|max:' . self::MAX_VALUES,
            'options.*.values.*.key'    => [...$key, 'distinct'],
            'options.*.values.*.label'  => 'required|string|max:60',
            'options.*.values.*.color'  => 'nullable|regex:/^#[0-9a-fA-F]{6}$/',
        ], [
            'options.max'                         => 'Trois choix au maximum par produit.',
            'options.*.name.required'             => 'Donnez un nom à chaque choix, par exemple Couleur.',
            'options.*.name.distinct'             => 'Deux choix portent le même nom.',
            'options.*.values.required'           => 'Chaque choix a besoin d’au moins une valeur.',
            'options.*.values.max'                => self::MAX_VALUES . ' valeurs au maximum par choix.',
            'options.*.values.*.label.required'   => 'Une valeur est vide : écrivez-la ou retirez-la.',
            'options.*.values.*.color.regex'      => 'Une couleur n’est pas valable.',
        ])->validate();

        return array_map(function ($option) {
            $labels = array_map(fn ($v) => mb_strtolower(trim($v['label'])), $option['values']);
            if (count($labels) !== count(array_unique($labels))) {
                throw ValidationException::withMessages(['options' => "« {$option['name']} » contient deux fois la même valeur."]);
            }

            return [
                'key'     => $option['key'],
                'name'    => trim($option['name']),
                'display' => $option['display'],
                'values'  => array_map(fn ($v) => ['key' => $v['key'], 'label' => trim($v['label']), 'color' => $option['display'] === 'color' ? ($v['color'] ?? null) : null], array_values($option['values'])),
            ];
        }, array_values($options));
    }

    /** Libellés d'une combinaison, dans l'ordre des choix ; null si elle ne correspond pas exactement aux choix. */
    public static function labels(array $options, array $keys): ?array
    {
        if (count($options) !== count($keys)) {
            return null;
        }

        $labels = [];
        foreach ($options as $i => $option) {
            $value = collect($option['values'])->firstWhere('key', $keys[$i]);
            if (!$value) {
                return null;
            }
            $labels[] = $value['label'];
        }

        return $labels;
    }
}
