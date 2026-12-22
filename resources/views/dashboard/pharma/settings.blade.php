@extends('voyager::master')

@section('page_title', ' Réglages Pharma')

@section('page_header')
    <div class="container-fluid">
        <h1 class="page-title">
            <i class="voyager-settings"></i> Réglages communs Pharma
        </h1>
        <a href="{{ route('dashboard.pharma') }}" class="btn btn-default">
            <i class="voyager-angle-left"></i> <span>Tous les kiosques</span>
        </a>
        <a href="{{ route('dashboard.pharma.content') }}" class="btn btn-primary">
            <i class="voyager-video"></i> <span>Contenu des écrans</span>
        </a>
    </div>
@stop

@section('css')
    <style>
        /* --- QR pharmacien --- */
        .ph-qr-wrap { display: flex; gap: 28px; align-items: flex-start; flex-wrap: wrap; }
        .ph-qr { width: 220px; height: 220px; padding: 10px; border: 1px solid #E3E6EC; border-radius: 12px; background: #fff; }
        .ph-qr svg { display: block; width: 100%; height: 100%; }
        .ph-help { color: #5B6270; font-size: 12px; margin-top: 4px; }
        .ph-key { font-family: monospace; font-size: 12px; color: #5B6270; word-break: break-all; }
        .ph-video { display: block; width: 360px; max-width: 100%; border-radius: 10px; background: #000; margin-bottom: 8px; }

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

        {{-- ===================== VERSION ===================== --}}
        {{-- À comparer avec la version affichée en bas à droite de chaque écran. --}}
        <div class="panel panel-bordered">
            <div class="panel-heading"><h3 class="panel-title">Version des écrans</h3></div>
            <div class="panel-body">
                <p style="margin: 0 0 .4rem; font-size: 1.6rem">
                    Version actuelle : <b>{{ $screenRelease['label'] }}</b>
                    @if ($screenRelease['date'])
                        <span class="text-muted" style="font-size: 1.3rem">du {{ $screenRelease['date']->locale('fr')->isoFormat('D MMM YYYY à HH:mm') }}</span>
                    @endif
                </p>
                <p class="text-muted" style="margin: 0">
                    La même version s'affiche en bas à droite de chaque écran. Les écrans se mettent à jour d'eux-mêmes
                    dans les minutes qui suivent, dès qu'ils sont au repos. Empreinte : <code>{{ $screenVersion }}</code>
                </p>
            </div>
        </div>

        {{-- ===================== QR PHARMACIEN ===================== --}}
        <div class="panel panel-bordered">
            <div class="panel-heading"><h3 class="panel-title">QR pharmacien (mode privé)</h3></div>
            <div class="panel-body">
                <div class="ph-qr-wrap">
                    <div class="ph-qr" id="ph-qr"></div>
                    <div style="flex: 1; min-width: 260px">
                        <p>
                            Le même QR pour toutes les pharmacies. Sur l'écran, un appui long sur le logo et le nom de la pharmacie
                            ouvre la caméra ; ce QR présenté devant elle fait passer l'écran en mode pharmacien.
                        </p>
                        <p class="ph-key">Contenu : {{ $settings->qrContent() }}</p>
                        {{-- Image PNG du QR seul (noir sur blanc, marge blanche réglementaire), à imprimer ou à envoyer. --}}
                        <button type="button" class="btn btn-primary" id="ph-download">
                            <i class="voyager-download"></i> Télécharger le QR (PNG)
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===================== ÉCONOMISEUR ===================== --}}
        <form method="POST" action="{{ route('dashboard.pharma.settings.save') }}" enctype="multipart/form-data">
            @csrf
            <div class="panel panel-bordered">
                <div class="panel-heading"><h3 class="panel-title">Économiseur d'écran (par défaut)</h3></div>
                <div class="panel-body">
                    <div class="form-group">
                        <label for="screensaver_video">Vidéo commune</label>
                        @if ($settings->videoUrl())
                            <video src="{{ $settings->videoUrl() }}" class="ph-video" muted controls preload="metadata"></video>
                            <label style="font-weight: normal; display: block">
                                <input type="checkbox" name="remove_screensaver_video" value="1"> Retirer la vidéo commune
                            </label>
                        @endif
                        <input type="file" id="screensaver_video" name="screensaver_video" accept="video/mp4,video/webm">
                        <div class="ph-help">
                            Utilisée par les pharmacies qui n'ont pas leur propre vidéo. MP4 (H.264) conseillé, 200 Mo au plus, lue en muet et en boucle.
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label for="home_return_minutes">Retour à l'accueil après (minutes)</label>
                            <input type="number" class="form-control" id="home_return_minutes" name="home_return_minutes" min="1" max="120" required
                                value="{{ old('home_return_minutes', $settings->home_return_minutes) }}">
                            <div class="ph-help">Sans contact sur une page secondaire du mode public (sauf vidéo en cours de lecture).</div>
                        </div>
                        <div class="form-group col-sm-6">
                            <label for="screensaver_minutes">Économiseur après (minutes)</label>
                            <input type="number" class="form-control" id="screensaver_minutes" name="screensaver_minutes" min="1" max="120" required
                                value="{{ old('screensaver_minutes', $settings->screensaver_minutes) }}">
                            <div class="ph-help">Sans contact sur l'accueil du mode public. Chaque pharmacie peut avoir ses propres délais.</div>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>

        {{-- ===================== BANDEAU DU PIED DE PAGE ===================== --}}
        @php($hasBanner = \Illuminate\Support\Facades\Schema::hasColumn('pharma_settings', 'banner_enabled'))
        <form method="POST" action="{{ route('dashboard.pharma.settings.banner') }}" style="margin-top: 2rem">
            @csrf
            <div class="panel panel-bordered">
                <div class="panel-heading"><h3 class="panel-title">Bandeau en bas des écrans</h3></div>
                <div class="panel-body">
                    @if (!$hasBanner)
                        <p class="ph-help">Lancez <code>php artisan migrate</code> pour activer le bandeau.</p>
                    @else
                        <label style="font-weight: normal; display: block; margin-bottom: 1rem">
                            <input type="checkbox" name="banner_enabled" value="1" @checked(old('banner_enabled', $settings->banner_enabled))> Afficher le bandeau
                        </label>
                        <div class="form-group">
                            <label for="banner_text">Texte</label>
                            <input type="text" class="form-control" id="banner_text" name="banner_text" maxlength="200"
                                value="{{ old('banner_text', $settings->banner_text) }}">
                            <div class="ph-help">Une ligne, affichée sur l'accueil, les fiches et le mode Pro.</div>
                        </div>
                        <div class="row">
                            <div class="form-group col-sm-3">
                                <label for="banner_bg">Couleur de fond</label>
                                <input type="color" class="form-control" id="banner_bg" name="banner_bg" value="{{ old('banner_bg', $settings->banner_bg ?: '#F5C518') }}">
                            </div>
                            <div class="form-group col-sm-3">
                                <label for="banner_fg">Couleur du texte</label>
                                <input type="color" class="form-control" id="banner_fg" name="banner_fg" value="{{ old('banner_fg', $settings->banner_fg ?: '#0E2841') }}">
                            </div>
                            <div class="form-group col-sm-6">
                                <label>Aperçu</label>
                                <div id="banner-preview" style="padding: .7rem 1rem; border-radius: 6px; text-align: center; font-weight: 600;"></div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            @if ($hasBanner)
                <button type="submit" class="btn btn-primary">Enregistrer le bandeau</button>
            @endif
        </form>
    </div>
@stop

@section('javascript')
    <script src="{{ asset('js/congres/qrcode.js') }}"></script>
    <script>
        $(document).ready(function () {
            /* ---------- Aperçu du bandeau ---------- */
            const bp = document.getElementById('banner-preview');
            if (bp) {
                const paint = () => {
                    bp.textContent = document.getElementById('banner_text').value || '—';
                    bp.style.background = document.getElementById('banner_bg').value;
                    bp.style.color = document.getElementById('banner_fg').value;
                };
                ['banner_text', 'banner_bg', 'banner_fg'].forEach((id) => document.getElementById(id).addEventListener('input', paint));
                paint();
            }

            /* ---------- QR pharmacien ---------- */
            const qr = qrcode(0, 'M');
            qr.addData(@json($settings->qrContent()));
            qr.make();
            const size = qr.getModuleCount();
            let path = '';
            for (let r = 0; r < size; r++) {
                for (let c = 0; c < size; c++) {
                    if (qr.isDark(r, c)) path += 'M' + c + ' ' + r + 'h1v1h-1z';
                }
            }
            $('#ph-qr').html('<svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 ' + (size + 4) + ' ' + (size + 4) + '" shape-rendering="crispEdges"><path fill="#14224A" d="' + path + '"/></svg>');

            // PNG : 4 modules de marge blanche (zone de silence), 20 px par module, noir sur blanc.
            $('#ph-download').on('click', function () {
                const scale = 20, quiet = 4, px = (size + quiet * 2) * scale;
                const canvas = document.createElement('canvas');
                canvas.width = canvas.height = px;
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(0, 0, px, px);
                ctx.fillStyle = '#000000';
                for (let r = 0; r < size; r++) {
                    for (let c = 0; c < size; c++) {
                        if (qr.isDark(r, c)) ctx.fillRect((c + quiet) * scale, (r + quiet) * scale, scale, scale);
                    }
                }
                canvas.toBlob(function (blob) {
                    const a = document.createElement('a');
                    a.href = URL.createObjectURL(blob);
                    a.download = 'qr-pharmacien-orthomaster.png';
                    document.body.appendChild(a);
                    a.click();
                    setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 1000);
                }, 'image/png');
            });
        });
    </script>
@stop
