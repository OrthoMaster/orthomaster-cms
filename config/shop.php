<?php

/*
 * OrthoMaster Shop (boutique à accès réservé).
 *
 *  - domain        : sous-domaine dédié. La boutique y est à la racine et seules ses routes répondent
 *                    (voir RestrictShopDomain). Sur les autres domaines (local, cms.), elle est sous /shop.
 *  - contact_email : adresse affichée aux clients (accès refusé, pied de page).
 */
return [
    'domain'        => env('SHOP_DOMAIN', 'shop.orthomaster.fr'),
    'contact_email' => env('SHOP_CONTACT_EMAIL', 'info@orthomaster.fr'),
];
