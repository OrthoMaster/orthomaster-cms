{{-- Accueil Pro : deux entrées, présentées comme les cartes de l'accueil client. --}}
<section class="view pro-page" id="view-private">
    <header class="pro-top">
        <div class="kiosk-id">
            <div class="kiosk-logo" id="pro-kiosk-logo"></div>
            <div style="min-width: 0">
                <div class="name" id="pro-kiosk-name"></div>
                <span class="pro-badge">Mode Pro</span>
            </div>
        </div>
        <div class="grow"></div>
        <button type="button" class="pro-quit" id="pro-quit">Revenir à l'écran client</button>
    </header>
    <main class="pro-home" id="pro-home"></main>
</section>

{{-- Que choisir ? — étape 1 : critères patient (règles /rules/products, compteur /products/count). --}}
<section class="view pro-page" id="view-qc">
    <header class="pro-top">
        <button type="button" class="pro-back" data-pro-back aria-label="Retour">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        </button>
        <div class="grow">
            <div class="pro-eyebrow">Que choisir ? · Étape 1</div>
            <h1 class="pro-title">Critères patient</h1>
        </div>
        <div class="pro-actions">
            <button type="button" class="pro-act" id="qc-search-open">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                Mots-clés
            </button>
            <button type="button" class="pro-act" id="qc-reset">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                Effacer
            </button>
        </div>
    </header>
    <div class="qc-body">
        <nav class="qc-rail" id="qc-rail"></nav>
        <div class="qc-col">
            <div class="qc-scroll" id="qc-scroll"></div>
            <div class="qc-foot">
                <button type="button" class="qc-cta" id="qc-cta" disabled>Chargement…</button>
            </div>
        </div>
    </div>
</section>

{{-- Que choisir ? — protocole de traitement (phases et groupes, /protocols/products, /products/counts-by-group). --}}
<section class="view pro-page" id="view-qc-protocol">
    <header class="pro-top">
        <button type="button" class="pro-back" data-pro-back aria-label="Retour">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        </button>
        <div class="grow">
            <div class="pro-eyebrow">Protocole</div>
            <h1 class="pro-title" id="qp-title"></h1>
        </div>
    </header>
    <div class="qp-body"><div class="qp-grid" id="qp-grid"></div></div>
</section>

{{-- Que choisir ? — étape 2 : dispositifs (liste /products, fiche /products/{id}). --}}
<section class="view pro-page" id="view-qc-products">
    <div class="pl-split">
        <div class="pl-list">
            <header class="pro-top" style="padding-left: 0; padding-right: .3rem">
                <button type="button" class="pro-back" data-pro-back aria-label="Retour">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                </button>
                <div class="grow">
                    <div class="pro-eyebrow">Que choisir ? · Étape 2</div>
                    <h1 class="pro-title" id="pl-title">Dispositifs médicaux</h1>
                </div>
                <div class="pro-actions">
                    <button type="button" class="pro-act" id="pl-labos">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.5"/></svg>
                        Labos
                    </button>
                    <button type="button" class="pro-act" id="pl-share">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 17h4v4h-4"/></svg>
                        Partager
                    </button>
                </div>
            </header>
            <div class="pl-scroll" id="pl-scroll"></div>
            <button type="button" class="pl-back" data-pro-back>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                Retour aux critères patient
            </button>
        </div>
        <div class="pd" id="pl-detail"></div>
    </div>
</section>

{{-- Trouver un produit : tout le catalogue (/products sans filtre), recherche sur l'écran. --}}
<section class="view pro-page" id="view-find">
    <div class="pl-split">
        <div class="pl-list">
            <header class="pro-top" style="padding-left: 0; padding-right: .3rem">
                <button type="button" class="pro-back" data-pro-back aria-label="Retour">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                </button>
                <div class="grow">
                    <div class="pro-eyebrow">Catalogue</div>
                    <h1 class="pro-title">Trouver un produit</h1>
                </div>
            </header>
            <div class="fp-search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" id="fp-input" placeholder="Nom, laboratoire, catégorie…" autocomplete="off" autocorrect="off" spellcheck="false" enterkeyhint="search">
                <button type="button" class="clear" id="fp-clear" aria-label="Effacer" hidden>×</button>
            </div>
            <div class="fp-chips" id="fp-chips"></div>
            <p class="pl-count" id="fp-count"></p>
            <div class="pl-scroll" id="fp-scroll"></div>
        </div>
        <div class="pd" id="fp-detail"></div>
    </div>
</section>

{{-- Fenêtres du mode Pro. --}}
<div class="backdrop" id="dlg-qc-search" hidden>
    <div class="dialog wide">
        <div class="dlg-head">
            <h3>Recherche de filtres<small>Les résultats dépendent des filtres déjà sélectionnés. Pour une recherche complète, effacez vos filtres avant de chercher.</small></h3>
            <button type="button" class="dlg-x" data-close aria-label="Fermer">×</button>
        </div>
        <div class="fp-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input type="search" id="qs-input" placeholder="Tapez pour rechercher une option…" autocomplete="off" autocorrect="off" spellcheck="false">
        </div>
        <div class="dlg-scroll" id="qs-results"></div>
    </div>
</div>

<div class="backdrop" id="dlg-md" hidden>
    <div class="dialog wide">
        <div class="dlg-head">
            <h3 id="md-title"></h3>
            <button type="button" class="dlg-x" data-close aria-label="Fermer">×</button>
        </div>
        <div class="dlg-scroll md" id="md-body"></div>
    </div>
</div>

<div class="backdrop" id="dlg-confirm" hidden>
    <div class="dialog" style="max-width: 28rem">
        <h3 id="cf-title"></h3>
        <p id="cf-text"></p>
        <div class="dlg-actions">
            <button type="button" class="btn btn-ghost" data-close>Annuler</button>
            <button type="button" class="btn btn-primary" id="cf-ok"></button>
        </div>
    </div>
</div>

<div class="backdrop" id="dlg-labos" hidden>
    <div class="dialog wide" style="max-width: 32rem">
        <div class="dlg-head">
            <h3>Laboratoires prioritaires<small>Touchez les laboratoires dans l'ordre souhaité : leurs produits passeront en tête de liste.</small></h3>
            <button type="button" class="dlg-x" data-close aria-label="Fermer">×</button>
        </div>
        <div class="dlg-scroll" id="lab-list"></div>
        <div class="dlg-actions">
            <button type="button" class="btn btn-ghost" id="lab-reset">Réinitialiser</button>
            <button type="button" class="btn btn-primary" id="lab-apply">Appliquer</button>
        </div>
    </div>
</div>

<div class="backdrop" id="dlg-share" hidden>
    <div class="dialog" style="max-width: 26rem; text-align: center">
        <h3>Liste de dispositifs</h3>
        <div class="share-qr" id="share-qr"></div>
        <p style="font-size: .9rem">Ce code ne fonctionne qu'avec l'application ORTHOMASTER ouverte.</p>
        <button type="button" class="btn btn-primary btn-block" data-close>Fermer</button>
    </div>
</div>
