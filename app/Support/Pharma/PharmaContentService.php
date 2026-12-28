<?php

namespace App\Support\Pharma;

use App\Models\PharmaQuizQuestion;
use App\Models\PharmaRubric;
use App\Models\PharmaSetting;
use App\Models\PharmaSymptom;
use App\Models\PharmaVideo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

/**
 * Contenu des écrans Pharma (symptômes, rubriques, vidéos, quiz, bilan) : lecture pour l'écran, règles des JSON
 * (bilan et quiz, aussi utilisables pour une génération par IA), fichiers, et signal de mise à jour des écrans.
 */
class PharmaContentService
{
    private const IMAGE_FOLDER = 'pharma-content';
    /** Vignettes affichées au plus ~830 px de large sur l'écran (×1,5 pour les écrans denses). */
    private const IMAGE_MAX_WIDTH = 1280;
    private const DEFAULTS = 'database/data/pharma_content.json';

    public const FLAGS = ['warn', 'doctor', 'urgent'];
    public const BILAN_TYPES = ['single', 'multi', 'scale', 'body'];

    /* ===================== ÉCRAN ===================== */

    /**
     * Symptômes dans la forme lue par l'écran (SYMPTOMS côté JS). Sans les tables (migration pas encore passée),
     * le contenu de départ du fichier JSON.
     */
    public function screenSymptoms(): array
    {
        if (!Schema::hasTable('pharma_symptoms')) {
            return $this->defaultsForScreen();
        }

        $symptoms = PharmaSymptom::query()
            ->with(['rubrics.videos', 'rubrics.questions'])
            // Catégories masquées dans le CMS : absentes de l'écran (migration du 22/12 pas encore passée : toutes).
            ->when(Schema::hasColumn('pharma_symptoms', 'visible'), fn ($q) => $q->where('visible', true))
            ->orderBy('position')->orderBy('id')
            ->limit(PharmaSymptom::MAX_VISIBLE)
            ->get();

        return $symptoms->map(function (PharmaSymptom $s) {
            $cats = [];
            $content = [];
            foreach (PharmaRubric::SLOTS as $slot => $type) {
                $r = $s->rubric($slot);
                $cats[$slot] = ['title' => $r?->title ?? '', 'sub' => $r?->subtitle ?? ''];
                if ($r && ($c = $this->rubricForScreen($r))) {
                    $content[$slot] = $c;
                }
            }

            return [
                'key'          => $s->key,
                'title'        => $s->title,
                'sub'          => $s->subtitle ?? '',
                'c1'           => $s->color,
                'icon'         => $s->icon,
                'media'        => [],
                'evaluate'     => $cats['eval']['title'],
                'evaluateSub'  => $cats['eval']['sub'],
                'solutions'    => $cats['solutions']['title'],
                'solutionsSub' => $cats['solutions']['sub'],
                'cats'         => $cats,
                'content'      => (object) $content,
            ];
        })->all();
    }

    /** Contenu d'une rubrique pour l'écran, ou null si elle est vide (l'écran affiche alors « bientôt »). */
    private function rubricForScreen(PharmaRubric $r): ?array
    {
        if ($r->type === 'eval') {
            $questions = $r->questions->map(fn (PharmaQuizQuestion $q) => [
                'q'       => $q->question,
                'image'   => $q->imageUrl(),
                'answers' => array_values($q->answers ?? []),
                'correct' => $q->correct,
                'explain' => $q->explanation ?? '',
            ])->all();
            $bilan = is_array($r->bilan) && !empty($r->bilan['questions']) ? $r->bilan : null;
            if (!$bilan && !$questions) {
                return null;
            }

            return [
                'type'  => 'eval',
                'bilan' => $bilan,
                'quiz'  => ['title' => $r->quiz_title ?: 'Le quiz', 'questions' => $questions],
            ];
        }

        $items = $r->videos->map(fn (PharmaVideo $v) => [
            'title'    => $v->title,
            'src'      => $v->url,
            'poster'   => $v->thumbnailUrl(),
            'duration' => $v->duration,
            'chapters' => $r->type === 'videos' ? $v->chapterList() : [],
        ])->all();
        if (!$items) {
            return null;
        }

        if ($r->type === 'faq') {
            return ['type' => 'faq', 'items' => array_map(fn ($i) => [
                'question' => $i['title'],
                'video'    => ['title' => $i['title'], 'src' => $i['src'], 'poster' => $i['poster'], 'duration' => $i['duration']],
            ], $items)];
        }

        return ['type' => 'videos', 'items' => $items];
    }

    /** Même forme, directement depuis le fichier du contenu de départ. */
    private function defaultsForScreen(): array
    {
        return array_map(function (array $s) {
            $r = $s['rubrics'];
            $cats = [];
            foreach (PharmaRubric::SLOTS as $slot => $type) {
                $cats[$slot] = ['title' => $r[$slot]['title'] ?? '', 'sub' => $r[$slot]['subtitle'] ?? ''];
            }
            $content = [];
            if (!empty($r['eval']['bilan']) || !empty($r['eval']['quiz'])) {
                $content['eval'] = [
                    'type'  => 'eval',
                    'bilan' => $r['eval']['bilan'] ?? null,
                    'quiz'  => ['title' => $r['eval']['quiz_title'] ?? 'Le quiz', 'questions' => array_map(fn ($q) => [
                        'q' => $q['question'], 'image' => $q['image'] ?? null, 'answers' => $q['answers'],
                        'correct' => $q['correct'], 'explain' => $q['explanation'] ?? '',
                    ], $r['eval']['quiz'] ?? [])],
                ];
            }
            foreach (['solutions', 'what'] as $slot) {
                if (!empty($r[$slot]['items'])) {
                    $content[$slot] = ['type' => 'videos', 'items' => array_map(fn ($v) => [
                        'title' => $v['title'], 'src' => $v['url'], 'poster' => null, 'duration' => $v['duration'] ?? null,
                        'chapters' => self::parseChapters($v['chapters'] ?? null),
                    ], $r[$slot]['items'])];
                }
            }
            if (!empty($r['daily']['items'])) {
                $content['daily'] = ['type' => 'faq', 'items' => array_map(fn ($v) => [
                    'question' => $v['title'],
                    'video'    => ['title' => $v['title'], 'src' => $v['url'], 'poster' => null, 'duration' => $v['duration'] ?? null],
                ], $r['daily']['items'])];
            }

            return [
                'key' => $s['key'], 'title' => $s['title'], 'sub' => $s['subtitle'] ?? '', 'c1' => $s['color'],
                'icon' => $s['icon'] ?? null, 'media' => [],
                'evaluate' => $cats['eval']['title'], 'evaluateSub' => $cats['eval']['sub'],
                'solutions' => $cats['solutions']['title'], 'solutionsSub' => $cats['solutions']['sub'],
                'cats' => $cats, 'content' => (object) $content,
            ];
        }, array_slice(array_values(array_filter($this->defaults()['symptoms'] ?? [], fn ($s) => $s['visible'] ?? true)), 0, PharmaSymptom::MAX_VISIBLE));
    }

    /* ===================== CONTENU DE DÉPART ===================== */

    public function defaults(): array
    {
        $path = base_path(self::DEFAULTS);

        return is_file($path) ? (json_decode(file_get_contents($path), true) ?: []) : [];
    }

    /** Anciennes clés des six symptômes devenus catégories le 22/12/2026 (nouvelle clé => ancienne). */
    public const RENAMED_KEYS = [
        'entorses'      => 'entorse',
        'neuro-rhumato' => 'tendinites',
        'phlebologie'   => 'retour-veineux',
        'podologie'     => 'hallux-valgus',
    ];

    /** Couleurs d'origine remplacées par la palette des dix catégories (seulement si personne ne les a changées). */
    private const OLD_COLORS = ['dos' => '#FACB2F', 'arthrose' => '#73CF4B'];

    /**
     * Passage aux dix catégories, sans risque à relancer :
     *  - renomme les symptômes aux anciennes clés (tendinites → Neuro / Rhumato…), avec nouveau titre, couleur,
     *    pictogramme, et remet l'ordre de l'accueil dans l'ordre du fichier de départ ;
     *  - donne son pictogramme à une catégorie qui n'en a pas, recolore Mal de dos et Arthrose s'ils ont encore
     *    leur couleur d'origine.
     * Ne touche à rien de ce qui a été modifié dans le CMS depuis. Les catégories absentes sont créées par seedDefaults().
     *
     * @return array{renamed: int, updated: int}
     */
    public function upgradeToCategories(): array
    {
        $done = ['renamed' => 0, 'updated' => 0];
        if (!Schema::hasColumn('pharma_symptoms', 'visible')) {
            return $done;
        }
        $defaults = $this->defaults()['symptoms'] ?? [];

        DB::transaction(function () use ($defaults, &$done) {
            foreach ($defaults as $s) {
                $row = PharmaSymptom::query()->where('key', $s['key'])->first();
                if (!$row && isset(self::RENAMED_KEYS[$s['key']])) {
                    $row = PharmaSymptom::query()->where('key', self::RENAMED_KEYS[$s['key']])->first();
                    if ($row) {
                        $row->forceFill([
                            'key' => $s['key'], 'title' => $s['title'], 'color' => $s['color'],
                            'icon' => $s['icon'] ?? null, 'visible' => true,
                        ])->save();
                        $done['renamed']++;
                        continue;
                    }
                }
                if (!$row) {
                    continue;
                }
                $changes = [];
                if (!$row->icon && !empty($s['icon'])) {
                    $changes['icon'] = $s['icon'];
                }
                if (isset(self::OLD_COLORS[$s['key']]) && strtoupper((string) $row->color) === self::OLD_COLORS[$s['key']]) {
                    $changes['color'] = $s['color'];
                }
                if ($changes) {
                    $row->forceFill($changes)->save();
                    $done['updated']++;
                }
            }

            // Premier passage aux catégories : l'accueil reprend l'ordre du fichier de départ.
            if ($done['renamed']) {
                foreach ($defaults as $i => $s) {
                    PharmaSymptom::query()->where('key', $s['key'])->update(['position' => $i]);
                }
            }
        });

        return $done;
    }

    /**
     * Crée les symptômes absents (par clé) avec leurs rubriques et leur contenu de départ.
     * Avec $fillEmpty (seeder) : crée aussi les rubriques manquantes des symptômes existants et remplit celles qui
     * sont vides (sans vidéo, ni question, ni bilan). Ne modifie jamais un contenu déjà saisi.
     */
    public function seedDefaults(bool $fillEmpty = false): array
    {
        $done = ['symptoms' => 0, 'rubrics' => 0];
        DB::transaction(function () use ($fillEmpty, &$done) {
            foreach ($this->defaults()['symptoms'] ?? [] as $i => $s) {
                $symptom = PharmaSymptom::query()->where('key', $s['key'])->first();
                if ($symptom && !$fillEmpty) {
                    continue;
                }
                if (!$symptom) {
                    $symptom = PharmaSymptom::create([
                        'key' => $s['key'], 'position' => $i, 'title' => $s['title'],
                        'subtitle' => $s['subtitle'] ?? null, 'color' => $s['color'],
                    ] + (Schema::hasColumn('pharma_symptoms', 'visible')
                        ? ['icon' => $s['icon'] ?? null, 'visible' => $s['visible'] ?? true]
                        : []));
                    $done['symptoms']++;
                }
                foreach (PharmaRubric::SLOTS as $slot => $type) {
                    $d = $s['rubrics'][$slot] ?? [];
                    $rubric = $symptom->rubrics()->where('slot', $slot)->first();
                    if (!$rubric) {
                        $rubric = $symptom->rubrics()->create([
                            'slot' => $slot, 'type' => $type, 'title' => $d['title'] ?? $slot,
                            'subtitle' => $d['subtitle'] ?? null, 'quiz_title' => $d['quiz_title'] ?? null,
                        ]);
                    } elseif ($rubric->videos()->exists() || $rubric->questions()->exists() || $rubric->bilan) {
                        continue;
                    }
                    $filled = false;
                    if (!empty($d['bilan'])) {
                        $rubric->update(['bilan' => $d['bilan'], 'quiz_title' => $rubric->quiz_title ?: ($d['quiz_title'] ?? null)]);
                        $filled = true;
                    }
                    foreach ($d['items'] ?? [] as $k => $v) {
                        $rubric->videos()->create([
                            'position' => $k, 'title' => $v['title'], 'url' => $v['url'],
                            'duration' => $v['duration'] ?? null, 'chapters' => $v['chapters'] ?? null,
                        ]);
                        $filled = true;
                    }
                    foreach ($d['quiz'] ?? [] as $k => $q) {
                        $rubric->questions()->create([
                            'position' => $k, 'question' => $q['question'], 'image' => $q['image'] ?? null,
                            'answers' => $q['answers'], 'correct' => $q['correct'], 'explanation' => $q['explanation'] ?? null,
                        ]);
                        $filled = true;
                    }
                    $done['rubrics'] += $filled ? 1 : 0;
                }
            }
        });
        $this->touch();

        return $done;
    }

    /* ===================== MISE À JOUR DES ÉCRANS ===================== */

    /** À appeler après chaque modification : la version des écrans change, ils se rechargent au prochain moment calme. */
    public function touch(): void
    {
        if (Schema::hasColumn('pharma_settings', 'content_stamp')) {
            PharmaSetting::current()->forceFill(['content_stamp' => now()->format('YmdHis') . '-' . Str::random(6)])->save();
        }
        Cache::forget('pharma.screen-content');
    }

    public static function stamp(): string
    {
        try {
            $parts = [Schema::hasColumn('pharma_settings', 'content_stamp')
                ? (string) PharmaSetting::query()->value('content_stamp')
                : ''];
            // Empreinte des tables elles-mêmes (nombre de lignes, dernière modification) : une modification faite hors
            // du CMS (seeder, SQL, autre outil) change aussi la version, même sans passer par touch().
            foreach (['pharma_symptoms', 'pharma_rubrics', 'pharma_videos', 'pharma_quiz_questions'] as $table) {
                if (Schema::hasTable($table)) {
                    $row = DB::table($table)->selectRaw('COUNT(*) AS n, MAX(updated_at) AS u, MAX(id) AS m')->first();
                    $parts[] = $table . ':' . $row->n . ':' . $row->u . ':' . $row->m;
                }
            }

            return implode('|', $parts);
        } catch (\Throwable $e) {
            return '';
        }
    }

    /* ===================== FICHIERS ===================== */

    /** Adresse d'une image : lien complet tel quel (import JSON), sinon chemin sur S3. */
    public static function fileUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        return preg_match('#^https?://#i', $path) ? $path : Storage::disk('s3')->url($path);
    }

    /** Image redimensionnée (1280 px de large au plus), en JPEG, sur S3. */
    public function storeImage(UploadedFile $file): string
    {
        $path = self::IMAGE_FOLDER . '/' . Str::uuid()->toString() . '.jpg';
        $image = Image::make($file->getRealPath())
            ->resize(self::IMAGE_MAX_WIDTH, null, function ($c) {
                $c->aspectRatio();
                $c->upsize();
            })
            ->encode('jpg', 82);
        Storage::disk('s3')->put($path, (string) $image);

        return $path;
    }

    public function deleteImage(?string $path): void
    {
        if ($path && !preg_match('#^https?://#i', $path) && str_starts_with($path, self::IMAGE_FOLDER . '/')) {
            try {
                Storage::disk('s3')->delete($path);
            } catch (\Throwable $e) {
                // Fichier déjà absent : rien à faire.
            }
        }
    }

    /* ===================== DURÉES ET CHAPITRES ===================== */

    /** « 1:45 », « 01:02:03 » ou « 105 » → secondes ; null si vide ou illisible. */
    public static function parseDuration(?string $text): ?int
    {
        $text = trim((string) $text);
        if ($text === '') {
            return null;
        }
        if (ctype_digit($text)) {
            return (int) $text;
        }
        if (preg_match('/^(\d+):(\d{1,2})(?::(\d{1,2}))?$/', $text, $m)) {
            return isset($m[3]) && $m[3] !== '' ? $m[1] * 3600 + $m[2] * 60 + $m[3] : $m[1] * 60 + $m[2];
        }

        return null;
    }

    public static function formatDuration(?int $seconds): string
    {
        if ($seconds === null) {
            return '';
        }
        $h = intdiv($seconds, 3600);
        $m = intdiv($seconds % 3600, 60);
        $s = $seconds % 60;

        return $h ? sprintf('%d:%02d:%02d', $h, $m, $s) : sprintf('%d:%02d', $m, $s);
    }

    /** Une ligne par chapitre, « m:ss Libellé » (même format que les médias) → [{ t, title }], dans l'ordre du temps. */
    public static function parseChapters(?string $text): array
    {
        $out = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $text) as $line) {
            if (preg_match('/^(\d+):(\d+)(?::(\d+))?\s+(.+)$/', trim($line), $m)) {
                $t = isset($m[3]) && $m[3] !== '' ? $m[1] * 3600 + $m[2] * 60 + $m[3] : $m[1] * 60 + $m[2];
                $out[] = ['t' => (int) $t, 'title' => trim($m[4])];
            }
        }
        usort($out, fn ($a, $b) => $a['t'] <=> $b['t']);

        return $out;
    }

    /* ===================== RÈGLES DES JSON (bilan, quiz) ===================== */

    /**
     * Vérifie un quiz importé : [{ question, answers: [4 textes], correct: 0–3, explanation, image? }].
     *
     * @return array{0: array, 1: string[]} questions propres, erreurs
     */
    public function checkQuiz(mixed $data): array
    {
        $errors = [];
        $list = is_array($data) && array_key_exists('questions', $data) ? $data['questions'] : $data;
        if (!is_array($list) || !array_is_list($list) || !$list) {
            return [[], ['Le JSON doit être une liste de questions (ou { "questions": [...] }).']];
        }
        $clean = [];
        foreach ($list as $i => $q) {
            $n = 'Question ' . ($i + 1) . ' : ';
            if (!is_array($q)) {
                $errors[] = $n . 'doit être un objet.';
                continue;
            }
            $text = trim((string) ($q['question'] ?? ''));
            $answers = $q['answers'] ?? null;
            $correct = $q['correct'] ?? null;
            if ($text === '') {
                $errors[] = $n . '« question » est vide.';
            }
            if (!is_array($answers) || count($answers) !== 4 || count(array_filter($answers, fn ($a) => is_string($a) && trim($a) !== '')) !== 4) {
                $errors[] = $n . '« answers » doit contenir exactement 4 réponses (textes non vides).';
            }
            if (!is_int($correct) || $correct < 0 || $correct > 3) {
                $errors[] = $n . '« correct » doit être 0, 1, 2 ou 3 (position de la bonne réponse).';
            }
            $image = $q['image'] ?? null;
            if ($image !== null && (!is_string($image) || !preg_match('#^https?://#i', $image))) {
                $errors[] = $n . '« image » doit être une adresse complète (https://…) ou absente.';
            }
            $clean[] = [
                'question' => $text,
                'answers' => is_array($answers) ? array_map(fn ($a) => trim((string) $a), array_values($answers)) : [],
                'correct' => is_int($correct) ? $correct : 0,
                'explanation' => trim((string) ($q['explanation'] ?? '')),
                'image' => is_string($image) ? $image : null,
            ];
        }

        return [$clean, $errors];
    }

    /**
     * Vérifie un bilan : { questions: [{ id, type, q, short, sub?, options?, flagFrom?, flag?, note? }] }.
     *
     * @return string[] erreurs (vide si valide)
     */
    public function checkBilan(mixed $data): array
    {
        if (!is_array($data) || !isset($data['questions']) || !is_array($data['questions']) || !array_is_list($data['questions']) || !$data['questions']) {
            return ['Le JSON doit être un objet { "questions": [...] } avec au moins une question.'];
        }
        $errors = [];
        $ids = [];
        foreach ($data['questions'] as $i => $q) {
            $n = 'Question ' . ($i + 1) . ' : ';
            if (!is_array($q)) {
                $errors[] = $n . 'doit être un objet.';
                continue;
            }
            $id = $q['id'] ?? null;
            if (!is_string($id) || !preg_match('/^[a-z0-9_-]+$/i', $id)) {
                $errors[] = $n . '« id » doit être un identifiant court (lettres, chiffres, - ou _).';
            } elseif (isset($ids[$id])) {
                $errors[] = $n . 'l\'id « ' . $id . ' » est déjà utilisé.';
            } else {
                $ids[$id] = true;
            }
            foreach (['q', 'short'] as $k) {
                if (!is_string($q[$k] ?? null) || trim($q[$k]) === '') {
                    $errors[] = $n . '« ' . $k . ' » est obligatoire.';
                }
            }
            $type = $q['type'] ?? null;
            if (!in_array($type, self::BILAN_TYPES, true)) {
                $errors[] = $n . '« type » doit être ' . implode(', ', self::BILAN_TYPES) . '.';
                continue;
            }
            if ($type === 'scale') {
                if (isset($q['flagFrom']) && (!is_int($q['flagFrom']) || $q['flagFrom'] < 0 || $q['flagFrom'] > 10)) {
                    $errors[] = $n . '« flagFrom » doit être un entier de 0 à 10.';
                }
                if (isset($q['flagFrom']) && (!in_array($q['flag'] ?? null, self::FLAGS, true) || !is_string($q['note'] ?? null))) {
                    $errors[] = $n . 'avec « flagFrom », « flag » (warn, doctor, urgent) et « note » sont obligatoires.';
                }
                continue;
            }
            $options = $q['options'] ?? null;
            if (!is_array($options) || !array_is_list($options) || count($options) < 2) {
                $errors[] = $n . '« options » doit contenir au moins 2 réponses.';
                continue;
            }
            if ($type === 'body' && count($options) !== 3) {
                $errors[] = $n . 'le type « body » (silhouette de dos) attend exactement 3 options : nuque, haut du dos, bas du dos.';
            }
            foreach ($options as $k => $o) {
                $on = $n . 'option ' . ($k + 1) . ' : ';
                if (!is_array($o) || !is_string($o['label'] ?? null) || trim($o['label']) === '') {
                    $errors[] = $on . '« label » est obligatoire.';
                    continue;
                }
                if (isset($o['flag']) && !in_array($o['flag'], self::FLAGS, true)) {
                    $errors[] = $on . '« flag » doit être warn, doctor ou urgent.';
                }
                if (!empty($o['none']) && $type !== 'multi') {
                    $errors[] = $on . '« none » n\'a de sens que pour le type multi.';
                }
            }
        }

        return $errors;
    }
}
