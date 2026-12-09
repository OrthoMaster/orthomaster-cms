<?php

namespace App\Console\Commands;

use App\Support\Pharma\PharmaKioskService;
use Illuminate\Console\Command;

/**
 * Nettoie les droits Pharma des utilisateurs sortis de l'entreprise du kiosque.
 * Ces lignes ne donnent déjà plus aucun droit (contrôle d'appartenance à chaque vérification) :
 * il s'agit seulement de garder la grille des accès propre.
 */
class PrunePharmaAccess extends Command
{
    protected $signature = 'pharma:prune-access';

    protected $description = 'Supprime les droits Pharma des utilisateurs qui ne sont plus membres de l\'entreprise.';

    public function handle(PharmaKioskService $service): int
    {
        $count = $service->pruneOrphans();
        $this->info("{$count} droit(s) supprimé(s).");

        return self::SUCCESS;
    }
}
