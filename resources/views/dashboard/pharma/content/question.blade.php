@extends('voyager::master')

@section('page_title', ' ' . ($question ? 'Modifier' : 'Ajouter') . ' une question — ' . $rubric->title)

@section('page_header')
    <div class="container-fluid">
        <h1 class="page-title"><span class="pc-dot" style="background: {{ $rubric->symptom->color }}; width: 20px; height: 20px"></span>{{ $question ? 'Modifier' : 'Ajouter' }} une question du quiz</h1>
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

        @php($answers = old('answers', $question->answers ?? ['', '', '', '']))
        @php($correct = (string) old('correct', $question->correct ?? ''))
        <form method="POST" enctype="multipart/form-data"
              action="{{ $question ? route('dashboard.pharma.content.questions.update', $question) : route('dashboard.pharma.content.questions.store', $rubric) }}">
            @csrf
            @if ($question) @method('PUT') @endif
            <div class="row">
                <div class="col-md-7">
                    <div class="panel panel-bordered">
                        <div class="panel-body">
                            <div class="form-group">
                                <label for="question">Question</label>
                                <textarea class="form-control" id="question" name="question" rows="2" required maxlength="500">{{ old('question', $question->question ?? '') }}</textarea>
                                <p class="pc-help">Idéalement moins de 110 caractères (2 lignes à l'écran).</p>
                            </div>
                            <label>Réponses <span class="pc-muted" style="font-weight: 400">— cochez la bonne</span></label>
                            @foreach (['A', 'B', 'C', 'D'] as $k => $letter)
                                <div class="pc-answer">
                                    <input type="radio" name="correct" value="{{ $k }}" required @checked($correct === (string) $k) aria-label="Bonne réponse {{ $letter }}">
                                    <span class="letter">{{ $letter }}</span>
                                    <input type="text" class="form-control" name="answers[]" required maxlength="200" value="{{ $answers[$k] ?? '' }}">
                                </div>
                            @endforeach
                            <div class="form-group" style="margin-top: 14px">
                                <label for="explanation">Explication</label>
                                <textarea class="form-control" id="explanation" name="explanation" rows="3" maxlength="1000">{{ old('explanation', $question->explanation ?? '') }}</textarea>
                                <p class="pc-help">Affichée après la réponse, qu'elle soit bonne ou non (1 ou 2 phrases).</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="panel panel-bordered">
                        <div class="panel-heading"><h3 class="panel-title">Image (facultative)</h3></div>
                        <div class="panel-body">
                            @if ($question && $question->imageUrl())
                                <img src="{{ $question->imageUrl() }}" class="pc-img" alt="">
                                <label class="checkbox-inline" style="margin-bottom: 10px"><input type="checkbox" name="remove_image" value="1"> Retirer l'image</label>
                            @endif
                            <img id="img-new" class="pc-img" alt="" style="display: none">
                            <input type="file" name="image" id="image" accept="image/*">
                            <p class="pc-help">Affichée au-dessus de la question (JPEG ou PNG, 10 Mo au plus).</p>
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
            var file = document.getElementById('image'), img = document.getElementById('img-new');
            file.addEventListener('change', function () {
                if (file.files && file.files[0]) { img.src = URL.createObjectURL(file.files[0]); img.style.display = ''; } else { img.style.display = 'none'; }
            });
        })();
    </script>
@stop
