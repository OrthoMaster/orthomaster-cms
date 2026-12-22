<?php

use App\Support\Pharma\PharmaContentService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Écrans Pharma : dix grandes catégories (au lieu de six symptômes), chacune avec son pictogramme et
 * affichable ou masquable depuis le CMS.
 *
 * Les six symptômes existants deviennent des catégories (leur contenu est gardé) :
 *   dos → Mal de dos, entorse → Entorses, arthrose → Arthrose, tendinites → Neuro / Rhumato,
 *   retour-veineux → Phlébologie, hallux-valgus → Podologie.
 * Les quatre nouvelles (Traumatologie, Pédiatrie, Maternité, Performance) sont créées masquées, sans contenu.
 */
return new class extends Migration
{
    private const RENAMED = [
        'entorse'        => 'entorses',
        'tendinites'     => 'neuro-rhumato',
        'retour-veineux' => 'phlebologie',
        'hallux-valgus'  => 'podologie',
    ];

    public function up(): void
    {
        Schema::table('pharma_symptoms', function (Blueprint $table) {
            // Pictogramme de la tuile (clé de PharmaSymptom::ICONS) ; null = logo de l'application.
            $table->string('icon', 30)->nullable()->after('color');
            $table->boolean('visible')->default(true)->after('icon');
        });

        $old = array_flip(self::RENAMED);
        $defaults = app(PharmaContentService::class)->defaults()['symptoms'] ?? [];

        DB::transaction(function () use ($defaults, $old) {
            foreach ($defaults as $i => $s) {
                $row = DB::table('pharma_symptoms')->where('key', $s['key'])->first();
                $renamed = false;
                if (!$row && isset($old[$s['key']])) {
                    $row = DB::table('pharma_symptoms')->where('key', $old[$s['key']])->first();
                    $renamed = (bool) $row;
                }
                if (!$row) {
                    continue;
                }
                $data = [
                    'key'        => $s['key'],
                    'position'   => $i,
                    'icon'       => $s['icon'] ?? null,
                    'visible'    => $s['visible'] ?? true,
                    'updated_at' => now(),
                ];
                // Nouveau nom et nouvelle couleur pour les symptômes devenus catégories (Mal de dos et Arthrose compris).
                if ($renamed || in_array($s['key'], ['dos', 'arthrose'], true)) {
                    $data['title'] = $s['title'];
                    $data['color'] = $s['color'];
                }
                DB::table('pharma_symptoms')->where('id', $row->id)->update($data);
            }
        });

        // Crée les catégories absentes (masquées) et prévient les écrans.
        app(PharmaContentService::class)->seedDefaults();
    }

    public function down(): void
    {
        foreach (self::RENAMED as $from => $to) {
            DB::table('pharma_symptoms')->where('key', $to)->update(['key' => $from]);
        }
        Schema::table('pharma_symptoms', function (Blueprint $table) {
            $table->dropColumn(['icon', 'visible']);
        });
    }
};
