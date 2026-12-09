<?php

namespace App\Support;

/**
 * Modules activables depuis Voyager (Paramètres › System) :
 *  - system.booking : Formations › Tutorat (espace rendez-vous experts)
 *  - system.scat6   : Outils › SCAT6
 *
 * Un paramètre absent ou vide vaut « désactivé » : un module n'apparaît que sur décision explicite.
 * Valeurs acceptées pour « activé » : 1, true, on, yes (case Voyager, texte ou sélection).
 */
class Features
{
    public const BOOKING = 'booking';
    public const SCAT6 = 'scat6';

    public static function enabled(string $feature): bool
    {
        return filter_var(setting('system.' . $feature), FILTER_VALIDATE_BOOLEAN);
    }

    /** État de tous les modules, tel qu'envoyé à l'application. */
    public static function all(): array
    {
        return [
            self::BOOKING => self::enabled(self::BOOKING),
            self::SCAT6   => self::enabled(self::SCAT6),
        ];
    }
}
