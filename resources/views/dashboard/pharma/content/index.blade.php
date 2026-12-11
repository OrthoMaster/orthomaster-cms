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
            <div class="panel-heading"><h3 class="panel-title">Symptômes de l'écran public</h3></div>
            <div class="panel-body">
                <p class="pc-muted">
                    Chaque symptôme a quatre rubriques : « J'évalue » (bilan personnel et quiz), deux listes de vidéos et
                    « Conseils au quotidien » (questions dont la réponse est une vidéo). Les écrans se mettent à jour d'eux-mêmes
                    après chaque enregistrement, dès qu'ils sont au repos.
                </p>
                <table class="table table-hover pc-table">
                    <thead>
                        <tr><th>Symptôme</th><th>Rubriques</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($symptoms as $s)
                            <tr>
                                <td>
                                    <span class="pc-dot" style="background: {{ $s->color }}"></span>
                                    <strong>{{ $s->title }}</strong>
                                    <div class="pc-help" style="margin-left: 22px">{{ $s->subtitle }}</div>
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
                    <div class="alert alert-warning">Aucun symptôme : lancez <code>php artisan migrate</code> pour créer le contenu de départ.</div>
                @endif
            </div>
        </div>
    </div>
@stop
