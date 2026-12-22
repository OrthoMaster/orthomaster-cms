@extends('voyager::master')

@section('page_title', ' Contenu des écrans Pharma')

@section('page_header')
    <div class="container-fluid">
        <h1 class="page-title"><i class="voyager-video"></i> Contenu des écrans Pharma</h1>
        <a href="{{ route('dashboard.pharma.settings') }}" class="btn btn-default">
            <i class="voyager-angle-left"></i> <span>Réglages communs</span>
        </a>
    </div>
@stop

@section('css')
    @include('dashboard.pharma.content._styles')
@stop

@section('content')
    <div class="page-content container-fluid">
        @include('voyager::alerts')

        <div class="panel panel-bordered">
            <div class="panel-heading"><h3 class="panel-title">Catégories de l'écran public</h3></div>
            <div class="panel-body">
                @php($hasVisible = \Illuminate\Support\Facades\Schema::hasColumn('pharma_symptoms', 'visible'))
                @php($shown = $hasVisible ? $symptoms->where('visible', true)->count() : $symptoms->count())
                <p class="pc-muted">
                    L'accueil affiche jusqu'à {{ \App\Models\PharmaSymptom::MAX_VISIBLE }} catégories, dans l'ordre ci-dessous
                    (5 en haut et 5 en bas quand les dix sont affichées). <strong>{{ $shown }}</strong> affichée(s) actuellement.
                    Chaque catégorie a quatre rubriques : « J'évalue » (bilan personnel et quiz), deux listes de vidéos et
                    « Conseils au quotidien » (questions dont la réponse est une vidéo). Les écrans se mettent à jour d'eux-mêmes
                    après chaque enregistrement, dès qu'ils sont au repos.
                </p>
                <table class="table table-hover pc-table">
                    <thead>
                        <tr><th style="width: 90px">Ordre</th><th>Catégorie</th><th>Écrans</th><th>Rubriques</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($symptoms as $s)
                            <tr @class(['pc-hidden' => $hasVisible && !$s->visible])>
                                <td class="pc-actions" style="text-align: left">
                                    @include('dashboard.pharma.content._move', [
                                        'route' => route('dashboard.pharma.content.symptom.move', $s),
                                        'first' => $loop->first, 'last' => $loop->last,
                                    ])
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 12px">
                                        @include('dashboard.pharma.content._icon', ['s' => $s, 'size' => 44])
                                        <div>
                                            <strong>{{ $s->title }}</strong>
                                            <div class="pc-help">{{ $s->subtitle }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="pc-actions" style="text-align: left">
                                    @if ($hasVisible)
                                        <form method="POST" action="{{ route('dashboard.pharma.content.symptom.visible', $s) }}">
                                            @csrf
                                            @if ($s->visible)
                                                <button type="submit" class="btn btn-sm btn-success" title="Masquer sur les écrans"><i class="voyager-eye"></i> Affichée</button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-default" title="Afficher sur les écrans"><i class="voyager-eye"></i> Masquée</button>
                                            @endif
                                        </form>
                                    @endif
                                </td>
                                <td>
                                    @foreach (\App\Models\PharmaRubric::SLOTS as $slot => $type)
                                        @php($r = $s->rubric($slot))
                                        @if ($r)
                                            @php($n = $r->type === 'eval' ? $r->questions_count : $r->videos_count)
                                            @php($filled = $r->type === 'eval' ? ($r->questions_count || $r->bilan) : $r->videos_count)
                                            <span class="pc-badge {{ $filled ? 'ok' : '' }}" title="{{ $r->typeLabel() }}">
                                                {{ $r->title }} ·
                                                @if ($r->type === 'eval')
                                                    {{ $r->bilan ? 'bilan' : 'sans bilan' }}, {{ $n }} question(s)
                                                @else
                                                    {{ $n }} vidéo(s)
                                                @endif
                                            </span>
                                        @endif
                                    @endforeach
                                </td>
                                <td class="pc-actions">
                                    <a href="{{ route('dashboard.pharma.content.symptom', $s) }}" class="btn btn-sm btn-primary">
                                        <i class="voyager-edit"></i> Modifier
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($symptoms->isEmpty())
                    <div class="alert alert-warning">Aucune catégorie : lancez <code>php artisan migrate</code> pour créer le contenu de départ.</div>
                @endif
            </div>
        </div>
    </div>
@stop
