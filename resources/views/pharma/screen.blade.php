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
    <link rel="icon" type="image/png" href="{{ asset('pharma-app/icon-192.png') }}">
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

        /* --- Champs (seule saisie : la recherche) --- */
        .input {
            width: 100%; height: 3.5rem; padding: 0 1.1rem; border-radius: .9rem;
            border: 2px solid var(--line); background: #fff; color: var(--ink);
            font-size: 1.1rem; outline: none;
        }
        .input:focus { border-color: var(--blue); box-shadow: 0 0 0 4px rgba(37, 99, 217, .15); }
        .error { min-height: 1.4rem; margin: 0 0 .75rem; color: var(--danger); font-size: .95rem; font-weight: 500; }

        /* --- Marques --- */
        .powered { display: inline-flex; align-items: center; gap: .4rem; color: var(--muted); font-size: .75rem; }
        .powered img { width: 1.25rem; height: 1.25rem; }
        .powered b { color: var(--orange); font-weight: 600; font-size: .85rem; }

        /* ===================== ÉCRAN VIERGE ===================== */
        #view-lock { flex-direction: row; }
        .lock-brand {
            position: relative; flex: 0 0 46%; display: flex; flex-direction: column;
            padding: var(--edge) calc(var(--edge) + .5rem);
            color: #fff; overflow: hidden;
            background: linear-gradient(160deg, var(--blue-light) 0%, var(--blue) 55%, #1D4BB8 100%);
        }
        /* Grand logo en filigrane : donne du relief sans charger l'écran. */
        .lock-brand::after {
            content: ''; position: absolute; right: -9rem; bottom: -8rem; width: 30rem; height: 30rem;
            background: url('{{ $appLogo }}') center / contain no-repeat;
            filter: brightness(0) invert(1); opacity: .08; pointer-events: none;
        }
        .app-mark { display: flex; align-items: center; gap: .9rem; }
        .app-mark img { width: 3.25rem; height: 3.25rem; }
        .app-mark .white { filter: brightness(0) invert(1); }
        .app-mark small { display: block; font-size: .85rem; font-weight: 500; opacity: .85; line-height: 1.1; }
        .app-mark strong { display: block; font-size: 1.6rem; font-weight: 700; line-height: 1.1; letter-spacing: .02em; }
        .lock-copy { margin: auto 0; max-width: 30rem; position: relative; z-index: 1; }
        .lock-copy h1 { margin: 0 0 1rem; font-size: 2.6rem; line-height: 1.15; font-weight: 700; }
        .lock-copy p { margin: 0; font-size: 1.15rem; line-height: 1.55; opacity: .92; }
        .lock-foot { position: relative; z-index: 1; }
        .lock-foot .powered { color: rgba(255, 255, 255, .85); }
        .lock-foot .powered b { color: #fff; }
        .lock-foot .powered span.om { display: inline-flex; align-items: center; justify-content: center; width: 1.75rem; height: 1.75rem; border-radius: .5rem; background: #fff; }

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
        #view-home { flex-direction: column; padding: calc(var(--edge) - .75rem) var(--edge) 0; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 2rem; flex: none; }
        .kiosk-id { display: flex; align-items: center; gap: 1rem; min-width: 0; }
        .kiosk-id .kiosk-logo { width: 4rem; height: 4rem; border-radius: 1rem; background: #fff; box-shadow: 0 4px 14px rgba(20, 34, 74, .08); font-size: 1.5rem; }
        /* Avec un logo : le cadre épouse l'image, qui remplit la hauteur (ou la largeur si elle est très large) ; l'arrondi est sur l'image elle-même. */
        .kiosk-logo.has-img { width: auto; height: auto; background: none; box-shadow: none; border-radius: 0; }
        .kiosk-logo.has-img img { display: block; border-radius: 1rem; box-shadow: 0 4px 14px rgba(20, 34, 74, .08); }
        .kiosk-id .name { font-size: 1.45rem; font-weight: 700; color: var(--navy); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .kiosk-id .sub { font-size: .9rem; color: var(--muted); }
        /* Cible de l'appui long du personnel : assez grande pour être trouvée, rien n'indique qu'elle réagit. */
        #staff-target { position: relative; padding: .5rem .25rem .5rem 1rem; color: var(--navy); }
        #staff-target small { color: var(--muted); }
        #staff-target strong { color: var(--blue); font-size: 1.35rem; }
        #staff-target img { width: 2.9rem; height: 2.9rem; }

        .home-main { flex: 1; min-height: 0; display: flex; flex-direction: column; padding-top: 1.4rem; }
        .hero { display: flex; align-items: flex-end; justify-content: space-between; gap: 2rem; margin-bottom: 1.2rem; }
        .hero .eyebrow { font-size: .9rem; font-weight: 500; color: var(--blue); margin-bottom: .1rem; }
        .hero h1 { margin: 0; font-size: 1.75rem; line-height: 1.2; font-weight: 700; color: var(--navy); }
        .hero p { margin: .3rem 0 0; font-size: .95rem; color: var(--muted); max-width: 36rem; }

        .search { position: relative; flex: 0 0 26rem; }
        .search svg { position: absolute; left: 1.2rem; top: 50%; width: 1.5rem; height: 1.5rem; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
        .search .input { height: 4rem; padding-left: 3.4rem; padding-right: 3.6rem; border-radius: 999px; font-size: 1.15rem; box-shadow: 0 6px 18px rgba(20, 34, 74, .06); }
        .search .clear {
            position: absolute; right: .5rem; top: 50%; transform: translateY(-50%);
            width: 3rem; height: 3rem; border-radius: 50%; border: 0; background: var(--bg); color: var(--muted); font-size: 1.4rem; line-height: 1;
        }

        .grid { flex: 1; min-height: 0; display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); grid-auto-rows: minmax(9.5rem, 1fr); gap: 1.1rem; overflow: auto; padding-bottom: 1rem; align-content: start; }
        .tile {
            position: relative; display: flex; flex-direction: column; justify-content: flex-end; gap: .3rem;
            padding: 1.25rem 1.4rem; min-height: 9.5rem; text-align: left;
            border: 0; border-radius: 1.4rem; background: #fff; color: var(--navy);
            box-shadow: 0 5px 0 var(--edge-color, #D6DEEE), 0 10px 24px rgba(20, 34, 74, .06);
            transition: transform .08s, box-shadow .08s;
        }
        .tile:active { transform: translateY(4px); box-shadow: 0 1px 0 var(--edge-color, #D6DEEE), 0 4px 10px rgba(20, 34, 74, .06); }
        .tile .disc { position: absolute; top: 1.1rem; left: 1.4rem; width: 3rem; height: 3rem; border-radius: 1rem; background: var(--tint); opacity: .18; }
        .tile .disc + .dot { position: absolute; top: 1.95rem; left: 2.25rem; width: 1.3rem; height: 1.3rem; border-radius: 50%; background: var(--tint); }
        .tile .go { position: absolute; top: 1.1rem; right: 1.1rem; width: 2.5rem; height: 2.5rem; border-radius: 50%; background: var(--bg); color: var(--navy); display: flex; align-items: center; justify-content: center; }
        .tile .go svg { width: 1.2rem; height: 1.2rem; }
        .tile .t { font-size: 1.3rem; font-weight: 700; line-height: 1.2; }
        .tile .d { font-size: .95rem; color: var(--muted); line-height: 1.35; }
        .empty { grid-column: 1 / -1; align-self: start; padding: 2.5rem; border-radius: 1.4rem; background: #fff; text-align: center; color: var(--muted); font-size: 1.1rem; }
        .empty b { color: var(--navy); }

        .home-foot { flex: none; display: flex; align-items: center; justify-content: space-between; padding: .6rem 0 calc(var(--edge) - 1.25rem); color: var(--muted); font-size: .75rem; }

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
        .dialog .error { text-align: center; }

        .staff-rows { margin: 0 0 1.5rem; border: 1px solid var(--line); border-radius: 1rem; overflow: hidden; }
        .staff-rows div { display: flex; justify-content: space-between; gap: 1rem; padding: .85rem 1.1rem; font-size: 1rem; }
        .staff-rows div + div { border-top: 1px solid var(--line); }
        .staff-rows span { color: var(--muted); }
        .staff-rows b { color: var(--navy); font-weight: 600; text-align: right; }
        .staff-actions { display: grid; grid-template-columns: 1fr 1fr; gap: .75rem; margin-bottom: .75rem; }
        .staff-note { margin: 0 0 1.25rem !important; font-size: .9rem !important; }

        /* Anneau d'appui long : n'apparaît qu'après une seconde, pour ne rien suggérer aux clients. */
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
        <div class="app-mark">
            <img class="white" src="{{ $appLogo }}" alt="" draggable="false">
            <div><small>OrthoMaster</small><strong>Pharma</strong></div>
        </div>
        <div class="lock-copy">
            <h1>Cet écran n'est pas encore configuré</h1>
            <p>Un membre de l'équipe disposant du droit de déverrouillage le rattache à votre pharmacie depuis l'application OrthoMaster.</p>
        </div>
        <div class="lock-foot">
            <div class="powered">
                Proposé par
                <span class="om"><img src="{{ $omLogo }}" alt="" draggable="false"></span>
                <b>OrthoMaster</b>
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
        <div class="kiosk-id">
            <div class="kiosk-logo" id="home-kiosk-logo"></div>
            <div style="min-width: 0">
                <div class="name" id="home-kiosk-name"></div>
                <div class="sub">Espace conseils orthopédie</div>
            </div>
        </div>
        <div class="app-mark" id="staff-target">
            <img src="{{ $appLogo }}" alt="" draggable="false">
            <div><small>OrthoMaster</small><strong>Pharma</strong></div>
        </div>
    </header>

    <main class="home-main">
        <div class="hero">
            <div>
                <div class="eyebrow">Bienvenue</div>
                <h1>Comment pouvons-nous vous aider ?</h1>
                <p>Des conseils d'experts pour bien choisir et bien utiliser vos produits d'orthopédie.</p>
            </div>
            <div class="search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input class="input" type="search" id="search" placeholder="Genou, cheville, attelle…" autocomplete="off" autocorrect="off" spellcheck="false" enterkeyhint="search">
                <button type="button" class="clear" id="search-clear" aria-label="Effacer" hidden>×</button>
            </div>
        </div>

        <div class="grid" id="grid"></div>
    </main>

    <footer class="home-foot">
        <span>Touchez une rubrique pour découvrir nos conseils</span>
        <div class="powered">
            Proposé par
            <img src="{{ $omLogo }}" alt="" draggable="false">
            <b>OrthoMaster</b>
        </div>
    </footer>
</section>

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

<svg id="press-ring" viewBox="0 0 80 80" hidden><circle cx="40" cy="40" r="34" id="press-arc"/></svg>

<div id="rotate">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="11" rx="2"/><path d="M16 3h2a3 3 0 0 1 3 3"/><path d="m19 1 2 2-2 2"/></svg>
    Tournez l'écran
</div>

{{-- Générateur de QR déjà utilisé par les écrans congrès. --}}
<script src="{{ asset('js/congres/qrcode.js') }}"></script>
<script>
(function () {
    'use strict';

    const API = '/api/pharma';
    const BASE = @json($base);
    const STORE_KEY = 'pharma.device';
    const HEARTBEAT_MS = 60 * 1000;
    const IDLE_MS = 3 * 60 * 1000;
    const STAFF_PRESS_MS = 5000;
    const PIN_LENGTH = 6;

    /* Rubriques de l'accueil. Contenu provisoire : les fiches conseils viendront du CMS. */
    const TOPICS = [
        { t: 'Genou', d: 'Genouillères, attelles ligamentaires', k: 'genouillere attelle menisque ligament rotule', c: '#2563D9', e: '#1A4BAD' },
        { t: 'Cheville & pied', d: 'Chevillères, semelles, entorse', k: 'chevillere entorse pied semelle talon', c: '#0E9F8A', e: '#0A7A6A' },
        { t: 'Dos', d: 'Ceintures lombaires, posture', k: 'lombaire ceinture lombalgie posture colonne', c: '#EB7B0F', e: '#C2620A' },
        { t: 'Épaule', d: 'Écharpes, immobilisation', k: 'epaule echarpe immobilisation clavicule', c: '#7C5CC4', e: '#6247A3' },
        { t: 'Poignet & main', d: 'Attelles de poignet et de pouce', k: 'poignet main pouce attelle canal carpien', c: '#D94A6A', e: '#B23453' },
        { t: 'Cou', d: 'Colliers cervicaux', k: 'cou cervical collier nuque torticolis', c: '#3A86C8', e: '#2C6CA6' },
        { t: 'Jambes lourdes', d: 'Bas et chaussettes de contention', k: 'contention bas chaussettes varices circulation', c: '#4B9B3A', e: '#3A7C2C' },
        { t: 'Après une blessure', d: 'Bons réflexes, reprise du sport', k: 'blessure sport reprise glace repos entorse', c: '#14224A', e: '#0A1430' },
    ];

    const $ = (id) => document.getElementById(id);
    const state = { token: null, device: null, kiosk: null, online: navigator.onLine, lastSeen: null };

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
                localStorage.setItem(STORE_KEY, JSON.stringify({ token: state.token, device: state.device, kiosk: state.kiosk }));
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

    function normalize(s) {
        return (s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
    }

    function show(view) {
        document.querySelectorAll('.view').forEach((v) => v.classList.toggle('on', v.id === 'view-' + view));
    }

    /* ===================== DIALOGUES (jamais alert/confirm : ils peuvent bloquer l'écran) ===================== */

    function openDialog(id) { $(id).hidden = false; }
    function closeDialogs() { document.querySelectorAll('.backdrop').forEach((d) => { d.hidden = true; }); }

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
                        state.lastSeen = new Date();
                        save();
                        enterHome();
                    }
                });

        step.catch(() => setOnline(false)).finally(() => { claimBusy = false; renderClaimBar(); });
    }

    function enterLock() {
        state.token = null;
        state.device = null;
        state.kiosk = null;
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

    function renderTopics() {
        const q = normalize($('search').value.trim());
        const grid = $('grid');
        grid.textContent = '';
        $('search-clear').hidden = q === '';

        const items = TOPICS.filter((t) => !q || normalize(t.t + ' ' + t.d + ' ' + t.k).includes(q));

        if (!items.length) {
            const empty = document.createElement('div');
            empty.className = 'empty';
            empty.append('Aucune rubrique pour « ');
            const b = document.createElement('b');
            b.textContent = $('search').value.trim();
            empty.append(b, ' ». Votre pharmacien peut vous conseiller.');
            grid.appendChild(empty);
            return;
        }

        items.forEach((t) => {
            const tile = document.createElement('button');
            tile.type = 'button';
            tile.className = 'tile';
            tile.style.setProperty('--tint', t.c);
            tile.style.setProperty('--edge-color', t.e + '33');
            tile.innerHTML = '<span class="disc"></span><span class="dot"></span>'
                + '<span class="go"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg></span>'
                + '<span class="t"></span><span class="d"></span>';
            tile.querySelector('.t').textContent = t.t;
            tile.querySelector('.d').textContent = t.d;
            tile.addEventListener('click', () => info(t.t, 'Les fiches conseils de cette rubrique arrivent bientôt sur cet écran. En attendant, votre pharmacien peut vous conseiller.'));
            grid.appendChild(tile);
        });
    }

    $('search').addEventListener('input', renderTopics);
    $('search').addEventListener('keydown', (e) => { if (e.key === 'Enter') e.target.blur(); });
    $('search-clear').addEventListener('click', () => { $('search').value = ''; renderTopics(); });

    function resetHome() {
        closeDialogs();
        $('search').value = '';
        if (document.activeElement) document.activeElement.blur();
        renderTopics();
        $('grid').scrollTop = 0;
    }

    function enterHome() {
        clearInterval(claimTimer);
        claim = null;
        renderHome();
        resetHome();
        show('home');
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
                save();
                renderHome();
            })
            .catch(() => setOnline(false));
    }

    window.addEventListener('online', () => { setOnline(true); heartbeat(); });
    window.addEventListener('offline', () => setOnline(false));
    setInterval(heartbeat, HEARTBEAT_MS);

    /* ===================== INACTIVITÉ ===================== */

    let idleTimer = null;
    function armIdle() {
        clearTimeout(idleTimer);
        idleTimer = setTimeout(() => {
            if (state.token) resetHome();
        }, IDLE_MS);
    }
    ['pointerdown', 'keydown', 'input'].forEach((ev) => document.addEventListener(ev, armIdle, true));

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

    $('staff-target').addEventListener('pointerdown', (e) => {
        press = { x: e.clientX, y: e.clientY, start: performance.now(), raf: 0 };
        ring.style.left = e.clientX + 'px';
        ring.style.top = e.clientY + 'px';

        const tick = (now) => {
            if (!press) return;
            const elapsed = now - press.start;
            if (elapsed > 1000) {
                ring.hidden = false;
                arc.style.strokeDashoffset = CIRC * (1 - Math.min(1, (elapsed - 1000) / (STAFF_PRESS_MS - 1000)));
            }
            if (elapsed >= STAFF_PRESS_MS) {
                cancelPress();
                openPin();
                return;
            }
            press.raf = requestAnimationFrame(tick);
        };
        press.raf = requestAnimationFrame(tick);
    });
    document.addEventListener('pointermove', (e) => {
        if (press && Math.hypot(e.clientX - press.x, e.clientY - press.y) > 12) cancelPress();
    });
    ['pointerup', 'pointercancel'].forEach((ev) => document.addEventListener(ev, cancelPress));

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
    document.addEventListener('selectstart', (e) => { if (!e.target.closest || !e.target.closest('input')) e.preventDefault(); });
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

    load();
    setOnline(navigator.onLine);
    if (state.token) {
        // Affiché tout de suite depuis la copie locale (hors ligne aussi), confirmé par le serveur ensuite.
        enterHome();
        heartbeat();
    } else {
        enterLock();
    }
    keepAwake();
    armIdle();
})();
</script>
</body>
</html>
