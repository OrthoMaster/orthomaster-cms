{{-- Adresse en texte : $address (tableau ou modèle) --}}
<address>
    {{ $address['name'] }}<br>
    @if ($address['company']){{ $address['company'] }}<br>@endif
    {{ $address['line1'] }}<br>
    @if ($address['line2']){{ $address['line2'] }}<br>@endif
    {{ $address['postcode'] }} {{ $address['city'] }}
    @if ($address['phone'])<br>{{ $address['phone'] }}@endif
    @if ($address['siren'])<br>{{ strlen($address['siren']) === 14 ? 'SIRET' : 'SIREN' }} {{ $address['siren'] }}@endif
    @if ($address['vat_number'])<br>TVA {{ $address['vat_number'] }}@endif
</address>
