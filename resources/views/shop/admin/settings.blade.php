@extends('shop.admin.layout', ['title' => 'Réglages'])
@php $amount = fn ($v) => $v === null || $v === '' ? '' : number_format((float) $v, 2, ',', ''); @endphp

@section('body')
    <form class="panel panel-bordered" method="post" action="{{ route('shop.admin.settings.update') }}">
        @csrf @method('PUT')
        <div class="panel-body">
            <div class="row">
                <div class="form-group col-sm-4"><label for="shipping_ht">Frais de livraison HT (€)</label><input class="form-control" id="shipping_ht" name="shipping_ht" inputmode="decimal" value="{{ old('shipping_ht', $amount($settings['shipping_ht'])) }}" required></div>
                <div class="form-group col-sm-4"><label for="free_shipping_from">Livraison offerte à partir de (€ HT)</label><input class="form-control" id="free_shipping_from" name="free_shipping_from" inputmode="decimal" value="{{ old('free_shipping_from', $amount($settings['free_shipping_from'])) }}"><p class="help-block">Vide : jamais offerte.</p></div>
                <div class="form-group col-sm-4"><label for="notify_email">E-mail prévenu à chaque commande</label><input class="form-control" id="notify_email" name="notify_email" type="email" value="{{ old('notify_email', $settings['notify_email']) }}"><p class="help-block">Vide : personne n’est prévenu.</p></div>
            </div>
            <div class="form-group"><label for="seller">Coordonnées du vendeur sur les factures</label><textarea class="form-control" id="seller" name="seller" rows="4" maxlength="1000">{{ old('seller', $settings['seller']) }}</textarea></div>
            <div class="form-group"><label for="shipping_page">Page « Livraison et retours »</label><textarea class="form-control" id="shipping_page" name="shipping_page" rows="8">{{ old('shipping_page', $settings['shipping_page']) }}</textarea></div>
            <div class="form-group"><label for="terms_page">Page « Conditions de vente »</label><textarea class="form-control" id="terms_page" name="terms_page" rows="12">{{ old('terms_page', $settings['terms_page']) }}</textarea></div>
            <p class="help-block">Une page vide n’apparaît pas dans la boutique. Avec des conditions de vente, le client doit les accepter avant de payer.</p>
        </div>
        <div class="panel-footer"><button class="btn btn-success" type="submit">Enregistrer</button></div>
    </form>
@stop
