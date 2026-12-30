@extends('shop.admin.layout', ['title' => $promo->exists ? $promo->code : 'Nouveau code'])
@php $amount = fn ($v) => $v === null ? '' : rtrim(rtrim(number_format((float) $v, 2, ',', ''), '0'), ','); @endphp

@section('body')
    <form class="panel panel-bordered" method="post" action="{{ $promo->exists ? route('shop.admin.promos.update', $promo) : route('shop.admin.promos.store') }}">
        @csrf @if ($promo->exists) @method('PUT') @endif
        <div class="panel-body">
            <div class="row">
                <div class="form-group col-sm-4"><label for="code">Code</label><input class="form-control" id="code" name="code" maxlength="40" value="{{ old('code', $promo->code) }}" required></div>
                <div class="form-group col-sm-4"><label for="type">Type de remise</label><select class="form-control" id="type" name="type"><option value="percent" @selected(old('type', $promo->type) === 'percent')>Pourcentage</option><option value="amount" @selected(old('type', $promo->type) === 'amount')>Montant HT</option></select></div>
                <div class="form-group col-sm-4"><label for="value">Remise (% ou €)</label><input class="form-control" id="value" name="value" inputmode="decimal" value="{{ old('value', $amount($promo->value)) }}" required></div>
            </div>
            <p class="help-block">La remise porte sur les produits, pas sur la livraison.</p>
            <div class="row">
                <div class="form-group col-sm-3"><label for="starts_on">Début</label><input class="form-control" id="starts_on" name="starts_on" type="date" value="{{ old('starts_on', $promo->starts_on?->format('Y-m-d')) }}"></div>
                <div class="form-group col-sm-3"><label for="ends_on">Dernier jour</label><input class="form-control" id="ends_on" name="ends_on" type="date" value="{{ old('ends_on', $promo->ends_on?->format('Y-m-d')) }}"></div>
                <div class="form-group col-sm-2"><label for="min_ht">Minimum HT (€)</label><input class="form-control" id="min_ht" name="min_ht" inputmode="decimal" value="{{ old('min_ht', $amount($promo->min_ht)) }}"></div>
                <div class="form-group col-sm-2"><label for="max_uses">Utilisations</label><input class="form-control" id="max_uses" name="max_uses" type="number" min="1" value="{{ old('max_uses', $promo->max_uses) }}"></div>
                <div class="form-group col-sm-2"><label for="max_uses_per_user">Par client</label><input class="form-control" id="max_uses_per_user" name="max_uses_per_user" type="number" min="1" value="{{ old('max_uses_per_user', $promo->max_uses_per_user) }}"></div>
            </div>
            <p class="help-block">Un champ vide veut dire sans limite.</p>
            <label><input type="checkbox" name="active_flg" value="1" @checked(old('_token') ? old('active_flg') : $promo->active_flg)> Actif</label>
        </div>
        <div class="panel-footer"><button class="btn btn-success" type="submit">Enregistrer</button> <a class="btn btn-default" href="{{ route('shop.admin.promos.index') }}">Retour</a></div>
    </form>
    @if ($promo->exists && !$promo->uses_count)
        <form method="post" action="{{ route('shop.admin.promos.destroy', $promo) }}" onsubmit="return confirm('Supprimer ce code ?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Supprimer le code</button></form>
    @endif
@stop
