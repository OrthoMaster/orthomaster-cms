@extends('shop.admin.layout', ['title' => 'Codes promo'])

@section('actions')
    <a href="{{ route('shop.admin.promos.create') }}" class="btn btn-success"><i class="voyager-plus"></i> Nouveau code</a>
@stop

@section('body')
    <div class="panel panel-bordered"><div class="panel-body table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Code</th><th>Remise</th><th>Période</th><th class="shop-num">Utilisations</th><th>État</th><th></th></tr></thead>
            <tbody>
                @forelse ($promos as $promo)
                    <tr>
                        <td><strong>{{ $promo->code }}</strong></td>
                        <td>{{ $promo->label() }}</td>
                        <td>{{ $promo->starts_on ? 'du ' . $promo->starts_on->format('d/m/Y') : '' }} {{ $promo->ends_on ? 'jusqu’au ' . $promo->ends_on->format('d/m/Y') : '' }}{{ !$promo->starts_on && !$promo->ends_on ? 'Sans limite' : '' }}</td>
                        <td class="shop-num">{{ $promo->uses_count }}{{ $promo->max_uses ? ' sur ' . $promo->max_uses : '' }}</td>
                        <td><span class="label label-{{ $promo->active_flg ? 'success' : 'default' }}">{{ $promo->active_flg ? 'Actif' : 'Désactivé' }}</span></td>
                        <td class="shop-num"><a class="btn btn-sm btn-primary" href="{{ route('shop.admin.promos.edit', $promo) }}">Modifier</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6">Aucun code. <a href="{{ route('shop.admin.promos.create') }}">Créer le premier</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $promos->links('pagination::bootstrap-4') }}
    </div></div>
@stop
