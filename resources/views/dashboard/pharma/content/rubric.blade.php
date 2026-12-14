@extends('voyager::master')

@section('page_title', ' ' . $rubric->title . ' — ' . $rubric->symptom->title)

@section('page_header')
    <div class="container-fluid">
        <h1 class="page-title"><span class="pc-dot" style="background: {{ $rubric->symptom->color }}; width: 20px; height: 20px"></span>{{ $rubric->title }}</h1>
        <a href="{{ route('dashboard.pharma.content.symptom', $rubric->symptom) }}" class="btn btn-default">
            <i class="voyager-angle-left"></i> <span>{{ $rubric->symptom->title }}</span>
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
            {{ $rubric->title }} <span class="pc-muted">({{ $rubric->typeLabel() }})</span>
        </p>
        @include('voyager::alerts')
        @include('dashboard.pharma.content._errors')

        {{-- ===================== RUBRIQUE ===================== --}}
        <div class="panel panel-bordered">
            <div class="panel-heading"><h3 class="panel-title">Carte de la rubrique</h3></div>
            <div class="panel-body">
                <form method="POST" action="{{ route('dashboard.pharma.content.rubric.update', $rubric) }}" class="row">
                    @csrf @method('PUT')
                    <div class="form-group col-md-4">
                        <label for="title">Titre</label>
                        <input type="text" class="form-control" id="title" name="title" required maxlength="120" value="{{ old('title', $rubric->title) }}">
                    </div>
                    <div class="form-group col-md-5">
                        <label for="subtitle">Sous-titre</label>
                        <input type="text" class="form-control" id="subtitle" name="subtitle" maxlength="200" value="{{ old('subtitle', $rubric->subtitle) }}">
                    </div>
                    @if ($rubric->type === 'eval')
                        <div class="form-group col-md-3">
                            <label for="quiz_title">Titre du quiz</label>
                            <input type="text" class="form-control" id="quiz_title" name="quiz_title" maxlength="120" placeholder="Le quiz" value="{{ old('quiz_title', $rubric->quiz_title) }}">
                        </div>
                    @endif
                    <div class="col-md-12"><button type="submit" class="btn btn-primary">Enregistrer</button></div>
                </form>
            </div>
        </div>

        @if ($rubric->type === 'eval')
            {{-- ===================== QUIZ ===================== --}}
            <div class="panel panel-bordered">
                <div class="panel-heading"><h3 class="panel-title">Quiz · {{ $rubric->questions->count() }} question(s)</h3></div>
                <div class="panel-body">
                    <table class="table pc-table">
                        <thead><tr><th style="width: 40px">#</th><th>Question</th><th>Bonne réponse</th><th style="width: 110px">Image</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($rubric->questions as $k => $q)
                                <tr>
                                    <td>{{ $k + 1 }}</td>
                                    <td>{{ $q->question }}</td>
                                    <td><span class="pc-badge ok">{{ ['A', 'B', 'C', 'D'][$q->correct] ?? '?' }}</span> {{ $q->answers[$q->correct] ?? '' }}</td>
                                    <td>@if ($q->imageUrl())<img src="{{ $q->imageUrl() }}" class="pc-thumb" alt="">@else<span class="pc-muted">—</span>@endif</td>
                                    <td class="pc-actions">
                                        @include('dashboard.pharma.content._move', ['route' => route('dashboard.pharma.content.questions.move', $q), 'first' => $k === 0, 'last' => $loop->last])
                                        <a href="{{ route('dashboard.pharma.content.questions.edit', $q) }}" class="btn btn-sm btn-primary"><i class="voyager-edit"></i></a>
                                        <form method="POST" action="{{ route('dashboard.pharma.content.questions.destroy', $q) }}" onsubmit="return confirm('Supprimer cette question ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="voyager-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="pc-muted">Aucune question : le quiz n'apparaît pas sur l'écran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <a href="{{ route('dashboard.pharma.content.questions.create', $rubric) }}" class="btn btn-success"><i class="voyager-plus"></i> Ajouter une question</a>
                    <button type="button" class="btn btn-default" data-toggle="collapse" data-target="#quiz-import">Importer un JSON (ex. généré par IA)</button>

                    <div id="quiz-import" class="collapse {{ $errors->has('quiz_json') ? 'in' : '' }}" style="margin-top: 16px">
                        <div class="row">
                            <div class="col-md-6">
                                <form method="POST" action="{{ route('dashboard.pharma.content.rubric.quiz-import', $rubric) }}">
                                    @csrf
                                    <div class="form-group">
                                        <label for="quiz_json">JSON des questions</label>
                                        <textarea class="form-control pc-code" id="quiz_json" name="quiz_json" rows="16" placeholder='[{ "question": "…", "answers": ["…", "…", "…", "…"], "correct": 0, "explanation": "…" }]'>{{ old('quiz_json') }}</textarea>
                                        <div id="quiz-check" class="pc-help"></div>
                                    </div>
                                    <div class="form-group">
                                        <label class="radio-inline"><input type="radio" name="mode" value="append" checked> Ajouter à la suite</label>
                                        <label class="radio-inline"><input type="radio" name="mode" value="replace"> Remplacer toutes les questions</label>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Importer</button>
                                </form>
                                <details style="margin-top: 14px">
                                    <summary class="pc-muted" style="cursor: pointer">JSON du quiz actuel (pour le reprendre ou le faire améliorer)</summary>
                                    <textarea class="form-control pc-code" rows="10" readonly style="margin-top: 8px">{{ $quizJson }}</textarea>
                                </details>
                            </div>
                            <div class="col-md-6">
                                @include('dashboard.pharma.content._rules_quiz', ['symptomTitle' => $rubric->symptom->title])
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===================== BILAN ===================== --}}
            <div class="panel panel-bordered">
                <div class="panel-heading"><h3 class="panel-title">Bilan personnel</h3></div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form method="POST" action="{{ route('dashboard.pharma.content.rubric.bilan', $rubric) }}">
                                @csrf @method('PUT')
                                <div class="form-group">
                                    <label for="bilan">JSON du bilan</label>
                                    <textarea class="form-control pc-code" id="bilan" name="bilan" rows="24" placeholder='{ "questions": [ … ] }'>{{ old('bilan', $bilanJson) }}</textarea>
                                    <p class="pc-help">Laisser vide pour retirer le bilan (la carte « Mon bilan personnel » affiche alors « bientôt »).</p>
                                </div>
                                <button type="submit" class="btn btn-primary">Enregistrer le bilan</button>
                            </form>
                            <div class="pc-preview" id="bilan-preview"></div>
                        </div>
                        <div class="col-md-6">
                            @include('dashboard.pharma.content._rules_bilan', ['symptomTitle' => $rubric->symptom->title])
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- ===================== VIDÉOS ===================== --}}
            <div class="panel panel-bordered">
                <div class="panel-heading">
                    <h3 class="panel-title">{{ $rubric->type === 'faq' ? 'Questions' : 'Vidéos' }} · {{ $rubric->videos->count() }}</h3>
                </div>
                <div class="panel-body">
                    <table class="table pc-table">
                        <thead>
                            <tr>
                                <th style="width: 40px">#</th><th style="width: 110px">Vignette</th>
                                <th>{{ $rubric->type === 'faq' ? 'Question' : 'Titre' }}</th><th>Durée</th>
                                @if ($rubric->type === 'videos')<th>Chapitres</th>@endif
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rubric->videos as $k => $v)
                                <tr>
                                    <td>{{ $k + 1 }}</td>
                                    <td>@if ($v->thumbnailUrl())<img src="{{ $v->thumbnailUrl() }}" class="pc-thumb" alt="">@else<span class="pc-thumb none">sans image</span>@endif</td>
                                    <td>
                                        <strong>{{ $v->title }}</strong>
                                        <div class="pc-help" style="word-break: break-all">{{ \Illuminate\Support\Str::limit($v->url, 90) }}</div>
                                    </td>
                                    <td>{{ \App\Support\Pharma\PharmaContentService::formatDuration($v->duration) ?: '—' }}</td>
                                    @if ($rubric->type === 'videos')<td>{{ count($v->chapterList()) ?: '—' }}</td>@endif
                                    <td class="pc-actions">
                                        @include('dashboard.pharma.content._move', ['route' => route('dashboard.pharma.content.videos.move', $v), 'first' => $k === 0, 'last' => $loop->last])
                                        <a href="{{ route('dashboard.pharma.content.videos.edit', $v) }}" class="btn btn-sm btn-primary"><i class="voyager-edit"></i></a>
                                        <form method="POST" action="{{ route('dashboard.pharma.content.videos.destroy', $v) }}" onsubmit="return confirm('Supprimer cet élément ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="voyager-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="pc-muted">Rien pour l'instant : la rubrique affiche « bientôt » sur l'écran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <a href="{{ route('dashboard.pharma.content.videos.create', $rubric) }}" class="btn btn-success">
                        <i class="voyager-plus"></i> {{ $rubric->type === 'faq' ? 'Ajouter une question' : 'Ajouter une vidéo' }}
                    </a>
                </div>
            </div>
        @endif
    </div>
@stop

@section('javascript')
    <script>
        (function () {
            // Copier une consigne pour l'IA.
            document.querySelectorAll('[data-copy]').forEach(function (b) {
                b.addEventListener('click', function () {
                    var t = document.querySelector(b.getAttribute('data-copy')).textContent;
                    navigator.clipboard.writeText(t).then(function () { b.textContent = 'Copié'; setTimeout(function () { b.textContent = 'Copier'; }, 1500); });
                });
            });

            function esc(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); }
            var FLAG = { warn: 'pharmacien', doctor: 'avis rapide', urgent: 'sans attendre' };
            var TYPE = { single: 'une réponse', multi: 'plusieurs réponses', scale: 'échelle 0–10', body: 'silhouette de dos' };

            // Aperçu du bilan pendant la saisie (le serveur vérifie de nouveau à l'enregistrement).
            var bilan = document.getElementById('bilan');
            if (bilan) {
                var out = document.getElementById('bilan-preview');
                var paint = function () {
                    var t = bilan.value.trim();
                    if (!t) { out.innerHTML = ''; return; }
                    var d;
                    try { d = JSON.parse(t); } catch (e) { out.innerHTML = '<div class="text-danger">JSON illisible : ' + esc(e.message) + '</div>'; return; }
                    if (!d || !Array.isArray(d.questions)) { out.innerHTML = '<div class="text-danger">Il faut un objet { "questions": [ … ] }.</div>'; return; }
                    var h = '<strong>Aperçu · ' + d.questions.length + ' question(s)</strong><ol>';
                    d.questions.forEach(function (q) {
                        h += '<li><strong>' + esc(q.q) + '</strong> <span class="pc-muted">(' + esc(TYPE[q.type] || q.type) + ' · « ' + esc(q.short) + ' »)</span>';
                        if (q.type === 'scale') {
                            if (q.flagFrom != null) h += '<div class="pc-help">À partir de ' + esc(q.flagFrom) + ' : <span class="pc-flag ' + esc(q.flag) + '">' + esc(FLAG[q.flag] || q.flag) + '</span> ' + esc(q.note) + '</div>';
                        } else {
                            h += '<div class="pc-help">' + (q.options || []).map(function (o) {
                                return esc(o.label) + (o.flag ? ' <span class="pc-flag ' + esc(o.flag) + '">' + esc(FLAG[o.flag] || o.flag) + '</span>' : '') + (o.none ? ' <em>(aucun)</em>' : '');
                            }).join(' · ') + '</div>';
                        }
                        h += '</li>';
                    });
                    out.innerHTML = h + '</ol>';
                };
                bilan.addEventListener('input', paint);
                paint();
            }

            // Vérification rapide du JSON de quiz avant import.
            var quiz = document.getElementById('quiz_json');
            if (quiz) {
                var chk = document.getElementById('quiz-check');
                var check = function () {
                    var t = quiz.value.trim();
                    if (!t) { chk.textContent = ''; return; }
                    try {
                        var d = JSON.parse(t), list = Array.isArray(d) ? d : (d && d.questions);
                        if (!Array.isArray(list)) throw new Error('il faut une liste de questions');
                        var bad = list.filter(function (q) { return !q || !q.question || !Array.isArray(q.answers) || q.answers.length !== 4 || !(q.correct >= 0 && q.correct <= 3); }).length;
                        chk.className = bad ? 'pc-help text-danger' : 'pc-help text-success';
                        chk.textContent = list.length + ' question(s) lue(s)' + (bad ? ', dont ' + bad + ' incomplète(s)' : ', prêtes à importer.');
                    } catch (e) {
                        chk.className = 'pc-help text-danger';
                        chk.textContent = 'JSON illisible : ' + e.message;
                    }
                };
                quiz.addEventListener('input', check);
                check();
            }
        })();
    </script>
@stop
