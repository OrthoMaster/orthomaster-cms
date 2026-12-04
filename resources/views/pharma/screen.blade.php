<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    {{-- Pas de zoom : tout est dimensionné pour le toucher dès la conception. --}}
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#2563D9">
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
        :root {
            --blue: #2563D9;
            --blue-light: #4A90F0;
            --blue-soft: #E8F0FD;
            --navy: #14224A;
            --ink: #1B1F2A;
            --muted: #5B6270;
            --line: #E3E8F2;
            --bg: #F4F7FD;
            --orange: #EB7B0F;
            --danger: #D93636;
            --edge: 2.5rem;
        }
        html { font-size: clamp(14px, 1.25vw, 20px); }
        html, body {
            margin: 0; height: 100%; overflow: hidden;
            overscroll-behavior: none;
            background: var(--bg); color: var(--ink);
            font-family: Poppins, system-ui, -apple-system, sans-serif;
        }
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        body {
            -webkit-user-select: none; user-select: none;
            -webkit-touch-callout: none;
            touch-action: manipulation;
        }
        input { -webkit-user-select: text; user-select: text; font-family: inherit; }
        img { -webkit-user-drag: none; user-drag: none; }
        button { font-family: inherit; cursor: pointer; touch-action: manipulation; }
        [hidden] { display: none !important; }

        .view { position: fixed; inset: 0; display: none; }
        .view.on { display: flex; }

        /* --- Boutons --- */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: .6rem;
            min-height: 3.5rem; padding: 0 1.75rem; border-radius: 1rem; border: 0;
            font-size: 1.1rem; font-weight: 600;
            transition: transform .08s, box-shadow .08s;
        }
        .btn:active { transform: translateY(2px); }
        .btn-primary { background: var(--blue); color: #fff; box-shadow: 0 4px 0 #1A4BAD; }
        .btn-primary:active { box-shadow: 0 2px 0 #1A4BAD; }
        .btn-primary:disabled { background: #A9C2EE; box-shadow: 0 4px 0 #93AEDF; }
        .btn-ghost { background: #fff; color: var(--navy); border: 2px solid var(--line); }
        .btn-block { width: 100%; }

        .error { min-height: 1.4rem; margin: 0 0 .75rem; color: var(--danger); font-size: .95rem; font-weight: 500; }

        /* --- Marques --- */
        /* « Proposé par [logo] OrthoMaster Pharma » : seule marque OrthoMaster, en pied de page. */
        .powered { display: inline-flex; align-items: center; gap: .45rem; color: var(--muted); font-size: .75rem; }
        .powered img { width: 1.4rem; height: 1.4rem; }
        .powered b { color: var(--navy); font-weight: 600; font-size: .85rem; }
        .powered b em { font-style: normal; color: var(--blue); }

        /* ===================== ÉCRAN VIERGE ===================== */
        #view-lock { flex-direction: row; }
        .lock-brand {
            position: relative; flex: 0 0 46%; display: flex; flex-direction: column;
            padding: var(--edge) calc(var(--edge) + .5rem);
            color: #fff; overflow: hidden;
            background: var(--blue);
        }
        /* Grand logo en filigrane : donne du relief sans charger l'écran. */
        .lock-brand::after {
            content: ''; position: absolute; right: -9rem; bottom: -8rem; width: 30rem; height: 30rem;
            background: url('{{ $appLogo }}') center / contain no-repeat;
            filter: brightness(0) invert(1); opacity: .08; pointer-events: none;
        }
        .lock-copy { margin: auto 0; max-width: 30rem; position: relative; z-index: 1; }
        .lock-copy h1 { margin: 0 0 1rem; font-size: 2.6rem; line-height: 1.15; font-weight: 700; }
        .lock-copy p { margin: 0; font-size: 1.15rem; line-height: 1.55; opacity: .92; }
        .lock-foot { position: relative; z-index: 1; }
        .lock-foot .powered { color: rgba(255, 255, 255, .85); }
        .lock-foot .powered b, .lock-foot .powered b em { color: #fff; }
        .lock-foot .powered img { filter: brightness(0) invert(1); }

        .lock-panel { flex: 1; display: flex; justify-content: center; align-items: center; padding: var(--edge); }
        .card {
            width: 100%; max-width: 30rem; padding: 2.25rem; text-align: center;
            background: #fff; border-radius: 1.5rem; border: 1px solid var(--line);
            box-shadow: 0 12px 32px rgba(20, 34, 74, .08);
        }
        .card h2 { margin: 0 0 .5rem; font-size: 1.6rem; font-weight: 700; color: var(--navy); }
        .card .lead { margin: 0 0 1.5rem; color: var(--muted); font-size: 1rem; line-height: 1.5; }
        .card .lead b { color: var(--navy); font-weight: 600; }
        .claim-qr { width: 15rem; height: 15rem; margin: 0 auto; border-radius: 1rem; background: #fff; border: 2px solid var(--line); padding: .5rem; display: flex; align-items: center; justify-content: center; }
        .claim-qr svg { display: block; width: 100%; height: 100%; }
        .claim-qr .wait { color: var(--muted); font-size: .95rem; }
        .claim-code { margin: 1.25rem 0 .25rem; font-size: 2.6rem; line-height: 1.1; font-weight: 700; letter-spacing: .35em; padding-left: .35em; color: var(--navy); }
        .claim-meta { color: var(--muted); font-size: .9rem; }
        .claim-bar { height: .3rem; margin-top: 1rem; border-radius: 999px; background: var(--line); overflow: hidden; }
        .claim-bar i { display: block; height: 100%; width: 100%; background: var(--blue); transform-origin: left; transition: transform 1s linear; }
        .kiosk-logo {
            flex: none; width: 3rem; height: 3rem; border-radius: .75rem; object-fit: contain;
            background: var(--bg); display: flex; align-items: center; justify-content: center;
            color: var(--blue); font-weight: 700; font-size: 1.2rem;
        }

        /* ===================== ACCUEIL ===================== */
        #view-home {
            flex-direction: column; padding: calc(var(--edge) - .75rem) 0 0;
            background: var(--bg);
        }
        .topbar { display: flex; align-items: center; gap: 2rem; flex: none; padding: 0 var(--edge); }
        .kiosk-id { display: flex; align-items: center; gap: 1rem; min-width: 0; }
        .kiosk-id .kiosk-logo { width: 4rem; height: 4rem; border-radius: 1rem; background: #fff; box-shadow: 0 4px 14px rgba(20, 34, 74, .08); font-size: 1.5rem; }
        /* Avec un logo : le cadre épouse l'image, qui remplit la hauteur (ou la largeur si elle est très large) ; l'arrondi est sur l'image elle-même. */
        .kiosk-logo.has-img { width: auto; height: auto; background: none; box-shadow: none; border-radius: 0; }
        .kiosk-logo.has-img img { display: block; border-radius: 1rem; box-shadow: 0 4px 14px rgba(20, 34, 74, .08); }
        .kiosk-id .name { font-size: 1.45rem; font-weight: 700; color: var(--navy); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .kiosk-id .sub { font-size: .9rem; color: var(--muted); }

        .home-main { flex: 1; min-height: 0; display: flex; flex-direction: column; padding-top: 1.25rem; }

        /* --- Carrousel : la diapositive active au centre, un bord des voisines de chaque côté --- */
        /* Pas de rognage : l'ombre de la diapositive déborde librement ; l'écran lui-même coupe les voisines. */
        .carousel { position: relative; flex: 1; min-height: 0; overflow: visible; touch-action: none; }
        .slide {
            position: absolute; top: .5rem; bottom: 1.75rem; left: 50%;
            width: min(52rem, 64vw); margin-left: calc(min(52rem, 64vw) / -2);
            padding: 0; border: 0; background: none; border-radius: 2rem;
            transform: translateX(0) scale(1); transform-origin: center center;
            transition: transform .8s cubic-bezier(.22, .8, .24, 1), opacity .8s ease, box-shadow .8s ease;
            box-shadow: 0 1.25rem 2.5rem rgba(20, 34, 74, .06);
            will-change: transform, opacity;
        }
        .slide.active { box-shadow: 0 1.75rem 3.5rem rgba(20, 34, 74, .18); }
        .carousel.dragging .slide { transition: none; }
        /* clip-path en plus d'overflow : Chrome laisse parfois dépasser une image zoomée pendant une transformation. */
        .art { position: absolute; inset: 0; border-radius: inherit; overflow: hidden; isolation: isolate; clip-path: inset(0 round 2rem); }
        /* Voisines voilées et désaturées : l'œil va au centre. */
        .art::after {
            content: ''; position: absolute; inset: 0; z-index: 3; background: var(--bg);
            opacity: .4; transition: opacity .8s ease; pointer-events: none;
        }
        .slide.active .art::after { opacity: 0; }
        .art-media { position: absolute; inset: 0; transition: transform 8s ease-out; }
        /* Léger zoom lent sur la diapositive active. */
        .slide.active .art-media { transform: scale(1.06); }
        .art-media img { width: 100%; height: 100%; object-fit: cover; display: block; }

        /* Visuel provisoire en attendant les photos du CMS : aplat de couleur, grande marque Pharma rognée en bas à droite. */
        .art-ph { position: absolute; inset: 0; background: var(--c1); overflow: hidden; }
        .art-ph img { position: absolute; right: -4rem; bottom: -5rem; width: 24rem; height: 24rem; filter: brightness(0) invert(1); opacity: .22; }

        /* --- Légende : n'apparaît que sous la diapositive active, en fondu montant --- */
        .caption { flex: none; text-align: center; padding: 0 var(--edge); min-height: 5.2rem; }
        .caption h1, .caption p {
            margin: 0; opacity: 0; transform: translateY(.75rem); filter: blur(6px);
            transition: opacity .25s ease, transform .25s ease, filter .25s ease;
        }
        .caption h1 { font-size: 2.1rem; line-height: 1.2; font-weight: 700; color: var(--navy); letter-spacing: .01em; }
        .caption p { margin-top: .35rem; font-size: 1rem; color: var(--muted); }
        .caption.show h1, .caption.show p { opacity: 1; transform: none; filter: none; }
        .caption.show h1 { transition: opacity .9s ease .15s, transform .9s cubic-bezier(.22, .8, .24, 1) .15s, filter .9s ease .15s; }
        .caption.show p { transition: opacity .9s ease .35s, transform .9s cubic-bezier(.22, .8, .24, 1) .35s, filter .9s ease .35s; }

        .dots { flex: none; display: flex; justify-content: center; gap: .1rem; padding: .35rem 0 .2rem; }
        .dots button { padding: .9rem .35rem; border: 0; background: none; }
        .dots i { display: block; width: .55rem; height: .55rem; border-radius: 999px; background: #C9D3E6; transition: width .6s cubic-bezier(.22, .8, .24, 1), background .6s ease; }
        .dots button.on i { width: 2rem; background: var(--blue); }

        /* Pied de page unique, fixe : il ne bouge pas quand on change d'écran ; chaque vue lui réserve sa hauteur. */
        :root { --foot-h: 3.4rem; }
        #app-foot {
            position: fixed; left: 0; right: 0; bottom: 0; z-index: 30; height: var(--foot-h);
            display: flex; align-items: center; justify-content: space-between; padding: 0 var(--edge) .4rem;
            color: var(--muted); font-size: .75rem; pointer-events: none;
        }
        #app-foot > * { pointer-events: auto; }
        body[data-view="lock"] #app-foot, body:not([data-view]) #app-foot { display: none; }
        body:not([data-view="home"]) #foot-hint { visibility: hidden; }
        #view-home, #view-symptom, #view-private { padding-bottom: var(--foot-h); }
        .swipe-hint { display: inline-flex; align-items: center; gap: .45rem; }
        .swipe-hint svg { width: 1.1rem; height: 1.1rem; }
        /* Cible de l'appui long du personnel : zone large autour de la marque, rien n'indique qu'elle réagit. */
        #staff-target { padding: .75rem 0 .75rem 1.5rem; }

        @media (prefers-reduced-motion: reduce) {
            .slide, .art::after, .caption h1, .caption p { transition-duration: .01s !important; transition-delay: 0s !important; }
            .art-media { transition: none; }
            .slide.active .art-media { transform: none; }
        }

        /* ===================== SUPERPOSITIONS ===================== */
        #offline {
            position: fixed; top: 1rem; left: 50%; transform: translateX(-50%); z-index: 40;
            padding: .45rem 1.1rem; border-radius: 999px; background: var(--danger); color: #fff; font-size: .9rem; font-weight: 600;
            box-shadow: 0 6px 16px rgba(217, 54, 54, .3);
        }

        .backdrop { position: fixed; inset: 0; z-index: 50; display: flex; align-items: center; justify-content: center; background: rgba(20, 34, 74, .55); }
        .dialog { width: 100%; max-width: 30rem; padding: 2rem; border-radius: 1.5rem; background: #fff; box-shadow: 0 20px 50px rgba(0, 0, 0, .25); }
        .dialog h3 { margin: 0 0 .6rem; font-size: 1.5rem; font-weight: 700; color: var(--navy); }
        .dialog p { margin: 0 0 1.5rem; font-size: 1.1rem; line-height: 1.55; color: var(--muted); }

        .pin-dots { display: flex; justify-content: center; gap: .9rem; margin: .5rem 0 .75rem; }
        .pin-dots i { width: 1.1rem; height: 1.1rem; border-radius: 50%; border: 2px solid var(--blue); }
        .pin-dots i.on { background: var(--blue); }
        .pin-dots.shake { animation: shake .35s; }
        @keyframes shake { 25% { transform: translateX(-8px); } 75% { transform: translateX(8px); } }
        .keypad { display: grid; grid-template-columns: repeat(3, 1fr); gap: .75rem; margin-top: .5rem; }
        .keypad button { height: 4rem; border-radius: 1rem; border: 2px solid var(--line); background: #fff; color: var(--navy); font-size: 1.5rem; font-weight: 600; }
        .keypad button:active { background: var(--blue-soft); border-color: var(--blue); }
        .keypad .muted { font-size: 1rem; color: var(--muted); }
        .dialog .error { text-align: center; color: var(--danger); margin: 0 0 .75rem; font-size: .95rem; }

        .staff-rows { margin: 0 0 1.5rem; border: 1px solid var(--line); border-radius: 1rem; overflow: hidden; }
        .staff-rows div { display: flex; justify-content: space-between; gap: 1rem; padding: .85rem 1.1rem; font-size: 1rem; }
        .staff-rows div + div { border-top: 1px solid var(--line); }
        .staff-rows span { color: var(--muted); }
        .staff-rows b { color: var(--navy); font-weight: 600; text-align: right; }
        .staff-actions { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; margin-bottom: .75rem; }
        .staff-note { margin: 0 0 1.25rem !important; font-size: .9rem !important; }

        /* Anneau d'appui long : n'apparaît qu'après une seconde, pour ne rien suggérer aux clients. */
        /* ===================== FICHE SYMPTÔME ===================== */
        /* --p : couleur du symptôme ; --pl : la même, très claire (fond) ; --pd : foncée (textes, détails). */
        #view-symptom { flex-direction: column; background: var(--pl); transition: background-color .5s ease; }
        .sy-top { flex: none; display: flex; align-items: center; gap: 1.25rem; padding: 1.4rem var(--edge) .4rem; }
        .sy-back {
            flex: none; display: inline-flex; align-items: center; gap: .5rem; min-height: 3.25rem; padding: 0 1.2rem 0 .9rem;
            border: 0; border-radius: 999px; background: #fff; color: var(--pd); font-size: .95rem; font-weight: 600;
            box-shadow: 0 .25rem .75rem rgba(20, 34, 74, .08);
        }
        .sy-back svg { width: 1.3rem; height: 1.3rem; }
        .sy-head { min-width: 0; }
        .sy-head h1 { margin: 0; font-size: 1.7rem; line-height: 1.15; font-weight: 700; color: var(--navy); }
        .sy-head p { margin: .15rem 0 0; font-size: .9rem; color: var(--muted); }

        /* Les quatre rubriques en grille 2 × 2, au centre de l'écran. */
        .sy-stage { flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; padding: 0 var(--edge); }
        .sy-grid { display: grid; grid-template-columns: repeat(2, 30rem); grid-auto-rows: 13.5rem; gap: 1.5rem; }
        .sy-cat {
            display: flex; align-items: stretch; gap: 1.25rem; padding: 1rem;
            border: 0; border-radius: 1.6rem; background: #fff; text-align: left; color: var(--navy);
            box-shadow: 0 .75rem 2rem rgba(20, 34, 74, .1);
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
        #sy-zoom.back .art-media { transform: scale(1.06); transition: opacity .7s ease .3s; }
        #view-home.returning .topbar { animation: drop-in .6s cubic-bezier(.22, .8, .24, 1) .45s both; }
        #view-home.returning .slide:not(.active) .art { animation: view-in .7s ease .65s both; }
        #view-home.returning .dots { animation: view-in .6s ease .85s both; }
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
        .sy-txt b { font-size: 1.25rem; line-height: 1.2; font-weight: 700; color: var(--pd); }
        .sy-txt span { font-size: .9rem; line-height: 1.4; color: var(--muted); }


        /* Illustrations : aplats sans contour ; les couleurs du symptôme passent par les variables. */
        .i-p { fill: var(--p); } .i-pd { fill: var(--pd); } .i-pl { fill: var(--pl); } .i-pm { fill: var(--pm); }
        .i-skin { fill: #F3C29C; } .i-hair { fill: #3A2B2B; } .i-pants { fill: #2E3A66; } .i-shoe { fill: #1F2747; }
        .i-sole { fill: #FFFFFF; } .i-eye { fill: #1F2747; } .i-cheek { fill: #F59AA8; } .i-white { fill: #FFFFFF; }
        .i-shadow { fill: rgba(20, 34, 74, .1); } .i-sun { fill: #F7C948; } .i-leaf { fill: #5DBB7A; } .i-leafd { fill: #3E9A5C; }
        .i-g1 { fill: #5DBB7A; } .i-g2 { fill: #B8D45A; } .i-g3 { fill: #F2C94C; } .i-g4 { fill: #F29B4C; } .i-g5 { fill: #E5615C; }
        .s-skin { stroke: #F3C29C; } .s-pants { stroke: #2E3A66; } .s-pd { stroke: var(--pd); } .s-leaf { stroke: #3E9A5C; }
        .sy-illo svg [class^="s-"] { fill: none; stroke-linecap: round; stroke-linejoin: round; }

        @media (prefers-reduced-motion: reduce) {
            #sy-zoom, #sy-zoom .art-media, .sy-cat, .sy-back, .sy-head h1, .sy-head p, .sy-illo > *, .sy-txt,
            #view-symptom.leaving .sy-top, #view-symptom.leaving .sy-stage, #view-symptom.leaving-all {
                transition-duration: .01s !important; transition-delay: 0s !important;
            }
            .view.enter, #view-home.returning .topbar, #view-home.returning .slide .art, #view-home.returning .dots { animation: none; }
        }

        /* ===================== MODE PHARMACIEN ===================== */
        #private-target { cursor: default; }
        #view-private { flex-direction: column; background: var(--bg); }
        .pv-top {
            flex: none; display: flex; align-items: center; justify-content: space-between; gap: 1.5rem;
            padding: 1.1rem var(--edge); color: #fff;
            background: var(--navy);
        }
        .pv-id { display: flex; align-items: center; gap: 1rem; min-width: 0; }
        .pv-badge { display: inline-flex; align-items: center; gap: .45rem; padding: .35rem .85rem; border-radius: 999px; background: rgba(255, 255, 255, .14); border: 1px solid rgba(255, 255, 255, .28); font-size: .85rem; font-weight: 600; letter-spacing: .02em; }
        .pv-name { font-size: 1.25rem; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .pv-quit { min-height: 3rem; padding: 0 1.25rem; border-radius: .9rem; border: 1px solid rgba(255, 255, 255, .45); background: rgba(255, 255, 255, .08); color: #fff; font-size: .95rem; font-weight: 600; }
        .pv-quit:active { background: rgba(255, 255, 255, .2); }
        .pv-main { flex: 1; min-height: 0; overflow: auto; padding: 1.75rem var(--edge) 1.5rem; }
        .pv-main h1 { margin: 0; font-size: 1.6rem; font-weight: 700; color: var(--navy); }
        .pv-main > p { margin: .3rem 0 1.4rem; color: var(--muted); font-size: .95rem; }
        .pv-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 1.1rem; }
        .pv-card { display: flex; flex-direction: column; padding: 0; border: 0; border-radius: 1.25rem; overflow: hidden; background: #fff; text-align: left; box-shadow: 0 .5rem 1.5rem rgba(20, 34, 74, .07); transition: transform .15s ease; }
        .pv-card:active { transform: scale(.98); }
        .pv-thumb { height: 7.5rem; background: var(--c1); background-size: cover; background-position: center; }
        .pv-card .t { padding: .85rem 1rem 0; font-size: 1.05rem; font-weight: 700; color: var(--navy); }
        .pv-card .d { padding: .2rem 1rem 1rem; font-size: .85rem; color: var(--muted); line-height: 1.35; }

        /* --- Fenêtre de scan du QR pharmacien --- */
        .dialog.scan { max-width: 34rem; text-align: center; }
        .scan-view { position: relative; width: 100%; aspect-ratio: 4 / 3; border-radius: 1.1rem; overflow: hidden; background: #0E1630; margin-bottom: .75rem; }
        /* Aperçu en miroir : le pharmacien se voit comme dans une glace, le geste est naturel. */
        .scan-view video { width: 100%; height: 100%; object-fit: cover; transform: scaleX(-1); }
        .scan-frame { position: absolute; left: 50%; top: 50%; width: 55%; aspect-ratio: 1; transform: translate(-50%, -50%); border-radius: 1.2rem; box-shadow: 0 0 0 100vmax rgba(14, 22, 48, .35); border: 3px solid rgba(255, 255, 255, .9); }
        .scan-frame::after { content: ''; position: absolute; left: 8%; right: 8%; top: 10%; height: 2px; background: linear-gradient(90deg, transparent, #5EE0A1, transparent); animation: scanline 2.2s ease-in-out infinite; }
        @keyframes scanline { 0%, 100% { top: 10%; } 50% { top: 88%; } }
        .scan-msg { position: absolute; left: 0; right: 0; bottom: .75rem; color: #fff; font-size: .9rem; text-shadow: 0 1px 4px rgba(0, 0, 0, .5); }
        .scan-actions { display: flex; gap: .75rem; justify-content: center; }
        .scan-actions .btn { flex: 1; }
        .btn-dev { background: #FFF4E5; color: #9A5200; border: 2px dashed #EB7B0F; }

        /* --- Compte à rebours avant retour au mode public --- */
        .count-num { width: 6rem; height: 6rem; margin: .5rem auto 1.25rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.6rem; font-weight: 700; color: var(--blue); background: var(--blue-soft); }

        /* ===================== ÉCONOMISEUR ===================== */
        #screensaver { position: fixed; inset: 0; z-index: 90; background: #000; opacity: 0; transition: opacity 1.2s ease; }
        #screensaver.on { opacity: 1; }
        #screensaver video { width: 100%; height: 100%; object-fit: cover; }
        #screensaver .ss-hint {
            position: absolute; left: 50%; bottom: 2.5rem; transform: translateX(-50%);
            padding: .7rem 1.4rem; border-radius: 999px; background: rgba(0, 0, 0, .6);
            color: #fff; font-size: 1rem; font-weight: 500; animation: breathe 3s ease-in-out infinite;
        }
        @keyframes breathe { 0%, 100% { opacity: .55; } 50% { opacity: 1; } }

        #press-ring { position: fixed; z-index: 45; width: 5rem; height: 5rem; margin: -2.5rem 0 0 -2.5rem; pointer-events: none; }
        #press-ring circle { fill: none; stroke: var(--blue); stroke-width: 4; stroke-linecap: round; transform: rotate(-90deg); transform-origin: center; }

        #rotate {
            position: fixed; inset: 0; z-index: 100; display: none;
            flex-direction: column; align-items: center; justify-content: center; gap: 1.5rem;
            background: var(--navy); color: #fff; text-align: center; font-size: 1.6rem; font-weight: 600;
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
            <h1>Cet écran n'est pas encore configuré</h1>
            <p>Un membre de l'équipe disposant du droit de déverrouillage le rattache à votre pharmacie depuis l'application OrthoMaster.</p>
        </div>
        <div class="lock-foot">
            <div class="powered">
                Proposé par
                <img src="{{ $appLogo }}" alt="" draggable="false">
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
        {{-- Appui long : caméra pour la carte QR pharmacien (mode privé). --}}
        <div class="kiosk-id" id="private-target">
            <div class="kiosk-logo" id="home-kiosk-logo"></div>
            <div style="min-width: 0">
                <div class="name" id="home-kiosk-name"></div>
                <div class="sub">Espace conseils orthopédie</div>
            </div>
        </div>
    </header>

    <main class="home-main">
        <div class="carousel" id="carousel"></div>
        <div class="caption" id="caption">
            <h1 id="cap-title"></h1>
            <p id="cap-sub"></p>
        </div>
        <div class="dots" id="dots"></div>
    </main>
</section>

{{-- ===================== MODE PHARMACIEN (privé) ===================== --}}
<section class="view" id="view-private">
    <header class="pv-top">
        <div class="pv-id">
            <span class="pv-badge">Mode pharmacien</span>
            <span class="pv-name" id="pv-kiosk-name"></span>
        </div>
        <button type="button" class="pv-quit" id="pv-quit">Revenir à l'écran client</button>
    </header>
    <main class="pv-main">
        <h1>Accompagner votre patient</h1>
        <p>Touchez un symptôme pour ouvrir sa fiche.</p>
        <div class="pv-grid" id="pv-grid"></div>
    </main>
</section>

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

{{-- Pied de page commun à l'accueil, à la fiche et au mode pharmacien ; appui long sur la marque : menu du personnel. --}}
<footer id="app-foot">
    <span class="swipe-hint" id="foot-hint">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m8 8-4 4 4 4"/><path d="m16 8 4 4-4 4"/><path d="M4 12h16"/></svg>
        Faites glisser, puis touchez l'image pour nos conseils
    </span>
    <div class="powered" id="staff-target">
        Proposé par
        <img src="{{ $appLogo }}" alt="" draggable="false">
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

<div class="backdrop" id="dlg-pin" hidden>
    <div class="dialog" style="max-width: 24rem">
        <h3 style="text-align: center">Menu du personnel</h3>
        <div class="pin-dots" id="pin-dots"><i></i><i></i><i></i><i></i><i></i><i></i></div>
        <p class="error" id="pin-error"></p>
        <div class="keypad" id="keypad">
            <button type="button" data-k="1">1</button><button type="button" data-k="2">2</button><button type="button" data-k="3">3</button>
            <button type="button" data-k="4">4</button><button type="button" data-k="5">5</button><button type="button" data-k="6">6</button>
            <button type="button" data-k="7">7</button><button type="button" data-k="8">8</button><button type="button" data-k="9">9</button>
            <button type="button" class="muted" data-k="cancel">Annuler</button><button type="button" data-k="0">0</button><button type="button" class="muted" data-k="del">Effacer</button>
        </div>
    </div>
</div>

<div class="backdrop" id="dlg-staff" hidden>
    <div class="dialog">
        <h3>Menu du personnel</h3>
        <div class="staff-rows">
            <div><span>Écran</span><b id="staff-device"></b></div>
            <div><span>Point de vente</span><b id="staff-kiosk"></b></div>
            <div><span>Connexion</span><b id="staff-conn"></b></div>
            <div><span>Version</span><b>{{ $version }}</b></div>
        </div>
        <div class="staff-actions">
            <button type="button" class="btn btn-ghost" id="staff-reload">Recharger</button>
            <button type="button" class="btn btn-ghost" id="staff-clear">Vider le cache</button>
        </div>
        <p class="staff-note">Le détachement de l'écran se fait depuis OrthoMaster, pas depuis l'écran.</p>
        <button type="button" class="btn btn-primary btn-block" data-close>Fermer</button>
    </div>
</div>

<div class="backdrop" id="dlg-scan" hidden>
    <div class="dialog scan">
        <h3>Mode pharmacien</h3>
        <p style="margin-bottom: 1rem">Présentez votre carte QR pharmacien devant la caméra.</p>
        <div class="scan-view">
            <video id="scan-video" playsinline muted autoplay></video>
            <div class="scan-frame"></div>
            <div class="scan-msg" id="scan-msg"></div>
        </div>
        <p class="error" id="scan-error"></p>
        <div class="scan-actions">
            <button type="button" class="btn btn-ghost" data-close>Annuler</button>
            @if ($devMode)
                <button type="button" class="btn btn-dev" id="scan-dev">Passer sans scanner (local)</button>
            @endif
        </div>
    </div>
</div>

<div class="backdrop" id="dlg-countdown" hidden>
    <div class="dialog" style="max-width: 26rem; text-align: center">
        <h3>Toujours là ?</h3>
        <p style="margin-bottom: .5rem">L'écran revient au mode client dans</p>
        <div class="count-num" id="count-num">10</div>
        <button type="button" class="btn btn-primary btn-block" id="count-stay">Rester en mode pharmacien</button>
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
<script src="{{ asset('js/congres/qrcode.js') }}"></script>
<script src="{{ asset('js/pharma/jsQR.js') }}"></script>
<script>
(function () {
    'use strict';

    const API = '/api/pharma';
    const BASE = @json($base);
    const APP_LOGO = @json($appLogo);
    const STORE_KEY = 'pharma.device';
    const HEARTBEAT_MS = 60 * 1000;
    const KEY_PREFIX = @json($keyPrefix);
    const DEFAULT_SETTINGS = { screensaver_url: null, screensaver_minutes: 3, home_return_minutes: 3 };
    /* Mode pharmacien : sans contact pendant 5 min, compte à rebours de 10 s puis retour au mode client. */
    const PRIVATE_IDLE_MS = 5 * 60 * 1000;
    const PRIVATE_COUNTDOWN_S = 10;
    const PRIVATE_PRESS_MS = 1500;
    const STAFF_PRESS_MS = 5000;
    const PIN_LENGTH = 6;

    /* Diapositives de l'accueil, une par symptôme. Contenu provisoire : photos et fiches conseils viendront du CMS
       (img : URL de la photo ; sans photo, aplat de couleur c1 avec la marque Pharma). */
    const SYMPTOMS = [
        { title: 'Douleur au genou', evaluate: 'J\'évalue ma douleur au genou', sub: 'Genouillères et exercices pour le genou', c1: '#3F6FD8' },
        { title: 'Entorse de la cheville', evaluate: 'J\'évalue mon entorse', sub: 'Chevillères et reprise progressive de la marche', c1: '#1E9A82' },
        { title: 'Mal de dos', evaluate: 'J\'évalue mon mal de dos', sub: 'Ceintures lombaires et bonnes postures', c1: '#D9782A' },
        { title: 'Douleur à l\'épaule', evaluate: 'J\'évalue ma douleur à l\'épaule', sub: 'Écharpes de soutien pour l\'épaule', c1: '#7B5CC7' },
        { title: 'Poignet douloureux', evaluate: 'J\'évalue mon poignet', sub: 'Attelles de poignet et de pouce', c1: '#C9506F' },
        { title: 'Torticolis et nuque', evaluate: 'J\'évalue mon torticolis', sub: 'Colliers cervicaux et gestes simples', c1: '#3483C4' },
        { title: 'Jambes lourdes', evaluate: 'J\'évalue mes jambes lourdes', sub: 'Bas et chaussettes de contention', c1: '#4F9A3C' },
        { title: 'Tendinite', evaluate: 'J\'évalue ma tendinite', sub: 'Froid et attelle pour mettre le tendon au repos', c1: '#C99418' },
    ];

    const $ = (id) => document.getElementById(id);
    const state = { token: null, device: null, kiosk: null, settings: null, online: navigator.onLine, lastSeen: null, mode: 'public' };

    /* ===================== OUTILS ===================== */

    function api(method, path, body) {
        const headers = { 'Accept': 'application/json' };
        if (body) headers['Content-Type'] = 'application/json';
        if (state.token) headers['X-Device-Token'] = state.token;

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
                const h = 4 * rem, maxW = 14 * rem;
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

    function openDialog(id) { $(id).hidden = false; }
    function closeDialogs() {
        document.querySelectorAll('.backdrop').forEach((d) => { d.hidden = true; });
        // Caméra coupée dès que sa fenêtre se ferme, quelle qu'en soit la raison.
        if (typeof stopScan === 'function') stopScan();
    }

    document.querySelectorAll('[data-close]').forEach((b) => b.addEventListener('click', closeDialogs));
    document.querySelectorAll('.backdrop').forEach((d) => d.addEventListener('click', (e) => {
        // Le code du personnel ne se ferme que par « Annuler ».
        if (e.target === d && d.id !== 'dlg-pin') closeDialogs();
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
        clearInterval(autoTimer);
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

    const SIDE_SCALE = .8;        // taille des voisines
    const SIDE_GAP_REM = 1.75;    // espace entre la diapositive active et ses voisines
    const AUTO_START_MS = 15000;  // défilement seul après ce délai sans contact…
    const AUTO_EVERY_MS = 7000;   // …puis toutes les 7 s
    const N = SYMPTOMS.length;

    const carousel = $('carousel');
    const slides = [];
    const dots = [];
    let active = 0;
    let drag = 0;
    let captionTimer = null;
    let autoTimer = null;
    let lastTouch = Date.now();

    /** Visuel d'un symptôme (photo, sinon aplat de sa couleur et marque Pharma) : carrousel et fiche. */
    function symptomMedia(sym) {
        const media = document.createElement('div');
        media.className = 'art-media';

        if (sym.img) {
            const img = document.createElement('img');
            img.src = sym.img;
            img.alt = '';
            img.draggable = false;
            media.appendChild(img);
        } else {
            const ph = document.createElement('div');
            ph.className = 'art-ph';
            ph.style.setProperty('--c1', sym.c1);
            ph.innerHTML = '<img src="' + APP_LOGO + '" alt="" draggable="false">';
            media.appendChild(ph);
        }

        return media;
    }

    function buildCarousel() {
        SYMPTOMS.forEach((sym, i) => {
            const slide = document.createElement('button');
            slide.type = 'button';
            slide.className = 'slide';
            slide.dataset.i = i;

            const art = document.createElement('div');
            art.className = 'art';
            art.appendChild(symptomMedia(sym));
            slide.appendChild(art);
            carousel.appendChild(slide);
            slides.push(slide);

            const dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', sym.title);
            dot.innerHTML = '<i></i>';
            dot.addEventListener('click', () => { touched(); goTo(i); });
            $('dots').appendChild(dot);
            dots.push(dot);
        });
    }

    /** Écart circulaire le plus court entre une diapositive et l'active (le carrousel boucle). */
    function offsetOf(i) {
        let o = i - active;
        if (o > N / 2) o -= N;
        if (o < -N / 2) o += N;
        return o;
    }

    function layout() {
        if (!slides.length) return;
        const w = slides[0].offsetWidth;
        const rem = parseFloat(getComputedStyle(document.documentElement).fontSize);
        const step = w / 2 + SIDE_GAP_REM * rem + (w * SIDE_SCALE) / 2;

        slides.forEach((slide, i) => {
            // Position continue : suit le doigt pendant le glisser.
            const p = offsetOf(i) + drag / step;
            const d = Math.abs(p);
            const scale = 1 - (1 - SIDE_SCALE) * Math.min(1, d);
            const opacity = d <= 1 ? 1 : Math.max(0, 2 - d);
            slide.style.transform = 'translateX(' + (p * step) + 'px) scale(' + scale + ')';
            slide.style.opacity = opacity;
            slide.style.zIndex = String(10 - Math.round(d));
            slide.style.visibility = d > 2.2 ? 'hidden' : 'visible';
            slide.classList.toggle('active', i === active);
        });
    }

    function showCaption() {
        const cap = $('caption');
        cap.classList.remove('show');
        clearTimeout(captionTimer);
        // Le titre sortant s'efface d'abord, le nouveau monte une fois la diapositive presque en place.
        captionTimer = setTimeout(() => {
            $('cap-title').textContent = SYMPTOMS[active].title;
            $('cap-sub').textContent = SYMPTOMS[active].sub;
            void cap.offsetWidth;
            cap.classList.add('show');
        }, 320);
    }

    function goTo(i) {
        const next = ((i % N) + N) % N;
        const changed = next !== active;
        active = next;
        drag = 0;
        carousel.classList.remove('dragging');
        layout();
        dots.forEach((d, k) => d.classList.toggle('on', k === active));
        if (changed || !$('caption').classList.contains('show')) showCaption();
    }

    function openSymptom(i) {
        openDetail(i, slides[i].querySelector('.art'), 'home');
    }

    /* ---------- Fiche symptôme ---------- */

    /* Rubriques de la fiche. img : photo du CMS plus tard ; sans photo, l'illustration dessinée ci-dessous. */
    const CATEGORIES = {
        eval:      { title: (s) => s.evaluate, sub: 'Quelques questions pour décrire votre douleur', img: null,
                     soon: 'Le questionnaire d\'évaluation arrive bientôt sur cet écran.' },
        solutions: { title: () => 'Les solutions', sub: 'Orthèses et produits disponibles en pharmacie', img: null,
                     soon: 'La sélection de solutions arrive bientôt sur cet écran.' },
        what:      { title: () => 'C\'est quoi ?', sub: 'Ce qui se passe dans le corps, en quelques mots', img: null,
                     soon: 'Cette explication arrive bientôt sur cet écran.' },
        daily:     { title: () => 'Conseils au quotidien', sub: 'Gestes simples à la maison et au travail', img: null,
                     soon: 'Ces conseils arrivent bientôt sur cet écran.' },
    };

    let detail = null;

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
        view.style.setProperty('--pl', shade(sym.c1, .88));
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
            btn.querySelector('span').textContent = cat.sub;
        });

        view.classList.remove('open', 'leaving');
        const reveal = () => {
            show('symptom');
            // Deux images : l'état de départ (tout masqué) doit être peint avant de lancer la cascade.
            requestAnimationFrame(() => requestAnimationFrame(() => view.classList.add('open')));
        };

        if (!fromEl || reducedMotion()) { reveal(); return; }

        // Copie de la carte posée exactement sur elle, puis agrandie jusqu'à couvrir l'écran ; son image s'efface
        // et sa couleur glisse vers le fond clair de la fiche, qui apparaît dessous sans rupture.
        const r = fromEl.getBoundingClientRect();
        const zoom = document.createElement('div');
        zoom.id = 'sy-zoom';
        zoom.style.cssText = 'left:' + r.left + 'px;top:' + r.top + 'px;width:' + r.width + 'px;height:' + r.height + 'px;background-color:' + sym.c1;
        zoom.appendChild(symptomMedia(sym));
        document.body.appendChild(zoom);

        const dx = window.innerWidth / 2 - (r.left + r.width / 2);
        const dy = window.innerHeight / 2 - (r.top + r.height / 2);
        const k = Math.max(window.innerWidth / r.width, window.innerHeight / r.height) * 1.08;
        void zoom.offsetWidth;
        zoom.classList.add('go');
        zoom.style.transform = 'translate(' + dx + 'px,' + dy + 'px) scale(' + k + ')';
        zoom.style.borderRadius = '0';
        zoom.style.backgroundColor = shade(sym.c1, .88);

        setTimeout(() => {
            reveal();
            // La fiche a le même fond : la copie disparaît sans qu'on la voie partir.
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
            if (target === 'home') layout();
        };

        if (instant || reducedMotion()) { finish(); return; }

        if (target !== 'home') {
            // Vers le mode pharmacien : simple fondu.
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
        const cap = $('caption');

        finish();
        if (index !== active) goTo(index);
        cap.classList.remove('show');
        home.classList.remove('returning');
        void home.offsetWidth;
        home.classList.add('returning');

        const r = slides[index].querySelector('.art').getBoundingClientRect();
        const dx = window.innerWidth / 2 - (r.left + r.width / 2);
        const dy = window.innerHeight / 2 - (r.top + r.height / 2);
        const k = Math.max(window.innerWidth / r.width, window.innerHeight / r.height) * 1.08;

        const zoom = document.createElement('div');
        zoom.id = 'sy-zoom';
        zoom.className = 'back go';
        zoom.style.cssText = 'left:' + r.left + 'px;top:' + r.top + 'px;width:' + r.width + 'px;height:' + r.height + 'px;'
            + 'border-radius:0;background-color:' + shade(sym.c1, .88) + ';transform:translate(' + dx + 'px,' + dy + 'px) scale(' + k + ')';
        zoom.appendChild(symptomMedia(sym));
        document.body.appendChild(zoom);

        void zoom.offsetWidth;
        zoom.classList.remove('go');
        zoom.style.transform = 'none';
        zoom.style.borderRadius = '2rem';
        zoom.style.backgroundColor = sym.c1;

        setTimeout(showCaption, 650);
        setTimeout(() => zoom.remove(), 1150);
        setTimeout(() => home.classList.remove('returning'), 1600);
    }

    $('sy-back').addEventListener('click', () => closeDetail(false));
    document.querySelectorAll('.sy-cat').forEach((btn) => btn.addEventListener('click', () => {
        const cat = CATEGORIES[btn.dataset.cat];
        info(btn.querySelector('b').textContent, cat.soon);
    }));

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

    /* Glisser au doigt : la diapositive suit, puis se cale sur la voisine si le geste est assez ample ou rapide. */
    let gesture = null;
    carousel.addEventListener('pointerdown', (e) => {
        touched();
        gesture = { id: e.pointerId, x: e.clientX, t: performance.now(), moved: false };
        carousel.setPointerCapture(e.pointerId);
    });
    carousel.addEventListener('pointermove', (e) => {
        if (!gesture || e.pointerId !== gesture.id) return;
        const dx = e.clientX - gesture.x;
        if (!gesture.moved && Math.abs(dx) < 10) return;
        gesture.moved = true;
        carousel.classList.add('dragging');
        drag = dx;
        layout();
    });
    function endGesture(e) {
        if (!gesture || e.pointerId !== gesture.id) return;
        const g = gesture;
        gesture = null;

        if (!g.moved) {
            // Simple toucher : l'image active ouvre ses conseils, une voisine devient active.
            const target = document.elementFromPoint(e.clientX, e.clientY);
            const slide = target && target.closest('.slide');
            if (slide) {
                const i = Number(slide.dataset.i);
                if (i === active) openSymptom(i); else goTo(i);
            }
            return;
        }

        const dx = e.clientX - g.x;
        const speed = Math.abs(dx) / Math.max(1, performance.now() - g.t);
        const far = Math.abs(dx) > slides[0].offsetWidth * .18 || speed > .5;
        goTo(far ? active + (dx < 0 ? 1 : -1) : active);
    }
    carousel.addEventListener('pointerup', endGesture);
    carousel.addEventListener('pointercancel', endGesture);
    window.addEventListener('resize', layout);
    document.addEventListener('keydown', (e) => {
        if (!state.token) return;
        if (e.key === 'ArrowRight') { touched(); goTo(active + 1); }
        if (e.key === 'ArrowLeft') { touched(); goTo(active - 1); }
    });

    /* Défilement seul quand personne ne touche l'écran : il attire le regard des clients. */
    function touched() { lastTouch = Date.now(); }
    function startAuto() {
        clearInterval(autoTimer);
        autoTimer = setInterval(() => {
            if (!state.token || state.mode !== 'public' || currentView !== 'home' || screensaverOn || document.hidden || anyDialogOpen() || gesture) return;
            if (Date.now() - lastTouch >= AUTO_START_MS) goTo(active + 1);
        }, AUTO_EVERY_MS);
    }

    function resetHome() {
        closeDialogs();
        if (document.activeElement) document.activeElement.blur();
        if (currentView === 'symptom') closeDetail(true);
        goTo(0);
    }

    function enterHome() {
        clearInterval(claimTimer);
        claim = null;
        state.mode = 'public';
        lastActivity = Date.now();
        renderHome();
        show('home');
        // Mise en place après affichage : les largeurs ne se mesurent que sur une vue visible.
        resetHome();
        startAuto();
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
            })
            .catch(() => setOnline(false));
    }

    window.addEventListener('online', () => { setOnline(true); heartbeat(); });
    window.addEventListener('offline', () => setOnline(false));
    setInterval(heartbeat, HEARTBEAT_MS);

    /* ===================== INACTIVITÉ ===================== */

    /*
     * Mode client (public) :
     *   - page secondaire (fenêtre ouverte…) sans contact pendant home_return_minutes → retour à l'accueil,
     *     sauf si une vidéo y est en cours de lecture ;
     *   - accueil sans contact pendant screensaver_minutes → vidéo plein écran (si une vidéo est définie).
     * Mode pharmacien (privé) : 5 min sans contact → compte à rebours 10 s → mode client.
     * Délais du mode client réglables par pharmacie dans le CMS (sinon réglages communs).
     */
    let lastActivity = Date.now();
    let countdown = null;
    let screensaverOn = false;

    function settings() { return Object.assign({}, DEFAULT_SETTINGS, state.settings || {}); }
    function anyDialogOpen() { return Array.from(document.querySelectorAll('.backdrop')).some((d) => !d.hidden); }

    function onSubPage() { return anyDialogOpen() || currentView === 'symptom'; }

    function watchingVideo() {
        return Array.from(document.querySelectorAll('.view.on video, .backdrop:not([hidden]) video'))
            .some((v) => v.id !== 'scan-video' && !v.paused && !v.ended);
    }

    function activity() {
        lastActivity = Date.now();
        if (countdown) stopCountdown();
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

        if (cfg.screensaver_url && idle >= cfg.screensaver_minutes * 60000) showScreensaver();
    }
    setInterval(idleTick, 1000);

    /* ---------- Économiseur ---------- */

    function applySettings() {
        const url = settings().screensaver_url;
        const video = $('ss-video');
        // Chargé à l'avance : la vidéo démarre sans attente le moment venu.
        if (url && video.getAttribute('src') !== url) video.src = url;
        if (!url) { video.removeAttribute('src'); hideScreensaver(); }
    }

    function showScreensaver() {
        const ss = $('screensaver');
        const video = $('ss-video');
        if (!video.getAttribute('src')) return;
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
    }

    $('ss-video').addEventListener('error', hideScreensaver);
    $('screensaver').addEventListener('pointerdown', (e) => {
        // Le toucher qui réveille l'écran ne doit rien déclencher derrière.
        e.stopPropagation();
        e.preventDefault();
        hideScreensaver();
        lastActivity = Date.now();
        touched();
        goTo(0);
    });

    /* ---------- Mode pharmacien ---------- */

    function enterPrivate() {
        stopScan();
        closeDialogs();
        hideScreensaver();
        state.mode = 'private';
        lastActivity = Date.now();
        $('pv-kiosk-name').textContent = state.kiosk ? state.kiosk.name : '';
        show('private');
    }

    function enterPublic() {
        stopCountdown();
        enterHome();
    }

    function buildPrivate() {
        const grid = $('pv-grid');
        SYMPTOMS.forEach((sym) => {
            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'pv-card';
            const thumb = document.createElement('div');
            thumb.className = 'pv-thumb';
            thumb.style.setProperty('--c1', sym.c1);
            if (sym.img) thumb.style.backgroundImage = 'url("' + sym.img + '")';
            const t = document.createElement('div');
            t.className = 't';
            t.textContent = sym.title;
            const d = document.createElement('div');
            d.className = 'd';
            d.textContent = sym.sub;
            card.append(thumb, t, d);
            card.addEventListener('click', () => openDetail(SYMPTOMS.indexOf(sym), thumb, 'private'));
            grid.appendChild(card);
        });
    }

    $('pv-quit').addEventListener('click', enterPublic);

    function startCountdown() {
        let left = PRIVATE_COUNTDOWN_S;
        closeDialogs();
        $('count-num').textContent = left;
        openDialog('dlg-countdown');
        countdown = setInterval(() => {
            left -= 1;
            $('count-num').textContent = Math.max(0, left);
            if (left <= 0) enterPublic();
        }, 1000);
    }

    function stopCountdown() {
        if (!countdown) return;
        clearInterval(countdown);
        countdown = null;
        $('dlg-countdown').hidden = true;
    }
    $('count-stay').addEventListener('click', stopCountdown);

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
                enterPrivate();
            })
            .catch(() => { $('scan-error').textContent = 'Connexion requise pour passer en mode pharmacien.'; });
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

    onLongPress($('staff-target'), STAFF_PRESS_MS, 1000, () => openPin());
    onLongPress($('private-target'), PRIVATE_PRESS_MS, 300, () => openScan());

    let pin = '';
    function renderPin() {
        document.querySelectorAll('#pin-dots i').forEach((d, i) => d.classList.toggle('on', i < pin.length));
    }

    function openPin() {
        pin = '';
        renderPin();
        $('pin-error').textContent = '';
        closeDialogs();
        openDialog('dlg-pin');
    }

    $('keypad').addEventListener('click', (e) => {
        const k = e.target.closest('button') && e.target.closest('button').dataset.k;
        if (!k) return;
        if (k === 'cancel') { closeDialogs(); return; }
        if (k === 'del') { pin = pin.slice(0, -1); renderPin(); return; }
        if (pin.length >= PIN_LENGTH) return;

        pin += k;
        renderPin();
        if (pin.length === PIN_LENGTH) checkPin();
    });

    function wrongPin(message) {
        $('pin-error').textContent = message;
        const dots = $('pin-dots');
        dots.classList.remove('shake');
        void dots.offsetWidth;
        dots.classList.add('shake');
        pin = '';
        renderPin();
    }

    function checkPin() {
        api('POST', '/device/pin', { pin })
            .then(({ status, data }) => {
                if (status === 401) { enterLock(); return; }
                if (status !== 200) { wrongPin(status === 429 ? 'Trop d\'essais, patientez une minute.' : firstError(data, 'Code incorrect.')); return; }
                setOnline(true);
                state.lastSeen = new Date();
                openStaff();
            })
            .catch(() => wrongPin('Connexion requise pour ouvrir le menu.'));
    }

    function openStaff() {
        closeDialogs();
        $('staff-device').textContent = state.device ? state.device.name : '';
        $('staff-kiosk').textContent = state.kiosk ? state.kiosk.name : '';
        const seen = state.lastSeen ? state.lastSeen.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' }) : '—';
        $('staff-conn').textContent = (state.online ? 'En ligne' : 'Hors ligne') + ' · dernier contact ' + seen;
        openDialog('dlg-staff');
    }

    $('staff-reload').addEventListener('click', () => location.reload());
    $('staff-clear').addEventListener('click', () => {
        // Le jeton de l'écran est conservé : vider le cache ne détache pas l'écran.
        const jobs = [];
        if (window.caches) jobs.push(caches.keys().then((keys) => Promise.all(keys.map((k) => caches.delete(k)))));
        if (navigator.serviceWorker) jobs.push(navigator.serviceWorker.getRegistrations().then((regs) => Promise.all(regs.map((r) => r.unregister()))));
        Promise.all(jobs).finally(() => location.reload());
    });

    /* ===================== VERROUS DU NAVIGATEUR ===================== */

    document.addEventListener('contextmenu', (e) => e.preventDefault());
    document.addEventListener('dragstart', (e) => e.preventDefault());
    document.addEventListener('selectstart', (e) => e.preventDefault());
    // iOS ignore user-scalable=no : on bloque aussi le pincement.
    document.addEventListener('gesturestart', (e) => e.preventDefault());
    document.addEventListener('touchmove', (e) => { if (e.touches.length > 1) e.preventDefault(); }, { passive: false });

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

    /* ===================== DÉMARRAGE ===================== */

    buildCarousel();
    buildPrivate();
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
