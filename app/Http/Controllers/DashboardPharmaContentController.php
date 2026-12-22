<?php

namespace App\Http\Controllers;

use App\Models\PharmaQuizQuestion;
use App\Models\PharmaRubric;
use App\Models\PharmaSymptom;
use App\Models\PharmaVideo;
use App\Support\Pharma\PharmaContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Contenu des écrans Pharma : symptômes, leurs quatre rubriques, vidéos (liens S3), quiz et bilan.
 * Chaque enregistrement change la version des écrans, qui se rechargent au prochain moment calme.
 */
class DashboardPharmaContentController extends Controller
{
    public function __construct(private PharmaContentService $content)
    {
    }

    /* ===================== SYMPTÔMES ===================== */

    /**
     * GET /admin/dashboard/pharma/content
     */
    public function index()
    {
        $symptoms = PharmaSymptom::query()
            ->with(['rubrics' => fn ($q) => $q->withCount(['videos', 'questions'])])
            ->orderBy('position')->orderBy('id')
            ->get();

        return view('dashboard.pharma.content.index', compact('symptoms'));
    }

    /**
     * GET /admin/dashboard/pharma/content/{symptom}
     */
    public function symptom(PharmaSymptom $symptom)
    {
        $symptom->load(['rubrics' => fn ($q) => $q->withCount(['videos', 'questions'])]);

        return view('dashboard.pharma.content.symptom', compact('symptom'));
    }

    /**
     * PUT /admin/dashboard/pharma/content/{symptom}
     */
    public function updateSymptom(Request $request, PharmaSymptom $symptom)
    {
        $data = $request->validate([
            'title'    => 'required|string|max:120',
            'subtitle' => 'nullable|string|max:200',
            'color'    => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'icon'     => ['nullable', \Illuminate\Validation\Rule::in(array_keys(PharmaSymptom::ICONS))],
        ], [], ['title' => 'titre', 'subtitle' => 'sous-titre', 'color' => 'couleur', 'icon' => 'pictogramme']);
        $data['color'] = strtoupper($data['color']);
        $data['icon'] = $data['icon'] ?: null;
        if ($request->has('visible_sent')) {
            $visible = $request->boolean('visible');
            if ($visible && !$symptom->visible && $this->visibleCount() >= PharmaSymptom::MAX_VISIBLE) {
                return back()->withInput()->withErrors(['visible' => 'Dix catégories sont déjà affichées : masquez-en une avant d\'afficher celle-ci.']);
            }
            $data['visible'] = $visible;
        }
        $symptom->update($data);
        $this->content->touch();

        return back()->with(['message' => 'Symptôme enregistré.', 'alert-type' => 'success']);
    }

    /**
     * Affiche ou masque une catégorie sur l'accueil des écrans.
     * POST /admin/dashboard/pharma/content/{symptom}/visible
     */
    public function toggleSymptom(PharmaSymptom $symptom)
    {
        if (!$symptom->visible && $this->visibleCount() >= PharmaSymptom::MAX_VISIBLE) {
            return back()->with(['message' => 'Dix catégories sont déjà affichées : masquez-en une d\'abord.', 'alert-type' => 'error']);
        }
        $symptom->update(['visible' => !$symptom->visible]);
        $this->content->touch();

        return back()->with([
            'message'    => $symptom->title . ($symptom->visible ? ' est affichée sur les écrans.' : ' est masquée sur les écrans.'),
            'alert-type' => 'success',
        ]);
    }

    /**
     * Ordre des catégories sur l'accueil.
     * POST /admin/dashboard/pharma/content/{symptom}/move  (dir = up | down)
     */
    public function moveSymptom(Request $request, PharmaSymptom $symptom)
    {
        $this->move(PharmaSymptom::query()->orderBy('position')->orderBy('id')->get(), $symptom->id, $request->input('dir'));

        return back();
    }

    private function visibleCount(): int
    {
        return PharmaSymptom::query()->where('visible', true)->count();
    }

    /* ===================== RUBRIQUES ===================== */

    /**
     * GET /admin/dashboard/pharma/content/rubrics/{rubric}
     */
    public function rubric(PharmaRubric $rubric)
    {
        $rubric->load(['symptom', 'videos', 'questions']);

        return view('dashboard.pharma.content.rubric', [
            'rubric'   => $rubric,
            'quizJson' => json_encode($rubric->questions->map(fn (PharmaQuizQuestion $q) => array_filter([
                'question'    => $q->question,
                'answers'     => array_values($q->answers ?? []),
                'correct'     => $q->correct,
                'explanation' => $q->explanation,
                'image'       => $q->imageUrl(),
            ], fn ($v) => $v !== null))->all(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'bilanJson' => $rubric->bilan ? json_encode($rubric->bilan, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '',
        ]);
    }

    /**
     * PUT /admin/dashboard/pharma/content/rubrics/{rubric}
     */
    public function updateRubric(Request $request, PharmaRubric $rubric)
    {
        $data = $request->validate([
            'title'      => 'required|string|max:120',
            'subtitle'   => 'nullable|string|max:200',
            'quiz_title' => 'nullable|string|max:120',
        ], [], ['title' => 'titre', 'subtitle' => 'sous-titre', 'quiz_title' => 'titre du quiz']);
        if ($rubric->type !== 'eval') {
            unset($data['quiz_title']);
        }
        $rubric->update($data);
        $this->content->touch();

        return back()->with(['message' => 'Rubrique enregistrée.', 'alert-type' => 'success']);
    }

    /**
     * PUT /admin/dashboard/pharma/content/rubrics/{rubric}/bilan
     * Texte JSON vérifié (règles : PharmaContentService::checkBilan) ; vide = pas de bilan.
     */
    public function saveBilan(Request $request, PharmaRubric $rubric)
    {
        abort_unless($rubric->type === 'eval', 404);
        $text = trim((string) $request->input('bilan'));
        if ($text === '') {
            $rubric->update(['bilan' => null]);
            $this->content->touch();

            return back()->with(['message' => 'Bilan retiré.', 'alert-type' => 'success']);
        }
        $data = json_decode($text, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->withInput()->withErrors(['bilan' => 'JSON illisible : ' . json_last_error_msg()]);
        }
        if ($errors = $this->content->checkBilan($data)) {
            return back()->withInput()->withErrors(['bilan' => $errors]);
        }
        $rubric->update(['bilan' => $data]);
        $this->content->touch();

        return back()->with(['message' => 'Bilan enregistré.', 'alert-type' => 'success']);
    }

    /* ===================== VIDÉOS ===================== */

    /**
     * GET /admin/dashboard/pharma/content/rubrics/{rubric}/videos/create
     */
    public function createVideo(PharmaRubric $rubric)
    {
        abort_if($rubric->type === 'eval', 404);

        return view('dashboard.pharma.content.video', ['rubric' => $rubric->load('symptom'), 'video' => null]);
    }

    /**
     * POST /admin/dashboard/pharma/content/rubrics/{rubric}/videos
     */
    public function storeVideo(Request $request, PharmaRubric $rubric)
    {
        abort_if($rubric->type === 'eval', 404);
        $data = $this->videoData($request, $rubric);
        $data['position'] = (int) $rubric->videos()->max('position') + 1;
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->content->storeImage($request->file('thumbnail'));
        }
        $rubric->videos()->create($data);
        $this->content->touch();

        return redirect()->route('dashboard.pharma.content.rubric', $rubric)
            ->with(['message' => 'Vidéo ajoutée.', 'alert-type' => 'success']);
    }

    /**
     * GET /admin/dashboard/pharma/content/videos/{video}/edit
     */
    public function editVideo(PharmaVideo $video)
    {
        return view('dashboard.pharma.content.video', ['rubric' => $video->rubric->load('symptom'), 'video' => $video]);
    }

    /**
     * PUT /admin/dashboard/pharma/content/videos/{video}
     */
    public function updateVideo(Request $request, PharmaVideo $video)
    {
        $data = $this->videoData($request, $video->rubric);
        $old = $video->thumbnail;
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->content->storeImage($request->file('thumbnail'));
        } elseif ($request->boolean('remove_thumbnail')) {
            $data['thumbnail'] = null;
        }
        $video->update($data);
        if ($old !== $video->thumbnail) {
            $this->content->deleteImage($old);
        }
        $this->content->touch();

        return redirect()->route('dashboard.pharma.content.rubric', $video->rubric_id)
            ->with(['message' => 'Vidéo enregistrée.', 'alert-type' => 'success']);
    }

    /**
     * DELETE /admin/dashboard/pharma/content/videos/{video}
     */
    public function destroyVideo(PharmaVideo $video)
    {
        $rubricId = $video->rubric_id;
        $this->content->deleteImage($video->thumbnail);
        $video->delete();
        $this->content->touch();

        return redirect()->route('dashboard.pharma.content.rubric', $rubricId)
            ->with(['message' => 'Vidéo supprimée.', 'alert-type' => 'success']);
    }

    /**
     * POST /admin/dashboard/pharma/content/videos/{video}/move  (dir = up | down)
     */
    public function moveVideo(Request $request, PharmaVideo $video)
    {
        $this->move($video->rubric->videos()->get(), $video->id, $request->input('dir'));

        return back();
    }

    private function videoData(Request $request, PharmaRubric $rubric): array
    {
        $isFaq = $rubric->type === 'faq';
        $data = $request->validate([
            'title'     => 'required|string|max:255',
            'url'       => 'required|url|max:1000',
            'duration'  => ['nullable', 'regex:/^(\d+|\d+:\d{1,2}(:\d{1,2})?)$/'],
            'chapters'  => 'nullable|string|max:5000',
            'thumbnail' => 'nullable|image|max:10240',
        ], [
            'duration.regex' => 'La durée s\'écrit m:ss (ex. 1:45), h:mm:ss, ou en secondes.',
        ], [
            'title' => $isFaq ? 'question' : 'titre', 'url' => 'lien de la vidéo', 'duration' => 'durée', 'thumbnail' => 'vignette',
        ]);
        unset($data['thumbnail']);
        $data['duration'] = PharmaContentService::parseDuration($data['duration'] ?? null);
        $data['chapters'] = $isFaq ? null : (trim((string) ($data['chapters'] ?? '')) ?: null);

        return $data;
    }

    /* ===================== QUIZ ===================== */

    /**
     * GET /admin/dashboard/pharma/content/rubrics/{rubric}/questions/create
     */
    public function createQuestion(PharmaRubric $rubric)
    {
        abort_unless($rubric->type === 'eval', 404);

        return view('dashboard.pharma.content.question', ['rubric' => $rubric->load('symptom'), 'question' => null]);
    }

    /**
     * POST /admin/dashboard/pharma/content/rubrics/{rubric}/questions
     */
    public function storeQuestion(Request $request, PharmaRubric $rubric)
    {
        abort_unless($rubric->type === 'eval', 404);
        $data = $this->questionData($request);
        $data['position'] = (int) $rubric->questions()->max('position') + 1;
        if ($request->hasFile('image')) {
            $data['image'] = $this->content->storeImage($request->file('image'));
        }
        $rubric->questions()->create($data);
        $this->content->touch();

        return redirect()->route('dashboard.pharma.content.rubric', $rubric)
            ->with(['message' => 'Question ajoutée.', 'alert-type' => 'success']);
    }

    /**
     * GET /admin/dashboard/pharma/content/questions/{question}/edit
     */
    public function editQuestion(PharmaQuizQuestion $question)
    {
        return view('dashboard.pharma.content.question', ['rubric' => $question->rubric->load('symptom'), 'question' => $question]);
    }

    /**
     * PUT /admin/dashboard/pharma/content/questions/{question}
     */
    public function updateQuestion(Request $request, PharmaQuizQuestion $question)
    {
        $data = $this->questionData($request);
        $old = $question->image;
        if ($request->hasFile('image')) {
            $data['image'] = $this->content->storeImage($request->file('image'));
        } elseif ($request->boolean('remove_image')) {
            $data['image'] = null;
        }
        $question->update($data);
        if ($old !== $question->image) {
            $this->content->deleteImage($old);
        }
        $this->content->touch();

        return redirect()->route('dashboard.pharma.content.rubric', $question->rubric_id)
            ->with(['message' => 'Question enregistrée.', 'alert-type' => 'success']);
    }

    /**
     * DELETE /admin/dashboard/pharma/content/questions/{question}
     */
    public function destroyQuestion(PharmaQuizQuestion $question)
    {
        $rubricId = $question->rubric_id;
        $this->content->deleteImage($question->image);
        $question->delete();
        $this->content->touch();

        return redirect()->route('dashboard.pharma.content.rubric', $rubricId)
            ->with(['message' => 'Question supprimée.', 'alert-type' => 'success']);
    }

    /**
     * POST /admin/dashboard/pharma/content/questions/{question}/move  (dir = up | down)
     */
    public function moveQuestion(Request $request, PharmaQuizQuestion $question)
    {
        $this->move($question->rubric->questions()->get(), $question->id, $request->input('dir'));

        return back();
    }

    /**
     * POST /admin/dashboard/pharma/content/rubrics/{rubric}/quiz-import
     * JSON (règles : PharmaContentService::checkQuiz), à ajouter à la suite ou à la place des questions actuelles.
     */
    public function importQuiz(Request $request, PharmaRubric $rubric)
    {
        abort_unless($rubric->type === 'eval', 404);
        $data = json_decode((string) $request->input('quiz_json'), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return back()->withInput()->withErrors(['quiz_json' => 'JSON illisible : ' . json_last_error_msg()]);
        }
        [$questions, $errors] = $this->content->checkQuiz($data);
        if ($errors) {
            return back()->withInput()->withErrors(['quiz_json' => $errors]);
        }
        $replace = $request->input('mode') === 'replace';

        DB::transaction(function () use ($rubric, $questions, $replace) {
            if ($replace) {
                foreach ($rubric->questions as $q) {
                    $this->content->deleteImage($q->image);
                }
                $rubric->questions()->delete();
            }
            $pos = $replace ? 0 : (int) $rubric->questions()->max('position') + 1;
            foreach ($questions as $q) {
                $rubric->questions()->create($q + ['position' => $pos++]);
            }
        });
        $this->content->touch();

        return back()->with([
            'message' => count($questions) . ' question(s) importée(s)' . ($replace ? ' à la place des précédentes.' : '.'),
            'alert-type' => 'success',
        ]);
    }

    private function questionData(Request $request): array
    {
        $data = $request->validate([
            'question'    => 'required|string|max:500',
            'answers'     => 'required|array|size:4',
            'answers.*'   => 'required|string|max:200',
            'correct'     => 'required|integer|between:0,3',
            'explanation' => 'nullable|string|max:1000',
            'image'       => 'nullable|image|max:10240',
        ], [
            'answers.*.required' => 'Les 4 réponses sont obligatoires.',
            'correct.required'   => 'Indiquez la bonne réponse.',
        ], ['question' => 'question', 'explanation' => 'explication', 'image' => 'image']);
        unset($data['image']);
        $data['answers'] = array_values(array_map('trim', $data['answers']));
        $data['correct'] = (int) $data['correct'];

        return $data;
    }

    /* ===================== ORDRE ===================== */

    /** Échange un élément avec son voisin (haut ou bas) et renumérote la liste. */
    private function move($items, int $id, ?string $dir): void
    {
        $list = $items->values();
        $i = $list->search(fn ($m) => $m->id === $id);
        $j = $dir === 'up' ? $i - 1 : $i + 1;
        if ($i === false || $j < 0 || $j >= $list->count()) {
            return;
        }
        $arr = $list->all();
        [$arr[$i], $arr[$j]] = [$arr[$j], $arr[$i]];
        DB::transaction(function () use ($arr) {
            foreach ($arr as $k => $m) {
                if ($m->position !== $k) {
                    $m->forceFill(['position' => $k])->save();
                }
            }
        });
        $this->content->touch();
    }
}
