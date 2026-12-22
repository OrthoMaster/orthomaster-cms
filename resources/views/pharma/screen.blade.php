<!doctype html>
<html lang="fr" @if (!empty($banner)) style="--bn-bg: {{ $banner['bg'] }}; --bn-fg: {{ $banner['fg'] }}" @endif>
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
        /* Même idée pour les autres écrans : la bande prend la couleur du bas de l'écran affiché —
           jaune du bandeau sur l'accueil, couleur de la catégorie sur ses écrans — jamais un bleu qui dépasse. */
        html:has(body.has-banner[data-view="home"]), html:has(body.has-banner[data-view="home"]) body { background: var(--bn-bg, #F5C518); }
        html:has(#view-symptom.on), html:has(#view-symptom.on) body { background: var(--cat-c1, #0E2841); }
        html:has(.sub-view.on), html:has(.sub-view.on) body { background: var(--cat-bg, #0E2841); }
        /* Passage accueil ↔ catégorie : la bande change de couleur pendant l'animation, pas après (classe bg-cat). */
        html:has(body.bg-cat[data-view]), html:has(body.bg-cat[data-view]) body { background: var(--cat-c1, #0E2841); }
        html, body { transition: background-color .45s ease; }
        /* Vidéo et économiseur : tout en noir, bandeau compris (déclaré en dernier : l'emporte sur les règles ci-dessus). */
        html:has(#view-video.on), html:has(#view-video.on) body,
        html:has(#screensaver.on), html:has(#screensaver.on) body { background: #000; }
        html:has(#screensaver.on) #app-foot, html:has(#view-video.on) #app-foot { visibility: hidden; }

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

        /* Conteneur mesuré : la taille des cartes (carrées) se calcule sur la place libre, en largeur comme en hauteur. */
        .home-main { flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; container-type: size; padding-bottom: 1.8rem; }
        .home-grid {
            --gap: 1.1rem; --head-h: 5.2rem;
            --sz: min(calc((100cqw - 2 * var(--edge) - (var(--cols, 5) - 1) * var(--gap)) / var(--cols, 5)),
                      calc((100cqh - var(--head-h) - 1.2rem - (var(--rows, 2) - 1) * var(--gap)) / var(--rows, 2)));
            width: calc(var(--cols, 5) * var(--sz) + (var(--cols, 5) - 1) * var(--gap));
            display: flex; flex-direction: column;
        }
        /* Titre à gauche, consigne à droite, alignés sur les bords de la grille et sur la même ligne de base. */
        .home-head { height: var(--head-h); flex: none; display: flex; align-items: baseline; padding-top: .9rem; justify-content: space-between; gap: 1rem; }
        .home-head h1 { margin: 0; font-size: 3rem; line-height: 1.1; font-weight: 700; color: var(--text); white-space: nowrap; }
        .home-head p { margin: 0; font-size: 1.3rem; font-weight: 500; color: var(--text-2); white-space: nowrap; }

        /*
         * --- Accueil : jusqu'à dix symptômes, tous visibles sans geste. Une rangée jusqu'à 5 cartes ; au-delà,
         * deux rangées (5 en haut et 5 en bas pour 10 ; 5 et 4, centrées, pour 9…). Largeur commune : --cols par rangée.
         */
        .mosaic { display: flex; flex-direction: column; gap: var(--gap); }
        .mosaic-row { display: flex; justify-content: center; gap: var(--gap); }
        .tile {
            position: relative; display: flex; flex-direction: column; min-width: 0; min-height: 0; padding: 0; border: 0;
            flex: none; width: var(--sz); height: var(--sz);
            border-radius: 1.6rem; background: var(--c1); text-align: left; overflow: hidden; isolation: isolate;
            transition: transform .15s ease;
            /* Thème sombre : cartes à plat, sans ombre (la couleur suffit à les détacher du fond). */
        }
        .tile:active { transform: scale(.985); }
        /* clip-path en plus d'overflow : Chrome laisse parfois dépasser une image zoomée pendant une transformation. */
        .art { position: relative; flex: 1; min-height: 0; overflow: hidden; isolation: isolate; clip-path: inset(0); }
        .art-media { position: absolute; inset: 0; }
        /* Visuels détourés (sans fond) posés sur la couleur de la carte, entiers et centrés. */
        .art-media img { width: 100%; height: 100%; object-fit: contain; display: block; }
        .tile .art-media { inset: 1.2rem 1.2rem 0; }
        /* Plusieurs images : elles se relaient en fondu ; un GIF s'anime tout seul. */
        .art-media .frame { position: absolute; inset: 0; opacity: 0; transition: opacity 1.2s ease; }
        .art-media .frame.on { opacity: 1; }
        .art-media .frame.on img { animation: slow-zoom 9s ease-out both; }
        @keyframes slow-zoom { from { transform: scale(1); } to { transform: scale(1.06); } }
        /* Titre seul, sur une ligne : les images d'une même rangée gardent la même hauteur. */
        .tile-cap { flex: none; padding: .85rem 1.15rem 1rem; }
        .tile-cap h2 { margin: 0; font-size: 1.3rem; line-height: 1.2; font-weight: 700; color: #FFFFFF; text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            text-shadow: 0 1px 2px rgba(14, 40, 65, .28); }
        .tile-cap { padding: .9rem 1rem 1.15rem; }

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
        /* Pictogramme du symptôme (trait blanc) dans un disque clair, comme sur la planche d'icônes ; il flotte doucement. */
        .art-icon { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; }
        .art-icon .disc { position: relative; width: min(82%, 78cqh, 26rem); aspect-ratio: 1; border-radius: 50%; background: rgba(255, 255, 255, .16);
            display: flex; align-items: center; justify-content: center; }
        .art-icon svg { width: 100%; height: 100%; display: block; }
        .art { container-type: size; }
        .tile .art-icon .disc { animation: icon-float 5s ease-in-out infinite; animation-delay: calc(var(--k, 0) * -.6s); }
        @keyframes icon-float { 50% { transform: translateY(-.35rem); } }
        @media (prefers-reduced-motion: reduce) { .tile .art-icon .disc { animation: none; } }

        /* Pied de page unique, fixe : il ne bouge pas quand on change d'écran ; chaque vue lui réserve sa hauteur. */
        /* Hauteur : petite ligne « version · Proposé par » + bandeau (CMS) s'il est affiché. */
        :root { --foot-meta-h: 1.5rem; --foot-banner-h: 0rem; --foot-h: calc(var(--foot-meta-h) + var(--foot-banner-h)); }
        /* --foot-h est recalculé ici : sur :root, il garderait la valeur sans bandeau. */
        body.has-banner[data-view="home"] { --foot-banner-h: 4rem; --foot-h: calc(var(--foot-meta-h) + var(--foot-banner-h)); }
        #app-foot {
            position: fixed; left: 0; right: 0; bottom: 0; z-index: 30; height: var(--foot-h);
            display: flex; flex-direction: column; color: var(--muted); pointer-events: none;
        }
        #app-foot > * { pointer-events: auto; }
        /* Tout en bas de l'écran, sous le bandeau. */
        /* Avec le bandeau : même fond, texte et logo à la couleur du texte du bandeau. */
        body.has-banner[data-view="home"] .foot-meta { background: var(--bn-bg, #F5C518); }
        body.has-banner[data-view="home"] #app-foot .powered, body.has-banner[data-view="home"] #app-foot .app-ver, body.has-banner[data-view="home"] #app-foot .powered b, body.has-banner[data-view="home"] #app-foot .powered b em { color: var(--bn-fg, #0E2841); }
        body.has-banner[data-view="home"] #app-foot .app-ver { border-right-color: color-mix(in srgb, var(--bn-fg, #0E2841) 35%, transparent); }
        body.has-banner[data-view="home"] #app-foot .powered img { filter: brightness(0); }
        body[data-view="home"] .foot-meta { padding-right: var(--grid-right, var(--edge)); }
        /* Pas de marge de sécurité en bas : sur iPad, la bande sous le pied de page (même couleur, voir html:has) en tient lieu. */
        .foot-meta { order: 2; height: var(--foot-meta-h); flex: none; display: flex; align-items: center; justify-content: flex-end; padding: 0 var(--edge) .2rem; }
        /* Version et signature en petit : discrètes, le bandeau porte le message. */
        #app-foot .powered { gap: .3rem; font-size: .6rem; opacity: .8; }
        #app-foot .powered img { width: 1rem; height: 1rem; }
        #app-foot .powered b { font-size: .66rem; }
        #app-foot .app-ver { margin-right: .3rem; padding-right: .6rem; border-right: 1px solid var(--line); color: var(--muted); font-size: .6rem; font-weight: 500; font-variant-numeric: tabular-nums; letter-spacing: .02em; }
        /* Bandeau d'information : pleine largeur, collé au bas de l'écran (sous les coins arrondis de l'iPad). */
        /* Le bandeau glisse vers le bas quand on quitte l'accueil, remonte quand on y revient (foot-leave / foot-return). */
        #app-foot { transition: transform .5s cubic-bezier(.4, 0, .2, 1); }
        body.foot-leave #app-foot { transform: translateY(100%); }
        body.foot-return[data-view="home"] #app-foot { animation: foot-up .7s cubic-bezier(.22, .8, .24, 1) .5s both; }
        @keyframes foot-up { from { transform: translateY(100%); } to { transform: none; } }
        /* Version et « Proposé par » sur l'accueil seulement : les autres écrans n'ont plus de pied de page. */
        body:not([data-view="home"]) { --foot-meta-h: 0rem; --foot-h: 0rem; }
        body:not([data-view="home"]) .foot-meta { display: none; }
        /* Bandeau sur l'accueil seulement : les écrans secondaires gardent le pied de page discret. */
        body:not([data-view="home"]) .foot-banner { display: none; }
        .foot-banner {
            order: 1; height: var(--foot-banner-h); flex: none; display: flex; align-items: center; justify-content: center; padding: 0 var(--edge);
            background: var(--bn-bg, #F5C518); color: var(--bn-fg, #0E2841);
            font-size: 1.55rem; font-weight: 600; text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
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
        .sub-view.from-card { background: var(--from-bg, var(--card)); }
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
        /* Variante pictogramme : carte à la couleur de la catégorie, ombre douce, disque clair et trait blanc. */
        /* Même dessin que les rubriques de la fiche : disque plein à la couleur de la catégorie, pictogramme dessiné puis flottant. */
        .ev-tile:has(.ev-card.is-icon) { width: 22rem; }
        .ev-card.is-icon { width: 15rem; height: 15rem; border-radius: 50%; background: var(--p); }
        .ev-card.is-icon .disc { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; }
        #view-ehub.open .ev-card.is-icon { animation: dot-float 4.5s ease-in-out calc(1.1s + var(--i, 0) * .15s) infinite; }
        .ev-card.is-icon svg * { stroke-dasharray: 1; stroke-dashoffset: 1; }
        #view-ehub.open .ev-card.is-icon svg * { animation: icon-draw .8s ease-out calc(.55s + var(--i, 0) * .08s) forwards; }
        @media (prefers-reduced-motion: reduce) {
            #view-ehub.open .ev-card.is-icon { animation: none; }
            .ev-card.is-icon svg * { stroke-dasharray: none; animation: none !important; }
        }
        .ev-card.is-icon svg { width: 56%; height: 56%; fill: none; stroke: #FFFFFF; stroke-width: 6.5; stroke-linecap: round; stroke-linejoin: round; }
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
        .qz-img { display: flex; justify-content: center; margin: -1.6rem 0 1rem; }
        .qz-img img { max-width: 100%; max-height: 12rem; border-radius: 1rem; object-fit: contain; }
        .qz-img + .qz-q { min-height: 0; margin-bottom: 1.4rem; }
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

        /*
         * Fiche d'une catégorie et tous ses écrans : fond à la couleur de la catégorie, assombrie pour garder le
         * contraste du texte blanc (variables --cat-* posées par applyCatTheme). Les cartes et filets en dérivent.
         */
        .sub-view {
            --bg: var(--cat-bg, #0E2841); --card: var(--cat-card, #1A3757); --raised: var(--cat-raised, #22405F); --line: var(--cat-line, #2B4A6B);
            --text-2: rgba(255, 255, 255, .86); --muted: rgba(255, 255, 255, .68);
        }
        /* Fiche : fond navy, cadre de l'écran à la couleur de la catégorie. */
        #view-symptom { flex-direction: column; background: var(--bg); }
        /* Cadre : une ombre pleine autour d'un rectangle aux coins arrondis, posé à .7rem du bord (coins intérieurs ronds). */
        /* En haut, le cadre passe sous la barre d'état d'iOS (heure, batterie) : il s'épaissit de sa hauteur (--sat). */
        #view-symptom::after {
            content: ''; position: fixed; inset: calc(.7rem + var(--sat)) .7rem .7rem; z-index: 5; pointer-events: none;
            border-radius: 1.6rem; box-shadow: 0 0 0 4rem var(--p);
        }
        /* Retour à gauche, titre et sous-titre centrés sur l'écran, progression (quiz, bilan) à droite. */
        .sy-top { flex: none; display: grid; grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr); align-items: center; gap: 1.25rem; padding: 2.6rem var(--edge) .4rem; }
        .sy-top > .sy-back { justify-self: start; }
        .sy-top > .qz-prog { justify-self: end; }
        .sy-back {
            flex: none; display: inline-flex; align-items: center; gap: .5rem; min-height: 3.25rem; padding: 0 1.2rem 0 .9rem;
            border: 1px solid var(--line); border-radius: 999px; background: var(--card); color: var(--text); font-size: .95rem; font-weight: 600;
        }
        .sy-back:active { background: var(--raised); }
        .sy-back svg { width: 1.3rem; height: 1.3rem; }
        .sy-head { grid-column: 2; min-width: 0; max-width: 46rem; text-align: center; }
        .sy-head h1 { margin: 0; font-size: 2.5rem; line-height: 1.1; font-weight: 700; color: var(--text); }
        .sy-head p { margin: .3rem 0 0; font-size: 1.15rem; color: var(--text-2); }
        .sy-head p:empty { display: none; }
        /* Fiche : une seule rangée de rubriques, place pour un titre plus bas et plus grand. */
        /* Retour à la même hauteur que sur les écrans suivants ; seul le titre descend. */
        #view-symptom .sy-top { padding-top: 2.6rem; align-items: start; }
        #view-symptom .sy-back { margin-top: var(--sy-back-y, .78rem); }
        #view-symptom .sy-head { margin-top: 2.9rem; }
        #view-symptom .sy-head h1 { font-size: 3.2rem; }
        #view-symptom .sy-head p { margin-top: .45rem; font-size: 1.35rem; }

        /* Les quatre rubriques en grille 2 × 2, au centre de l'écran. */
        .sy-stage { flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; padding: 0 var(--edge); }
        .sy-grid { display: flex; align-items: flex-start; justify-content: center; gap: 1.2rem; }
        /* Quatre rubriques côte à côte : pictogramme dans un disque à la couleur de la catégorie, titre et légende dessous. */
        .sy-cat {
            display: flex; flex-direction: column; align-items: center; gap: .8rem; width: 15.5rem; padding: .25rem;
            border: 0; border-radius: 1.6rem; background: none; text-align: center; color: var(--text);
        }

        /* --- Entrée de la fiche : chaque élément arrive à son tour, rien n'apparaît d'un bloc. ---
           Délais : retour (0 s) → titre (.05 s) → sous-titre (.12 s) → rubriques (.18 s, puis +.08 s chacune) ;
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
        #view-symptom.open .sy-head h1 { transition-delay: .05s; }
        #view-symptom.open .sy-head p { transition-delay: .12s; }
        #view-symptom.open .sy-cat { --d: .18s; transition-delay: var(--d); }
        #view-symptom.open .sy-cat:nth-child(2) { --d: .26s; }
        #view-symptom.open .sy-cat:nth-child(3) { --d: .34s; }
        #view-symptom.open .sy-cat:nth-child(4) { --d: .42s; }
        #view-symptom.open .sy-illo > * { transition-delay: calc(var(--d) + .14s); }
        #view-symptom.open .sy-txt { transition-delay: calc(var(--d) + .2s); }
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
            transition: transform var(--zoom-ms, 700ms) cubic-bezier(.4, 0, .2, 1), border-radius var(--zoom-ms, 700ms) ease, background-color var(--zoom-ms, 700ms) ease;
        }
        #sy-zoom .art-media { transition: opacity .45s ease; transform: none; }
        #sy-zoom.go .art-media { opacity: 0; }

        /* Emplacement d'image de la rubrique : illustration par défaut, photo du CMS plus tard. */
        .sy-illo { flex: none; width: 12.5rem; aspect-ratio: 1; border-radius: 1.1rem; background: var(--pl); overflow: hidden; display: flex; align-items: flex-end; justify-content: center; }
        .sy-illo svg { width: 100%; height: 100%; display: block; }
        /* Variante pictogramme : carré à la couleur de la catégorie, disque clair, trait blanc. */
        #view-symptom .sy-illo { width: 14rem; border-radius: 50%; }
        /* Entrée : le disque grossit avec un léger rebond, puis le pictogramme se dessine trait par trait ;
           ensuite il flotte doucement, chaque disque à son rythme. */
        #view-symptom .sy-illo { transform: scale(.4); opacity: 0; transition: none; }
        #view-symptom.open .sy-illo { animation: dot-pop .7s cubic-bezier(.34, 1.56, .64, 1) var(--d, .2s) both, dot-float 4.5s ease-in-out calc(var(--d, .2s) + .7s) infinite; }
        @keyframes dot-pop { from { transform: scale(.4); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        @keyframes dot-float { 0%, 100% { transform: translateY(0); opacity: 1; } 50% { transform: translateY(-.45rem); opacity: 1; } }
        #view-symptom .sy-illo.is-icon svg * { stroke-dasharray: 1; stroke-dashoffset: 1; }
        #view-symptom.open .sy-illo.is-icon svg * { animation: icon-draw .8s ease-out calc(var(--d, .2s) + .3s) forwards; }
        @keyframes icon-draw { to { stroke-dashoffset: 0; } }
        /* Retour depuis un écran suivant : la fiche réapparaît (display) sans rejouer l'entrée, les disques flottent. */
        #view-symptom.settled .sy-illo { opacity: 1; transform: none; animation: dot-float 4.5s ease-in-out infinite; animation-delay: calc(var(--d, .2s) * -3); }
        #view-symptom.settled .sy-illo.is-icon svg * { stroke-dashoffset: 0; animation: none; }
        @media (prefers-reduced-motion: reduce) {
            #view-symptom .sy-illo, #view-symptom.open .sy-illo { animation: none; transform: none; opacity: 1; }
            #view-symptom .sy-illo.is-icon svg * { stroke-dasharray: none; animation: none; }
        }
        .sy-illo.is-icon { align-items: center; background: var(--p); }
        .sy-illo.is-icon .disc { width: 100%; aspect-ratio: 1; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .sy-illo.is-icon svg { width: 56%; height: 56%; fill: none; stroke: #FFFFFF; stroke-width: 7; stroke-linecap: round; stroke-linejoin: round; }
        .sy-illo img { width: 100%; height: 100%; object-fit: cover; }
        .sy-txt { display: flex; flex-direction: column; align-items: center; gap: .4rem; min-width: 0; }
        .sy-txt b { font-size: 1.6rem; line-height: 1.15; font-weight: 700; color: var(--text); }
        /* « Les » plus fin et plus petit que le mot qui suit. */
        .sy-txt b small { font-size: .72em; font-weight: 300; }
        .sy-txt span { font-size: .95rem; line-height: 1.4; color: var(--text-2); }
        /* Titre de la fiche : « Mon » / « Ma » en maigre. */
        .sy-head h1 .sy-pre { font-weight: 300; }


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
<body @class(['has-banner' => !empty($banner)])>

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
        {{-- Jusqu'à dix symptômes en cartes carrées (5 + 5), affichés ou masqués dans le CMS. --}}
        <div class="home-grid" id="home-grid">
            <div class="home-head">
                <h1>Où avez-vous mal ?</h1>
                <p>Sélectionnez une fenêtre</p>
            </div>
            <div class="mosaic" id="mosaic"></div>
        </div>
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
            <button type="button" class="sy-cat" data-cat="what"></button>
            <button type="button" class="sy-cat" data-cat="eval"></button>
            <button type="button" class="sy-cat" data-cat="solutions"></button>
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
    <div class="foot-meta">
        <div class="powered">
            {{-- Numéro de version de la page (augmente à chaque mise à jour des écrans). --}}
            <span class="app-ver" title="{{ $version }}">{{ $versionLabel }}</span>
            Proposé par
            <img src="{{ $appLogoWhite }}" alt="" draggable="false">
            <b>OrthoMaster <em>Pharma</em></b>
        </div>
    </div>
    @if (!empty($banner))
        {{-- Bandeau d'information (CMS > Réglages Pharma). --}}
        <div class="foot-banner">{{ $banner['text'] }}</div>
    @endif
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
    /*
     * Symptômes et contenu des rubriques, gérés dans le CMS (Réglages Pharma › Contenu des écrans).
     * { key, title, sub, c1, media, evaluate, evaluateSub, solutions, solutionsSub, cats: { slot: { title, sub } },
     *   content: { eval: { type: 'eval', bilan, quiz: { title, questions } }, solutions|what: { type: 'videos', items },
     *              daily: { type: 'faq', items } } } — une rubrique vide n'a pas de content (l'écran affiche « bientôt »).
     */
    const SYMPTOMS = @json($symptoms);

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

    const SYMPTOM_ICONS = {
        'traumatologie': { vb: '0 0 100 100.0', d: 'M41.2 88.3C40.4 88.2 40.3 88.2 39.5 87.7C37.4 86.7 36.5 85.9 36.0 84.9C35.5 84.1 35.8 84.2 32.6 84.1C29.9 84.1 29.9 84.1 29.5 83.9C29.2 83.7 28.8 83.5 28.6 83.4C27.5 83.1 25.4 81.1 25.0 80.1C24.8 79.9 24.6 79.5 24.4 79.2C24.2 78.8 24.1 78.7 24.1 78.3C24.1 77.9 24.0 77.5 23.9 76.9C23.5 75.7 23.5 74.2 23.8 73.4C24.0 73.1 24.1 72.6 24.1 72.2C24.3 70.9 26.2 68.4 27.8 67.5C29.1 66.8 30.1 66.3 30.6 66.2C31.7 66.0 32.6 65.3 33.4 63.8C33.7 63.3 34.0 62.7 34.1 62.6C34.2 62.4 34.4 62.0 34.5 61.7C34.6 61.5 34.7 61.1 34.9 60.9C35.0 60.7 35.1 60.4 35.2 60.2C35.2 60.0 35.4 59.6 35.6 59.4C35.7 59.1 35.9 58.7 35.9 58.6C35.9 58.4 36.1 58.2 36.2 58.0C36.3 57.8 36.5 57.5 36.6 57.3C36.6 57.1 36.8 56.7 37.0 56.4C37.1 56.1 37.2 55.8 37.2 55.8C37.2 55.7 37.4 55.4 37.5 55.1C37.7 54.8 37.9 54.4 37.9 54.1C38.0 53.9 38.2 53.5 38.3 53.3C38.4 53.1 38.6 52.8 38.6 52.6C38.7 52.4 38.8 52.0 38.9 51.9C39.1 51.7 39.2 51.3 39.3 51.1C39.4 50.8 39.6 50.5 39.7 50.3C39.8 50.2 39.9 49.9 40.0 49.8C40.4 47.8 41.7 47.1 43.3 47.9C43.6 48.1 44.0 48.2 44.5 48.3C45.0 48.3 45.4 48.5 45.9 48.7C47.6 49.5 48.5 49.1 47.9 47.8C47.7 47.4 47.6 47.0 47.5 46.9C47.5 46.8 47.4 46.5 47.2 46.2C47.1 46.0 47.0 45.7 46.9 45.5C46.9 45.4 46.7 45.0 46.6 44.7C46.2 44.0 46.1 43.3 46.4 43.0C46.9 42.6 49.8 42.7 50.8 43.2C51.3 43.4 51.5 43.4 52.6 43.5C53.8 43.5 53.9 43.5 54.5 43.8C55.7 44.4 57.5 44.3 57.8 43.6C57.9 43.5 58.0 43.2 58.1 43.0C58.2 42.8 58.4 42.4 58.5 42.1C58.7 41.8 58.9 41.4 59.0 41.3C59.1 41.2 59.2 40.8 59.3 40.6C59.4 40.3 59.6 39.9 59.7 39.7C59.8 39.5 60.0 39.0 60.2 38.6C60.4 38.2 60.7 37.6 60.9 37.3C61.1 37.0 61.3 36.7 61.3 36.5C61.8 35.0 63.0 33.2 64.6 31.7C66.4 29.9 66.5 29.8 67.6 29.7C68.9 29.6 69.0 29.6 69.8 29.1C71.3 28.1 72.0 27.4 72.4 26.4C72.5 26.2 72.7 25.8 72.8 25.5C73.7 23.9 72.5 21.2 70.5 19.9C69.4 19.2 67.8 19.1 66.8 19.6C64.8 20.7 63.0 20.1 62.8 18.2C62.6 17.3 61.1 15.5 60.1 15.2C59.9 15.1 59.5 14.9 59.2 14.8C58.5 14.4 57.9 14.4 57.1 14.8C56.8 14.9 56.4 15.1 56.1 15.2C55.4 15.3 54.2 16.3 53.9 17.1C53.8 17.2 53.6 17.7 53.5 18.0C53.0 18.9 53.0 21.3 53.4 22.0C53.5 22.2 53.7 22.6 53.8 22.8C53.8 23.0 54.0 23.3 54.1 23.4C54.7 24.4 55.0 25.7 54.7 26.6C54.6 26.9 54.5 27.5 54.5 28.1C54.4 28.9 54.4 29.1 54.2 29.5C54.0 29.7 53.8 30.2 53.8 30.4C53.7 30.6 53.6 31.0 53.4 31.3C53.3 31.5 53.2 31.9 53.1 32.1C53.0 32.4 52.8 32.8 52.0 34.4C51.9 34.7 51.7 35.1 51.7 35.2C51.7 35.3 51.5 35.6 51.4 35.8C51.3 36.0 51.1 36.3 51.0 36.5C51.0 36.7 50.8 37.1 50.6 37.4C50.5 37.7 50.3 38.0 50.3 38.0C50.3 38.1 50.2 38.5 49.9 39.0C48.8 41.3 48.9 41.3 47.7 41.2C46.2 41.2 45.0 40.6 45.3 39.9C45.4 39.7 45.5 39.4 45.5 39.1C45.6 38.7 46.0 37.8 46.5 36.9C46.6 36.7 46.7 36.4 46.8 36.2C46.9 36.0 47.1 35.7 47.1 35.6C47.4 35.1 47.5 34.9 47.9 33.9C48.2 33.4 48.5 32.7 48.7 32.4C48.8 32.0 49.0 31.7 49.0 31.5C49.1 31.4 49.2 31.1 49.3 30.8C49.4 30.6 49.6 30.2 49.7 29.9C49.8 29.6 49.9 29.2 50.1 29.1C50.2 28.9 50.3 28.5 50.4 28.0C50.5 27.6 50.6 27.1 50.7 26.9C51.0 26.3 51.0 26.0 50.7 25.5C50.5 25.2 50.4 24.9 50.4 24.9C50.4 24.8 50.3 24.5 50.1 24.1C49.9 23.7 49.7 23.3 49.7 22.9C49.6 22.6 49.5 22.1 49.3 21.8C49.0 21.0 49.0 18.9 49.3 18.1C49.5 17.8 49.6 17.3 49.7 17.1C49.7 16.5 50.1 15.7 51.0 14.4C51.5 13.6 53.4 11.8 53.8 11.8C53.9 11.8 54.2 11.7 54.5 11.5C54.9 11.2 55.2 11.1 55.6 11.0C56.0 11.0 56.5 10.8 56.7 10.7C57.5 10.3 58.6 10.3 59.4 10.7C59.8 10.8 60.3 11.0 60.6 11.0C61.4 11.1 61.5 11.2 62.2 11.7C63.0 12.2 65.1 14.3 65.4 15.0C65.9 15.9 66.2 16.0 67.3 15.6C68.2 15.3 69.1 15.3 69.9 15.5C70.3 15.7 70.8 15.8 71.2 15.9C71.8 16.0 71.9 16.0 72.6 16.5C74.6 17.9 76.4 20.3 76.6 22.0C76.6 22.5 76.7 23.0 76.7 23.1C76.8 23.6 76.8 24.5 76.7 25.3C76.7 25.6 76.6 26.2 76.6 26.6C76.5 27.4 76.3 27.9 75.6 28.8C75.5 29.1 75.2 29.6 75.0 29.8C74.4 31.0 71.5 33.1 70.5 33.1C70.3 33.1 70.0 33.2 69.6 33.4C69.3 33.6 68.9 33.7 68.6 33.8C67.7 33.9 66.9 34.6 66.2 35.9C66.1 36.1 65.9 36.5 65.8 36.6C65.7 36.7 65.6 37.0 65.5 37.2C65.4 37.4 65.3 37.7 65.1 37.9C65.0 38.1 64.9 38.4 64.8 38.6C64.7 38.8 64.6 39.1 64.5 39.2C64.4 39.4 64.2 39.7 64.1 39.9C64.0 40.2 63.9 40.5 63.8 40.7C63.6 40.9 63.5 41.2 63.4 41.4C63.4 41.6 63.2 41.9 63.1 42.1C63.0 42.2 62.8 42.6 62.7 42.8C62.7 43.0 62.5 43.3 62.4 43.5C62.3 43.6 62.1 43.9 62.0 44.1C62.0 44.3 61.8 44.6 61.7 44.8C61.6 45.0 61.4 45.3 61.4 45.5C61.3 45.6 61.1 46.0 61.0 46.2C60.8 46.5 60.7 46.7 60.7 46.8C60.7 47.1 59.9 48.1 59.2 48.6C58.9 48.8 58.5 48.7 57.9 48.5C57.6 48.4 57.1 48.3 56.3 48.3C55.3 48.2 55.2 48.2 54.7 47.9C54.3 47.7 54.0 47.6 53.3 47.5C51.7 47.3 51.6 47.5 52.3 48.8C53.5 51.0 53.8 51.7 53.8 51.8C53.8 51.9 53.9 52.2 54.1 52.4C54.6 53.3 54.7 54.0 54.5 54.6C54.3 55.2 54.4 55.4 54.8 55.9C55.3 56.5 55.3 57.5 54.8 58.4C54.7 58.6 54.5 59.0 54.5 59.3C54.4 59.5 54.2 59.8 54.1 60.0C54.0 60.1 53.8 60.5 53.8 60.7C53.7 61.0 53.6 61.4 53.4 61.6C53.3 61.8 53.2 62.2 53.1 62.5C53.0 62.7 52.9 63.1 52.8 63.3C52.6 63.5 52.4 64.0 52.4 64.3C52.3 64.6 52.1 65.0 52.0 65.2C51.9 65.5 51.8 65.9 51.7 66.1C51.7 66.4 51.5 66.8 51.4 67.0C51.2 67.3 51.1 67.6 51.0 68.0C51.0 68.3 50.8 68.7 50.7 69.0C50.5 69.3 50.4 69.7 50.3 70.1C50.3 70.5 50.2 71.0 50.0 71.3C49.9 71.6 49.8 71.9 49.9 72.1C50.0 72.5 50.4 73.5 50.7 73.9C50.8 74.2 51.0 74.5 51.0 74.7C51.1 75.0 51.2 75.4 51.4 75.7C52.0 76.7 51.9 81.2 51.4 82.4C51.2 82.8 51.0 83.2 51.0 83.3C50.8 84.2 47.9 87.2 46.8 87.5C46.5 87.6 46.1 87.8 45.9 88.0C45.3 88.3 43.5 88.4 41.2 88.3ZM43.6 84.3C44.9 84.1 45.1 84.0 45.7 83.5C46.8 82.7 47.5 81.8 47.6 81.0C47.7 80.8 47.8 80.3 47.9 80.0C48.3 79.2 48.3 78.6 47.9 77.8C47.8 77.5 47.6 77.0 47.6 76.7C47.5 76.3 47.4 76.1 47.0 75.5C46.4 74.8 46.2 74.5 46.2 74.0C46.2 73.9 46.1 73.5 46.0 73.1C45.8 72.3 45.8 71.7 46.0 71.0C46.1 70.8 46.2 70.2 46.2 69.7C46.3 69.0 46.3 68.7 46.5 68.3C46.7 68.0 46.9 67.6 46.9 67.3C47.0 67.1 47.1 66.7 47.2 66.4C47.4 66.2 47.6 65.7 47.6 65.4C47.7 65.1 47.9 64.7 48.0 64.5C48.1 64.3 48.2 63.8 48.3 63.5C48.4 63.2 48.5 62.8 48.6 62.6C48.7 62.5 48.9 62.1 49.0 61.7C49.1 61.4 49.2 61.0 49.3 60.8C49.5 60.6 49.6 60.3 49.7 60.0C49.7 59.8 49.9 59.4 50.0 59.2C50.1 59.0 50.2 58.6 50.3 58.3C50.4 58.0 50.6 57.6 50.7 57.3C50.9 57.0 51.0 56.6 51.1 56.5C51.1 56.3 51.4 56.0 51.6 55.6C52.2 55.0 52.3 54.7 51.9 54.5C51.1 54.1 50.4 53.9 49.6 53.8C49.1 53.7 48.7 53.6 48.3 53.4C47.9 53.3 47.4 53.2 46.9 53.1C46.4 53.0 46.0 52.9 45.6 52.7C44.8 52.4 43.7 52.3 43.3 52.6C43.1 52.8 42.6 53.7 41.7 55.6C41.5 56.1 41.2 56.8 41.0 57.1C40.8 57.4 40.7 57.7 40.7 57.9C40.6 58.0 40.5 58.3 40.3 58.5C40.2 58.7 40.1 59.1 40.0 59.3C39.9 59.5 39.8 59.9 39.7 60.2C39.2 61.0 38.6 62.3 38.6 62.4C38.6 62.5 38.5 62.9 38.3 63.2C38.1 63.6 37.9 64.1 37.8 64.3C37.7 64.5 37.5 64.8 37.5 64.9C37.4 65.0 37.2 65.3 37.1 65.6C37.0 65.9 36.7 66.4 36.3 66.8C36.0 67.1 35.5 67.7 35.2 68.0C34.2 69.2 33.7 69.6 32.6 69.7C31.4 69.7 29.4 70.8 29.0 71.6C28.9 71.8 28.7 72.1 28.6 72.3C28.5 72.5 28.3 72.8 28.2 73.0C28.2 73.2 28.0 73.5 27.9 73.7C27.5 74.2 27.5 75.9 27.8 76.4C27.9 76.5 28.0 76.9 28.1 77.1C28.4 77.8 28.8 78.5 29.1 78.8C29.9 79.8 32.5 80.7 33.4 80.3C33.6 80.2 33.9 80.1 34.2 80.1C34.5 80.0 34.9 79.9 35.2 79.7C36.6 78.7 38.2 79.5 38.7 81.6C38.8 82.1 40.0 83.5 40.8 84.0C41.5 84.4 42.7 84.5 43.6 84.3Z' },
        'entorses': { vb: '0 0 100 100.0', d: 'M60.9 76.6C59.3 76.5 58.6 76.4 58.1 76.2C57.7 76.0 57.3 75.9 56.9 75.8C56.4 75.8 56.0 75.7 55.6 75.5C55.3 75.4 54.9 75.2 54.6 75.2C54.3 75.1 53.8 75.0 53.5 74.8C53.2 74.7 52.7 74.5 52.2 74.4C51.7 74.4 51.1 74.2 50.7 74.0C49.6 73.6 43.6 73.6 42.7 74.1C42.3 74.2 41.8 74.4 41.4 74.4C41.0 74.5 40.4 74.7 40.2 74.8C39.9 75.0 39.6 75.1 39.4 75.1C39.2 75.2 38.9 75.3 38.6 75.5C38.3 75.6 37.8 75.8 37.5 75.9C37.2 75.9 36.7 76.1 36.4 76.2C35.5 76.7 29.3 76.7 28.5 76.2C28.3 76.1 27.8 75.9 27.6 75.8C27.3 75.8 27.0 75.6 26.9 75.5C26.8 75.4 26.4 75.2 26.2 75.1C24.6 74.4 22.3 71.4 22.1 69.8C22.0 69.5 21.9 69.0 21.8 68.8C21.4 68.0 21.4 64.6 21.7 63.7C21.9 63.4 22.0 62.8 22.1 62.5C22.1 62.1 22.3 61.5 22.4 61.2C22.5 60.9 22.7 60.4 22.8 60.2C22.9 60.0 23.0 59.6 23.1 59.4C23.3 59.2 23.4 58.9 23.5 58.7C23.6 58.5 23.7 58.2 23.8 58.1C24.0 57.8 24.9 55.9 24.9 55.8C24.9 55.8 25.0 55.6 25.2 55.4C25.3 55.1 25.5 54.8 25.5 54.5C25.6 54.3 25.7 53.9 25.9 53.6C26.1 53.1 26.2 52.9 26.2 52.0C26.3 51.0 26.3 50.8 26.6 50.2L26.9 49.5L26.9 41.6L26.9 33.6L26.6 32.5C26.3 31.4 26.3 31.4 26.2 26.6C26.1 22.0 26.1 21.6 26.0 20.8C25.6 19.3 25.9 18.4 26.9 17.7C27.5 17.3 27.8 17.3 28.6 17.8C29.6 18.3 29.8 18.8 30.0 20.8C30.0 21.3 30.1 22.1 30.2 22.6C30.2 23.0 30.3 25.4 30.3 27.9C30.4 32.2 30.5 33.1 30.7 34.1C31.1 36.1 31.1 49.1 30.7 50.3C30.5 50.9 30.4 51.3 30.3 52.1C30.3 53.1 30.2 53.3 30.0 53.8C29.8 54.2 29.7 54.5 29.7 54.6C29.7 55.0 29.5 55.5 29.3 55.9C29.2 56.0 29.0 56.3 29.0 56.5C28.9 57.0 28.2 58.4 27.9 58.8C27.5 59.5 26.3 62.0 26.2 62.5C26.1 62.8 25.9 63.3 25.8 63.5C25.4 64.2 25.4 67.8 25.8 68.3C25.9 68.5 26.1 68.8 26.2 69.1C26.8 70.6 28.7 72.3 30.1 72.4C32.5 72.6 35.2 72.5 35.9 72.1C36.2 72.0 36.7 71.8 36.9 71.7C37.2 71.6 37.6 71.5 37.7 71.4C37.9 71.3 38.3 71.2 38.6 71.1C38.9 71.0 39.4 70.8 39.7 70.7C40.1 70.5 40.4 70.4 40.9 70.3C41.5 70.3 41.8 70.2 42.2 70.0C43.1 69.5 50.2 69.5 51.1 70.0C51.6 70.2 51.8 70.3 52.6 70.3C53.3 70.4 53.5 70.4 53.9 70.7C54.2 70.9 54.6 71.0 55.0 71.0C55.4 71.1 55.9 71.3 56.3 71.4C56.6 71.6 57.2 71.7 57.4 71.8C57.7 71.8 58.2 72.0 58.5 72.1C59.0 72.4 59.1 72.4 59.9 72.4C60.3 72.4 61.1 72.5 61.6 72.6C62.6 72.7 63.0 72.7 65.4 72.5C66.5 72.4 66.6 72.3 67.1 72.1C67.8 71.7 70.7 71.6 71.4 71.9C72.8 72.5 72.7 72.4 74.8 72.4C77.2 72.5 77.3 72.4 78.1 71.5C79.2 69.9 78.5 69.0 76.0 69.0C74.5 68.9 74.5 68.9 74.0 68.6C73.6 68.4 73.4 68.3 72.8 68.3C72.3 68.2 72.0 68.1 71.6 67.9C71.2 67.8 70.8 67.6 70.4 67.6C70.0 67.5 69.5 67.4 69.2 67.2C69.0 67.1 68.5 66.9 68.3 66.9C68.0 66.8 67.7 66.5 67.3 66.2C66.9 65.9 66.5 65.6 66.2 65.5C65.7 65.2 65.3 64.9 64.6 64.2C64.2 63.9 63.7 63.5 63.4 63.3C63.1 63.2 62.4 62.7 62.0 62.3C61.5 61.9 60.9 61.5 60.7 61.4C60.4 61.2 60.0 60.9 59.7 60.6C59.4 60.4 58.9 60.1 58.7 60.0C58.4 59.9 58.0 59.5 57.6 59.3C57.3 59.0 56.8 58.7 56.6 58.6C56.4 58.5 56.0 58.2 55.6 58.0C55.2 57.7 54.8 57.5 54.7 57.4C54.3 57.2 53.6 56.8 52.3 55.9C51.8 55.6 51.2 55.3 51.0 55.2C50.0 54.8 47.2 51.9 46.9 51.0C46.8 50.7 46.7 50.3 46.5 50.0C46.4 49.7 46.3 49.4 46.2 49.0C46.2 48.6 46.0 48.1 45.9 47.8C45.6 47.2 45.6 47.0 45.5 46.0C45.5 45.0 45.4 44.8 45.2 44.2L44.9 43.6L44.9 35.3L44.9 27.1L45.2 26.1C45.5 25.0 45.5 25.0 45.5 21.9C45.6 16.5 46.1 14.8 47.7 14.5C48.4 14.4 49.3 15.0 49.6 15.6C49.9 16.3 49.6 23.8 49.3 25.0C48.7 27.0 48.7 43.6 49.3 44.8C49.5 45.2 49.6 45.6 49.6 46.1C49.7 46.7 49.8 47.0 50.0 47.3C50.1 47.5 50.2 47.9 50.3 48.2C50.4 48.4 50.5 48.8 50.6 48.9C50.8 49.1 51.0 49.4 51.1 49.7C51.4 50.4 51.8 50.8 52.7 51.3C52.9 51.4 53.4 51.7 53.6 51.9C53.8 52.1 54.2 52.4 54.5 52.5C54.8 52.7 55.3 53.0 55.6 53.2C55.9 53.4 56.3 53.7 56.5 53.8C56.7 53.9 57.2 54.2 57.5 54.4C57.9 54.7 58.4 55.0 58.6 55.1C58.8 55.2 59.1 55.4 59.3 55.5C59.4 55.6 59.8 55.9 60.1 56.0C60.5 56.2 60.9 56.5 61.1 56.7C61.3 56.9 61.8 57.2 62.1 57.4C62.4 57.5 62.9 57.9 63.2 58.1C63.8 58.6 64.3 59.0 64.8 59.2C65.0 59.3 65.4 59.6 65.8 59.9C66.1 60.2 66.6 60.6 66.9 60.7C67.2 60.8 67.8 61.3 68.3 61.7C68.8 62.2 69.3 62.6 69.7 62.8C70.0 62.9 70.3 63.1 70.4 63.2C70.5 63.3 70.8 63.4 70.9 63.5C71.1 63.5 71.5 63.7 71.7 63.8C72.1 64.0 72.3 64.1 72.7 64.2C73.1 64.2 73.4 64.3 73.8 64.5C74.3 64.8 74.5 64.8 75.3 64.9C75.9 64.9 76.4 65.0 77.0 65.2C77.5 65.3 78.2 65.5 78.5 65.5C80.1 65.7 81.8 67.3 82.1 68.8C82.1 69.2 82.2 69.5 82.3 69.7C82.5 70.2 82.5 70.4 82.3 71.2C82.2 71.7 82.1 72.2 82.0 72.3C82.0 72.5 81.9 72.8 81.7 73.1C81.5 73.3 81.4 73.6 81.3 73.8C81.1 74.2 80.6 74.8 80.1 75.0C79.9 75.1 79.6 75.3 79.3 75.5C79.1 75.7 78.8 75.9 78.8 75.9C78.7 75.9 78.4 76.0 78.0 76.2C77.1 76.7 72.8 76.7 71.5 76.2C70.3 75.8 68.7 75.8 67.7 76.2C66.9 76.5 63.7 76.7 60.9 76.6ZM65.0 49.5C64.2 49.3 63.4 48.2 63.5 47.4C63.6 46.8 64.2 45.9 64.6 45.7C65.0 45.4 75.7 45.4 76.2 45.7C77.8 46.4 77.3 49.2 75.5 49.6C74.9 49.7 65.5 49.7 65.0 49.5ZM62.7 42.5C60.5 41.3 60.9 39.6 63.7 37.7C64.2 37.4 64.8 36.9 65.1 36.6C65.5 36.3 66.0 36.0 66.2 35.9C66.6 35.7 67.0 35.4 67.6 34.9C68.0 34.5 68.6 34.0 68.9 33.9C69.1 33.7 69.5 33.5 69.7 33.4C71.0 32.4 71.6 32.3 72.6 33.0C73.9 34.0 73.7 35.8 72.3 36.6C72.0 36.7 71.5 37.1 71.2 37.3C70.9 37.6 70.3 38.0 70.0 38.2C69.6 38.4 69.1 38.8 68.7 39.1C68.4 39.4 67.9 39.8 67.6 40.0C67.3 40.1 66.7 40.6 66.3 40.9C65.9 41.3 65.4 41.7 65.2 41.8C65.0 41.9 64.5 42.2 64.2 42.3C63.6 42.7 63.2 42.8 62.7 42.5ZM57.0 37.2C55.9 36.8 55.5 35.2 56.2 34.0C56.3 33.8 56.5 33.4 56.6 33.2C56.7 33.0 56.8 32.7 56.9 32.6C57.0 32.4 57.2 32.1 57.3 31.8C57.4 31.5 57.6 31.2 57.7 31.1C57.7 30.9 57.9 30.6 58.0 30.4C58.0 30.2 58.2 29.9 58.3 29.7C58.4 29.6 58.6 29.3 58.6 29.1C58.7 28.9 58.9 28.5 59.0 28.3C59.2 28.0 59.3 27.7 59.4 27.5C59.4 27.4 59.5 27.1 59.7 26.8C59.9 26.5 60.0 26.3 60.0 26.2C60.0 25.5 62.0 25.2 63.0 25.7C63.7 26.1 64.2 27.3 63.8 28.0C63.7 28.2 63.5 28.5 63.4 28.8C63.3 29.1 63.2 29.4 63.1 29.6C63.0 29.7 62.8 30.0 62.8 30.2C62.7 30.4 62.6 30.7 62.5 30.8C62.4 30.9 61.9 31.9 61.3 33.1C60.7 34.3 60.1 35.5 59.9 35.9C59.2 37.2 58.2 37.6 57.0 37.2Z' },
        'dos': { vb: '0 0 100 100.0', d: 'M49.1 91.0C48.0 90.8 47.0 89.6 46.9 88.1C46.8 87.3 46.8 87.1 46.6 86.7C46.4 86.4 46.3 86.0 46.3 85.7C46.2 85.4 46.1 85.0 45.9 84.6C45.5 83.9 45.4 82.0 45.6 81.3C45.7 80.8 47.0 79.5 47.4 79.4C48.1 79.2 49.9 79.3 50.3 79.7C51.0 80.1 53.6 80.2 54.4 79.7C54.9 79.4 55.2 79.4 55.8 79.3C56.5 79.3 56.7 79.2 57.1 79.0C57.4 78.8 57.8 78.7 58.1 78.6C58.8 78.5 59.0 78.4 59.4 77.7C61.0 75.4 62.6 74.7 64.4 75.6C65.6 76.2 66.0 76.8 66.2 77.9C66.2 78.2 66.4 78.8 66.5 79.1C66.8 79.5 66.8 79.8 66.9 80.5C67.0 81.3 67.0 81.5 67.3 82.0C67.5 82.5 67.5 82.5 67.5 84.2L67.5 85.9L67.1 86.5C66.2 87.9 64.2 88.2 62.7 87.2C62.0 86.7 59.4 86.7 58.4 87.2C57.8 87.5 57.6 87.5 56.9 87.6C56.2 87.6 55.9 87.7 55.6 87.9C55.1 88.1 54.8 88.2 54.3 88.3C54.1 88.4 53.6 88.8 52.8 89.6C51.2 91.1 50.7 91.3 49.1 91.0ZM42.6 78.5C42.5 78.5 42.2 78.3 41.9 78.2C41.6 78.0 41.3 77.8 41.1 77.7C41.0 77.7 40.8 77.4 40.6 77.2C40.5 77.0 40.3 76.6 40.2 76.5C40.1 76.3 40.0 76.0 40.0 75.6C40.0 75.1 39.9 74.8 39.7 74.5C39.5 74.2 39.4 73.9 39.3 73.7C39.3 73.5 39.1 73.1 39.0 72.9C38.8 72.7 38.7 72.2 38.6 72.0C38.5 71.7 38.3 71.3 38.2 71.1C37.9 70.6 37.8 68.7 38.1 68.1C38.5 66.8 40.8 65.5 41.8 65.9C42.1 66.0 42.6 66.1 42.9 66.2C43.2 66.2 43.6 66.4 43.9 66.5C44.4 66.8 44.6 66.8 45.1 66.5C45.3 66.4 45.7 66.3 46.0 66.2C46.4 66.2 46.8 66.1 47.1 65.9C47.3 65.8 47.8 65.6 48.2 65.6C48.5 65.5 49.0 65.3 49.2 65.2C49.4 65.1 49.8 64.9 50.1 64.9C51.5 64.6 52.9 63.7 53.1 62.8C53.3 62.2 53.9 61.6 54.4 61.5C54.5 61.4 54.9 61.2 55.1 61.1C55.8 60.6 56.6 60.6 57.2 61.0C57.4 61.1 57.7 61.3 58.0 61.4C59.1 61.8 59.9 63.0 60.0 64.3C60.1 65.1 60.1 65.3 60.3 65.7C60.5 65.9 60.6 66.1 60.6 66.1C60.6 66.5 60.8 67.3 61.0 67.6C61.2 67.8 61.3 68.1 61.4 68.4C61.4 68.6 61.6 69.0 61.7 69.2C62.0 69.8 62.0 70.1 61.7 70.7C61.6 71.0 61.4 71.3 61.4 71.5C60.9 73.2 58.8 74.2 57.3 73.4C57.0 73.2 56.6 73.1 56.5 73.1C56.5 73.1 56.1 73.0 55.8 72.8C55.1 72.4 55.0 72.4 54.3 72.8C53.9 72.9 53.6 73.0 53.0 73.1C52.4 73.1 52.1 73.2 51.8 73.4C51.5 73.6 51.0 73.7 50.7 73.8C50.4 73.8 49.9 74.0 49.6 74.1C49.3 74.3 48.9 74.4 48.7 74.5C47.9 74.6 47.1 75.1 46.9 75.8C46.6 76.6 45.0 78.3 44.3 78.5C44.0 78.6 43.0 78.6 42.6 78.5ZM35.0 62.0C34.9 61.9 34.5 61.7 34.1 61.4C33.6 61.0 33.3 60.8 32.6 59.7C32.5 59.6 32.4 59.3 32.4 57.9C32.4 56.3 32.4 56.2 32.1 55.8C31.7 55.0 31.5 50.8 31.9 50.0C32.6 48.4 35.2 47.7 36.6 48.7C36.9 48.9 37.2 49.1 37.2 49.1C37.3 49.1 37.7 49.3 38.1 49.6C39.2 50.4 39.5 50.5 40.9 50.1C41.5 49.9 43.3 49.7 44.5 49.7C45.9 49.7 47.1 49.2 48.3 47.9C49.4 46.9 49.5 46.9 50.9 46.9C52.8 46.9 53.2 47.1 54.3 49.2C54.4 49.4 54.4 49.8 54.5 51.2C54.5 52.8 54.6 53.0 54.8 53.6C55.8 56.2 55.1 58.5 52.9 59.5C51.6 60.1 50.9 59.9 48.1 58.1C47.7 57.8 46.5 57.9 45.4 58.3C44.7 58.5 44.6 58.5 43.0 58.6C40.7 58.6 39.8 59.0 38.9 60.3C38.6 60.7 38.2 61.2 38.0 61.2C37.8 61.3 37.5 61.5 37.3 61.7C36.8 62.0 35.6 62.2 35.0 62.0ZM53.1 44.7C52.5 44.6 51.7 43.8 51.0 42.7C50.8 42.4 50.6 42.2 50.1 42.0C49.1 41.4 49.0 41.4 48.2 41.3C47.6 41.3 47.4 41.2 46.9 41.0C46.5 40.8 46.3 40.7 45.4 40.6C44.5 40.6 44.1 40.5 43.8 40.3C43.0 40.0 42.6 39.9 42.2 40.2C41.9 40.3 41.6 40.5 41.3 40.6C41.1 40.8 40.7 40.9 40.6 41.0C40.4 41.1 40.2 41.3 40.0 41.3C39.8 41.4 39.4 41.6 39.2 41.7C38.0 42.3 35.9 41.1 35.3 39.5C35.0 38.9 35.2 36.7 35.5 36.0C35.8 35.5 35.8 35.3 35.9 34.7C35.9 34.1 36.0 33.9 36.2 33.4C36.5 33.0 36.5 32.8 36.6 32.0C36.6 31.1 36.6 31.0 37.0 30.4C37.2 30.1 37.4 29.8 37.4 29.6C37.5 29.4 38.5 28.6 39.0 28.4C39.7 28.1 41.4 28.3 42.1 28.7C42.4 28.9 42.8 29.1 42.9 29.2C43.0 29.3 43.3 29.6 43.5 29.9C44.2 31.0 45.1 31.6 46.4 31.8C46.9 31.8 47.4 32.0 47.7 32.1C48.1 32.3 48.4 32.4 49.3 32.4C50.2 32.5 50.4 32.5 50.9 32.8C51.7 33.2 52.6 33.2 53.0 32.9C55.0 31.3 57.0 31.2 58.5 32.7C59.4 33.5 59.3 33.5 59.3 35.5C59.3 37.3 59.3 37.4 58.9 38.1C58.7 38.3 58.7 38.6 58.6 39.2C58.6 39.9 58.5 40.1 58.3 40.5C58.1 40.9 58.0 41.3 57.9 41.7C57.7 43.8 55.1 45.4 53.1 44.7ZM61.1 30.1C59.5 29.3 59.2 29.1 58.7 28.2C58.1 27.1 57.3 26.4 56.5 26.2C56.2 26.1 56.0 26.0 56.0 25.9C55.9 25.8 55.3 25.5 54.9 25.5C54.6 25.4 54.2 25.3 53.9 25.1C53.6 24.9 53.2 24.8 52.8 24.8C52.4 24.7 52.2 24.7 51.8 24.5C51.2 24.0 49.6 24.0 49.0 24.5C48.8 24.6 48.4 24.8 48.2 24.8C48.0 24.9 47.7 25.0 47.4 25.0C46.1 25.4 43.9 24.1 43.5 22.8C43.3 22.1 43.5 20.3 43.8 19.7C43.9 19.4 44.1 19.0 44.1 18.8C44.2 18.6 44.3 18.2 44.5 18.0C44.6 17.7 44.8 17.3 44.8 17.0C44.9 16.7 45.0 16.2 45.2 15.9C45.3 15.6 45.5 15.0 45.5 14.7C45.8 12.8 47.1 11.8 49.0 11.8C50.6 11.8 51.4 12.2 52.2 13.6C52.9 15.0 53.6 15.7 54.4 15.9C54.6 15.9 55.1 16.1 55.4 16.2C55.6 16.4 56.1 16.5 56.4 16.6C56.7 16.6 57.2 16.8 57.5 16.9C57.8 17.0 58.3 17.2 58.7 17.3C59.1 17.3 59.5 17.4 59.7 17.5C60.2 17.7 61.4 17.5 62.6 16.9C64.3 16.0 66.5 17.1 67.0 19.0C67.3 20.1 67.3 20.4 67.1 21.0C67.0 21.2 66.9 21.7 66.9 22.1C66.8 22.5 66.7 22.9 66.5 23.2C66.4 23.6 66.2 24.0 66.2 24.4C66.1 24.8 66.0 25.1 65.8 25.4C65.6 25.7 65.6 26.0 65.5 26.5C65.5 27.1 65.4 27.2 65.1 27.6C65.0 27.9 64.8 28.2 64.8 28.3C64.7 28.7 64.1 29.3 63.4 29.6C63.1 29.8 62.6 30.0 62.4 30.1C61.9 30.4 61.6 30.4 61.1 30.1Z' },
        'arthrose': { vb: '0 0 100 100.0', d: 'M56.5 91.0C56.1 91.0 55.6 90.6 55.4 90.1C55.0 89.4 55.1 86.6 55.6 85.4C55.8 84.9 55.8 84.7 55.9 83.2C55.9 82.0 56.0 81.4 56.1 80.9C56.2 80.6 56.3 80.1 56.4 79.8C56.5 79.6 56.6 79.0 56.6 78.7C56.6 77.7 56.7 77.0 56.9 76.4C57.1 76.1 57.2 75.6 57.2 75.2C57.3 74.7 57.4 74.3 57.6 74.0C57.7 73.7 57.9 73.3 58.0 73.0C58.0 72.7 58.2 72.3 58.3 72.2C58.4 72.0 58.5 71.8 58.5 71.8C58.5 71.7 58.7 71.4 58.9 71.1C59.1 70.8 59.3 70.4 59.4 70.3C59.4 70.1 59.8 69.7 60.1 69.3C60.4 68.9 60.8 68.3 61.0 68.0C61.2 67.7 61.5 67.2 61.7 66.9C62.5 65.8 62.2 63.2 61.1 61.8C60.4 60.8 58.8 60.4 58.0 61.0C57.7 61.1 57.4 61.3 57.2 61.4C57.0 61.4 56.7 61.6 56.5 61.7C56.2 61.9 55.8 62.1 55.4 62.1C55.3 62.1 54.9 62.2 54.6 62.4C53.6 62.9 51.4 62.9 50.5 62.4C50.1 62.3 49.6 62.1 49.3 62.1C48.9 62.0 48.6 61.9 48.3 61.7C48.0 61.5 47.7 61.4 47.7 61.4C47.6 61.4 47.2 61.2 46.8 61.0C45.8 60.5 44.8 60.8 43.5 62.2C42.3 63.5 42.3 65.8 43.5 68.2C44.9 71.2 44.8 70.5 44.8 73.6C44.8 76.9 44.8 78.4 44.4 79.3C44.2 79.9 44.2 80.1 44.1 81.8C44.1 83.5 44.0 83.6 43.8 84.4C43.5 85.2 43.5 85.3 43.5 87.2L43.4 89.2L43.0 89.9C42.4 90.8 42.3 90.9 41.5 91.0C40.4 91.1 39.7 90.6 39.4 89.7C39.2 89.1 39.4 86.2 39.7 85.3C39.9 84.8 39.9 84.5 40.0 82.9C40.1 81.2 40.2 80.6 40.5 79.7C40.6 79.5 40.7 78.7 40.7 77.5C40.7 76.4 40.8 75.0 40.8 74.4C40.9 72.8 40.8 71.6 40.4 70.9C40.2 70.6 40.1 70.3 40.0 70.2C40.0 70.1 39.8 69.7 39.7 69.4C39.5 69.0 39.4 68.6 39.3 68.3C39.3 68.1 39.2 67.6 39.0 67.3C38.6 66.3 38.6 63.6 39.0 62.8C39.1 62.5 39.3 62.0 39.3 61.7C39.4 61.4 39.5 61.0 39.7 60.7C39.8 60.5 40.2 60.0 40.4 59.7C40.9 58.9 41.5 58.3 42.0 58.0C42.3 57.9 42.6 57.7 42.8 57.6C43.0 57.4 43.3 57.3 43.5 57.2C43.8 57.2 44.2 57.1 44.4 56.9C45.3 56.6 46.6 56.5 47.3 56.9C47.6 57.0 48.1 57.2 48.3 57.2C48.5 57.3 48.8 57.4 48.9 57.6C49.1 57.7 49.4 57.8 49.6 57.9C49.8 58.0 50.2 58.2 50.4 58.3C50.9 58.6 50.9 58.6 52.6 58.6L54.4 58.6L55.5 58.0C58.4 56.4 59.7 56.2 61.2 56.9C61.6 57.1 61.9 57.2 62.0 57.2C62.2 57.2 62.7 57.6 63.3 58.2C64.1 58.9 64.4 59.1 64.6 58.8C65.1 58.1 65.5 57.5 65.5 57.1C65.6 56.8 65.7 56.4 65.9 56.2C66.0 55.9 66.2 55.6 66.2 55.3C66.3 55.1 66.4 54.8 66.6 54.6C66.7 54.3 66.9 53.9 66.9 53.6C67.0 53.3 67.1 52.9 67.3 52.7C67.4 52.5 67.5 52.1 67.6 51.8C67.7 51.5 67.8 51.3 67.9 51.2C68.1 50.9 68.3 50.5 68.3 50.0C68.3 49.7 68.4 49.3 68.6 48.9C69.1 48.0 69.0 46.6 68.5 46.8C68.4 46.9 67.9 47.9 67.6 48.5C66.7 50.7 64.2 52.8 62.5 53.1C62.1 53.1 61.5 53.3 61.3 53.3C60.6 53.5 60.0 53.5 59.4 53.3C59.1 53.3 58.6 53.2 58.3 53.1C57.8 53.0 57.5 52.9 57.2 52.7C56.4 52.3 55.2 52.3 54.5 52.7C54.2 52.9 53.9 53.1 53.7 53.1C53.5 53.2 53.3 53.3 53.1 53.4C53.0 53.5 52.7 53.7 52.5 53.8C52.2 53.8 51.9 54.0 51.6 54.2C51.3 54.3 51.1 54.4 50.6 54.5C50.1 54.5 49.7 54.6 49.3 54.8C48.5 55.1 47.6 55.1 46.8 54.8C46.5 54.7 46.0 54.5 45.7 54.5C45.4 54.4 45.1 54.3 44.9 54.2C44.8 54.1 44.4 53.9 44.2 53.8C43.9 53.7 43.5 53.5 43.3 53.3C43.1 53.2 42.8 52.9 42.6 52.8C41.8 52.3 40.3 50.5 40.0 49.6C39.9 49.4 39.8 49.0 39.6 48.8C39.4 48.5 39.4 48.2 39.3 47.6C39.3 47.1 39.1 46.5 39.0 46.2C38.7 45.4 38.7 44.2 39.0 43.4C39.1 43.1 39.3 42.5 39.3 42.0C39.4 41.4 39.5 41.2 39.7 40.7C40.0 40.1 40.1 38.9 40.0 36.9C39.9 35.6 39.5 34.5 38.6 33.3C38.3 33.0 38.0 32.5 37.7 32.2C37.5 31.8 37.1 31.3 36.8 30.9C36.5 30.6 36.1 30.0 35.9 29.7C35.7 29.4 35.4 28.9 35.1 28.6C34.9 28.3 34.5 27.7 34.2 27.3C34.0 26.9 33.7 26.4 33.5 26.2C33.1 25.7 32.7 25.1 32.5 24.7C32.4 24.5 32.1 24.1 31.7 23.8C31.4 23.4 31.1 22.9 30.9 22.7C30.8 22.4 30.5 22.0 30.3 21.7C30.0 21.4 29.7 20.8 29.4 20.5C29.2 20.1 28.9 19.6 28.7 19.4C28.3 19.0 27.6 17.8 27.1 16.9C26.8 16.2 27.2 15.0 27.9 14.6C28.2 14.5 29.6 14.4 30.0 14.6C30.3 14.7 31.4 15.9 31.7 16.5C31.9 17.0 32.2 17.3 32.9 18.1C33.1 18.4 33.4 18.8 33.6 19.1C33.7 19.4 34.1 19.9 34.3 20.2C34.5 20.5 34.9 21.0 35.0 21.3C35.2 21.6 35.5 22.1 35.8 22.4C36.0 22.7 36.3 23.1 36.4 23.4C36.6 23.6 36.9 24.1 37.2 24.5C37.6 24.9 38.0 25.5 38.3 25.9C38.5 26.3 38.9 26.8 39.1 27.0C39.2 27.2 39.6 27.7 39.8 28.1C40.0 28.4 40.3 29.0 40.6 29.3C40.8 29.5 41.2 30.0 41.3 30.3C41.5 30.5 41.8 31.0 42.1 31.4C42.3 31.7 42.6 32.2 42.7 32.5C42.8 32.7 43.0 33.0 43.1 33.2C43.2 33.4 43.4 33.7 43.4 33.8C43.4 34.0 43.6 34.4 43.8 34.8C44.2 35.8 44.3 39.8 43.8 40.6C43.6 40.9 43.5 41.3 43.4 41.7C43.4 42.0 43.2 42.4 43.0 42.7C42.6 43.6 42.6 45.5 43.0 46.4C43.2 46.8 43.4 47.3 43.5 47.5C43.8 48.6 45.4 50.1 46.6 50.4C46.9 50.4 47.4 50.6 47.7 50.7C48.2 51.0 48.7 51.0 49.1 50.7C49.3 50.7 49.7 50.5 50.0 50.4C50.7 50.3 50.8 50.2 52.9 48.8C54.4 47.9 56.7 47.8 58.0 48.7C58.1 48.9 58.4 49.0 58.4 49.0C58.5 49.0 58.8 49.1 59.2 49.3C61.0 50.3 62.4 49.6 64.6 46.7C64.7 46.6 64.8 46.3 64.9 46.0C64.9 45.7 65.1 45.3 65.2 45.1C65.6 44.4 65.6 40.8 65.2 40.0C65.0 39.7 64.9 39.3 64.9 39.1C64.8 38.9 64.8 38.6 64.8 38.5C64.7 38.0 62.6 35.8 60.1 33.7C59.5 33.2 58.8 32.5 58.5 32.1C58.2 31.7 57.7 31.1 57.4 30.8C57.2 30.5 56.8 30.0 56.7 29.7C56.5 29.4 56.3 29.0 56.2 28.8C56.1 28.7 55.9 28.4 55.8 28.2C55.7 28.0 55.5 27.6 55.3 27.3C54.9 26.8 54.5 26.1 53.8 24.9C53.7 24.6 53.4 24.1 53.1 23.8C52.9 23.5 52.7 23.1 52.6 22.8C52.5 22.6 52.3 22.3 52.1 22.1C52.0 21.9 51.8 21.5 51.7 21.4C51.6 21.2 51.3 20.7 51.0 20.3C50.8 19.9 50.5 19.5 50.4 19.3C50.3 19.1 50.1 18.8 50.0 18.5C49.8 18.3 49.6 18.0 49.5 17.8C49.4 17.7 49.2 17.3 49.0 16.9C48.7 16.6 48.4 16.1 48.3 15.8C48.1 15.5 48.0 15.2 47.9 15.2C47.9 15.2 47.6 14.8 47.4 14.3C47.1 13.9 46.7 13.3 46.6 13.1C46.4 12.9 46.3 12.6 46.2 12.4C46.1 12.2 46.0 11.9 45.8 11.7C45.2 10.8 45.4 10.0 46.5 9.1C47.3 8.4 47.5 8.3 47.9 8.5C48.4 8.7 49.5 9.8 49.7 10.3C49.8 10.5 50.1 11.1 50.4 11.4C50.7 11.8 50.9 12.3 51.0 12.5C51.1 12.7 51.3 13.0 51.5 13.3C51.7 13.6 52.0 14.1 52.2 14.4C52.4 14.7 52.6 15.0 52.7 15.1C52.8 15.2 53.0 15.6 53.1 15.9C53.2 16.2 53.7 16.9 54.1 17.6C54.5 18.2 54.9 19.0 55.1 19.3C55.2 19.6 55.4 19.9 55.5 20.1C55.7 20.2 55.8 20.4 55.9 20.6C56.0 20.8 56.3 21.3 56.6 21.7C56.8 22.1 57.1 22.6 57.2 22.8C57.3 23.0 57.5 23.4 57.7 23.7C58.2 24.3 59.1 25.9 59.3 26.3C59.3 26.4 59.6 26.8 59.8 27.2C60.1 27.6 60.5 28.1 60.7 28.5C61.2 29.2 62.9 30.9 64.0 31.7C65.5 32.7 69.8 36.9 70.3 37.8C70.4 38.1 70.7 38.5 70.8 38.8C71.3 39.4 71.6 39.9 71.7 40.5C71.8 40.8 71.9 41.2 72.1 41.4C72.3 41.8 72.3 42.0 72.4 42.8C72.5 43.3 72.6 44.0 72.7 44.3C72.9 45.1 72.9 46.4 72.7 47.4C72.6 47.9 72.5 48.7 72.4 49.4C72.4 50.4 72.3 50.5 72.1 51.0C71.9 51.2 71.8 51.7 71.7 52.0C71.6 52.4 71.5 52.8 71.3 53.0C71.2 53.2 71.1 53.5 71.0 53.7C71.0 54.0 70.8 54.4 70.6 54.7C70.5 55.0 70.3 55.4 70.3 55.5C70.3 55.7 70.2 56.1 70.0 56.4C69.8 56.8 69.7 57.1 69.7 57.2C69.7 57.3 69.5 57.6 69.4 57.9C69.2 58.2 69.0 58.7 69.0 59.0C68.9 59.2 68.8 59.7 68.6 59.9C68.5 60.2 68.3 60.7 68.3 61.0C68.2 61.4 68.1 61.7 67.9 62.1C67.6 62.5 67.6 62.6 67.6 63.1C67.6 63.5 67.5 63.7 67.3 64.1C67.0 64.4 66.9 64.7 66.9 65.1C66.8 65.4 66.7 65.8 66.6 66.0C66.4 66.2 66.3 66.6 66.2 66.9C66.1 67.1 65.9 67.4 65.9 67.5C65.8 67.6 65.6 67.9 65.5 68.2C65.4 68.4 65.2 68.8 65.1 69.0C65.0 69.2 64.7 69.6 64.5 70.0C64.3 70.3 64.0 70.7 63.9 70.9C63.7 71.1 63.5 71.4 63.3 71.7C63.1 72.0 62.8 72.6 62.5 72.9C62.3 73.2 62.0 73.6 62.0 73.8C61.9 74.0 61.8 74.3 61.6 74.5C61.5 74.7 61.4 75.0 61.3 75.2C61.3 75.3 61.2 75.7 61.0 76.0C60.8 76.5 60.7 76.7 60.7 77.6C60.6 78.3 60.5 78.8 60.3 79.5C60.1 80.2 60.0 80.5 60.0 81.1C60.0 82.7 59.8 84.0 59.6 84.6C59.4 85.2 59.4 85.3 59.3 87.2C59.2 89.8 58.8 90.8 57.7 91.0C56.9 91.1 56.9 91.1 56.5 91.0Z' },
        'neuro-rhumato': { vb: '0 0 100 100.0', d: 'M40.3 88.1C39.3 87.5 39.3 87.9 39.3 79.5C39.3 73.3 39.3 72.2 39.2 72.0C39.0 71.6 37.9 70.7 37.3 70.4C36.8 70.1 36.4 69.8 35.0 68.4C33.4 66.8 33.0 66.3 32.5 65.4C32.3 65.2 32.0 64.8 31.8 64.5C31.6 64.2 31.2 63.8 31.1 63.5C31.0 63.2 30.8 62.8 30.6 62.6C30.3 62.1 29.1 59.9 29.0 59.5C28.9 59.3 28.7 58.9 28.6 58.6C28.4 58.3 28.3 57.9 28.3 57.9C28.3 57.8 28.1 57.5 28.0 57.2C27.8 57.0 27.7 56.7 27.7 56.7C27.7 56.6 27.5 56.3 27.3 55.9C27.0 55.2 26.4 54.0 25.8 52.7C25.1 51.2 24.7 50.4 24.5 50.0C24.4 49.7 24.2 49.3 24.1 49.1C24.0 48.8 23.9 48.4 23.8 48.3C23.6 48.1 23.5 47.8 23.4 47.6C23.3 47.4 23.2 47.1 23.1 47.0C22.2 45.6 21.9 44.3 22.1 41.6C22.1 40.5 22.1 40.4 22.4 40.1C22.5 39.8 22.8 39.5 22.8 39.3C23.1 38.7 24.1 37.6 24.7 37.4C25.0 37.2 25.4 37.0 25.6 36.9C26.0 36.6 26.0 36.6 28.0 36.6L30.0 36.6L30.8 37.1C32.3 37.9 32.2 37.9 32.5 37.7C32.8 37.5 32.8 37.5 32.8 29.6C32.8 23.2 32.9 22.0 33.0 21.6C33.0 21.2 33.1 20.8 33.1 20.5C33.1 20.2 33.2 19.9 33.3 19.7C33.4 19.4 33.7 19.0 33.8 18.6C34.2 17.9 35.2 16.9 35.8 16.6C36.0 16.5 36.4 16.3 36.6 16.1C36.7 16.0 37.1 15.9 37.5 15.8C37.8 15.8 38.3 15.7 38.5 15.6C39.2 15.4 39.6 15.4 40.4 15.6C40.7 15.8 41.2 15.9 41.3 15.9C41.5 15.9 41.9 16.0 42.1 16.1C43.0 16.6 43.3 16.5 43.5 15.8C44.0 14.2 45.8 12.1 47.2 11.7C47.6 11.6 48.1 11.4 48.4 11.3C49.0 11.0 49.8 11.1 50.5 11.3C50.8 11.5 51.2 11.6 51.5 11.7C52.1 11.9 52.1 11.9 52.9 12.5C53.6 13.0 54.2 13.7 54.8 14.8C55.5 15.8 55.4 15.8 57.3 14.9C58.3 14.4 60.0 14.3 60.6 14.8C60.8 14.9 61.1 15.1 61.3 15.1C61.6 15.2 61.9 15.4 62.0 15.5C62.2 15.6 62.5 15.8 62.7 15.9C63.3 16.2 63.8 16.7 64.1 17.4C64.3 17.7 64.4 17.9 64.5 18.0C64.6 18.1 64.7 18.3 64.8 18.6C64.9 18.8 65.1 19.2 65.2 19.5C65.5 19.9 65.5 20.0 65.5 21.4C65.5 23.6 65.7 23.7 67.4 23.3C68.2 23.1 68.2 23.1 69.0 23.3C69.4 23.4 69.8 23.4 70.0 23.4C70.7 23.4 71.8 24.3 72.8 25.5C73.7 26.6 73.7 26.6 73.8 27.6C73.8 28.0 73.9 28.6 74.0 28.8C74.1 29.2 74.1 50.7 74.0 51.2C73.9 51.4 73.8 52.3 73.8 53.2C73.7 55.0 73.7 55.0 73.4 55.6C73.2 56.1 73.1 56.4 73.1 56.9C73.0 57.3 73.0 57.5 72.8 57.9C72.6 58.2 72.5 58.5 72.4 58.9C72.3 59.2 72.2 59.6 72.1 59.8C71.9 60.1 71.8 60.4 71.7 60.7C71.6 60.9 71.5 61.2 71.3 61.4C71.2 61.5 71.1 61.8 71.0 62.0C71.0 62.2 70.8 62.5 70.7 62.7C70.5 62.9 70.4 63.3 70.3 63.5C70.2 63.6 69.9 64.1 69.7 64.5C69.4 64.9 69.0 65.4 68.9 65.6C68.9 65.8 68.4 66.3 68.0 66.7C67.6 67.2 67.0 68.0 66.6 68.5C66.2 69.0 65.4 70.0 64.8 70.6C63.3 72.2 63.5 71.1 63.4 79.6C63.4 86.4 63.4 86.9 63.2 87.2C62.6 88.6 60.5 88.7 59.6 87.4C59.2 86.8 59.3 72.0 59.7 71.2C59.8 71.0 60.0 70.6 60.0 70.3C60.1 70.1 60.3 69.8 60.5 69.5C60.6 69.3 60.9 68.9 61.0 68.6C61.2 68.4 62.0 67.5 62.8 66.7C64.6 64.8 65.1 64.2 65.5 63.5C65.7 63.2 66.0 62.7 66.2 62.4C66.5 62.1 66.8 61.7 66.9 61.4C67.0 61.1 67.2 60.8 67.3 60.7C67.4 60.5 67.5 60.2 67.6 60.0C67.6 59.9 67.8 59.5 68.0 59.3C68.1 59.1 68.3 58.8 68.3 58.5C68.4 58.3 68.5 57.9 68.7 57.6C68.8 57.2 69.0 56.8 69.0 56.5C69.0 56.1 69.2 55.7 69.3 55.3C69.6 54.7 69.6 54.5 69.7 53.6C69.7 52.9 69.8 52.4 69.9 52.1C70.4 50.8 70.3 52.0 70.3 39.9C70.3 27.6 70.4 28.7 69.7 27.8C68.8 26.5 67.4 26.5 66.3 27.7C65.5 28.6 65.5 28.0 65.5 34.8C65.5 41.5 65.5 41.3 64.9 41.7C64.2 42.3 62.7 42.2 62.2 41.6C61.7 41.1 61.7 41.2 61.7 30.9C61.7 19.7 61.7 20.0 60.7 19.1C59.8 18.2 57.6 18.4 56.9 19.3C56.1 20.3 56.1 20.4 56.1 30.3C56.1 36.9 56.0 39.5 55.9 39.8C55.6 41.4 53.7 41.9 52.7 40.7C52.4 40.3 52.4 38.6 52.3 24.9L52.3 17.8L52.0 17.2C51.8 16.8 51.6 16.5 51.6 16.4C51.6 16.4 51.5 16.2 51.4 16.1C49.7 14.6 47.7 14.9 46.7 16.9L46.2 17.9L46.2 29.1C46.2 37.6 46.1 40.3 46.1 40.5C45.7 41.2 45.1 41.4 44.0 41.4C43.2 41.3 43.0 41.2 42.6 40.3L42.3 39.6L42.3 31.0C42.3 20.6 42.3 21.1 41.3 20.1C39.8 18.6 37.9 19.0 36.9 21.1L36.6 21.7L36.6 34.8C36.5 44.6 36.5 48.0 36.4 48.1C35.6 49.6 33.4 49.4 33.1 47.9C33.0 47.6 32.9 47.2 32.8 47.0C32.7 46.8 32.5 46.4 32.5 46.1C32.4 45.8 32.2 45.3 32.0 45.0C31.9 44.7 31.7 44.3 31.7 44.2C31.6 44.1 31.5 43.8 31.4 43.6C31.3 43.4 31.1 43.0 31.0 42.8C30.7 41.6 29.1 40.1 28.2 40.0C27.0 39.9 25.6 41.3 25.5 42.6C25.5 43.1 25.5 43.2 26.2 44.5C26.5 45.2 27.0 46.2 27.2 46.6C28.5 49.3 29.1 50.5 29.3 50.9C29.4 51.1 29.6 51.5 29.6 51.7C29.7 51.9 29.9 52.2 30.0 52.4C30.1 52.6 30.3 53.0 30.3 53.2C30.4 53.4 30.5 53.6 30.6 53.7C30.7 53.9 30.9 54.2 31.0 54.5C31.1 54.8 31.3 55.1 31.4 55.3C31.5 55.4 31.6 55.7 31.7 56.0C31.8 56.3 32.0 56.6 32.1 56.7C32.2 56.8 32.3 57.1 32.4 57.4C32.5 57.6 32.8 58.2 33.0 58.6C33.2 59.1 33.6 59.7 33.7 60.1C33.9 60.4 34.1 60.7 34.1 60.7C34.2 60.8 34.5 61.2 34.8 61.8C35.5 62.9 38.7 66.2 40.6 67.7C41.6 68.6 42.5 69.7 42.7 70.3C42.8 70.5 43.0 70.9 43.1 71.2L43.4 71.7L43.4 79.2C43.5 87.6 43.5 87.1 43.0 87.6C42.4 88.3 41.0 88.5 40.3 88.1ZM50.6 88.2C49.6 87.9 49.7 88.5 49.7 76.8L49.7 66.6L49.3 65.8C49.1 65.4 48.7 64.9 48.6 64.6C48.4 64.3 48.1 63.9 47.9 63.6C47.7 63.3 47.3 62.8 47.0 62.4C46.7 62.1 46.4 61.6 46.2 61.3C46.1 61.1 45.7 60.5 45.2 60.0C44.8 59.5 44.2 58.8 44.0 58.4C43.7 58.0 43.1 57.3 42.5 56.6C42.0 56.1 41.4 55.3 41.2 55.0C41.0 54.7 40.7 54.2 40.5 53.9C39.1 52.1 40.9 49.7 42.7 50.9C43.2 51.2 43.8 51.9 44.1 52.5C44.2 52.6 44.5 53.1 44.8 53.5C45.1 53.9 45.6 54.5 45.9 55.0C46.2 55.4 46.7 56.0 47.0 56.3C47.6 57.1 48.0 57.5 48.3 58.0C48.7 58.7 49.4 58.8 49.6 58.2C49.6 58.1 49.7 56.2 49.7 53.4C49.7 48.3 49.6 48.6 50.3 48.0C51.2 47.3 52.5 47.5 52.9 48.4C53.1 48.8 53.3 54.4 53.2 57.0C53.1 59.1 54.3 59.3 55.2 57.3C55.3 56.9 55.7 56.5 56.2 55.9C56.6 55.5 57.2 54.7 57.5 54.3C57.8 53.8 58.2 53.2 58.5 52.9C58.8 52.6 59.1 52.1 59.2 51.8C60.1 50.3 61.4 50.0 62.3 51.0C63.2 52.0 63.2 52.9 62.2 54.0C62.0 54.3 61.7 54.8 61.5 55.1C61.3 55.4 60.8 56.0 60.4 56.5C59.9 57.0 59.4 57.6 59.3 57.9C59.1 58.3 58.6 58.9 58.1 59.4C57.7 59.9 57.1 60.6 56.9 61.0C56.7 61.4 56.2 62.0 55.9 62.3C55.6 62.6 55.3 63.1 55.2 63.4C55.0 63.7 54.7 64.2 54.4 64.5C54.0 65.0 53.8 65.4 53.3 66.6C53.2 66.8 53.2 68.8 53.2 76.9C53.1 88.0 53.1 87.3 52.5 87.8C52.0 88.3 51.3 88.4 50.6 88.2Z' },
        'pediatrie': { vb: '0 0 100 100.7', d: 'M39.1 84.0C39.0 84.0 38.8 83.9 38.6 83.8C38.5 83.7 38.2 83.5 37.9 83.4C37.1 83.1 35.6 81.6 35.0 80.4L34.5 79.5L34.5 77.4C34.5 75.3 34.5 75.3 34.8 74.6C35.0 74.1 35.1 73.7 35.2 73.1C35.2 72.6 35.3 72.1 35.5 71.7C35.7 71.2 35.8 70.7 35.9 70.2C35.9 69.6 36.0 69.3 36.2 68.9C36.4 68.4 36.5 68.1 36.6 67.4C36.6 66.7 36.7 66.5 36.9 66.0C37.1 65.6 37.2 65.3 37.2 64.7C37.3 64.1 37.4 63.8 37.6 63.4C37.9 62.8 37.9 62.8 37.9 59.7C38.0 51.8 37.9 51.6 34.9 50.2C34.7 50.1 34.2 49.8 33.8 49.6C33.5 49.4 32.6 49.0 31.9 48.6C31.2 48.2 30.2 47.7 29.8 47.4C28.5 46.7 27.8 46.3 27.4 46.1C26.3 45.5 25.2 44.7 24.9 44.1C24.8 44.0 24.6 43.6 24.4 43.4C24.3 43.1 24.1 42.8 24.1 42.8C24.1 42.7 24.0 42.3 23.8 42.0C23.4 41.2 23.3 39.3 23.7 38.6C23.8 38.3 24.0 37.9 24.1 37.5C24.4 36.5 26.0 34.9 26.9 34.5C27.2 34.4 27.6 34.2 27.8 34.1C28.6 33.7 30.8 33.7 31.6 34.1C31.9 34.3 32.3 34.4 32.6 34.5C32.8 34.6 33.2 34.8 33.3 34.8C33.5 34.9 33.8 35.1 34.1 35.2C34.4 35.3 34.8 35.4 35.0 35.5C35.1 35.7 35.5 35.8 35.6 35.9C35.8 35.9 36.2 36.1 36.5 36.3C36.8 36.4 37.1 36.6 37.2 36.6C37.2 36.6 37.6 36.7 37.9 36.9C38.3 37.0 38.7 37.2 39.0 37.3C39.2 37.3 39.5 37.5 39.8 37.6C40.0 37.7 40.4 37.9 40.7 38.0C40.9 38.0 41.2 38.2 41.4 38.3C41.5 38.4 41.9 38.6 42.1 38.6C42.3 38.7 42.7 38.8 43.0 39.0C43.6 39.3 45.1 39.5 45.3 39.3C45.5 39.1 45.3 38.8 44.8 38.6C43.0 37.7 41.3 36.3 40.8 35.2C40.7 35.0 40.3 34.5 40.0 34.1C39.7 33.7 39.4 33.2 39.4 32.9C39.3 32.7 39.1 32.2 38.9 31.9C38.4 30.8 38.4 25.5 38.9 24.5C39.1 24.2 39.2 23.8 39.3 23.5C39.4 23.2 39.6 22.9 39.7 22.7C39.9 22.5 40.0 22.2 40.1 22.1C40.5 21.1 43.0 18.6 44.1 18.1C44.4 17.9 44.8 17.7 44.9 17.6C45.1 17.5 45.4 17.3 45.6 17.2C45.9 17.2 46.3 17.0 46.5 16.9C46.8 16.7 47.1 16.6 47.8 16.5C48.3 16.5 48.9 16.4 49.2 16.3C49.8 16.1 51.0 16.1 51.6 16.3C51.9 16.4 52.5 16.5 53.0 16.6C53.6 16.6 53.9 16.7 54.3 16.9C54.5 17.0 54.9 17.2 55.1 17.3C55.4 17.4 55.7 17.5 55.8 17.6C55.9 17.7 56.3 17.9 56.6 18.0C57.4 18.4 60.2 21.1 60.6 21.9C60.7 22.2 60.9 22.6 61.0 22.8C61.2 23.1 61.3 23.4 61.4 23.7C61.4 23.9 61.6 24.3 61.8 24.7C62.2 25.5 62.2 30.6 61.7 31.5C61.6 31.8 61.4 32.2 61.3 32.4C61.3 32.6 61.1 32.9 61.0 33.1C60.9 33.3 60.7 33.6 60.7 33.8C60.5 34.4 57.5 37.5 56.6 37.9C55.6 38.4 54.8 39.1 55.0 39.3C55.1 39.5 56.9 39.3 57.5 39.0C57.7 38.9 58.2 38.7 58.5 38.7C58.8 38.6 59.2 38.4 59.4 38.3C59.6 38.2 59.9 38.0 60.2 37.9C60.4 37.9 60.8 37.7 61.0 37.6C61.2 37.4 61.6 37.3 61.8 37.3C62.1 37.2 62.5 37.0 62.8 36.9C63.1 36.7 63.4 36.6 63.5 36.6C63.6 36.6 63.9 36.4 64.3 36.2C64.6 36.0 65.0 35.9 65.1 35.8C65.2 35.8 65.5 35.6 65.7 35.5C65.9 35.4 66.2 35.2 66.4 35.2C66.6 35.1 67.0 34.9 67.3 34.8C67.6 34.6 67.9 34.5 68.0 34.5C68.1 34.5 68.4 34.3 68.8 34.2C70.2 33.5 72.0 33.6 73.4 34.4C75.0 35.4 75.4 35.7 75.9 36.7C76.0 37.0 76.2 37.3 76.3 37.5C76.4 37.6 76.5 38.0 76.6 38.3C76.7 38.7 76.8 39.1 76.9 39.4C77.0 39.9 77.0 40.4 76.8 41.0C76.7 41.2 76.6 41.7 76.6 42.0C76.4 43.3 74.4 45.6 73.0 46.1C72.9 46.2 72.7 46.3 72.5 46.4C72.4 46.6 72.0 46.7 71.8 46.8C71.6 46.9 71.2 47.1 70.9 47.3C70.7 47.5 70.4 47.6 70.3 47.6C70.3 47.6 70.0 47.7 69.7 47.9C69.4 48.1 68.9 48.4 68.6 48.6C68.2 48.8 67.7 49.1 67.4 49.3C67.0 49.5 66.7 49.7 66.7 49.7C66.7 49.7 66.5 49.8 66.3 49.9C66.1 50.0 65.7 50.2 65.5 50.3C64.4 50.7 63.7 51.3 63.2 52.3L62.8 53.1L62.8 58.2L62.8 63.2L63.1 63.8C63.3 64.3 63.4 64.5 63.4 65.1C63.5 65.7 63.5 65.9 63.7 66.2C64.0 66.6 64.1 67.1 64.1 67.9C64.1 68.5 64.2 68.6 64.4 69.2C64.7 69.7 64.8 70.1 64.8 70.7C64.9 71.4 65.0 71.7 65.2 72.2C65.4 72.7 65.5 72.9 65.5 73.7C65.6 74.5 65.6 74.7 65.9 75.1C66.3 75.9 66.3 78.8 65.9 79.6C65.7 79.8 65.6 80.2 65.5 80.5C65.2 81.4 63.5 83.3 62.8 83.4C62.5 83.5 62.2 83.7 61.9 83.8C61.1 84.3 57.6 84.3 56.7 83.8C56.4 83.6 55.9 83.4 55.7 83.4C54.9 83.1 53.4 81.1 53.1 80.0C53.1 79.7 52.9 79.4 52.8 79.1C52.6 78.8 52.5 78.5 52.4 78.0C52.4 77.5 52.2 77.1 52.1 76.7C51.9 76.4 51.8 75.9 51.7 75.5C51.7 75.0 51.6 74.6 51.4 74.3C51.2 73.9 51.1 73.6 51.0 73.0C50.9 71.5 49.9 71.3 49.6 72.7C49.6 73.4 49.4 73.8 49.2 74.2C49.1 74.4 49.0 74.9 49.0 75.2C48.9 75.7 48.8 76.0 48.6 76.4C48.4 76.8 48.3 77.0 48.3 77.6C48.2 78.1 48.2 78.4 48.0 78.6C47.9 78.8 47.7 79.1 47.7 79.4C47.6 79.6 47.5 79.9 47.5 80.1C47.5 80.3 47.2 80.6 47.0 80.9C46.8 81.2 46.5 81.6 46.3 81.9C45.9 82.4 44.9 83.2 43.7 83.8C43.1 84.1 39.6 84.3 39.1 84.0ZM41.9 80.0C43.0 79.8 44.0 78.6 44.1 77.2C44.2 76.8 44.3 76.4 44.5 76.1C44.7 75.7 44.8 75.4 44.8 74.9C44.9 74.4 45.0 74.1 45.2 73.7C45.3 73.4 45.5 72.9 45.5 72.6C45.6 72.3 45.7 71.8 45.9 71.6C46.0 71.3 46.2 70.8 46.2 70.5C46.3 70.2 46.4 69.7 46.6 69.4C46.7 69.1 46.9 68.6 46.9 68.2C47.0 67.8 47.1 67.3 47.2 67.1C47.4 66.8 47.5 66.3 47.6 66.0C47.9 64.8 49.2 63.8 50.4 63.8C50.8 63.8 52.0 64.3 52.2 64.6C52.7 65.3 53.0 66.0 53.1 66.7C53.1 67.1 53.2 67.5 53.4 67.8C53.6 68.2 53.7 68.5 53.8 69.0C53.8 69.4 54.0 69.8 54.1 70.2C54.3 70.5 54.4 70.9 54.5 71.3C54.5 71.8 54.6 72.1 54.8 72.4C55.0 72.7 55.1 73.1 55.1 73.4C55.2 73.8 55.3 74.2 55.5 74.5C55.6 74.8 55.8 75.2 55.8 75.7C55.9 76.1 56.1 76.6 56.2 76.9C56.3 77.2 56.5 77.6 56.5 77.8C56.6 78.5 57.6 79.7 58.2 79.9C58.6 80.0 60.3 80.0 60.6 79.9C62.0 79.3 62.6 76.7 61.8 75.0C61.5 74.5 61.4 74.2 61.4 73.6C61.3 72.9 61.3 72.7 61.0 72.3C60.8 71.9 60.7 71.8 60.7 70.9C60.6 70.0 60.6 69.9 60.4 69.5C60.1 69.0 60.1 68.9 60.0 68.1C59.9 67.4 59.9 67.2 59.7 66.8C59.4 66.3 59.4 66.1 59.3 65.3C59.3 64.6 59.2 64.3 59.0 63.8C58.5 63.0 58.5 57.1 58.9 54.5C59.0 53.3 59.2 51.8 59.3 51.1C59.4 50.1 59.5 49.9 60.6 48.8C61.3 48.0 61.6 47.8 62.1 47.5C62.8 47.2 63.8 46.7 65.3 45.8C65.8 45.5 66.5 45.1 66.9 44.9C67.3 44.7 67.6 44.5 67.6 44.5C67.7 44.4 67.9 44.3 68.2 44.2C68.4 44.1 68.8 44.0 68.9 43.9C69.1 43.7 69.4 43.5 69.8 43.4C71.4 42.5 71.7 42.4 72.2 41.9C73.4 40.8 73.4 39.8 72.1 38.4C71.6 37.8 70.3 37.7 69.1 38.3C68.7 38.5 68.4 38.6 68.3 38.6C68.2 38.6 68.0 38.7 67.7 38.9C67.4 39.0 67.0 39.2 66.9 39.3C66.7 39.3 66.3 39.5 66.1 39.6C65.8 39.8 65.6 39.9 65.6 39.9C65.5 39.9 64.5 40.4 63.1 41.1C62.7 41.2 62.4 41.4 62.3 41.4C62.3 41.4 61.9 41.5 61.5 41.7C61.1 41.9 60.7 42.1 60.6 42.1C60.5 42.1 60.3 42.2 60.1 42.3C59.8 42.5 59.4 42.7 59.1 42.7C58.8 42.8 58.3 43.0 58.1 43.1C57.7 43.3 57.3 43.4 56.6 43.4C55.9 43.5 55.6 43.6 55.1 43.8C54.1 44.3 46.6 44.3 45.6 43.8C45.0 43.6 44.8 43.5 43.9 43.4C43.0 43.4 42.8 43.3 42.3 43.1C42.1 43.0 41.6 42.8 41.4 42.7C41.2 42.7 40.8 42.5 40.5 42.4C40.3 42.3 39.9 42.1 39.7 42.1C39.5 42.0 39.2 41.9 38.9 41.7C38.7 41.6 38.4 41.5 38.3 41.4C38.2 41.4 37.7 41.2 37.2 41.0C36.8 40.8 36.1 40.4 35.7 40.2C35.3 40.1 34.7 39.8 34.4 39.6C34.2 39.5 33.7 39.3 33.4 39.2C33.1 39.1 32.6 38.9 32.3 38.8C32.0 38.6 31.5 38.4 31.2 38.2C29.2 37.2 27.2 38.7 27.6 40.9C27.7 41.4 28.9 42.5 29.5 42.7C29.8 42.8 30.1 43.0 30.3 43.1C30.5 43.3 30.8 43.4 31.0 43.5C31.2 43.6 31.5 43.7 31.6 43.8C31.8 43.9 32.1 44.1 32.3 44.2C32.5 44.3 33.0 44.5 33.3 44.7C33.9 45.1 35.0 45.7 35.8 46.1C36.1 46.3 36.4 46.5 36.6 46.6C36.8 46.7 37.0 46.8 37.2 46.9C37.4 47.0 37.7 47.1 37.9 47.2C38.1 47.4 38.4 47.6 38.7 47.7C40.6 48.6 41.3 50.0 41.5 53.0C41.5 54.2 41.6 55.0 41.7 55.6C42.1 57.3 42.0 62.5 41.7 63.3C41.5 63.8 41.4 64.1 41.3 64.6C41.3 65.1 41.2 65.4 41.0 65.9C40.8 66.2 40.7 66.6 40.7 67.1C40.6 67.8 40.5 68.1 40.2 68.7C40.1 68.9 40.0 69.3 40.0 69.9C39.9 70.6 39.9 70.9 39.6 71.4C39.4 71.8 39.4 72.1 39.3 72.8C39.2 73.5 39.2 73.7 39.0 74.2C38.8 74.5 38.7 74.9 38.7 75.1C38.6 75.3 38.6 76.0 38.5 76.6C38.3 79.5 39.3 80.4 41.9 80.0ZM52.6 35.5C53.0 35.3 53.5 35.1 53.7 35.0C53.9 34.9 54.2 34.7 54.5 34.6C55.5 34.1 56.9 32.5 57.2 31.6C57.3 31.3 57.5 30.9 57.6 30.7C58.1 30.0 58.1 26.1 57.7 25.5C57.6 25.4 57.4 25.0 57.3 24.8C56.0 21.7 52.7 20.0 48.9 20.6C46.2 21.0 44.6 22.3 43.1 25.3C42.5 26.5 42.5 29.8 43.1 30.9C43.3 31.4 43.5 31.8 43.6 32.0C44.0 33.0 46.3 34.8 47.7 35.3C47.9 35.3 48.2 35.4 48.3 35.5C49.1 36.0 51.6 36.0 52.6 35.5Z' },
        'phlebologie': { vb: '0 0 100 100.7', d: 'M58.6 88.4C58.6 88.4 57.9 88.3 57.1 88.3C55.7 88.2 55.6 88.2 55.1 87.9C54.6 87.7 54.4 87.6 53.6 87.6C53.1 87.5 52.2 87.5 51.5 87.4C49.8 87.3 47.8 87.5 47.0 87.9C45.8 88.6 39.4 88.5 38.2 87.8C36.4 86.9 34.7 85.0 34.5 83.8C34.4 83.6 34.3 83.1 34.1 82.7C33.7 81.7 33.7 79.4 34.1 78.4C34.4 77.9 34.5 77.6 34.5 77.1C34.5 76.6 34.6 76.4 34.9 75.9C35.1 75.6 35.2 75.2 35.2 74.9C35.3 74.5 35.4 74.2 35.5 73.9C35.7 73.6 35.8 73.3 35.9 72.6C36.0 72.0 36.1 71.6 36.3 71.2C36.6 70.5 36.7 64.9 36.4 64.0C36.0 63.1 36.0 62.6 35.9 61.2C35.8 59.8 35.8 59.8 35.6 59.2C35.3 58.6 35.3 58.5 35.2 57.4C35.1 56.4 35.1 56.2 34.8 55.7C34.6 55.3 34.6 55.0 34.5 54.4C34.4 53.7 34.4 53.5 34.1 53.1C34.0 52.7 33.9 52.3 33.8 51.9C33.7 51.4 33.7 51.1 33.5 50.8C33.3 50.5 33.2 50.1 33.1 49.7C33.1 49.3 32.9 49.0 32.8 48.6C32.5 48.2 32.5 48.0 32.4 47.4C32.4 46.7 32.3 46.5 32.1 46.2C31.8 45.8 31.7 45.5 31.7 44.9C31.7 44.6 31.6 44.2 31.4 43.6C31.1 42.7 31.1 42.5 31.0 41.4C31.0 40.3 30.9 40.0 30.7 39.4C30.2 38.1 30.2 34.5 30.7 33.3C30.9 32.6 31.0 32.3 31.0 31.3C31.1 30.0 31.2 29.8 31.5 29.2C31.6 29.0 31.7 28.6 31.7 28.2C31.8 27.6 31.9 27.4 32.1 27.0C32.2 26.8 32.4 26.4 32.4 26.1C32.5 25.8 32.6 25.4 32.8 25.1C32.9 24.9 33.0 24.5 33.1 24.4C33.2 24.2 33.3 23.8 33.5 23.6C33.6 23.3 33.7 23.0 33.8 22.7C33.9 22.5 34.0 22.1 34.2 21.8C34.3 21.6 34.4 21.1 34.5 20.7C34.6 20.3 34.8 19.7 34.9 19.4C35.2 18.8 35.2 18.8 35.2 15.3C35.2 11.4 35.2 11.4 35.7 10.9C36.4 10.2 38.2 10.1 38.5 10.8C38.6 10.9 38.7 11.3 38.9 11.6L39.2 12.2L39.2 15.5C39.2 18.8 39.2 18.8 38.9 19.3C38.7 19.8 38.7 20.0 38.6 20.7C38.6 21.6 38.5 21.7 38.3 22.0C38.1 22.3 38.0 22.6 37.9 23.0C37.9 23.4 37.7 23.8 37.5 24.1C37.4 24.4 37.2 24.7 37.2 24.8C37.2 24.9 37.1 25.2 36.9 25.6C36.8 25.9 36.6 26.3 36.5 26.6C36.5 26.8 36.3 27.2 36.2 27.5C36.0 27.7 35.9 28.1 35.8 28.5C35.7 29.0 35.6 29.3 35.5 29.6C35.3 29.9 35.2 30.0 35.2 30.8C35.1 31.6 35.1 31.7 34.8 32.3L34.5 32.9L34.5 36.2L34.5 39.5L34.8 40.1C35.1 40.7 35.1 40.8 35.2 41.9C35.2 43.1 35.2 43.1 35.5 43.5C35.8 43.8 35.8 44.0 35.9 44.6C35.9 45.0 36.0 45.4 36.1 45.6C36.4 46.2 36.5 46.6 36.5 47.3C36.6 47.9 36.7 48.2 36.9 48.6C37.1 49.0 37.2 49.3 37.2 49.8C37.3 50.3 37.4 50.6 37.6 51.1C37.9 51.5 37.9 51.7 37.9 52.1C37.9 52.6 38.0 52.8 38.2 53.2C38.5 53.8 38.6 53.9 38.6 54.7C38.7 55.5 38.7 55.7 39.0 56.2C39.2 56.7 39.2 56.9 39.3 58.1C39.4 59.1 39.4 59.5 39.6 59.8C39.9 60.6 39.9 61.0 40.0 64.5C40.1 70.0 40.0 72.5 39.7 73.3C39.5 73.6 39.4 74.2 39.3 74.5C39.3 74.9 39.1 75.3 39.0 75.6C38.8 75.9 38.7 76.3 38.6 76.6C38.6 76.8 38.4 77.2 38.2 77.5C37.9 78.1 37.8 81.8 38.1 82.4C38.3 83.0 39.4 84.0 40.3 84.4L41.1 84.8L42.8 84.8C44.4 84.8 44.4 84.8 44.9 84.5C45.1 84.4 45.5 84.2 45.8 84.1C46.0 84.1 46.5 83.9 46.7 83.8C47.6 83.3 53.5 83.3 54.5 83.8C54.8 83.9 55.4 84.1 55.8 84.2C56.2 84.2 56.7 84.4 57.1 84.6C58.0 85.0 61.3 85.0 62.4 84.5C63.4 84.0 64.5 84.0 65.4 84.5C66.1 84.9 69.6 85.0 70.1 84.7C70.8 84.3 71.1 83.5 70.9 83.0C70.5 82.3 70.1 82.1 68.8 82.0C67.9 82.0 67.8 82.0 67.2 81.7C66.8 81.5 66.5 81.4 66.0 81.4C65.4 81.3 65.2 81.3 64.8 81.0C64.5 80.9 64.1 80.7 63.8 80.7C63.5 80.6 63.1 80.5 62.9 80.4C62.7 80.2 62.3 80.0 62.0 79.9C61.8 79.8 61.3 79.4 60.9 79.2C60.6 78.9 60.1 78.5 59.8 78.3C59.5 78.1 58.8 77.7 58.4 77.3C58.0 77.0 57.4 76.5 57.0 76.3C56.7 76.2 56.3 75.9 56.1 75.6C55.8 75.4 55.3 75.1 54.8 74.8C52.4 73.3 51.1 71.8 51.0 70.2C51.0 69.4 50.9 69.3 50.7 68.8C50.2 68.0 50.2 63.0 50.7 62.1C51.0 61.6 51.0 61.6 51.0 59.7C51.1 57.7 51.1 57.7 51.4 57.2C51.7 56.7 51.7 56.7 51.7 55.2C51.8 53.8 51.8 53.7 52.1 53.1C52.3 52.6 52.4 52.5 52.4 51.1C52.5 49.8 52.5 49.6 52.8 48.8C53.1 48.1 53.1 47.8 53.1 47.1C53.1 45.9 53.2 45.1 53.5 44.4C53.7 43.9 53.8 43.7 53.8 42.7C53.9 41.5 53.9 41.4 54.4 40.2C54.4 40.0 54.5 39.5 54.5 39.0C54.5 37.8 54.6 37.0 54.9 36.4C55.1 36.0 55.1 35.8 55.2 34.1C55.3 32.5 55.3 32.3 55.5 31.9C55.8 31.3 55.8 31.1 55.9 29.4C56.0 28.2 56.0 28.0 56.2 27.5C56.5 27.1 56.5 26.9 56.6 25.9C56.6 24.9 56.6 24.7 56.9 24.2C57.1 23.6 57.2 23.5 57.2 22.5C57.3 21.6 57.4 21.3 57.6 20.6C57.9 19.9 57.9 19.6 57.9 19.1C57.9 18.3 58.1 17.6 58.4 16.9C58.6 16.4 58.6 16.1 58.7 15.2C58.8 14.2 58.8 13.9 59.0 13.5C59.2 13.1 59.3 12.8 59.3 12.2C59.4 11.8 59.4 11.5 59.4 11.4C59.4 11.2 60.3 10.4 60.6 10.3C62.5 9.8 63.9 11.5 63.1 13.3C62.9 13.8 62.8 14.1 62.8 14.9C62.7 15.7 62.7 16.0 62.4 16.6C62.2 17.2 62.1 17.5 62.1 18.3C62.0 19.2 61.9 19.5 61.7 20.0C61.5 20.6 61.4 20.9 61.4 21.8C61.3 22.6 61.2 22.9 61.0 23.4C60.9 23.7 60.7 24.3 60.7 24.6C60.6 25.0 60.5 25.6 60.3 25.9C60.1 26.5 60.0 26.6 60.0 28.1C59.9 29.6 59.9 29.8 59.6 30.6C59.4 31.0 59.4 31.3 59.3 32.7C59.3 34.3 59.2 34.4 59.0 35.0C58.7 35.7 58.7 35.8 58.6 37.1C58.5 38.6 58.5 39.0 58.2 39.7C58.0 40.1 58.0 40.5 57.9 41.6C57.8 42.9 57.8 43.1 57.5 43.8C57.3 44.2 57.3 44.5 57.2 45.7C57.2 47.2 57.2 47.2 56.9 47.8C56.6 48.3 56.6 48.3 56.6 49.9C56.5 51.4 56.5 51.4 56.2 52.0C55.9 52.6 55.9 52.7 55.9 54.1C55.8 55.5 55.8 55.7 55.4 56.4C55.3 56.8 55.2 57.1 55.2 58.2C55.1 59.7 55.1 59.7 54.7 60.8C54.4 61.8 54.3 68.7 54.6 69.3C54.9 69.9 56.3 71.3 57.4 72.0C57.8 72.2 58.4 72.6 58.8 73.0C59.3 73.3 59.8 73.7 60.1 73.9C60.3 74.0 60.8 74.4 61.2 74.7C61.5 75.0 62.1 75.4 62.5 75.6C62.9 75.9 63.4 76.2 63.7 76.5C64.5 77.1 64.5 77.1 65.2 77.2C65.5 77.3 65.9 77.5 66.1 77.6C66.4 77.8 66.6 77.9 67.4 77.9C68.3 78.0 68.4 78.0 68.9 78.4C69.2 78.6 69.4 78.6 70.3 78.6C71.3 78.7 71.4 78.7 71.7 78.9C71.9 79.1 72.3 79.3 72.4 79.3C72.9 79.5 73.4 80.1 73.7 80.6C73.8 80.9 74.0 81.2 74.2 81.5C74.6 82.0 74.6 84.8 74.2 85.4C74.0 85.6 73.8 85.9 73.7 86.2C73.4 86.7 72.9 87.3 72.4 87.5C72.3 87.5 71.9 87.7 71.7 87.9L71.3 88.2L66.1 88.3C63.2 88.3 60.4 88.4 59.8 88.4C59.2 88.4 58.6 88.4 58.6 88.4ZM43.3 55.8C43.1 55.7 42.4 55.1 42.2 54.8C42.2 54.7 42.1 54.2 42.1 53.7C42.0 52.9 42.0 52.7 41.7 52.2C41.3 51.3 41.3 47.6 41.6 47.0C41.9 46.6 42.1 46.2 42.1 45.8C42.1 45.7 42.2 45.4 42.3 45.2C42.4 45.0 42.6 44.5 42.8 44.3C42.9 44.0 43.2 43.5 43.4 43.2C43.6 42.9 43.9 42.4 44.0 42.2C44.1 41.9 44.4 41.5 44.5 41.4C44.8 41.1 44.8 41.0 44.8 40.1C44.9 39.4 44.9 39.2 45.2 38.7C45.5 37.9 45.6 37.7 45.4 33.8C45.3 30.2 45.3 30.0 44.9 29.8C44.3 29.6 42.2 31.5 41.3 33.0C40.7 34.1 39.1 34.1 38.3 33.0C38.0 32.6 38.0 32.3 38.3 31.8C38.4 31.7 38.5 31.3 38.6 31.1C38.7 30.8 38.9 30.4 39.0 30.3C39.1 30.1 39.3 29.8 39.4 29.6C39.7 29.0 40.9 27.8 41.3 27.7C41.5 27.6 41.8 27.4 42.0 27.3C42.2 27.1 42.6 26.9 42.8 26.9C43.0 26.8 43.3 26.7 43.5 26.5C43.8 26.3 44.0 26.3 44.5 26.2C44.9 26.2 45.2 26.1 45.2 26.1C45.6 26.0 46.2 25.2 46.3 24.4C46.3 24.1 46.4 23.7 46.6 23.4C46.7 23.1 46.8 22.5 46.9 22.2C47.0 21.9 47.1 21.4 47.3 21.1C47.4 20.8 47.5 20.3 47.6 20.0C47.6 19.6 47.8 19.2 47.9 18.9C48.1 18.7 48.2 18.3 48.3 18.0C48.7 16.0 51.8 15.9 51.8 17.8C51.8 18.8 51.7 19.7 51.4 20.2C51.2 20.5 51.1 20.9 51.0 21.2C51.0 21.4 50.8 21.8 50.7 22.0C50.5 22.3 50.4 22.6 50.3 23.0C50.2 23.4 50.1 23.8 50.0 24.0C49.8 24.2 49.7 24.6 49.6 25.0C49.6 25.3 49.4 25.8 49.3 26.0C49.1 26.3 49.0 26.6 49.0 27.2C48.9 27.7 48.8 28.1 48.6 28.6C48.3 29.3 48.3 29.3 48.3 32.6C48.3 36.5 48.2 36.1 49.3 37.2C50.2 38.2 50.8 39.0 51.0 39.8C51.1 40.0 51.3 40.4 51.4 40.7C52.3 42.6 50.1 44.5 48.8 42.9C48.7 42.7 48.5 42.3 48.3 42.1C47.9 41.3 47.2 41.6 46.9 42.7C46.8 42.9 46.7 43.2 46.6 43.4C46.4 43.7 46.3 44.0 46.2 44.1C46.1 44.3 46.0 44.6 45.8 44.8C45.7 45.1 45.5 45.4 45.5 45.6C45.4 45.8 45.3 46.1 45.1 46.4C44.7 47.1 44.7 52.3 45.1 53.3C45.7 54.6 44.6 56.1 43.3 55.8Z' },
        'podologie': { vb: '0 0 100 100.7', d: 'M45.9 89.8C45.8 89.8 45.1 89.7 44.3 89.7C42.9 89.6 42.8 89.6 42.4 89.4C42.2 89.2 41.8 89.0 41.6 89.0C41.3 88.9 40.9 88.7 40.6 88.5C40.4 88.4 39.9 88.1 39.6 87.9C38.2 87.2 36.1 84.6 35.8 83.4C35.8 83.2 35.7 83.0 35.6 82.9C35.3 82.5 35.2 82.1 35.2 81.6C35.2 81.3 35.1 81.0 34.9 80.5C34.4 79.5 34.4 76.3 34.9 75.4C35.1 74.9 35.1 74.8 35.2 73.7C35.2 72.7 35.2 72.6 35.5 72.1C35.8 71.7 35.8 71.5 35.9 70.8C35.9 70.1 36.0 69.9 36.2 69.4C36.5 68.9 36.5 68.7 36.6 67.7C36.6 66.9 36.7 66.4 36.9 65.6C37.3 64.0 37.4 61.0 36.9 59.3C36.7 58.6 36.6 57.9 36.6 57.2C36.5 56.3 36.5 56.1 36.2 55.6C36.0 55.1 35.9 54.8 35.9 54.2C35.8 53.6 35.8 53.4 35.5 53.0C35.3 52.7 35.2 52.5 35.2 51.9C35.1 51.3 35.0 51.0 34.8 50.6C34.6 50.1 34.5 49.9 34.5 49.3C34.4 48.7 34.4 48.4 34.2 48.0C33.6 46.8 33.6 41.0 34.2 39.9C34.3 39.6 34.5 39.1 34.5 38.8C34.6 38.6 34.7 38.2 34.8 37.9C35.0 37.7 35.1 37.3 35.2 37.1C35.3 36.7 35.9 35.6 36.2 35.3C36.3 35.1 36.5 34.8 36.7 34.6C37.4 33.4 38.9 31.9 39.9 31.2C40.4 30.9 41.1 30.4 41.4 30.2C41.7 30.0 42.1 29.8 42.2 29.7C42.4 29.7 42.8 29.5 43.1 29.4C43.4 29.2 43.9 29.0 44.1 29.0C44.4 28.9 44.7 28.8 44.8 28.7C45.2 28.4 45.5 28.3 46.1 28.2C46.4 28.2 46.9 28.1 47.2 27.9C48.1 27.5 54.6 27.5 55.8 27.9C56.3 28.1 56.9 28.2 57.3 28.3C57.9 28.3 58.1 28.4 58.5 28.6C58.7 28.8 59.1 28.9 59.3 29.0C59.5 29.1 59.9 29.2 60.0 29.3C60.2 29.5 60.5 29.6 60.6 29.7C60.8 29.7 61.1 29.9 61.3 30.0C61.5 30.1 61.9 30.3 62.1 30.4C63.3 30.8 67.1 34.9 67.6 36.2C67.6 36.5 67.8 36.9 67.9 37.1C68.1 37.4 68.2 37.8 68.3 38.2C68.3 38.6 68.4 38.9 68.6 39.3C69.1 40.2 69.1 43.8 68.6 44.6C68.4 45.1 68.3 45.2 68.3 46.0C68.2 46.8 68.2 46.9 67.9 47.4C67.8 47.6 67.6 48.1 67.6 48.3C67.5 48.6 67.4 49.0 67.2 49.3C67.1 49.6 67.0 50.0 66.9 50.2C66.8 50.4 66.7 50.8 66.5 51.1C66.3 51.4 66.2 51.7 66.2 51.8C66.2 51.8 65.8 52.7 65.2 53.8C64.0 56.4 63.4 57.5 63.4 57.6C63.4 57.7 63.0 58.8 62.4 59.9C62.2 60.2 62.1 60.6 62.0 60.7C62.0 60.8 61.9 61.1 61.8 61.3C61.6 61.4 61.5 61.8 61.4 62.0C61.3 62.3 61.1 62.6 61.0 62.8C60.9 63.1 60.7 63.4 60.7 63.7C60.6 63.9 60.5 64.3 60.3 64.7C60.1 65.1 60.0 65.4 60.0 65.9C59.9 66.4 59.9 66.6 59.6 67.0C59.4 67.5 59.4 67.6 59.3 68.6C59.3 69.7 59.2 69.7 59.0 70.2C58.7 70.7 58.7 70.7 58.6 74.6C58.6 78.7 58.6 78.7 58.1 79.5C58.1 79.7 58.0 80.1 57.9 80.6C57.9 81.3 57.8 81.5 57.6 82.0C57.4 82.3 57.2 82.7 57.2 82.8C57.2 82.9 57.0 83.3 56.9 83.5C56.7 83.8 56.5 84.1 56.5 84.3C56.4 84.5 55.6 85.4 54.0 87.0C53.0 88.0 51.8 88.7 50.8 89.0C50.7 89.0 50.4 89.2 50.1 89.3C49.7 89.6 49.7 89.6 48.3 89.7C47.5 89.7 46.6 89.8 46.4 89.8C46.1 89.8 45.9 89.8 45.9 89.8ZM47.3 85.9C47.6 85.8 48.2 85.6 48.6 85.6C49.1 85.5 49.5 85.4 49.6 85.3C49.8 85.2 50.1 85.0 50.4 84.8C51.2 84.4 52.7 82.9 53.1 82.1C53.2 81.8 53.4 81.5 53.5 81.3C53.6 81.2 53.8 80.8 53.8 80.5C53.8 80.2 54.0 79.7 54.2 79.4C54.5 78.9 54.5 78.9 54.5 77.4C54.5 74.1 54.6 71.9 54.9 70.4C55.1 69.7 55.2 68.9 55.2 68.6C55.2 67.8 55.3 67.0 55.6 66.5C55.7 66.1 55.8 65.8 55.9 65.3C55.9 64.7 56.0 64.5 56.2 64.2C56.4 63.8 56.5 63.5 56.6 63.1C56.6 62.7 56.7 62.4 56.9 62.1C57.1 61.8 57.2 61.5 57.2 61.4C57.2 61.4 57.4 61.1 57.5 60.7C57.7 60.4 57.9 60.0 57.9 59.8C58.0 59.5 58.1 59.2 58.2 59.0C58.4 58.8 58.5 58.4 58.6 58.1C58.7 57.9 58.9 57.5 59.0 57.3C59.1 57.1 59.2 57.0 59.2 56.9C59.2 56.8 60.6 54.1 61.6 52.2C61.8 51.7 62.1 51.2 62.2 51.0C62.2 50.9 62.4 50.6 62.5 50.4C62.6 50.3 62.7 50.0 62.8 49.8C62.8 49.6 63.0 49.2 63.1 49.0C63.2 48.8 63.4 48.3 63.5 48.0C63.5 47.7 63.7 47.2 63.9 47.0C64.0 46.7 64.2 46.3 64.2 45.9C64.3 45.6 64.4 45.1 64.5 44.9C65.0 43.9 65.0 40.4 64.5 39.4C64.3 39.0 64.1 38.6 64.1 38.5C64.1 38.0 61.8 35.1 60.9 34.5C60.0 33.9 58.5 33.2 58.1 33.1C57.9 33.0 57.5 32.9 57.3 32.7C56.9 32.5 56.8 32.5 56.1 32.4C55.4 32.4 55.2 32.3 54.6 32.0C53.7 31.5 49.0 31.5 48.2 32.0C47.7 32.3 47.5 32.3 46.8 32.4C46.1 32.5 45.9 32.5 45.6 32.7C45.3 32.8 45.0 33.0 44.7 33.1C44.4 33.2 44.1 33.3 44.0 33.4C43.9 33.5 43.6 33.7 43.3 33.8C42.5 34.1 39.7 37.0 39.3 37.8C39.2 38.1 39.0 38.4 38.9 38.6C38.8 38.8 38.7 39.1 38.6 39.3C38.6 39.5 38.4 39.9 38.3 40.2C37.7 41.3 37.7 46.7 38.3 47.7C38.5 48.1 38.6 48.4 38.6 49.0C38.7 49.6 38.8 50.0 39.0 50.4C39.1 50.7 39.2 51.1 39.3 51.6C39.4 52.0 39.5 52.4 39.7 52.8C39.9 53.3 39.9 53.5 40.0 54.2C40.0 54.6 40.1 55.1 40.2 55.2C40.5 55.9 40.6 56.3 40.7 57.4C40.7 58.4 40.8 58.5 41.0 59.1C41.5 60.0 41.5 64.5 41.0 65.4C40.7 66.0 40.7 66.0 40.7 67.3C40.6 68.5 40.6 68.6 40.4 69.1C40.1 69.6 40.1 69.8 40.0 70.6C39.9 71.4 39.9 71.7 39.6 72.1C39.4 72.6 39.4 72.9 39.3 73.5C39.2 74.1 39.1 74.5 38.9 75.0C38.5 75.9 38.5 79.6 38.9 80.3C39.0 80.5 39.2 81.0 39.3 81.2C39.3 81.5 39.5 81.9 39.8 82.3C40.0 82.6 40.3 83.0 40.5 83.3C41.3 84.4 42.9 85.4 44.1 85.5C44.4 85.6 45.0 85.7 45.3 85.8C46.1 86.1 46.6 86.1 47.3 85.9ZM70.9 33.6C69.2 33.0 67.9 30.9 68.6 29.7C68.7 29.5 68.9 29.2 69.0 28.9C69.6 27.2 70.9 26.2 72.7 26.2C74.3 26.2 74.7 26.5 75.5 28.0C76.0 28.9 76.0 29.5 75.5 30.4C75.3 30.8 75.1 31.2 75.0 31.4C74.5 32.5 71.8 34.0 70.9 33.6ZM33.7 28.8C32.8 28.5 30.3 25.7 30.3 25.0C30.3 24.9 30.2 24.6 30.0 24.2C29.6 23.5 29.5 21.3 29.8 20.6C30.8 18.1 33.7 16.7 35.7 17.6C36.0 17.8 36.4 18.0 36.7 18.1C37.3 18.3 38.4 19.4 38.6 20.0C38.6 20.2 38.8 20.5 38.9 20.7C39.1 20.9 39.2 21.2 39.3 21.5C39.4 21.7 39.5 22.2 39.7 22.4C40.0 23.0 40.1 26.0 39.8 26.6C39.5 27.1 37.7 28.8 37.3 28.9C36.8 29.0 34.0 29.0 33.7 28.8ZM64.3 27.5C63.4 27.2 62.4 26.2 62.2 25.2C62.0 24.5 62.1 22.8 62.4 22.3C62.5 22.0 62.7 21.6 62.8 21.3C63.9 18.2 67.9 17.7 69.3 20.4C69.8 21.3 69.8 23.5 69.2 24.5C68.1 26.6 65.9 28.0 64.3 27.5ZM45.5 24.1C44.1 23.7 43.0 22.7 42.8 21.6C42.7 21.4 42.6 20.9 42.4 20.6C41.9 19.5 41.9 16.4 42.4 15.5C43.3 13.9 44.5 13.5 46.8 13.8C48.4 14.0 49.5 15.1 49.7 16.8C49.7 17.4 49.8 17.7 50.0 18.2C51.4 21.1 48.5 24.9 45.5 24.1ZM56.0 24.1C55.1 23.9 53.4 22.3 53.2 21.3C52.9 20.5 53.1 17.7 53.5 16.9C53.6 16.6 53.8 16.1 53.9 15.9C54.1 15.2 56.1 13.9 57.1 13.9C58.1 13.9 60.0 15.2 60.5 16.3C60.8 16.9 60.7 20.7 60.4 21.3C60.2 21.6 60.1 21.9 60.0 22.1C59.6 23.3 57.5 24.3 56.0 24.1Z' },
        'maternite': { vb: '0 0 100 100.7', d: 'M33.8 89.6C33.5 89.5 32.9 88.9 32.7 88.4C32.5 88.0 32.5 87.2 32.8 86.3C32.9 85.9 33.1 85.2 33.1 84.6C33.2 83.8 33.2 83.5 33.5 82.9C33.6 82.6 33.8 82.1 33.8 81.9C33.9 81.8 34.0 81.4 34.1 81.1C34.3 80.9 34.4 80.4 34.5 80.1C34.5 79.8 34.7 79.2 34.9 78.9C35.0 78.6 35.2 78.2 35.2 78.0C35.3 77.9 35.4 77.6 35.6 77.3C36.3 75.9 36.2 75.0 35.2 74.0C34.6 73.3 34.0 72.5 33.8 71.9C33.7 71.7 33.6 71.4 33.4 71.1C33.0 70.3 33.0 69.6 33.0 59.1C33.0 48.2 33.1 47.1 33.4 46.4C33.6 46.1 33.7 45.7 33.8 45.5C34.0 44.6 35.2 42.6 36.0 41.7C36.9 40.6 37.7 39.3 38.0 38.4C38.1 38.0 38.3 37.5 38.4 37.2C38.6 36.7 38.7 35.6 38.7 34.6C38.7 33.9 38.6 33.5 37.9 32.7C37.3 31.9 36.8 31.1 36.6 30.4C36.4 29.8 36.2 29.7 34.8 29.6C33.5 29.6 33.1 29.4 31.9 28.8C31.2 28.4 30.0 27.0 29.4 25.8C28.7 24.7 28.7 20.4 29.3 19.3C29.5 19.1 29.7 18.6 29.8 18.4C30.5 17.1 32.5 15.5 34.0 15.2C34.4 15.1 34.8 14.9 35.0 14.9C35.6 14.6 36.6 14.6 37.4 14.9C38.4 15.2 38.4 15.2 39.8 13.8C40.5 13.1 41.3 12.4 41.6 12.2C42.9 11.4 43.2 11.2 43.7 11.0C44.0 11.0 44.4 10.8 44.6 10.6C44.9 10.5 45.2 10.4 45.8 10.3C46.3 10.3 46.7 10.2 47.1 10.1C47.9 9.7 49.8 9.7 51.0 10.1C51.3 10.2 51.9 10.3 52.3 10.3C53.1 10.4 53.5 10.5 53.8 10.7C54.0 10.8 54.3 11.0 54.7 11.0C56.1 11.4 59.0 13.5 60.5 15.3C61.0 15.8 62.0 17.4 62.0 17.5C62.0 17.6 62.1 17.9 62.3 18.4C63.1 20.1 62.9 22.6 61.8 24.0C61.3 24.7 61.4 24.6 61.1 25.8C60.8 27.0 60.8 27.3 61.1 28.2C61.3 28.9 61.3 29.0 61.3 30.4C61.3 32.2 61.3 32.2 60.4 32.5C59.7 32.6 58.9 33.5 58.6 34.3C58.6 34.5 58.4 34.8 58.2 35.1C58.1 35.3 57.8 35.8 57.7 36.1C56.7 37.7 55.3 38.5 53.0 38.7C51.2 38.8 51.1 38.8 50.8 39.4C50.1 40.8 50.5 41.5 52.9 43.3C53.5 43.7 54.3 44.4 54.8 44.9C55.3 45.3 55.9 45.8 56.2 46.0C56.5 46.2 56.8 46.4 57.0 46.5C57.2 46.7 57.7 47.1 58.2 47.5C60.3 49.4 61.2 50.4 61.4 51.5C61.4 51.7 61.6 52.1 61.7 52.3C61.8 52.6 61.9 53.0 61.9 53.7C62.0 54.9 62.0 55.0 63.3 55.7C64.5 56.3 65.2 56.7 65.8 57.3C66.1 57.5 66.5 57.9 66.7 58.0C68.0 59.0 69.8 61.0 70.3 62.0C70.4 62.3 70.6 62.7 70.7 62.8C70.8 63.0 71.0 63.3 71.0 63.4C71.1 63.6 71.2 63.9 71.4 64.1C71.5 64.4 71.6 64.6 71.7 64.7C71.7 64.9 71.9 65.2 72.0 65.6C72.2 66.1 72.3 66.5 72.4 67.0C72.5 67.5 72.6 68.0 72.7 68.3C73.2 69.5 73.2 73.2 72.7 74.7C72.6 75.1 72.5 75.7 72.4 76.1C72.4 76.6 72.3 77.0 72.1 77.4C71.9 77.7 71.8 78.1 71.7 78.4C71.7 78.6 71.5 79.0 71.3 79.2C71.2 79.5 71.0 79.8 70.9 80.0C70.9 80.2 70.6 80.6 70.4 81.0C70.1 81.4 69.7 81.9 69.6 82.2C69.2 82.9 67.0 85.1 66.4 85.4C66.1 85.5 65.6 85.9 65.2 86.2C64.8 86.5 64.3 86.8 64.1 86.9C63.7 87.1 63.5 87.3 63.4 88.1C63.0 89.7 60.9 90.2 59.8 89.0C59.4 88.5 59.3 88.2 59.3 86.9C59.3 85.3 59.6 84.7 60.7 84.1C62.6 83.1 63.2 82.7 64.6 81.5C65.6 80.6 66.7 79.2 66.9 78.7C67.1 78.4 67.2 78.1 67.3 77.9C67.8 77.1 68.3 75.9 68.3 75.5C68.4 75.3 68.5 74.8 68.6 74.4C69.1 73.4 69.1 70.4 68.7 69.2C68.5 68.8 68.4 68.2 68.3 67.9C68.2 67.1 67.2 64.9 66.4 63.8C66.1 63.5 65.8 63.0 65.6 62.7C65.1 62.0 63.8 60.7 63.2 60.3C62.9 60.2 62.5 59.9 62.2 59.7C61.9 59.5 61.6 59.3 61.5 59.3C61.5 59.3 61.1 59.2 60.8 59.0C60.4 58.8 59.9 58.6 59.7 58.5C58.2 58.2 57.5 57.2 57.8 55.7C58.3 53.2 57.3 51.4 54.1 49.2C53.6 48.9 52.9 48.4 52.6 48.1C52.2 47.8 51.6 47.2 51.1 46.9C50.6 46.6 49.8 46.0 49.4 45.5C46.9 43.2 47.2 43.6 46.7 41.9C46.4 41.0 46.4 40.6 46.7 39.9C46.8 39.7 46.9 39.1 46.9 38.5C47.1 35.4 48.6 33.9 50.4 34.9C51.1 35.3 52.7 35.3 53.5 34.9C54.4 34.4 54.9 33.8 55.7 32.3C56.2 31.2 56.4 30.9 56.9 30.4C57.7 29.6 57.8 29.3 57.6 28.6C57.0 26.0 57.3 23.1 58.4 21.5C58.8 20.8 58.8 19.9 58.4 19.0C58.0 18.2 56.1 16.3 55.3 15.9C53.0 14.7 52.5 14.5 51.8 14.4C51.4 14.4 50.8 14.3 50.3 14.2C49.3 13.9 48.6 13.9 47.8 14.1C47.5 14.2 46.9 14.4 46.5 14.4C45.8 14.6 44.5 15.1 43.9 15.6C43.8 15.7 43.4 16.0 43.1 16.2C42.6 16.6 41.5 17.8 40.7 19.0C39.9 20.3 38.9 20.4 37.6 19.3C36.8 18.5 36.0 18.3 35.0 18.6C34.6 18.7 33.5 19.7 33.3 20.2C32.3 22.1 32.2 22.8 32.9 24.2C33.3 25.1 33.4 25.2 34.2 25.8C35.0 26.3 35.2 26.3 36.1 25.9C37.7 25.0 39.0 25.3 39.3 26.6C39.4 26.8 39.5 27.2 39.6 27.5C39.7 27.8 39.9 28.2 40.0 28.5C40.2 29.4 41.3 31.2 42.0 32.0C42.5 32.5 42.7 32.8 42.7 33.0C42.8 33.5 42.7 35.7 42.5 36.1C42.2 37.0 42.1 37.5 42.0 38.2C41.9 38.6 41.8 39.0 41.7 39.2C41.6 39.4 41.5 39.8 41.4 40.1C41.2 40.7 40.8 41.5 40.3 42.2C40.2 42.4 40.0 42.8 39.8 43.0C39.6 43.3 39.3 43.7 39.1 43.9C38.7 44.4 38.2 45.2 37.9 45.9C37.8 46.2 37.6 46.6 37.5 46.8C36.9 48.0 36.8 69.2 37.5 70.3C37.6 70.4 37.8 70.8 37.9 71.0C38.3 71.6 39.2 72.3 40.1 72.5C40.4 72.5 41.0 72.7 41.4 72.8C41.8 73.0 42.5 73.1 42.8 73.1C43.2 73.2 43.8 73.3 44.2 73.5C44.7 73.7 45.1 73.7 45.8 73.8C46.5 73.9 47.0 73.9 47.4 74.1C48.4 74.4 48.6 74.5 49.3 74.5C50.0 74.5 50.6 74.6 51.4 74.9C51.9 75.1 54.7 75.4 55.9 75.4C56.9 75.4 57.7 73.8 57.1 72.8C56.9 72.4 55.8 71.8 54.9 71.7C54.6 71.7 54.0 71.5 53.7 71.4C53.4 71.2 52.9 71.1 52.6 71.0C52.2 71.0 51.6 70.8 51.3 70.6C50.9 70.5 50.5 70.3 50.2 70.3C50.0 70.3 49.5 70.1 49.1 70.0C48.7 69.7 48.3 69.7 47.8 69.6C47.3 69.6 47.0 69.5 46.6 69.3C46.2 69.1 45.7 69.0 45.3 69.0C44.6 68.9 43.6 68.4 43.1 67.9C42.6 67.5 42.5 66.6 42.6 65.5C42.6 64.9 42.7 62.7 42.7 60.5C42.7 55.1 42.7 54.1 43.0 53.7C43.5 53.0 45.2 52.9 45.8 53.5C46.2 54.0 46.2 54.0 46.2 59.6C46.3 65.4 46.2 65.2 46.8 65.4C46.9 65.5 47.3 65.7 47.7 65.8C48.0 66.0 48.6 66.2 49.0 66.2C49.4 66.3 49.9 66.5 50.2 66.6C50.5 66.7 50.9 66.9 51.3 66.9C51.6 67.0 52.2 67.1 52.5 67.2C52.7 67.3 53.3 67.5 53.7 67.6C54.1 67.7 54.7 67.9 54.9 68.0C55.2 68.1 55.7 68.2 56.0 68.3C56.4 68.4 56.8 68.5 57.0 68.6C57.2 68.7 57.6 68.8 57.9 68.9C58.9 69.2 59.7 69.8 60.2 70.8C61.1 72.2 61.1 75.4 60.3 76.9C59.1 79.1 56.9 79.8 54.2 79.0C53.5 78.7 53.1 78.7 51.8 78.6C50.6 78.5 50.1 78.4 49.5 78.2C49.1 78.1 48.5 78.0 47.7 77.9C46.8 77.9 46.4 77.8 45.8 77.6C45.3 77.4 44.9 77.3 44.1 77.2C43.4 77.2 42.9 77.1 42.4 76.9C40.6 76.2 39.7 76.7 39.3 78.5C39.2 78.7 39.1 79.1 39.0 79.4C38.8 79.7 38.7 80.1 38.6 80.4C38.6 80.6 38.4 81.1 38.2 81.5C38.1 81.8 37.9 82.3 37.9 82.5C37.9 82.7 37.7 83.1 37.6 83.4C37.4 83.7 37.3 84.1 37.2 84.6C37.2 85.1 37.0 85.6 36.9 86.0C36.7 86.4 36.6 86.8 36.6 87.4C36.4 89.2 35.4 90.0 33.8 89.6Z' },
        'performance': { vb: '0 0 100 100.7', d: 'M57.4 82.8C57.3 82.8 57.1 82.7 56.9 82.5C56.7 82.4 56.4 82.2 56.2 82.2C55.7 82.1 54.6 81.0 54.3 80.5C54.0 79.9 54.1 77.4 54.4 76.8C54.6 76.6 54.7 76.2 54.8 76.0C54.9 75.8 55.0 75.5 55.1 75.3C55.3 75.1 55.4 74.7 55.5 74.5C55.5 74.3 55.7 73.9 55.8 73.7C55.9 73.5 56.1 73.1 56.2 72.9C56.3 72.6 56.4 72.2 56.5 72.1C56.6 71.9 56.8 71.5 56.8 71.4C56.9 71.2 57.1 70.8 57.2 70.5C57.4 70.2 57.5 69.9 57.5 69.8C57.5 69.7 57.7 69.3 57.9 68.9C58.1 68.5 58.2 68.2 58.2 68.1C58.2 68.0 58.4 67.7 58.5 67.4C58.7 67.1 58.9 66.7 58.9 66.5C59.0 66.4 59.1 66.0 59.2 65.8C59.6 65.0 59.0 64.3 57.2 63.7C57.0 63.6 56.7 63.5 56.4 63.4C56.2 63.2 55.2 62.8 54.3 62.3C53.4 61.9 52.5 61.5 52.4 61.4C50.6 60.5 50.0 60.2 50.0 60.2C49.9 60.2 49.7 60.1 49.5 59.9C47.8 58.9 46.8 59.2 45.8 61.0C45.5 61.6 45.1 62.0 44.1 63.1C43.7 63.5 43.2 64.1 43.1 64.4C42.7 64.9 42.5 65.3 41.7 66.2C41.4 66.6 41.0 67.1 40.8 67.4C40.2 68.6 37.8 70.9 37.0 71.2C36.7 71.3 36.3 71.5 36.1 71.6C35.9 71.7 35.5 71.9 35.2 71.9C35.0 72.0 34.6 72.1 34.5 72.2C34.3 72.3 34.0 72.5 33.8 72.5C33.6 72.6 33.1 72.8 32.7 73.0C32.3 73.2 31.7 73.4 31.4 73.6C30.4 74.1 29.1 74.6 28.9 74.7C28.7 74.7 28.5 74.8 28.3 75.0C28.1 75.1 27.7 75.2 27.5 75.3C27.2 75.4 26.9 75.5 26.7 75.6C26.5 75.8 26.1 75.9 25.9 76.0C25.6 76.1 25.3 76.3 25.2 76.4C25.0 76.5 24.7 76.6 24.5 76.7C24.2 76.8 23.8 77.0 23.6 77.1C21.6 78.2 18.6 77.3 17.8 75.4C17.7 75.2 17.6 74.8 17.5 74.6C17.2 74.0 17.2 73.4 17.5 72.9C17.6 72.7 17.8 72.2 17.8 72.0C18.1 71.1 19.2 70.2 20.3 69.9C20.5 69.8 21.0 69.7 21.2 69.5C21.5 69.4 21.8 69.3 21.9 69.2C22.1 69.2 23.3 68.6 24.2 68.2C24.4 68.1 24.8 67.9 25.1 67.8C25.3 67.7 25.7 67.6 25.8 67.5C26.0 67.4 26.3 67.3 26.5 67.2C26.8 67.1 27.2 66.9 27.5 66.8C27.7 66.6 28.3 66.4 28.7 66.2C29.1 66.0 29.8 65.7 30.2 65.5C30.7 65.3 31.1 65.1 31.2 65.0C31.4 65.0 31.6 64.9 31.8 64.8C32.1 64.6 32.5 64.4 32.7 64.3C33.3 64.1 34.0 63.5 34.3 62.9C34.4 62.7 34.8 62.1 35.3 61.6C35.7 61.1 36.2 60.5 36.4 60.2C36.5 59.9 37.0 59.3 37.4 58.8C37.9 58.3 38.4 57.6 38.7 57.2C38.9 56.9 39.3 56.3 39.7 55.9C40.0 55.5 40.4 55.0 40.5 54.8C40.7 54.5 41.0 54.1 41.2 53.8C41.4 53.5 41.7 53.0 41.9 52.7C42.0 52.4 42.2 52.0 42.3 51.9C42.4 51.7 42.7 51.1 43.0 50.4C44.2 48.1 44.9 46.7 45.3 46.1C45.5 45.8 45.8 45.4 45.8 45.2C45.9 45.0 46.1 44.7 46.2 44.6C46.3 44.4 46.5 44.1 46.6 43.8C47.1 42.8 48.5 40.3 48.9 39.6C49.1 39.3 49.3 39.0 49.3 38.9C49.3 38.9 49.4 38.7 49.6 38.4C50.0 37.9 50.0 37.5 49.8 37.2C49.5 37.0 42.0 36.9 41.4 37.1C41.0 37.3 38.9 39.4 38.3 40.4C37.7 41.2 37.3 41.7 36.2 42.8C35.8 43.3 35.2 44.0 35.0 44.4C33.8 46.0 31.8 46.9 30.8 46.3C30.6 46.1 30.3 45.9 30.1 45.9C29.1 45.5 28.1 43.9 28.1 42.6C28.1 41.8 28.2 41.6 28.9 40.6C29.9 39.2 30.0 39.0 31.1 37.8C31.7 37.2 32.4 36.3 32.7 35.8C33.0 35.4 33.6 34.6 34.1 34.1C34.6 33.5 35.2 32.7 35.5 32.3C36.2 31.4 37.2 30.4 37.6 30.2C37.8 30.2 38.2 30.0 38.6 29.8L39.2 29.5L46.0 29.5L52.9 29.5L53.4 29.8C53.7 29.9 54.1 30.1 54.3 30.1C54.9 30.3 56.9 31.4 57.7 32.0C58.1 32.3 58.6 32.7 58.9 32.9C59.3 33.1 59.9 33.6 60.4 34.0C60.8 34.4 61.5 35.0 61.8 35.3C62.9 36.1 63.7 36.7 64.8 37.8C65.4 38.4 66.4 39.2 67.0 39.6C67.6 40.1 68.3 40.6 68.5 40.8C69.2 41.3 70.4 41.3 71.2 40.8C71.4 40.6 71.8 40.4 72.0 40.3C72.3 40.2 72.5 40.1 72.6 40.1C72.6 40.0 73.2 39.7 73.9 39.4C74.6 39.0 75.3 38.6 75.5 38.5C76.3 38.0 78.1 37.1 78.5 37.0C78.7 36.9 79.1 36.8 79.3 36.7C80.8 36.0 83.3 37.6 83.6 39.4C84.0 42.1 83.3 42.9 78.8 45.1C78.4 45.3 78.1 45.5 78.0 45.5C78.0 45.6 77.8 45.7 77.5 45.8C77.3 45.9 76.9 46.1 76.6 46.3C76.4 46.4 76.1 46.6 76.0 46.6C76.0 46.6 75.8 46.7 75.6 46.8C75.4 46.9 75.0 47.1 74.6 47.3C72.5 48.4 71.9 48.7 71.7 48.8C71.6 48.8 71.3 49.0 71.1 49.1C69.9 49.8 67.6 49.3 66.2 48.0C65.9 47.8 65.4 47.4 65.1 47.3C64.5 46.8 64.1 46.5 63.1 45.6C62.7 45.2 62.1 44.7 61.8 44.6C61.6 44.4 61.1 44.1 60.7 43.8C59.6 42.9 59.3 42.9 58.9 43.9C58.7 44.2 58.6 44.4 58.5 44.5C58.4 44.6 58.3 44.9 58.2 45.1C58.1 45.4 58.0 45.8 57.8 45.9C57.7 46.1 57.6 46.3 57.5 46.5C57.5 46.7 57.3 47.0 57.2 47.2C56.9 47.7 56.7 48.0 55.9 49.6C55.3 50.9 55.2 51.1 54.7 51.9C54.0 53.1 54.0 53.1 56.7 54.5C57.4 54.8 58.5 55.4 59.2 55.8C59.9 56.2 60.7 56.6 61.0 56.8C61.3 56.9 61.6 57.1 61.7 57.2C61.9 57.3 62.1 57.4 62.3 57.5C62.5 57.6 62.9 57.8 63.1 57.9C63.3 58.0 63.6 58.2 63.8 58.2C63.9 58.3 64.2 58.4 64.4 58.6C64.6 58.7 64.9 58.8 65.1 58.9C65.7 59.1 67.1 60.5 67.6 61.4C67.9 62.0 67.8 65.3 67.5 66.0C67.4 66.2 67.2 66.6 67.1 66.8C67.1 67.0 66.9 67.4 66.8 67.6C66.6 67.8 66.5 68.2 66.4 68.4C66.3 68.6 66.2 68.9 66.1 69.1C66.0 69.2 65.8 69.6 65.7 69.9C65.6 70.2 65.5 70.6 65.4 70.8C65.3 70.9 65.1 71.3 65.1 71.5C65.0 71.8 64.9 72.2 64.7 72.4C64.6 72.6 64.4 73.0 64.4 73.2C64.3 73.3 64.2 73.7 64.0 73.9C63.9 74.1 63.7 74.5 63.7 74.7C63.6 75.0 63.4 75.3 63.3 75.5C63.2 75.7 63.1 76.1 63.0 76.3C63.0 76.5 62.8 76.9 62.7 77.2C62.5 77.5 62.3 77.8 62.3 78.0C62.2 78.2 62.1 78.6 61.9 78.8C61.8 79.0 61.6 79.3 61.6 79.4C61.7 80.1 60.3 81.9 59.5 82.2C59.3 82.2 59.0 82.4 58.7 82.5C58.4 82.8 57.7 82.9 57.4 82.8ZM63.9 30.7C63.7 30.6 63.4 30.5 63.2 30.4C63.0 30.3 62.7 30.2 62.4 30.1C60.6 29.8 57.8 27.0 57.6 25.5C57.5 25.2 57.4 24.8 57.3 24.4C56.9 23.6 56.8 22.3 57.1 21.5C57.4 20.6 57.5 20.3 57.6 20.0C57.7 19.2 59.5 16.9 60.3 16.5C60.5 16.4 60.8 16.2 60.9 16.1C61.1 16.0 61.6 15.8 62.0 15.5L62.9 15.1L65.0 15.1C67.2 15.1 67.2 15.1 67.8 15.4C68.1 15.6 68.5 15.8 68.6 15.8C69.4 16.1 71.1 17.5 71.8 18.7C72.5 19.7 72.5 19.7 72.6 20.6C72.6 21.0 72.8 21.5 72.9 21.8C73.2 22.6 73.2 23.3 72.9 24.0C72.8 24.3 72.6 24.7 72.6 25.0C72.6 25.3 72.5 25.6 72.4 25.8C72.3 25.9 72.0 26.4 71.9 26.7C71.4 27.6 70.1 29.0 69.3 29.3C69.0 29.5 68.6 29.7 68.5 29.8C68.3 29.9 67.9 30.1 67.6 30.1C67.3 30.2 66.9 30.4 66.6 30.5C65.9 30.8 64.5 30.9 63.9 30.7Z' }
    };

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
        } else if (sym.icon && SYMPTOM_ICONS[sym.icon]) {
            const ic = SYMPTOM_ICONS[sym.icon];
            const box = document.createElement('div');
            box.className = 'art-icon';
            box.innerHTML = '<span class="disc"><svg viewBox="' + ic.vb + '" aria-hidden="true"><path fill="#FFFFFF" fill-rule="evenodd" d="' + ic.d + '"/></svg></span>';
            media.appendChild(box);
        } else {
            const ph = document.createElement('div');
            ph.className = 'art-ph';
            ph.style.setProperty('--c1', sym.c1);
            ph.innerHTML = '<img src="' + APP_LOGO + '" alt="" draggable="false">';
            media.appendChild(ph);
        }

        return media;
    }

    /** La ligne « version · Proposé par » s'aligne sur le bord droit de la grille de l'accueil. */
    function alignFootToGrid() {
        const g = document.getElementById('home-grid');
        if (!g || !g.offsetWidth) return;
        const r = g.getBoundingClientRect();
        document.documentElement.style.setProperty('--grid-right', Math.max(0, window.innerWidth - r.right) + 'px');
    }
    if (window.ResizeObserver) new ResizeObserver(alignFootToGrid).observe(document.getElementById('home-grid'));
    window.addEventListener('resize', alignFootToGrid);

    function buildMosaic() {
        // Grille toujours de 5 colonnes et de 2 rangées de haut (même taille de carte quel que soit le nombre) :
        // les 5 premières en haut, les suivantes en bas, centrées.
        const n = Math.min(SYMPTOMS.length, 10);
        const top = Math.min(n, 5);
        const cols = 5;
        mosaic.textContent = '';
        const rows = [document.createElement('div')];
        if (n > 5) rows.push(document.createElement('div'));
        rows.forEach((r) => { r.className = 'mosaic-row'; mosaic.appendChild(r); });
        mosaic.parentElement.style.setProperty('--cols', cols);
        mosaic.parentElement.style.setProperty('--rows', 2);
        alignFootToGrid();
        SYMPTOMS.slice(0, n).forEach((sym, i) => {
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
            rows[i < top ? 0 : 1].appendChild(tile);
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
        what:      { title: (s) => (s.cats && s.cats.what.title) || 'C\'est quoi ?', sub: (s) => (s.cats && s.cats.what.sub) || '', img: null,
                     soon: 'Cette explication arrive bientôt sur cet écran.' },
        daily:     { title: (s) => (s.cats && s.cats.daily.title) || 'Conseils au quotidien', sub: (s) => (s.cats && s.cats.daily.sub) || '', img: null,
                     soon: 'Ces conseils arrivent bientôt sur cet écran.' },
    };

    let detail = null;

    /** Libellés courts des rubriques sur la fiche (provisoires, en dur) : « Les » est affiché en plus fin. */
    const RUBRIC_SHORT = {
        what: { word: 'Comprendre' },
        eval: { word: 'Évaluer' },
        solutions: { pre: 'Les', word: 'Solutions' },
        daily: { pre: 'Les', word: 'Conseils' },
    };

    /** Titre de l'écran ouvert depuis la fiche : « Comprendre mon mal de dos », « Les solutions pour ma podologie »… */
    const RUBRIC_LONG = { what: 'Comprendre', eval: 'Évaluer', solutions: 'Les solutions pour', daily: 'Les conseils pour' };
    function rubricTitle(key, sym) {
        return RUBRIC_LONG[key] + ' ' + possessive(sym).toLowerCase() + ' ' + sym.title.toLowerCase();
    }

    /** « Mon » ou « Ma » devant le nom de la catégorie (provisoire) : « Mes » pour un pluriel, « Mon » devant une voyelle. */
    const POSSESSIVES = { 'dos': 'Mon', 'entorses': 'Mes' };
    function possessive(sym) {
        if (POSSESSIVES[sym.key]) return POSSESSIVES[sym.key];
        return /^[aeiouyàâéèêëîïôûüh]/i.test(sym.title) ? 'Mon' : 'Ma';
    }

    /** Mélange de deux couleurs hexadécimales : t = part de la première (teinte 18 % = mixHex(c, BG, .18)). */
    const BG = '#0E2841';
    function mixHex(a, b, t) {
        const x = parseInt(a.slice(1), 16), y = parseInt(b.slice(1), 16);
        const ch = (sh) => Math.round(((x >> sh) & 255) * t + ((y >> sh) & 255) * (1 - t));
        return '#' + ((1 << 24) | (ch(16) << 16) | (ch(8) << 8) | ch(0)).toString(16).slice(1);
    }

    /**
     * Couleurs des écrans d'une catégorie : sa couleur assombrie vers le noir en fond (un voile navy virerait le
     * jaune au kaki), cartes un ton plus sombre, filets plus clairs, fond des illustrations entre les deux.
     */
    function catTheme(c1) {
        const bg = shade(c1, -.45);
        return {
            bg,
            card: shade(c1, -.6),
            raised: shade(c1, -.52),
            line: mixHex(bg, '#FFFFFF', .8),
            pl: shade(c1, -.22),
            // Cartes claires : papier à peine teinté, encre navy, fond d'illustration pastel, ombre de la couleur.
            paper: mixHex(c1, '#FFFFFF', .06),
            ink: '#0E2841',
            ink2: mixHex('#0E2841', '#FFFFFF', .72),
            plLight: mixHex(c1, '#FFFFFF', .2),
            shadow: 'rgba(' + parseInt(shade(c1, -.8).slice(1, 3), 16) + ',' + parseInt(shade(c1, -.8).slice(3, 5), 16) + ',' + parseInt(shade(c1, -.8).slice(5, 7), 16) + ',.35)',
        };
    }
    function applyCatTheme(c1) {
        const t = catTheme(c1), root = document.documentElement.style;
        root.setProperty('--cat-bg', t.bg);
        root.setProperty('--cat-c1', c1);
        root.setProperty('--cat-card', t.card);
        root.setProperty('--cat-raised', t.raised);
        root.setProperty('--cat-line', t.line);
        root.setProperty('--cat-paper', t.paper);
        root.setProperty('--cat-ink', t.ink);
        root.setProperty('--cat-ink-2', t.ink2);
        root.setProperty('--cat-shadow', t.shadow);
        return t;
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
        // Sur carte claire : fond pastel léger, disque un ton plus soutenu pour rester visible.
        view.style.setProperty('--pl', catTheme(sym.c1).plLight);
        view.style.setProperty('--pm', mixHex(sym.c1, '#FFFFFF', .5));
        view.style.setProperty('--pd', shade(sym.c1, -.35));
        // « Mon mal de dos » : possessif en maigre devant le nom de la catégorie (provisoire, en dur).
        const h1 = $('sy-title');
        h1.textContent = '';
        const pre = document.createElement('span');
        pre.className = 'sy-pre';
        pre.textContent = possessive(sym);
        h1.append(pre, ' ' + sym.title);
        $('sy-sub').textContent = sym.sub;
        const theme = applyCatTheme(sym.c1);

        view.querySelectorAll('.sy-cat').forEach((btn) => {
            const cat = CATEGORIES[btn.dataset.cat];
            btn.innerHTML = '<div class="sy-illo"></div><div class="sy-txt"><b></b><span></span></div>';
            const slot = btn.querySelector('.sy-illo');
            if (cat.img) {
                slot.innerHTML = '<img alt="" draggable="false">';
                slot.firstChild.src = cat.img;
            } else {
                // Pictogramme au trait blanc dans un disque clair, comme les tuiles de l'accueil.
                slot.classList.add('is-icon');
                slot.innerHTML = '<div class="disc"><svg viewBox="0 0 100 100" aria-hidden="true">' + RUBRIC_ICONS[btn.dataset.cat] + '</svg></div>';
                // Longueur de chaque trait ramenée à 1 : le dessin progressif marche quelle que soit la forme.
                slot.querySelectorAll('svg *').forEach((el) => el.setAttribute('pathLength', '1'));
            }
            // Libellé court (en dur pour l'instant) ; le titre complet reste celui de l'écran ouvert.
            const short = RUBRIC_SHORT[btn.dataset.cat];
            const b = btn.querySelector('.sy-txt b');
            if (short.pre) {
                const sm = document.createElement('small');
                sm.textContent = short.pre;
                b.append(sm, ' ' + short.word);
            } else {
                b.textContent = short.word;
            }
            btn.dataset.title = rubricTitle(btn.dataset.cat, sym);
            btn.querySelector('.sy-txt span').textContent = cat.sub(sym);
        });

        view.classList.remove('open', 'leaving', 'settled');
        const leavingHome = currentView === 'home';
        if (leavingHome && !reducedMotion()) document.body.classList.add('foot-leave', 'bg-cat');
        const reveal = () => {
            document.body.classList.remove('foot-leave', 'foot-return', 'bg-cat');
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
    /** Durée de l'agrandissement de la carte jusqu'à l'écran suivant (même valeur que --zoom-ms en CSS). */
    const ZOOM_MS = 700;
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
        }, ZOOM_MS);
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
            view.classList.remove('open', 'leaving', 'leaving-all', 'settled');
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
        // La bande garde la couleur de la catégorie jusqu'à ce que le bandeau remonte (0,5 s).
        document.body.classList.add('foot-return', 'bg-cat');
        setTimeout(() => document.body.classList.remove('bg-cat'), 500);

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
        setTimeout(() => { home.classList.remove('returning'); tiles[index].classList.remove('back-target'); document.body.classList.remove('foot-return'); }, 1600);
    }

    $('sy-back').addEventListener('click', () => closeDetail(false));
    document.querySelectorAll('.sy-cat').forEach((btn) => btn.addEventListener('click', () => {
        const key = btn.dataset.cat;
        const cat = CATEGORIES[key];
        const sym = detail && SYMPTOMS[detail.i];
        // Contenu de la rubrique (plus tard depuis le CMS) : une vidéo s'ouvre dans son écran ; sinon « bientôt ».
        const content = sym && sym.content && sym.content[key];
        if (content && content.type === 'eval') {
            openEval(content, sym, btn.dataset.title, btn.querySelector('.sy-illo') || btn);
            return;
        }
        if (content && content.type === 'faq' && content.items && content.items.length) {
            openFaq(content, sym, btn.dataset.title, btn.querySelector('.sy-illo') || btn);
            return;
        }
        if (content && content.type === 'videos' && content.items && content.items.length) {
            openList(content, sym, btn.dataset.title, btn.querySelector('.sy-illo') || btn);
            return;
        }
        if (content && content.type === 'video' && content.src) {
            openVideo(content, sym, btn.dataset.title, btn.querySelector('.sy-illo') || btn);
            return;
        }
        info(btn.dataset.title, cat.soon);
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
        // Coins de l'élément de départ (un disque reste un disque), 1,6rem par défaut.
        if (!radius) {
            const br = getComputedStyle(el).borderTopLeftRadius;
            radius = br.endsWith('%') ? (r.width * parseFloat(br) / 100) + 'px' : (parseFloat(br) ? br : '1.6rem');
        }
        return 'inset(' + px(r.top) + ' ' + px(innerWidth - r.right) + ' ' + px(innerHeight - r.bottom) + ' ' + px(r.left) + ' round ' + radius + ')';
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
    function openVideo(content, sym, label, fromEl, under, autoplay) {
        const view = $('view-video');
        if (vd.anim) return;
        vd.fromEl = fromEl || null;
        vd.under = under || 'symptom';
        vd.radius = vd.under === 'symptom' ? null : '1.2rem';
        view.style.setProperty('--p', sym.c1);
        view.style.setProperty('--pl', catTheme(sym.c1).pl);
        view.style.setProperty('--pd', mixHex(sym.c1, '#000000', .8));
        // Le libellé contient déjà la catégorie (« Comprendre mon mal de dos »).
        $('vd-kicker').textContent = label;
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
        // Lancée tout de suite, dans le toucher même (iOS n'autorise le son que pendant un geste) ; refus = bouton lecture.
        if (autoplay) {
            audioUnlock();
            vdVideo.play().catch(() => paintVideo());
        }
        paintVideo();

        view.classList.remove('open', 'closing');
        if (reducedMotion() || !fromEl) {
            show('video');
            settleSymptom();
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
                if (currentView === 'video') { $('view-' + vd.under).classList.remove('on'); settleSymptom(); }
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
    /**
     * La fiche passe en « settled » au moment où elle est cachée par l'écran suivant (jamais pendant qu'on la voit :
     * changer d'animation en cours ferait sauter les disques). À son retour, l'entrée n'est donc pas rejouée.
     */
    function settleSymptom() {
        const v = $('view-symptom');
        if (v.classList.contains('open')) v.classList.add('settled');
    }

    function subOpen(name, st, fromEl, under) {
        const view = $('view-' + name);
        st.fromEl = fromEl || null;
        st.under = under || 'symptom';
        view.classList.remove('open', 'closing', 'from-card');
        if (reducedMotion() || !fromEl) {
            show(name);
            settleSymptom();
            view.classList.add('open');
            return;
        }
        // Départ : la découpe a la taille de la carte, et sa couleur ; les deux s'ouvrent ensemble.
        const fromBg = getComputedStyle(fromEl).backgroundColor;
        if (fromBg && fromBg !== 'transparent' && !/rgba\(.*,\s*0\)$/.test(fromBg)) view.style.setProperty('--from-bg', fromBg);
        else view.style.removeProperty('--from-bg');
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
            if (currentView === name) { $('view-' + st.under).classList.remove('on'); settleSymptom(); }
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
        $('vl-sub').textContent = n + (n > 1 ? ' vidéos' : ' vidéo');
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
                openVideo(item, vl.sym, vl.label, thumb, 'vlist', true);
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
        view.style.setProperty('--pl', catTheme(sym.c1).pl);
        view.style.setProperty('--pm', shade(sym.c1, .6));
        view.style.setProperty('--pd', shade(sym.c1, -.35));
        view.style.setProperty('--pt', mixHex(sym.c1, '#1A3757', .1));
        $('fq-title').textContent = label;
        const n = faq.items.length;
        $('fq-sub').textContent = n + (n > 1 ? ' questions' : ' question');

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
        view.style.setProperty('--pl', catTheme(sym.c1).pl);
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
        $('ev-sub').textContent = 'Faites le point en quelques minutes';
        const n = content.quiz && content.quiz.questions ? content.quiz.questions.length : 0;
        const entries = [
            { key: 'bilan', title: 'Mon bilan personnel', sub: 'Quelques questions simples sur votre douleur, pour préparer l\'échange avec le pharmacien.' },
            { key: 'quiz', title: (content.quiz && content.quiz.title) || 'Le quiz', sub: 'Testez vos connaissances et découvrez les bons réflexes au quotidien.' },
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
            // Pictogramme au trait blanc dans un disque clair, comme les tuiles de l'accueil et les rubriques.
            card.classList.add('is-icon');
            card.innerHTML = '<div class="disc"><svg viewBox="0 0 100 100" aria-hidden="true">' + EV_ICONS[e.key] + '</svg></div>';
            card.querySelectorAll('svg *').forEach((el) => el.setAttribute('pathLength', '1'));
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
        $('qz-title').textContent = quiz.title || 'Le quiz';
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
        // Image facultative (CMS), au-dessus de la question.
        if (q.image) {
            const fig = document.createElement('div');
            fig.className = 'qz-img';
            const im = document.createElement('img');
            im.alt = '';
            im.decoding = 'async';
            im.src = q.image;
            fig.appendChild(im);
            inner.appendChild(fig);
        }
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
          text: 'Sans faute : vous connaissez les bons réflexes, bravo.' },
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

    /** Pictogrammes des quatre rubriques (fiche d'une catégorie) : trait blanc arrondi, famille des pictogrammes des tuiles. */
    const RUBRIC_ICONS = {
        eval: '<rect x="22" y="16" width="56" height="72" rx="9"/><rect x="37" y="9" width="26" height="14" rx="5"/><path d="m34 42 5.5 5.5L50 37"/><path d="M58 43h10"/><path d="m34 66 5.5 5.5L50 61"/><path d="M58 67h10"/>',
        solutions: '<rect x="12" y="30" width="76" height="54" rx="10"/><path d="M37 30v-6a6 6 0 0 1 6-6h14a6 6 0 0 1 6 6v6"/><path d="M50 44v26M37 57h26"/>',
        what: '<circle cx="42" cy="42" r="27"/><path d="m62 62 22 22"/><path d="M34 35a8.5 8.5 0 1 1 12.5 7.5c-3 1.6-4.5 3.6-4.5 7"/><path d="M42 59.5v.5"/>',
        daily: '<path d="M35 62c-7-5.5-11-13-11-22a26 26 0 0 1 52 0c0 9-4 16.5-11 22-2.2 1.8-3 4-3 7v3H38v-3c0-3-.8-5.2-3-7z"/><path d="M40 82h20M45 91h10"/><path d="M42 66V52l8 7 8-7v14"/>',
    };

    /** Pictogrammes des deux entrées de « J'évalue » : bilan (carnet et crayon), quiz (pièce de puzzle). */
    const EV_ICONS = {
        // Bilan : carnet et crayon (on note ses réponses).
        bilan: '<rect x="10" y="12" width="50" height="76" rx="8"/><path d="M22 32h26M22 46h26M22 60h14"/><path d="M88 32 68 74l-3 12 9-8 20-42z"/><path d="m82 44 8 4"/>',
        // Quiz : pièce de puzzle (assembler les bons réflexes).
        quiz: '<path d="M18 30h18a8 8 0 1 1 16 0h18v18a8 8 0 1 1 0 16v18H52a8 8 0 1 0-16 0H18V64a8 8 0 1 0 0-16z"/>',
    };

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
