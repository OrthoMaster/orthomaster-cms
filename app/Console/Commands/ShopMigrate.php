<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

/**
 * php artisan shop:migrate
 * En local : applique seulement les migrations de la boutique (fichiers *shop*), après une sauvegarde de la base.
 * Sur le serveur, utiliser « php artisan migrate » comme d'habitude.
 */
class ShopMigrate extends Command
{
    protected $signature = 'shop:migrate';

    protected $description = 'Migrations de la boutique en local, avec sauvegarde de la base avant la première';

    public function handle(): int
    {
        if (!app()->environment('local', 'testing') || !ShopDoctor::isLocalDatabase()) {
            $this->error('Refusé : la base n’est pas sur cette machine ou l’environnement n’est pas local.');

            return self::FAILURE;
        }

        if (!$this->backup()) {
            $this->error('Sauvegarde impossible : aucune migration lancée.');

            return self::FAILURE;
        }

        $paths = array_map(
            fn ($file) => 'database/migrations/' . basename($file),
            File::glob(database_path('migrations/*shop*.php'))
        );

        return $this->call('migrate', ['--path' => $paths]);
    }

    /** Une seule sauvegarde complète, gardée dans storage/app/shop-backup. */
    private function backup(): bool
    {
        $connection = config('database.connections.' . config('database.default'));
        if ($connection['driver'] === 'sqlite') {
            return true; // base d'essai
        }

        $dir = storage_path('app/shop-backup');
        if (File::glob($dir . '/*.sql')) {
            return true;
        }

        File::ensureDirectoryExists($dir, 0700);
        File::put($dir . '/.gitignore', "*\n");
        $file = $dir . '/avant-shop-' . date('Ymd-His') . '.sql';

        $this->info('Sauvegarde de la base…');
        // Mot de passe par l'environnement : il n'apparaît pas dans la liste des processus.
        $result = Process::timeout(900)
            ->env([
                'MYSQL_PWD' => (string) $connection['password'],
                'PATH'      => getenv('PATH') . ':/opt/homebrew/bin:/opt/homebrew/opt/mysql-client/bin:/usr/local/bin:/usr/local/mysql/bin:/Applications/MAMP/Library/bin:/Applications/XAMPP/bin',
            ])
            ->run(array_filter([
                'mysqldump', '--single-transaction', '--no-tablespaces',
                '--host=' . $connection['host'], '--port=' . $connection['port'], '--user=' . $connection['username'],
                !empty($connection['unix_socket']) ? '--socket=' . $connection['unix_socket'] : null,
                '--result-file=' . $file, $connection['database'],
            ]));

        if (!$result->successful()) {
            File::delete($file);
            $this->line(trim($result->errorOutput()));

            return false;
        }

        $this->info('Sauvegarde : ' . $file);

        return true;
    }
}
