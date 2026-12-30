<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * php artisan shop:doctor
 * Vérifie que l'environnement convient aux essais de la boutique. N'affiche aucun secret, ne modifie rien.
 */
class ShopDoctor extends Command
{
    protected $signature = 'shop:doctor';

    protected $description = 'Vérifie l’environnement local de la boutique (sans afficher de secret)';

    public function handle(): int
    {
        $stripe = (string) config('services.stripe.secret');
        $mailer = (string) config('mail.default');

        $this->line('Environnement      : ' . app()->environment());
        $this->line('PHP / Laravel      : ' . PHP_VERSION . ' / ' . app()->version());
        $this->line('Base               : ' . config('database.default') . ' sur ' . (self::isLocalDatabase() ? 'cette machine' : 'UN SERVEUR DISTANT'));
        $this->line('Stripe             : ' . match (true) {
            $stripe === ''                         => 'clé absente',
            str_starts_with($stripe, 'sk_test_')   => 'clé de test',
            default                                => 'CLÉ RÉELLE',
        });
        $this->line('E-mails            : ' . $mailer . (in_array($mailer, ['log', 'array'], true) ? ' (rien n’est envoyé)' : ' (ENVOI RÉEL)'));
        $this->line('Odoo               : ' . (config('services.odoo.host') ? 'configuré (non utilisé par la boutique)' : 'non configuré'));
        $this->line('File d’attente     : ' . config('queue.default'));

        try {
            DB::connection()->getPdo();
            $this->line('Connexion à la base: OK');
            $this->line('Accès boutique     : ' . (Schema::hasColumn('users', 'shop_access_flg') ? 'migration faite' : 'migration à faire'));
        } catch (\Throwable $e) {
            $this->error('Connexion à la base impossible : ' . class_basename($e));

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    /** La base est-elle sur cette machine ? Garde-fou contre une base distante dans .env. */
    public static function isLocalDatabase(): bool
    {
        $connection = config('database.connections.' . config('database.default'));

        return ($connection['driver'] ?? null) === 'sqlite'
            || in_array($connection['host'] ?? null, ['127.0.0.1', 'localhost', '::1'], true);
    }
}
