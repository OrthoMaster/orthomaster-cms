<?php

/*
 * Écrans Pharma (PWA au comptoir des pharmacies).
 *
 *  - domain : sous-domaine dédié. La page y est à la racine et seules les routes Pharma répondent
 *             (voir RestrictPharmaDomain). Sur les autres domaines (local, cms.), la page est sous /pharma.
 */
return [
    'domain' => env('PHARMA_DOMAIN', 'pharma.orthomaster.fr'),
];
