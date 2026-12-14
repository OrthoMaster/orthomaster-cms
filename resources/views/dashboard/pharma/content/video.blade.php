@php
    $isFaq = $rubric->type === 'faq';
    $noun = $isFaq ? 'question' : 'vidéo';
@endphp
@extends('voyager::master')

@section('page_title', ' ' . ($video ? 'Modifier' : 'Ajouter') . ' une ' . $noun . ' — ' . $rubric->title)

@section('page_header')
    <div class="container-fluid">
        <h1 class="page-title"><span class="pc-dot" style="background: {{ $rubric->symptom->color }}; width: 20px; height: 20px"></span>{{ $video ? 'Modifier' : 'Ajouter' }} une {{ $noun }}</h1>
        <a href="{{ route('dashboard.pharma.content.rubric', $rubric) }}" class="btn btn-default">
            <i class="voyager-angle-left"></i> <span>{{ $rubric->title }}</span>
        </a>
    </div>
@stop

@section('css')
    @include('dashboard.pharma.content._styles')
@stop

@section('content')
    <div class="page-content container-fluid">
        <p class="pc-crumbs">
            <a href="{{ route('dashboard.pharma.content') }}">Contenu des écrans</a> ›
            <a href="{{ route('dashboard.pharma.content.symptom', $rubric->symptom) }}">{{ $rubric->symptom->title }}</a> ›
            <a href="{{ route('dashboard.pharma.content.rubric', $rubric) }}">{{ $rubric->title }}</a>
        </p>
        @include('voyager::alerts')
        @include('dashboard.pharma.content._errors')

        <form method="POST" enctype="multipart/form-data"
              action="{{ $video ? route('dashboard.pharma.content.videos.update', $video) : route('dashboard.pharma.content.videos.store', $rubric) }}">
            @csrf
            @if ($video) @method('PUT') @endif
            <div class="row">
                <div class="col-md-7">
                    <div class="panel panel-bordered">
                        <div class="panel-body">
                            <div class="form-group">
                                <label for="title">{{ $isFaq ? 'Question' : 'Titre' }}</label>
                                <input type="text" class="form-control" id="title" name="title" required maxlength="255" value="{{ old('title', $video->title ?? '') }}">
                                @if ($isFaq)<p class="pc-help">Affichée dans la liste des questions et au-dessus du lecteur ; la réponse est la vidéo.</p>@endif
                            </div>
                            <div class="form-group">
                                <label for="url">Lien de la vidéo (S3)</label>
                                <input type="url" class="form-control" id="url" name="url" required maxlength="1000" placeholder="https://content-orthomaster-prod.s3.eu-west-1.amazonaws.com/…/video.mp4" value="{{ old('url', $video->url ?? '') }}">
                                <p class="pc-help">Déposez la vidéo sur S3 (MP4, H.264), puis collez ici son adresse publique.</p>
                                <video id="url-preview" class="pc-video" controls preload="metadata" playsinline></video>
                            </div>
                            <div class="form-group">
                                <label for="duration">Durée</label>
                                <div style="display: flex; gap: 8px; align-items: center">
                                    <input type="text" class="form-control" id="duration" name="duration" placeholder="1:45" style="max-width: 140px"
                                           value="{{ old('duration', \App\Support\Pharma\PharmaContentService::formatDuration($video->duration ?? null)) }}">
                                    <button type="button" class="btn btn-default btn-sm" id="duration-read" disabled>Lire la durée de la vidéo</button>
                                </div>
                                <p class="pc-help">Format <code>m:ss</code> (ex. 1:45), <code>h:mm:ss</code> ou en secondes. Affichée sur la vignette.</p>
                            </div>
                            @unless ($isFaq)
                                <div class="form-group">
                                    <label for="chapters">Chapitres (Ex : 00:00 Abc)</label>
                                    <textarea class="form-control" id="chapters" name="chapters" rows="8"
                                              placeholder="0:00 Introduction&#10;0:45 Les vertèbres&#10;1:30 Les disques">{{ old('chapters', $video->chapters ?? '') }}</textarea>
                                    <p class="pc-help">
                                        Une ligne par chapitre, au format <code>m:ss</code>, <code>mm:ss</code> ou <code>h:mm:ss</code> suivi du libellé.
                                        Les lignes non conformes sont ignorées. Laisser vide : pas de chapitres.
                                    </p>
                                    <div id="chapters-preview"></div>
                                </div>
                            @endunless
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="panel panel-bordered">
                        <div class="panel-heading"><h3 class="panel-title">Vignette</h3></div>
                        <div class="panel-body">
                            @if ($video && $video->thumbnailUrl())
                                <img src="{{ $video->thumbnailUrl() }}" class="pc-img" alt="" id="thumb-current">
                                <label class="checkbox-inline" style="margin-bottom: 10px"><input type="checkbox" name="remove_thumbnail" value="1"> Retirer la vignette</label>
                            @endif
                            <img id="thumb-new" class="pc-img" alt="" style="display: none">
                            <input type="file" name="thumbnail" id="thumbnail" accept="image/*">
                            <p class="pc-help">Image 16:9 (JPEG ou PNG, 10 Mo au plus), redimensionnée à 1280 px de large. Sans vignette, l'écran affiche un aplat de la couleur du symptôme.</p>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg">Enregistrer</button>
                </div>
            </div>
        </form>
    </div>
@stop

@section('javascript')
    <script>
        (function () {
            // Aperçu de la vidéo et lecture de sa durée.
            var url = document.getElementById('url'), vid = document.getElementById('url-preview');
            var dur = document.getElementById('duration'), read = document.getElementById('duration-read');
            var fmt = function (s) {
                s = Math.round(s);
                var h = Math.floor(s / 3600), m = Math.floor((s % 3600) / 60), x = s % 60;
                return (h ? h + ':' + String(m).padStart(2, '0') : m) + ':' + String(x).padStart(2, '0');
            };
            var load = function () {
                var v = url.value.trim();
                read.disabled = true;
                if (/^https?:\/\//i.test(v)) { vid.src = v; vid.style.display = ''; } else { vid.removeAttribute('src'); vid.style.display = 'none'; }
            };
            vid.addEventListener('loadedmetadata', function () {
                if (!isFinite(vid.duration)) return;
                read.disabled = false;
                if (!dur.value.trim()) dur.value = fmt(vid.duration);
            });
            read.addEventListener('click', function () { if (isFinite(vid.duration)) dur.value = fmt(vid.duration); });
            url.addEventListener('change', load);
            load();

            // Aperçu de la nouvelle vignette.
            var file = document.getElementById('thumbnail'), img = document.getElementById('thumb-new');
            file.addEventListener('change', function () {
                if (file.files && file.files[0]) { img.src = URL.createObjectURL(file.files[0]); img.style.display = ''; } else { img.style.display = 'none'; }
            });

            // Aperçu des chapitres (même lecture que les médias et que le serveur).
            var ch = document.getElementById('chapters');
            if (ch) {
                var out = document.getElementById('chapters-preview');
                var paint = function () {
                    var ok = [], ko = 0, re = /^(\d+):(\d+)(?::(\d+))?\s+(.+)$/;
                    ch.value.split(/\r\n|\r|\n/).forEach(function (raw) {
                        var line = raw.trim();
                        if (!line) return;
                        var m = line.match(re);
                        if (!m) { ko++; return; }
                        var sec = m[3] !== undefined && m[3] !== '' ? (+m[1]) * 3600 + (+m[2]) * 60 + (+m[3]) : (+m[1]) * 60 + (+m[2]);
                        ok.push({ time: sec, label: m[4].trim() });
                    });
                    ok.sort(function (a, b) { return a.time - b.time; });
                    var html = '';
                    if (ok.length) {
                        html += '<ul class="list-unstyled" style="margin-top:8px">';
                        ok.forEach(function (h) { html += '<li><span class="label label-info">' + fmt(h.time) + '</span> ' + $('<div>').text(h.label).html() + '</li>'; });
                        html += '</ul>';
                    }
                    if (ko > 0) html += '<div class="text-danger" style="margin-top:6px">' + ko + ' ligne(s) au mauvais format seront ignorée(s).</div>';
                    out.innerHTML = html;
                };
                ch.addEventListener('input', paint);
                paint();
            }
        })();
    </script>
@stop
