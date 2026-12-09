@extends('voyager::master')

@section('page_title', ' OPCO-EP — correction décembre')

@section('page_header')
    <div class="container-fluid">
        <h1 class="page-title">
            <i class="voyager-calendar"></i> OPCO-EP — conventions de décembre
        </h1>
        <a href="{{ route('invoices.list') }}" class="btn btn-default btn-header">
            <i class="voyager-receipt"></i> Factures
        </a>
    </div>
@stop

@section('content')
    <div class="page-content browse container-fluid">
        @include('voyager::alerts')

        <div class="panel panel-bordered">
            <div class="panel-body">
                <p class="fix-intro">
                    Conventions signées en décembre avant la règle du <b>30 décembre</b> : leur devis finit à signature + 1 mois
                    et leur facture est datée de l'année suivante. Pour chacune, dans l'ordre :
                    <b>1.</b> vérifier la signature et le signataire, <b>2.</b> « Aperçu » du devis corrigé (rien n'est enregistré),
                    <b>3.</b> « Remplacer le devis » (aucun e-mail), <b>4.</b> « Recréer la facture » (Odoo, datée de la nouvelle fin).
                </p>

                @if ($rows->isEmpty())
                    <p class="text-muted">Aucune convention à corriger.</p>
                @else
                    <table class="table fix-table">
                        <thead>
                            <tr>
                                <th>Convention</th>
                                <th>Fin de formation</th>
                                <th>Signature et signataire</th>
                                <th>Devis</th>
                                <th>Facture</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                @php
                                    $c = $row->contract;
                                    $formId = 'devis-form-' . $c->id;
                                @endphp
                                <tr>
                                    <td>
                                        <div class="fix-no">{{ $c->no }}</div>
                                        <div class="fix-muted">{{ $row->company }}</div>
                                        <div class="fix-muted">Signée le {{ $row->signed_at->format('d/m/Y H:i') }}</div>
                                    </td>
                                    <td class="nowrap">
                                        <div class="fix-old">{{ $row->legacy_end->format('d/m/Y') }}</div>
                                        <div class="fix-new">→ {{ $row->new_end->format('d/m/Y') }}</div>
                                    </td>
                                    <td>
                                        <form id="{{ $formId }}" method="POST" action="{{ route('opco-decembre.devis', $c->id) }}">
                                            @csrf
                                            @forelse ($row->signatures as $i => $sig)
                                                <label class="sig-option">
                                                    <input type="radio" name="signature" value="{{ $sig['url'] }}" @checked($i === 0)>
                                                    <img src="{{ $sig['url'] }}" alt="Signature">
                                                    <span class="fix-muted">{{ $sig['at'] }}</span>
                                                </label>
                                            @empty
                                                <div class="fix-error">Aucune signature trouvée ce jour-là.</div>
                                            @endforelse
                                            <input type="text" name="signatory" class="form-control input-sm sig-name"
                                                value="{{ $row->signatory }}" placeholder="Nom du signataire" required>
                                        </form>
                                    </td>
                                    <td>
                                        <div>
                                            <a href="{{ $c->document }}" target="_blank">Devis actuel</a>
                                            @if ($c->devis_corrected_at)
                                                <div class="fix-ok">Corrigé le {{ \Illuminate\Support\Carbon::parse($c->devis_corrected_at)->setTimezone('Europe/Paris')->format('d/m/Y H:i') }}</div>
                                                @if ($c->devis_previous_document)
                                                    <a class="fix-muted" href="{{ $c->devis_previous_document }}" target="_blank">Ancien devis</a>
                                                @endif
                                            @endif
                                        </div>
                                        @if ($row->signatures)
                                            <div class="fix-actions">
                                                <button type="submit" form="{{ $formId }}" class="btn btn-sm btn-default"
                                                    formaction="{{ route('opco-decembre.preview', $c->id) }}" formmethod="GET" formtarget="_blank">
                                                    <i class="voyager-eye"></i> Aperçu
                                                </button>
                                                <button type="submit" form="{{ $formId }}" class="btn btn-sm btn-primary"
                                                    onclick="return confirm('Remplacer le devis {{ $c->no }} par la version aux dates corrigées ?\nAucun e-mail ne sera envoyé ; l\'ancien fichier est gardé.');">
                                                    <i class="voyager-refresh"></i> {{ $c->devis_corrected_at ? 'Remplacer à nouveau' : 'Remplacer le devis' }}
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($row->invoice)
                                            <div class="fix-no">{{ $row->invoice->no }}</div>
                                            @if ($row->invoice_fixed)
                                                <div class="fix-ok">Corrigée (datée du {{ $row->new_end->format('d/m/Y') }})</div>
                                            @endif
                                        @else
                                            <div class="fix-muted">Pas encore de facture</div>
                                        @endif
                                        @foreach ($row->old_invoices as $old)
                                            <div class="fix-todo">Ancienne : {{ $old->no }} — à supprimer dans Odoo</div>
                                        @endforeach

                                        @unless ($row->invoice_fixed)
                                            <form method="POST" action="{{ route('opco-decembre.facture', $c->id) }}" class="fix-actions"
                                                onsubmit="return confirm('Créer dans Odoo la facture de {{ $c->no }} datée du {{ $row->new_end->format('d/m/Y') }} ?{{ $row->invoice ? '\n\nL’ancienne facture ' . $row->invoice->no . ' restera à supprimer à la main dans Odoo.' : '' }}');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" @disabled(!$c->devis_corrected_at)
                                                    title="{{ $c->devis_corrected_at ? '' : 'Remplacez d\'abord le devis' }}">
                                                    <i class="voyager-receipt"></i> {{ $row->invoice ? 'Recréer la facture' : 'Créer la facture' }}
                                                </button>
                                            </form>
                                        @endunless
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        @if ($toDelete->isNotEmpty())
            <div class="panel panel-bordered">
                <div class="panel-body">
                    <h3 class="fix-title">Anciennes factures à supprimer dans Odoo</h3>
                    <p class="fix-muted">À faire à la main par la comptabilité : remettre en brouillon puis supprimer, en commençant par le numéro le plus élevé.</p>
                    <table class="table fix-table">
                        <thead>
                            <tr><th>Facture</th><th>Id Odoo</th><th>Remplacée par</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($toDelete as $inv)
                                <tr>
                                    <td class="fix-no">{{ $inv->no }}</td>
                                    <td>{{ $inv->id_odoo }}</td>
                                    <td>{{ $newNos[$inv->replaced_by_id] ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@stop

@section('css')
    <style>
        .btn-header { margin: 22px 0 0 10px; }
        .fix-intro { margin-bottom: 16px; color: #555; }
        .fix-title { margin: 0 0 6px; font-size: 16px; font-weight: 600; color: #2b3a4a; }
        .fix-table td { vertical-align: top !important; }
        .fix-no { font-weight: 600; color: #2b3a4a; }
        .fix-muted { font-size: 12px; color: #76838f; }
        .fix-old { font-size: 12px; color: #a94442; text-decoration: line-through; }
        .fix-todo { font-size: 12px; color: #a94442; }
        .fix-new { font-weight: 600; color: #2e7d46; }
        .fix-ok { font-size: 12px; color: #2e7d46; }
        .fix-error { font-size: 12px; color: #a94442; }
        .fix-actions { display: flex; gap: 6px; margin-top: 8px; }
        .sig-option { display: flex; align-items: center; gap: 8px; margin: 0 0 6px; font-weight: normal; cursor: pointer; }
        .sig-option img { height: 40px; max-width: 140px; background: #fff; border: 1px solid #e4eaec; border-radius: 4px; }
        .sig-name { max-width: 220px; }
        .nowrap { white-space: nowrap; }
    </style>
@stop
