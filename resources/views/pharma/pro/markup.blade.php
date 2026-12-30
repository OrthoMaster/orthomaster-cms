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
    <main class="pro-home" id="pro-home">
        {{-- Barillet des catégories (essai) : demi-cercle à gauche, à faire tourner du doigt. --}}
        <aside class="pro-wheel" id="pro-wheel" aria-label="Catégories"></aside>
    </main>
</section>

{{-- Que choisir ? — accueil : une sphère par étape racine (Localisation, Pathologie, Patient), à ouvrir dans n'importe quel ordre. --}}
<section class="view pro-page" id="view-qc-home">
    <header class="qh-top">
        <button type="button" class="pro-back" data-pro-back aria-label="Retour">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        </button>
        <h1 class="pro-title grow">Que choisir ?</h1>
        <button type="button" class="qh-btn" data-qc-search>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            Mots-clés
        </button>
        <button type="button" class="qh-btn danger" data-qc-reset hidden>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
            Effacer
        </button>
    </header>
    <div class="qh-stage" id="qh-stage"></div>
    <footer class="qh-foot">
        <button type="button" class="qc-mode" id="qh-mode" disabled>Mode d'action</button>
        <button type="button" class="qc-cta" id="qh-cta" disabled>Chargement…</button>
    </footer>
    {{-- Volet Patient : s'ouvre depuis la sphère Patient ou le bouton Patient de l'écran Pathologie
         (le script le déplace dans l'écran courant). Les choix s'appliquent tout de suite. --}}
    <div class="pd-drawer-back" id="pt-drawer-back" hidden></div>
    <aside class="pd-drawer pt-drawer" id="pt-drawer" aria-hidden="true">
        <div class="pd-drawer-head">
            <span class="pt-ico">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
            </span>
            <h2>Patient<small>Facultatif</small></h2>
            <button type="button" class="dlg-x" id="pt-drawer-x" aria-label="Fermer">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="pd-drawer-body" id="pt-drawer-body"></div>
        <div class="pt-foot">
            <button type="button" class="qc-mode" id="pt-clear">Effacer</button>
            <button type="button" class="qc-cta" id="pt-done">Valider</button>
        </div>
    </aside>
</section>

{{-- Que choisir ? — localisation sur le corps : on zoome de la silhouette entière jusqu'au segment, puis on précise à droite. --}}
<section class="view pro-page" id="view-qc-anat">
    <header class="qh-top">
        <button type="button" class="pro-back" data-pro-back aria-label="Retour">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        </button>
        <h1 class="pro-title grow" id="qa-title">Localisation</h1>
        <button type="button" class="qh-btn" data-qc-search>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            Mots-clés
        </button>
    </header>
    <div class="qa-body">
        <div class="qa-canvas" id="qa-canvas"></div>
        <aside class="qa-side">
            <nav class="qa-crumbs" id="qa-crumbs"></nav>
            {{-- Pathologie : la flèche remonte d'un niveau (au premier niveau, retour à la localisation). --}}
            <div class="qa-qrow">
                <button type="button" class="qa-q-up" id="qa-q-up" aria-label="Niveau précédent" hidden>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
                </button>
                <h2 class="qa-q" id="qa-q"></h2>
            </div>
            <div class="qa-list" id="qa-list"></div>
            {{-- Localisation : passer à la pathologie, ou revenir aux sphères. Pathologie : mode d'action et dispositifs. Rien ne part tout seul. --}}
            <div class="qa-foot" id="qa-foot" hidden>
                {{-- Couleur et icône de la sphère Pathologie. --}}
                <button type="button" class="qc-cta qa-path-btn" id="qa-path">
                    <span class="qa-path-ico">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h2M13 3h2M6 3v5a4 4 0 0 0 8 0V3"/><path d="M10 12v2.5a4.5 4.5 0 0 0 9 0V12"/><circle cx="19" cy="10" r="2"/></svg>
                    </span>
                    Choisir la pathologie
                </button>
                <button type="button" class="qc-mode" id="qa-home">Retour à Que choisir</button>
                <div class="qa-foot-path">
                    {{-- Même icône et même couleur que la sphère Patient. --}}
                    <button type="button" class="qa-patient" id="qa-patient">
                        <span class="pt-ico">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                        </span>
                        <span class="qa-patient-txt"><b>Patient</b><small id="qa-patient-sum">Facultatif</small></span>
                    </button>
                    <button type="button" class="qc-mode" id="qa-mode" disabled>Mode d'action</button>
                    <button type="button" class="qc-cta" id="qa-cta" disabled>Chargement…</button>
                </div>
            </div>
        </aside>
    </div>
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
            <button type="button" class="pro-act" id="qc-search-open" data-qc-search>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                Mots-clés
            </button>
            <button type="button" class="pro-act danger" id="qc-reset" data-qc-reset>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>
                Effacer
            </button>
        </div>
    </header>
    <div class="qc-body">
        {{-- Rail : étapes, puis (sous un trait) le bouton qui mène aux dispositifs. --}}
        <nav class="qc-rail">
            <div id="qc-rail"></div>
            <hr class="qc-rail-sep">
            {{-- Mode d'action : protocole de la pathologie choisie, ouvrable même sans dispositif correspondant ; grisé sans protocole. --}}
            <button type="button" class="qc-mode" id="qc-mode" disabled>Mode d'action</button>
            <button type="button" class="qc-cta" id="qc-cta" disabled>Chargement…</button>
        </nav>
        <div class="qc-col">
            <div class="qc-scroll" id="qc-scroll"></div>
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

{{-- Que choisir ? — dispositifs : grille pleine largeur (/products). --}}
<section class="view pro-page" id="view-qc-products">
    <header class="pro-top">
        <button type="button" class="pro-back" data-pro-back aria-label="Retour">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        </button>
        <div class="grow">
            <div class="pro-eyebrow" id="pl-eyebrow">Que choisir ? · Dispositifs</div>
            <h1 class="pro-title" id="pl-title">Dispositifs médicaux</h1>
        </div>
        <div class="pro-actions">
            {{-- « Détails » comme dans l'application : rappel des critères choisis (et du protocole), en volet à droite. --}}
            <button type="button" class="pro-act" id="pl-details">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1" fill="currentColor"/><circle cx="4.5" cy="12" r="1" fill="currentColor"/><circle cx="4.5" cy="18" r="1" fill="currentColor"/></svg>
                Détails
            </button>
            <button type="button" class="pro-act" id="pl-labos">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.5"/></svg>
                Labos
            </button>
        </div>
    </header>
    <div class="pl-full" id="pl-scroll"></div>
    {{-- Volet « Détails » : glisse depuis la droite (30 % de la largeur), le reste s'assombrit ; toucher dehors ferme. --}}
    <div class="pd-drawer-back" id="pl-drawer-back" hidden></div>
    <aside class="pd-drawer" id="pl-drawer" aria-hidden="true">
        <div class="pd-drawer-head">
            <h2>Critères sélectionnés</h2>
            <button type="button" class="dlg-x" id="pl-drawer-x" aria-label="Fermer">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="pd-drawer-body" id="pl-drawer-body"></div>
    </aside>
</section>

{{-- Que choisir ? — fiche d'un dispositif (/products/{id}), ouverte depuis la grille. --}}
<section class="view pro-page" id="view-qc-product">
    <header class="pro-top">
        <button type="button" class="pro-back" data-pro-back aria-label="Retour">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        </button>
        <div class="grow">
            <div class="pro-eyebrow" id="pp-eyebrow"></div>
            <h1 class="pro-title" id="pp-title"></h1>
        </div>
    </header>
    <div class="pd pd-full" id="pp-detail"></div>
</section>

{{-- Dispositifs médicaux : tout le catalogue (/products sans filtre). Filtres à gauche, recherche en haut à droite, grille comme l'étape dispositifs. --}}
<section class="view pro-page" id="view-find">
    <header class="pro-top">
        <button type="button" class="pro-back" data-pro-back aria-label="Retour">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        </button>
        <div class="grow">
            <div class="pro-eyebrow" id="fp-eyebrow">Dispositifs médicaux</div>
            <h1 class="pro-title">Catalogue</h1>
        </div>
        <div class="fp-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input type="search" id="fp-input" placeholder="Rechercher un produit" autocomplete="off" autocorrect="off" spellcheck="false" enterkeyhint="search">
            <button type="button" class="clear" id="fp-clear" aria-label="Effacer la recherche" hidden>×</button>
        </div>
    </header>
    <div class="fp-body">
        <aside class="fp-side" id="fp-side"></aside>
        <div class="pl-full" id="fp-scroll"></div>
    </div>
</section>

{{-- Fenêtres du mode Pro. --}}
<div class="backdrop top" id="dlg-qc-search" hidden>
    <div class="dialog wide drop">
        <div class="dlg-head">
            <h3>Recherche de filtres<small>Les résultats dépendent des filtres déjà sélectionnés. Pour une recherche complète, effacez vos filtres avant de chercher.</small></h3>
            <button type="button" class="dlg-x" data-close aria-label="Fermer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
        </div>
        <div class="fp-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input type="search" id="qs-input" placeholder="Rechercher une option" autocomplete="off" autocorrect="off" spellcheck="false" enterkeyhint="search">
            <button type="button" class="clear" id="qs-clear" aria-label="Effacer la recherche" hidden>×</button>
        </div>
        <div class="dlg-scroll" id="qs-results"></div>
    </div>
</div>

<div class="backdrop" id="dlg-md" hidden>
    <div class="dialog wide">
        <div class="dlg-head">
            <h3 id="md-title"></h3>
            <button type="button" class="dlg-x" data-close aria-label="Fermer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
        </div>
        <div class="dlg-scroll md" id="md-body"></div>
    </div>
</div>

{{-- Informations d'une phase de protocole (bouton ⓘ à côté du nom de la phase) : illustration à gauche, texte à droite. --}}
<div class="backdrop" id="dlg-pinfo" hidden>
    <div class="dialog pf-dlg">
        <div class="pf-art" id="pf-art"></div>
        <div class="pf-main">
            <div class="pf-head">
                <div class="pf-titles">
                    <small id="pf-kicker"></small>
                    <h3 id="pf-title"></h3>
                </div>
                <button type="button" class="dlg-x" data-close aria-label="Fermer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
            </div>
            <div class="pf-tabs" id="pf-tabs" hidden></div>
            <div class="dlg-scroll md pf-body" id="pf-body"></div>
        </div>
    </div>
</div>

{{-- Lien d'une fiche (document, page) : QR code à scanner ; se ferme seul, sans fermer la fenêtre en dessous. --}}
<div class="backdrop link-backdrop" id="dlg-link" hidden>
    <div class="dialog link-dlg">
        <div class="dlg-head">
            <h3 id="lq-title"></h3>
            <button type="button" class="dlg-x" id="lq-x" aria-label="Fermer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
        </div>
        <div class="lq-body">
            <div class="lq-qr" id="lq-qr"></div>
            <div class="lq-txt">
                <span class="lq-kind" id="lq-kind"></span>
                <b id="lq-host"></b>
                <p>Scannez le code avec votre téléphone pour l'ouvrir.</p>
            </div>
        </div>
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

{{-- Priorité fabricants (ManufacturerPriorityModal) : à gauche les autres fabricants, à droite ceux affichés en premier,
     dans l'ordre ; un appui long sur une ligne de droite permet de la faire glisser à une autre place. --}}
<div class="backdrop" id="dlg-labos" hidden>
    <div class="dialog wide labs">
        <div class="dlg-head">
            <h3>Priorité fabricants<small>Les produits des fabricants choisis s'affichent en premier, dans l'ordre de la liste.</small></h3>
            <button type="button" class="dlg-x" data-close aria-label="Fermer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
        </div>
        <div class="lab-cols">
            <section class="lab-col">
                <div class="lab-col-head"><b>Autres fabricants</b><span id="lab-avail-n"></span></div>
                <div class="lab-col-body" id="lab-avail"></div>
            </section>
            <section class="lab-col prio">
                <div class="lab-col-head"><b>Affichés en priorité</b><span id="lab-prio-n"></span><button type="button" class="lab-clear" id="lab-reset" hidden>Tout retirer</button></div>
                <p class="lab-tip" id="lab-tip" hidden>Appui long sur un nom, puis glissez pour changer l'ordre.</p>
                <div class="lab-col-body" id="lab-prio"></div>
            </section>
        </div>
        <div class="dlg-actions">
            <button type="button" class="btn btn-ghost" data-close>Annuler</button>
            <button type="button" class="btn btn-dark" id="lab-apply">Appliquer</button>
        </div>
    </div>
</div>

{{-- Questionnaire de dépistage d'une pathologie (Recommandations) : une question à la fois, alerte dès une réponse à risque. --}}
<div class="backdrop" id="dlg-rq" hidden>
    <div class="dialog rq" role="dialog" aria-modal="true" aria-labelledby="rq-title">
        <button type="button" class="rq-x" id="rq-x" aria-label="Fermer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
        <div class="rq-head">
            <span class="rq-icon" id="rq-icon"></span>
            <div style="min-width: 0">
                <h3 class="rq-title" id="rq-title">Questionnaire d'évaluation</h3>
                <div class="rq-kicker" id="rq-sub"></div>
            </div>
        </div>
        <div class="rq-body" id="rq-body"></div>
        {{-- Fermeture en cours de questionnaire : confirmation dans la fenêtre même. --}}
        <div class="rq-confirm" id="rq-confirm" hidden>
            <div class="rq-confirm-box">
                <h4>Interrompre le questionnaire ?</h4>
                <p>Les réponses déjà données ne seront pas gardées.</p>
                {{-- Trois issues, chacune décrite : reprendre (reste ici), aller à la pathologie, tout fermer. --}}
                <div class="rq-opts">
                    <button type="button" class="rq-opt" id="rq-c-cancel">
                        <span class="rq-opt-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg></span>
                        <span><b>Reprendre le questionnaire</b><small>Revenir à la question en cours</small></span>
                    </button>
                    <button type="button" class="rq-opt go" id="rq-c-go">
                        <span class="rq-opt-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span>
                        <span><b>Poursuivre la prise en charge</b><small>Ouvrir l'écran de la pathologie sans terminer</small></span>
                    </button>
                    <button type="button" class="rq-opt quit" id="rq-c-close">
                        <span class="rq-opt-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></span>
                        <span><b>Quitter</b><small>Fermer le questionnaire et revenir à l'écran précédent</small></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Fiche mémo d'une pathologie : la même feuille jaune que l'aperçu sous les choix. Se ferme en touchant à côté. --}}
<div class="backdrop memo-backdrop" id="dlg-memo" hidden>
    <div class="memo-sheet">
        <div class="memo-paper">
            <button type="button" class="memo-x" data-close aria-label="Fermer la fiche"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
            <div class="memo-kicker">Fiche mémo</div>
            <div class="memo-id">
                <span class="memo-bulb"></span>
                <div style="min-width: 0">
                    <div class="memo-seg" id="memo-seg"></div>
                    <h3 class="memo-title" id="memo-title"></h3>
                </div>
            </div>
            <div class="memo-rule"></div>
            <div class="memo-scroll"><div class="md" id="memo-body"></div></div>
        </div>
        <div class="memo-photo" id="memo-photo" hidden></div>
    </div>
</div>
