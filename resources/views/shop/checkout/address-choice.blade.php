{{-- Adresses enregistrées, puis « Nouvelle adresse » et ses champs : $prefix, $addresses --}}
@php $picked = (string) old("{$prefix}_id", $addresses->first()?->id ?? 'new'); @endphp
@if ($addresses->isEmpty())
    <input type="hidden" name="{{ $prefix }}_id" value="new">
@else
    @foreach ($addresses as $address)
        <label class="option"><input type="radio" name="{{ $prefix }}_id" value="{{ $address->id }}" @checked($picked === (string) $address->id)> @include('shop.partials.address')</label>
    @endforeach
    <label class="option"><input type="radio" name="{{ $prefix }}_id" value="new" @checked($picked === 'new')> Nouvelle adresse</label>
@endif
<fieldset class="plain" data-new>
    <legend class="sr">Nouvelle adresse</legend>
    @include('shop.partials.address-fields', ['address' => $addresses->isEmpty() ? ['name' => trim(auth()->user()->first_name . ' ' . auth()->user()->name)] : []])
</fieldset>
