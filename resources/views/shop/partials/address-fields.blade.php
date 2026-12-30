{{-- Champs d'une adresse : $prefix, $address (valeurs de départ) --}}
@php
    $fields = [
        // nom => [libellé, autocomplete, obligatoire, large, clavier, longueur]
        'name'       => ['Nom et prénom', 'name', true, false, 'text', 120],
        'company'    => ['Société ou pharmacie (facultatif)', 'organization', false, false, 'text', 120],
        'line1'      => ['Adresse', 'address-line1', true, true, 'text', 150],
        'line2'      => ['Complément (facultatif)', 'address-line2', false, true, 'text', 150],
        'postcode'   => ['Code postal', 'postal-code', true, false, 'numeric', 5],
        'city'       => ['Ville', 'address-level2', true, false, 'text', 100],
        'phone'      => ['Téléphone (facultatif)', 'tel', false, true, 'tel', 25],
        'siren'      => ['SIREN ou SIRET (facultatif)', 'off', false, false, 'numeric', 20],
        'vat_number' => ['Numéro de TVA (facultatif)', 'off', false, false, 'text', 20],
    ];
@endphp
<div class="fields">
    @foreach ($fields as $name => [$label, $auto, $required, $large, $mode, $max])
        <div class="field {{ $large ? 'field-large' : '' }}">
            <label for="{{ $prefix }}-{{ $name }}">{{ $label }}</label>
            <input id="{{ $prefix }}-{{ $name }}" name="{{ $prefix }}[{{ $name }}]" value="{{ is_string(old("$prefix.$name")) ? old("$prefix.$name") : $address[$name] ?? '' }}"
                   inputmode="{{ $mode }}" autocomplete="{{ $auto === 'off' ? 'off' : "$prefix $auto" }}" maxlength="{{ $max }}" @required($required)
                   @error("$prefix.$name") aria-invalid="true" aria-describedby="{{ $prefix }}-{{ $name }}-error" @enderror>
            @error("$prefix.$name")<p class="field-error" id="{{ $prefix }}-{{ $name }}-error">{{ $message }}</p>@enderror
        </div>
    @endforeach
</div>
