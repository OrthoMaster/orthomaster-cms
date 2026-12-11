<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    {{-- Pas de zoom : tout est dimensionné pour le toucher dès la conception. --}}
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#0E2841">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Pharma">
    <title>OrthoMaster Pharma</title>
    <link rel="manifest" href="{{ $base }}/manifest.webmanifest">
    {{-- Onglet : logo bleu sans fond. L'icône d'écran d'accueil (apple-touch-icon) garde son fond, iOS l'exige opaque. --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('pharma-app/favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('pharma-app/favicon-64.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('pharma-app/apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* --- Base : unité calée sur la largeur (1280 px ≈ 16 px), le clavier ne change donc pas la mise en page.
               Plancher à 14 px : sur un iPad 1024 px, le texte reste lisible à distance de comptoir. --- */
        /*
         * Thème sombre Pharma (règle du 07/12/2026, claude/pharma-dark-palette.md) : fond #0E2841, les couches
         * s'éclaircissent en montant (carte → carte levée), pas d'ombre colorée ni de halo. Toutes les couleurs
         * d'accent sont les versions corrigées (≥ 4.5:1 sur le fond) ; sur un aplat de couleur, le texte est #0E2841.
         */
        :root {
            --bg: #0E2841;          /* fond */
            --card: #1A3757;        /* cartes */
            --raised: #22405F;      /* carte levée, appui, fenêtres */
            --line: #2B4A6B;        /* bordures, filets */
            --text: #FFFFFF;        /* texte principal, titres */
            --text-2: #C3CBD0;      /* texte secondaire */
            --muted: #9AA9B7;       /* légendes, métadonnées */
            --accent: #FCAB1A;      /* Cadre : marque seulement (badge Mode Pro, focus, anneau) */
            --accent-tint: #39403A;
            --brand: #88BAFF;       /* « Pharma » de la marque */
            --danger: #F66C6D;      /* Traumato */
            --danger-tint: #383449;
            --ok: #73CF4B;          /* Arthrose */
            --on-color: #0E2841;    /* texte posé sur un aplat de couleur */
            /* Anciens noms, gardés pour les règles du mode Pro. */
            --navy: var(--text);
            --ink: var(--text);
            --blue: var(--accent);
            --blue-soft: var(--accent-tint);
            --edge: 2.5rem;
        }
        html { font-size: clamp(14px, 1.25vw, 20px); }
        html, body {
            margin: 0; height: 100%; overflow: hidden;
            overscroll-behavior: none;
            background: var(--bg); color: var(--text);
            font-family: Poppins, system-ui, -apple-system, sans-serif;
        }
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        body {
            -webkit-user-select: none; user-select: none;
            -webkit-touch-callout: none;
            /* Glisser dans les deux sens, sans zoom à deux doigts ni double-toucher. */
            touch-action: pan-x pan-y;
        }
        input { -webkit-user-select: text; user-select: text; font-family: inherit; }
        img { -webkit-user-drag: none; user-drag: none; }
        button { font-family: inherit; cursor: pointer; touch-action: manipulation; }
        [hidden] { display: none !important; }

        /* Application posée sur l'écran d'accueil (iPad) : la barre d'état (heure, batterie) est translucide et
           passe par-dessus la page (viewport-fit=cover + black-translucent). --sat vaut sa hauteur, 0 dans Safari.
           Bordure transparente plutôt que padding : chaque vue garde son propre padding, et son fond passe dessous. */
        :root { --sat: env(safe-area-inset-top, 0px); }
        .view { position: fixed; inset: 0; display: none; border-top: var(--sat) solid transparent; }
        .view.on { display: flex; }
        /* Application posée sur l'écran d'accueil : iOS arrête parfois les calques fixes avant le bas de l'écran
           (hauteur de la barre d'état retirée), ce qui laisse une bande sous la vidéo. Les calques plein écran noirs
           prennent donc la hauteur réelle de l'écran, mesurée en JS (--app-h, posée seulement en mode application). */
        html.standalone #view-video, html.standalone #screensaver { bottom: auto; height: var(--app-h, 100%); }
        /* Filets de sécurité : si un reste de bande subsiste, il est noir (fond de la page) et non bleu,
           et la vidéo d'accueil déborde sous le bas de l'écran plutôt que de s'arrêter avant. */
        html:has(#view-video.on), html:has(#view-video.on) body,
        html:has(#screensaver.on), html:has(#screensaver.on) body { background: #000; }

        /* --- Boutons --- */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .6rem;
            min-height: 3.5rem; padding: 0 1.75rem; border-radius: 1rem; border: 0;
            font-size: 1.1rem; font-weight: 600;
            transition: transform .1s, background-color .12s;
        }
        /* Boutons à plat : l'appui se lit par une légère réduction et une teinte plus sombre. */
        .btn:active { transform: scale(.98); }
        /* Principal : aplat blanc, texte du fond (le contraste le plus fort sur fond sombre). */
        .btn-primary { background: var(--text); color: var(--on-color); }
        .btn-primary:active { background: var(--text-2); }
        .btn-primary:disabled { background: var(--line); color: var(--muted); }
        .btn-danger { background: var(--danger); color: var(--on-color); }
        .btn-danger:active { background: #E25B5C; }
        .btn-ghost { background: transparent; color: var(--text); border: 2px solid var(--line); }
        .btn-ghost:active { background: var(--raised); }
        .btn-block { width: 100%; }

        /* Barres de défilement : verticales fines et arrondies, horizontales jamais affichées. */
        ::-webkit-scrollbar { width: 12px; height: 0; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { border: 4px solid transparent; border-radius: 999px; background: rgba(255, 255, 255, .2); background-clip: padding-box; }
        ::-webkit-scrollbar-thumb:active { background-color: rgba(255, 255, 255, .34); }
        ::-webkit-scrollbar-corner { background: transparent; }

        .error { min-height: 1.4rem; margin: 0 0 .75rem; color: var(--danger); font-size: .95rem; font-weight: 500; }

        /* --- Marques --- */
        /* « Proposé par [logo] OrthoMaster Pharma » : seule marque OrthoMaster, en pied de page. */
        .powered { display: inline-flex; align-items: center; gap: .45rem; color: var(--muted); font-size: .75rem; }
        .powered img { width: 1.4rem; height: 1.4rem; }
        .powered b { color: var(--text); font-weight: 600; font-size: .85rem; }
        .powered b em { font-style: normal; color: var(--brand); }

        /* ===================== ÉCRAN VIERGE ===================== */
        #view-lock { flex-direction: row; }
        .lock-brand {
            position: relative; flex: 0 0 46%; display: flex; flex-direction: column;
            padding: var(--edge) calc(var(--edge) + .5rem);
            color: var(--text); overflow: hidden;
        }
        /* Grand logo en dégradé clair : seul grand format de la marque sur fond sombre. */
        .lock-logo { width: 6.5rem; height: 6.5rem; margin-bottom: 2rem; display: block; }
        .lock-copy { margin: auto 0; max-width: 30rem; position: relative; z-index: 1; }
        .lock-copy h1 { margin: 0 0 1rem; font-size: 2.6rem; line-height: 1.15; font-weight: 700; }
        .lock-copy p { margin: 0; font-size: 1.15rem; line-height: 1.55; color: var(--text-2); }
        .lock-foot { position: relative; z-index: 1; }

        .lock-panel { flex: 1; display: flex; justify-content: center; align-items: center; padding: var(--edge); }
        .card {
            width: 100%; max-width: 30rem; padding: 2.25rem; text-align: center;
            background: var(--card); border-radius: 1.5rem; border: 1px solid var(--line);
        }
        .card h2 { margin: 0 0 .5rem; font-size: 1.6rem; font-weight: 700; color: var(--text); }
        .card .lead { margin: 0 0 1.5rem; color: var(--text-2); font-size: 1rem; line-height: 1.5; }
        .card .lead b { color: var(--text); font-weight: 600; }
        /* Le QR garde son fond blanc : les lecteurs attendent des modules sombres sur fond clair. */
        .claim-qr { width: 15rem; height: 15rem; margin: 0 auto; border-radius: 1rem; background: #fff; padding: .6rem; display: flex; align-items: center; justify-content: center; }
        .claim-qr svg { display: block; width: 100%; height: 100%; }
        .claim-qr .wait { color: #5B6270; font-size: .95rem; }
        .claim-code { margin: 1.25rem 0 .25rem; font-size: 2.6rem; line-height: 1.1; font-weight: 700; letter-spacing: .35em; padding-left: .35em; color: var(--text); }
        .claim-meta { color: var(--muted); font-size: .9rem; }
        .claim-bar { height: .3rem; margin-top: 1rem; border-radius: 999px; background: var(--line); overflow: hidden; }
        .claim-bar i { display: block; height: 100%; width: 100%; background: var(--brand); transform-origin: left; transition: transform 1s linear; }
        .kiosk-logo {
            flex: none; width: 3rem; height: 3rem; border-radius: .75rem; object-fit: contain;
            background: var(--card); border: 1px solid var(--line); display: flex; align-items: center; justify-content: center;
            color: var(--text-2); font-weight: 600; font-size: 1.2rem;
        }

        /* ===================== ACCUEIL ===================== */
        #view-home {
            flex-direction: column; padding: calc(var(--edge) - .75rem) 0 0;
            background: var(--bg);
        }
        /* En-tête de l'accueil : logo et nom de la pharmacie, centrés, à taille mesurée. */
        .topbar { display: flex; align-items: center; justify-content: center; flex: none; padding: 0 var(--edge); }
        .kiosk-id { display: flex; align-items: center; gap: .8rem; min-width: 0; max-width: 100%; }
        .kiosk-id .kiosk-logo { width: 2.75rem; height: 2.75rem; border-radius: .75rem; font-size: 1.05rem; }
        /* Avec un logo : le cadre épouse l'image, qui remplit la hauteur (ou la largeur si elle est très large) ; l'arrondi est sur l'image elle-même. */
        .kiosk-logo.has-img { width: auto; height: auto; background: none; border: 0; border-radius: 0; }
        .kiosk-logo.has-img img { display: block; border-radius: .75rem; }
        .kiosk-id .name { font-size: 1.25rem; font-weight: 600; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .home-main { flex: 1; min-height: 0; display: flex; flex-direction: column; padding-top: 1.25rem; }

        /*
         * --- Accueil en mosaïque : les six symptômes visibles d'un coup, sans geste.
         * Le premier (mis en avant) occupe la colonne de gauche sur toute la hauteur ; à droite,
         * deux cartes en haut et trois en bas (grille de 30 colonnes : 12 | 9 + 9 | 6 + 6 + 6).
         */
        .mosaic {
            flex: 1; min-height: 0; display: grid; gap: 1.1rem;
            grid-template-columns: repeat(30, minmax(0, 1fr)); grid-template-rows: minmax(0, 1.08fr) minmax(0, 1fr);
            padding: .4rem var(--edge) 1.1rem;
        }
        .tile {
            position: relative; display: flex; flex-direction: column; min-width: 0; min-height: 0; padding: 0; border: 0;
            border-radius: 1.6rem; background: var(--c1); text-align: left; overflow: hidden; isolation: isolate;
            transition: transform .15s ease;
            /* Thème sombre : cartes à plat, sans ombre (la couleur suffit à les détacher du fond). */
        }
        .tile:active { transform: scale(.985); }
        .tile.t0 { grid-column: 1 / 13; grid-row: 1 / 3; }
        .tile.t1 { grid-column: 13 / 22; grid-row: 1; }
        .tile.t2 { grid-column: 22 / 31; grid-row: 1; }
        .tile.t3 { grid-column: 13 / 19; grid-row: 2; }
        .tile.t4 { grid-column: 19 / 25; grid-row: 2; }
        .tile.t5 { grid-column: 25 / 31; grid-row: 2; }
        /* clip-path en plus d'overflow : Chrome laisse parfois dépasser une image zoomée pendant une transformation. */
        .art { position: relative; flex: 1; min-height: 0; overflow: hidden; isolation: isolate; clip-path: inset(0); }
        .art-media { position: absolute; inset: 0; }
        /* Visuels détourés (sans fond) posés sur la couleur de la carte, entiers et centrés. */
        .art-media img { width: 100%; height: 100%; object-fit: contain; display: block; }
        .tile .art-media { inset: 1.2rem 1.2rem 0; }
        .tile.t0 .art-media { inset: 2rem 2rem 0; }
        /* Plusieurs images : elles se relaient en fondu ; un GIF s'anime tout seul. */
        .art-media .frame { position: absolute; inset: 0; opacity: 0; transition: opacity 1.2s ease; }
        .art-media .frame.on { opacity: 1; }
        .art-media .frame.on img { animation: slow-zoom 9s ease-out both; }
        @keyframes slow-zoom { from { transform: scale(1); } to { transform: scale(1.06); } }
        /* Titre seul, sur une ligne : les images d'une même rangée gardent la même hauteur. */
        .tile-cap { flex: none; padding: .85rem 1.15rem 1rem; }
        .tile-cap h2 { margin: 0; font-size: 1.35rem; line-height: 1.2; font-weight: 600; color: var(--on-color); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .tile.t0 .tile-cap { padding: 1.2rem 1.6rem 1.4rem; }
        .tile.t0 .tile-cap h2 { font-size: 2.1rem; }

        /* Entrée en cascade, puis, sans contact, un reflet de lumière passe en biais sur une carte à la fois.
           Noms d'animation propres à l'accueil : « breathe » existe déjà pour l'économiseur. */
        #view-home.intro .tile { animation: tile-in .7s cubic-bezier(.22, .8, .24, 1) both; animation-delay: calc(var(--k) * 90ms + 80ms); }
        @keyframes tile-in { from { opacity: 0; transform: translateY(1.2rem) scale(.98); } to { opacity: 1; transform: none; } }
        .tile::after {
            content: ''; position: absolute; inset: -20% auto -20% 0; z-index: 2; width: 45%; pointer-events: none;
            background: linear-gradient(100deg, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, .07) 30%, rgba(255, 255, 255, .26) 50%, rgba(255, 255, 255, .07) 70%, rgba(255, 255, 255, 0) 100%);
            transform: translateX(-120%) skewX(-18deg); opacity: 0;
        }
        .tile.shine::after { animation: tile-shine 1.6s cubic-bezier(.4, 0, .2, 1); }
        @keyframes tile-shine {
            0% { transform: translateX(-120%) skewX(-18deg); opacity: 1; }
            100% { transform: translateX(var(--shine-to, 360%)) skewX(-18deg); opacity: 1; }
        }

        /* Visuel provisoire en attendant les visuels du CMS : la marque Pharma en blanc (logo dans la grille), au centre. */
        .art-ph { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; }
        .art-ph img { width: 42%; max-height: 62%; object-fit: contain; }

        /* Pied de page unique, fixe : il ne bouge pas quand on change d'écran ; chaque vue lui réserve sa hauteur. */
        :root { --foot-h: 3.4rem; }
        #app-foot {
            position: fixed; left: 0; right: 0; bottom: 0; z-index: 30; height: var(--foot-h);
            display: flex; align-items: center; justify-content: space-between; padding: 0 var(--edge) .4rem;
            color: var(--muted); font-size: .75rem; pointer-events: none;
        }
        #app-foot > * { pointer-events: auto; }
        #app-foot .app-ver { margin-right: .45rem; padding-right: .9rem; border-right: 1px solid var(--line); color: var(--muted); font-size: .78rem; font-weight: 500; font-variant-numeric: tabular-nums; letter-spacing: .02em; }
        body[data-view="lock"] #app-foot, body[data-view="video"] #app-foot, body[data-view="vlist"] #app-foot, body[data-view="faq"] #app-foot, body[data-view="ehub"] #app-foot, body[data-view="quiz"] #app-foot, body[data-view="bilan"] #app-foot,
        body:not([data-view]) #app-foot { display: none; }
        #view-home, #view-symptom, .view.pro-page { padding-bottom: var(--foot-h); }

        @media (prefers-reduced-motion: reduce) {
            #view-home.intro .tile, .tile.shine::after, .art-media .frame.on img { animation: none; }
            .art-media .frame { transition: none; }
        }

        /* ===================== SUPERPOSITIONS ===================== */
        #offline {
            position: fixed; top: calc(1rem + var(--sat)); left: 50%; transform: translateX(-50%); z-index: 40;
            padding: .45rem 1.1rem; border-radius: 999px; background: var(--danger); color: var(--on-color); font-size: .9rem; font-weight: 600;
        }

        .backdrop { position: fixed; inset: 0; z-index: 50; display: flex; align-items: center; justify-content: center; background: rgba(4, 14, 26, .72); }
        .dialog { width: 100%; max-width: 30rem; padding: 2rem; border-radius: 1.5rem; background: var(--raised); border: 1px solid var(--line); }
        /* Entrée / sortie des fenêtres (openDialog / hideDialog). */
        .backdrop:not([hidden]) { animation: bd-in .22s ease both; }
        .backdrop:not([hidden]) > .dialog { animation: dlg-in .34s cubic-bezier(.22, .8, .24, 1) both; }
        .backdrop.out { animation: bd-out .2s ease both !important; pointer-events: none; }
        .backdrop.out .dialog { animation: dlg-out .2s ease both !important; }
        @keyframes bd-in { from { opacity: 0; } }
        @keyframes bd-out { to { opacity: 0; } }
        @keyframes dlg-in { from { opacity: 0; transform: translateY(1.2rem) scale(.96); } }
        @keyframes dlg-out { to { opacity: 0; transform: translateY(.6rem) scale(.97); } }
        @media (prefers-reduced-motion: reduce) { .backdrop, .backdrop > .dialog { animation: none !important; } }
        .dialog h3 { margin: 0 0 .6rem; font-size: 1.5rem; font-weight: 700; color: var(--text); }
        .dialog p { margin: 0 0 1.5rem; font-size: 1.1rem; line-height: 1.55; color: var(--text-2); }

        .dialog .error { text-align: center; color: var(--danger); margin: 0 0 .75rem; font-size: .95rem; }


        /* Anneau d'appui long : n'apparaît qu'après une seconde, pour ne rien suggérer aux clients. */
        /* ===================== FICHE SYMPTÔME ===================== */
        /* --p : couleur du symptôme ; --pl : sa teinte à 18 % sur le fond (fond des illustrations) ;
           --pm, --pd : variantes claire et foncée pour les détails des illustrations. Les textes restent blancs / gris. */
        /* ===== Écrans d'une rubrique (.sub-view : liste des vidéos, questions-réponses) =====
           Entrée : l'écran s'ouvre depuis la carte de la rubrique (découpe qui grandit, fond qui passe de la
           carte au fond de page), puis retour, titres et éléments (.sv-item, --i posé en JS) arrivent un à un.
           Sortie : tout s'efface vite et d'un bloc, puis l'écran se referme sur la carte. */
        .sub-view { flex-direction: column; background: var(--bg); transition: background-color .4s ease .3s; }
        .sub-view.closing { transition-delay: 0s; }
        .sub-view.from-card { background: var(--card); }
        .sub-view .sy-top { padding-bottom: 1rem; }
        .sub-view .sy-back, .sub-view .sy-head h1, .sub-view .sy-head p, .sv-item {
            opacity: 0; transition: opacity .45s ease, transform .6s cubic-bezier(.22, .8, .24, 1); }
        .sub-view .sy-back { transform: translateX(-1.5rem); }
        .sub-view .sy-head h1, .sub-view .sy-head p { transform: translateY(.6rem); }
        .sv-item { transform: translateY(1.8rem) scale(.96); }
        .sub-view.open .sy-back, .sub-view.open .sy-head h1, .sub-view.open .sy-head p, .sub-view.open .sv-item { opacity: 1; transform: none; }
        .sub-view.open .sy-back { transition-delay: .2s; }
        .sub-view.open .sy-head h1 { transition-delay: .28s; }
        .sub-view.open .sy-head p { transition-delay: .36s; }
        /* Éléments dans l'ordre de lecture, 60 ms d'écart. */
        .sub-view.open .sv-item { transition-delay: calc(.4s + var(--i, 0) * .06s); }
        .sub-view.closing .sy-back, .sub-view.closing .sy-head h1, .sub-view.closing .sy-head p, .sub-view.closing .sv-item {
            opacity: 0; transform: scale(.98); transition: opacity .18s ease, transform .25s ease; transition-delay: 0s; }
        @media (prefers-reduced-motion: reduce) {
            .sub-view, .sub-view .sy-back, .sub-view .sy-head h1, .sub-view .sy-head p, .sv-item { transition: none !important; }
        }

        /* ===== Liste des vidéos d'une rubrique (#view-vlist) : trois vignettes par ligne (titre + durée) ===== */
        /* Carrousel : une grande vignette au centre, les voisines à moitié visibles de chaque côté (plus petites,
           estompées selon leur distance au centre, --d posé en JS). Titre et durée dans la vignette. */
        /* Vignette centrale : 70 % de la largeur, sans dépasser la hauteur disponible (16:9). */
        #view-vlist { --cw: min(70vw, 64rem, calc((100vh - 13rem) * 16 / 9)); }
        /* Carrousel en relief (piloté en JS, au doigt comme à la souris) : la vignette centrale de face, les voisines
           tournées vers elle, plus petites et estompées ; tout suit le doigt puis glisse en douceur jusqu'à la plus proche. */
        .vl-scroll { position: relative; flex: 1; min-height: 0; overflow: hidden; overflow: clip; perspective: 1700px; touch-action: pan-y; user-select: none; -webkit-user-select: none; margin-bottom: 2.5rem; }
        .vl-slide { position: absolute; left: 50%; top: 50%; width: var(--cw); margin: calc(var(--cw) * -9 / 32) 0 0 calc(var(--cw) / -2); padding: 0; border: 0; background: transparent;
            transform-origin: 50% 50%; will-change: transform, opacity; }
        .vl-slide .vl-thumb { border-radius: 1.6rem; box-shadow: 0 1.4rem 3rem rgba(0, 0, 0, .35); }
        .vl-slide .vl-thumb.none::after { display: none; }
        .vl-slide .vl-play { width: 5.2rem; height: 5.2rem; margin: -3.6rem 0 0 -2.6rem; border-width: 3px; opacity: calc(1 - var(--d, 0)); transition: transform .2s; }
        .vl-slide .vl-play svg { width: 3.3rem; height: 3.3rem; }
        .vl-info { position: absolute; left: 0; right: 0; bottom: 0; display: flex; align-items: flex-end; gap: 1rem; padding: 3rem 1.5rem 1.3rem;
            background: linear-gradient(rgba(8, 22, 38, 0), rgba(8, 22, 38, .9)); text-align: left; }
        .vl-info .vl-title { flex: 1; min-width: 0; margin: 0; color: #FFFFFF; font-size: 1.45rem; line-height: 1.25; font-weight: 700; }
        .vl-info .vl-dur { position: static; flex: none; font-size: .9rem; padding: .3rem .8rem; background: var(--p); color: var(--on-color); }
        .vl-card { display: flex; flex-direction: column; gap: .8rem; padding: 0; border: 0; background: transparent; color: var(--text); text-align: left; }
        .vl-thumb { position: relative; aspect-ratio: 16 / 9; border-radius: 1.1rem; overflow: hidden; background: var(--raised); }
        .vl-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
        /* Sans vignette (pas encore d'image dans le CMS) : aplat neutre, filet de la couleur du symptôme en bas. */
        .vl-thumb.none { border: 1px solid var(--line); }
        .vl-thumb.none::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: .15rem; background: var(--p); opacity: .8; }
        /* Lecture : rond sombre translucide cerclé et triangle (centré à l'œil) de la couleur du symptôme.
           À l'appui, le rond se remplit de la couleur du symptôme. */
        .vl-play { position: absolute; left: 50%; top: 50%; width: 3.6rem; height: 3.6rem; margin: -1.8rem 0 0 -1.8rem; display: flex; align-items: center; justify-content: center;
            border: 2px solid var(--p); border-radius: 50%; background: rgba(14, 40, 65, .55); color: var(--p);
            transition: transform .2s ease, background-color .15s ease, color .15s ease; }
        .vl-play svg { width: 2.3rem; height: 2.3rem; }
        .vl-dur { position: absolute; right: .6rem; bottom: .6rem; padding: .2rem .65rem; border-radius: 999px; background: rgba(14, 40, 65, .85);
            color: #fff; font-size: .82rem; font-weight: 600; font-variant-numeric: tabular-nums; letter-spacing: .02em; }
        .vl-title { margin: 0 .15rem; font-size: 1.05rem; line-height: 1.35; font-weight: 600;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

        .sub-view.open .vl-card:not(.vl-slide):active { transform: scale(.97); transition-delay: 0s; transition-duration: .12s; }
        .sub-view.open .vl-slide.cur:active .vl-play { transform: scale(1.1); }
        .sub-view.open .vl-card:active .vl-play { transform: scale(1.08); background: var(--p); color: var(--on-color); }
        /* Bouton flottant en bas à droite, seulement si la liste dépasse l'écran : flèche vers le bas (il reste
           des vidéos dessous, un toucher descend d'un écran), puis vers le haut une fois au bout (retour en haut). */
        .vl-more { position: absolute; right: var(--edge); bottom: 1.8rem; z-index: 2; width: 4rem; height: 4rem; display: flex; align-items: center; justify-content: center;
            border: 0; border-radius: 50%; background: var(--p); color: var(--on-color); box-shadow: 0 .6rem 1.6rem rgba(0, 0, 0, .35);
            opacity: 0; transform: translateY(1rem) scale(.8); pointer-events: none; transition: opacity .3s ease, transform .35s cubic-bezier(.34, 1.4, .5, 1); }
        .vl-more svg { width: 1.8rem; height: 1.8rem; transition: transform .35s cubic-bezier(.22, .8, .24, 1); }
        .sub-view.open .vl-more.show { opacity: 1; transform: none; pointer-events: auto; }
        .sub-view.open .vl-more.show:active { transform: scale(.92); }
        .vl-more.top svg { transform: rotate(180deg); }
        .vl-more:not(.top) svg { animation: vl-nudge 1.8s ease-in-out 1s infinite; }
        @keyframes vl-nudge { 0%, 60%, 100% { translate: 0 0; } 30% { translate: 0 .3rem; } }
        @media (prefers-reduced-motion: reduce) { .vl-more svg { animation: none !important; } }

        /* ===== Questions-réponses d'une rubrique (#view-faq) =====
           Questions à gauche (la courante en couleur du symptôme), réponse à droite dans une carte. Changement de question : l'ancienne réponse glisse dehors, puis la nouvelle entre
           du côté où l'on va (un glissement horizontal sur la carte fait de même). */
        .fq-stage { flex: 1; min-height: 0; width: 100%; max-width: 84rem; margin: 0 auto; padding: .4rem var(--edge) 1.2rem;
            display: grid; grid-template-columns: 23rem minmax(0, 1fr); gap: 1.8rem; }
        .fq-list { min-height: 0; overflow-y: auto; overflow-x: hidden; -webkit-overflow-scrolling: touch; display: flex; flex-direction: column; gap: .4rem; padding: .1rem .3rem .1rem 0; }
        .fq-q { flex: none; display: flex; align-items: center; gap: .9rem; padding: .85rem 1rem; border: 0; border-radius: 1.1rem; background: transparent;
            color: var(--text-2); font-size: 1rem; line-height: 1.35; font-weight: 500; text-align: left; }
        .fq-q .n { flex: none; width: 2.1rem; height: 2.1rem; display: flex; align-items: center; justify-content: center; border: 1.5px solid var(--line); border-radius: 50%;
            color: var(--muted); font-size: .85rem; font-weight: 700; font-variant-numeric: tabular-nums; transition: background-color .25s, border-color .25s, color .25s; }
        .fq-q.on { background: var(--card); color: var(--text); font-weight: 600; }
        .fq-q.on .n { background: var(--p); border-color: var(--p); color: var(--on-color); }
        .sub-view.open .fq-q { transition: opacity .45s ease, transform .6s cubic-bezier(.22, .8, .24, 1), background-color .2s, color .2s; }
        .sub-view.open .fq-q:active { background: var(--raised); }

        .fq-main { min-height: 0; display: flex; flex-direction: column; }
        .fq-card { position: relative; flex: 1; min-height: 0; border-radius: 1.6rem; background: var(--card); overflow: hidden; touch-action: pan-y; }
        .fq-body { position: absolute; inset: 0; overflow-y: auto; overflow-x: hidden; -webkit-overflow-scrolling: touch; padding: 2.2rem 2.4rem 6rem; }
        /* Barre de défilement de la réponse : rail raccourci en haut et en bas pour rester hors des coins arrondis de la carte. */
        .fq-body::-webkit-scrollbar { width: 10px; }
        .fq-body::-webkit-scrollbar-track { margin: 1.8rem 0; }
        .fq-body::-webkit-scrollbar-thumb { border-width: 3px; }
        /* Même bouton flottant que la liste des vidéos, dans le coin bas droit de la carte. */
        .vl-more.fq-more { z-index: 3; right: 1.3rem; bottom: 1.3rem; width: 3.6rem; height: 3.6rem; }
        .vl-more.fq-more svg { width: 1.6rem; height: 1.6rem; }
        .fq-body.has-art { padding-right: 19rem; }
        .fq-art { position: absolute; top: 2rem; right: 2rem; width: 15rem; height: 15rem; border-radius: 50%; background: var(--pl); overflow: hidden;
            display: flex; align-items: center; justify-content: center; }
        .fq-art img { width: 100%; height: 100%; object-fit: cover; }
        .fq-art svg { width: 88%; height: 88%; }
        .fq-kicker { margin: 0; color: var(--p); font-size: .8rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .fq-body h2 { margin: .4rem 0 1.1rem; font-size: 1.75rem; line-height: 1.2; font-weight: 700; color: var(--text); }
        .fq-text { color: var(--text-2); font-size: 1.08rem; line-height: 1.6; }
        .fq-text p { margin: 0 0 .85rem; }
        .fq-text strong { color: var(--text); font-weight: 600; }
        .fq-text ul { list-style: none; margin: .2rem 0 .9rem; padding: 0; }
        .fq-text li { position: relative; margin: .5rem 0; padding-left: 2rem; color: var(--text); }
        .fq-text li::before { content: ''; position: absolute; left: .45rem; top: .22rem; width: .45rem; height: .9rem;
            border: solid var(--p); border-width: 0 .18rem .18rem 0; transform: rotate(45deg); }
        .fq-text img.media { display: block; max-width: 100%; border-radius: 1rem; margin: .4rem 0 1rem; }
        /* À retenir : filet de la couleur du symptôme, fond à peine teinté. */
        .fq-tip { margin: 1.3rem 0 0; padding: .95rem 1.2rem; border-left: .25rem solid var(--p); background: var(--pt); color: var(--text); font-size: 1rem; line-height: 1.5; }
        .fq-tip b { display: block; margin-bottom: .2rem; color: var(--p); font-size: .78rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        /* Vidéo liée : pilule cerclée de la couleur du symptôme, rond de lecture plein. */
        /* Réponse en vidéo : la carte tient la question puis un lecteur qui prend toute la place restante (sans chapitres).
           Commandes seulement en pause ; « Agrandir » ouvre l'écran vidéo plein écran au même moment. */
        .fq-body.vid { display: flex; flex-direction: column; overflow: hidden; padding-bottom: 2rem; }
        .fq-body.vid h2 { margin-bottom: 1.2rem; }
        .fq-player { position: relative; flex: 1; min-height: 0; border-radius: 1.2rem; overflow: hidden; background: #000; }
        .fq-player video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; background: #000; }
        .fq-big { position: absolute; left: 50%; top: 50%; z-index: 2; width: 5.4rem; height: 5.4rem; margin: -2.7rem 0 0 -2.7rem; display: flex; align-items: center; justify-content: center;
            border: 0; border-radius: 50%; background: var(--p); color: var(--on-color); box-shadow: 0 .6rem 1.6rem rgba(0, 0, 0, .4); transition: opacity .25s, transform .25s; }
        .fq-big svg { width: 3rem; height: 3rem; }
        .fq-big:active { transform: scale(.94); }
        .fq-player.playing .fq-big { opacity: 0; transform: scale(.8); pointer-events: none; }
        /* Compte à rebours avant la lecture automatique (3 s) : un anneau se remplit autour du bouton, qui palpite. */
        .fq-big .fq-ring, .fq-end .go .fq-ring { position: absolute; left: -.55rem; top: -.55rem; width: calc(100% + 1.1rem); height: calc(100% + 1.1rem); transform: rotate(-90deg); pointer-events: none; overflow: visible; }
        .fq-big .ic { display: flex; }
        .fq-ring circle { fill: none; stroke-width: 3.5; }
        .fq-ring .tr { stroke: rgba(255, 255, 255, .18); }
        .fq-ring .pg { stroke: var(--p); stroke-linecap: round; stroke-dasharray: 295.3; stroke-dashoffset: 295.3; }
        .fq-player:not(.counting) .fq-big .fq-ring { display: none; }
        .fq-player.counting .fq-big .fq-ring .pg { animation: fq-ring 3s linear forwards; }
        .fq-player.counting .fq-big { animation: fq-pulse 1s ease-in-out infinite; }
        @keyframes fq-ring { to { stroke-dashoffset: 0; } }
        @keyframes fq-pulse { 50% { transform: scale(1.06); } }
        /* Fin de vidéo : « À suivre », comme sur YouTube — la question suivante, un bouton qui se remplit en 3 s, Annuler. */
        .fq-end { position: absolute; inset: 0; z-index: 3; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .9rem; padding: 1.5rem;
            background: rgba(8, 22, 38, .86); text-align: center; opacity: 0; pointer-events: none; transition: opacity .3s ease; }
        .fq-player.ending .fq-end { opacity: 1; pointer-events: auto; }
        .fq-player.ending .fq-big, .fq-player.ending .fq-bar { opacity: 0; pointer-events: none; }
        .fq-end small { color: var(--p); font-size: .8rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase; }
        .fq-end b { max-width: 30rem; color: #FFFFFF; font-size: 1.35rem; line-height: 1.3; font-weight: 700; }
        .fq-end .go { position: relative; width: 5.4rem; height: 5.4rem; margin: .4rem 0; display: flex; align-items: center; justify-content: center; border: 0; border-radius: 50%;
            background: var(--p); color: var(--on-color); }
        .fq-end .go > svg:not(.fq-ring) { width: 3rem; height: 3rem; }
        .fq-player.ending .fq-end .fq-ring .pg { animation: fq-ring 3s linear forwards; }
        .fq-end .cancel { border: 0; background: transparent; color: var(--text-2); font-size: .95rem; font-weight: 700; padding: .5rem 1rem; }
        .fq-end .cancel:active { color: var(--text); }
        /* Lecture automatique refusée avec le son (règle des navigateurs) : la vidéo part en muet, ce bouton remet le son. */
        .fq-unmute { position: absolute; top: .8rem; right: .8rem; z-index: 2; display: none; align-items: center; gap: .5rem; padding: .5rem .9rem .5rem .7rem; border: 0; border-radius: 999px;
            background: rgba(14, 40, 65, .88); color: #FFFFFF; font-size: .9rem; font-weight: 700; }
        .fq-unmute svg { width: 1.3rem; height: 1.3rem; }
        .fq-player.muted-auto .fq-unmute { display: inline-flex; }
        @media (prefers-reduced-motion: reduce) { .fq-player.counting .fq-big { animation: none; } }
        .fq-bar { position: absolute; left: .8rem; right: .8rem; bottom: .8rem; z-index: 2; display: flex; align-items: center; gap: .7rem; padding: .4rem .5rem; border-radius: 999px;
            background: rgba(14, 40, 65, .88); color: #FFFFFF; transition: opacity .3s, transform .3s; }
        .fq-player.playing .fq-bar { opacity: 0; transform: translateY(.6rem); pointer-events: none; }
        .fq-bar button { flex: none; width: 2.6rem; height: 2.6rem; display: flex; align-items: center; justify-content: center; border: 0; border-radius: 50%; background: transparent; color: #FFFFFF; }
        .fq-bar button:active { background: rgba(255, 255, 255, .14); }
        .fq-bar button svg { width: 1.4rem; height: 1.4rem; }
        .fq-time { flex: none; min-width: 2.8rem; font-size: .82rem; font-weight: 600; font-variant-numeric: tabular-nums; text-align: center; }
        .fq-track { position: relative; flex: 1; height: 2.6rem; display: flex; align-items: center; touch-action: none; }
        .fq-track .rail { position: relative; width: 100%; height: .35rem; border-radius: 999px; background: rgba(255, 255, 255, .25); overflow: hidden; }
        .fq-track .fill { position: absolute; left: 0; top: 0; bottom: 0; width: 0; background: var(--p); }
        .fq-track .knob { position: absolute; top: 50%; left: 0; width: 1.05rem; height: 1.05rem; margin: -.525rem 0 0 -.525rem; border-radius: 50%; background: #FFFFFF; }

        /* Vidéo liée : la même vignette que dans la liste des vidéos. */
        .fq-video { width: 22rem; max-width: 100%; margin-top: 1.6rem; }

        .fq-body.in-next { animation: fq-in-next .38s cubic-bezier(.22, .8, .24, 1) .15s both; }
        .fq-body.in-prev { animation: fq-in-prev .38s cubic-bezier(.22, .8, .24, 1) .15s both; }
        .fq-body.out-next { animation: fq-out-next .18s ease both; pointer-events: none; }
        .fq-body.out-prev { animation: fq-out-prev .18s ease both; pointer-events: none; }
        .fq-body.in-next .fq-art, .fq-body.in-prev .fq-art { animation: fq-art-pop .5s cubic-bezier(.34, 1.4, .5, 1) .25s both; }
        @keyframes fq-in-next { from { opacity: 0; transform: translateX(2.5rem); } }
        @keyframes fq-in-prev { from { opacity: 0; transform: translateX(-2.5rem); } }
        @keyframes fq-out-next { to { opacity: 0; transform: translateX(-2rem); } }
        @keyframes fq-out-prev { to { opacity: 0; transform: translateX(2rem); } }
        @keyframes fq-art-pop { from { opacity: 0; transform: scale(.85); } }
        @media (prefers-reduced-motion: reduce) { .fq-body, .fq-body .fq-art { animation: none !important; } }

        /* ===== « J'évalue » (#view-ehub) : deux entrées, le bilan personnel et le quiz ===== */
        .ev-stage { flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; padding: 0 var(--edge) 3rem; }
        /* Même construction que l'accueil Pro : grande carte illustrée, titre et légende dessous. */
        .ev-grid { display: flex; align-items: flex-start; justify-content: center; gap: 2.5rem; }
        .ev-tile { display: flex; flex-direction: column; align-items: center; width: 31rem; }
        .ev-card { position: relative; width: 100%; height: 21rem; padding: 0; border: 0; border-radius: 2rem; overflow: hidden; background: var(--pl);
            display: flex; align-items: center; justify-content: center; }
        .ev-card svg.ph { width: 88%; height: 88%; overflow: visible; }
        .ev-tile h2 { margin: 1.3rem 0 0; font-size: 1.9rem; line-height: 1.2; font-weight: 700; color: var(--text); text-align: center; }
        .ev-tile p { margin: .35rem 0 0; max-width: 26rem; font-size: .95rem; color: var(--text-2); text-align: center; }
        .sub-view.open .ev-card:active { transform: scale(.97); transition-delay: 0s; transition-duration: .12s; }

        /* ===== Quiz (#view-quiz) : une question, quatre réponses ; après le choix, correction et explication ===== */
        .qz-prog { margin-left: auto; display: flex; align-items: center; gap: 1rem; }
        .qz-count { color: var(--text-2); font-size: .95rem; font-weight: 700; font-variant-numeric: tabular-nums; }
        .qz-pips { display: flex; gap: .4rem; }
        .qz-pips i { width: 2rem; height: .45rem; border-radius: 999px; background: var(--line); transition: background-color .3s ease; }
        .qz-pips i.cur { background: var(--text-2); }
        .qz-pips i.ok { background: var(--ok); }
        .qz-pips i.ko { background: var(--danger); }
        .qz-pips i.done { background: var(--p); }
        /* Question et réponses à une place fixe (pas de centrage vertical) : l'explication s'ajoute dessous sans rien déplacer. */
        .qz-stage { flex: 1; min-height: 0; overflow-y: auto; overflow-x: hidden; -webkit-overflow-scrolling: touch; display: flex; flex-direction: column; align-items: center; padding: 3.2rem var(--edge) 2rem; }
        .qz-inner { position: relative; width: 100%; max-width: 60rem; }
        .qz-inner.in { animation: qz-in .45s cubic-bezier(.22, .8, .24, 1) both; }
        .qz-q { min-height: 5rem; display: flex; align-items: center; justify-content: center; margin: 0 0 2rem; text-align: center; font-size: 2rem; line-height: 1.25; font-weight: 700; color: var(--text); }
        .qz-answers { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .qz-a { display: flex; align-items: center; gap: 1rem; min-height: 5.4rem; padding: 1rem 1.3rem 1rem 1rem; border: 2px solid var(--line); border-radius: 1.3rem;
            background: var(--card); color: var(--text); font-size: 1.12rem; line-height: 1.3; font-weight: 600; text-align: left;
            transition: background-color .2s, border-color .2s, opacity .3s, transform .12s; animation: qz-a-in .45s cubic-bezier(.22, .8, .24, 1) backwards; animation-delay: calc(.12s + var(--i, 0) * .07s); }
        .qz-a .l { flex: none; width: 2.6rem; height: 2.6rem; display: flex; align-items: center; justify-content: center; border-radius: 50%;
            background: var(--raised); color: var(--text-2); font-size: 1rem; font-weight: 800; transition: background-color .2s, color .2s; }
        .qz-a .l svg { width: 1.4rem; height: 1.4rem; }
        .qz-a:active { transform: scale(.98); }
        .qz-answers.done .qz-a { pointer-events: none; }
        .qz-answers.done .qz-a:not(.ok):not(.ko) { opacity: .4; }
        .qz-a.ok { border-color: var(--ok); background: rgba(115, 207, 75, .14); }
        .qz-a.ok .l { background: var(--ok); color: var(--on-color); }
        .qz-a.ko { border-color: var(--danger); background: rgba(246, 108, 109, .14); }
        .qz-a.ko .l { background: var(--danger); color: var(--on-color); }
        .qz-answers.done .qz-a.ok.picked { animation: qz-pop .5s cubic-bezier(.34, 1.6, .5, 1); }
        .qz-answers.done .qz-a.ko { animation: qz-shake .45s ease; }
        /* Explication : bandeau sous les réponses, filet vert (bonne réponse) ou rouge, bouton pour la suite. */
        .qz-explain { display: flex; align-items: center; gap: 1.2rem; margin-top: 1.4rem; padding: 1.2rem 1.3rem 1.2rem 1.4rem; border-left: .3rem solid var(--ok);
            border-radius: 0 1.3rem 1.3rem 0; background: var(--card); animation: qz-up .45s cubic-bezier(.22, .8, .24, 1) .15s both; }
        .qz-explain.ko { border-left-color: var(--danger); }
        .qz-explain .ic { flex: none; width: 3rem; height: 3rem; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--ok); color: var(--on-color); }
        .qz-explain.ko .ic { background: var(--danger); }
        .qz-explain .ic svg { width: 1.6rem; height: 1.6rem; }
        .qz-explain .tx { flex: 1; min-width: 0; }
        .qz-explain b { display: block; margin-bottom: .25rem; font-size: 1.15rem; color: var(--text); }
        .qz-explain p { margin: 0; color: var(--text-2); font-size: 1rem; line-height: 1.5; }
        .qz-next { flex: none; display: inline-flex; align-items: center; gap: .5rem; min-height: 3.4rem; padding: 0 1.4rem; border: 0; border-radius: 999px;
            background: var(--p); color: var(--on-color); font-size: 1rem; font-weight: 700; transition: transform .1s; }
        .qz-next svg { width: 1.2rem; height: 1.2rem; }
        .qz-next:active { transform: scale(.96); }
        /* Passage automatique : le bouton part en couleur pâle, se remplit de gauche à droite (après la réaction,
           5 s en tout), puis la suite arrive seule ; un toucher passe tout de suite. */
        .qz-next.auto { position: relative; overflow: hidden; background: rgba(255, 255, 255, .08); color: #FFFFFF; box-shadow: inset 0 0 0 2px var(--p); }
        /* Copie pleine du bouton (fond couleur, texte foncé) dévoilée de gauche à droite : le texte change de couleur
           exactement au passage du remplissage. */
        .qz-next .qz-fill { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; gap: .5rem;
            background: var(--p); color: var(--on-color); clip-path: inset(0 100% 0 0); animation: qz-auto-fill var(--fill, 3.6s) linear var(--wait, 1.4s) forwards; }
        @keyframes qz-auto-fill { to { clip-path: inset(0 0 0 0); } }
        @media (prefers-reduced-motion: reduce) { .qz-next .qz-fill { animation: none; clip-path: none; } }
        /* Score final : anneau qui se remplit, message, recommencer / terminer (et des confettis si c'est réussi). */
        .qz-end { position: relative; text-align: center; }
        .qz-end h2 { margin: 0 0 .5rem; font-size: 1.9rem; font-weight: 700; color: var(--text); }
        .qz-end .msg { margin: 0 auto 2rem; max-width: 34rem; color: var(--text-2); font-size: 1.05rem; line-height: 1.5; }
        .qz-end .row { display: flex; justify-content: center; gap: 1rem; }
        .qz-end .ghost { display: inline-flex; align-items: center; gap: .5rem; min-height: 3.4rem; padding: 0 1.4rem; border: 1px solid var(--line); border-radius: 999px;
            background: var(--card); color: var(--text); font-size: 1rem; font-weight: 700; }
        .qz-end .ghost svg { width: 1.2rem; height: 1.2rem; }
        .qz-end .ghost:active { background: var(--raised); }
        /* Réaction à chaque réponse, au centre de l'écran : voile sombre léger, disque qui rebondit, coche (ou croix)
           qui se trace, ondes qui s'élargissent ; confettis pour une bonne réponse ; pas de texte (trop bref pour être lu). Tout s'efface seul
           (1,4 s) et ne bloque pas les touchers. */
        .qz-fb { position: fixed; inset: 0; z-index: 60; display: flex; align-items: center; justify-content: center; pointer-events: none;
            background: rgba(8, 22, 38, .72); animation: qz-fb-bg 1.4s ease both; }
        .qz-fb .box { position: relative; display: flex; flex-direction: column; align-items: center; gap: 1rem; }
        .qz-fb .disk { position: relative; width: 9.5rem; height: 9.5rem; animation: qz-fb-pop 1.4s cubic-bezier(.34, 1.56, .5, 1) both; }
        .qz-fb.ko .disk { animation-name: qz-fb-pop-ko; }
        .qz-fb .disk svg { position: relative; z-index: 1; width: 100%; height: 100%; overflow: visible; }
        .qz-fb .fill { fill: var(--ok); }
        .qz-fb.ko .fill { fill: #FB8D40; }
        .qz-fb .mark { fill: none; stroke: #FFFFFF; stroke-width: 9; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 80; stroke-dashoffset: 80;
            animation: qz-fb-draw .35s cubic-bezier(.4, 0, .2, 1) .3s forwards; }
        .qz-fb .wave { position: absolute; inset: 0; border-radius: 50%; border: 3px solid var(--ok); opacity: 0; animation: qz-fb-wave 1s ease-out .2s forwards; }
        .qz-fb .wave + .wave { animation-delay: .4s; }
        .qz-fb.ko .wave { border-color: #FB8D40; }
        .qz-fb .cf { position: absolute; left: 50%; top: 50%; width: .7rem; height: 1.1rem; margin: -.55rem 0 0 -.35rem; border-radius: .2rem; opacity: 0;
            animation: qz-fb-cf 1.15s cubic-bezier(.15, .6, .35, 1) .2s forwards; }
        .qz-fb .cf.round { width: .8rem; height: .8rem; border-radius: 50%; }
        @keyframes qz-fb-bg { 0% { opacity: 0; } 12%, 78% { opacity: 1; } 100% { opacity: 0; } }
        @keyframes qz-fb-pop { 0% { opacity: 0; transform: scale(.3); } 22% { opacity: 1; transform: scale(1.08); } 32% { transform: scale(1); } 80% { opacity: 1; transform: scale(1); } 100% { opacity: 0; transform: scale(.9); } }
        @keyframes qz-fb-pop-ko { 0% { opacity: 0; transform: scale(.3); } 22% { opacity: 1; transform: scale(1.05); } 30% { transform: scale(1) rotate(-6deg); } 38% { transform: rotate(5deg); }
            46% { transform: rotate(-3deg); } 54% { transform: rotate(0); } 80% { opacity: 1; transform: scale(1); } 100% { opacity: 0; transform: scale(.9); } }
        @keyframes qz-fb-draw { to { stroke-dashoffset: 0; } }
        @keyframes qz-fb-wave { 0% { opacity: .7; transform: scale(1); } 100% { opacity: 0; transform: scale(1.9); } }
                @keyframes qz-fb-cf { 0% { opacity: 1; transform: translate(0, 0) rotate(0); } 70% { opacity: 1; } 100% { opacity: 0; transform: translate(var(--x), var(--y)) rotate(var(--r)); } }

        /* Badge final, selon le score : bronze, argent, or, saphir, rubis. Médaille 2.5D à facettes, rubans à la
           couleur du symptôme ; elle tombe en tournant, puis flotte, un reflet la traverse, des étincelles scintillent. */
        .qz-badge { width: 17rem; height: 17rem; margin: -1.6rem auto .2rem; }
        .qz-badge svg { width: 100%; height: 100%; overflow: visible; }
        .bd-medal { transform-box: view-box; transform-origin: 100px 95px; animation: bd-drop .9s cubic-bezier(.34, 1.5, .5, 1) .1s both, bd-float 3.6s ease-in-out 1.1s infinite; }
        .bd-shadow { transform-box: fill-box; transform-origin: center; animation: bd-shadow 3.6s ease-in-out 1.1s infinite; }
        .bd-shine { animation: bd-shine 3.6s ease-in-out 1.2s infinite; }
        .bd-spark { transform-box: fill-box; transform-origin: center; opacity: 0; animation: bd-spark 2.4s ease-in-out infinite; }
        @keyframes bd-drop { 0% { opacity: 0; transform: translateY(-40px) scale(.3) rotate(-30deg); } 60% { opacity: 1; transform: translateY(4px) scale(1.08) rotate(6deg); } 100% { transform: none; } }
        @keyframes bd-float { 50% { transform: translateY(-6px); } }
        @keyframes bd-shadow { 50% { transform: scale(.85); opacity: .6; } }
        @keyframes bd-shine { 0% { transform: translateX(-150px); } 45%, 100% { transform: translateX(150px); } }
        @keyframes bd-spark { 0%, 100% { opacity: 0; transform: scale(.3); } 50% { opacity: 1; transform: scale(1); } }
        .qz-end .tier { display: inline-block; margin-bottom: .5rem; padding: .3rem .9rem; border-radius: 999px; background: var(--tier); color: #0E2841; font-size: .8rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
        .qz-end .score { margin: 0 0 .9rem; color: var(--text-2); font-size: 1.05rem; font-weight: 600; }
        .qz-end .score b { color: var(--text); font-size: 1.3rem; font-variant-numeric: tabular-nums; }

        /* ===== Bilan personnel (#view-bilan) =====
           Introduction (à quoi il sert, ce qu'il n'est pas), puis une question par écran : réponses en grands boutons
           (passage automatique), plusieurs choix (Valider), échelle 0–10, ou zones à toucher sur une silhouette de dos.
           À la fin : récapitulatif des réponses et points à signaler (jamais de diagnostic ni de « rien de grave »). */
        .bl-intro { display: flex; flex-direction: column; align-items: center; text-align: center; }
        .bl-intro .art { width: 22rem; height: 14rem; border-radius: 1.6rem; background: var(--pl); display: flex; align-items: center; justify-content: center; margin-bottom: 1.6rem; }
        .bl-intro .art svg { width: 88%; height: 88%; overflow: visible; }
        .bl-intro h2 { margin: 0 0 .6rem; font-size: 2rem; font-weight: 700; color: var(--text); }
        .bl-intro .bl-warn { max-width: 44rem; margin: 0 auto 1.8rem; }
        .bl-intro > p { margin: 0 0 1.4rem; max-width: 34rem; color: var(--text-2); font-size: 1.08rem; line-height: 1.5; }
        .bl-note { display: flex; gap: .9rem; align-items: flex-start; max-width: 40rem; margin: 0 auto 1.8rem; padding: 1rem 1.2rem; border-radius: 1.1rem; background: var(--card);
            color: var(--text-2); font-size: .95rem; line-height: 1.5; text-align: left; }
        .bl-note svg { flex: none; width: 1.5rem; height: 1.5rem; margin-top: .1rem; color: var(--p); }
        .bl-kicker { display: flex; align-items: center; justify-content: center; gap: .9rem; min-height: 2.8rem; margin: 0 0 .2rem; text-align: center; color: var(--p); font-size: .8rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .bl-prev { flex: none; width: 2.8rem; height: 2.8rem; display: flex; align-items: center; justify-content: center; border: 0; border-radius: 50%;
            background: var(--p); color: var(--on-color); transition: background-color .15s, transform .1s; }
        .bl-prev svg { width: 1.3rem; height: 1.3rem; }
        .bl-prev:active { background: var(--pd); transform: scale(.94); }
        .bl-sub { margin: -1.3rem 0 1.6rem; text-align: center; color: var(--text-2); font-size: 1rem; }
        .bl-opts { display: grid; gap: 1rem; }
        .bl-o { position: relative; display: flex; align-items: center; justify-content: center; gap: .8rem; min-height: 5.4rem; padding: 1rem 1.3rem; border: 2px solid var(--line);
            border-radius: 1.3rem; background: var(--card); color: var(--text); font-size: 1.12rem; line-height: 1.3; font-weight: 600; text-align: center;
            transition: background-color .2s, border-color .2s, transform .12s; animation: qz-a-in .45s cubic-bezier(.22, .8, .24, 1) backwards; animation-delay: calc(.1s + var(--i, 0) * .06s); }
        .bl-o:active { transform: scale(.98); }
        .bl-o.sel { border-color: var(--p); background: var(--pt); }
        .bl-o .bx { flex: none; width: 1.7rem; height: 1.7rem; display: flex; align-items: center; justify-content: center; border: 2px solid var(--line); border-radius: .5rem; color: transparent; transition: background-color .2s, border-color .2s, color .2s; }
        .bl-o .bx svg { width: 1.1rem; height: 1.1rem; }
        .bl-o.sel .bx { border-color: var(--p); background: var(--p); color: var(--on-color); }
        .bl-opts.multi .bl-o { justify-content: flex-start; text-align: left; }
        /* Échelle 0–10 : pastilles du vert au rouge. */
        .bl-scale { display: grid; grid-template-columns: repeat(11, minmax(0, 1fr)); gap: .55rem; }
        .bl-scale button { aspect-ratio: 1; border: 3px solid transparent; border-radius: 50%; background: var(--c); color: #0E2841; font-size: 1.3rem; font-weight: 800;
            transition: transform .15s, border-color .2s, box-shadow .2s; animation: qz-a-in .4s cubic-bezier(.22, .8, .24, 1) backwards; animation-delay: calc(.08s + var(--i, 0) * .035s); }
        .bl-scale button:active { transform: scale(.94); }
        .bl-scale button.sel { border-color: #FFFFFF; box-shadow: 0 0 0 .3rem var(--c); transform: scale(1.08); }
        .bl-scale-lbl { display: flex; justify-content: space-between; margin-top: .9rem; color: var(--text-2); font-size: .95rem; font-weight: 600; }
        /* Silhouette de dos : zones à toucher en pointillés animés (« touchez ici »), choisie pleine. */
        .bl-body { display: flex; align-items: center; justify-content: center; gap: 3rem; }
        .bl-body svg { width: 15rem; height: 22.5rem; flex: none; overflow: visible; }
        .bl-body .zone { cursor: pointer; }
        .bl-body .zone rect { fill: var(--p); fill-opacity: .3; stroke: var(--pd); stroke-width: 2.5; stroke-dasharray: 6 5; animation: bl-ants 1s linear infinite; transition: fill-opacity .2s; }
        .bl-body .zone.sel rect { fill-opacity: .9; stroke-dasharray: none; animation: none; }
        .bl-body .zone text { fill: var(--pd); font-size: 13px; font-weight: 800; text-anchor: middle; dominant-baseline: central; pointer-events: none; }
        .bl-body .zone.sel text { fill: var(--on-color); }
        @keyframes bl-ants { to { stroke-dashoffset: -22; } }
        .bl-body .bl-opts { width: 22rem; }
        .bl-body .bl-o { justify-content: flex-start; text-align: left; min-height: 4.4rem; }
        .bl-body .bl-o .num { flex: none; width: 2rem; height: 2rem; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: var(--raised); color: var(--p); font-size: .9rem; font-weight: 800; }
        .bl-body .bl-o.sel .num { background: var(--p); color: var(--on-color); }
        .bl-nav { display: flex; align-items: center; justify-content: center; min-height: 3.4rem; margin-top: 2rem; }
        .bl-nav .ghost { display: inline-flex; align-items: center; gap: .5rem; min-height: 3.25rem; padding: 0 1.2rem; border: 1px solid var(--line); border-radius: 999px;
            background: var(--card); color: var(--text); font-size: .95rem; font-weight: 600; }
        .bl-nav .ghost svg { width: 1.2rem; height: 1.2rem; }
        .bl-nav .ghost:active { background: var(--raised); }
        .bl-nav .qz-next:disabled { opacity: .35; pointer-events: none; }
        /* Résultat. */
        .bl-res-head { text-align: center; margin-bottom: 1rem; }
        .bl-res-head h2 { margin: 0 0 .25rem; font-size: 1.7rem; font-weight: 700; color: var(--text); }
        .bl-res-head p { margin: 0; color: var(--text-2); font-size: .95rem; }
        .bl-alert { display: flex; gap: .9rem; align-items: center; margin: 0 0 1rem; padding: .8rem 1.1rem; border-radius: 1.1rem; background: #F66C6D; color: #2A0A0B; font-size: .98rem; line-height: 1.45; font-weight: 600; }
        .bl-alert svg { flex: none; width: 1.6rem; height: 1.6rem; }
        /* Points à signaler : une colonne par niveau (bandeau de couleur en tête, signes dessous). */
        .bl-cols { display: grid; gap: 1.1rem; align-items: start; }
        .bl-col { border-radius: 1.3rem; background: var(--card); overflow: hidden; animation: qz-up .5s cubic-bezier(.22, .8, .24, 1) backwards; animation-delay: calc(.05s + var(--i, 0) * .1s); }
        .bl-col h4 { display: flex; align-items: center; gap: .55rem; margin: 0; padding: .8rem 1.1rem; background: var(--lv); color: #1A0D06; font-size: .95rem; font-weight: 800; line-height: 1.25; }
        .bl-col h4 svg { flex: none; width: 1.2rem; height: 1.2rem; }
        .bl-col ul { margin: 0; padding: .5rem 1.1rem .8rem; list-style: none; }
        .bl-col li { position: relative; padding: .55rem 0 .55rem 1.3rem; border-top: 1px solid var(--line); color: var(--text); font-size: .98rem; line-height: 1.35; }
        .bl-col li:first-child { border-top: 0; }
        .bl-col li::before { content: ''; position: absolute; left: .1rem; top: 1rem; width: .55rem; height: .55rem; border-radius: 50%; background: var(--lv); }
        .bl-none { padding: 1.4rem 1.6rem; border-radius: 1.3rem; background: var(--card); color: var(--text-2); font-size: 1.05rem; line-height: 1.5; text-align: center; }
        /* Rappel « pas un diagnostic » : encadré jaune bien visible, titre en gras. */
        .bl-warn { display: flex; gap: 1rem; align-items: center; margin-top: 1.1rem; text-align: left; padding: 1rem 1.3rem; border: 2px solid #FACB2F; border-radius: 1.2rem; background: rgba(250, 203, 47, .1); }
        .bl-warn .ic { flex: none; width: 2.6rem; height: 2.6rem; display: flex; align-items: center; justify-content: center; border-radius: 50%; background: #FACB2F; color: #0E2841; }
        .bl-warn .ic svg { width: 1.5rem; height: 1.5rem; }
        .bl-warn b { display: block; margin-bottom: .15rem; color: var(--text); font-size: 1.05rem; font-weight: 800; }
        .bl-warn span { display: block; color: var(--text-2); font-size: .92rem; line-height: 1.45; }
        .bl-res-foot { display: flex; justify-content: center; gap: 1rem; margin-top: 1.2rem; }
        .bl-res-foot .ghost { display: inline-flex; align-items: center; gap: .5rem; min-height: 3.4rem; padding: 0 1.4rem; border: 1px solid var(--line); border-radius: 999px;
            background: var(--card); color: var(--text); font-size: 1rem; font-weight: 700; }
        .bl-res-foot .ghost svg { width: 1.2rem; height: 1.2rem; }
        .bl-res-foot .ghost:active { background: var(--raised); }
        /* Fenêtre « Vos réponses ». */
        .dialog.bl-ans { max-width: 36rem; }
        .dialog.bl-ans h3 { margin: 0 0 .8rem; }
        .bl-ans-list { margin-bottom: 1.4rem; }
        .bl-row { display: flex; justify-content: space-between; gap: 1rem; padding: .55rem 0; border-top: 1px solid var(--line); font-size: .95rem; line-height: 1.35; }
        .bl-row:first-child { border-top: 0; }
        .bl-row span { color: var(--text-2); }
        .bl-row b { color: var(--text); font-weight: 600; text-align: right; }
        #bl-stage { overflow: hidden; padding-top: 1.6rem; padding-bottom: 1.2rem; }
        @media (prefers-reduced-motion: reduce) { .bl-o, .bl-scale button, .bl-col { animation: none !important; } .bl-body .zone rect { animation: none; } }

        /* Illustrations 2.5D de « J'évalue » (même style que l'accueil Pro : --i1 clair, --i2 couleur, --i3 foncé). */
                .ev-flag { transform-box: fill-box; transform-origin: 0 100%; animation: ev-flag 1.6s ease-in-out infinite; }
        @keyframes ev-flag { 50% { transform: skewY(-8deg) scaleX(.9); } }
        .ev-pencil { animation: ev-pencil 4.5s ease-in-out infinite; }
        @keyframes ev-pencil { 0%, 100% { transform: translate(0, 0) rotate(0); } 15% { transform: translate(-6px, 18px) rotate(-6deg); } 30% { transform: translate(4px, 18px); }
            50% { transform: translate(-6px, 36px) rotate(-6deg); } 65% { transform: translate(4px, 36px); } 85% { transform: translate(0, 0); } }
        .ev-chip { animation: ev-chip 4.8s ease-in-out infinite; }
        @keyframes ev-chip { 0%, 30% { fill: #FFFFFF; } 38%, 80% { fill: #73CF4B; } 90%, 100% { fill: #FFFFFF; } }
        .ev-chipdot { animation: ev-chipdot 4.8s ease-in-out infinite; }
        @keyframes ev-chipdot { 0%, 30% { fill: var(--i1); } 38%, 80% { fill: #FFFFFF; } 90%, 100% { fill: var(--i1); } }
        .ev-glow { transform-box: fill-box; transform-origin: center; animation: ev-glow 2.4s ease-in-out infinite; }
        @keyframes ev-glow { 50% { opacity: .25; transform: scale(1.25); } }
        @media (prefers-reduced-motion: reduce) {
            .bd-medal, .bd-shadow, .bd-shine, .bd-spark, .ev-flag, .ev-pencil, .ev-chip, .ev-chipdot, .ev-glow { animation: none !important; }
            .bd-spark { opacity: 1; }
        }

        .qz-confetti { position: absolute; left: 50%; top: 6rem; width: 0; height: 0; pointer-events: none; }
        .qz-confetti i { position: absolute; width: .55rem; height: .9rem; border-radius: .15rem; opacity: 0; animation: qz-confetti 1.4s cubic-bezier(.2, .7, .3, 1) forwards; }
        @keyframes qz-in { from { opacity: 0; transform: translateY(1.2rem); } }
        @keyframes qz-a-in { from { opacity: 0; transform: translateY(1rem) scale(.97); } }
        @keyframes qz-up { from { opacity: 0; transform: translateY(1rem); } }
        @keyframes qz-pop { 0% { transform: scale(1); } 40% { transform: scale(1.04); } 100% { transform: scale(1); } }
        @keyframes qz-shake { 0%, 100% { transform: translateX(0); } 20% { transform: translateX(-.5rem); } 40% { transform: translateX(.45rem); } 60% { transform: translateX(-.3rem); } 80% { transform: translateX(.15rem); } }
        @keyframes qz-confetti { 0% { opacity: 1; transform: translate(0, 0) rotate(0); } 100% { opacity: 0; transform: translate(var(--x), var(--y)) rotate(var(--r)); } }
        @media (prefers-reduced-motion: reduce) {
            .qz-inner.in, .qz-a, .qz-explain, .qz-answers.done .qz-a.ok.picked, .qz-answers.done .qz-a.ko, .qz-confetti i { animation: none !important; }
        }

        /* ===== Vidéo d'une rubrique (#view-video) =====
           Plein écran. En lecture : rien d'autre que l'image (et la poignée des chapitres). En pause : en-tête (Retour, titre)
           et barre de commandes. Chapitres : volet de 24rem posé sur la vidéo à droite, fond sombre translucide, ouvert ou
           fermé par une poignée sur son bord gauche (comme un menu latéral de tableau de bord, mais à droite).
           Commandes maison (pas de commandes natives : ni plein écran système ni image dans l'image sur une borne). */
        /* overflow: clip (et non hidden) : aucun défilement possible, même par script — la vidéo ne bouge jamais. */
        #view-video { background: #000; --ch-w: 24rem; overflow: hidden; overflow: clip; }
        .vd-stage { position: absolute; inset: 0; overflow: hidden; overflow: clip; }
        .vd-player { position: absolute; inset: 0; background: #000; overflow: hidden; overflow: clip; }
        .vd-player video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; }

        /* En-tête en surimpression (pause seulement), voile en dégradé pour la lisibilité. */
        .vd-top { position: absolute; left: 0; right: 0; top: 0; z-index: 3; display: flex; align-items: center; gap: 1.25rem;
            padding: 1.4rem var(--edge) 3rem; background: linear-gradient(rgba(14, 40, 65, .9), rgba(14, 40, 65, 0));
            transition: opacity .3s, transform .35s cubic-bezier(.22, .8, .24, 1), right .45s cubic-bezier(.22, .8, .24, 1); }
        /* Même bouton que la fiche, sans son animation d'entrée (qui le laisse invisible hors de la fiche). */
        #vd-back { opacity: 1; transform: none; transition: none; }
        .vd-head { min-width: 0; flex: 1; }
        .vd-head small { display: flex; align-items: center; gap: .5rem; font-size: .82rem; font-weight: 600; color: var(--text-2); }
        .vd-head small::before { content: ''; width: .6rem; height: .6rem; border-radius: 50%; background: var(--p); }
        .vd-head h1 { margin: .15rem 0 0; font-size: 1.6rem; line-height: 1.15; font-weight: 700; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .vd-player.playing .vd-top { opacity: 0; transform: translateY(-1rem); pointer-events: none; }

        /* Volet des chapitres. */
        .vd-chapters { position: absolute; top: 0; right: 0; bottom: 0; z-index: 4; width: var(--ch-w);
            background: rgba(14, 40, 65, .82); border-left: 1px solid rgba(255, 255, 255, .08);
            transition: transform .45s cubic-bezier(.22, .8, .24, 1); }
        .vd-stage.ch-off .vd-chapters { transform: translateX(100%); }
        .vd-stage.no-ch .vd-chapters { display: none; }
        .vd-ch-inner { height: 100%; display: flex; flex-direction: column; transition: opacity .3s; }
        .vd-stage.ch-off .vd-ch-inner { opacity: 0; }
        .vd-ch-inner h2 { flex: none; margin: 0; padding: 1.6rem 1.4rem .7rem; font-size: .8rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--text-2); }
        /* Poignée : languette collée au bord gauche du volet ; chevron vers la droite = fermer, vers la gauche = ouvrir. */
        /* En haut, juste sous le titre « Chapitres » du volet. */
        .vd-handle { position: absolute; left: -3.2rem; top: 3.6rem; width: 3.2rem; height: 5.6rem; border: 0; border-radius: 1.1rem 0 0 1.1rem;
            background: var(--p); color: var(--on-color); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .45rem; }
        .vd-handle svg { width: 1.5rem; height: 1.5rem; transition: transform .45s cubic-bezier(.22, .8, .24, 1); }
        .vd-stage.ch-off .vd-handle svg { transform: rotate(180deg); }
        /* Couleur du symptôme (même repère que le point du titre) ; plus sombre à l'appui. */
        .vd-handle:active { background: var(--pd, var(--p)); }
        .vd-ch-list { flex: 1; min-height: 0; overflow-y: auto; margin: 0; padding: 0 .7rem 1rem; list-style: none; display: flex; flex-direction: column; gap: .3rem; }
        .vd-ch { position: relative; width: 100%; display: flex; align-items: center; gap: .85rem; padding: .8rem .8rem; border: 0; border-radius: 1rem; background: transparent; color: var(--text); text-align: left; overflow: hidden; transition: background-color .2s; }
        .vd-ch:active { background: rgba(255, 255, 255, .08); }
        .vd-ch-num { flex: none; width: 2.2rem; height: 2.2rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 1.5px solid rgba(255, 255, 255, .22); color: var(--text-2); font-size: .85rem; font-weight: 700; font-variant-numeric: tabular-nums; }
        .vd-ch-txt { min-width: 0; display: flex; flex-direction: column; gap: .15rem; }
        .vd-ch-txt b { font-size: .98rem; font-weight: 600; line-height: 1.3; }
        .vd-ch-txt small { font-size: .8rem; color: var(--muted); font-variant-numeric: tabular-nums; }
        .vd-ch.on { background: var(--pl); }
        .vd-ch.on .vd-ch-num { background: var(--p); border-color: var(--p); color: var(--on-color); }
        .vd-ch.done .vd-ch-num { border-color: var(--p); color: var(--p); }
        .vd-ch-prog { position: absolute; left: .8rem; right: .8rem; bottom: .3rem; height: 3px; border-radius: 2px; background: rgba(255, 255, 255, .15); overflow: hidden; }
        .vd-ch:not(.on) .vd-ch-prog { display: none; }
        .vd-ch-prog i { display: block; height: 100%; width: 0; background: var(--p); }

        /* Gros bouton lecture au centre (pause). Le volet ouvert décale le centre vers la gauche. */
        .vd-big { position: absolute; left: 50%; top: 50%; z-index: 2; width: 6rem; height: 6rem; margin: -3rem 0 0 -3rem; padding: 0; border: 2px solid rgba(255, 255, 255, .9); border-radius: 50%;
            background: rgba(14, 40, 65, .62); color: #FFFFFF; display: flex; align-items: center; justify-content: center;
            transition: opacity .25s, transform .25s, left .45s cubic-bezier(.22, .8, .24, 1), background-color .2s; }
        .vd-big svg { width: 3rem; height: 3rem; }
        .vd-big:active { transform: scale(.94); background: rgba(14, 40, 65, .85); }
        .vd-player.playing > .vd-big, .vd-player.ended > .vd-big { opacity: 0; transform: scale(.8); pointer-events: none; }

        .vd-end { position: absolute; top: 0; left: 0; right: 0; bottom: 0; z-index: 2; transition: opacity .3s, right .45s cubic-bezier(.22, .8, .24, 1); display: flex; align-items: center; justify-content: center; background: rgba(14, 40, 65, .72); opacity: 0; pointer-events: none; transition: opacity .3s; }
        .vd-player.ended .vd-end { opacity: 1; pointer-events: auto; }
        /* « Revoir » : le bouton rond de lecture, centré dans le voile (qui s'arrête au volet). */
        .vd-end .vd-replay { position: static; margin: 0; opacity: 1; transform: none; }
        .vd-end .vd-replay svg { width: 2.6rem; height: 2.6rem; }


        /* Barre de commandes : seulement en pause. */
        .vd-bar { position: absolute; left: var(--edge); right: var(--edge); bottom: calc(1.4rem + env(safe-area-inset-bottom, 0px)); z-index: 3; display: flex; align-items: center; gap: .9rem; padding: .55rem; border-radius: 999px; background: rgba(14, 40, 65, .9);
            transition: opacity .3s, transform .3s, right .45s cubic-bezier(.22, .8, .24, 1); }
        /* Fin de vidéo : la barre reste (revenir en arrière, choisir un moment), avec « Revoir » au centre. */
        .vd-player.playing .vd-bar { opacity: 0; transform: translateY(.8rem); pointer-events: none; }
        /* Volet ouvert : en-tête, barre et bouton central laissent la place au volet. */
        .vd-stage:not(.ch-off):not(.no-ch) .vd-bar { right: calc(var(--ch-w) + 1.2rem); }
        .vd-stage:not(.ch-off):not(.no-ch) .vd-top { right: var(--ch-w); }
        .vd-stage:not(.ch-off):not(.no-ch) .vd-big { left: calc(50% - var(--ch-w) / 2); }
        /* Voile de fin : seulement sur la partie visible (pas sous le volet, qui garderait sinon un fond plus sombre). */
        .vd-stage:not(.ch-off):not(.no-ch) .vd-end { right: var(--ch-w); }
        .vd-btn { flex: none; width: 3rem; height: 3rem; border: 0; border-radius: 50%; background: transparent; color: var(--text); display: flex; align-items: center; justify-content: center; }
        .vd-btn:active { background: var(--raised); }
        .vd-btn svg { width: 1.5rem; height: 1.5rem; }
        .vd-time { flex: none; min-width: 2.8rem; font-size: .88rem; font-weight: 600; color: var(--text-2); font-variant-numeric: tabular-nums; text-align: center; }
        .vd-track { position: relative; flex: 1; height: 2.6rem; touch-action: none; }
        .vd-rail { position: absolute; left: 0; right: 0; top: 50%; height: .4rem; margin-top: -.2rem; border-radius: 999px; background: rgba(255, 255, 255, .22); overflow: hidden; }
        .vd-fill { height: 100%; width: 0; background: var(--p); }
        .vd-ticks i { position: absolute; top: 50%; width: 3px; height: .4rem; margin: -.2rem 0 0 -1.5px; background: rgba(14, 40, 65, .95); }
        .vd-knob { position: absolute; top: 50%; left: 0; width: 1.2rem; height: 1.2rem; margin: -.6rem 0 0 -.6rem; border-radius: 50%; background: #FFFFFF; box-shadow: 0 .1rem .4rem rgba(0, 0, 0, .4); transition: transform .15s; }
        .vd-track.drag .vd-knob { transform: scale(1.3); }
        /* Volume : bouton son + glissière courte. Sans réglage possible (vidéo sans CORS sur iPad), le bouton seul. */
        .vd-vol { flex: none; display: flex; align-items: center; gap: .2rem; }
        /* Marges symétriques : le bouton lecture (à gauche) et le bout de la glissière (à droite) sont à ~1.3rem du bord. */
        .vd-vol-track { position: relative; width: 7.5rem; height: 2.6rem; margin: 0 1.3rem 0 .35rem; touch-action: none; }
        .vd-vol.fixed .vd-btn { margin-right: 0; }
        .vd-vol.fixed .vd-vol-track { display: none; }
        .vd-vol-rail { position: absolute; left: 0; right: 0; top: 50%; height: .35rem; margin-top: -.175rem; border-radius: 999px; background: rgba(255, 255, 255, .22); overflow: hidden; }
        .vd-vol-fill { height: 100%; width: 100%; background: #FFFFFF; }
        .vd-vol-knob { position: absolute; top: 50%; left: 100%; width: 1.1rem; height: 1.1rem; margin: -.55rem 0 0 -.55rem; border-radius: 50%; background: #FFFFFF; box-shadow: 0 .1rem .4rem rgba(0, 0, 0, .4); transition: transform .15s; }
        .vd-vol-track.drag .vd-vol-knob { transform: scale(1.3); }

        /* Entrée (classe .open, posée quand la découpe commence à grandir) : en-tête, bouton lecture, barre, poignée
           arrivent l'un après l'autre. Animations en « backwards » seulement : une fois jouées, elles ne bloquent pas
           les états lecture / pause (qui montrent ou cachent ces éléments par transition). */
        #view-video.open .vd-top { animation: vd-in-down .5s cubic-bezier(.22, .8, .24, 1) .3s backwards; }
        #view-video.open .vd-player > .vd-big { animation: vd-in-pop .5s cubic-bezier(.34, 1.4, .5, 1) .38s backwards; }
        #view-video.open .vd-bar { animation: vd-in-up .5s cubic-bezier(.22, .8, .24, 1) .44s backwards; }
        #view-video.open .vd-handle { animation: vd-in-left .5s cubic-bezier(.22, .8, .24, 1) .52s backwards; }
        @keyframes vd-in-down { from { opacity: 0; transform: translateY(-1.2rem); } }
        @keyframes vd-in-up { from { opacity: 0; transform: translateY(1.2rem); } }
        @keyframes vd-in-pop { from { opacity: 0; transform: scale(.6); } }
        @keyframes vd-in-left { from { opacity: 0; transform: translateX(2.5rem); } }
        /* Sortie : tout ce qui est posé sur la vidéo s'efface vite, avant que l'écran se referme. */
        #view-video.closing .vd-top, #view-video.closing .vd-bar, #view-video.closing .vd-big,
        #view-video.closing .vd-chapters, #view-video.closing .vd-end { opacity: 0 !important; transition: opacity .18s ease !important; pointer-events: none; }
        @media (prefers-reduced-motion: reduce) {
            .vd-player, .vd-chapters, .vd-top, .vd-bar, .vd-big, .vd-handle svg { transition: none !important; }
            #view-video.open .vd-top, #view-video.open .vd-player > .vd-big, #view-video.open .vd-bar, #view-video.open .vd-handle { animation: none; }
        }

        #view-symptom { flex-direction: column; background: var(--bg); }
        .sy-top { flex: none; display: flex; align-items: center; gap: 1.25rem; padding: 1.4rem var(--edge) .4rem; }
        .sy-back {
            flex: none; display: inline-flex; align-items: center; gap: .5rem; min-height: 3.25rem; padding: 0 1.2rem 0 .9rem;
            border: 1px solid var(--line); border-radius: 999px; background: var(--card); color: var(--text); font-size: .95rem; font-weight: 600;
        }
        .sy-back:active { background: var(--raised); }
        .sy-back svg { width: 1.3rem; height: 1.3rem; }
        .sy-head { min-width: 0; }
        .sy-head h1 { margin: 0; font-size: 1.7rem; line-height: 1.15; font-weight: 700; color: var(--text); }
        /* Repère de couleur du symptôme devant le titre (le titre reste blanc). */
        .sy-head h1::before { content: ''; display: inline-block; width: .7rem; height: .7rem; margin: 0 .65rem .18rem 0; border-radius: 50%; background: var(--p); vertical-align: middle; }
        .sy-head p { margin: .15rem 0 0; font-size: .9rem; color: var(--text-2); }

        /* Les quatre rubriques en grille 2 × 2, au centre de l'écran. */
        .sy-stage { flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; padding: 0 var(--edge); }
        .sy-grid { display: grid; grid-template-columns: repeat(2, 30rem); grid-auto-rows: 13.5rem; gap: 1.5rem; }
        .sy-cat {
            display: flex; align-items: stretch; gap: 1.25rem; padding: 1rem;
            border: 1px solid var(--line); border-radius: 1.6rem; background: var(--card); text-align: left; color: var(--text);
        }

        /* --- Entrée de la fiche : chaque élément arrive à son tour, rien n'apparaît d'un bloc. ---
           Délais : retour (0 s) → titre (.12 s) → sous-titre (.22 s) → rubriques (.35 s, puis +.12 s chacune) ;
           dans une rubrique, l'illustration puis le texte suivent la carte. */
        .sy-back, .sy-head h1, .sy-head p, .sy-cat, .sy-illo > *, .sy-txt {
            opacity: 0;
            transition: opacity .55s ease, transform .75s cubic-bezier(.22, .8, .24, 1);
        }
        .sy-back { transform: translateX(-1.5rem); }
        .sy-head h1, .sy-head p { transform: translateY(.6rem); }
        .sy-cat { transform: translateY(2.25rem) scale(.95); }
        .sy-illo > * { transform: scale(.88); transform-origin: 50% 100%; }
        .sy-txt { transform: translateX(-.6rem); }

        #view-symptom.open .sy-back, #view-symptom.open .sy-head h1, #view-symptom.open .sy-head p,
        #view-symptom.open .sy-cat, #view-symptom.open .sy-illo > *, #view-symptom.open .sy-txt { opacity: 1; transform: none; }
        #view-symptom.open .sy-head h1 { transition-delay: .12s; }
        #view-symptom.open .sy-head p { transition-delay: .22s; }
        #view-symptom.open .sy-cat { --d: .35s; transition-delay: var(--d); }
        #view-symptom.open .sy-cat:nth-child(2) { --d: .47s; }
        #view-symptom.open .sy-cat:nth-child(3) { --d: .59s; }
        #view-symptom.open .sy-cat:nth-child(4) { --d: .71s; }
        #view-symptom.open .sy-illo > * { transition-delay: calc(var(--d) + .18s); }
        #view-symptom.open .sy-txt { transition-delay: calc(var(--d) + .28s); }
        #view-symptom.open .sy-cat:active { transform: scale(.97); transition-delay: 0s; transition-duration: .12s; }

        /* Sortie : le contenu de la fiche s'efface vite (le fond reste : la carte va s'en détacher). */
        #view-symptom.leaving .sy-top, #view-symptom.leaving .sy-stage { opacity: 0; transition: opacity .25s ease; }
        #view-symptom.leaving-all { opacity: 0; transition: opacity .28s ease; }
        .view.enter { animation: view-in .45s ease both; }
        @keyframes view-in { from { opacity: 0; } to { opacity: 1; } }

        /* Retour à l'accueil : le fond de la fiche se replie en carte (#sy-zoom.back), puis le reste de l'accueil revient. */
        #sy-zoom.back .art-media { transition: opacity .7s ease .3s; }
        #view-home.returning .topbar { animation: drop-in .6s cubic-bezier(.22, .8, .24, 1) .45s both; }
        #view-home.returning .tile:not(.back-target) { animation: view-in .7s ease .65s both; }
        @keyframes drop-in { from { opacity: 0; transform: translateY(-1rem); } to { opacity: 1; transform: none; } }

        /* Passage accueil → fiche : la carte grandit jusqu'à couvrir l'écran en prenant la couleur claire de la fiche. */
        #sy-zoom {
            position: fixed; z-index: 20; border-radius: 2rem; overflow: hidden; transform-origin: center center;
            transition: transform 1.1s cubic-bezier(.4, 0, .2, 1), border-radius 1.1s ease, background-color 1.1s ease;
        }
        #sy-zoom .art-media { transition: opacity .8s ease; transform: none; }
        #sy-zoom.go .art-media { opacity: 0; }

        /* Emplacement d'image de la rubrique : illustration par défaut, photo du CMS plus tard. */
        .sy-illo { flex: none; width: 12.5rem; border-radius: 1.1rem; background: var(--pl); overflow: hidden; display: flex; align-items: flex-end; justify-content: center; }
        .sy-illo svg { width: 100%; height: 100%; display: block; }
        .sy-illo img { width: 100%; height: 100%; object-fit: cover; }
        .sy-txt { display: flex; flex-direction: column; justify-content: center; gap: .35rem; min-width: 0; padding-right: .4rem; }
        .sy-txt b { font-size: 1.25rem; line-height: 1.2; font-weight: 600; color: var(--text); }
        .sy-txt span { font-size: .9rem; line-height: 1.4; color: var(--text-2); }


        /* Illustrations : aplats sans contour ; les couleurs du symptôme passent par les variables. */
        .i-p { fill: var(--p); } .i-pd { fill: var(--pd); } .i-pl { fill: var(--pl); } .i-pm { fill: var(--pm); }
        .i-skin { fill: #F3C29C; } .i-hair { fill: #3A2B2B; } .i-pants { fill: #5A6FA6; } .i-shoe { fill: #3B4A78; }
        .i-sole { fill: #FFFFFF; } .i-eye { fill: #1F2747; } .i-cheek { fill: #F59AA8; } .i-white { fill: #FFFFFF; }
        .i-shadow { fill: rgba(0, 0, 0, .2); } .i-sun { fill: #F7C948; } .i-leaf { fill: #5DBB7A; } .i-leafd { fill: #3E9A5C; }
        .i-g1 { fill: #5DBB7A; } .i-g2 { fill: #B8D45A; } .i-g3 { fill: #F2C94C; } .i-g4 { fill: #F29B4C; } .i-g5 { fill: #E5615C; }
        .s-skin { stroke: #F3C29C; } .s-pants { stroke: #5A6FA6; } .s-pd { stroke: var(--pd); } .s-leaf { stroke: #3E9A5C; }
        .sy-illo svg [class^="s-"] { fill: none; stroke-linecap: round; stroke-linejoin: round; }

        @media (prefers-reduced-motion: reduce) {
            #sy-zoom, #sy-zoom .art-media, .sy-cat, .sy-back, .sy-head h1, .sy-head p, .sy-illo > *, .sy-txt,
            #view-symptom.leaving .sy-top, #view-symptom.leaving .sy-stage, #view-symptom.leaving-all {
                transition-duration: .01s !important; transition-delay: 0s !important;
            }
            .view.enter, #view-home.returning .topbar, #view-home.returning .tile { animation: none; }
        }

        /* ===================== MODE PHARMACIEN ===================== */
        #private-target { cursor: default; }
@include('pharma.pro.styles')

        /* --- Fenêtre de scan du QR pharmacien --- */
        .dialog.scan { max-width: 38rem; padding: 1.5rem; }
        .scan-head { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.1rem; }
        .scan-badge { flex: none; display: flex; align-items: center; justify-content: center; width: 3rem; height: 3rem; border-radius: .9rem; background: var(--accent-tint); color: var(--accent); }
        .scan-badge svg { width: 1.6rem; height: 1.6rem; }
        .scan-title { flex: 1; min-width: 0; }
        .dialog .scan-title h3 { margin: 0; font-size: 1.4rem; line-height: 1.2; }
        .dialog .scan-title p { margin: .15rem 0 0; font-size: .95rem; line-height: 1.4; }
        .scan-head .dlg-x { flex: none; display: flex; align-items: center; justify-content: center; width: 3rem; height: 3rem; border: 0; border-radius: 50%; background: var(--line); color: var(--text); }
        .scan-head .dlg-x svg { width: 1.3rem; height: 1.3rem; }
        .scan-head .dlg-x:active { background: #36587C; }
        .scan-view { position: relative; width: 100%; aspect-ratio: 4 / 3; border-radius: 1.25rem; overflow: hidden; background: #07182A; }
        /* Aperçu en miroir : le pharmacien se voit comme dans une glace, le geste est naturel. */
        .scan-view video { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); }
        /* Cadre de visée : quatre coins blancs, l'extérieur assombri. */
        .scan-frame { position: absolute; left: 50%; top: 47%; width: 52%; aspect-ratio: 1; transform: translate(-50%, -50%); border-radius: 1.4rem; box-shadow: 0 0 0 100vmax rgba(14, 22, 48, .45); }
        .scan-frame i { position: absolute; width: 22%; height: 22%; border: 0 solid #fff; }
        .scan-frame i:nth-child(1) { left: 0; top: 0; border-width: 4px 0 0 4px; border-top-left-radius: 1.4rem; }
        .scan-frame i:nth-child(2) { right: 0; top: 0; border-width: 4px 4px 0 0; border-top-right-radius: 1.4rem; }
        .scan-frame i:nth-child(3) { left: 0; bottom: 0; border-width: 0 0 4px 4px; border-bottom-left-radius: 1.4rem; }
        .scan-frame i:nth-child(4) { right: 0; bottom: 0; border-width: 0 4px 4px 0; border-bottom-right-radius: 1.4rem; }
        .scan-frame::after { content: ''; position: absolute; left: 8%; right: 8%; top: 10%; height: 2px; background: linear-gradient(90deg, transparent, #5EE0A1, transparent); animation: scanline 2.2s ease-in-out infinite; }
        @keyframes scanline { 0%, 100% { top: 10%; } 50% { top: 88%; } }
        .scan-msg { position: absolute; left: 50%; bottom: .9rem; transform: translateX(-50%); max-width: calc(100% - 2rem); padding: .45rem 1rem; border-radius: 999px; background: rgba(14, 22, 48, .72); color: #fff; font-size: .9rem; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .scan-msg:empty { display: none; }
        .dialog.scan .error { margin: .8rem 0 0; min-height: 0; }
        .dialog.scan .error:empty { display: none; }
        .scan-actions { display: flex; margin-top: 1rem; }
        .scan-actions .btn { flex: 1; }
        .btn-dev { background: var(--accent-tint); color: var(--accent); border: 2px dashed var(--accent); }

        /* --- Compte à rebours avant retour au mode public --- */
        /* Compte à rebours de fin du mode Pro. */
        .cd-dlg { max-width: 36rem; padding: 2.2rem 2.2rem 2rem; text-align: center; }
        .cd-dlg h3 { margin: 1.4rem 0 .5rem; font-size: 1.5rem; }
        .cd-dlg p { margin: 0 auto; max-width: 24rem; color: var(--text-2); line-height: 1.5; }
        .cd-dlg p b { color: var(--text); font-weight: 600; }
        .cd-ring { position: relative; width: 10rem; height: 10rem; margin: 0 auto; }
        .cd-ring svg { width: 100%; height: 100%; transform: rotate(-90deg); }
        .cd-track { fill: none; stroke: var(--line); stroke-width: 6; }
        .cd-bar { fill: none; stroke: var(--brand); stroke-width: 6; stroke-linecap: round; stroke-dasharray: 339.3; stroke-dashoffset: 0; transition: stroke .4s; }
        .cd-ring.run .cd-bar { animation: cd-drain var(--cd-dur, 10s) linear forwards; }
        @keyframes cd-drain { to { stroke-dashoffset: 339.3; } }
        .cd-center { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .count-num { font-size: 3.4rem; font-weight: 800; line-height: 1; color: var(--text); font-variant-numeric: tabular-nums; }
        .count-num.tick { animation: cd-tick .45s cubic-bezier(.22, .8, .24, 1); }
        @keyframes cd-tick { from { transform: scale(1.25); opacity: .4; } to { transform: none; opacity: 1; } }
        .cd-center small { margin-top: .3rem; font-size: .8rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); }
        .cd-ring.urgent .cd-bar { stroke: var(--danger); }
        .cd-ring.urgent .count-num { color: var(--danger); }
        .cd-actions { display: flex; gap: .8rem; margin-top: 1.8rem; }
        .cd-actions .btn { flex: 1; min-height: 3.6rem; white-space: nowrap; }
        .cd-actions .btn-primary { flex: 1.4; }
        @media (prefers-reduced-motion: reduce) { .cd-ring.run .cd-bar, .count-num.tick { animation: none; } }

        /* ===================== ÉCONOMISEUR ===================== */
        #screensaver { position: fixed; inset: 0; z-index: 90; background: #000; opacity: 0; transition: opacity 1.2s ease; }
        #screensaver.on { opacity: 1; }
        #screensaver video { position: absolute; top: 0; left: 0; width: 100%; height: calc(100% + var(--sat) + env(safe-area-inset-bottom, 0px)); object-fit: cover; }
        #screensaver .ss-hint {
            position: absolute; left: 50%; bottom: 2.5rem; transform: translateX(-50%);
            padding: .7rem 1.4rem; border-radius: 999px; background: rgba(0, 0, 0, .6);
            color: #fff; font-size: 1rem; font-weight: 500; animation: breathe 3s ease-in-out infinite;
        }
        @keyframes breathe { 0%, 100% { opacity: .55; } 50% { opacity: 1; } }

        #press-ring { position: fixed; z-index: 45; width: 5rem; height: 5rem; margin: -2.5rem 0 0 -2.5rem; pointer-events: none; }
        #press-ring circle { fill: none; stroke: var(--accent); stroke-width: 4; stroke-linecap: round; transform: rotate(-90deg); transform-origin: center; }

        #rotate {
            position: fixed; inset: 0; z-index: 100; display: none;
            flex-direction: column; align-items: center; justify-content: center; gap: 1.5rem;
            background: var(--bg); color: var(--text); text-align: center; font-size: 1.6rem; font-weight: 600;
        }
        #rotate svg { width: 5rem; height: 5rem; }
        @media (orientation: portrait) {
            html { font-size: clamp(12px, 2.4vw, 20px); }
            #rotate { display: flex; }
        }
    </style>
</head>
<body>

{{-- ===================== ÉCRAN VIERGE : à rattacher par un membre habilité ===================== --}}
<section class="view" id="view-lock">
    <div class="lock-brand">
        <div class="lock-copy">
            <img class="lock-logo" src="{{ $appLogoDark }}" alt="" draggable="false">
            <h1>Cet écran n'est pas encore configuré</h1>
            <p>Un membre de l'équipe disposant du droit de déverrouillage le rattache à votre pharmacie depuis l'application OrthoMaster.</p>
        </div>
        <div class="lock-foot">
            <div class="powered">
                Proposé par
                <img src="{{ $appLogoWhite }}" alt="" draggable="false">
                <b>OrthoMaster <em>Pharma</em></b>
            </div>
        </div>
    </div>

    {{-- Aucune saisie sur l'écran : le code est scanné ou saisi depuis l'application OrthoMaster. --}}
    <div class="lock-panel">
        <div class="card">
            <h2>Rattacher cet écran</h2>
            <p class="lead">Dans l'application OrthoMaster, ouvrez <b>Pharma › Rattacher un écran</b>, puis scannez ce QR ou saisissez le code.</p>
            <div class="claim-qr" id="claim-qr"><span class="wait">Chargement…</span></div>
            <div class="claim-code" id="claim-code">······</div>
            <div class="claim-meta">Nouveau code toutes les 10 minutes</div>
            <div class="claim-bar"><i id="claim-bar"></i></div>
        </div>
    </div>
</section>

{{-- ===================== ACCUEIL : premier écran après le rattachement ===================== --}}
<section class="view" id="view-home">
    <header class="topbar">
        {{-- Appui long : caméra pour la carte QR pharmacien (mode Pro). --}}
        <div class="kiosk-id" id="private-target">
            <div class="kiosk-logo" id="home-kiosk-logo" data-logo-h="2.75"></div>
            <div style="min-width: 0">
                <div class="name" id="home-kiosk-name"></div>
            </div>
        </div>
    </header>

    <main class="home-main">
        {{-- Les six symptômes d'un coup d'œil : le premier en grand, les autres autour. --}}
        <div class="mosaic" id="mosaic"></div>
    </main>
</section>

{{-- ===================== MODE PRO (pharmacien) : accueil Pro, Que choisir ?, Trouver un produit ===================== --}}
@include('pharma.pro.markup')

{{-- ===================== FICHE SYMPTÔME : quatre rubriques au centre, fond à la couleur du symptôme ===================== --}}
<section class="view" id="view-symptom">
    <header class="sy-top">
        <button type="button" class="sy-back" id="sy-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
            Retour
        </button>
        <div class="sy-head">
            <h1 id="sy-title"></h1>
            <p id="sy-sub"></p>
        </div>
    </header>
    <main class="sy-stage">
        <div class="sy-grid">
            <button type="button" class="sy-cat" data-cat="eval"></button>
            <button type="button" class="sy-cat" data-cat="solutions"></button>
            <button type="button" class="sy-cat" data-cat="what"></button>
            <button type="button" class="sy-cat" data-cat="daily"></button>
        </div>
    </main>
</section>

{{-- ===================== LISTE DES VIDÉOS D'UNE RUBRIQUE : trois vignettes par ligne (titre + durée) ===================== --}}
<section class="view sub-view" id="view-vlist">
    <header class="sy-top">
        <button type="button" class="sy-back" id="vl-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
            Retour
        </button>
        <div class="sy-head">
            <h1 id="vl-title"></h1>
            <p id="vl-sub"></p>
        </div>
    </header>
    <main class="vl-scroll" id="vl-scroll"></main>
</section>

{{-- ===================== QUESTIONS-RÉPONSES D'UNE RUBRIQUE : questions à gauche, réponse à droite ===================== --}}
<section class="view sub-view" id="view-faq">
    <header class="sy-top">
        <button type="button" class="sy-back" id="fq-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
            Retour
        </button>
        <div class="sy-head">
            <h1 id="fq-title"></h1>
            <p id="fq-sub"></p>
        </div>
    </header>
    <main class="fq-stage">
        <nav class="fq-list" id="fq-list" aria-label="Questions"></nav>
        <div class="fq-main">
            <article class="fq-card sv-item" id="fq-card" aria-live="polite">
                <button type="button" class="vl-more fq-more" id="fq-more" aria-label="Voir la suite">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M6 13l6 6 6-6"/></svg>
                </button>
            </article>
        </div>
    </main>
</section>

{{-- ===================== « J'ÉVALUE » : bilan personnel et quiz ===================== --}}
<section class="view sub-view" id="view-ehub">
    <header class="sy-top">
        <button type="button" class="sy-back" id="ev-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
            Retour
        </button>
        <div class="sy-head">
            <h1 id="ev-title"></h1>
            <p id="ev-sub"></p>
        </div>
    </header>
    <main class="ev-stage">
        <div class="ev-grid" id="ev-grid"></div>
    </main>
</section>

{{-- ===================== QUIZ : une question, quatre réponses, correction et explication ===================== --}}
<section class="view sub-view" id="view-quiz">
    <header class="sy-top">
        <button type="button" class="sy-back" id="qz-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
            Retour
        </button>
        <div class="sy-head">
            <h1 id="qz-title"></h1>
            <p id="qz-sub"></p>
        </div>
        <div class="qz-prog sv-item" id="qz-prog">
            <span class="qz-count" id="qz-count"></span>
            <div class="qz-pips" id="qz-pips"></div>
        </div>
    </header>
    <main class="qz-stage" id="qz-stage">
        <div class="qz-inner" id="qz-inner"></div>
    </main>
</section>

{{-- ===================== BILAN PERSONNEL : une question par écran, récapitulatif et points à signaler ===================== --}}
<section class="view sub-view" id="view-bilan">
    <header class="sy-top">
        <button type="button" class="sy-back" id="bl-back">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
            Retour
        </button>
        <div class="sy-head">
            <h1 id="bl-title"></h1>
            <p id="bl-sub"></p>
        </div>
        <div class="qz-prog sv-item" id="bl-prog">
            <span class="qz-count" id="bl-count"></span>
            <div class="qz-pips" id="bl-pips"></div>
        </div>
    </header>
    <main class="qz-stage" id="bl-stage">
        <div class="qz-inner" id="bl-inner"></div>
    </main>
</section>

{{-- ===================== VIDÉO D'UNE RUBRIQUE : plein écran ; en-tête et commandes en pause ; chapitres en volet à droite ===================== --}}
<section class="view" id="view-video">
    <main class="vd-stage" id="vd-stage">
        <div class="vd-player" id="vd-player">
            <video id="vd-video" playsinline preload="auto" disablepictureinpicture disableremoteplayback controlslist="nodownload nofullscreen noremoteplayback"></video>
            <header class="vd-top">
                <button type="button" class="sy-back" id="vd-back">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>
                    Retour
                </button>
                <div class="vd-head">
                    <small id="vd-kicker"></small>
                    <h1 id="vd-title"></h1>
                </div>
            </header>
            <button type="button" class="vd-big" id="vd-big" aria-label="Lecture">
                {{-- Triangle centré à l'œil (son centre de gravité, pas sa boîte, est au milieu du cercle). --}}
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9.5 7.2v9.6a.8.8 0 0 0 1.22.68l7.68-4.8a.8.8 0 0 0 0-1.36L10.72 6.52A.8.8 0 0 0 9.5 7.2z"/></svg>
            </button>
            <div class="vd-end" id="vd-end">
                {{-- Même bouton rond que la lecture, icône « revoir » seule. --}}
                <button type="button" class="vd-big vd-replay" id="vd-replay" aria-label="Revoir">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12a7.5 7.5 0 1 0 2.2-5.3"/><path d="M4.5 4.5v4h4"/></svg>
                </button>
            </div>
            <div class="vd-bar" id="vd-bar">
                <button type="button" class="vd-btn" id="vd-play" aria-label="Lecture / pause"></button>
                <span class="vd-time" id="vd-cur">0:00</span>
                <div class="vd-track" id="vd-track">
                    <div class="vd-rail"><div class="vd-fill" id="vd-fill"></div></div>
                    <div class="vd-ticks" id="vd-ticks"></div>
                    <div class="vd-knob" id="vd-knob"></div>
                </div>
                <span class="vd-time" id="vd-dur">0:00</span>
                {{-- Son : couper / remettre, et niveau (glisser) — pour ne pas avoir à toucher aux boutons de l'iPad. --}}
                <div class="vd-vol" id="vd-vol">
                    <button type="button" class="vd-btn" id="vd-mute" aria-label="Son"></button>
                    <div class="vd-vol-track" id="vd-vol-track" role="slider" aria-label="Volume" aria-valuemin="0" aria-valuemax="100">
                        <div class="vd-vol-rail"><div class="vd-vol-fill" id="vd-vol-fill"></div></div>
                        <div class="vd-vol-knob" id="vd-vol-knob"></div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Volet des chapitres : posé sur la vidéo, poignée sur son bord gauche (reste visible volet fermé). --}}
        <aside class="vd-chapters" id="vd-chapters">
            <button type="button" class="vd-handle" id="vd-ch-toggle" aria-pressed="true" aria-controls="vd-chapters" aria-label="Chapitres">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
            </button>
            <div class="vd-ch-inner">
                <h2>Chapitres</h2>
                <ol class="vd-ch-list" id="vd-ch-list"></ol>
            </div>
        </aside>
    </main>
</section>

{{-- Pied de page commun à l'accueil, à la fiche et au mode Pro. --}}
<footer id="app-foot">
    <span></span>
    <div class="powered">
        {{-- Numéro de version de la page (augmente à chaque mise à jour des écrans). --}}
        <span class="app-ver" title="{{ $version }}">{{ $versionLabel }}</span>
        Proposé par
        <img src="{{ $appLogoWhite }}" alt="" draggable="false">
        <b>OrthoMaster <em>Pharma</em></b>
    </div>
</footer>

{{-- ===================== SUPERPOSITIONS ===================== --}}
<div id="offline" hidden>Hors ligne</div>

<div class="backdrop" id="dlg-info" hidden>
    <div class="dialog">
        <h3 id="info-title"></h3>
        <p id="info-text"></p>
        <button type="button" class="btn btn-primary btn-block" data-close>Fermer</button>
    </div>
</div>

{{-- Bilan personnel : récapitulatif des réponses, à la demande. --}}
<div class="backdrop" id="dlg-bl-ans" hidden>
    <div class="dialog bl-ans">
        <h3>Vos réponses</h3>
        <div class="bl-ans-list" id="bl-ans-list"></div>
        <button type="button" class="btn btn-primary btn-block" data-close>Fermer</button>
    </div>
</div>

<div class="backdrop" id="dlg-scan" hidden>
    <div class="dialog scan">
        <div class="scan-head">
            <span class="scan-badge" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8V5.5A1.5 1.5 0 0 1 5.5 4H8M16 4h2.5A1.5 1.5 0 0 1 20 5.5V8M20 16v2.5a1.5 1.5 0 0 1-1.5 1.5H16M8 20H5.5A1.5 1.5 0 0 1 4 18.5V16"/><rect x="8" y="8" width="3" height="3" rx=".5"/><rect x="13" y="8" width="3" height="3" rx=".5"/><rect x="8" y="13" width="3" height="3" rx=".5"/><path d="M13 13h3v3"/></svg></span>
            <div class="scan-title">
                <h3>Mode Pro</h3>
                <p>Présentez votre carte QR pharmacien devant la caméra.</p>
            </div>
            <button type="button" class="dlg-x" data-close aria-label="Fermer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
        </div>
        <div class="scan-view">
            <video id="scan-video" playsinline muted autoplay></video>
            <div class="scan-frame"><i></i><i></i><i></i><i></i></div>
            <div class="scan-msg" id="scan-msg"></div>
        </div>
        <p class="error" id="scan-error"></p>
        @if ($devMode)
            <div class="scan-actions">
                <button type="button" class="btn btn-dev" id="scan-dev">Passer sans scanner (local)</button>
            </div>
        @endif
    </div>
</div>

<div class="backdrop" id="dlg-countdown" hidden>
    {{-- Fin du mode Pro : anneau qui se vide en continu autour des secondes restantes ; rouge sur les 3 dernières. --}}
    <div class="dialog cd-dlg">
        <div class="cd-ring" id="cd-ring">
            <svg viewBox="0 0 120 120" aria-hidden="true">
                <circle class="cd-track" cx="60" cy="60" r="54"/>
                <circle class="cd-bar" id="cd-bar" cx="60" cy="60" r="54"/>
            </svg>
            <div class="cd-center">
                <span class="count-num" id="count-num">10</span>
                <small>secondes</small>
            </div>
        </div>
        <h3>Toujours là ?</h3>
        <p>Sans action de votre part, l'écran repasse en <b>mode client</b> et la session Pro se ferme.</p>
        <div class="cd-actions">
            <button type="button" class="btn btn-ghost" id="count-quit">Quitter maintenant</button>
            <button type="button" class="btn btn-primary" id="count-stay">Rester en mode Pro</button>
        </div>
    </div>
</div>

<div id="screensaver" hidden>
    <video id="ss-video" muted loop playsinline preload="auto"></video>
    <div class="ss-hint">Touchez l'écran pour découvrir nos conseils</div>
</div>

<svg id="press-ring" viewBox="0 0 80 80" hidden><circle cx="40" cy="40" r="34" id="press-arc"/></svg>

<div id="rotate">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="11" rx="2"/><path d="M16 3h2a3 3 0 0 1 3 3"/><path d="m19 1 2 2-2 2"/></svg>
    Tournez l'écran
</div>

{{-- Générateur de QR déjà utilisé par les écrans congrès ; lecteur de QR pour la carte pharmacien. --}}
{{-- ?v= : une nouvelle version de la page charge toujours les nouveaux fichiers, jamais une copie en cache. --}}
<script src="{{ \App\Http\Controllers\PharmaScreenController::asset('js/congres/qrcode.js') }}"></script>
<script src="{{ \App\Http\Controllers\PharmaScreenController::asset('js/pharma/jsQR.js') }}"></script>
<script>
(function () {
    'use strict';

    // Mode application (iPad, écran d'accueil) : hauteur réelle de l'écran pour les calques vidéo plein écran.
    // screen.width/height sont fixes (portrait) sur iOS : on prend la plus petite en paysage, la plus grande en portrait.
    if (window.navigator.standalone === true || (window.matchMedia && matchMedia('(display-mode: standalone)').matches)) {
        const root = document.documentElement;
        root.classList.add('standalone');
        const fitApp = () => {
            const a = screen.width, b = screen.height;
            const full = innerWidth > innerHeight ? Math.min(a, b) : Math.max(a, b);
            root.style.setProperty('--app-h', Math.max(full, innerHeight) + 'px');
        };
        fitApp();
        addEventListener('resize', fitApp);
        addEventListener('orientationchange', () => setTimeout(fitApp, 300));
    }

    const API = '/api/pharma';
    const BASE = @json($base);
    // Logo dans la grille des cartes (visuel provisoire) : version blanche.
    const APP_LOGO = @json($appLogoWhite);
    const STORE_KEY = 'pharma.device';
    // Version de cette page ; le serveur donne la sienne à chaque signe de vie (voir « Mise à jour »).
    const PAGE_VERSION = @json($version);
    const HEARTBEAT_MS = 60 * 1000;
    const KEY_PREFIX = @json($keyPrefix);
    const STORAGE_URL = @json($storageUrl);
    const DEFAULT_SETTINGS = { screensaver_url: null, screensaver_minutes: 3, home_return_minutes: 3 };
    /* Mode Pro : sans contact pendant 5 min, compte à rebours de 10 s puis retour au mode client. */
    const PRIVATE_IDLE_MS = 5 * 60 * 1000;
    const PRIVATE_COUNTDOWN_S = 10;
    const PRIVATE_PRESS_MS = 1000;

    /*
     * Symptômes de l'accueil, dans l'ordre d'affichage : le premier est la grande carte de gauche.
     * media : liste d'images ou de GIF (URL). Une seule : affichée telle quelle (un GIF s'anime) ;
     * plusieurs : elles se relaient en fondu. Vide : aplat de la couleur c1 avec la marque Pharma,
     * en attendant les visuels du CMS.
     * sub : sous-titre de la fiche (pas des cartes). evaluate / solutions (+ …Sub) : titres des deux premières rubriques.
     */
    const SYMPTOMS = [
        {
            title: 'Mal de dos', sub: 'Lombalgie, sciatique, tour de reins', c1: '#FACB2F', media: [],
            evaluate: 'J\'évalue mon mal de dos', evaluateSub: 'Où, depuis quand, dans quels mouvements',
            solutions: 'Les solutions du mal de dos', solutionsSub: 'Ceintures lombaires et bonnes postures',
        },
        {
            title: 'Tendinites', sub: 'Coude, épaule, poignet, tendon d\'Achille', c1: '#25C2C4', media: [],
            evaluate: 'J\'évalue ma tendinite', evaluateSub: 'Quelle articulation, quels gestes réveillent la douleur',
            solutions: 'Les solutions des tendinites', solutionsSub: 'Bracelets, attelles et bandes de maintien',
        },
        {
            title: 'Arthrose', sub: 'Genou, hanche, mains : bouger plus facilement', c1: '#73CF4B', media: [],
            evaluate: 'J\'évalue mon arthrose', evaluateSub: 'Raideur, douleur, gêne au quotidien',
            solutions: 'Les solutions de l\'arthrose', solutionsSub: 'Genouillères, orthèses de main et aides au quotidien',
        },
        {
            title: 'Hallux valgus', sub: 'Oignon du pied : soulager et protéger', c1: '#C372DB', media: [],
            evaluate: 'J\'évalue mon hallux valgus', evaluateSub: 'Douleur, frottement, gêne dans la chaussure',
            solutions: 'Les solutions de l\'hallux valgus', solutionsSub: 'Orthèses d\'orteil, protections et chaussage',
        },
        {
            title: 'Entorse', sub: 'Cheville, genou, poignet', c1: '#FB8D40', media: [],
            evaluate: 'J\'évalue mon entorse', evaluateSub: 'Gonflement, appui, circonstances de la blessure',
            solutions: 'Les solutions des entorses', solutionsSub: 'Chevillères, attelles et strapping',
        },
        {
            title: 'Retour veineux', sub: 'Jambes lourdes, chevilles gonflées, longs trajets', c1: '#36B6FF', media: [],
            evaluate: 'J\'évalue mon retour veineux', evaluateSub: 'Jambes lourdes, gonflement, varices',
            solutions: 'Les solutions du retour veineux', solutionsSub: 'Bas, chaussettes et collants de contention',
        },
    ];

    // TEMPORAIRE — démo de « Mal de dos › C'est quoi ? » : une liste de vidéos (toutes la même vidéo de test
    // de 30 s sur S3 ; titres et durées inventés). À retirer quand le contenu des rubriques viendra du CMS (S3).
    // Forme : { type: 'videos', items: [{ title, src, poster?, duration (secondes, saisie à la main), chapters?, spread? }] }
    const DEMO_SRC = 'https://content-orthomaster-prod.s3.eu-west-1.amazonaws.com/application-data/pharma-kiosks/videos/sample__480__libx264__aac__30s__video.mp4';
    SYMPTOMS[0].content = {};
    SYMPTOMS[0].content.what = { type: 'videos', items: [
        { title: 'Comment fonctionne le dos', src: DEMO_SRC, duration: 30, spread: true,
          chapters: ['Les vertèbres', 'Les disques', 'Les muscles du dos', 'Les nerfs', 'Ce qui fatigue le dos'] },
        { title: 'Lombalgie : ce qui se passe', src: DEMO_SRC, duration: 105, spread: true,
          chapters: ['Le blocage', 'Pourquoi ça dure', 'Ce qui aide à guérir'] },
        { title: 'Sciatique : quand le nerf est irrité', src: DEMO_SRC, duration: 130 },
        { title: 'Douleur aiguë ou chronique : quelle différence ?', src: DEMO_SRC, duration: 185, spread: true,
          chapters: ['Aiguë', 'Subaiguë', 'Chronique'] },
        { title: 'Quand consulter un médecin', src: DEMO_SRC, duration: 80 },
        { title: 'Le nerf sciatique en images', src: DEMO_SRC, duration: 95 },
        { title: 'Lumbago : pourquoi le dos se bloque', src: DEMO_SRC, duration: 140 },
        { title: 'La hernie discale expliquée simplement', src: DEMO_SRC, duration: 210 },
        { title: 'Posture et mal de dos', src: DEMO_SRC, duration: 75 },
        { title: 'Stress et tensions musculaires', src: DEMO_SRC, duration: 120 },
        { title: 'Le rôle des abdominaux pour le dos', src: DEMO_SRC, duration: 160 },
    ] };
    // TEMPORAIRE — démo de « Mal de dos › J'évalue » : bilan personnel (à venir) et quiz.
    // Forme du quiz : { questions: [{ q, answers: [4 textes], correct: index, explain }] }
    // Bilan : { intro?, questions: [{ id, q, short (libellé du récapitulatif), type: 'body' | 'single' | 'multi' | 'scale',
    //   options: [{ label, flag?: 'warn' | 'doctor' | 'urgent', note? (phrase des points à signaler), none? (« aucun », exclusif) }],
    //   (scale) flagFrom, flag, note avec {n} }] }. Niveaux : warn = à signaler au pharmacien ; doctor = avis médical rapide ;
    //   urgent = avis médical sans attendre. Contenu de démonstration : à faire valider par un professionnel de santé.
    const DEMO_BILAN = { questions: [
        { id: 'zone', type: 'body', q: 'Où avez-vous mal ?', sub: 'Touchez la zone sur le dos, ou choisissez dans la liste.', short: 'Zone',
          options: [{ label: 'Nuque' }, { label: 'Haut du dos' }, { label: 'Bas du dos' }] },
        { id: 'since', type: 'single', q: 'Depuis quand avez-vous mal ?', short: 'Depuis',
          options: [{ label: 'Moins d\'une semaine' }, { label: '1 à 6 semaines' },
                    { label: '6 semaines à 3 mois', flag: 'warn', note: 'Douleur présente depuis plus de 6 semaines' },
                    { label: 'Plus de 3 mois', flag: 'warn', note: 'Douleur présente depuis plus de 3 mois' }] },
        { id: 'leg', type: 'single', q: 'La douleur descend-elle dans la jambe ?', short: 'Dans la jambe',
          options: [{ label: 'Non' }, { label: 'Jusqu\'à la fesse ou la cuisse' },
                    { label: 'En dessous du genou', flag: 'warn', note: 'Douleur qui descend en dessous du genou' }] },
        { id: 'pain', type: 'scale', q: 'Quelle est l\'intensité de la douleur ?', sub: '0 : pas de douleur · 10 : la pire douleur imaginable', short: 'Intensité',
          flagFrom: 7, flag: 'warn', note: 'Douleur intense ({n}/10)' },
        { id: 'start', type: 'single', q: 'Comment la douleur est-elle apparue ?', short: 'Apparition',
          options: [{ label: 'Après un effort ou un faux mouvement' }, { label: 'Sans raison particulière' },
                    { label: 'Après une chute ou un choc', flag: 'doctor', note: 'Douleur apparue après une chute ou un choc' }] },
        { id: 'signs', type: 'multi', q: 'Avez-vous aussi l\'un de ces signes ?', sub: 'Plusieurs réponses possibles.', short: 'Autres signes',
          options: [{ label: 'Fièvre', flag: 'doctor', note: 'Fièvre associée' },
                    { label: 'Perte de poids sans raison', flag: 'doctor', note: 'Perte de poids inexpliquée' },
                    { label: 'Douleur la nuit, même au repos', flag: 'doctor', note: 'Douleur la nuit, même au repos' },
                    { label: 'Faiblesse ou engourdissement d\'une jambe', flag: 'doctor', note: 'Faiblesse ou engourdissement d\'une jambe' },
                    { label: 'Difficulté pour uriner, ou engourdissement entre les cuisses', flag: 'urgent', note: 'Difficulté pour uriner, ou engourdissement entre les cuisses' },
                    { label: 'Aucun de ces signes', none: true }] },
        { id: 'age', type: 'single', q: 'Quel âge avez-vous ?', short: 'Âge',
          options: [{ label: 'Moins de 20 ans', flag: 'warn', note: 'Moins de 20 ans' }, { label: '20 à 50 ans' },
                    { label: 'Plus de 50 ans', flag: 'warn', note: 'Plus de 50 ans' }] },
    ] };
    SYMPTOMS[0].content.eval = { type: 'eval', bilan: DEMO_BILAN, quiz: { questions: [
        { q: 'En cas de lumbago, que vaut-il mieux faire ?',
          answers: ['Rester au lit plusieurs jours', 'Rester actif, en douceur', 'Reprendre le sport à fond', 'Porter une ceinture jour et nuit'], correct: 1,
          explain: 'Le repos strict retarde la guérison. Bouger en douceur, en évitant seulement ce qui fait vraiment mal, aide le dos à récupérer plus vite.' },
        { q: 'Combien de personnes auront mal au dos au moins une fois dans leur vie ?',
          answers: ['1 sur 10', '3 sur 10', '5 sur 10', '8 sur 10'], correct: 3,
          explain: 'Environ 8 personnes sur 10 : le mal de dos est très fréquent, et la grande majorité des épisodes sont bénins.' },
        { q: 'La plupart des lombalgies aiguës guérissent en…',
          answers: ['Moins de 6 semaines', 'Environ 6 mois', 'Un an', 'Elles ne guérissent pas'], correct: 0,
          explain: 'Dans la grande majorité des cas, la douleur s\'améliore nettement en quelques jours à quelques semaines.' },
        { q: 'Pour soulever une charge lourde, on plie…',
          answers: ['Le dos', 'Les genoux', 'Les coudes', 'Rien : on tire d\'un coup'], correct: 1,
          explain: 'Genoux pliés, dos droit, charge près du corps : ce sont les cuisses qui font l\'effort, pas le bas du dos.' },
        { q: 'Quel signe doit faire consulter un médecin rapidement ?',
          answers: ['Une raideur le matin', 'Des courbatures après le jardinage', 'Une faiblesse dans la jambe ou des troubles urinaires', 'Une douleur qui varie selon les mouvements'], correct: 2,
          explain: 'Une perte de force, une jambe qui lâche ou des troubles urinaires sont des signes d\'alerte : il faut consulter sans attendre.' },
    ] } };

    // TEMPORAIRE — démo de « Mal de dos › Conseils au quotidien » : questions-réponses.
    // Forme : { type: 'faq', items: [{ question, video: { title, src, poster?, duration } }] } — la réponse est toujours une vidéo
    // (sans chapitres). L'ancienne forme texte { answer (markdown), tip?, image? } reste lue si un élément n'a pas de vidéo.
    SYMPTOMS[0].content.daily = { type: 'faq', items: [
        { question: 'Faut-il rester au lit ?', video: { title: 'Faut-il rester au lit ?', src: DEMO_SRC, duration: 30 } },
        { question: 'Chaud ou froid sur le dos ?', video: { title: 'Chaud ou froid sur le dos ?', src: DEMO_SRC, duration: 30 } },
        { question: 'Comment porter une charge sans se faire mal ?', video: { title: 'Porter une charge', src: DEMO_SRC, duration: 30 } },
        { question: 'Quel matelas choisir ?', video: { title: 'Quel matelas choisir ?', src: DEMO_SRC, duration: 30 } },
        { question: 'Puis-je faire du sport avec un mal de dos ?', video: { title: 'Sport et mal de dos', src: DEMO_SRC, duration: 30 } },
        { question: 'Combien de temps porter une ceinture lombaire ?', video: { title: 'La ceinture lombaire', src: DEMO_SRC, duration: 30 } },
    ] };

    const $ = (id) => document.getElementById(id);
    const state = { token: null, device: null, kiosk: null, settings: null, online: navigator.onLine, lastSeen: null, mode: 'public' };

    /* ===================== OUTILS ===================== */

    function api(method, path, body) {
        const headers = { 'Accept': 'application/json' };
        if (body) headers['Content-Type'] = 'application/json';
        if (state.token) headers['X-Device-Token'] = state.token;
        // Jeton du mode Pro : ouvre les API Que choisir, gardé en mémoire seulement.
        if (state.proToken) headers['X-Pro-Token'] = state.proToken;
        headers['X-Pharma-Version'] = PAGE_VERSION;

        return fetch(API + path, { method, headers, body: body ? JSON.stringify(body) : undefined, cache: 'no-store' })
            .then((res) => res.json().catch(() => ({})).then((data) => ({ status: res.status, data })));
    }

    function firstError(data, fallback) {
        if (data && data.error) return data.error;
        if (data && data.errors) return Object.values(data.errors)[0][0];
        if (data && data.message) return data.message;
        return fallback;
    }

    function save() {
        try {
            if (state.token) {
                localStorage.setItem(STORE_KEY, JSON.stringify({ token: state.token, device: state.device, kiosk: state.kiosk, settings: state.settings }));
            } else {
                localStorage.removeItem(STORE_KEY);
            }
        } catch (e) { /* stockage indisponible : l'écran redemandera le rattachement au prochain lancement */ }
    }

    function load() {
        try {
            const raw = JSON.parse(localStorage.getItem(STORE_KEY) || 'null');
            if (raw && raw.token) Object.assign(state, raw);
        } catch (e) { /* idem */ }
    }

    function initials(name) {
        return (name || '?').split(/\s+/).filter(Boolean).slice(0, 2).map((w) => w[0].toUpperCase()).join('');
    }

    function fillLogo(el, kiosk) {
        el.textContent = '';
        if (kiosk && kiosk.logo_url) {
            const img = document.createElement('img');
            img.src = kiosk.logo_url;
            img.alt = '';
            img.draggable = false;
            // Remplit la hauteur du cadre ; un logo très large remplit plutôt la largeur maximale.
            img.onload = () => {
                const rem = parseFloat(getComputedStyle(document.documentElement).fontSize);
                // Hauteur du cadre (data-logo-h, en rem) : 4 par défaut, plus petite dans l'en-tête de l'accueil.
                const h = (parseFloat(el.dataset.logoH) || 4) * rem, maxW = h * 3.5;
                const ratio = img.naturalWidth / img.naturalHeight || 1;
                img.style.height = (h * ratio > maxW ? maxW / ratio : h) + 'px';
                img.style.width = (h * ratio > maxW ? maxW : h * ratio) + 'px';
            };
            // Logo injoignable (hors ligne, sans copie) : initiales plutôt qu'une image cassée.
            img.onerror = () => { el.classList.remove('has-img'); el.textContent = initials(kiosk.name); };
            el.classList.add('has-img');
            el.appendChild(img);
        } else {
            el.classList.remove('has-img');
            el.textContent = initials(kiosk && kiosk.name);
        }
    }

    let currentView = null;
    function show(view) {
        currentView = view;
        document.body.dataset.view = view;
        document.querySelectorAll('.view').forEach((v) => v.classList.toggle('on', v.id === 'view-' + view));
    }

    /* ===================== DIALOGUES (jamais alert/confirm : ils peuvent bloquer l'écran) ===================== */

    /* Fenêtres : entrée (fond qui s'assombrit, fenêtre qui monte) et sortie (l'inverse, 0,2 s) ; voir .backdrop.out. */
    const DIALOG_OUT_MS = 200;
    function openDialog(id) {
        const d = $(id);
        clearTimeout(d._outTimer);
        d.classList.remove('out');
        d.hidden = false;
    }
    function hideDialog(d) {
        if (d.hidden || d.classList.contains('out')) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { d.hidden = true; return; }
        d.classList.add('out');
        d._outTimer = setTimeout(() => { d.hidden = true; d.classList.remove('out'); }, DIALOG_OUT_MS);
    }
    function closeDialogs() {
        document.querySelectorAll('.backdrop').forEach(hideDialog);
        // Caméra coupée dès que sa fenêtre se ferme, quelle qu'en soit la raison.
        if (typeof stopScan === 'function') stopScan();
    }

    document.querySelectorAll('[data-close]').forEach((b) => b.addEventListener('click', closeDialogs));
    // Toucher le fond ferme cette fenêtre seulement (une fenêtre ouverte par-dessus une autre laisse la première).
    document.querySelectorAll('.backdrop').forEach((d) => d.addEventListener('click', (e) => {
        if (e.target !== d) return;
        hideDialog(d);
        if (d.id === 'dlg-scan' && typeof stopScan === 'function') stopScan();
    }));

    function info(title, text) {
        $('info-title').textContent = title;
        $('info-text').textContent = text;
        openDialog('dlg-info');
    }

    /* ===================== ÉCRAN VIERGE : code + QR, en attente du rattachement ===================== */

    const CLAIM_POLL_MS = 3000;
    let claim = null;
    let claimTimer = null;
    let claimBusy = false;

    function drawQr(text) {
        const qr = qrcode(0, 'M');
        qr.addData(text);
        qr.make();
        const size = qr.getModuleCount();
        let path = '';
        for (let r = 0; r < size; r++) {
            for (let c = 0; c < size; c++) {
                if (qr.isDark(r, c)) path += 'M' + c + ' ' + r + 'h1v1h-1z';
            }
        }
        $('claim-qr').innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 ' + (size + 4) + ' ' + (size + 4) + '" shape-rendering="crispEdges"><path fill="#14224A" d="' + path + '"/></svg>';
    }

    function newClaim() {
        claim = null;
        return api('POST', '/claim').then(({ status, data }) => {
            if (status !== 200) throw new Error('claim');
            setOnline(true);
            claim = { code: data.code, secret: data.secret, ttl: data.expires_in * 1000, until: Date.now() + data.expires_in * 1000 };
            $('claim-code').textContent = data.code;
            drawQr(data.qr);
        });
    }

    function renderClaimBar() {
        if (!claim) return;
        $('claim-bar').style.transform = 'scaleX(' + Math.max(0, claim.until - Date.now()) / claim.ttl + ')';
    }

    function pollClaim() {
        if (state.token || claimBusy) return;
        claimBusy = true;

        // Code renouvelé un peu avant l'échéance : jamais de code mort à l'écran.
        const step = !claim || claim.until - Date.now() < 5000
            ? newClaim()
            : fetch(API + '/claim/' + encodeURIComponent(claim.code), {
                headers: { 'Accept': 'application/json', 'X-Claim-Secret': claim.secret }, cache: 'no-store',
            })
                .then((res) => res.json())
                .then((data) => {
                    setOnline(true);
                    if (data.status === 'expired') return newClaim();
                    if (data.status === 'paired') {
                        state.token = data.token;
                        state.device = data.device;
                        state.kiosk = data.kiosk;
                        state.settings = data.settings || null;
                        state.lastSeen = new Date();
                        save();
                        applySettings();
                        enterHome();
                    }
                });

        step.catch(() => setOnline(false)).finally(() => { claimBusy = false; renderClaimBar(); });
    }

    function enterLock() {
        clearInterval(mediaTimer);
        clearInterval(breatheTimer);
        hideScreensaver();
        state.mode = 'public';
        state.token = null;
        state.device = null;
        state.kiosk = null;
        state.settings = null;
        save();
        closeDialogs();
        show('lock');
        clearInterval(claimTimer);
        claimTimer = setInterval(pollClaim, CLAIM_POLL_MS);
        pollClaim();
    }

    /* ===================== ACCUEIL ===================== */

    function renderHome() {
        fillLogo($('home-kiosk-logo'), state.kiosk);
        $('home-kiosk-name').textContent = state.kiosk ? state.kiosk.name : '';
    }

    /* ---------- Carrousel ---------- */

    const MEDIA_EVERY_MS = 4500;   // relais des images d'une carte qui en a plusieurs
    const BREATHE_AFTER_MS = 8000; // sans contact depuis 8 s…
    const BREATHE_EVERY_MS = 4000; // …une carte respire toutes les 4 s, chacune son tour

    const mosaic = $('mosaic');
    const tiles = [];
    const tileFrame = [];          // image affichée par carte
    let lastTouch = Date.now();
    let mediaTimer = null;
    let breatheTimer = null;
    let breatheNext = 0;
    let mediaTick = 0;

    const mediaOf = (sym) => (Array.isArray(sym.media) && sym.media.length ? sym.media : (sym.img ? [sym.img] : []));

    /** Visuel d'un symptôme (ses images, sinon aplat de sa couleur et marque Pharma) : accueil et fiche. frame : image de départ. */
    function symptomMedia(sym, frame) {
        const media = document.createElement('div');
        media.className = 'art-media';
        const list = mediaOf(sym);

        if (list.length) {
            list.forEach((src, k) => {
                const f = document.createElement('div');
                f.className = 'frame' + (k === (frame || 0) ? ' on' : '');
                const img = document.createElement('img');
                img.src = src;
                img.alt = '';
                img.draggable = false;
                f.appendChild(img);
                media.appendChild(f);
            });
        } else {
            const ph = document.createElement('div');
            ph.className = 'art-ph';
            ph.style.setProperty('--c1', sym.c1);
            ph.innerHTML = '<img src="' + APP_LOGO + '" alt="" draggable="false">';
            media.appendChild(ph);
        }

        return media;
    }

    function buildMosaic() {
        SYMPTOMS.slice(0, 6).forEach((sym, i) => {
            const tile = document.createElement('button');
            tile.type = 'button';
            tile.className = 'tile t' + i;
            tile.style.setProperty('--k', i);
            tile.style.setProperty('--c1', sym.c1);
            const art = document.createElement('div');
            art.className = 'art';
            art.appendChild(symptomMedia(sym, 0));
            const cap = document.createElement('div');
            cap.className = 'tile-cap';
            cap.innerHTML = '<h2></h2>';
            cap.querySelector('h2').textContent = sym.title;
            tile.append(art, cap);
            tile.addEventListener('click', () => { touched(); openSymptom(i); });
            mosaic.appendChild(tile);
            tiles.push(tile);
            tileFrame.push(0);
        });
    }

    /** Cartes à plusieurs images : chacune passe à la suivante à son tour, décalées pour ne pas changer toutes ensemble. */
    function rotateMedia() {
        if (currentView !== 'home' || screensaverOn || document.hidden) return;
        const multi = tiles.map((t, i) => i).filter((i) => mediaOf(SYMPTOMS[i]).length > 1);
        if (!multi.length) return;
        const i = multi[mediaTick++ % multi.length];
        const frames = tiles[i].querySelectorAll('.art-media .frame');
        tileFrame[i] = (tileFrame[i] + 1) % frames.length;
        frames.forEach((f, k) => f.classList.toggle('on', k === tileFrame[i]));
    }

    /** Sans contact depuis un moment : un reflet traverse une carte, l'une après l'autre. */
    function breathe() {
        if (!state.token || state.mode !== 'public' || currentView !== 'home' || screensaverOn || document.hidden || anyDialogOpen()) return;
        if (Date.now() - lastTouch < BREATHE_AFTER_MS || reducedMotion()) return;
        const tile = tiles[breatheNext++ % tiles.length];
        tile.classList.remove('shine');
        void tile.offsetWidth;
        tile.classList.add('shine');
        setTimeout(() => tile.classList.remove('shine'), 1700);
    }

    function startHomeMotion() {
        clearInterval(mediaTimer);
        clearInterval(breatheTimer);
        // Une carte à la fois : avec n cartes à images multiples, chacune change toutes les n × 4,5 s / n.
        mediaTimer = setInterval(rotateMedia, Math.round(MEDIA_EVERY_MS / Math.max(1, tiles.filter((t, i) => mediaOf(SYMPTOMS[i]).length > 1).length)));
        breatheTimer = setInterval(breathe, BREATHE_EVERY_MS);
    }

    function playIntro() {
        const home = $('view-home');
        home.classList.remove('intro');
        void home.offsetWidth;
        home.classList.add('intro');
        setTimeout(() => home.classList.remove('intro'), 1400);
    }

    /** Visuel d'une carte de l'accueil pour l'agrandissement : même image, posée au même endroit que sur la carte. */
    function tileMedia(i) {
        const m = symptomMedia(SYMPTOMS[i], tileFrame[i] || 0);
        const t = tiles[i].getBoundingClientRect();
        const a = tiles[i].querySelector('.art-media').getBoundingClientRect();
        m.style.inset = (a.top - t.top) + 'px ' + (t.right - a.right) + 'px ' + (t.bottom - a.bottom) + 'px ' + (a.left - t.left) + 'px';
        return m;
    }

    function openSymptom(i) {
        openDetail(i, tiles[i], 'home');
    }

    /* ---------- Fiche symptôme ---------- */

    /* Rubriques de la fiche. img : photo du CMS plus tard ; sans photo, l'illustration dessinée ci-dessous. */
    const CATEGORIES = {
        eval:      { title: (s) => s.evaluate, sub: (s) => s.evaluateSub, img: null,
                     soon: 'Le questionnaire d\'évaluation arrive bientôt sur cet écran.' },
        solutions: { title: (s) => s.solutions, sub: (s) => s.solutionsSub, img: null,
                     soon: 'La sélection de solutions arrive bientôt sur cet écran.' },
        what:      { title: () => 'C\'est quoi ?', sub: () => 'Ce qui se passe dans le corps, en quelques mots', img: null,
                     soon: 'Cette explication arrive bientôt sur cet écran.' },
        daily:     { title: () => 'Conseils au quotidien', sub: () => 'Gestes simples à la maison et au travail', img: null,
                     soon: 'Ces conseils arrivent bientôt sur cet écran.' },
    };

    let detail = null;

    /** Mélange de deux couleurs hexadécimales : t = part de la première (teinte 18 % = mixHex(c, BG, .18)). */
    const BG = '#0E2841';
    function mixHex(a, b, t) {
        const x = parseInt(a.slice(1), 16), y = parseInt(b.slice(1), 16);
        const ch = (sh) => Math.round(((x >> sh) & 255) * t + ((y >> sh) & 255) * (1 - t));
        return '#' + ((1 << 24) | (ch(16) << 16) | (ch(8) << 8) | ch(0)).toString(16).slice(1);
    }

    /** Teinte d'une couleur hexadécimale vers le blanc (t > 0) ou le noir (t < 0). */
    function shade(hex, t) {
        const n = parseInt(hex.slice(1), 16);
        const mix = (c) => Math.round(t > 0 ? c + (255 - c) * t : c * (1 + t));
        const r = mix(n >> 16), g = mix((n >> 8) & 255), b = mix(n & 255);
        return '#' + ((1 << 24) | (r << 16) | (g << 8) | b).toString(16).slice(1);
    }

    function openDetail(i, fromEl, from) {
        // Double toucher pendant l'agrandissement : une seule ouverture.
        if ($('sy-zoom')) return;
        const sym = SYMPTOMS[i];
        const view = $('view-symptom');
        detail = { i, from };

        view.style.setProperty('--p', sym.c1);
        view.style.setProperty('--pl', mixHex(sym.c1, BG, .18));
        view.style.setProperty('--pm', shade(sym.c1, .6));
        view.style.setProperty('--pd', shade(sym.c1, -.35));
        $('sy-title').textContent = sym.title;
        $('sy-sub').textContent = sym.sub;

        view.querySelectorAll('.sy-cat').forEach((btn) => {
            const cat = CATEGORIES[btn.dataset.cat];
            btn.innerHTML = '<div class="sy-illo"></div><div class="sy-txt"><b></b><span></span></div>';
            const slot = btn.querySelector('.sy-illo');
            if (cat.img) {
                slot.innerHTML = '<img alt="" draggable="false">';
                slot.firstChild.src = cat.img;
            } else {
                slot.innerHTML = ILLUSTRATIONS[btn.dataset.cat]();
            }
            btn.querySelector('b').textContent = cat.title(sym);
            btn.querySelector('span').textContent = cat.sub(sym);
        });

        view.classList.remove('open', 'leaving');
        const reveal = () => {
            show('symptom');
            // Deux images : l'état de départ (tout masqué) doit être peint avant de lancer la cascade.
            requestAnimationFrame(() => requestAnimationFrame(() => view.classList.add('open')));
        };

        if (!fromEl || reducedMotion()) { reveal(); return; }

        zoomCover(fromEl, sym.c1, BG, from === 'home' ? tileMedia(i) : symptomMedia(sym, 0), reveal);
    }

    /**
     * Copie de la carte posée exactement sur elle, puis agrandie jusqu'à couvrir l'écran ; son contenu s'efface
     * et sa couleur glisse vers celle de l'écran suivant, qui apparaît dessous sans rupture (onCovered).
     */
    function zoomCover(fromEl, fromColor, toColor, content, onCovered) {
        const r = fromEl.getBoundingClientRect();
        const zoom = document.createElement('div');
        zoom.id = 'sy-zoom';
        // Mêmes coins que la carte d'origine.
        const radius = getComputedStyle(fromEl).borderRadius;
        zoom.style.cssText = 'left:' + r.left + 'px;top:' + r.top + 'px;width:' + r.width + 'px;height:' + r.height + 'px;border-radius:' + radius + ';background-color:' + fromColor;
        if (content) zoom.appendChild(content);
        document.body.appendChild(zoom);

        const dx = window.innerWidth / 2 - (r.left + r.width / 2);
        const dy = window.innerHeight / 2 - (r.top + r.height / 2);
        const k = Math.max(window.innerWidth / r.width, window.innerHeight / r.height) * 1.08;
        void zoom.offsetWidth;
        zoom.classList.add('go');
        zoom.style.transform = 'translate(' + dx + 'px,' + dy + 'px) scale(' + k + ')';
        zoom.style.borderRadius = '0';
        zoom.style.backgroundColor = toColor;

        setTimeout(() => {
            onCovered();
            // L'écran suivant a le même fond : la copie disparaît sans qu'on la voie partir.
            setTimeout(() => zoom.remove(), 60);
        }, 1100);
    }

    function reducedMotion() {
        return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    function closeDetail(instant) {
        if (!detail) return;
        const back = detail.from;
        const target = back === 'private' && state.mode === 'private' ? 'private' : 'home';
        const view = $('view-symptom');
        const index = detail.i;
        detail = null;
        const zoom = $('sy-zoom');
        if (zoom) zoom.remove();

        const finish = () => {
            view.classList.remove('open', 'leaving', 'leaving-all');
            show(target);
        };

        if (instant || reducedMotion()) { finish(); return; }

        if (target !== 'home') {
            // Vers le mode Pro : simple fondu.
            view.classList.add('leaving-all');
            setTimeout(() => {
                finish();
                const next = $('view-' + target);
                next.classList.remove('enter');
                void next.offsetWidth;
                next.classList.add('enter');
            }, 280);
            return;
        }

        view.classList.add('leaving');
        setTimeout(() => returnHome(index, finish), 260);
    }

    /**
     * Inverse de l'ouverture : une copie plein écran, à la couleur claire de la fiche, se replie exactement
     * sur la carte active en reprenant sa couleur et son image ; en-tête, cartes voisines et points reviennent ensuite.
     */
    function returnHome(index, finish) {
        const sym = SYMPTOMS[index];
        const home = $('view-home');

        finish();
        tiles.forEach((t, k) => t.classList.toggle('back-target', k === index));
        home.classList.remove('returning');
        void home.offsetWidth;
        home.classList.add('returning');

        const r = tiles[index].getBoundingClientRect();
        const dx = window.innerWidth / 2 - (r.left + r.width / 2);
        const dy = window.innerHeight / 2 - (r.top + r.height / 2);
        const k = Math.max(window.innerWidth / r.width, window.innerHeight / r.height) * 1.08;

        const zoom = document.createElement('div');
        zoom.id = 'sy-zoom';
        zoom.className = 'back go';
        zoom.style.cssText = 'left:' + r.left + 'px;top:' + r.top + 'px;width:' + r.width + 'px;height:' + r.height + 'px;'
            + 'border-radius:0;background-color:' + BG + ';transform:translate(' + dx + 'px,' + dy + 'px) scale(' + k + ')';
        zoom.appendChild(tileMedia(index));
        document.body.appendChild(zoom);

        void zoom.offsetWidth;
        zoom.classList.remove('go');
        zoom.style.transform = 'none';
        zoom.style.borderRadius = '1.6rem';
        zoom.style.backgroundColor = sym.c1;

        setTimeout(() => zoom.remove(), 1150);
        setTimeout(() => { home.classList.remove('returning'); tiles[index].classList.remove('back-target'); }, 1600);
    }

    $('sy-back').addEventListener('click', () => closeDetail(false));
    document.querySelectorAll('.sy-cat').forEach((btn) => btn.addEventListener('click', () => {
        const key = btn.dataset.cat;
        const cat = CATEGORIES[key];
        const sym = detail && SYMPTOMS[detail.i];
        // Contenu de la rubrique (plus tard depuis le CMS) : une vidéo s'ouvre dans son écran ; sinon « bientôt ».
        const content = sym && sym.content && sym.content[key];
        if (content && content.type === 'eval') {
            openEval(content, sym, btn.querySelector('b').textContent, btn);
            return;
        }
        if (content && content.type === 'faq' && content.items && content.items.length) {
            openFaq(content, sym, btn.querySelector('b').textContent, btn);
            return;
        }
        if (content && content.type === 'videos' && content.items && content.items.length) {
            openList(content, sym, btn.querySelector('b').textContent, btn);
            return;
        }
        if (content && content.type === 'video' && content.src) {
            openVideo(content, sym, btn.querySelector('b').textContent, btn);
            return;
        }
        info(btn.querySelector('b').textContent, cat.soon);
    }));

    /* ===================== VIDÉO D'UNE RUBRIQUE =====================
     * Contenu d'une rubrique de type vidéo (SYMPTOMS[i].content[cat], plus tard depuis le CMS) :
     *   { type: 'video', title?, src, poster?, chapters?: [{ t: secondes, title }] }
     * Sans chapitres : pas de bouton « Chapitres », le lecteur prend toute la largeur.
     */
    const VD_ICON = {
        play: '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.5v13a1 1 0 0 0 1.5.86l10.5-6.5a1 1 0 0 0 0-1.72L9.5 4.64A1 1 0 0 0 8 5.5z"/></svg>',
        pause: '<svg viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4.2" height="14" rx="1.2"/><rect x="13.8" y="5" width="4.2" height="14" rx="1.2"/></svg>',
        sound: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9.5v5h3.5L12 18.5v-13L7.5 9.5z" fill="currentColor"/><path d="M15.5 9a4 4 0 0 1 0 6M18.5 6.5a7.5 7.5 0 0 1 0 11"/></svg>',
        soundLow: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9.5v5h3.5L12 18.5v-13L7.5 9.5z" fill="currentColor"/><path d="M15.5 9a4 4 0 0 1 0 6"/></svg>',
        muted: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9.5v5h3.5L12 18.5v-13L7.5 9.5z" fill="currentColor"/><path d="M16 9.5l5 5M21 9.5l-5 5"/></svg>',
    };
    const vd = { chapters: [], cur: -1, uiTimer: null, chOpen: false, anim: false, fromEl: null, seq: 0, under: 'symptom' };
    let vdVideo = $('vd-video');
    const vdPlayer = $('vd-player');

    function fmtTime(s) {
        s = Math.max(0, Math.floor(s || 0));
        const h = Math.floor(s / 3600), m = Math.floor((s % 3600) / 60), r = String(s % 60).padStart(2, '0');
        return h ? h + ':' + String(m).padStart(2, '0') + ':' + r : m + ':' + r;
    }

    /** Découpe (clip-path) qui ne laisse voir que le rectangle de l'élément, coins arrondis comme une carte. */
    function clipTo(el, radius) {
        if (!el) return 'inset(0 round 0)';
        const r = el.getBoundingClientRect();
        const px = (n) => Math.max(0, Math.round(n)) + 'px';
        return 'inset(' + px(r.top) + ' ' + px(innerWidth - r.right) + ' ' + px(innerHeight - r.bottom) + ' ' + px(r.left) + ' round ' + (radius || '1.6rem') + ')';
    }
    function setClip(view, value, ms) {
        view.style.transition = ms ? 'clip-path ' + ms + 'ms cubic-bezier(.22, .8, .24, 1), -webkit-clip-path ' + ms + 'ms cubic-bezier(.22, .8, .24, 1)' : 'none';
        view.style.clipPath = value;
        view.style.webkitClipPath = value;
    }
    function clearClip(view) {
        view.style.transition = '';
        view.style.clipPath = '';
        view.style.webkitClipPath = '';
    }

    /*
     * Entrée : la vidéo s'ouvre depuis la carte touchée (découpe qui grandit jusqu'au plein écran, .6 s),
     * la fiche restant visible dessous ; puis en-tête, bouton lecture, barre et poignée arrivent l'un après l'autre.
     * Sortie (Retour) : l'inverse — les commandes s'effacent, l'écran se referme sur la carte, la fiche reprend.
     */
    const VD_IN_MS = 600, VD_OUT_MS = 480;

    // under : l'écran d'où l'on vient et où l'on revient (fiche symptôme, ou liste des vidéos de la rubrique).
    function openVideo(content, sym, label, fromEl, under) {
        const view = $('view-video');
        if (vd.anim) return;
        vd.fromEl = fromEl || null;
        vd.under = under || 'symptom';
        vd.radius = vd.under === 'symptom' ? '1.6rem' : '1.2rem';
        view.style.setProperty('--p', sym.c1);
        view.style.setProperty('--pl', mixHex(sym.c1, BG, .18));
        view.style.setProperty('--pd', mixHex(sym.c1, '#000000', .8));
        $('vd-kicker').textContent = sym.title + ' · ' + label;
        $('vd-title').textContent = content.title || label;

        vd.chapters = (content.chapters || []).filter((c) => c && (typeof c === 'string' || c.title != null))
            .map((c) => typeof c === 'string' ? { t: 0, title: c } : { t: Math.max(0, +c.t || 0), title: String(c.title) })
            .sort((a, b) => a.t - b.t);
        vd.spread = !!content.spread;
        vd.cur = -1;
        const has = vd.chapters.length > 0;
        $('vd-stage').classList.toggle('no-ch', !has);
        // Volet des chapitres fermé à chaque ouverture : il ne s'ouvre que par sa poignée.
        vd.chOpen = false;
        setChapters(false);
        renderChapterList();
        $('vd-ticks').textContent = '';

        vdPlayer.classList.remove('playing', 'ended', 'ui');
        loadVideo(content.src, content.poster || '', true);
        paintVideo();

        view.classList.remove('open', 'closing');
        if (reducedMotion() || !fromEl) {
            show('video');
            view.classList.add('open');
        } else {
            setClip(view, clipTo(fromEl, vd.radius), 0);
            show('video');
            $('view-' + vd.under).classList.add('on');
            void view.offsetWidth;
            vd.anim = true;
            const seq = ++vd.seq;
            requestAnimationFrame(() => {
                if (seq !== vd.seq) return;
                setClip(view, 'inset(0px 0px 0px 0px round 0px)', VD_IN_MS);
                view.classList.add('open');
            });
            setTimeout(() => {
                if (seq !== vd.seq) return;
                vd.anim = false;
                if (currentView === 'video') $('view-' + vd.under).classList.remove('on');
                clearClip(view);
            }, VD_IN_MS + 40);
        }
        // Pas de lecture automatique : l'écran s'ouvre en pause (bouton lecture, en-tête et commandes visibles).
        // Le toucher d'ouverture sert quand même à préparer Web Audio sur iPad.
        audioUnlock();
    }

    function stopVideo() {
        vdVideo.pause();
        vdVideo._src = null;
        vdVideo.removeAttribute('src');
        vdVideo.load();
        clearTimeout(vd.uiTimer);
        $('view-video').classList.remove('open');
    }

    function leaveVideo() {
        const view = $('view-video');
        if (vd.anim) return;
        vdVideo.pause();
        if (reducedMotion() || !vd.fromEl || !document.body.contains(vd.fromEl)) {
            stopVideo();
            show(vd.under);
            return;
        }
        vd.anim = true;
        const seq = ++vd.seq;
        view.classList.add('closing');
        $('view-' + vd.under).classList.add('on');
        setClip(view, 'inset(0px 0px 0px 0px round 0px)', 0);
        void view.offsetWidth;
        // Les commandes s'effacent d'abord (.18 s), puis l'écran se referme sur la carte.
        setTimeout(() => { if (seq === vd.seq) setClip(view, clipTo(vd.fromEl, vd.radius), VD_OUT_MS); }, 120);
        setTimeout(() => {
            if (seq !== vd.seq) return;
            vd.anim = false;
            stopVideo();
            view.classList.remove('closing');
            clearClip(view);
            show(vd.under);
        }, 120 + VD_OUT_MS + 30);
    }

    /* ===================== LISTE DES VIDÉOS D'UNE RUBRIQUE =====================
     * Contenu { type: 'videos', items: [...] } : une vignette par vidéo (image du CMS, titre, durée saisie à la main).
     * Toucher une vignette ouvre l'écran vidéo depuis elle ; Retour referme la liste sur la carte de la rubrique.
     */
    // Écrans d'une rubrique (liste des vidéos, questions-réponses) : ouverture depuis la carte de la rubrique et retour.
    const SUB_IN_MS = 600, SUB_OUT_MS = 460;
    // under : l'écran d'où l'on vient et où l'on revient (la fiche symptôme, ou « J'évalue » pour le quiz).
    function subOpen(name, st, fromEl, under) {
        const view = $('view-' + name);
        st.fromEl = fromEl || null;
        st.under = under || 'symptom';
        view.classList.remove('open', 'closing', 'from-card');
        if (reducedMotion() || !fromEl) {
            show(name);
            view.classList.add('open');
            return;
        }
        // Départ : la découpe a la taille de la carte, et sa couleur ; les deux s'ouvrent ensemble.
        view.classList.add('from-card');
        setClip(view, clipTo(fromEl), 0);
        show(name);
        $('view-' + st.under).classList.add('on');
        void view.offsetWidth;
        st.anim = true;
        const seq = ++st.seq;
        requestAnimationFrame(() => {
            if (seq !== st.seq) return;
            setClip(view, 'inset(0px 0px 0px 0px round 0px)', SUB_IN_MS);
            view.classList.remove('from-card');
            view.classList.add('open');
        });
        setTimeout(() => {
            if (seq !== st.seq) return;
            st.anim = false;
            if (currentView === name) $('view-' + st.under).classList.remove('on');
            clearClip(view);
        }, SUB_IN_MS + 40);
    }
    function subLeave(name, st) {
        const view = $('view-' + name);
        if (st.anim || vd.anim) return;
        if (reducedMotion() || !st.fromEl || !document.body.contains(st.fromEl)) {
            view.classList.remove('open');
            show(st.under);
            return;
        }
        st.anim = true;
        const seq = ++st.seq;
        view.classList.add('closing');
        $('view-' + st.under).classList.add('on');
        setClip(view, 'inset(0px 0px 0px 0px round 0px)', 0);
        void view.offsetWidth;
        // Le contenu s'efface d'abord, puis l'écran se referme sur la carte en reprenant sa couleur.
        setTimeout(() => {
            if (seq !== st.seq) return;
            setClip(view, clipTo(st.fromEl), SUB_OUT_MS);
            view.classList.add('from-card');
        }, 140);
        setTimeout(() => {
            if (seq !== st.seq) return;
            st.anim = false;
            view.classList.remove('open', 'closing', 'from-card');
            clearClip(view);
            show(st.under);
        }, 140 + SUB_OUT_MS + 30);
    }
    function subReset(name, st) {
        st.seq++;
        st.anim = false;
        $('view-' + name).classList.remove('open', 'closing', 'from-card');
        clearClip($('view-' + name));
    }

    // Triangle dont le centre de gravité (et non la boîte) est au milieu du rond, comme le bouton du lecteur.
    const VL_PLAY = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M9.5 7.2v9.6a.8.8 0 0 0 1.22.68l7.68-4.8a.8.8 0 0 0 0-1.36L10.72 6.52A.8.8 0 0 0 9.5 7.2z"/></svg>';
    const vl = { anim: false, fromEl: null, seq: 0, sym: null, label: '', cur: 0 };

    function openList(content, sym, label, fromEl) {
        if (vl.anim || vd.anim) return;
        const view = $('view-vlist');
        vl.sym = sym;
        vl.label = label;
        view.style.setProperty('--p', sym.c1);
        $('vl-title').textContent = label;
        const n = content.items.length;
        $('vl-sub').textContent = sym.title + ' · ' + n + (n > 1 ? ' vidéos' : ' vidéo');
        renderList(content.items);
        subOpen('vlist', vl, fromEl);
        requestAnimationFrame(paintCarousel);
    }

    /** Vignette d'une vidéo (image du CMS, lecture, durée, titre) : liste des vidéos et réponses des questions. */
    function videoCard(item) {
        const card = document.createElement('button');
        card.type = 'button';
        card.className = 'vl-card';
        card.innerHTML = '<span class="vl-thumb"><span class="vl-play">' + VL_PLAY + '</span><span class="vl-dur"></span></span><span class="vl-title"></span>';
        const thumb = card.querySelector('.vl-thumb');
        if (item.poster) {
            const img = document.createElement('img');
            img.alt = '';
            img.decoding = 'async';
            img.src = item.poster;
            thumb.prepend(img);
        } else {
            thumb.classList.add('none');
        }
        const dur = card.querySelector('.vl-dur');
        if (item.duration > 0) dur.textContent = fmtTime(item.duration); else dur.remove();
        card.querySelector('.vl-title').textContent = item.title || '';
        return { card, thumb };
    }

    function renderList(items) {
        const sc = $('vl-scroll');
        sc.textContent = '';
        items.forEach((item, i) => {
            const { card, thumb } = videoCard(item);
            card.classList.add('vl-slide');
            // L'entrée en cascade porte sur la vignette ; la carte, elle, est placée par le carrousel.
            thumb.classList.add('sv-item');
            thumb.style.setProperty('--i', Math.min(i, 3));
            const info = document.createElement('span');
            info.className = 'vl-info';
            info.appendChild(card.querySelector('.vl-title'));
            const dur = card.querySelector('.vl-dur');
            if (dur) info.appendChild(dur);
            thumb.appendChild(info);
            card.addEventListener('click', (e) => {
                if (car.moved) { e.preventDefault(); return; }
                if (vl.anim || vd.anim || !item.src) return;
                if (i !== carIndex()) { carouselGo(Math.round(car.pos) + carWrap(i - Math.round(car.pos))); return; }
                openVideo(item, vl.sym, vl.label, thumb, 'vlist');
            });
            sc.appendChild(card);
        });
        cancelAnimationFrame(car.raf);
        car.pos = car.target = 0;
        car.vel = 0;
        vl.cur = 0;
    }

    /* Carrousel : position flottante (car.pos, en nombre de vignettes) ; le doigt la déplace, puis un ressort amorti
     * la mène à la vignette la plus proche (en tenant compte de l'élan). Chaque vignette est placée selon d = i − pos :
     * décalée, reculée, tournée vers le centre, réduite et estompée. */
    const car = { pos: 0, target: 0, vel: 0, drag: null, moved: false, raf: 0 };
    function carStep() {
        const first = $('vl-scroll').firstElementChild;
        return first ? first.offsetWidth * .84 : 1;
    }
    // Boucle : après la dernière vignette revient la première (et avant la première, la dernière), dès 3 vidéos.
    function carCount() { return $('vl-scroll').children.length; }
    function carLoop() { return carCount() >= 3; }
    function carWrap(d) {
        const n = carCount();
        if (!carLoop()) return d;
        return ((d % n) + n + n / 2) % n - n / 2;
    }
    function carIndex() {
        const n = carCount(), r = Math.round(car.pos);
        return carLoop() ? ((r % n) + n) % n : Math.max(0, Math.min(n - 1, r));
    }
    function paintCarousel() {
        const slides = $('vl-scroll').children, step = carStep();
        Array.from(slides).forEach((el, k) => {
            const d = carWrap(k - car.pos), ad = Math.abs(d), c = Math.min(ad, 2);
            const x = Math.sign(d) * (c * step + Math.max(0, ad - 2) * step * .3);
            // Bord extérieur qui s'éloigne (la vignette regarde vers le centre), comme une pochette qu'on feuillette.
            const rot = Math.max(-1.4, Math.min(1.4, d)) * 22;
            el.style.transform = 'translateX(' + x.toFixed(1) + 'px) translateZ(' + (-c * 120).toFixed(0) + 'px) rotateY(' + rot.toFixed(2) + 'deg) scale(' + (1 - c * .08).toFixed(3) + ')';
            el.style.opacity = ad > 2.4 ? '0' : (1 - Math.min(ad, 1.6) * .42).toFixed(3);
            el.style.zIndex = String(100 - Math.round(ad * 10));
            el.style.visibility = ad > 2.6 ? 'hidden' : '';
            el.style.setProperty('--d', Math.min(1, ad).toFixed(3));
            el.classList.toggle('cur', ad < .5);
        });
        vl.cur = carIndex();
    }
    function carAnimate() {
        cancelAnimationFrame(car.raf);
        let last = performance.now();
        const tick = (now) => {
            const dt = Math.min(.05, (now - last) / 1000);
            last = now;
            // Ressort amorti (raideur 140, amortissement 22) : arrivée douce, sans rebond marqué.
            const acc = (car.target - car.pos) * 140 - car.vel * 22;
            car.vel += acc * dt;
            car.pos += car.vel * dt;
            if (Math.abs(car.target - car.pos) < .001 && Math.abs(car.vel) < .01) {
                // Arrivé : on ramène la position dans [0, n) (rien ne bouge à l'écran, la boucle est la même).
                car.pos = car.target = carLoop() ? carIndex() : car.target;
                car.vel = 0;
                paintCarousel();
                return;
            }
            paintCarousel();
            car.raf = requestAnimationFrame(tick);
        };
        car.raf = requestAnimationFrame(tick);
    }
    function carouselGo(i) {
        const n = carCount();
        car.target = carLoop() ? i : Math.max(0, Math.min(n - 1, i));
        if (reducedMotion()) { car.pos = car.target; car.vel = 0; paintCarousel(); return; }
        carAnimate();
    }
    (function () {
        const sc = $('vl-scroll');
        // Toucher une vignette à moitié visible la focalise : le navigateur ferait alors défiler la zone pour la montrer.
        // La position ne dépend que du carrousel : tout défilement est annulé.
        sc.addEventListener('scroll', () => { if (sc.scrollLeft || sc.scrollTop) { sc.scrollLeft = 0; sc.scrollTop = 0; } });
        sc.addEventListener('pointerdown', (e) => {
            if (e.button > 0) return;
            cancelAnimationFrame(car.raf);
            car.drag = { id: e.pointerId, x: e.clientX, pos: car.pos, lastX: e.clientX, lastT: performance.now(), v: 0 };
            car.moved = false;
        });
        sc.addEventListener('pointermove', (e) => {
            const d = car.drag;
            if (!d || e.pointerId !== d.id) return;
            const dx = e.clientX - d.x;
            if (!car.moved && Math.abs(dx) > 8) { car.moved = true; try { sc.setPointerCapture(e.pointerId); } catch (err) { /* rien */ } }
            if (!car.moved) return;
            const n = sc.children.length, step = carStep();
            let p = d.pos - dx / step;
            // Résistance au-delà de la première et de la dernière vignette.
            if (!carLoop()) { if (p < 0) p *= .35; else if (p > n - 1) p = n - 1 + (p - n + 1) * .35; }
            const now = performance.now(), dt = Math.max(1, now - d.lastT);
            d.v = -(e.clientX - d.lastX) / step / (dt / 1000);
            d.lastX = e.clientX;
            d.lastT = now;
            car.pos = p;
            paintCarousel();
        });
        const end = (e) => {
            const d = car.drag;
            if (!d || e.pointerId !== d.id) return;
            car.drag = null;
            if (!car.moved) { carouselGo(Math.round(car.pos)); return; }
            car.vel = Math.max(-12, Math.min(12, d.v));
            const n = sc.children.length;
            const t = Math.round(car.pos + car.vel * .18);
            car.target = carLoop() ? t : Math.max(0, Math.min(n - 1, t));
            carAnimate();
            setTimeout(() => { car.moved = false; }, 60);
        };
        sc.addEventListener('pointerup', end);
        sc.addEventListener('pointercancel', end);
        // Pavé tactile et molette (ordinateur) : le glissement à deux doigts déplace le carrousel, qui se cale
        // sur la vignette la plus proche dès que le geste s'arrête.
        let wheelEnd = 0;
        sc.addEventListener('wheel', (e) => {
            const delta = Math.abs(e.deltaX) >= Math.abs(e.deltaY) ? e.deltaX : e.deltaY;
            if (!delta) return;
            e.preventDefault();
            cancelAnimationFrame(car.raf);
            car.vel = 0;
            const n = sc.children.length, step = carStep();
            const px = e.deltaMode === 1 ? delta * 32 : delta;
            car.pos = carLoop() ? car.pos + px / step : Math.max(-.35, Math.min(n - .65, car.pos + px / step));
            paintCarousel();
            clearTimeout(wheelEnd);
            wheelEnd = setTimeout(() => carouselGo(Math.round(car.pos)), 140);
        }, { passive: false });
    })();
    // Clavier (ordinateur) : flèches gauche et droite.
    addEventListener('keydown', (e) => {
        if (currentView !== 'vlist' || anyDialogOpen()) return;
        if (e.key === 'ArrowRight') carouselGo(Math.round(car.target) + 1);
        else if (e.key === 'ArrowLeft') carouselGo(Math.round(car.target) - 1);
    });
    addEventListener('resize', () => { if (currentView === 'vlist') paintCarousel(); });

    function leaveList() { subLeave('vlist', vl); }
    $('vl-back').addEventListener('click', leaveList);

    /* ===================== QUESTIONS-RÉPONSES D'UNE RUBRIQUE =====================
     * Contenu { type: 'faq', items: [{ question, answer (markdown), tip?, image?, video? }] }.
     * La première question est ouverte d'entrée ; toucher une question, ou glisser sur la carte, en change.
     */
    const faq = { timer: null, forceMute: false, anim: false, fromEl: null, seq: 0, sym: null, label: '', items: [], cur: 0 };

    function openFaq(content, sym, label, fromEl) {
        if (faq.anim || vd.anim) return;
        const view = $('view-faq');
        faq.sym = sym;
        faq.label = label;
        faq.items = content.items;
        view.style.setProperty('--p', sym.c1);
        view.style.setProperty('--pl', mixHex(sym.c1, BG, .18));
        view.style.setProperty('--pm', shade(sym.c1, .6));
        view.style.setProperty('--pd', shade(sym.c1, -.35));
        view.style.setProperty('--pt', mixHex(sym.c1, '#1A3757', .1));
        $('fq-title').textContent = label;
        const n = faq.items.length;
        $('fq-sub').textContent = sym.title + ' · ' + n + (n > 1 ? ' questions' : ' question');

        const list = $('fq-list');
        list.textContent = '';
        faq.items.forEach((item, i) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'fq-q sv-item';
            b.style.setProperty('--i', Math.min(i, 8));
            b.innerHTML = '<span class="n"></span><span class="t"></span>';
            b.querySelector('.n').textContent = i + 1;
            b.querySelector('.t').textContent = item.question || '';
            b.addEventListener('click', () => faqGo(i));
            list.appendChild(b);
        });
        list.scrollTop = 0;
        $('fq-card').style.setProperty('--i', 2);

        faq.cur = 0;
        $('fq-card').querySelectorAll('.fq-body').forEach((el) => el.remove());
        $('fq-card').appendChild(faqBody(0));
        faqPaint();
        subOpen('faq', faq, fromEl);
        paintFaqMore();
    }

    const FQ_ICON = {
        pause: '<svg viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="5" width="4.2" height="14" rx="1.2"/><rect x="13.8" y="5" width="4.2" height="14" rx="1.2"/></svg>',
        replay: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12a7.5 7.5 0 1 0 2.2-5.3"/><path d="M4.5 4.5v4h4"/></svg>',
        expand: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/></svg>',
    };

    /** Lecteur de la réponse : pas de lecture automatique ; commandes en pause ; glisser sur la barre ne change pas de question. */
    const FQ_RING = '<svg class="fq-ring" viewBox="0 0 100 100" aria-hidden="true"><circle class="tr" cx="50" cy="50" r="47"/><circle class="pg" cx="50" cy="50" r="47"/></svg>';
    const FQ_WAIT_MS = 3000;
    function faqClearTimer() { clearTimeout(faq.timer); faq.timer = null; }

    /**
     * Lecteur de la réponse. mode 'countdown' : lecture automatique après 3 s (anneau autour du bouton), sauf si l'on
     * touche avant ; 'now' : lecture tout de suite (enchaînement depuis la vidéo précédente). En fin de vidéo, la
     * question suivante est lancée après 3 s (« À suivre »), sauf Annuler ; rien après la dernière.
     */
    function faqPlayer(v, mode, next) {
        const box = document.createElement('div');
        box.className = 'fq-player';
        box.innerHTML = '<video playsinline preload="metadata" disablepictureinpicture disableremoteplayback controlslist="nodownload nofullscreen noremoteplayback"></video>'
            + '<button type="button" class="fq-big" aria-label="Lecture"><span class="ic"></span>' + FQ_RING + '</button>'
            + '<button type="button" class="fq-unmute">' + VD_ICON.muted + 'Activer le son</button>'
            + '<div class="fq-end"><small>À suivre</small><b></b><button type="button" class="go" aria-label="Lire maintenant">' + FQ_RING + VL_PLAY + '</button>'
            + '<button type="button" class="cancel">Annuler</button></div>'
            + '<div class="fq-bar"><button type="button" class="pp" aria-label="Lecture / pause"></button><span class="fq-time cur">0:00</span>'
            + '<div class="fq-track"><div class="rail"><div class="fill"></div></div><div class="knob"></div></div>'
            + '<span class="fq-time dur"></span><button type="button" class="mute" aria-label="Son"></button>'
            + '<button type="button" class="exp" aria-label="Agrandir">' + FQ_ICON.expand + '</button></div>';
        const video = box.querySelector('video'), big = box.querySelector('.fq-big'), pp = box.querySelector('.pp'), mute = box.querySelector('.mute');
        const track = box.querySelector('.fq-track'), fill = box.querySelector('.fill'), knob = box.querySelector('.knob');
        if (v.poster) video.poster = v.poster;
        video.src = v.src;
        const dur = () => (isFinite(video.duration) && video.duration > 0 ? video.duration : (v.duration || 0));
        const paint = () => {
            const playing = !video.paused && !video.ended;
            box.classList.toggle('playing', playing);
            const ic = video.ended ? 'replay' : 'play';
            if (big.dataset.ic !== ic) { big.dataset.ic = ic; big.querySelector('.ic').innerHTML = ic === 'replay' ? FQ_ICON.replay : VL_PLAY; }
            box.classList.toggle('muted-auto', video.muted && box.dataset.autoMuted === '1');
            pp.innerHTML = playing ? FQ_ICON.pause : VD_ICON.play;
            mute.innerHTML = video.muted ? VD_ICON.muted : VD_ICON.sound;
            const d = dur(), r = d ? Math.min(1, video.currentTime / d) : 0;
            fill.style.width = (r * 100) + '%';
            knob.style.left = (r * 100) + '%';
            box.querySelector('.cur').textContent = fmtTime(video.currentTime);
            box.querySelector('.dur').textContent = fmtTime(d);
        };
        const stopWait = () => { faqClearTimer(); box.classList.remove('counting', 'ending'); };
        // Lecture : avec le son si le navigateur l'accepte ; sinon en muet, avec « Activer le son ».
        const start = () => {
            stopWait();
            if (faq.forceMute) video.muted = true;
            video.play().catch(() => {
                video.muted = true;
                box.dataset.autoMuted = '1';
                faq.forceMute = true;
                video.play().catch(paint);
            });
        };
        const toggle = () => {
            stopWait();
            if (video.paused || video.ended) { if (video.ended) video.currentTime = 0; video.play().catch(paint); } else video.pause();
        };
        ['play', 'pause', 'ended', 'timeupdate', 'loadedmetadata', 'volumechange'].forEach((e) => video.addEventListener(e, paint));
        if (next) box.querySelector('.fq-end b').textContent = next.question || '';
        video.addEventListener('ended', () => {
            if (!next || currentView !== 'faq' || !document.body.contains(box)) return;
            box.classList.add('ending');
            faqClearTimer();
            faq.timer = setTimeout(() => { if (currentView === 'faq' && document.body.contains(box)) faqGo(faq.cur + 1, 'now'); }, FQ_WAIT_MS);
        });
        box.querySelector('.fq-end .go').addEventListener('click', () => { stopWait(); faqGo(faq.cur + 1, 'now'); });
        box.querySelector('.fq-end .cancel').addEventListener('click', () => { stopWait(); paint(); });
        box.querySelector('.fq-unmute').addEventListener('click', () => {
            video.muted = false;
            faq.forceMute = false;
            delete box.dataset.autoMuted;
            paint();
        });
        big.addEventListener('click', toggle);
        pp.addEventListener('click', toggle);
        video.addEventListener('click', toggle);
        mute.addEventListener('click', () => { video.muted = !video.muted; if (!video.muted) { faq.forceMute = false; delete box.dataset.autoMuted; } });
        // Barre : ne pas déclencher le glissement « question suivante » de la carte.
        box.querySelector('.fq-bar').addEventListener('pointerdown', (e) => e.stopPropagation());
        let seeking = false;
        const seekAt = (x) => { const r = track.getBoundingClientRect(), d = dur(); if (d) video.currentTime = Math.max(0, Math.min(1, (x - r.left) / r.width)) * d; paint(); };
        track.addEventListener('pointerdown', (e) => { seeking = true; track.setPointerCapture(e.pointerId); seekAt(e.clientX); });
        track.addEventListener('pointermove', (e) => { if (seeking) seekAt(e.clientX); });
        track.addEventListener('pointerup', () => { seeking = false; });
        track.addEventListener('pointercancel', () => { seeking = false; });
        box.querySelector('.exp').addEventListener('click', () => {
            if (faq.anim || vd.anim) return;
            stopWait();
            const t = video.currentTime;
            video.pause();
            openVideo({ title: v.title, src: v.src, poster: v.poster }, faq.sym, faq.label, box, 'faq');
            if (t > 0) {
                const target = vdVideo;
                const go = () => { try { target.currentTime = t; } catch (e) {} };
                if (target.readyState >= 1) go(); else target.addEventListener('loadedmetadata', go, { once: true });
            }
        });
        paint();
        if (mode === 'now') requestAnimationFrame(start);
        else if (mode === 'countdown') {
            box.classList.add('counting');
            faqClearTimer();
            faq.timer = setTimeout(() => { if (currentView === 'faq' && document.body.contains(box) && box.classList.contains('counting')) start(); }, FQ_WAIT_MS);
        }
        return box;
    }
    function faqStopVideos(root) {
        faqClearTimer();
        (root || $('fq-card')).querySelectorAll('.fq-player video').forEach((v) => { v.pause(); });
    }

    function faqBody(i, mode) {
        const item = faq.items[i];
        const body = document.createElement('div');
        body.className = 'fq-body';
        body.addEventListener('scroll', () => { if (body === faqCurBody()) paintFaqMore(); }, { passive: true });
        const kick = document.createElement('p');
        kick.className = 'fq-kicker';
        kick.textContent = 'Question ' + (i + 1) + ' sur ' + faq.items.length;
        const h = document.createElement('h2');
        h.textContent = item.question || '';
        // Réponse en vidéo (le cas normal) : question puis lecteur, sans chapitres.
        if (item.video && item.video.src && !item.answer) {
            body.classList.add('vid');
            body.append(kick, h, faqPlayer(item.video, mode || 'countdown', faq.items[i + 1]));
            return body;
        }
        const text = document.createElement('div');
        text.className = 'fq-text';
        text.appendChild(renderMarkdown(item.answer || ''));
        body.append(kick, h, text);
        if (item.tip) {
            const tip = document.createElement('div');
            tip.className = 'fq-tip';
            tip.innerHTML = '<b>À retenir</b><span></span>';
            tip.querySelector('span').textContent = item.tip;
            body.appendChild(tip);
        }
        if (item.video && item.video.src) {
            const v = videoCard(item.video);
            v.card.classList.add('fq-video');
            v.card.addEventListener('click', () => { if (!faq.anim && !vd.anim) openVideo(item.video, faq.sym, faq.label, v.thumb, 'faq'); });
            body.appendChild(v.card);
        }
        const img = typeof item.image === 'function' ? item.image() : item.image;
        if (img) {
            const art = document.createElement('div');
            art.className = 'fq-art';
            if (/^\s*<svg[\s>]/i.test(img)) art.innerHTML = img;
            else { const im = document.createElement('img'); im.alt = ''; im.decoding = 'async'; im.src = img; art.appendChild(im); }
            body.classList.add('has-art');
            body.appendChild(art);
        }
        return body;
    }

    function faqPaint() {
        const i = faq.cur;
        $('fq-list').querySelectorAll('.fq-q').forEach((b, k) => b.classList.toggle('on', k === i));
        // La question courante reste visible dans la liste (défilement de la liste seule, jamais de la page).
        const list = $('fq-list'), b = list.children[i];
        if (b) {
            const top = b.offsetTop - list.offsetTop, bottom = top + b.offsetHeight;
            if (top < list.scrollTop) list.scrollTo({ top: top - 8, behavior: 'smooth' });
            else if (bottom > list.scrollTop + list.clientHeight) list.scrollTo({ top: bottom - list.clientHeight + 8, behavior: 'smooth' });
        }
    }

    function faqGo(i, mode) {
        if (i < 0 || i >= faq.items.length || i === faq.cur) return;
        const dir = i > faq.cur ? 'next' : 'prev';
        faq.cur = i;
        const card = $('fq-card');
        card.querySelectorAll('.fq-body.out-next, .fq-body.out-prev').forEach((el) => el.remove());
        const old = card.querySelector('.fq-body');
        if (old) faqStopVideos(old);
        const body = faqBody(i, mode);
        if (!reducedMotion()) body.classList.add('in-' + dir);
        if (old) {
            if (reducedMotion()) old.remove();
            else {
                old.classList.remove('in-next', 'in-prev');
                old.classList.add('out-' + dir);
                setTimeout(() => old.remove(), 240);
            }
        }
        card.appendChild(body);
        faqPaint();
        paintFaqMore();
    }

    $('fq-back').addEventListener('click', () => { faqStopVideos(); subLeave('faq', faq); });

    /* ===================== « J'ÉVALUE » : BILAN PERSONNEL ET QUIZ ===================== */
    const ev = { anim: false, fromEl: null, seq: 0, under: 'symptom', sym: null, content: null };
    const ARROW_R = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';

    function symVars(view, sym) {
        view.style.setProperty('--p', sym.c1);
        view.style.setProperty('--pl', mixHex(sym.c1, BG, .18));
        view.style.setProperty('--pm', shade(sym.c1, .6));
        view.style.setProperty('--pd', shade(sym.c1, -.35));
    }

    /* Illustrations 2.5D des deux entrées (style de l'accueil Pro : planchette qui flotte, ombre qui respire). */
    const EV_ILLUSTRATIONS = {
        // Bilan : planchette de questions ; deux se cochent, la troisième lève un petit drapeau rouge ; un crayon écrit.
        bilan: () => '<svg class="ph" viewBox="0 0 200 130" aria-hidden="true">'
            + '<ellipse class="ph-shadow" cx="98" cy="122" rx="32" ry="4.5" fill="rgba(2,10,20,.4)"/>'
            + '<g class="ph-board">'
            + '<rect x="66" y="16" width="64" height="88" rx="6" fill="var(--i2)"/>'
            + '<path d="M66 22a6 6 0 0 1 6-6h10v88H72a6 6 0 0 1-6-6z" fill="var(--i1)" opacity=".35"/>'
            + '<rect x="73" y="27" width="50" height="70" rx="3.5" fill="#FFFFFF"/>'
            + '<path d="M86 9h24a3.5 3.5 0 0 1 3.5 3.5V22h-31v-9.5A3.5 3.5 0 0 1 86 9z" fill="var(--i3)"/><circle cx="98" cy="14" r="2.3" fill="#FFFFFF"/>'
            + [37, 55].map((y, k) => '<rect x="79" y="' + y + '" width="11" height="11" rx="3" fill="none" stroke="var(--i3)" stroke-width="2"/>'
                + '<path class="ph-tick" style="animation-delay:' + (k * .55) + 's" d="M81.3 ' + (y + 5.6) + 'l2.9 2.9 5.4-6.2" fill="none" stroke="#3FA34D" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>'
                + '<rect x="95" y="' + (y + 3) + '" width="' + [22, 16][k] + '" height="5" rx="2.5" fill="var(--i1)"/>').join('')
            // Troisième ligne : drapeau rouge.
            + '<rect x="79" y="73" width="11" height="11" rx="3" fill="#FDE3E3"/>'
            + '<path d="M82 83V74.5" stroke="#B8383A" stroke-width="1.8" stroke-linecap="round"/>'
            + '<path class="ev-flag" d="M82.4 74.6h6l-1.6 2.3 1.6 2.3h-6z" fill="#E5484D"/>'
            + '<rect x="95" y="76" width="19" height="5" rx="2.5" fill="#F7B5B6"/>'
            + '</g>'
            // Crayon en biais qui descend de ligne en ligne.
            + '<g class="ev-pencil"><g transform="rotate(35 140 40)">'
            + '<rect x="134" y="18" width="12" height="44" rx="2" fill="#FACB2F"/><rect x="134" y="18" width="4" height="44" fill="#FFE07A"/>'
            + '<rect x="134" y="14" width="12" height="7" rx="2" fill="#F59AA8"/><rect x="134" y="20" width="12" height="3" fill="#C9D3DD"/>'
            + '<path d="M134 62h12l-6 11z" fill="#F3D3B0"/><path d="M138 69.5h4l-2 3.5z" fill="#2B3A4A"/>'
            + '</g></g>'
            + '</svg>',
        // Quiz : grande bulle de question, quatre réponses en pastilles, l'une devient verte ; ampoule qui s'illumine.
        quiz: () => '<svg class="ph" viewBox="0 0 200 130" aria-hidden="true">'
            + '<ellipse class="ph-shadow" cx="96" cy="122" rx="40" ry="4.5" fill="rgba(2,10,20,.4)"/>'
            + '<g class="ph-board">'
            + '<path d="M58 12h68a10 10 0 0 1 10 10v30a10 10 0 0 1-10 10H86l-12 10v-10H58a10 10 0 0 1-10-10V22a10 10 0 0 1 10-10z" fill="var(--i3)" transform="translate(3 4)"/>'
            + '<path d="M58 12h68a10 10 0 0 1 10 10v30a10 10 0 0 1-10 10H86l-12 10v-10H58a10 10 0 0 1-10-10V22a10 10 0 0 1 10-10z" fill="var(--i2)"/>'
            + '<rect x="62" y="27" width="60" height="7" rx="3.5" fill="#FFFFFF"/><rect x="62" y="40" width="42" height="7" rx="3.5" fill="#FFFFFF" opacity=".75"/>'
            + [[52, 80], [100, 80], [52, 98], [100, 98]].map((q, k) => {
                const [x, y] = q, hit = k === 1;
                return '<rect x="' + (x + 1.5) + '" y="' + (y + 2.5) + '" width="44" height="14" rx="7" fill="var(--i3)" opacity=".55"/>'
                    + '<rect' + (hit ? ' class="ev-chip"' : '') + ' x="' + x + '" y="' + y + '" width="44" height="14" rx="7" fill="#FFFFFF"/>'
                    + '<circle' + (hit ? ' class="ev-chipdot"' : '') + ' cx="' + (x + 7.5) + '" cy="' + (y + 7) + '" r="4" fill="var(--i1)"/>'
                    + '<rect x="' + (x + 15) + '" y="' + (y + 5.5) + '" width="' + [20, 22, 16, 19][k] + '" height="3" rx="1.5" fill="var(--i1)"/>';
            }).join('')
            + '</g>'
            + '<g class="ph-ball" style="animation-delay:.6s">'
            + '<circle class="ev-glow" cx="164" cy="40" r="20" fill="#FACB2F" opacity=".35"/>'
            + '<path d="M164 24a13 13 0 0 0-7.8 23.4c1.7 1.3 2.3 2.8 2.3 4.6h11c0-1.8.6-3.3 2.3-4.6A13 13 0 0 0 164 24z" fill="#FACB2F"/>'
            + '<path d="M157.6 31a9 9 0 0 1 5.4-3.4" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" fill="none" opacity=".85"/>'
            + '<rect x="158.5" y="53" width="11" height="4" rx="1.5" fill="#B4C3D0"/><rect x="159.5" y="58" width="9" height="3.5" rx="1.5" fill="#8A9BAB"/>'
            + '</g>'
            + '</svg>',
    };

    function openEval(content, sym, label, fromEl) {
        if (ev.anim || vd.anim) return;
        ev.sym = sym;
        ev.content = content;
        symVars($('view-ehub'), sym);
        $('ev-title').textContent = label;
        $('ev-sub').textContent = sym.title + ' · faites le point en quelques minutes';
        const n = content.quiz && content.quiz.questions ? content.quiz.questions.length : 0;
        const entries = [
            { key: 'bilan', title: 'Mon bilan personnel', sub: 'Quelques questions simples sur votre douleur, pour préparer l\'échange avec le pharmacien.' },
            { key: 'quiz', title: 'Le quiz du dos', sub: 'Testez vos connaissances et découvrez les bons réflexes au quotidien.' },
        ];
        const grid = $('ev-grid');
        grid.textContent = '';
        entries.forEach((e, i) => {
            const tile = document.createElement('div');
            tile.className = 'ev-tile';
            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'ev-card sv-item';
            card.style.setProperty('--i', i * 2);
            card.innerHTML = EV_ILLUSTRATIONS[e.key]();
            const ph = card.querySelector('svg.ph');
            ph.style.setProperty('--i1', mixHex('#FFFFFF', sym.c1, .5));
            ph.style.setProperty('--i2', sym.c1);
            ph.style.setProperty('--i3', mixHex(sym.c1, '#0E2841', .55));
            const h = document.createElement('h2');
            h.className = 'sv-item';
            h.style.setProperty('--i', 4 + i);
            h.textContent = e.title;
            const ptx = document.createElement('p');
            ptx.className = 'sv-item';
            ptx.style.setProperty('--i', 5 + i);
            ptx.textContent = e.sub;
            tile.append(card, h, ptx);
            card.addEventListener('click', () => {
                if (ev.anim || qz.anim) return;
                if (e.key === 'quiz' && n) openQuiz(content.quiz, sym, card);
                else if (e.key === 'bilan' && content.bilan) openBilan(content.bilan, sym, card);
                else info(e.title, 'Cette rubrique arrive bientôt sur cet écran.');
            });
            grid.appendChild(tile);
        });
        subOpen('ehub', ev, fromEl);
    }
    $('ev-back').addEventListener('click', () => subLeave('ehub', ev));

    const qz = { anim: false, fromEl: null, seq: 0, under: 'ehub', sym: null, qs: [], cur: 0, results: [], timer: null };
    const QZ_LETTERS = ['A', 'B', 'C', 'D'];
    const QZ_OK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>';
    const QZ_KO = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M6.5 6.5l11 11M17.5 6.5l-11 11"/></svg>';

    function openQuiz(quiz, sym, fromEl) {
        qz.sym = sym;
        qz.qs = quiz.questions;
        symVars($('view-quiz'), sym);
        $('qz-title').textContent = 'Le quiz du dos';
        $('qz-sub').textContent = sym.title + ' · ' + qz.qs.length + ' questions';
        $('qz-prog').style.setProperty('--i', 0);
        startQuiz(false);
        subOpen('quiz', qz, fromEl, 'ehub');
    }

    const QZ_NEXT_MS = 5000;
    function qzStopAuto() { clearTimeout(qz.timer); qz.timer = null; }

    function startQuiz(anim) {
        qzStopAuto();
        qz.cur = 0;
        qz.results = [];
        const pips = $('qz-pips');
        pips.textContent = '';
        qz.qs.forEach(() => pips.appendChild(document.createElement('i')));
        renderQuestion(anim);
    }

    function paintQuizProg() {
        const done = qz.cur >= qz.qs.length;
        $('qz-count').textContent = done ? 'Terminé' : 'Question ' + (qz.cur + 1) + ' / ' + qz.qs.length;
        $('qz-pips').querySelectorAll('i').forEach((p, k) => {
            p.className = k < qz.results.length ? (qz.results[k] ? 'ok' : 'ko') : (k === qz.cur ? 'cur' : '');
        });
    }

    function qzInner(anim) {
        const inner = $('qz-inner');
        inner.textContent = '';
        inner.classList.remove('in');
        if (anim !== false) { void inner.offsetWidth; inner.classList.add('in'); }
        $('qz-stage').scrollTop = 0;
        return inner;
    }

    function renderQuestion(anim) {
        const q = qz.qs[qz.cur];
        const inner = qzInner(anim);
        const h = document.createElement('h2');
        h.className = 'qz-q';
        h.textContent = q.q;
        const list = document.createElement('div');
        list.className = 'qz-answers';
        q.answers.forEach((a, i) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'qz-a';
            b.style.setProperty('--i', i);
            b.innerHTML = '<span class="l"></span><span class="t"></span>';
            b.querySelector('.l').textContent = QZ_LETTERS[i];
            b.querySelector('.t').textContent = a;
            b.addEventListener('click', () => quizAnswer(i, list));
            list.appendChild(b);
        });
        inner.append(h, list);
        paintQuizProg();
    }

    function quizAnswer(i, list) {
        if (list.classList.contains('done')) return;
        const q = qz.qs[qz.cur];
        const ok = i === q.correct;
        qz.results.push(ok);
        list.classList.add('done');
        list.querySelectorAll('.qz-a').forEach((b, k) => {
            if (k === q.correct) { b.classList.add('ok'); b.querySelector('.l').innerHTML = QZ_OK; }
            else if (k === i) { b.classList.add('ko'); b.querySelector('.l').innerHTML = QZ_KO; }
            if (k === i) b.classList.add('picked');
        });
        const last = qz.cur === qz.qs.length - 1;
        const ex = document.createElement('div');
        ex.className = 'qz-explain' + (ok ? '' : ' ko');
        ex.innerHTML = '<span class="ic">' + (ok ? QZ_OK : QZ_KO) + '</span><div class="tx"><b></b><p></p></div>'
            + '<button type="button" class="qz-next"><span></span>' + ARROW_R + '</button>';
        ex.querySelector('b').textContent = ok ? 'Bonne réponse !' : 'Pas tout à fait…';
        ex.querySelector('p').textContent = q.explain || '';
        ex.querySelector('.qz-next span').textContent = last ? 'Voir mon score' : 'Question suivante';
        // Suite automatique 5 s après la réponse : la réaction (1,4 s), puis le bouton se remplit ; le toucher n'attend pas.
        const nextBtn = ex.querySelector('.qz-next');
        const wait = reducedMotion() ? 0 : 1400;
        nextBtn.classList.add('auto');
        const fill = document.createElement('span');
        fill.className = 'qz-fill';
        fill.setAttribute('aria-hidden', 'true');
        fill.innerHTML = nextBtn.innerHTML;
        nextBtn.appendChild(fill);
        nextBtn.style.setProperty('--wait', wait + 'ms');
        nextBtn.style.setProperty('--fill', (QZ_NEXT_MS - wait) + 'ms');
        const go = () => {
            qzStopAuto();
            qz.cur++;
            if (qz.cur >= qz.qs.length) renderQuizEnd(); else renderQuestion();
        };
        nextBtn.addEventListener('click', go);
        qzStopAuto();
        qz.timer = setTimeout(() => { if (currentView === 'quiz' && document.body.contains(nextBtn)) go(); }, QZ_NEXT_MS);
        $('qz-inner').appendChild(ex);
        quizBurst(ok);
        paintQuizProg();
        // L'explication reste visible : défilement de la zone du quiz seule si elle dépasse.
        requestAnimationFrame(() => {
            const st = $('qz-stage');
            const over = ex.getBoundingClientRect().bottom - st.getBoundingClientRect().bottom + 24;
            if (over > 0) st.scrollBy({ top: over, behavior: 'smooth' });
        });
    }

    function quizBurst(ok) {
        if (reducedMotion()) return;
        document.querySelectorAll('.qz-fb').forEach((el) => el.remove());
        const fb = document.createElement('div');
        fb.className = 'qz-fb' + (ok ? '' : ' ko');
        fb.innerHTML = '<div class="box"><div class="disk"><span class="wave"></span><span class="wave"></span>'
            + '<svg viewBox="0 0 120 120"><circle class="fill" cx="60" cy="60" r="56"/>'
            + '<path class="mark" d="' + (ok ? 'M38 62l15 15 30-33' : 'M44 44l32 32M76 44L44 76') + '"/></svg></div></div>';
        if (ok) {
            const box = fb.querySelector('.box');
            const colors = ['#73CF4B', qz.sym.c1, '#FFFFFF', '#36B6FF', '#CCA2F3', '#FB8D40'];
            for (let k = 0; k < 26; k++) {
                const c = document.createElement('i');
                c.className = 'cf' + (k % 3 === 0 ? ' round' : '');
                const a = (Math.PI * 2 * k) / 26 + Math.random() * .2, d = 150 + Math.random() * 110;
                c.style.background = colors[k % colors.length];
                c.style.setProperty('--x', Math.round(Math.cos(a) * d) + 'px');
                c.style.setProperty('--y', Math.round(Math.sin(a) * d * .8 + 60) + 'px');
                c.style.setProperty('--r', Math.round(Math.random() * 540 - 270) + 'deg');
                box.appendChild(c);
            }
        }
        $('view-quiz').appendChild(fb);
        setTimeout(() => fb.remove(), 1500);
    }

    /* Badge selon la part de bonnes réponses (5 niveaux, comme les plaques de chaîne vidéo). */
    const QZ_TIERS = [
        { min: 1, key: 'rubis', name: 'Rubis', title: 'Champion !', c: ['#FF9DB1', '#E5375A', '#9C1736'], gem: true,
          text: 'Sans faute : vous connaissez les bons réflexes pour prendre soin de votre dos.' },
        { min: .8, key: 'saphir', name: 'Saphir', title: 'Expert !', c: ['#A6E0FF', '#36B6FF', '#1C6FB8'], gem: true,
          text: 'Presque parfait : vous avez de très bonnes bases.' },
        { min: .6, key: 'or', name: 'Or', title: 'Bien informé !', c: ['#FFE58A', '#F7C948', '#B8862A'],
          text: 'Vous avez de bonnes bases. Les explications vous ont peut-être appris un ou deux réflexes de plus.' },
        { min: .4, key: 'argent', name: 'Argent', title: 'Bon début !', c: ['#F4F7FA', '#BFCAD6', '#7C8B9C'],
          text: 'Chaque réponse cachait un conseil utile. Rejouez pour décrocher l\'or !' },
        { min: 0, key: 'bronze', name: 'Bronze', title: 'Premier pas !', c: ['#F5BC8A', '#CD7F32', '#8A4E1C'],
          text: 'Chaque réponse cachait un conseil utile. Le pharmacien peut aussi répondre à vos questions.' },
    ];

    /** Médaille 2.5D : épaisseur décalée, face hexagonale à facettes claires et foncées, étoile ou gemme au centre. */
    function badgeSvg(t) {
        const [c1, c2, c3] = t.c;
        const cx = 100, cy = 92;
        const hex = (r, dy) => Array.from({ length: 6 }, (_, k) => {
            const a = Math.PI / 6 + k * Math.PI / 3;
            return [(cx + r * Math.cos(a)).toFixed(1), (cy + (dy || 0) + r * Math.sin(a)).toFixed(1)];
        });
        const poly = (pts) => pts.map((q) => q.join(' ')).join(' ');
        const O = hex(62), I = hex(44);
        // Facettes : six trapèzes entre l'hexagone extérieur et l'intérieur, éclairés depuis le haut gauche.
        const tones = [c3, c2, c1, c1, c2, c3];
        const facets = O.map((q, k) => '<polygon points="' + poly([q, O[(k + 1) % 6], I[(k + 1) % 6], I[k]]) + '" fill="' + tones[k] + '"/>').join('');
        const id = 'bdclip' + Math.random().toString(36).slice(2, 7);
        let emblem;
        if (t.gem) {
            // Gemme taillée : table, couronne et pavillon en trois tons.
            // Sur un fond foncé (c3) pour qu'elle ressorte de la médaille.
            emblem = '<polygon points="72 84 87 70 92 84" fill="#FFFFFF" opacity=".9"/>'
                + '<polygon points="87 70 113 70 108 84 92 84" fill="' + c1 + '"/>'
                + '<polygon points="113 70 128 84 108 84" fill="' + c2 + '"/>'
                + '<polygon points="72 84 92 84 100 118" fill="' + c1 + '"/>'
                + '<polygon points="92 84 108 84 100 118" fill="#FFFFFF" opacity=".85"/>'
                + '<polygon points="108 84 128 84 100 118" fill="' + c2 + '"/>'
                + '<path d="M94 75l4-2" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>';
        } else {
            const star = (r1, r2, dx, dy) => Array.from({ length: 10 }, (_, k) => {
                const a = -Math.PI / 2 + k * Math.PI / 5, r = k % 2 ? r2 : r1;
                return (cx + dx + r * Math.cos(a)).toFixed(1) + ' ' + (cy + dy + r * Math.sin(a)).toFixed(1);
            }).join(' ');
            emblem = '<polygon points="' + star(25, 11, 0, 3) + '" fill="' + c3 + '"/>'
                + '<polygon points="' + star(25, 11, 0, 0) + '" fill="#FFFFFF" opacity=".92"/>'
                + '<polygon points="' + star(25, 11, 0, 0).split(' ').slice(0, 8).join(' ') + ' ' + cx + ' ' + cy + '" fill="' + c1 + '" opacity=".55"/>';
        }
        const spark = (x, y, r, d) => '<path class="bd-spark" style="animation-delay:' + d + 's" d="M' + x + ' ' + (y - r) + 'Q' + x + ' ' + y + ' ' + (x + r) + ' ' + y + 'Q' + x + ' ' + y + ' ' + x + ' ' + (y + r) + 'Q' + x + ' ' + y + ' ' + (x - r) + ' ' + y + 'Q' + x + ' ' + y + ' ' + x + ' ' + (y - r) + 'z" fill="#FFFFFF"/>';
        return '<svg viewBox="0 0 200 200" aria-hidden="true">'
            + '<defs><clipPath id="' + id + '"><polygon points="' + poly(O) + '"/></clipPath></defs>'
            + '<ellipse class="bd-shadow" cx="100" cy="186" rx="46" ry="7" fill="rgba(2,10,20,.4)"/>'
            + '<g class="bd-medal">'
            // Rubans à la couleur du symptôme, derrière la médaille.
            + '<polygon points="70 130 58 182 74 174 84 186 96 138" fill="var(--pd)"/>'
            + '<polygon points="130 130 142 182 126 174 116 186 104 138" fill="var(--p)"/>'
            // Épaisseur (2.5D), puis face à facettes.
            + '<polygon points="' + poly(hex(62, 8)) + '" fill="' + c3 + '"/>'
            + '<polygon points="' + poly(O) + '" fill="' + c2 + '"/>'
            + facets
            + '<polygon points="' + poly(I) + '" fill="' + (t.gem ? c3 : c2) + '"/>'
            + '<polygon points="' + poly(hex(38)) + '" fill="none" stroke="' + c3 + '" stroke-width="2" opacity=".5"/>'
            + emblem
            // Reflet qui traverse la face.
            + '<g clip-path="url(#' + id + ')"><rect class="bd-shine" x="70" y="10" width="22" height="170" fill="#FFFFFF" opacity=".35" transform="rotate(25 100 92)"/></g>'
            + '</g>'
            + spark(40, 46, 9, 0) + spark(160, 38, 7, .8) + spark(170, 120, 6, 1.5) + spark(30, 128, 6, 2)
            + '</svg>';
    }

    function renderQuizEnd() {
        const n = qz.qs.length, score = qz.results.filter(Boolean).length, r = score / n;
        const inner = qzInner();
        const end = document.createElement('div');
        end.className = 'qz-end';
        const tier = QZ_TIERS.find((t) => r >= t.min);
        end.style.setProperty('--tier', tier.c[1]);
        end.innerHTML = '<div class="qz-badge">' + badgeSvg(tier) + '</div>'
            + '<span class="tier"></span><h2></h2><p class="score"><b></b> bonnes réponses</p><p class="msg"></p>'
            + '<div class="row"><button type="button" class="ghost qz-again"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12a7.5 7.5 0 1 0 2.2-5.3"/><path d="M4.5 4.5v4h4"/></svg>Recommencer</button>'
            + '<button type="button" class="qz-next qz-done"><span>Terminer</span></button></div>';
        end.querySelector('.tier').textContent = 'Badge ' + tier.name;
        end.querySelector('h2').textContent = tier.title;
        end.querySelector('.score b').textContent = score + ' / ' + n;
        end.querySelector('.msg').textContent = tier.text;
        end.querySelector('.qz-again').addEventListener('click', () => startQuiz());
        end.querySelector('.qz-done').addEventListener('click', () => subLeave('quiz', qz));
        inner.appendChild(end);
        paintQuizProg();
        if (r >= .6 && !reducedMotion()) {
            const conf = document.createElement('div');
            conf.className = 'qz-confetti';
            const colors = [qz.sym.c1, '#73CF4B', '#36B6FF', '#CCA2F3', '#FB8D40', '#FFFFFF'];
            for (let k = 0; k < 36; k++) {
                const c = document.createElement('i');
                const a = (Math.PI * 2 * k) / 36 + Math.random() * .3;
                const d = 140 + Math.random() * 160;
                c.style.background = colors[k % colors.length];
                c.style.setProperty('--x', Math.round(Math.cos(a) * d) + 'px');
                c.style.setProperty('--y', Math.round(Math.sin(a) * d * .7 + 120) + 'px');
                c.style.setProperty('--r', Math.round(Math.random() * 720 - 360) + 'deg');
                c.style.animationDelay = (.9 + Math.random() * .25).toFixed(2) + 's';
                conf.appendChild(c);
            }
            end.appendChild(conf);
        }
    }
    $('qz-back').addEventListener('click', () => { qzStopAuto(); subLeave('quiz', qz); });

    /* ===================== BILAN PERSONNEL =====================
     * Aide à préparer l'échange avec le pharmacien : récapitulatif des réponses et points à signaler.
     * Jamais de diagnostic ni de message rassurant (« rien de grave ») ; rien n'est enregistré.
     */
    const bl = { anim: false, fromEl: null, seq: 0, under: 'ehub', sym: null, qs: [], cur: -1, ans: {}, timer: null };
    const BL_CHECK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>';
    const BL_INFO = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="9.5"/><path d="M12 11v6"/><circle cx="12" cy="7.6" r=".6" fill="currentColor"/></svg>';
    const BL_FLAG = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M5 21V4.5a1 1 0 0 1 .6-.9c2.8-1.2 5-.4 7 .4s3.8 1.4 6 .6a.6.6 0 0 1 .8.6v8.2a1 1 0 0 1-.6.9c-2.6 1-4.6.3-6.6-.5s-3.6-1.3-5.6-.6V21a.8.8 0 0 1-1.6 0z"/></svg>';
    const BL_BACK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>';
    // Après un choix, le temps de voir sa réponse retenue avant de passer à la question suivante.
    const BL_NEXT_MS = 1000;
    const BL_LEVELS = [
        { key: 'urgent', title: 'Avis médical sans attendre', c: '#F66C6D', t: 'rgba(246, 108, 109, .16)' },
        { key: 'doctor', title: 'Un avis médical rapide est conseillé', c: '#F66C6D', t: 'rgba(246, 108, 109, .12)' },
        { key: 'warn', title: 'À signaler au pharmacien', c: '#FB8D40', t: 'rgba(251, 141, 64, .13)' },
    ];

    function openBilan(bilan, sym, fromEl) {
        bl.sym = sym;
        bl.qs = bilan.questions;
        symVars($('view-bilan'), sym);
        $('view-bilan').style.setProperty('--pt', mixHex(sym.c1, '#1A3757', .16));
        $('bl-title').textContent = 'Mon bilan personnel';
        $('bl-sub').textContent = sym.title + ' · ' + bl.qs.length + ' questions';
        $('bl-prog').style.setProperty('--i', 0);
        const pips = $('bl-pips');
        pips.textContent = '';
        bl.qs.forEach(() => pips.appendChild(document.createElement('i')));
        bl.ans = {};
        renderBilanIntro(false);
        subOpen('bilan', bl, fromEl, 'ehub');
    }

    function blStop() { clearTimeout(bl.timer); bl.timer = null; }

    function blInner(anim) {
        blStop();
        const inner = $('bl-inner');
        inner.textContent = '';
        inner.classList.remove('in');
        if (anim !== false) { void inner.offsetWidth; inner.classList.add('in'); }
        $('bl-stage').scrollTop = 0;
        return inner;
    }

    // Tout le bilan tient dans un écran, sans défilement : si un contenu dépasse la hauteur disponible, il est réduit.
    function fitBilan() {
        const st = $('bl-stage'), inner = $('bl-inner');
        inner.style.zoom = '';
        const cs = getComputedStyle(st);
        const room = st.clientHeight - parseFloat(cs.paddingTop) - parseFloat(cs.paddingBottom);
        const need = inner.offsetHeight;
        if (need > room) inner.style.zoom = String(Math.max(.6, room / need));
    }

    function paintBilanProg() {
        requestAnimationFrame(fitBilan);
        const n = bl.qs.length, i = bl.cur;
        $('bl-count').textContent = i < 0 ? '' : i >= n ? 'Terminé' : 'Question ' + (i + 1) + ' / ' + n;
        $('bl-prog').style.visibility = i < 0 ? 'hidden' : '';
        $('bl-pips').querySelectorAll('i').forEach((p, k) => { p.className = k < i ? 'done' : k === i ? 'cur' : ''; });
    }

    function renderBilanIntro(anim) {
        bl.cur = -1;
        const inner = blInner(anim);
        const box = document.createElement('div');
        box.className = 'bl-intro';
        box.innerHTML = '<div class="art"></div><h2>Faisons le point</h2><p></p>'
            + '<div class="bl-warn"><span class="ic">' + BL_INFO + '</span><div><b>Ce bilan n\'est pas un diagnostic</b>'
            + '<span>Il aide à préparer l\'échange avec le pharmacien et ne remplace pas l\'avis d\'un professionnel de santé. Vos réponses ne sont pas enregistrées.</span></div></div>'
            + '<button type="button" class="qz-next">Commencer' + ARROW_R + '</button>';
        box.querySelector('p').textContent = bl.qs.length + ' questions rapides sur votre douleur. Touchez simplement les réponses.';
        const art = box.querySelector('.art');
        art.innerHTML = EV_ILLUSTRATIONS.bilan();
        const ph = art.querySelector('svg.ph');
        ph.style.setProperty('--i1', mixHex('#FFFFFF', bl.sym.c1, .5));
        ph.style.setProperty('--i2', bl.sym.c1);
        ph.style.setProperty('--i3', mixHex(bl.sym.c1, '#0E2841', .55));
        box.querySelector('.qz-next').addEventListener('click', () => renderBilanQ(0));
        inner.appendChild(box);
        paintBilanProg();
    }

    // Silhouette de dos (vue arrière) et ses zones à toucher, dans l'ordre des options.
    const BL_ZONES = [{ x: 85, y: 56, w: 30, h: 30 }, { x: 66, y: 94, w: 68, h: 50 }, { x: 68, y: 150, w: 64, h: 48 }];
    function bilanBodySvg() {
        // Personnage de dos, même famille que les illustrations des rubriques (peau, cheveux, pantalon), t-shirt clair
        // pour que les zones ressortent ; côté droit plus foncé (lumière venant de la gauche).
        const SK = '#F3C29C', SKD = '#E2A97F', TS = '#EEF3F8', TSD = '#D3DEE9', PA = '#5A6FA6', PAD = '#4A5D93';
        return '<svg viewBox="0 0 200 300" aria-hidden="true">'
            + '<ellipse cx="100" cy="292" rx="54" ry="6" fill="rgba(2,10,20,.38)"/>'
            // Jambes et chaussures.
            + '<rect x="63" y="212" width="34" height="72" rx="13" fill="' + PA + '"/><rect x="103" y="212" width="34" height="72" rx="13" fill="' + PAD + '"/>'
            + '<ellipse cx="79" cy="286" rx="19" ry="7" fill="#3B4A78"/><ellipse cx="121" cy="286" rx="19" ry="7" fill="#33416B"/>'
            // Bras (derrière le buste) et mains.
            + '<path d="M58 104L46 196" stroke="' + SK + '" stroke-width="17" stroke-linecap="round"/>'
            + '<path d="M142 104L154 196" stroke="' + SKD + '" stroke-width="17" stroke-linecap="round"/>'
            + '<circle cx="45" cy="200" r="9.5" fill="' + SK + '"/><circle cx="155" cy="200" r="9.5" fill="' + SKD + '"/>'
            // Manches courtes.
            + '<path d="M60 92L50 132" stroke="' + TS + '" stroke-width="24" stroke-linecap="round"/>'
            + '<path d="M140 92L150 132" stroke="' + TSD + '" stroke-width="24" stroke-linecap="round"/>'
            // Bassin (ceinture du pantalon).
            + '<path d="M58 196Q100 206 142 196L144 228Q100 238 56 228z" fill="' + PA + '"/>'
            + '<path d="M100 202Q122 201 142 196L144 228Q122 234 100 235z" fill="' + PAD + '"/>'
            // Buste (t-shirt) et sa moitié dans l'ombre.
            + '<path d="M54 98Q56 80 80 77L120 77Q144 80 146 98L141 204Q100 214 59 204z" fill="' + TS + '"/>'
            + '<path d="M100 77L120 77Q144 80 146 98L141 204Q121 210 100 211z" fill="' + TSD + '"/>'
            // Omoplates et colonne, très discrètes.
            + '<path d="M72 108q12 -6 18 8M128 108q-12 -6 -18 8" fill="none" stroke="#B9C7D6" stroke-width="2" stroke-linecap="round"/>'
            + '<path d="M100 86V200" stroke="#B9C7D6" stroke-width="3" stroke-linecap="round" stroke-dasharray=".5 8"/>'
            // Cou, oreilles, tête (cheveux vus de dos) avec un reflet.
            + '<rect x="89" y="54" width="22" height="28" rx="9" fill="' + SK + '"/><path d="M100 54h2a9 9 0 0 1 9 9v10a9 9 0 0 1-9 9h-2z" fill="' + SKD + '"/>'
            + '<ellipse cx="77" cy="40" rx="5" ry="7.5" fill="' + SK + '"/><ellipse cx="123" cy="40" rx="5" ry="7.5" fill="' + SKD + '"/>'
            + '<path d="M77 36a23 23 0 0 1 46 0q0 14-7 20q-16 5-32 0q-7-6-7-20z" fill="#3A2B2B"/>'
            + '<path d="M85 22a17 17 0 0 1 14-6" stroke="#5A4545" stroke-width="3.5" stroke-linecap="round" fill="none"/>'
            + BL_ZONES.map((z, k) => '<g class="zone" data-k="' + k + '"><rect x="' + z.x + '" y="' + z.y + '" width="' + z.w + '" height="' + z.h + '" rx="12"/>'
                + '<text x="' + (z.x + z.w / 2) + '" y="' + (z.y + z.h / 2) + '">' + (k + 1) + '</text></g>').join('')
            + '</svg>';
    }

    function renderBilanQ(i) {
        bl.cur = i;
        const q = bl.qs[i];
        const inner = blInner();
        // En tête : retour à la question précédente (rond, sans texte ; absent sur la première), puis « Question n sur N ».
        const kick = document.createElement('div');
        kick.className = 'bl-kicker';
        if (i > 0) {
            const pb = document.createElement('button');
            pb.type = 'button';
            pb.className = 'bl-prev';
            pb.setAttribute('aria-label', 'Question précédente');
            pb.innerHTML = BL_BACK;
            pb.addEventListener('click', () => renderBilanQ(i - 1));
            kick.appendChild(pb);
        }
        const kt = document.createElement('span');
        kt.textContent = 'Question ' + (i + 1) + ' sur ' + bl.qs.length;
        kick.appendChild(kt);
        const h = document.createElement('h2');
        h.className = 'qz-q';
        h.textContent = q.q;
        inner.append(kick, h);
        if (q.sub) { const sb = document.createElement('p'); sb.className = 'bl-sub'; sb.textContent = q.sub; inner.appendChild(sb); }

        const cur = bl.ans[q.id];
        const next = () => { if (i + 1 < bl.qs.length) renderBilanQ(i + 1); else renderBilanResult(); };
        const pickAndGo = (v, paint) => {
            bl.ans[q.id] = v;
            paint();
            blStop();
            bl.timer = setTimeout(() => { if (currentView === 'bilan' && bl.cur === i) next(); }, BL_NEXT_MS);
        };
        let validate = null;

        if (q.type === 'scale') {
            const row = document.createElement('div');
            row.className = 'bl-scale';
            for (let n = 0; n <= 10; n++) {
                const b = document.createElement('button');
                b.type = 'button';
                b.textContent = n;
                b.style.setProperty('--i', n);
                b.style.setProperty('--c', 'hsl(' + Math.round(120 - n * 12) + ', 62%, 58%)');
                if (cur === n) b.classList.add('sel');
                b.addEventListener('click', () => pickAndGo(n, () => row.querySelectorAll('button').forEach((x, k) => x.classList.toggle('sel', k === n))));
                row.appendChild(b);
            }
            const lbl = document.createElement('div');
            lbl.className = 'bl-scale-lbl';
            lbl.innerHTML = '<span>Pas de douleur</span><span>Douleur maximale</span>';
            inner.append(row, lbl);
        } else {
            const multi = q.type === 'multi';
            const opts = document.createElement('div');
            opts.className = 'bl-opts' + (multi ? ' multi' : '');
            const n = q.options.length;
            if (q.type !== 'body') opts.style.gridTemplateColumns = 'repeat(' + (multi ? 2 : n === 4 ? 2 : n) + ', minmax(0, 1fr))';
            const sel = multi ? new Set(Array.isArray(cur) ? cur : []) : null;
            let zones = null;
            const paint = () => {
                opts.querySelectorAll('.bl-o').forEach((b, k) => b.classList.toggle('sel', multi ? sel.has(k) : bl.ans[q.id] === k));
                if (zones) zones.forEach((z) => z.classList.toggle('sel', +z.dataset.k === bl.ans[q.id]));
                if (validate) validate.disabled = !sel.size;
            };
            const choose = (k) => {
                if (!multi) { pickAndGo(k, paint); return; }
                const o = q.options[k];
                if (o.none) { sel.clear(); sel.add(k); bl.ans[q.id] = [k]; paint(); blStop(); bl.timer = setTimeout(() => { if (currentView === 'bilan' && bl.cur === i) next(); }, BL_NEXT_MS); return; }
                q.options.forEach((x, j) => { if (x.none) sel.delete(j); });
                if (sel.has(k)) sel.delete(k); else sel.add(k);
                bl.ans[q.id] = Array.from(sel).sort((a, b) => a - b);
                paint();
            };
            q.options.forEach((o, k) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'bl-o';
                b.style.setProperty('--i', k);
                b.innerHTML = (multi ? '<span class="bx">' + BL_CHECK + '</span>' : q.type === 'body' ? '<span class="num">' + (k + 1) + '</span>' : '') + '<span class="t"></span>';
                b.querySelector('.t').textContent = o.label;
                b.addEventListener('click', () => choose(k));
                opts.appendChild(b);
            });
            if (q.type === 'body') {
                const wrap = document.createElement('div');
                wrap.className = 'bl-body';
                wrap.innerHTML = bilanBodySvg();
                zones = Array.from(wrap.querySelectorAll('.zone'));
                zones.forEach((z) => z.addEventListener('click', () => choose(+z.dataset.k)));
                wrap.appendChild(opts);
                inner.appendChild(wrap);
            } else {
                inner.appendChild(opts);
            }
            if (multi) {
                const nav = document.createElement('div');
                nav.className = 'bl-nav';
                validate = document.createElement('button');
                validate.type = 'button';
                validate.className = 'qz-next';
                validate.innerHTML = 'Valider' + ARROW_R;
                validate.addEventListener('click', next);
                nav.appendChild(validate);
                inner.appendChild(nav);
            }
            paint();
            paintBilanProg();
            return;
        }
        paintBilanProg();
    }

    function renderBilanResult() {
        bl.cur = bl.qs.length;
        const inner = blInner();
        const flags = { urgent: [], doctor: [], warn: [] };
        const rows = [];
        bl.qs.forEach((q) => {
            const a = bl.ans[q.id];
            if (a == null) return;
            if (q.type === 'scale') {
                rows.push([q.short, a + ' / 10']);
                if (q.flagFrom != null && a >= q.flagFrom) flags[q.flag].push(q.note.replace('{n}', a));
                return;
            }
            const ks = Array.isArray(a) ? a : [a];
            rows.push([q.short, ks.map((k) => q.options[k].label).join(', ')]);
            ks.forEach((k) => { const o = q.options[k]; if (o.flag) flags[o.flag].push(o.note || o.label); });
        });
        const head = document.createElement('div');
        head.className = 'bl-res-head';
        head.innerHTML = '<h2>Votre bilan</h2><p>Points à signaler au pharmacien : il pourra vous conseiller.</p>';
        inner.appendChild(head);
        if (flags.urgent.length) {
            const al = document.createElement('div');
            al.className = 'bl-alert';
            al.innerHTML = BL_FLAG + '<span>Vous avez indiqué un signe qui demande un avis médical sans attendre. Prévenez le pharmacien dès maintenant.</span>';
            inner.appendChild(al);
        }
        const groups = BL_LEVELS.filter((lv) => flags[lv.key].length);
        if (groups.length) {
            const cols = document.createElement('div');
            cols.className = 'bl-cols';
            cols.style.gridTemplateColumns = 'repeat(' + groups.length + ', minmax(0, 1fr))';
            groups.forEach((lv, gi) => {
                const col = document.createElement('div');
                col.className = 'bl-col';
                col.style.setProperty('--lv', lv.c);
                col.style.setProperty('--i', gi);
                const h4 = document.createElement('h4');
                h4.innerHTML = BL_FLAG + '<span></span>';
                h4.querySelector('span').textContent = lv.title;
                const ul = document.createElement('ul');
                flags[lv.key].forEach((t) => { const li = document.createElement('li'); li.textContent = t; ul.appendChild(li); });
                col.append(h4, ul);
                cols.appendChild(col);
            });
            inner.appendChild(cols);
        } else {
            const pn = document.createElement('p');
            pn.className = 'bl-none';
            pn.textContent = 'Aucun des signes de la liste n\'a été indiqué. Le pharmacien reste là pour répondre à vos questions.';
            inner.appendChild(pn);
        }
        const warn = document.createElement('div');
        warn.className = 'bl-warn';
        warn.innerHTML = '<span class="ic">' + BL_INFO + '</span><div><b>Ce bilan n\'est pas un diagnostic</b>'
            + '<span>Il reprend seulement vos réponses. Seul un professionnel de santé peut évaluer votre situation. Vos réponses ne sont pas enregistrées.</span></div>';
        inner.appendChild(warn);
        const foot = document.createElement('div');
        foot.className = 'bl-res-foot';
        foot.innerHTML = '<button type="button" class="ghost bl-see"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1" fill="currentColor"/><circle cx="4.5" cy="12" r="1" fill="currentColor"/><circle cx="4.5" cy="18" r="1" fill="currentColor"/></svg>Voir mes réponses</button>'
            + '<button type="button" class="ghost bl-again"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12a7.5 7.5 0 1 0 2.2-5.3"/><path d="M4.5 4.5v4h4"/></svg>Recommencer</button>'
            + '<button type="button" class="qz-next qz-done-b">Terminer</button>';
        foot.querySelector('.bl-see').addEventListener('click', () => {
            const list = $('bl-ans-list');
            list.textContent = '';
            rows.forEach(([k, v]) => {
                const r = document.createElement('div');
                r.className = 'bl-row';
                r.innerHTML = '<span></span><b></b>';
                r.querySelector('span').textContent = k;
                r.querySelector('b').textContent = v;
                list.appendChild(r);
            });
            openDialog('dlg-bl-ans');
        });
        foot.querySelector('.bl-again').addEventListener('click', () => { bl.ans = {}; renderBilanIntro(); });
        foot.querySelector('.qz-done-b').addEventListener('click', () => { bl.ans = {}; subLeave('bilan', bl); });
        inner.appendChild(foot);
        paintBilanProg();
    }
    $('bl-back').addEventListener('click', () => { blStop(); bl.ans = {}; subLeave('bilan', bl); });
    addEventListener('resize', () => { if (currentView === 'bilan') fitBilan(); });

    // Bouton flottant de la réponse : visible seulement si elle dépasse la carte ; descend, puis remonte au bout.
    function faqCurBody() { return $('fq-card').querySelector('.fq-body:not(.out-next):not(.out-prev)'); }
    function paintFaqMore() {
        const sc = faqCurBody(), b = $('fq-more');
        if (!sc) { b.classList.remove('show', 'top'); return; }
        const scrollable = sc.scrollHeight > sc.clientHeight + 4;
        const atEnd = sc.scrollTop + sc.clientHeight >= sc.scrollHeight - 8;
        b.classList.toggle('show', scrollable);
        b.classList.toggle('top', scrollable && atEnd);
        b.setAttribute('aria-label', atEnd ? 'Revenir en haut' : 'Voir la suite');
    }
    $('fq-more').addEventListener('click', () => {
        const sc = faqCurBody();
        if (!sc) return;
        if ($('fq-more').classList.contains('top')) sc.scrollTo({ top: 0, behavior: 'smooth' });
        else sc.scrollBy({ top: Math.round(sc.clientHeight * .7), behavior: 'smooth' });
    });
    addEventListener('resize', () => { if (currentView === 'faq') paintFaqMore(); });
    onSwipe($('fq-card'), (d) => faqGo(faq.cur + d));

    function setChapters(open) {
        $('vd-stage').classList.toggle('ch-off', !open);
        $('vd-ch-toggle').setAttribute('aria-pressed', open ? 'true' : 'false');
    }

    function renderChapterList() {
        const list = $('vd-ch-list');
        list.textContent = '';
        vd.chapters.forEach((c, i) => {
            const li = document.createElement('li');
            li.innerHTML = '<button type="button" class="vd-ch"><span class="vd-ch-num"></span><span class="vd-ch-txt"><b></b><small></small></span><span class="vd-ch-prog"><i></i></span></button>';
            li.querySelector('.vd-ch-num').textContent = String(i + 1).padStart(2, '0');
            li.querySelector('b').textContent = c.title;
            li.querySelector('small').textContent = fmtTime(c.t);
            li.firstChild.addEventListener('click', () => {
                vdVideo.currentTime = c.t;
                vdPlayer.classList.remove('ended');
                vdVideo.play().catch(() => {});
                showUi();
            });
            list.appendChild(li);
        });
    }

    function renderTicks() {
        const d = vdVideo.duration;
        const ticks = $('vd-ticks');
        ticks.textContent = '';
        if (!isFinite(d) || d <= 0) return;
        vd.chapters.forEach((c) => {
            if (c.t <= 0 || c.t >= d) return;
            const i = document.createElement('i');
            i.style.left = (c.t / d * 100) + '%';
            ticks.appendChild(i);
        });
    }

    function chapterAt(t) {
        let k = -1;
        vd.chapters.forEach((c, i) => { if (t >= c.t - .05) k = i; });
        return k;
    }

    function paintVideo() {
        const t = vdVideo.currentTime || 0, d = vdVideo.duration;
        const p = isFinite(d) && d > 0 ? Math.min(1, t / d) : 0;
        $('vd-fill').style.width = (p * 100) + '%';
        $('vd-knob').style.left = (p * 100) + '%';
        $('vd-cur').textContent = fmtTime(t);
        $('vd-dur').textContent = isFinite(d) ? fmtTime(d) : '0:00';
        $('vd-play').innerHTML = vdVideo.paused ? VD_ICON.play : VD_ICON.pause;
        paintVolume();

        // Vidéo finie : tous les chapitres sont vus, aucun « en cours ».
        const k = vdVideo.ended ? vd.chapters.length : chapterAt(t);
        const items = $('vd-ch-list').querySelectorAll('.vd-ch');
        items.forEach((el, i) => {
            el.classList.toggle('on', i === k);
            el.classList.toggle('done', i < k);
            const c = vd.chapters[i], end = i + 1 < vd.chapters.length ? vd.chapters[i + 1].t : d;
            const cp = i === k && isFinite(end) && end > c.t ? (t - c.t) / (end - c.t) : (i < k ? 1 : 0);
            el.querySelector('.vd-ch-prog i').style.width = Math.max(0, Math.min(1, cp)) * 100 + '%';
        });
        if (k !== vd.cur) {
            // Nouveau chapitre : la liste suit (volet ouvert seulement).
            vd.cur = k;
            if (k >= 0 && k < vd.chapters.length && items[k]) followChapter(items[k]);
        }
    }

    /**
     * Fait défiler la LISTE seule jusqu'au chapitre en cours, et seulement volet ouvert.
     * (Pas de scrollIntoView : il fait aussi défiler les conteneurs parents, même en overflow hidden, et
     * ramenait le volet fermé à l'écran en poussant la vidéo sur le côté.)
     */
    function followChapter(el) {
        if ($('vd-stage').classList.contains('ch-off')) return;
        const list = $('vd-ch-list');
        const top = el.offsetTop - list.offsetTop, bottom = top + el.offsetHeight;
        let to = null;
        if (top < list.scrollTop) to = top - 8;
        else if (bottom > list.scrollTop + list.clientHeight) to = bottom - list.clientHeight + 8;
        if (to !== null) list.scrollTo({ top: Math.max(0, to), behavior: reducedMotion() ? 'auto' : 'smooth' });
    }


    // En-tête et commandes suivent l'état lecture / pause (CSS .playing) : plus de minuterie d'affichage.
    function showUi() {}

    function togglePlay() {
        // Vidéo finie : la lecture repart du début (comme « Revoir »).
        if (vdPlayer.classList.contains('ended')) { vdVideo.currentTime = 0; vdPlayer.classList.remove('ended'); }
        if (vdVideo.paused) {
            audioUnlock();
            vdVideo.play().catch(() => {});
        } else vdVideo.pause();
    }

    /* ---------- Volume ----------
     * Réglé à l'écran (glissière) pour ne pas devoir passer par les boutons de l'iPad ; niveau gardé sur l'appareil.
     * Safari iOS ignore video.volume (toujours 100 %) : le son passe alors par Web Audio (gain). Web Audio sur une vidéo
     * d'un autre domaine exige CORS (crossorigin + en-têtes côté S3), sinon le son serait muet : la vidéo est d'abord
     * demandée avec crossorigin ; si elle ne se charge pas ainsi, elle est rechargée sans, et seul le bouton « couper le
     * son » reste (pas de glissière). Conseil d'installation : volume de l'iPad au maximum une fois pour toutes.
     */
    const VOL_KEY = 'pharma.volume';
    const vol = { level: 1, last: 1, nativeOk: null, ctx: null, gain: null, sourced: null, cors: true };
    try { const l = parseFloat(localStorage.getItem(VOL_KEY)); if (l >= 0 && l <= 1) vol.level = vol.last = l || 1; if (l === 0) vol.level = 0; } catch (e) { /* stockage indisponible */ }

    function volumeNative() {
        if (vol.nativeOk === null) {
            const t = document.createElement('video');
            try { t.volume = .5; } catch (e) { /* lecture seule */ }
            vol.nativeOk = Math.abs(t.volume - .5) < .01;
        }
        return vol.nativeOk;
    }

    /** Nouvel élément vidéo (une source Web Audio est liée à vie à son élément). */
    function freshVideoEl() {
        const nv = vdVideo.cloneNode(false);
        nv.removeAttribute('src');
        vdVideo.replaceWith(nv);
        vdVideo = nv;
        bindVideo(nv);
        vol.sourced = null;
    }

    function loadVideo(src, poster, tryCors) {
        // Web Audio nécessaire (iPad) et élément déjà relié à une source : un élément neuf pour la nouvelle vidéo.
        if (!volumeNative() && vol.sourced === vdVideo) freshVideoEl();
        vol.cors = !!tryCors && !volumeNative();
        if (vol.cors) vdVideo.crossOrigin = 'anonymous'; else vdVideo.removeAttribute('crossorigin');
        vdVideo.poster = poster;
        vdVideo.src = src;
        vdVideo.currentTime = 0;
        vdVideo._src = src;
        applyVolume();
    }

    /** Contexte audio créé / relancé pendant un toucher (exigence iOS). Ne relie rien encore. */
    function audioUnlock() {
        if (volumeNative() || !(window.AudioContext || window.webkitAudioContext)) return;
        try {
            if (!vol.ctx) vol.ctx = new (window.AudioContext || window.webkitAudioContext)();
            if (vol.ctx.state === 'suspended') vol.ctx.resume();
        } catch (e) { /* pas de Web Audio : bouton son seul */ }
    }

    /**
     * Relie la vidéo au gain, seulement une fois qu'elle s'est chargée avec crossorigin (CORS accepté) : relier une vidéo
     * dont le chargement va échouer forcerait à changer d'élément, et un élément neuf ne peut plus démarrer seul sur iPad.
     */
    function ensureGain() {
        if (volumeNative() || !vol.cors || !vol.ctx || vdVideo.readyState < 2) return false;
        try {
            if (vol.sourced !== vdVideo) {
                const srcNode = vol.ctx.createMediaElementSource(vdVideo);
                vol.gain = vol.ctx.createGain();
                srcNode.connect(vol.gain).connect(vol.ctx.destination);
                vol.sourced = vdVideo;
            }
            if (vol.ctx.state === 'suspended') vol.ctx.resume();
            return true;
        } catch (e) { return false; }
    }

    function volumeAdjustable() { return volumeNative() || (vol.cors && !!(window.AudioContext || window.webkitAudioContext)); }

    function applyVolume() {
        if (volumeNative()) {
            vdVideo.volume = vol.level;
            vdVideo.muted = vol.level === 0;
        } else if (vol.cors && vol.sourced === vdVideo && vol.gain) {
            vol.gain.gain.value = vol.level;
            vdVideo.muted = false;
        } else {
            vdVideo.muted = vol.level === 0;
        }
        paintVolume();
    }

    function setVolume(level, remember) {
        vol.level = Math.max(0, Math.min(1, level));
        if (vol.level > 0) vol.last = vol.level;
        if (remember) { try { localStorage.setItem(VOL_KEY, String(vol.level)); } catch (e) { /* idem */ } }
        audioUnlock();
        ensureGain();
        applyVolume();
    }

    function paintVolume() {
        const lv = vol.level;
        $('vd-mute').innerHTML = lv === 0 ? VD_ICON.muted : (lv < .5 ? VD_ICON.soundLow : VD_ICON.sound);
        $('vd-vol').classList.toggle('fixed', !volumeAdjustable());
        $('vd-vol-fill').style.width = (lv * 100) + '%';
        $('vd-vol-knob').style.left = (lv * 100) + '%';
        $('vd-vol-track').setAttribute('aria-valuenow', String(Math.round(lv * 100)));
    }

    function bindVideo(v) {
        v.addEventListener('timeupdate', paintVideo);
        v.addEventListener('loadedmetadata', () => {
            // Chapitres sans temps (vidéo de test) : répartis à parts égales sur la durée de la vidéo.
            if (vd.spread && isFinite(vdVideo.duration)) {
                vd.chapters.forEach((c, i) => { c.t = Math.round(vdVideo.duration * i / vd.chapters.length); });
                renderChapterList();
            }
            renderTicks();
            paintVideo();
        });
        v.addEventListener('play', () => { vdPlayer.classList.add('playing'); vdPlayer.classList.remove('ended'); paintVideo(); showUi(); });
        v.addEventListener('pause', () => { vdPlayer.classList.remove('playing'); vdPlayer.classList.add('ui'); paintVideo(); });
        v.addEventListener('ended', () => { vdPlayer.classList.add('ended'); paintVideo(); });
        v.addEventListener('volumechange', paintVideo);
        // Chargée avec CORS : on relie le gain (volume réglable sur iPad).
        v.addEventListener('loadeddata', () => { if (v === vdVideo && !volumeNative() && vol.cors) { ensureGain(); applyVolume(); } });
        // Chargement refusé avec crossorigin (pas de CORS côté serveur) : on recharge sans, son coupable seulement.
        // Même élément (déjà « débloqué » par le toucher d'ouverture) : la lecture repart toute seule.
        v.addEventListener('error', () => {
            if (v !== vdVideo || !vol.cors || !v._src) return;
            const src = v._src, poster = v.poster;
            if (vol.sourced === v) freshVideoEl();
            loadVideo(src, poster, false);
            if (currentView === 'video') vdVideo.play().catch(() => paintVideo());
        });
    }
    bindVideo(vdVideo);

    // Toucher l'image : pause (en-tête et commandes apparaissent) ; en pause, reprise.
    vdPlayer.addEventListener('click', (e) => {
        if (e.target.closest('.vd-bar, .vd-end, .vd-big, .vd-top')) return;
        togglePlay();
    });
    $('vd-big').addEventListener('click', togglePlay);
    $('vd-play').addEventListener('click', togglePlay);
    $('vd-mute').addEventListener('click', () => setVolume(vol.level === 0 ? (vol.last || 1) : 0, true));
    // Glissière de volume : toucher ou glisser.
    (function () {
        const track = $('vd-vol-track');
        let dragging = false;
        const set = (e) => { const r = track.getBoundingClientRect(); setVolume((e.clientX - r.left) / r.width, false); };
        track.addEventListener('pointerdown', (e) => { dragging = true; track.classList.add('drag'); track.setPointerCapture(e.pointerId); set(e); });
        track.addEventListener('pointermove', (e) => { if (dragging) set(e); });
        const end = () => { if (!dragging) return; dragging = false; track.classList.remove('drag'); setVolume(vol.level, true); };
        track.addEventListener('pointerup', end);
        track.addEventListener('pointercancel', end);
    })();
    $('vd-replay').addEventListener('click', () => {
        audioUnlock();
        vdVideo.currentTime = 0;
        vdPlayer.classList.remove('ended');
        vdVideo.play().catch(() => {});
    });
    $('vd-back').addEventListener('click', leaveVideo);
    $('vd-ch-toggle').addEventListener('click', () => {
        vd.chOpen = $('vd-stage').classList.contains('ch-off');
        setChapters(vd.chOpen);
        // Volet rouvert : la liste se place sur le chapitre en cours (elle ne suit pas volet fermé).
        const cur = $('vd-ch-list').querySelectorAll('.vd-ch')[vd.cur];
        if (vd.chOpen && cur) setTimeout(() => followChapter(cur), 460);
    });

    // Barre de progression : toucher ou glisser pour se déplacer.
    (function () {
        const track = $('vd-track');
        let dragging = false;
        const seek = (e) => {
            const r = track.getBoundingClientRect();
            const d = vdVideo.duration;
            if (!isFinite(d) || d <= 0) return;
            vdVideo.currentTime = Math.max(0, Math.min(1, (e.clientX - r.left) / r.width)) * d;
            vdPlayer.classList.remove('ended');
            paintVideo();
        };
        track.addEventListener('pointerdown', (e) => { dragging = true; track.classList.add('drag'); track.setPointerCapture(e.pointerId); seek(e); showUi(); });
        track.addEventListener('pointermove', (e) => { if (dragging) { seek(e); showUi(); } });
        const end = () => { dragging = false; track.classList.remove('drag'); };
        track.addEventListener('pointerup', end);
        track.addEventListener('pointercancel', end);
    })();


    /*
     * Illustrations des rubriques : aplats sans contour, personnage stylisé (petite tête, yeux en points,
     * joues roses, membres longs, grandes chaussures). Dessin sur 200 × 160, sol à y = 150, cadré en 172 × 140.
     */
    function person(o) {
        const x = o.x;
        const armL = o.armL || [x - 22, 112];
        const armR = o.armR || [x + 22, 112];
        const legs = o.walk
            ? '<path class="s-pants" stroke-width="8" d="M' + (x - 4) + ' 106 L' + (x - 14) + ' 144"/>'
              + '<path class="s-pants" stroke-width="8" d="M' + (x + 4) + ' 106 L' + (x + 14) + ' 144"/>'
              + '<ellipse class="i-shoe" cx="' + (x - 18) + '" cy="147" rx="10" ry="5"/>'
              + '<ellipse class="i-shoe" cx="' + (x + 19) + '" cy="147" rx="10" ry="5"/>'
              + '<rect class="i-sole" x="' + (x - 27) + '" y="149" width="17" height="2" rx="1"/>'
              + '<rect class="i-sole" x="' + (x + 11) + '" y="149" width="17" height="2" rx="1"/>'
            : '<path class="s-pants" stroke-width="8" d="M' + (x - 5) + ' 106 L' + (x - 7) + ' 144"/>'
              + '<path class="s-pants" stroke-width="8" d="M' + (x + 5) + ' 106 L' + (x + 7) + ' 144"/>'
              + '<ellipse class="i-shoe" cx="' + (x - 12) + '" cy="147" rx="10" ry="5"/>'
              + '<ellipse class="i-shoe" cx="' + (x + 12) + '" cy="147" rx="10" ry="5"/>'
              + '<rect class="i-sole" x="' + (x - 21) + '" y="149" width="17" height="2" rx="1"/>'
              + '<rect class="i-sole" x="' + (x + 4) + '" y="149" width="17" height="2" rx="1"/>';

        return '<ellipse class="i-shadow" cx="' + x + '" cy="151" rx="30" ry="4"/>'
            + legs
            + '<path class="s-skin" stroke-width="6" d="M' + (x - 11) + ' 74 L' + armL[0] + ' ' + armL[1] + '"/>'
            + '<path class="s-skin" stroke-width="6" d="M' + (x + 11) + ' 74 L' + armR[0] + ' ' + armR[1] + '"/>'
            + '<rect class="i-p" x="' + (x - 14) + '" y="68" width="28" height="42" rx="11"/>'
            + '<rect class="i-pd" x="' + (x - 14) + '" y="100" width="28" height="10" rx="4"/>'
            + '<rect class="i-skin" x="' + (x - 3) + '" y="60" width="6" height="10" rx="2"/>'
            + '<circle class="i-skin" cx="' + x + '" cy="50" r="12"/>'
            + (o.bun
                // Variante : chignon et mèches sur les côtés, pour ne pas répéter le même personnage.
                ? '<circle class="i-hair" cx="' + x + '" cy="35" r="6.5"/>'
                  + '<path class="i-hair" d="M' + (x - 13) + ' 52 a13 13 0 0 1 26 0 v6 q-2 0 -3 -2 v-6 q-6 -5 -10 -5 q-4 0 -10 5 v6 q-1 2 -3 2 z"/>'
                : '<path class="i-hair" d="M' + (x - 12.5) + ' 49 a12.5 12.5 0 0 1 25 0 q-3 -4 -8 -4.5 q-3 3.5 -10 3.5 q-4 0 -7 1 z"/>')
            + '<circle class="i-eye" cx="' + (x - 4.5) + '" cy="51.5" r="1.5"/>'
            + '<circle class="i-eye" cx="' + (x + 4.5) + '" cy="51.5" r="1.5"/>'
            + '<circle class="i-cheek" cx="' + (x - 7.5) + '" cy="56" r="2.3"/>'
            + '<circle class="i-cheek" cx="' + (x + 7.5) + '" cy="56" r="2.3"/>';
    }

    function svg(body) {
        return '<svg viewBox="14 16 172 140" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">' + body + '</svg>';
    }

    const ILLUSTRATIONS = {
        // J'évalue : le personnage montre une échelle de douleur.
        eval: () => svg(
            '<circle class="i-pm" cx="140" cy="62" r="44" opacity=".45"/>'
            + '<rect class="i-white" x="122" y="30" width="36" height="104" rx="10"/>'
            + '<rect class="i-g5" x="130" y="40" width="20" height="14" rx="4"/>'
            + '<rect class="i-g4" x="130" y="58" width="20" height="14" rx="4"/>'
            + '<rect class="i-g3" x="130" y="76" width="20" height="14" rx="4"/>'
            + '<rect class="i-g2" x="130" y="94" width="20" height="14" rx="4"/>'
            + '<rect class="i-g1" x="130" y="112" width="20" height="14" rx="4"/>'
            + '<path class="i-pd" d="M160 76 l10 -6 v12 z"/>'
            + person({ x: 72, armR: [104, 80], armL: [56, 110] })
        ),
        // Les solutions : sac de pharmacie et boîte d'orthèse.
        solutions: () => svg(
            '<circle class="i-pm" cx="70" cy="70" r="44" opacity=".45"/>'
            + '<rect class="i-pm" x="132" y="100" width="44" height="48" rx="6"/>'
            + '<rect class="i-p" x="132" y="116" width="44" height="12"/>'
            + '<rect class="i-white" x="140" y="88" width="28" height="14" rx="5"/>'
            + person({ x: 74, bun: true, armR: [100, 104], armL: [54, 112] })
            + '<path class="s-pd" stroke-width="3.5" d="M99 96 q9 -14 18 0"/>'
            + '<rect class="i-pd" x="94" y="96" width="28" height="34" rx="5"/>'
            + '<rect class="i-white" x="105.5" y="104" width="5" height="17" rx="1.5"/>'
            + '<rect class="i-white" x="99.5" y="110" width="17" height="5" rx="1.5"/>'
        ),
        // C'est quoi ? : loupe sur un os, grand point d'interrogation.
        what: () => svg(
            '<circle class="i-pm" cx="132" cy="64" r="42" opacity=".45"/>'
            + '<path class="i-p" d="M120 52 a20 20 0 1 1 30 17 c-6 4 -8 7 -8 13 v4 h-14 v-6 c0 -9 4 -14 11 -19 c4 -3 5 -5 5 -8 a6 6 0 0 0 -12 1 z"/>'
            + '<circle class="i-p" cx="135" cy="98" r="7.5"/>'
            + '<rect class="i-white" x="110" y="128" width="54" height="10" rx="5"/>'
            + '<circle class="i-white" cx="110" cy="128" r="7"/><circle class="i-white" cx="110" cy="138" r="7"/>'
            + '<circle class="i-white" cx="164" cy="128" r="7"/><circle class="i-white" cx="164" cy="138" r="7"/>'
            + person({ x: 62, armR: [92, 92], armL: [44, 112] })
            + '<path class="s-pd" stroke-width="5" d="M95 95 l-6 8"/>'
            + '<circle class="i-pd" cx="102" cy="86" r="13"/>'
            + '<circle class="i-white" cx="102" cy="86" r="9" opacity=".9"/>'
        ),
        // Conseils au quotidien : marche au soleil, gourde, plante.
        daily: () => svg(
            '<circle class="i-sun" cx="160" cy="34" r="16"/>'
            + '<circle class="i-pm" cx="80" cy="76" r="44" opacity=".45"/>'
            + '<path class="s-leaf" stroke-width="3" d="M164 134 v-22"/>'
            + '<ellipse class="i-leaf" cx="156" cy="114" rx="9" ry="5" transform="rotate(-30 156 114)"/>'
            + '<ellipse class="i-leafd" cx="172" cy="110" rx="9" ry="5" transform="rotate(30 172 110)"/>'
            + '<ellipse class="i-leaf" cx="164" cy="102" rx="5" ry="9"/>'
            + '<path class="i-pd" d="M150 132 h28 l-4 18 h-20 z"/>'
            + person({ x: 82, walk: true, bun: true, armL: [62, 98], armR: [104, 106] })
            + '<rect class="i-white" x="102" y="98" width="10" height="20" rx="4"/>'
            + '<rect class="i-p" x="102" y="106" width="10" height="6"/>'
        ),
    };

    /** Un contact arrête net le reflet en cours. */
    function touched() {
        lastTouch = Date.now();
        tiles.forEach((t) => t.classList.remove('shine'));
    }
    document.addEventListener('pointerdown', touched, { passive: true });

    function resetHome() {
        closeDialogs();
        if (document.activeElement) document.activeElement.blur();
        if (currentView === 'video' || vd.anim) {
            // Animation d'entrée ou de sortie en cours : annulée (ses minuteries voient que le numéro a changé).
            vd.seq++;
            vd.anim = false;
            $('view-video').classList.remove('closing');
            clearClip($('view-video'));
            stopVideo();
            show(vd.under);
        }
        if (currentView === 'quiz' || qz.anim) { qzStopAuto(); subReset('quiz', qz); show('ehub'); }
        if (currentView === 'bilan' || bl.anim) { blStop(); bl.ans = {}; subReset('bilan', bl); show('ehub'); }
        if (currentView === 'ehub' || ev.anim) { subReset('ehub', ev); show('symptom'); }
        if (currentView === 'vlist' || vl.anim) { subReset('vlist', vl); show('symptom'); }
        if (currentView === 'faq' || faq.anim) { faqStopVideos(); subReset('faq', faq); show('symptom'); }
        if (currentView === 'symptom') closeDetail(true);
    }

    function enterHome() {
        clearInterval(claimTimer);
        claim = null;
        state.mode = 'public';
        state.proToken = null;
        lastActivity = Date.now();
        renderHome();
        show('home');
        resetHome();
        playIntro();
        startHomeMotion();
    }

    /* ===================== SIGNE DE VIE ===================== */

    function setOnline(on) {
        state.online = on;
        $('offline').hidden = on;
    }

    function heartbeat() {
        if (!state.token) return;

        api('GET', '/device')
            .then(({ status, data }) => {
                if (status === 401) {
                    // Détaché depuis le CMS ou kiosque supprimé.
                    enterLock();
                    return;
                }
                if (status !== 200) return;
                setOnline(true);
                state.lastSeen = new Date();
                state.device = data.device;
                state.kiosk = data.kiosk;
                state.settings = data.settings || state.settings;
                save();
                renderHome();
                applySettings();
                // Nouvelle version sur le serveur, ou « Recharger » demandé depuis le CMS.
                if (data.reload) markUpdate('reload');
                else if (data.app_version && data.app_version !== PAGE_VERSION) markUpdate(data.app_version);
                tryUpdate();
            })
            .catch(() => setOnline(false));
    }

    window.addEventListener('online', () => { setOnline(true); heartbeat(); });
    window.addEventListener('offline', () => setOnline(false));
    // Toutes les ~60 s, décalé au hasard de 0 à 10 s par écran : après une coupure ou un déploiement,
    // les écrans ne rappellent pas le serveur tous dans la même seconde.
    (function beat() {
        setTimeout(() => { heartbeat(); beat(); }, HEARTBEAT_MS + Math.random() * 10000);
    })();

    /* ===================== MISE À JOUR (comme Ctrl + F5) =====================
     * L'écran tourne des jours sans recharger sa page. À chaque signe de vie, le serveur donne sa version :
     * si elle diffère (ou si « Recharger » a été demandé dans le CMS), l'écran attend un moment calme —
     * mode client, accueil ou veille, aucune fenêtre ouverte, personne ne l'a touché depuis 30 s —
     * puis vide ses caches, met à jour le service worker et recharge la page. Le mode Pro n'est jamais coupé :
     * la mise à jour se fait à son retour au mode client. Le rattachement (jeton) est gardé dans le stockage local.
     * Garde-fou : une même version n'est retentée qu'après 10 min (mise à jour qui échoue = pas de boucle).
     */
    const UPDATE_IDLE_MS = 30 * 1000;
    const UPDATE_RETRY_MS = 10 * 60 * 1000;
    const UPDATE_KEY = 'pharma.update';
    let pendingUpdate = null;
    let updating = false;

    function markUpdate(target) {
        if (target === 'reload') { pendingUpdate = 'reload'; return; }
        if (pendingUpdate === 'reload') return;
        try {
            const last = JSON.parse(localStorage.getItem(UPDATE_KEY) || 'null');
            if (last && last.v === target && Date.now() - last.at < UPDATE_RETRY_MS) return;
        } catch (e) { /* stockage illisible : on tente */ }
        pendingUpdate = target;
    }

    function calmForUpdate() {
        if (state.mode !== 'public' || document.hidden) return false;
        if (Date.now() - lastActivity < UPDATE_IDLE_MS) return false;
        if (screensaverOn) return true;
        return currentView === 'home' && !anyDialogOpen();
    }

    function tryUpdate() {
        if (!pendingUpdate || updating || !navigator.onLine || !calmForUpdate()) return;
        updating = true;
        try { localStorage.setItem(UPDATE_KEY, JSON.stringify({ v: pendingUpdate, at: Date.now() })); } catch (e) { /* idem */ }
        const steps = [];
        if ('caches' in window) {
            steps.push(caches.keys().then((keys) => Promise.all(keys.filter((k) => k.startsWith('pharma-')).map((k) => caches.delete(k)))));
        }
        if ('serviceWorker' in navigator) {
            steps.push(navigator.serviceWorker.getRegistration(BASE + '/sw.js').then((reg) => reg && reg.update()));
        }
        // Au plus 8 s de préparation : la page est de toute façon relue sur le réseau (Cache-Control: no-cache).
        const ready = Promise.race([Promise.allSettled(steps), new Promise((r) => setTimeout(r, 8000))]);
        ready.then(() => window.location.reload());
    }

    /* ===================== INACTIVITÉ ===================== */

    /*
     * Mode client (public) :
     *   - page secondaire (fenêtre ouverte…) sans contact pendant home_return_minutes → retour à l'accueil,
     *     sauf si une vidéo y est en cours de lecture ;
     *   - accueil sans contact pendant screensaver_minutes → vidéo plein écran (si une vidéo est définie).
     * Mode Pro (privé) : 5 min sans contact → compte à rebours 10 s → mode client.
     * Délais du mode client réglables par pharmacie dans le CMS (sinon réglages communs).
     */
    let lastActivity = Date.now();
    let countdown = null;
    let screensaverOn = false;

    function settings() { return Object.assign({}, DEFAULT_SETTINGS, state.settings || {}); }
    function anyDialogOpen() { return Array.from(document.querySelectorAll('.backdrop')).some((d) => !d.hidden); }

    function onSubPage() { return anyDialogOpen() || ['symptom', 'vlist', 'faq', 'ehub', 'quiz', 'bilan', 'video'].includes(currentView); }

    function watchingVideo() {
        return Array.from(document.querySelectorAll('.view.on video, .backdrop:not([hidden]) video'))
            .some((v) => v.id !== 'scan-video' && !v.paused && !v.ended);
    }

    function activity(e) {
        lastActivity = Date.now();
        // Dans la fenêtre du compte à rebours, ses boutons décident (« Quitter maintenant » doit rester touchable).
        if (countdown && !(e && e.target && e.target.closest && e.target.closest('#dlg-countdown .dialog'))) stopCountdown();
    }
    ['pointerdown', 'keydown'].forEach((ev) => document.addEventListener(ev, activity, true));

    function idleTick() {
        if (!state.token || document.hidden) return;
        const idle = Date.now() - lastActivity;

        if (state.mode === 'private') {
            if (countdown) return;
            if (idle >= PRIVATE_IDLE_MS) startCountdown();
            return;
        }

        // Mise à jour en attente : faite dès que l'écran est au calme (voir « Mise à jour »).
        if (pendingUpdate) tryUpdate();

        if (screensaverOn) return;
        const cfg = settings();

        if (onSubPage()) {
            if (!watchingVideo() && idle >= cfg.home_return_minutes * 60000) {
                resetHome();
                // Le délai de l'économiseur repart de l'arrivée sur l'accueil.
                lastActivity = Date.now();
            }
            return;
        }

        if (cfg.screensaver_url && idle >= cfg.screensaver_minutes * 60000) maybeShowScreensaver();
    }
    setInterval(idleTick, 1000);

    /* ---------- Économiseur ----------
     * La vidéo est prête AVANT d'en avoir besoin :
     *  1. dès que les réglages arrivent, l'élément vidéo charge la vidéo (adresse S3) ;
     *  2. en parallèle, l'écran télécharge le fichier entier (/api/pharma/device/screensaver, même domaine)
     *     et le range dans le cache « pharmamedia » ; ensuite il la lit depuis ce cache (via le service worker,
     *     adresse BASE/__saver/<nom>) : plus de réseau, et l'économiseur marche même hors ligne ;
     *  3. nouvelle vidéo dans le CMS = nouveau nom de fichier sur S3 → nouveau téléchargement, l'ancienne est effacée ;
     *  4. le temps venu, l'économiseur ne démarre que si la vidéo peut être lue d'un trait (saver.ready) :
     *     sinon il attend qu'elle le soit, même si le délai est déjà passé.
     * Erreur : on réessaie plus tard au lieu d'abandonner l'économiseur.
     */
    const SAVER_CACHE = 'pharmamedia';
    const saver = { url: null, src: null, ready: false, cached: false, downloading: null, retryAt: 0, primedAt: 0 };
    const saverKey = (url) => BASE + '/__saver/' + encodeURIComponent(String(url).split('?')[0].split('/').pop());
    const swControlled = () => 'serviceWorker' in navigator && !!navigator.serviceWorker.controller && 'caches' in window;

    function applySettings() {
        const url = settings().screensaver_url;
        if (!url) {
            saver.url = null;
            setSaverSrc(null);
            hideScreensaver();
            clearSaverCache(null);
            return;
        }
        if (url !== saver.url) {
            saver.url = url;
            prepareSaver();
        }
    }

    function setSaverSrc(src, cached) {
        const video = $('ss-video');
        saver.ready = false;
        saver.src = src;
        saver.cached = !!cached;
        if (!src) { video.removeAttribute('src'); video.load(); return; }
        if (video.getAttribute('src') === src && !video.error) { checkSaverReady(); return; }
        video.src = src;
        video.load();
    }

    async function prepareSaver() {
        const url = saver.url;
        if (!url) return;
        if (swControlled()) {
            try {
                const cache = await caches.open(SAVER_CACHE);
                if (await cache.match(saverKey(url))) {
                    if (!screensaverOn) setSaverSrc(saverKey(url), true);
                    clearSaverCache(url);
                    return;
                }
            } catch (e) { /* cache indisponible : lecture directe */ }
        }
        if (!screensaverOn) setSaverSrc(url, false);
        downloadSaver(url);
    }

    /** Fichier entier dans le cache, puis bascule sur la copie locale (si l'économiseur n'est pas affiché). */
    function downloadSaver(url) {
        if (!swControlled() || !state.token || saver.downloading === url) return;
        saver.downloading = url;
        fetch(BASE + '/api/pharma/device/screensaver', { headers: { 'X-Device-Token': state.token }, cache: 'no-store' })
            .then((resp) => {
                if (!resp.ok) throw new Error('HTTP ' + resp.status);
                return caches.open(SAVER_CACHE).then((cache) => cache.put(saverKey(url), new Response(resp.body, {
                    headers: { 'Content-Type': resp.headers.get('Content-Type') || 'video/mp4', 'Content-Length': resp.headers.get('Content-Length') || '' },
                })));
            })
            .then(() => {
                if (saver.url !== url) return;
                clearSaverCache(url);
                if (!screensaverOn) setSaverSrc(saverKey(url), true);
            })
            .catch(() => { saver.retryAt = Date.now() + 10 * 60 * 1000; })
            .finally(() => { if (saver.downloading === url) saver.downloading = null; });
    }

    /** Ne garde que la vidéo courante (keep = son adresse ; null = tout effacer). */
    function clearSaverCache(keep) {
        if (!('caches' in window)) return;
        caches.open(SAVER_CACHE).then((cache) => cache.keys().then((reqs) => Promise.all(reqs
            .filter((r) => !keep || new URL(r.url).pathname !== new URL(saverKey(keep), location.href).pathname)
            .map((r) => cache.delete(r))))).catch(() => {});
    }

    /** Lisible d'un trait : tout est là (copie locale) ou le navigateur l'annonce (canplaythrough). */
    function checkSaverReady() {
        const v = $('ss-video');
        saver.ready = !!saver.src && (v.readyState >= 4 || (saver.cached && v.readyState >= 3));
        return saver.ready;
    }

    ['canplay', 'canplaythrough', 'loadeddata'].forEach((ev) => $('ss-video').addEventListener(ev, checkSaverReady));
    // Dès que la vidéo est connue, on la fait avancer une fois (voir primeSaver) : prête bien avant le délai.
    $('ss-video').addEventListener('loadedmetadata', () => primeSaver());

    /** iPad : Safari ne précharge pas une vidéo en pause ; une lecture muette et invisible la fait charger. Au plus toutes les 15 s. */
    function primeSaver() {
        const v = $('ss-video');
        if (screensaverOn || !saver.src || !v.paused || v.readyState >= 4 || Date.now() - saver.primedAt < 15000) return;
        saver.primedAt = Date.now();
        v.play().then(() => { if (!screensaverOn) v.pause(); }).catch(() => {});
    }

    /** Appelé chaque seconde quand le délai est passé : démarre si prête, sinon pousse le chargement. */
    function maybeShowScreensaver() {
        if (checkSaverReady()) { showScreensaver(); return; }
        primeSaver();
        if (!saver.cached && saver.url && !saver.downloading && Date.now() > saver.retryAt) downloadSaver(saver.url);
    }

    function showScreensaver() {
        const ss = $('screensaver');
        const video = $('ss-video');
        if (!saver.src) return;
        screensaverOn = true;
        ss.hidden = false;
        video.currentTime = 0;
        video.play().then(() => {
            requestAnimationFrame(() => ss.classList.add('on'));
        }).catch(() => hideScreensaver());
    }

    function hideScreensaver() {
        if (!screensaverOn) return;
        screensaverOn = false;
        const ss = $('screensaver');
        ss.classList.remove('on');
        $('ss-video').pause();
        ss.hidden = true;
        // Téléchargée pendant l'affichage : on passe maintenant à la copie locale.
        if (saver.url && !saver.cached && swControlled()) prepareSaver();
    }

    // Copie locale illisible → lecture directe ; lecture directe en échec → nouvel essai dans 1 min.
    $('ss-video').addEventListener('error', () => {
        hideScreensaver();
        saver.ready = false;
        if (saver.cached && saver.url) {
            clearSaverCache(null);
            setSaverSrc(saver.url, false);
        } else if (saver.url) {
            const url = saver.url;
            setTimeout(() => { if (saver.url === url && !screensaverOn) { saver.src = null; prepareSaver(); } }, 60 * 1000);
        }
    });

    $('screensaver').addEventListener('pointerdown', (e) => {
        // Le toucher qui réveille l'écran ne doit rien déclencher derrière.
        e.stopPropagation();
        e.preventDefault();
        hideScreensaver();
        lastActivity = Date.now();
        touched();
    });

    /* ---------- Mode Pro ---------- */

    function enterPrivate() {
        stopScan();
        closeDialogs();
        hideScreensaver();
        state.mode = 'private';
        lastActivity = Date.now();
        proReset();
        show('private');
        proHomeEnter();
    }

    function enterPublic() {
        stopCountdown();
        enterHome();
    }

    $('pro-quit').addEventListener('click', enterPublic);

    function startCountdown() {
        let left = PRIVATE_COUNTDOWN_S;
        closeDialogs();
        const ring = $('cd-ring');
        const num = $('count-num');
        const paint = () => {
            num.textContent = Math.max(0, left);
            num.classList.remove('tick');
            void num.offsetWidth;
            num.classList.add('tick');
            ring.classList.toggle('urgent', left <= 3);
        };
        // L'anneau se vide d'un seul mouvement sur toute la durée.
        ring.style.setProperty('--cd-dur', PRIVATE_COUNTDOWN_S + 's');
        ring.classList.remove('run');
        void ring.offsetWidth;
        ring.classList.add('run');
        paint();
        openDialog('dlg-countdown');
        countdown = setInterval(() => {
            left -= 1;
            paint();
            if (left <= 0) enterPublic();
        }, 1000);
    }

    function stopCountdown() {
        if (!countdown) return;
        clearInterval(countdown);
        countdown = null;
        hideDialog($('dlg-countdown'));
        $('cd-ring').classList.remove('run', 'urgent');
    }
    $('count-stay').addEventListener('click', stopCountdown);
    $('count-quit').addEventListener('click', enterPublic);

    /* ---------- Lecture de la carte QR pharmacien ---------- */

    let scan = null;

    function openScan() {
        if (state.mode !== 'public') return;
        closeDialogs();
        $('scan-error').textContent = '';
        $('scan-msg').textContent = 'Démarrage de la caméra…';
        openDialog('dlg-scan');

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            $('scan-msg').textContent = '';
            $('scan-error').textContent = 'Caméra indisponible : la page doit être ouverte en HTTPS.';
            return;
        }

        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 1280 }, height: { ideal: 960 } }, audio: false })
            .then((stream) => {
                // Fenêtre refermée pendant la demande d'autorisation.
                if ($('dlg-scan').hidden) { stream.getTracks().forEach((t) => t.stop()); return; }
                const video = $('scan-video');
                video.srcObject = stream;
                video.play().catch(() => {});
                scan = { stream, canvas: document.createElement('canvas'), last: '', lastAt: 0, busy: false, raf: 0, nextAt: 0 };
                scan.detector = 'BarcodeDetector' in window ? new window.BarcodeDetector({ formats: ['qr_code'] }) : null;
                $('scan-msg').textContent = 'Recherche du QR…';
                scan.raf = requestAnimationFrame(scanFrame);
            })
            .catch((err) => {
                $('scan-msg').textContent = '';
                $('scan-error').textContent = err && err.name === 'NotAllowedError'
                    ? 'Accès à la caméra refusé. Autorisez la caméra pour ce site dans les réglages.'
                    : 'Impossible d\'ouvrir la caméra.';
            });
    }

    function stopScan() {
        if (!scan) return;
        cancelAnimationFrame(scan.raf);
        scan.stream.getTracks().forEach((t) => t.stop());
        $('scan-video').srcObject = null;
        scan = null;
    }

    /* ~8 images analysées par seconde : assez pour une lecture immédiate, sans chauffer la tablette. */
    function scanFrame(now) {
        if (!scan) return;
        scan.raf = requestAnimationFrame(scanFrame);
        const video = $('scan-video');
        if (scan.busy || now < scan.nextAt || video.readyState < 2) return;
        scan.nextAt = now + 120;
        scan.busy = true;

        readQr(video)
            .then((text) => { if (text) onQr(text); })
            .catch(() => {})
            .finally(() => { if (scan) scan.busy = false; });
    }

    function readQr(video) {
        if (scan.detector) {
            return scan.detector.detect(video).then((codes) => (codes[0] ? codes[0].rawValue : null));
        }
        const w = 480;
        const h = Math.round(w * video.videoHeight / video.videoWidth) || 360;
        const canvas = scan.canvas;
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        ctx.drawImage(video, 0, 0, w, h);
        const found = window.jsQR ? jsQR(ctx.getImageData(0, 0, w, h).data, w, h, { inversionAttempts: 'dontInvert' }) : null;
        return Promise.resolve(found ? found.data : null);
    }

    function onQr(text) {
        // Le même QR refusé n'est pas renvoyé en boucle au serveur.
        if (text === scan.last && Date.now() - scan.lastAt < 3000) return;
        scan.last = text;
        scan.lastAt = Date.now();

        if (!text.startsWith(KEY_PREFIX)) {
            $('scan-error').textContent = 'Ce QR n\'est pas une carte pharmacien.';
            return;
        }
        $('scan-msg').textContent = 'Vérification…';
        unlockPrivate({ key: text });
    }

    function unlockPrivate(body) {
        api('POST', '/device/private', body)
            .then(({ status, data }) => {
                if (status === 401) { stopScan(); enterLock(); return; }
                if (status !== 200) {
                    $('scan-msg').textContent = 'Recherche du QR…';
                    $('scan-error').textContent = status === 429 ? 'Trop d\'essais, patientez une minute.' : firstError(data, 'Carte refusée.');
                    return;
                }
                setOnline(true);
                state.proToken = data.pro_token || null;
                enterPrivate();
            })
            .catch(() => { $('scan-error').textContent = 'Connexion requise pour passer en mode Pro.'; });
    }

    if ($('scan-dev')) $('scan-dev').addEventListener('click', () => unlockPrivate({ dev: true }));

    /* ===================== MENU DU PERSONNEL : appui long 5 s sur le logo, puis code ===================== */

    const ring = $('press-ring');
    const arc = $('press-arc');
    const CIRC = 2 * Math.PI * 34;
    arc.style.strokeDasharray = CIRC;
    let press = null;

    function cancelPress() {
        if (!press) return;
        cancelAnimationFrame(press.raf);
        press = null;
        ring.hidden = true;
    }

    /**
     * Appui long sur un élément : l'anneau de progression n'apparaît qu'après `ringAfter` ms,
     * pour ne rien suggérer aux clients qui touchent par hasard.
     */
    function onLongPress(el, duration, ringAfter, callback) {
        el.addEventListener('pointerdown', (e) => {
            press = { x: e.clientX, y: e.clientY, start: performance.now(), raf: 0 };
            ring.style.left = e.clientX + 'px';
            ring.style.top = e.clientY + 'px';

            const tick = (now) => {
                if (!press) return;
                const elapsed = now - press.start;
                if (elapsed > ringAfter) {
                    ring.hidden = false;
                    arc.style.strokeDashoffset = CIRC * (1 - Math.min(1, (elapsed - ringAfter) / (duration - ringAfter)));
                }
                if (elapsed >= duration) {
                    cancelPress();
                    callback();
                    return;
                }
                press.raf = requestAnimationFrame(tick);
            };
            press.raf = requestAnimationFrame(tick);
        });
    }
    document.addEventListener('pointermove', (e) => {
        if (press && Math.hypot(e.clientX - press.x, e.clientY - press.y) > 12) cancelPress();
    });
    ['pointerup', 'pointercancel'].forEach((ev) => document.addEventListener(ev, cancelPress));

    onLongPress($('private-target'), PRIVATE_PRESS_MS, 300, () => openScan());

    /* ===================== VERROUS DU NAVIGATEUR ===================== */

    document.addEventListener('contextmenu', (e) => e.preventDefault());
    document.addEventListener('dragstart', (e) => e.preventDefault());
    document.addEventListener('selectstart', (e) => e.preventDefault());
    // iOS ignore user-scalable=no : on bloque aussi le pincement.
    document.addEventListener('gesturestart', (e) => e.preventDefault());
    // Zoom à deux doigts bloqué en CSS (touch-action sur body) : pas d'écouteur touchmove non passif
    // sur tout le document, qui obligerait chaque défilement au doigt à attendre le JavaScript.

    // Écran toujours allumé ; le verrou tombe quand la page est masquée, on le redemande à son retour.
    let wakeLock = null;
    function keepAwake() {
        if (!('wakeLock' in navigator) || document.visibilityState !== 'visible') return;
        navigator.wakeLock.request('screen').then((lock) => { wakeLock = lock; }).catch(() => {});
    }
    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible') {
            keepAwake();
            heartbeat();
        }
    });
    // Certains navigateurs exigent un geste avant d'accorder le verrou.
    document.addEventListener('pointerdown', () => { if (!wakeLock || wakeLock.released) keepAwake(); });

    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register(BASE + '/sw.js', { scope: BASE || '/' }).catch(() => {});
    }

@include('pharma.pro.script')

    /* ===================== DÉMARRAGE ===================== */

    buildMosaic();
    buildProHome();
    load();
    applySettings();
    setOnline(navigator.onLine);
    if (state.token) {
        // Affiché tout de suite depuis la copie locale (hors ligne aussi), confirmé par le serveur ensuite.
        enterHome();
        heartbeat();
    } else {
        enterLock();
    }
    keepAwake();
})();
</script>
</body>
</html>
