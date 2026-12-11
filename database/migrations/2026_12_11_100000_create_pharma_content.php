<?php

use App\Support\Pharma\PharmaContentService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Contenu des écrans Pharma, géré dans le CMS : symptômes, leurs quatre rubriques (J'évalue : bilan + quiz ;
 * deux listes de vidéos ; Conseils au quotidien), vidéos (liens S3) et questions du quiz.
 * Charge le contenu de départ (database/data/pharma_content.json) : les six symptômes de l'écran et la démonstration
 * « Mal de dos ».
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharma_symptoms', function (Blueprint $table) {
            $table->id();
            $table->string('key', 40)->unique();
            $table->unsignedSmallInteger('position')->default(0);
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('color', 7);
            $table->timestamps();
        });

        Schema::create('pharma_rubrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('symptom_id')->constrained('pharma_symptoms')->cascadeOnDelete();
            // Emplacement sur l'écran du symptôme : eval | solutions | what | daily.
            $table->string('slot', 20);
            // eval (bilan + quiz) | videos (liste de vidéos) | faq (questions, réponse en vidéo).
            $table->string('type', 20);
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('quiz_title')->nullable();
            // Bilan personnel : JSON (voir PharmaContentService::BILAN_RULES).
            $table->longText('bilan')->nullable();
            $table->timestamps();
            $table->unique(['symptom_id', 'slot']);
        });

        Schema::create('pharma_videos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rubric_id')->constrained('pharma_rubrics')->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(0);
            // Titre de la vidéo (liste) ou question (Conseils au quotidien).
            $table->string('title');
            $table->string('url', 1000);
            $table->string('thumbnail')->nullable();
            $table->unsignedInteger('duration')->nullable();
            // Une ligne par chapitre : « m:ss Libellé » (comme les médias).
            $table->text('chapters')->nullable();
            $table->timestamps();
        });

        Schema::create('pharma_quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rubric_id')->constrained('pharma_rubrics')->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(0);
            $table->text('question');
            $table->string('image', 1000)->nullable();
            $table->json('answers');
            $table->unsignedTinyInteger('correct');
            $table->text('explanation')->nullable();
            $table->timestamps();
        });

        Schema::table('pharma_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('pharma_settings', 'content_stamp')) {
                // Change à chaque enregistrement du contenu : entre dans la version des écrans, qui se rechargent.
                $table->string('content_stamp', 40)->nullable();
            }
        });

        app(PharmaContentService::class)->seedDefaults();
    }

    public function down(): void
    {
        Schema::dropIfExists('pharma_quiz_questions');
        Schema::dropIfExists('pharma_videos');
        Schema::dropIfExists('pharma_rubrics');
        Schema::dropIfExists('pharma_symptoms');
        Schema::table('pharma_settings', function (Blueprint $table) {
            $table->dropColumn('content_stamp');
        });
    }
};
