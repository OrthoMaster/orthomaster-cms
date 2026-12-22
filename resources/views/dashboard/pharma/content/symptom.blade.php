@extends('voyager::master')

@section('page_title', ' ' . $symptom->title . ' — Contenu Pharma')

@section('page_header')
    <div class="container-fluid">
        <h1 class="page-title">@include('dashboard.pharma.content._icon', ['s' => $symptom, 'size' => 36]) <span style="margin-left: 8px">{{ $symptom->title }}</span></h1>
        <a href="{{ route('dashboard.pharma.content') }}" class="btn btn-default">
            <i class="voyager-angle-left"></i> <span>Toutes les catégories</span>
        </a>
    </div>
@stop

@section('css')
    @include('dashboard.pharma.content._styles')
@stop

@section('content')
    <div class="page-content container-fluid">
        @include('voyager::alerts')
        @include('dashboard.pharma.content._errors')

        <div class="row">
            <div class="col-md-5">
                <div class="panel panel-bordered">
                    <div class="panel-heading"><h3 class="panel-title">Tuile de l'accueil</h3></div>
                    <div class="panel-body">
                        <form method="POST" action="{{ route('dashboard.pharma.content.symptom.update', $symptom) }}">
                            @csrf @method('PUT')
                            <div class="form-group">
                                <label for="title">Titre</label>
                                <input type="text" class="form-control" id="title" name="title" required maxlength="120" value="{{ old('title', $symptom->title) }}">
                            </div>
                            <div class="form-group">
                                <label for="subtitle">Sous-titre</label>
                                <input type="text" class="form-control" id="subtitle" name="subtitle" maxlength="200" value="{{ old('subtitle', $symptom->subtitle) }}">
                            </div>
                            <div class="form-group">
                                <label for="color">Couleur</label>
                                <div style="display: flex; gap: 8px; align-items: center">
                                    <input type="color" id="color-pick" value="{{ old('color', $symptom->color) }}" style="width: 48px; height: 34px; padding: 2px">
                                    <input type="text" class="form-control" id="color" name="color" required pattern="#[0-9a-fA-F]{6}" value="{{ old('color', $symptom->color) }}" style="max-width: 120px">
                                </div>
                                <p class="pc-help">Couleur de la tuile, des boutons et des repères de ce symptôme sur l'écran.</p>
                            </div>
                            <div class="form-group">
                                <label>Pictogramme</label>
                                @php($curIcon = old('icon', $symptom->icon))
                                <div class="pc-icons">
                                    @foreach (\App\Models\PharmaSymptom::ICONS as $key => $label)
                                        <div>
                                            <input type="radio" name="icon" id="icon-{{ $key }}" value="{{ $key }}" @checked($curIcon === $key)>
                                            <label for="icon-{{ $key }}">
                                                <span class="pc-icon pc-icon-live" style="width: 40px; height: 40px; background: {{ old('color', $symptom->color) }}"><img src="{{ asset('pharma-app/categories/' . $key . '.svg') }}" alt=""></span>
                                                {{ \Illuminate\Support\Str::before($label, ' (') }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <p class="pc-help">Dessin blanc posé sur la couleur de la tuile, sur l'accueil des écrans.</p>
                            </div>
                            @if (\Illuminate\Support\Facades\Schema::hasColumn('pharma_symptoms', 'visible'))
                                <div class="form-group">
                                    <input type="hidden" name="visible_sent" value="1">
                                    <label style="font-weight: normal">
                                        <input type="checkbox" name="visible" value="1" @checked(old('visible', $symptom->visible))> Afficher cette catégorie sur les écrans
                                    </label>
                                    <p class="pc-help">Dix catégories au plus sont affichées en même temps.</p>
                                </div>
                            @endif
                            <button type="submit" class="btn btn-primary">Enregistrer</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="panel panel-bordered">
                    <div class="panel-heading"><h3 class="panel-title">Rubriques</h3></div>
                    <div class="panel-body">
                        <div class="pc-rubrics">
                            @foreach (\App\Models\PharmaRubric::SLOTS as $slot => $type)
                                @php($r = $symptom->rubric($slot))
                                @if ($r)
                                    <div class="pc-rubric">
                                        <span class="slot">{{ $r->typeLabel() }}</span>
                                        <h4>{{ $r->title }}</h4>
                                        <span class="pc-muted">{{ $r->subtitle }}</span>
                                        <div>
                                            @if ($r->type === 'eval')
                                                <span class="pc-badge {{ $r->bilan ? 'ok' : 'warn' }}">{{ $r->bilan ? 'Bilan : ' . count($r->bilan['questions'] ?? []) . ' question(s)' : 'Pas de bilan' }}</span>
                                                <span class="pc-badge {{ $r->questions_count ? 'ok' : 'warn' }}">Quiz : {{ $r->questions_count }} question(s)</span>
                                            @else
                                                <span class="pc-badge {{ $r->videos_count ? 'ok' : 'warn' }}">{{ $r->videos_count }} vidéo(s)</span>
                                            @endif
                                        </div>
                                        <a href="{{ route('dashboard.pharma.content.rubric', $r) }}" class="btn btn-sm btn-primary">Gérer le contenu</a>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        <p class="pc-help" style="margin-top: 12px">Une rubrique vide s'affiche sur l'écran avec le message « bientôt ».</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('javascript')
    <script>
        (function () {
            var pick = document.getElementById('color-pick'), txt = document.getElementById('color');
            // Les pastilles des pictogrammes prennent la couleur choisie.
            var tint = function (c) { document.querySelectorAll('.pc-icon-live').forEach(function (el) { el.style.background = c; }); };
            pick.addEventListener('input', function () { txt.value = pick.value.toUpperCase(); tint(pick.value); });
            txt.addEventListener('input', function () { if (/^#[0-9a-fA-F]{6}$/.test(txt.value)) { pick.value = txt.value; tint(txt.value); } });
        })();
    </script>
@stop
