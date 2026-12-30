<?php

/*
 * OrthoMaster Shop (boutique à accès réservé).
 *
 *  - domain        : sous-domaine dédié. La boutique y est à la racine et seules ses routes répondent
 *                    (voir RestrictShopDomain). Sur les autres domaines (local, cms.), elle est sous /shop.
 *  - image_disk    : disque des images envoyées depuis le CMS (dossier shop-products/).
 *  - contact_email : adresse affichée aux clients (accès refusé, pied de page).
 */
return [
    'domain'        => env('SHOP_DOMAIN', 'shop.orthomaster.fr'),
    'image_disk'    => env('SHOP_IMAGE_DISK', 's3'),
    'contact_email' => env('SHOP_CONTACT_EMAIL', 'info@orthomaster.fr'),
];
