@extends('voyager::master')

@section('page_title', ' Kiosque Pharma')

@section('page_header')
    <div class="container-fluid">
        <h1 class="page-title">
            <i class="voyager-tv"></i> {{ $kiosk->exists ? $kiosk->name : 'Nouveau kiosque' }}
        </h1>
        <a href="{{ route('dashboard.pharma') }}" class="btn btn-default">
            <i class="voyager-angle-left"></i> <span>Tous les kiosques</span>
        </a>
    </div>
@stop

@section('css')
    <style>
        /* --- Onglets --- */
        .ph-tabs { display: inline-flex; gap: 4px; margin-bottom: 18px; padding: 4px; border-radius: 12px; background: #fff; border: 1px solid #e2e8f0; box-shadow: 0 1px 3px rgba(0, 0, 0, .05); }
        .ph-tab { display: inline-flex; align-items: center; gap: 7px; padding: 8px 20px; border: none; border-radius: 9px; background: transparent; color: #94a3b8; font-size: 13px; font-weight: 600; line-height: 1.2; transition: background .15s, color .15s; }
        .ph-tab:hover { color: #1d3557; background: #f4f7fb; }
        .ph-tab.is-active, .ph-tab.is-active:hover { background: #1d3557; color: #fff; box-shadow: 0 2px 6px rgba(29, 53, 87, .28); }
        .ph-tab-count { padding: 1px 8px; border-radius: 10px; background: rgba(0, 0, 0, .07); font-size: 11px; font-weight: 600; }
        .ph-tab.is-active .ph-tab-count { background: rgba(255, 255, 255, .22); }

        /* --- Informations --- */
        .ph-logo-preview { width: 96px; height: 96px; border-radius: 12px; object-fit: contain; background: #F4F6FA; border: 1px solid #E3E6EC; display: block; margin-bottom: 8px; }
        .ph-help { color: #5B6270; font-size: 12px; margin-top: 4px; }
        .ph-section { margin: 24px 0 12px; padding-top: 16px; border-top: 1px solid #E3E6EC; font-weight: 600; color: #1D3470; }
        .ph-video { display: block; width: 320px; max-width: 100%; border-radius: 10px; background: #000; margin-bottom: 8px; }

        /* --- Accès --- */
        .ph-access th.ph-check, .ph-access td.ph-check { text-align: center; width: 140px; }
        .ph-access input[type=checkbox] { width: 18px; height: 18px; cursor: pointer; }
        .ph-badge { display: inline-block; padding: 1px 8px; border-radius: 999px; border: 1px solid #EB7B0F; color: #EB7B0F; font-size: 11px; margin-left: 6px; }

        /* --- Écrans --- */
        .ph-dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 6px; vertical-align: middle; }
        .ph-dot.on { background: #2E7D32; }
        .ph-dot.off { background: #CFD4DE; }
        .ph-dot.old { background: #E8A33D; }
        .ph-reload-all { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: -8px 0 16px; }
        .ph-reload-all code { font-size: 11px; }
        .ph-rename { display: flex; gap: 6px; max-width: 320px; }
        .ph-attach { display: flex; gap: 8px; max-width: 640px; margin-bottom: 20px; }
        .ph-attach .ph-code { flex: 0 0 180px; text-transform: uppercase; letter-spacing: 3px; font-family: monospace; font-weight: 700; }
        .ph-ua { color: #5B6270; font-size: 11px; max-width: 280px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    </style>
@stop

@section('content')
    <div class="page-content container-fluid">
        @include('voyager::alerts')

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if ($kiosk->exists)
            <div class="ph-tabs">
                <button type="button" class="ph-tab is-active" data-tab="info">
                    <i class="voyager-info-circled"></i> Informations
                </button>
                <button type="button" class="ph-tab" data-tab="access">
                    <i class="voyager-people"></i> Accès
                    <span class="ph-tab-count">{{ $accesses->count() }}</span>
                </button>
                <button type="button" class="ph-tab" data-tab="devices">
                    <i class="voyager-tv"></i> Écrans
                    <span class="ph-tab-count">{{ $kiosk->devices->count() }}</span>
                </button>
            </div>
        @endif

        {{-- ===================== INFORMATIONS ===================== --}}
        <div class="ph-pane" data-pane="info">
            <form method="POST" enctype="multipart/form-data"
                action="{{ $kiosk->exists ? route('dashboard.pharma.update', $kiosk) : route('dashboard.pharma.store') }}">
                @csrf
                @if ($kiosk->exists)
                    @method('PUT')
                @endif

                <div class="panel panel-bordered">
                    <div class="panel-body">
                        <div class="form-group">
                            <label for="company_id">Entreprise</label>
                            <select id="company_id" name="company_id" class="form-control" required>
                                @php($companyId = old('company_id', $kiosk->company_id))
                                @if ($companyId)
                                    <option value="{{ $companyId }}" selected>
                                        {{ optional(\App\Models\Company::find($companyId))->name ?? '?' }} (#{{ $companyId }})
                                    </option>
                                @endif
                            </select>
                            @if ($kiosk->exists)
                                <div class="ph-help">Changer d'entreprise retire les accès des membres de l'ancienne.</div>
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="name">Nom affiché sur les écrans</label>
                            <input type="text" class="form-control" id="name" name="name" maxlength="150" required
                                placeholder="Pharmacie du Centre" value="{{ old('name', $kiosk->name) }}">
                        </div>

                        <div class="form-group">
                            <label for="logo">Logo de la pharmacie</label>
                            @if ($kiosk->logoUrl())
                                <img src="{{ $kiosk->logoUrl() }}" alt="" class="ph-logo-preview">
                                <label style="font-weight: normal">
                                    <input type="checkbox" name="remove_logo" value="1"> Retirer le logo
                                </label>
                            @endif
                            <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp">
                            <div class="ph-help">PNG transparent de préférence, carré. Sans logo, l'écran n'affiche que le nom.</div>
                        </div>

                        {{-- Économiseur d'écran : vide = réglage commun (Réglages communs). --}}
                        <div class="ph-section">Économiseur d'écran</div>
                        <div class="form-group">
                            <label for="screensaver_video">Vidéo propre à cette pharmacie</label>
                            @if ($kiosk->videoUrl())
                                <video src="{{ $kiosk->videoUrl() }}" class="ph-video" muted controls preload="metadata"></video>
                                <label style="font-weight: normal; display: block">
                                    <input type="checkbox" name="remove_screensaver_video" value="1"> Retirer cette vidéo (la vidéo commune sera utilisée)
                                </label>
                            @endif
                            <input type="file" id="screensaver_video" name="screensaver_video" accept="video/mp4,video/webm">
                            <div class="ph-help">
                                MP4 (H.264) conseillé, 200 Mo au plus, sans son nécessaire (lue en muet).
                                Sans vidéo ici : {{ $common->screensaver_video ? 'la vidéo commune' : 'aucune vidéo commune pour le moment, pas d\'économiseur' }}.
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-sm-6">
                                <label for="home_return_minutes">Retour à l'accueil après (minutes)</label>
                                <input type="number" class="form-control" id="home_return_minutes" name="home_return_minutes"
                                    min="1" max="120" placeholder="Commun : {{ $common->home_return_minutes }}"
                                    value="{{ old('home_return_minutes', $kiosk->home_return_minutes) }}">
                                <div class="ph-help">Sans contact sur une page secondaire (hors vidéo en cours).</div>
                            </div>
                            <div class="form-group col-sm-6">
                                <label for="screensaver_minutes">Économiseur après (minutes)</label>
                                <input type="number" class="form-control" id="screensaver_minutes" name="screensaver_minutes"
                                    min="1" max="120" placeholder="Commun : {{ $common->screensaver_minutes }}"
                                    value="{{ old('screensaver_minutes', $kiosk->screensaver_minutes) }}">
                                <div class="ph-help">Sans contact sur l'accueil. Vide = réglage commun.</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label style="font-weight: normal">
                                <input type="hidden" name="active_flg" value="0">
                                <input type="checkbox" name="active_flg" value="1" @checked(old('active_flg', $kiosk->active_flg))>
                                Actif — décoché, aucun nouvel écran ne peut être rattaché
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </form>

        </div>

        @if ($kiosk->exists)
            {{-- ===================== ACCÈS ===================== --}}
            <div class="ph-pane" data-pane="access" style="display: none">
                <form method="POST" action="{{ route('dashboard.pharma.access', $kiosk) }}">
                    @csrf
                    <div class="panel panel-bordered">
                        <div class="panel-body">
                            @if ($members->isEmpty())
                                <p>Cette entreprise n'a aucun membre.</p>
                            @else
                                <p class="text-muted">
                                    Membres de <strong>{{ $kiosk->company->name ?? '' }} (#{{ $kiosk->company_id }})</strong>.
                                    Un membre retiré de l'entreprise perd aussitôt tous ses droits Pharma.
                                    « Déverrouiller » permet de rattacher un écran à ce kiosque ; « Gérer » inclut « Voir ».
                                </p>
                                <table class="table table-striped database-tables ph-access">
                                    <thead>
                                        <tr>
                                            <th>Membre</th>
                                            <th class="ph-check">Déverrouiller</th>
                                            <th class="ph-check">Voir les écrans</th>
                                            <th class="ph-check">Gérer les écrans</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($members as $member)
                                            @php($a = $accesses->get($member->id))
                                            <tr>
                                                <td>
                                                    {{ $member->name }}
                                                    @if ($member->manager_flg)
                                                        <span class="ph-badge">Manager</span>
                                                    @endif
                                                    <div class="ph-help">{{ $member->email }}</div>
                                                </td>
                                                <td class="ph-check">
                                                    <input type="checkbox" name="access[{{ $member->id }}][unlock]" value="1" @checked($a?->can_unlock)>
                                                </td>
                                                <td class="ph-check">
                                                    <input type="checkbox" class="ph-view" name="access[{{ $member->id }}][view]" value="1" @checked($a?->can_view)>
                                                </td>
                                                <td class="ph-check">
                                                    <input type="checkbox" class="ph-manage" name="access[{{ $member->id }}][manage]" value="1" @checked($a?->can_manage)>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                    @if ($members->isNotEmpty())
                        <button type="submit" class="btn btn-primary">Enregistrer les accès</button>
                    @endif
                </form>
            </div>

            {{-- ===================== ÉCRANS ===================== --}}
            <div class="ph-pane" data-pane="devices" style="display: none">
                <div class="panel panel-bordered">
                    <div class="panel-body">
                        <p class="text-muted">
                            Un écran vierge ({{ 'https://' . config('pharma.domain') }}) affiche un code et son QR.
                            Un membre qui a le droit « Déverrouiller » le scanne depuis l'application OrthoMaster, ou vous le saisissez ici.
                            Détaché, l'écran revient à l'écran vierge en moins d'une minute.
                        </p>

                        <form method="POST" action="{{ route('dashboard.pharma.devices.attach', $kiosk) }}" class="ph-attach">
                            @csrf
                            <input type="text" name="code" class="form-control ph-code" maxlength="40" required
                                placeholder="Code" value="{{ old('code') }}" autocomplete="off">
                            <input type="text" name="name" class="form-control" maxlength="60"
                                placeholder="Comptoir {{ $kiosk->devices->count() + 1 }}" value="{{ old('name') }}">
                            <button type="submit" class="btn btn-primary" style="margin: 0">Rattacher</button>
                        </form>
                        @if ($kiosk->devices->isNotEmpty())
                            <form method="POST" action="{{ route('dashboard.pharma.reload', $kiosk) }}" class="ph-reload-all"
                                onsubmit="return confirm('Recharger tous les écrans de ce kiosque ? Chacun se recharge dans la minute, dès qu\'il est au repos.')">
                                @csrf
                                <span class="ph-help">
                                    Les écrans se mettent à jour d'eux-mêmes après une nouvelle version.
                                    Version actuelle : <b>{{ $screenRelease['label'] }}</b>@if ($screenRelease['date']) du {{ $screenRelease['date']->locale('fr')->isoFormat('D MMM YYYY à HH:mm') }}@endif
                                    <code title="Empreinte des fichiers">{{ $screenVersion }}</code>.
                                </span>
                                <button type="submit" class="btn btn-sm btn-default" style="margin: 0">
                                    <i class="voyager-refresh"></i> Recharger tous les écrans
                                </button>
                            </form>
                        @endif
                        @if ($kiosk->devices->isEmpty())
                            <p>Aucun écran rattaché.</p>
                        @else
                            <table class="table table-striped database-tables">
                                <thead>
                                    <tr>
                                        <th>Écran</th>
                                        <th>État</th>
                                        <th>Version</th>
                                        <th>Rattaché par</th>
                                        <th>Appareil</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kiosk->devices as $device)
                                        <tr>
                                            <td>
                                                <form method="POST" action="{{ route('dashboard.pharma.devices.rename', [$kiosk, $device]) }}" class="ph-rename">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="text" name="name" class="form-control input-sm" maxlength="60" value="{{ $device->name }}" required>
                                                    <button type="submit" class="btn btn-sm btn-default" style="margin: 0">OK</button>
                                                </form>
                                            </td>
                                            <td style="white-space: nowrap">
                                                @if ($device->isOnline())
                                                    <span class="ph-dot on"></span> En ligne
                                                @else
                                                    <span class="ph-dot off"></span> Hors ligne
                                                    @if ($device->last_seen_at)
                                                        <div class="ph-help">vu {{ $device->last_seen_at->locale('fr')->diffForHumans() }}</div>
                                                    @endif
                                                @endif
                                            </td>
                                            <td style="white-space: nowrap">
                                                @if (!$device->app_version)
                                                    <span class="text-muted">—</span>
                                                @elseif ($device->app_version === $screenVersion)
                                                    <span class="ph-dot on"></span> À jour
                                                @else
                                                    <span class="ph-dot old"></span> Ancienne
                                                    <div class="ph-help">mise à jour au prochain repos</div>
                                                @endif
                                                @if ($device->reload_requested_at)
                                                    <div class="ph-help">rechargement demandé</div>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $device->pairedBy->name ?? '—' }}
                                                @if ($device->paired_at)
                                                    <div class="ph-help">{{ $device->paired_at->locale('fr')->diffForHumans() }}</div>
                                                @endif
                                            </td>
                                            <td><div class="ph-ua" title="{{ $device->user_agent }}">{{ $device->user_agent }}</div></td>
                                            <td style="white-space: nowrap; text-align: right">
                                                <form action="{{ route('dashboard.pharma.devices.reload', [$kiosk, $device]) }}" method="POST" style="display: inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-default" title="Recharger la page de cet écran">
                                                        <i class="voyager-refresh"></i> Recharger
                                                    </button>
                                                </form>
                                                <form action="{{ route('dashboard.pharma.devices.detach', [$kiosk, $device]) }}" method="POST" style="display: inline"
                                                    onsubmit="return confirm('Détacher cet écran ? Il reviendra à l\'écran d\'accueil.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">Détacher</button>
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
        @endif
    </div>
@stop

@section('javascript')
    <script>
        $(document).ready(function () {
            /* ---------- Onglets ---------- */
            function showTab(name) {
                const tab = $('.ph-tab[data-tab="' + name + '"]');
                if (!tab.length) return;

                $('.ph-tab').removeClass('is-active');
                tab.addClass('is-active');
                $('.ph-pane').each(function () {
                    $(this).toggle($(this).data('pane') === name);
                });
            }

            $('.ph-tab').on('click', function () {
                const name = $(this).data('tab');
                // L'onglet courant survit au rechargement qui suit un envoi.
                history.replaceState(null, '', '#' + name);
                showTab(name);
            });

            if (window.location.hash) {
                showTab(window.location.hash.slice(1));
            }

            /* ---------- Entreprise ---------- */
            $('#company_id').select2({
                width: '100%',
                placeholder: 'Rechercher une entreprise (nom ou id)',
                language: {
                    noResults: function () { return 'Aucun résultat'; },
                    searching: function () { return 'Recherche…'; }
                },
                ajax: {
                    url: '{{ route('dashboard.pharma.search-companies') }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) { return { q: params.term }; },
                    processResults: function (data) { return { results: data }; },
                    cache: true
                }
            });

            /* ---------- Accès : « Gérer » inclut « Voir » ---------- */
            $('.ph-access').on('change', '.ph-manage', function () {
                if (this.checked) {
                    $(this).closest('tr').find('.ph-view').prop('checked', true);
                }
            });
            $('.ph-access').on('change', '.ph-view', function () {
                if (!this.checked) {
                    $(this).closest('tr').find('.ph-manage').prop('checked', false);
                }
            });
        });
    </script>
@stop
