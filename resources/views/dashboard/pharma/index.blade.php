@extends('voyager::master')

@section('page_title', ' Kiosques Pharma')

@section('page_header')
    <div class="container-fluid">
        <h1 class="page-title">
            <i class="voyager-tv"></i> Kiosques Pharma
            @if ($company)
                <small>· {{ $company->name }} (#{{ $company->id }})</small>
            @endif
        </h1>
        <a href="{{ route('dashboard.pharma.create', $company ? ['company_id' => $company->id] : []) }}" class="btn btn-success">
            <i class="voyager-plus"></i> <span>Nouveau kiosque</span>
        </a>
        @if ($company)
            <a href="{{ route('dashboard.pharma') }}" class="btn btn-default">Tous les kiosques</a>
        @endif
        <a href="{{ route('dashboard.pharma.settings') }}" class="btn btn-default">
            <i class="voyager-settings"></i> <span>Réglages communs</span>
        </a>
    </div>
@stop

@section('css')
    <style>
        /* --- Liste --- */
        .ph-logo { width: 40px; height: 40px; border-radius: 8px; object-fit: contain; background: #F4F6FA; border: 1px solid #E3E6EC; }
        .ph-logo-empty { display: inline-flex; align-items: center; justify-content: center; color: #AEB5C2; font-size: 18px; }
        .ph-dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 4px; vertical-align: middle; }
        .ph-dot.on { background: #2E7D32; }
        .ph-dot.off { background: #CFD4DE; }
    </style>
@stop

@section('content')
    <div class="page-content browse container-fluid">
        @include('voyager::alerts')

        <div class="panel panel-bordered">
            <div class="panel-body">
                @if ($kiosks->isEmpty())
                    <p>Aucun kiosque pour le moment.</p>
                @else
                    <table class="table table-striped database-tables">
                        <thead>
                            <tr>
                                <th style="width: 56px"></th>
                                <th>Kiosque</th>
                                <th>Entreprise</th>
                                <th>Membres avec accès</th>
                                <th>Écrans</th>
                                <th>État</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kiosks as $kiosk)
                                <tr>
                                    <td>
                                        @if ($kiosk->logo_url)
                                            <img src="{{ $kiosk->logo_url }}" alt="" class="ph-logo">
                                        @else
                                            <span class="ph-logo ph-logo-empty"><i class="voyager-shop"></i></span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $kiosk->name }}</strong></td>
                                    <td>
                                        @if ($kiosk->company_name)
                                            <a href="{{ route('voyager.companies.show', $kiosk->company_id) }}">{{ $kiosk->company_name }}</a>
                                            <span class="text-muted">#{{ $kiosk->company_id }}</span>
                                        @else
                                            <span class="text-muted">Entreprise supprimée</span>
                                        @endif
                                    </td>
                                    <td>{{ $kiosk->users_count }}</td>
                                    <td>
                                        <span class="ph-dot {{ $kiosk->online_count ? 'on' : 'off' }}"></span>
                                        {{ $kiosk->online_count }} / {{ $kiosk->devices_count }} en ligne
                                    </td>
                                    <td>
                                        @if ($kiosk->active_flg)
                                            <span class="label label-success">Actif</span>
                                        @else
                                            <span class="label label-default">Inactif</span>
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap">
                                        <a href="{{ route('dashboard.pharma.edit', $kiosk->id) }}" class="btn btn-sm btn-primary">Ouvrir</a>
                                        <form action="{{ route('dashboard.pharma.destroy', $kiosk->id) }}" method="POST" style="display: inline"
                                            onsubmit="return confirm('Supprimer ce kiosque ? Ses écrans reviendront à l\'écran d\'accueil.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
@stop
