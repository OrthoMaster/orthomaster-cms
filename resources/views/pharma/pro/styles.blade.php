        /* ===================== MODE PRO ===================== */
        /* Thème sombre Pharma (claude/pharma-dark-palette.md) : les noms --qc-* repris de Que choisir pointent sur la palette commune.
           Pas d'ombre sous les cartes : la couche plus claire suffit (--qc-shadow transparent). */
        :root {
            --qc-bg: var(--bg); --qc-card: var(--card); --qc-text: var(--text); --qc-text2: var(--text-2); --qc-muted: var(--muted);
            --qc-border: var(--line); --qc-shadow: transparent; --qc-fab: var(--text);
            --qc-sel: #36B6FF; --qc-sel-tint: #154263;   /* sélection (Phlébologie) : pastilles, options, fil d'Ariane */
        }
        .view.pro-page { flex-direction: column; background: var(--qc-bg); color: var(--qc-text); }
        /* Zones qui défilent : glissé au doigt dans les deux sens, sans entraîner l'écran derrière. */
        .qc-scroll, .qc-rail, .pl-full, .fp-side, .pd-body, .dlg-scroll, .lab-col-body, .memo-scroll, .qp-groups, .qp-body, .pd-tabs, .pd-thumbs {
            overscroll-behavior: contain; -webkit-overflow-scrolling: touch;
        }
        .view.pro-page.enter { animation: view-in .45s ease both; }

        /* --- Bandeau commun des écrans Pro --- */
        .pro-top { flex: none; display: flex; align-items: center; gap: 1.25rem; padding: 1.3rem var(--edge) .9rem; }
        .pro-top .grow { flex: 1; min-width: 0; }
        .pro-badge { display: inline-flex; align-items: center; padding: .3rem .8rem; border-radius: 999px; background: var(--accent); color: var(--on-color); font-size: .8rem; font-weight: 600; letter-spacing: .03em; }
        .pro-eyebrow { font-size: .8rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--qc-muted); }
        .pro-title { margin: 0; padding-bottom: .1em; font-size: 1.6rem; line-height: 1.3; font-weight: 700; color: var(--qc-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .pro-back {
            flex: none; display: inline-flex; align-items: center; justify-content: center; width: 3.25rem; height: 3.25rem;
            border: 1px solid var(--qc-border); border-radius: 50%; background: var(--card); color: var(--qc-text);
        }
        .pro-back:active { background: var(--raised); }
        .pro-back svg { width: 1.4rem; height: 1.4rem; }
        .pro-actions { display: flex; align-items: center; gap: .35rem; padding: .3rem; border-radius: 1rem; background: var(--card); border: 1px solid var(--qc-border); }
        .pro-act {
            display: inline-flex; flex-direction: column; align-items: center; justify-content: center; gap: .15rem;
            min-width: 5rem; min-height: 3.4rem; padding: .3rem .7rem; border: 0; border-radius: .75rem; background: none;
            color: var(--qc-text); font-size: .75rem; font-weight: 500;
        }
        .pro-act svg { width: 1.3rem; height: 1.3rem; }
        .pro-act:active { background: var(--raised); }
        .pro-act:disabled { color: var(--qc-muted); }
        .pro-act.on { color: var(--ok); }
        .pro-act.danger { color: var(--danger); }
        .pro-act.danger:active { background: var(--danger-tint); }
        .pro-act.danger:disabled { color: var(--qc-muted); }
        .pro-quit { min-height: 3.25rem; padding: 0 1.25rem; border-radius: .9rem; border: 1px solid var(--qc-border); background: var(--card); color: var(--qc-text); font-size: .95rem; font-weight: 600; }
        .pro-quit:active { background: var(--raised); }

        /* ===================== ACCUEIL PRO ===================== */
        .pro-home { flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; gap: 2.5rem; padding: 0 var(--edge) 1rem; }
        .pro-tile { display: flex; flex-direction: column; align-items: center; width: 31rem; }
        .pro-card {
            position: relative; width: 100%; height: 21rem; padding: 0; border: 0; border-radius: 2rem; overflow: hidden;
            background: var(--pl);
            transition: transform .15s ease;
        }
        .pro-card:active { transform: scale(.98); }
        .pro-card .art-media { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: var(--pl); }
        .pro-card svg { width: 88%; height: 88%; }
        #sy-zoom .art-media { display: flex; align-items: center; justify-content: center; background: var(--pl, transparent); }
        #sy-zoom .art-media > svg { width: 88%; height: 88%; }
        .pro-tile h2 { margin: 1.3rem 0 0; font-size: 1.9rem; line-height: 1.2; font-weight: 700; color: var(--navy); text-align: center; }
        .pro-tile p { margin: .35rem 0 0; font-size: .95rem; color: var(--text-2); text-align: center; max-width: 26rem; }

        /* Entrée : bandeau, puis cartes l'une après l'autre, puis leurs légendes. */
        #view-private .pro-top, .pro-tile .pro-card, .pro-tile h2, .pro-tile p {
            opacity: 0; transition: opacity .55s ease, transform .75s cubic-bezier(.22, .8, .24, 1);
        }
        #view-private .pro-top { transform: translateY(-.75rem); }
        .pro-tile .pro-card { transform: translateY(2rem) scale(.96); }
        .pro-tile h2, .pro-tile p { transform: translateY(.6rem); }
        #view-private.open .pro-top, #view-private.open .pro-card, #view-private.open .pro-tile h2, #view-private.open .pro-tile p { opacity: 1; transform: none; }
        #view-private.open .pro-tile:nth-child(1) .pro-card { transition-delay: .15s; }
        #view-private.open .pro-tile:nth-child(2) .pro-card { transition-delay: .28s; }
        #view-private.open .pro-tile:nth-child(1) h2 { transition-delay: .45s; }
        #view-private.open .pro-tile:nth-child(2) h2 { transition-delay: .55s; }
        #view-private.open .pro-tile:nth-child(1) p { transition-delay: .55s; }
        #view-private.open .pro-tile:nth-child(2) p { transition-delay: .65s; }
        #view-private.open .pro-card:active { transform: scale(.98); transition-delay: 0s; transition-duration: .12s; }

        /* ===================== ACCUEIL PRO : BARILLET DES CATÉGORIES (essai) =====================
         * Un barillet de revolver vu de face, coupé par le bord gauche : les catégories sont ses chambres. On le fait
         * tourner de haut en bas ; la chambre en face du repère (à droite) est la catégorie active, nommée à côté. */
        .pro-home { position: relative; padding-left: calc(var(--pw-w, 30rem) + 1rem); }
        /* Les deux entrées l'une sous l'autre : illustration à gauche, titre et légende à droite, dans la carte. */
        .pro-home { flex-direction: column; gap: 1.5rem; }
        .pro-home .pro-tile { width: min(100%, 38rem); }
        .pro-home .pro-card { display: flex; align-items: center; height: 13rem; text-align: left; }
        .pro-home .pro-card .art-media { position: relative; inset: auto; flex: none; width: 15rem; height: 100%; background: none; }
        .pro-home .pro-card .art-media svg { width: 92%; height: 92%; }
        .pro-txt { flex: 1; min-width: 0; padding: 0 2rem 0 .5rem; }
        .pro-home .pro-tile h2 { margin: 0; font-size: 1.75rem; text-align: left; }
        .pro-home .pro-tile p { margin: .45rem 0 0; text-align: left; max-width: none; }
        .pw-sub.wait { opacity: .6; }
        .pro-wheel { position: absolute; left: 0; top: 0; bottom: 0; width: var(--pw-w, 30rem); overflow: hidden; touch-action: none; user-select: none; -webkit-user-select: none; }
        .pw-body { position: absolute; border-radius: 50%; pointer-events: none;
            background: radial-gradient(circle, #1B3A5C 0 30%, #17324F 30.5% 100%);
            box-shadow: inset 0 0 0 .5rem #22405F, inset 0 0 3rem rgba(0, 0, 0, .35); }
        /* Rainures du barillet, entre les chambres. */
        .pw-body::after { content: ''; position: absolute; inset: 0; border-radius: 50%;
            background: repeating-conic-gradient(from var(--pw-rot, 0deg), transparent 0 calc(var(--pw-step) / 2 - 1deg), rgba(255, 255, 255, .06) calc(var(--pw-step) / 2 - 1deg) calc(var(--pw-step) / 2 + 1deg), transparent calc(var(--pw-step) / 2 + 1deg) var(--pw-step)); }
        .pw-dot { position: absolute; left: 0; top: 0; width: var(--pw-d); height: var(--pw-d); padding: 0; border: 0; border-radius: 50%;
            background: var(--c); display: flex; align-items: center; justify-content: center; will-change: transform, opacity;
            box-shadow: 0 .4rem 1rem rgba(0, 0, 0, .35); }
        .pw-dot svg { width: 78%; height: 78%; display: block; }
        .pw-dot::after { content: ''; position: absolute; inset: 0; border-radius: 50%; background: rgba(255, 255, 255, .14); clip-path: circle(39% at 50% 50%); }
        .pw-dot.on { box-shadow: 0 0 0 .35rem var(--bg), 0 0 0 .6rem var(--c), 0 .6rem 1.6rem rgba(0, 0, 0, .4); }
        .pw-dot.tap { animation: pw-tap .4s ease; }
        @keyframes pw-tap { 40% { filter: brightness(1.25); } }
        /* Repère : petite encoche face à la chambre active. */
        .pw-sight { position: absolute; width: 0; height: 0; border-top: .7rem solid transparent; border-bottom: .7rem solid transparent; border-right: .9rem solid var(--c, #FFF); transition: border-color .3s ease; pointer-events: none; }
        .pw-label { position: absolute; max-width: 12.5rem; pointer-events: none; transform: translateY(-50%); }
        .pw-label b { display: block; font-size: 1.6rem; line-height: 1.15; font-weight: 700; color: var(--text); }
        .pw-label small { display: block; margin-top: .3rem; font-size: .85rem; color: var(--text-2); }
        .pw-label.swap { animation: pw-swap .35s ease; }
        @keyframes pw-swap { from { opacity: 0; transform: translate(-.5rem, -50%); } }
        /* Éventail : le nom monte au-dessus de l'arc, les sous-catégories prennent sa place. */
        .pw-label { transition: transform .45s cubic-bezier(.22, .8, .24, 1), opacity .3s ease; }
        .pro-wheel.has-fan .pw-label { transform: translate(var(--pw-fan-dx, 0px), calc(-50% - var(--pw-fan-up, 9.5rem))); }
        .pro-wheel.has-fan .pw-label small { opacity: 0; }
        .pw-label small { transition: opacity .25s ease; }
        .pw-fan { position: absolute; inset: 0; pointer-events: none; }
        .pw-sub {
            position: absolute; left: 0; top: 0; display: inline-flex; align-items: center; gap: .55rem; max-width: 17.5rem;
            padding: .5rem 1rem .5rem .6rem; border: 1px solid color-mix(in srgb, var(--c) 55%, transparent); border-radius: 999px;
            background: color-mix(in srgb, var(--c) 14%, var(--bg)); color: var(--text); font-size: .95rem; font-weight: 500; white-space: nowrap;
            transform: translate(var(--x0), var(--y0)) translateY(-50%) scale(.3); opacity: 0; pointer-events: none;
            transition: transform .5s cubic-bezier(.22, 1.2, .36, 1), opacity .3s ease; transition-delay: calc(var(--k) * 45ms);
        }
        .pw-sub i { width: .6rem; height: .6rem; flex: none; border-radius: 50%; background: var(--c); }
        .pw-sub span { overflow: hidden; text-overflow: ellipsis; }
        .pw-fan.open .pw-sub { transform: translate(var(--x), var(--y)) translateY(-50%); opacity: 1; pointer-events: auto; }
        .pw-sub:active { background: color-mix(in srgb, var(--c) 30%, var(--bg)); }
        .pw-sub.tap { animation: pw-tap .4s ease; }
        .pw-fan:not(.open) .pw-sub { transition-delay: 0s; transition-duration: .2s; }
        .pw-hint { position: absolute; left: 1rem; bottom: .8rem; font-size: .75rem; color: var(--muted); pointer-events: none; }

        /* ===================== QUE CHOISIR : SPHÈRES ===================== */
        /* Bandeau sans fond : il se fond dans la page, seul le contenu compte. */
        .qh-top { flex: none; display: flex; align-items: center; gap: 1rem; padding: 1.3rem var(--edge) 0; }
        .qh-top .grow { flex: 1; min-width: 0; }
        .qh-btn {
            display: inline-flex; align-items: center; gap: .5rem; min-height: 3.25rem; padding: 0 1.2rem; border: 1px solid var(--qc-border);
            border-radius: 999px; background: var(--card); color: var(--qc-text); font-size: 1rem; font-weight: 600;
        }
        .qh-btn svg { width: 1.25rem; height: 1.25rem; }
        .qh-btn:active { background: var(--raised); }
        .qh-btn.danger { color: var(--danger); border-color: var(--danger); }
        .qh-btn.danger:active { background: var(--danger-tint); }
        .qh-btn[hidden] { display: none; }

        .qh-stage { flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; padding: 0 var(--edge) 1rem; }
        /* Les sphères posées sur une même ligne de sol, le groupe centré dans la hauteur. */
        .qh-row { display: flex; align-items: flex-end; gap: 3.5rem; }
        .qh-col { display: flex; flex-direction: column; align-items: center; padding: 0; border: 0; background: none; color: inherit; }
        /* La sphère repose sur son ombre : le centre de l'ombre est au point de contact, jamais d'espace qui la ferait flotter. */
        .qh-ground { position: relative; display: flex; justify-content: center; }
        /* Ombre portée : une seule couche douce, plus dense au point de contact. */
        .qh-shadow {
            position: absolute; bottom: -1rem; left: 50%; width: 96%; height: 2rem; margin-left: -48%; border-radius: 50%;
            background: radial-gradient(ellipse 50% 50% at 50% 50%, rgba(2, 10, 20, .62) 0, rgba(2, 10, 20, .26) 45%, rgba(2, 10, 20, 0) 100%);
            animation: qh-shadow 3.6s ease-in-out infinite; animation-delay: var(--delay);
        }
        .qh-orb {
            position: relative; z-index: 1; width: var(--size); height: var(--size); border-radius: 50%;
            transform-origin: 50% 100%; animation: qh-hop 3.6s ease-in-out infinite; animation-delay: var(--delay);
        }
        /* Verre teinté éclairé d'en haut à gauche :
           - corps : clair et presque transparent côté lumière, plus dense et plus sombre vers le bord opposé ;
           - lumière renvoyée par le sol au bas de la sphère ;
           - lumière qui traverse le verre et se concentre en lueur diffuse du côté opposé à la source ;
           - bord plus foncé (épaisseur de verre vue de biais). Pas de reflet blanc en haut à gauche. */
        .qh-orb .glass {
            position: absolute; inset: 0; border-radius: 50%;
            background:
                radial-gradient(circle at 50% 108%, rgba(255, 255, 255, .42) 0, rgba(255, 255, 255, 0) 34%),
                radial-gradient(circle at 64% 70%, var(--g1) 0, rgba(255, 255, 255, 0) 42%),
                radial-gradient(circle at 36% 30%, var(--g1) 0, var(--g2) 38%, var(--g3) 82%, var(--g5) 100%);
            /* Pas de liseré clair au bord : sur fond sombre il dessinait un anneau artificiel. */
            box-shadow:
                inset 0 0 .35rem .15rem var(--g5),
                inset -1.4rem -1.8rem 3rem var(--g4),
                inset 1rem 1.2rem 2.2rem rgba(255, 255, 255, .08);
        }
        /* L'icône est dans la sphère : légèrement fondue et grossie par le verre, avec son ombre sur le fond intérieur. */
        .qh-orb .core { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; color: var(--on-color); opacity: .72; }
        .qh-orb .core svg { width: 36%; height: 36%; filter: blur(.4px) drop-shadow(.25rem .45rem .35rem rgba(0, 0, 0, .18)); }
        /* Pictogramme 2.5D (SPHERE_PICTOS) : net, plus grand, posé dans le verre. */
        .qh-orb .core:has(svg.sp) { opacity: 1; }
        .qh-orb .core svg.sp { width: 58%; height: 58%; overflow: visible; filter: drop-shadow(0 .35rem .4rem rgba(2, 10, 20, .22)); }
        /* Localisation : deux anneaux qui naissent du point de l'épaule, le petit puis le grand, toutes les 2 s. */
        .sp-wave { transform-box: fill-box; transform-origin: center; animation: sp-wave 2s ease-out infinite; }
        .sp-wave-2 { animation-delay: .35s; }
        @keyframes sp-wave { 0% { transform: scale(.45); opacity: 0; } 12% { opacity: 1; } 45% { opacity: .9; } 75%, 100% { transform: scale(1); opacity: 0; } }
        .sp-pulse { stroke-dasharray: 48; animation: sp-pulse 2.6s ease-in-out infinite; }
        @keyframes sp-pulse { 0% { stroke-dashoffset: 48; } 50%, 80% { stroke-dashoffset: 0; } 100% { stroke-dashoffset: -48; } }
        .sp-cross { transform-box: fill-box; transform-origin: center; animation: sp-cross 2.6s ease-in-out infinite; }
        @keyframes sp-cross { 0%, 40%, 100% { transform: scale(1); } 52% { transform: scale(1.14); } }
        .sp-breathe { transform-box: fill-box; transform-origin: 50% 100%; animation: sp-breathe 3.4s ease-in-out infinite; }
        @keyframes sp-breathe { 50% { transform: scale(1.04, 1.06); } }
        .sp-card { animation: sp-card 3.4s ease-in-out infinite; }
        @keyframes sp-card { 50% { transform: translateY(-3px) rotate(-2deg); } }
        .qh-col.locked .sp * { animation: none; }
        @media (prefers-reduced-motion: reduce) { .sp * { animation: none !important; } }
        .qh-name { margin-top: 1.7rem; font-size: 1.6rem; font-weight: 700; color: var(--text); }
        .qh-chip {
            max-width: 22rem; margin-top: .6rem; padding: .45rem 1.1rem; border: 1.5px dashed var(--base); border-radius: 999px;
            color: var(--text-2); font-size: .9rem; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        /* Pathologie verrouillée tant que la localisation n'est pas faite : sphère éteinte, refus en secousse. */
        .qh-col.locked .qh-orb, .qh-col.locked .qh-name { opacity: .45; filter: saturate(.55); }
        .qh-col.locked .qh-chip { border-style: dashed; border-color: var(--line); color: var(--muted); }
        .qh-col.nope .qh-ground { animation: sphere-nope .55s cubic-bezier(.36, .07, .19, .97); }
        @keyframes sphere-nope { 0%, 100% { transform: translateX(0); } 15% { transform: translateX(-1.1rem); } 30% { transform: translateX(.9rem); } 45% { transform: translateX(-.7rem); } 60% { transform: translateX(.5rem); } 75% { transform: translateX(-.25rem); } }
        .qh-chip.flash { animation: chip-flash .9s ease; }
        @keyframes chip-flash { 0%, 100% { color: var(--muted); border-color: var(--line); } 20%, 60% { color: var(--text); border-color: var(--danger); } }
        .qh-chip.on { border-style: solid; border-color: var(--base); background: var(--base); color: var(--on-color); font-weight: 600; }
        /* Doigt posé, pas encore levé : la sphère s'écrase sur le sol et « respire » sous la pression, son ombre s'élargit.
           Au lâcher, le saut (.jump) part de cette forme écrasée. */
        #view-qc-home .qh-col.press .qh-orb { animation: qh-press .18s ease-out forwards, qh-press-hold .9s ease-in-out .18s infinite alternate; }
        #view-qc-home .qh-col.press .qh-shadow { animation: qh-shadow-press .18s ease-out forwards; }
        #view-qc-home .qh-col.press .core svg { transform: scale(.94); transition: transform .18s ease-out; }
        @keyframes qh-press { to { transform: scale(1.07, .9); } }
        @keyframes qh-press-hold { from { transform: scale(1.07, .9); } to { transform: scale(1.09, .87); } }
        @keyframes qh-shadow-press { to { transform: scaleX(1.14); opacity: 1; } }
        #view-qc-home .qh-col.jump .qh-orb { animation: qh-jump .7s cubic-bezier(.3, .7, .4, 1); }
        #view-qc-home .qh-col.jump .qh-shadow { animation: qh-shadow-jump .7s cubic-bezier(.3, .7, .4, 1); }
        /* Entrée : les sphères tombent et rebondissent une fois, l'une après l'autre. */
        #view-qc-home.drop .qh-orb { animation: qh-drop .9s cubic-bezier(.3, .7, .4, 1) both, qh-hop 3.6s ease-in-out .9s infinite; animation-delay: var(--drop), calc(var(--drop) + .9s + var(--delay)); }
        #view-qc-home.drop .qh-shadow { animation: qh-shadow-drop .9s cubic-bezier(.3, .7, .4, 1) both, qh-shadow 3.6s ease-in-out .9s infinite; animation-delay: var(--drop), calc(var(--drop) + .9s + var(--delay)); }
        @keyframes qh-hop {
            0%, 58%, 100% { transform: translateY(0) scale(1, 1); }
            62% { transform: translateY(0) scale(1.05, .94); }
            72% { transform: translateY(-1rem) scale(.98, 1.02); }
            82% { transform: translateY(0) scale(1.03, .97); }
            88% { transform: translateY(-.25rem); }
            94% { transform: translateY(0); }
        }
        @keyframes qh-shadow {
            0%, 58%, 100% { transform: scaleX(1); opacity: .9; }
            72% { transform: scaleX(.72); opacity: .45; }
            82% { transform: scaleX(1.05); opacity: 1; }
            88% { transform: scaleX(.94); }
        }
        @keyframes qh-jump {
            0% { transform: translateY(0) scale(1.08, .9); }
            45% { transform: translateY(-2.2rem) scale(.97, 1.03); }
            75% { transform: translateY(0) scale(1.05, .95); }
            100% { transform: none; }
        }
        @keyframes qh-shadow-jump { 45% { transform: scaleX(.6); opacity: .35; } }
        @keyframes qh-drop {
            0% { opacity: 0; transform: translateY(-18rem); }
            55% { opacity: 1; transform: translateY(0) scale(1.1, .86); }
            75% { transform: translateY(-1.6rem) scale(.97, 1.03); }
            100% { transform: none; }
        }
        @keyframes qh-shadow-drop { 0% { opacity: 0; transform: scaleX(.3); } 55% { opacity: 1; transform: scaleX(1.08); } 75% { transform: scaleX(.85); opacity: .6; } }
        .qh-foot { flex: none; display: flex; justify-content: flex-end; gap: .9rem; padding: 0 var(--edge) 1.3rem; }
        .qh-foot .qc-mode { width: auto; min-width: 13rem; min-height: 4rem; margin: 0; }
        .qh-foot .qc-cta { width: auto; min-width: 22rem; min-height: 4rem; }

        /* ===================== QUE CHOISIR : LOCALISATION SUR LE CORPS ===================== */
        .qa-body { flex: 1; min-height: 0; display: flex; gap: 1.5rem; padding: 1rem var(--edge) 1.3rem; }
        /* Fond bleu ardoise : les os ivoire, ligaments blancs et muscles rouges ressortent nettement. */
        .qa-canvas { position: relative; flex: 1; min-width: 0; border-radius: 1.6rem; background: radial-gradient(ellipse 70% 60% at 50% 45%, #22405F 0, #132E4A 100%); border: 1px solid var(--line); overflow: hidden; }
        .qa-canvas > svg { position: absolute; inset: 0; width: 100%; height: 100%; }
        .qa-canvas .tag { position: absolute; top: 1rem; left: 1.2rem; font-size: .8rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: rgba(255, 255, 255, .6); }
        /* Parties du corps : neutres, teintées par zone, la partie choisie en plein. */
        .qa-part { fill: #EAE3D8; stroke: #fff; stroke-width: 1.2; stroke-linejoin: round; transition: fill .25s, opacity .3s; }
        .qa-part.pick { cursor: pointer; }
        .qa-part.zone { fill: var(--zone-soft); }
        .qa-part.on { fill: var(--qc-sel); }
        .qa-part.dim { opacity: .35; }
        .qa-part.pick:active { filter: brightness(.94); }
        .qa-canvas > svg { transition: opacity .4s ease; }
        .qa-canvas.photo > svg, .qa-canvas.booting > svg { opacity: 0; pointer-events: none; }
        .qa-canvas.booting > svg { transition: none; }
        /* Rendu anatomique : image carrée entière dans le cadre ; le calque bleu de la structure choisie par-dessus. */
        .qa-scene { position: absolute; inset: 0; pointer-events: none; }
        .qa-scene img {
            position: absolute; inset: 0; width: 100%; height: 100%; object-fit: contain; opacity: 0;
            transition: opacity .32s ease, transform .5s cubic-bezier(.22, .8, .24, 1);
            /* Le rendu est coupé net au bord du cadre de la caméra : on l'estompe pour qu'il se fonde dans le blanc. */
            -webkit-mask-image: radial-gradient(ellipse 50% 50% at 50% 50%, #000 72%, transparent 100%);
            mask-image: radial-gradient(ellipse 50% 50% at 50% 50%, #000 72%, transparent 100%);
        }
        .qa-scene.on .base.ready { opacity: 1; transform: none; }
        /* Sortie : l'image part dans le sens du mouvement ; entrée : elle arrive de l'autre côté. */
        .qa-scene .base.out { opacity: 0; transform: scale(var(--qa-out, 1.08)); transition-duration: .22s, .3s; }
        .qa-scene .base.pre { opacity: 0; transform: scale(var(--qa-in, .92)); transition: none; }
        /* En descendant : la nouvelle image est déjà là, à 70 %, sous l'ancienne qui grossit et s'efface. */
        .qa-scene .base.pre-in { opacity: .7; transform: scale(var(--qa-in, .96)); transition: none; }
        .qa-scene .ghost { opacity: 1; z-index: 1; transition: opacity .8s ease, transform .95s cubic-bezier(.22, .8, .24, 1); }
        /* En descendant d'un niveau, la nouvelle image monte plus lentement (passage moins brusque). */
        .qa-canvas.deeper .qa-scene .base.ready { transition-duration: .75s, .95s; }
        .qa-scene .ghost.leave { opacity: 0; transform: scale(1.12); }
        .qa-scene .ov { z-index: 2; }
        /* Changement d'angle de vue : rotation en cube. L'ancienne image part sur le côté (−90°), la nouvelle arrive
           de l'autre côté (+90° → 0°), toutes deux autour du centre du cube (translateZ ±demi-largeur). */
        .qa-canvas.turning .qa-scene { perspective: 1800px; }
        .qa-canvas.turning .qa-scene img { backface-visibility: hidden; }
        .qa-canvas.turning .qa-scene .ghost {
            transform: translateZ(calc(var(--qa-half) * -1)) rotateY(0deg) translateZ(var(--qa-half));
            transition: opacity .7s ease, transform .85s cubic-bezier(.45, .05, .25, 1);
        }
        .qa-canvas.turning .qa-scene .ghost.leave { opacity: .1; transform: translateZ(calc(var(--qa-half) * -1)) rotateY(var(--qa-rot-out)) translateZ(var(--qa-half)); }
        .qa-canvas.turning .qa-scene .base.pre-in { opacity: .3; transform: translateZ(calc(var(--qa-half) * -1)) rotateY(var(--qa-rot-in)) translateZ(var(--qa-half)); }
        .qa-canvas.turning .qa-scene .base.ready {
            transform: translateZ(calc(var(--qa-half) * -1)) rotateY(0deg) translateZ(var(--qa-half));
            transition: opacity .6s ease, transform .85s cubic-bezier(.45, .05, .25, 1);
        }
        /* Image qui tarde : reflet qui balaie le cadre et libellé discret (pas de roue). */
        .qa-canvas.loading::after {
            content: ''; position: absolute; inset: 0; pointer-events: none;
            background: linear-gradient(100deg, transparent 30%, rgba(255, 255, 255, .09) 50%, transparent 70%);
            background-size: 220% 100%; animation: qa-sheen 1.3s linear infinite;
        }
        @keyframes qa-sheen { from { background-position: 120% 0; } to { background-position: -120% 0; } }
        .qa-loading { position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); color: rgba(255, 255, 255, .7); font-size: .95rem; font-weight: 600; opacity: 0; transition: opacity .2s; pointer-events: none; }
        .qa-canvas.loading .qa-loading { opacity: 1; }
        /* Pastilles : apparaissent l'une après l'autre quand l'image est en place. */
        .qa-pins.enter .qa-pin, .qa-pins.enter .qa-dot { animation: qa-pin-in .38s cubic-bezier(.22, .8, .24, 1) both; animation-delay: calc(var(--i, 0) * 60ms + 80ms); }
        .qa-pins.enter .qa-lines { animation: qa-fade .4s ease .15s both; }
        @keyframes qa-pin-in { from { opacity: 0; transform: translateY(.5rem) scale(.92); } to { opacity: 1; transform: none; } }
        @keyframes qa-fade { from { opacity: 0; } to { opacity: 1; } }
        .qa-scene.on .ov.on { opacity: 1; }
        /* Pastilles posées sur l'image : un point sur la structure, l'étiquette à côté. Masquées pendant un zoom. */
        /* Au-dessus de l'image et du calque de la structure choisie (.ov, z-index 2) : points, traits et étiquettes restent lisibles. */
        .qa-pins { position: absolute; inset: 0; z-index: 3; pointer-events: none; transition: opacity .25s ease; }
        .qa-pins.moving { opacity: 0; transition: none; }
        .qa-pin {
            position: absolute; pointer-events: auto; min-height: 2.6rem; padding: .35rem 1rem; border: 1.5px solid var(--qc-sel); border-radius: 999px;
            background: rgba(14, 40, 65, .92); color: var(--text); font-size: .92rem; font-weight: 600; white-space: nowrap;
            transition: background-color .16s, color .16s, transform .12s;
        }
        .qa-pin:active { transform: scale(.96); }
        .qa-pin.on { background: var(--qc-sel); color: var(--on-color); }
        .qa-pin[hidden], .qa-dot[hidden] { display: none; }
        .qa-lines { position: absolute; inset: 0; width: 100%; height: 100%; overflow: visible; }
        /* Trait du point à l'étiquette : même épaisseur (3 px) et même couleur que le point. */
        .qa-lines path { fill: none; stroke: var(--qc-sel); stroke-width: 3; stroke-linecap: round; vector-effect: non-scaling-stroke; }
        .qa-lines path.on { stroke-width: 3.5; }
        /* Structure en arrière-plan : trait pointillé (convention des arêtes cachées) et point voilé. */
        .qa-lines path.behind { stroke-dasharray: 1 7; stroke-width: 3.5; }
        .qa-dot { position: absolute; width: .9rem; height: .9rem; margin: -.45rem 0 0 -.45rem; border-radius: 50%; background: var(--qc-sel); box-shadow: 0 0 0 3px var(--bg); }
        .qa-dot.behind { background: rgba(14, 40, 65, .55); box-shadow: inset 0 0 0 3px var(--qc-sel); opacity: .9; }
        /* Choix sans position connue sur l'image : rangés en bas du cadre. */
        .qa-pinrow { position: absolute; left: 1rem; right: 1rem; bottom: 1rem; display: flex; flex-wrap: wrap; justify-content: center; gap: .5rem; }
        .qa-pinrow .qa-pin { position: static; }
        .qa-pin.wrap { white-space: normal; max-width: 13rem; line-height: 1.2; border-radius: 1.2rem; text-align: left; }
        /* Repère d'orientation (bas gauche) : silhouette au trait et cadre à quatre coins sur la zone montrée. */
        .qa-mini {
            position: absolute; left: 1rem; bottom: 1rem; z-index: 2; display: flex; flex-direction: column; align-items: center; gap: .35rem;
            padding: .55rem .6rem .45rem; border-radius: .9rem; background: rgba(14, 40, 65, .6); pointer-events: none;
            opacity: 0; transition: opacity .35s ease;
        }
        .qa-mini.on { opacity: 1; }
        .qa-mini { perspective: 420px; }
        .qa-mini .fig { position: relative; width: 5.4rem; aspect-ratio: 220 / 520; transform-style: preserve-3d; }
        .qa-mini .fig.turning img { transition: none; }
        .qa-mini .fig img { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; transition: opacity .35s ease; }
        .qa-mini .fig img.on { opacity: 1; }
        .qa-mini .box {
            position: absolute; --c: #36B6FF; --l: .45rem; --t: 2px;
            background:
                linear-gradient(var(--c), var(--c)) left top / var(--l) var(--t) no-repeat,
                linear-gradient(var(--c), var(--c)) left top / var(--t) var(--l) no-repeat,
                linear-gradient(var(--c), var(--c)) right top / var(--l) var(--t) no-repeat,
                linear-gradient(var(--c), var(--c)) right top / var(--t) var(--l) no-repeat,
                linear-gradient(var(--c), var(--c)) left bottom / var(--l) var(--t) no-repeat,
                linear-gradient(var(--c), var(--c)) left bottom / var(--t) var(--l) no-repeat,
                linear-gradient(var(--c), var(--c)) right bottom / var(--l) var(--t) no-repeat,
                linear-gradient(var(--c), var(--c)) right bottom / var(--t) var(--l) no-repeat;
            transition: left .55s cubic-bezier(.22, .8, .24, 1), top .55s cubic-bezier(.22, .8, .24, 1), width .55s cubic-bezier(.22, .8, .24, 1), height .55s cubic-bezier(.22, .8, .24, 1), opacity .25s ease;
        }
        .qa-mini .lab { font-size: .72rem; font-weight: 600; letter-spacing: .04em; color: rgba(255, 255, 255, .8); white-space: nowrap; }
        .qa-canvas.path .qa-mini { opacity: 0; }
        .qa-credit { position: absolute; right: .9rem; bottom: .5rem; font-size: .68rem; color: rgba(255, 255, 255, .5); opacity: 0; transition: opacity .4s; pointer-events: none; }
        .qa-credit.on { opacity: 1; }
        .qa-view { font-size: 7px; font-weight: 600; letter-spacing: .08em; fill: rgba(255, 255, 255, .55); pointer-events: none; }
        .qa-side { flex: 0 0 27rem; min-width: 0; display: flex; flex-direction: column; min-height: 0; transition: flex-basis .65s cubic-bezier(.4, 0, .2, 1); }
        .qa-crumbs { display: flex; flex-wrap: wrap; align-items: center; gap: .4rem; }
        .qa-crumb { min-height: 2.6rem; padding: .3rem .95rem; border: 1px solid var(--qc-border); border-radius: 999px; background: var(--card); color: var(--qc-text2); font-size: .88rem; font-weight: 500; text-align: left; }
        .qa-crumb.on { border-color: var(--qc-sel); background: var(--qc-sel-tint); color: var(--text); }
        .qa-crumbs .sep { color: var(--qc-muted); }
        .qa-qrow { position: relative; display: flex; align-items: center; gap: .7rem; margin: 1.1rem 0 .8rem; }
        .qa-q { margin: 0; font-size: 1.35rem; font-weight: 700; color: var(--qc-text); }
        .qa-q small { margin-left: .5rem; font-size: .85rem; font-weight: 500; color: var(--muted); }
        .qa-q-up { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 2.75rem; height: 2.75rem; border: 1px solid var(--line); border-radius: 50%; background: var(--card); color: var(--text); }
        .qa-q-up svg { width: 1.2rem; height: 1.2rem; }
        .qa-q-up:active { background: var(--raised); }
        .qa-list { flex: 1; min-height: 0; overflow-y: auto; display: flex; flex-direction: column; gap: .55rem; padding-right: .3rem; overscroll-behavior: contain; }
        .qa-opt {
            flex: none; display: flex; align-items: center; gap: .8rem; min-height: 3.6rem; padding: .6rem 1.1rem; border: 1px solid var(--qc-border); border-radius: 1rem;
            background: var(--card); color: var(--qc-text); font-size: 1.02rem; font-weight: 500; text-align: left; white-space: pre-line; transition: background-color .16s, border-color .16s, transform .12s;
        }
        .qa-opt:active { transform: scale(.985); }
        .qa-opt .dot { flex: none; width: .7rem; height: .7rem; border-radius: 50%; background: var(--qc-sel); }
        .qa-opt.on { border-color: var(--qc-sel); background: var(--qc-sel); color: var(--on-color); font-weight: 700; }
        .qa-opt.on .dot { background: var(--on-color); }
        /* Bas de la colonne : aller à la pathologie, ou revenir aux sphères. */
        .qa-foot { flex: none; display: flex; flex-direction: column; gap: .6rem; padding-top: 1rem; }
        .qa-foot[hidden] { display: none; }
        .qa-foot .qc-cta { min-height: 3.8rem; }
        .qa-foot .qc-mode { margin: 0; }
        .qa-foot-path { display: none; justify-content: flex-end; gap: .8rem; }
        .qa-foot-path .qc-mode { width: auto; min-width: 13rem; min-height: 3.8rem; }
        .qa-foot-path .qc-cta { width: auto; min-width: 20rem; }

        /* ===================== QUE CHOISIR : PATHOLOGIE (même écran que le corps) =====================
           Le cadre de l'image se resserre à gauche, ne garde que la localisation choisie, zoomée sur elle ;
           la colonne de droite s'élargit et devient le choix de la pathologie, un niveau à la fois. */
        .qa-body.path .qa-side { flex-basis: calc(100% - 21rem - 1.5rem); }
        .qa-body.instant .qa-side, .qa-body.instant .qa-scene, .qa-body.instant .qa-pins { transition: none !important; }
        .qa-body.path #qa-path, .qa-body.path #qa-home { display: none; }
        .qa-body.path .qa-foot-path { display: flex; }
        .qa-canvas.resizing .qa-pins { opacity: 0; transition: none; }
        .qa-canvas.path .qa-up, .qa-canvas.path .qa-credit { opacity: 0; pointer-events: none; }
        /* Cadre resserré : ni point ni étiquette, la surbrillance de la structure suffit (son nom est dans le fil d'Ariane). */
        .qa-canvas.path .qa-pin, .qa-canvas.path .qa-dot, .qa-canvas.path .qa-lines path, .qa-canvas.path .qa-pinrow { opacity: 0; pointer-events: none; transition: opacity .25s ease; }
        .qa-canvas.path .qa-pin { pointer-events: none; }
        .qa-canvas .qa-scene, .qa-canvas .qa-pins { transform-origin: var(--px, 50%) var(--py, 50%); transition: transform .6s cubic-bezier(.22, .8, .24, 1), opacity .25s ease; }
        .qa-canvas.path.zoomed .qa-scene, .qa-canvas.path.zoomed .qa-pins { transform: scale(var(--pz, 1)); }
        /* Toucher le cadre resserré : retour à la localisation. */
        /* Image de la fiche mémo de la pathologie choisie, posée dans le cadre à la place du corps. */
        .qa-photo { position: absolute; inset: .9rem .9rem 3.6rem; z-index: 4; display: flex; align-items: center; justify-content: center; opacity: 0; transform: scale(.96); transition: opacity .45s ease, transform .55s cubic-bezier(.22, .8, .24, 1); pointer-events: none; }
        .qa-photo.on { opacity: 1; transform: none; }
        /* Cadre blanc ajusté à l'image (pas de grand fond blanc autour d'une image paysage). */
        .qa-photo img { display: block; max-width: 100%; max-height: 100%; object-fit: contain; padding: .45rem; border-radius: .9rem; background: #fff; }
        /* Le corps reste derrière, estompé : on voit toujours où se situe la pathologie. */
        .qa-canvas.photo-on .qa-scene, .qa-canvas.photo-on .qa-pins { opacity: .22; }

        /* Fil d'Ariane : localisation en bleu, pathologie à la couleur de son type. */
        .qa-crumb.loc { border-color: var(--qc-sel); background: var(--qc-sel-tint); color: var(--text); }
        .qa-crumb.typ { border-color: var(--tc); background: var(--tt); color: var(--text); }
        .qa-crumb.pat { border-color: var(--qc-sel); background: var(--qc-sel); color: var(--on-color); font-weight: 600; }
        .qa-crumb.pop { animation: crumb-pop .4s cubic-bezier(.34, 1.56, .64, 1); }
        @keyframes crumb-pop { from { opacity: 0; transform: translateY(.5rem) scale(.8); } to { opacity: 1; transform: none; } }

        /* Changement de niveau : vers le bas, le nouveau arrive de droite ; en remontant, de gauche. */
        .qa-list.from-right, .qa-qrow.from-right { animation: lvl-right .42s cubic-bezier(.22, .8, .24, 1); }
        .qa-list.from-left, .qa-qrow.from-left { animation: lvl-left .42s cubic-bezier(.22, .8, .24, 1); }
        @keyframes lvl-right { from { opacity: 0; transform: translateX(2.5rem); } to { opacity: 1; transform: none; } }
        @keyframes lvl-left { from { opacity: 0; transform: translateX(-2.5rem); } to { opacity: 1; transform: none; } }

        /* Types : grandes options, pastille à la couleur du type. */
        .qa-opt.typ .dot { width: .9rem; height: .9rem; background: var(--tc); }
        .qa-opt.typ { min-height: 4.6rem; border-color: var(--tc); }
        .qa-opt.typ.on { background: var(--tc); border-color: var(--tc); color: var(--on-color); }
        .qa-opt.typ.on .dot { background: var(--on-color); }
        /* Pathologies : vignette de la fiche mémo quand elle existe, sinon la couleur du type. */
        .qa-opt.pat { gap: .9rem; padding: .5rem .8rem .5rem .5rem; border-color: var(--tc); }
        .qa-opt.pat.on { background: var(--tc); border-color: var(--tc); color: var(--on-color); }
        /* Type au-dessus du nom : petit, gris clair, précédé d'un point à sa couleur (texte coloré illisible sur carte). */
        .qa-opt.pat .lbl small { display: flex; align-items: center; gap: .4rem; margin-bottom: .15rem; font-size: .72rem; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: var(--text-2); }
        .qa-opt.pat .lbl small::before { content: ''; width: .55rem; height: .55rem; border-radius: 50%; background: var(--tc); }
        .qa-opt.pat .lbl > span { display: block; }
        .qa-opt.pat.on .lbl small { color: var(--on-color); }
        .qa-opt.pat.on .lbl small::before { background: var(--on-color); }
        .qa-opt .thumb { flex: none; width: 3.6rem; height: 3.6rem; border-radius: .7rem; overflow: hidden; background: var(--raised); display: flex; align-items: center; justify-content: center; }
        .qa-opt .thumb i { width: .8rem; height: .8rem; border-radius: 50%; background: var(--tc); }
        .qa-opt .thumb.img { background: #fff; }
        .qa-opt .thumb img { width: 100%; height: 100%; object-fit: contain; }
        .qa-opt .lbl { flex: 1; min-width: 0; }
        .qa-opt .memo { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 2.9rem; height: 2.9rem; border-radius: 50%; color: #FACB2F; background: #38453E; }
        .qa-opt .memo svg { width: 1.3rem; height: 1.3rem; }
        .qa-empty { padding: 1rem 1.1rem; border: 1px dashed var(--line); border-radius: 1rem; color: var(--text-2); font-size: .95rem; line-height: 1.45; }
        /* Préciser : critères facultatifs, en puces. */
        .qa-group { margin-bottom: 1.1rem; }
        .qa-group b { display: block; margin-bottom: .55rem; font-size: .95rem; font-weight: 600; color: var(--text-2); }
        .qa-sticky {
            margin-left: auto; flex: none; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .3rem;
            width: 6.6rem; height: 5.6rem; padding: .5rem; border: 0; border-radius: 2px; background: #FCE45C; color: #332D14;
            font-size: .82rem; font-weight: 700; letter-spacing: .03em; text-transform: uppercase; line-height: 1.15; text-align: center;
            box-shadow: 2px 4px 10px rgba(0, 0, 0, .35); transform: rotate(2.5deg); animation: sticky-in .4s cubic-bezier(.34, 1.56, .64, 1);
        }
        .qa-sticky svg { width: 1.5rem; height: 1.5rem; color: #7A6418; }
        /* Pile de post-its à droite de « Préciser » : hors du flux, pour ne pas repousser les critères. */
        .qa-stickies { position: absolute; right: 0; top: 0; z-index: 3; display: flex; flex-direction: column; align-items: center; gap: .9rem; }
        .qa-stickies .qa-sticky { margin-left: 0; width: var(--sticky-w, 6.6rem); height: auto; aspect-ratio: 1 / .88; gap: .5rem; }
        .qa-stickies .qa-sticky svg { width: 2.6rem; height: 2.6rem; }
        /* Recommandations : post-it vert menthe, penché dans l'autre sens. */
        .qa-sticky.reco { background: #9FE6C4; color: #123D2C; transform: rotate(-2deg); animation-name: sticky-in-b; animation-delay: .08s; animation-fill-mode: both; }
        .qa-sticky.reco svg { color: #1E6B4B; }
        .qa-sticky.reco:active { transform: rotate(-2deg) scale(.95); }
        @keyframes sticky-in-b { from { opacity: 0; transform: translateY(-.6rem) rotate(-8deg) scale(.85); } to { opacity: 1; transform: rotate(-2deg); } }
        /* Au repos : chaque post-it se balance doucement depuis son bord haut, comme du papier collé qu'un léger courant
           d'air soulève ; l'ombre s'allonge quand le bas se décolle. Rythmes décalés pour ne jamais bouger ensemble. */
        .qa-stickies .qa-sticky { transform-origin: 50% 0; animation: sticky-in .4s cubic-bezier(.34, 1.56, .64, 1), sticky-sway 6s ease-in-out .4s infinite; }
        .qa-stickies .qa-sticky.reco { animation: sticky-in-b .4s cubic-bezier(.34, 1.56, .64, 1) .08s both, sticky-sway-b 7s ease-in-out .5s infinite; }
        @keyframes sticky-sway {
            0%, 100% { transform: rotate(2.5deg); box-shadow: 2px 4px 10px rgba(0, 0, 0, .35); }
            50% { transform: rotate(1deg) translateY(-1px) skewX(-.6deg); box-shadow: 3px 8px 14px rgba(0, 0, 0, .3); }
        }
        @keyframes sticky-sway-b {
            0%, 100% { transform: rotate(-2deg); box-shadow: 2px 4px 10px rgba(0, 0, 0, .35); }
            50% { transform: rotate(-.6deg) translateY(-1px) skewX(.6deg); box-shadow: -1px 8px 14px rgba(0, 0, 0, .3); }
        }
        .qa-stickies .qa-sticky:active { animation-play-state: paused; filter: brightness(.95); }
        @media (prefers-reduced-motion: reduce) { .qa-stickies .qa-sticky, .qa-stickies .qa-sticky.reco { animation: none; } }
        .qa-sticky.reco span { font-size: .76rem; letter-spacing: .01em; hyphens: manual; }
        .qa-sticky:active { transform: rotate(2.5deg) scale(.95); }
        @keyframes sticky-in { from { opacity: 0; transform: translateY(-.6rem) rotate(8deg) scale(.85); } to { opacity: 1; transform: rotate(2.5deg); } }
        @media (prefers-reduced-motion: reduce) {
            .qa-side, .qa-canvas .qa-scene, .qa-canvas .qa-pins { transition: none; }
            .qa-list.from-right, .qa-list.from-left, .qa-qrow.from-right, .qa-qrow.from-left, .qa-crumb.pop { animation: none; }
        }
        /* Retour au niveau précédent, dans le cadre de l'image. */
        .qa-up {
            position: absolute; top: 1rem; left: 1rem; z-index: 4; display: inline-flex; align-items: center; gap: .35rem;
            min-height: 3rem; padding: 0 1.1rem 0 .8rem; border: 1px solid var(--qc-border); border-radius: 999px;
            background: rgba(26, 55, 87, .94); color: var(--qc-text); font-size: .95rem; font-weight: 600;
        }
        .qa-up svg { width: 1.2rem; height: 1.2rem; }
        .qa-up:active { transform: scale(.96); }
        .qa-up[hidden] { display: none; }

        @media (prefers-reduced-motion: reduce) {
            .qa-canvas.loading::after, .qa-pins.enter .qa-pin, .qa-pins.enter .qa-dot, .qa-pins.enter .qa-lines { animation: none; }
            .qa-scene img { transition: none; }
            .qa-mini, .qa-mini .fig img, .qa-mini .box { transition: none; }
            #view-qc-home .qh-orb, #view-qc-home .qh-shadow, #view-qc-home.drop .qh-orb, #view-qc-home.drop .qh-shadow,
            #view-qc-home .qh-col.jump .qh-orb, #view-qc-home .qh-col.jump .qh-shadow,
            #view-qc-home .qh-col.press .qh-orb, #view-qc-home .qh-col.press .qh-shadow { animation: none; }
        }

        /* ===================== QUE CHOISIR : CRITÈRES ===================== */
        .qc-body { flex: 1; min-height: 0; display: flex; gap: 1.5rem; padding: 0 var(--edge); }
        .qc-rail { flex: none; width: 17rem; display: flex; flex-direction: column; padding-top: .3rem; overflow-y: auto; }
        #qc-rail { display: flex; flex-direction: column; gap: .4rem; }
        .qc-rail-sep { flex: none; width: 100%; height: 0; margin: 1rem 0; border: 0; border-top: 1px solid var(--line); }
        .qc-rail-item {
            display: flex; align-items: center; gap: .8rem; min-height: 4.2rem; padding: .6rem .9rem; border: 0; border-left: 4px solid transparent;
            border-radius: .9rem; background: none; text-align: left; color: var(--qc-text2); transition: background-color .16s, border-color .16s;
        }
        .qc-rail-item svg { flex: none; width: 1.35rem; height: 1.35rem; }
        .qc-rail-item .lbl { flex: 1; min-width: 0; }
        .qc-rail-item .lbl b { display: block; font-size: 1rem; font-weight: 500; color: var(--qc-text2); }
        .qc-rail-item .lbl span { display: block; font-size: .78rem; color: var(--qc-muted); }
        .qc-rail-item.on { background: var(--soft); border-left-color: var(--strong); }
        .qc-rail-item.on .lbl b { color: var(--qc-text); font-weight: 600; }
        .qc-rail-item.on svg { color: var(--strong); }
        .qc-rail-item .badge { flex: none; min-width: 1.6rem; height: 1.6rem; padding: 0 .45rem; border-radius: 999px; background: var(--strong); color: var(--on-color); font-size: .8rem; font-weight: 700; display: flex; align-items: center; justify-content: center; }

        .qc-col { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .qc-scroll { position: relative; flex: 1; min-height: 0; overflow-y: auto; padding: .3rem .4rem .2rem 0; -webkit-overflow-scrolling: touch; }
        .qc-section { margin-bottom: 1.6rem; }
        .qc-section:last-child { margin-bottom: 0; }
        .qc-step-head { display: flex; align-items: center; gap: .7rem; margin: .4rem 0 .9rem; }
        .qc-step-head i { width: .35rem; height: 1.6rem; border-radius: 999px; background: var(--strong); }
        .qc-step-head b { font-size: 1.3rem; font-weight: 700; color: var(--qc-text); }
        .qc-step-head span { font-size: .85rem; color: var(--qc-muted); }

        .qc-card { margin-bottom: .9rem; padding: 1.1rem 1.2rem 1.2rem; border-radius: 1.1rem; background: var(--qc-card); border: 1px solid var(--qc-border); box-shadow: 0 2px 8px var(--qc-shadow); }
        .qc-card-head { display: flex; align-items: baseline; justify-content: space-between; gap: 1rem; margin-bottom: .8rem; }
        .qc-card-head b { font-size: 1.05rem; font-weight: 600; color: var(--qc-text); }
        .qc-card-head span { font-size: .78rem; color: var(--qc-muted); white-space: nowrap; }
        .qc-pills { display: flex; flex-wrap: wrap; gap: .55rem; }
        .qc-pill {
            /* Puce claire du thème sombre : teinte 18 % + texte blanc, la couleur de l'étape en liseré. */
            min-height: 3rem; padding: .55rem 1.1rem; border: 1px solid var(--strong); border-radius: 999px;
            background: var(--soft); color: var(--txt); font-size: .95rem; font-weight: 500; text-align: left; white-space: pre-line;
            transition: background-color .16s, border-color .16s, transform .12s;
        }
        .qc-pill:active { transform: scale(.96); }
        .qc-pill.on { background: var(--strong); border-color: var(--strong); color: var(--on-color); font-weight: 700; }

        .qc-locked { display: block; width: 100%; margin-bottom: .9rem; padding: 1rem 1.2rem; border: 1px dashed var(--qc-border); border-radius: 1.1rem; background: rgba(255, 255, 255, .03); text-align: left; }
        .qc-locked .t { display: flex; align-items: center; gap: .5rem; font-size: 1rem; font-weight: 600; color: var(--qc-muted); }
        .qc-locked .t svg { width: 1rem; height: 1rem; }
        .qc-hint { display: inline-flex; align-items: center; gap: .5rem; margin-top: .6rem; padding: .45rem .9rem; border: 1.5px solid var(--strong, var(--qc-border)); border-radius: 999px; color: var(--qc-text); font-size: .9rem; font-weight: 500; }
        .qc-hint svg { width: 1.2rem; height: 1.2rem; color: var(--strong); }

        /* Fiche mémo (PathologyPreviewCard) : post-it jaune tenu par un trombone.
           La feuille se déroule de gauche à droite, puis le trombone vient se poser dessus. */
        .qc-memo-wrap { margin-top: 1rem; padding-top: 1.4rem; border-top: 1px solid var(--qc-border); }
        /* Post-it carré, comme un vrai bloc-notes posé sous les choix. */
        .qc-memo-row { display: flex; align-items: flex-start; gap: 1.5rem; }
        .qc-memo-note { position: relative; flex: none; width: 19rem; padding-top: .2rem; }
        /* Image de la fiche : posée à côté du post-it, à la même hauteur. */
        .qc-memo-pic { flex: 0 1 auto; height: 19rem; border: 0; max-width: calc(100% - 20.5rem); margin-top: .2rem; padding: .45rem; border-radius: 4px; background: #fff; box-shadow: 0 2px 10px var(--qc-shadow); transform: rotate(.6deg); animation: memo-pic-in .45s .3s ease both; }
        .qc-memo-pic img { display: block; height: 100%; max-width: 100%; object-fit: contain; border-radius: 2px; }
        @keyframes memo-pic-in { from { opacity: 0; transform: translateY(.6rem) rotate(2deg); } to { opacity: 1; transform: rotate(.6deg); } }
        .qc-memo {
            display: flex; flex-direction: column; width: 100%; aspect-ratio: 1; padding: 0; border: 0; border-radius: 2px; background: #FCE45C; overflow: hidden; text-align: left;
            box-shadow: 2px 4px 10px rgba(0, 0, 0, .35); transform-origin: left center; transform: rotate(-.7deg);
            animation: memo-unroll .42s cubic-bezier(.22, .8, .24, 1) both;
        }
        @keyframes memo-unroll {
            from { opacity: 0; transform: scaleX(.02) rotate(-3.5deg); }
            70% { opacity: 1; transform: scaleX(.85) rotate(-1.2deg); }
            to { opacity: 1; transform: rotate(-.7deg); }
        }
        .qc-memo:active { transform: rotate(-.7deg) scale(.99); }
        .qc-memo .head { position: relative; display: block; padding: 1rem .9rem .55rem; text-align: center; font-size: .82rem; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; color: #7A6418; }
        .qc-memo .head svg { position: absolute; left: .75rem; top: .6rem; width: 1.9rem; height: 1.9rem; }
        .qc-memo .bd { flex: 1; min-height: 0; display: flex; flex-direction: column; padding: .5rem 1rem 1rem; }
        .qc-memo .seg { display: block; font-size: .68rem; font-weight: 500; letter-spacing: .05em; text-transform: uppercase; color: #8A7226; }
        .qc-memo .ttl { display: block; font-size: 1rem; font-weight: 600; color: #332D14; }
        .qc-memo .intro { display: -webkit-box; margin-top: .45rem; font-size: .95rem; line-height: 1.45; color: #494229; -webkit-line-clamp: 5; -webkit-box-orient: vertical; overflow: hidden; }
        .qc-memo .more { margin-top: auto !important; display: inline-flex; align-items: center; gap: .35rem; margin-top: .7rem; font-size: .88rem; font-weight: 600; color: #1B4E86; }
        .qc-memo .more svg { width: 1rem; height: 1rem; }
        .qc-memo-clip { position: absolute; top: -1.2rem; right: 1.2rem; width: 2.4rem; height: 2.4rem; color: #8A9099; pointer-events: none; transform: rotate(18deg); animation: clip-drop .5s .42s cubic-bezier(.34, 1.56, .64, 1) both; }
        @keyframes clip-drop { from { opacity: 0; transform: translateY(-1.25rem) scale(1.25) rotate(18deg); } to { opacity: 1; transform: rotate(18deg); } }

        /* Fiche mémo ouverte (PathologySummaryModal) : même papier, texte balayé de gauche à droite ; image à côté, croix rouge dans la feuille pour fermer. */
        .memo-backdrop { background: rgba(4, 14, 26, .82); padding: 1.5rem; }
        .memo-sheet { position: relative; display: flex; align-items: center; justify-content: center; gap: 2rem; width: 100%; max-width: 78rem; max-height: 100%; padding-top: 1rem; pointer-events: none; }
        .memo-sheet > * { pointer-events: auto; }
        .memo-paper { position: relative; flex: 1 1 44rem; max-width: 44rem; min-width: 0; }
        /* Fermer : croix rouge dans le coin haut droit de la feuille, sans pastille. */
        .memo-x {
            position: absolute; top: .35rem; right: .35rem; z-index: 2; display: flex; align-items: center; justify-content: center;
            /* Sur le papier jaune, le rouge du thème sombre manque de contraste : rouge foncé du papier. */
            width: 3rem; height: 3rem; padding: 0; border: 0; border-radius: 50%; background: none; color: #C62828;
        }
        .memo-x svg { width: 1.6rem; height: 1.6rem; }
        .memo-x:active { background: rgba(217, 54, 54, .12); }
        /* Image de la fiche, posée à côté de la feuille (hors du papier). */
        .memo-photo { flex: 0 1 auto; max-width: 36%; padding: .6rem; border-radius: 4px; background: #fff; box-shadow: 3px 8px 18px rgba(0, 0, 0, .45); transform: rotate(1.2deg); animation: memo-photo-in .45s .25s cubic-bezier(.22, .8, .24, 1) both; }
        .memo-photo img { display: block; max-width: 100%; max-height: 70vh; object-fit: contain; border-radius: 2px; }
        @keyframes memo-photo-in { from { opacity: 0; transform: translateX(1.5rem) rotate(4deg); } to { opacity: 1; transform: rotate(1.2deg); } }
        .memo-paper {
            display: flex; flex-direction: column; width: 100%; min-height: 0; max-height: 84vh; border-radius: 3px; background: #FAE679;
            box-shadow: 3px 8px 18px rgba(0, 0, 0, .45); animation: memo-lift .35s ease both;
        }
        @keyframes memo-lift { from { opacity: 0; transform: translateY(1rem) rotate(-1deg); } to { opacity: 1; transform: none; } }
        .memo-kicker { padding: .9rem 0 .75rem; text-align: center; font-size: .82rem; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; color: #7A6418; }
        .memo-id { display: flex; align-items: center; gap: .8rem; padding: 0 1.1rem .8rem; }
        .memo-bulb { flex: none; width: 2.9rem; height: 2.9rem; border-radius: 50%; background: #F3D63F; color: #7A6418; display: flex; align-items: center; justify-content: center; }
        .memo-bulb svg { width: 1.6rem; height: 1.6rem; }
        .memo-seg { font-size: .75rem; font-weight: 500; letter-spacing: .05em; text-transform: uppercase; color: #8A7226; }
        .memo-title { margin: 0; font-size: 1.2rem; line-height: 1.25; font-weight: 600; color: #332D14; }
        .memo-rule { flex: none; height: 1px; background: #E4C93A; }
        .memo-scroll { flex: 1; min-height: 0; overflow-y: auto; padding: 1.6rem 1.4rem 1.6rem; }
        .memo-scroll .md { color: #3A341B; transform-origin: left center; animation: memo-sweep .46s .12s cubic-bezier(.22, .8, .24, 1) both; }
        @keyframes memo-sweep { from { opacity: 0; transform: scaleX(.03); } to { opacity: 1; transform: none; } }
        .memo-scroll .md th { background: #F3D63F; }
        .memo-scroll .md th, .memo-scroll .md td { border-color: #E4C93A; }
        .memo-scroll::-webkit-scrollbar-thumb { background-color: rgba(122, 100, 24, .35); }

        .qc-mode {
            flex: none; display: flex; align-items: center; justify-content: center; gap: .6rem; width: 100%; min-height: 3.6rem;
            margin-bottom: .7rem; padding: .6rem 1rem; border: 2px solid var(--text); border-radius: 1.1rem; background: transparent; color: var(--text);
            font-size: 1rem; font-weight: 600; transition: background-color .2s, border-color .2s, color .2s;
        }
        .qc-mode:not(:disabled):active { background: var(--raised); transform: scale(.99); }
        /* Sans protocole pour la pathologie choisie : même gris que « Aucun dispositif ne correspond ». */
        .qc-mode:disabled { border-color: var(--card); background: var(--card); color: var(--muted); }
        .qc-cta {
            flex: none; display: flex; align-items: center; justify-content: center; gap: .6rem; width: 100%; min-height: 4.4rem;
            padding: .7rem 1rem; border: 0; border-radius: 1.1rem; background: var(--text); color: var(--on-color);
            font-size: 1rem; line-height: 1.25; font-weight: 600; text-align: center; transition: background-color .2s;
        }
        .qc-cta svg { width: 1.3rem; height: 1.3rem; }
        .qc-cta:disabled { background: var(--card); color: var(--muted); }
        .qc-cta:not(:disabled):active { transform: scale(.99); background: var(--text-2); }

        /* ===================== PROTOCOLE ===================== */
        /* Plus d'air sous l'en-tête de page : les colonnes descendent vers le milieu de l'écran. */
        .qp-body { flex: 1; min-height: 0; overflow-x: auto; overflow-y: hidden; padding: clamp(1.5rem, 7vh, 4.5rem) var(--edge) 1rem; }
        .qp-grid { display: flex; align-items: stretch; gap: 0; height: 100%; }
        /* Une colonne par phase, sans carte : le titre (numéro à la couleur de la phase + nom) est posé sur le fond,
           puis les groupes en lignes plates, séparées par l'espace seul. */
        .qp-phase { flex: 1 1 0; min-width: 18rem; max-width: 34rem; max-height: 100%; display: flex; flex-direction: column; padding: 0 1.6rem; }
        .qp-phase:first-child { padding-left: 0; }
        .qp-phase:last-child { padding-right: 0; }
        /* Séparation des phases : un trait vertical fin qui s'efface en bas. */
        .qp-phase + .qp-phase { border-left: 1px solid; border-image: linear-gradient(to bottom, var(--line) 0, var(--line) 60%, transparent 100%) 1; }
        .qp-phase-head { flex: none; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; gap: .6rem; padding: 0 .4rem 1.6rem; color: var(--text); font-size: 1.2rem; font-weight: 700; line-height: 1.25; }
        /* Nom de la phase + bouton ⓘ (informations de la phase). */
        .qp-phase-title { display: inline-flex; align-items: center; gap: .55rem; }
        /* Pastille pleine, discrète, à la hauteur du texte du titre ; « i » épais au centre. */
        .qp-head-info { position: relative; flex: none; width: 1.9rem; height: 1.9rem; padding: 0; border: 0; border-radius: 50%;
            background: rgba(255, 255, 255, .12); color: var(--text); display: flex; align-items: center; justify-content: center;
            transition: transform .15s, background-color .2s, color .2s; }
        /* Zone de toucher agrandie (3rem) sans grossir la pastille. */
        .qp-head-info svg { width: 1.05rem; height: 1.05rem; }
        /* Titre cliquable : bouton sans habillage, zone de toucher élargie autour du nom et de la pastille. */
        button.qp-phase-title { padding: .45rem .7rem; margin: -.45rem -.7rem; border: 0; border-radius: 999px; background: transparent;
            color: inherit; font: inherit; line-height: inherit; transition: background-color .2s; }
        button.qp-phase-title:active { background: rgba(255, 255, 255, .08); }
        button.qp-phase-title:active .qp-head-info { transform: scale(.9); background: var(--ph); color: var(--on-color); }

        /* Fenêtre « informations de la phase » : un seul panneau ; le pictogramme 2.5D est posé dans le coin bas droit
           (le texte lui laisse la place), sans fond à part. */
        .pf-dlg { position: relative; max-width: 54rem; width: min(54rem, 92vw); height: min(30rem, 82vh); padding: 0; display: flex; overflow: hidden; }
        .pf-art { position: absolute; right: 1.6rem; bottom: 1.4rem; z-index: 0; width: 11rem; height: 11rem; pointer-events: none; }
        .pf-art::after { content: ''; position: absolute; left: 50%; bottom: .9rem; width: 6.6rem; height: 1.1rem; margin-left: -3.3rem; border-radius: 50%; background: rgba(2, 10, 20, .35); }
        .pf-art .pi-wrap { position: relative; z-index: 1; width: 100%; height: 100%; display: flex; }
        .pf-art svg.pi { width: 100%; height: 100%; overflow: visible; }
        .pf-art .pi-shadow { display: none; }
        .pf-main { position: relative; z-index: 1; flex: 1; min-width: 0; min-height: 0; display: flex; flex-direction: column; padding: 1.8rem 1.8rem 1.4rem 2rem; }
        .pf-head { flex: none; display: flex; align-items: flex-start; gap: 1rem; }
        .pf-titles { flex: 1; min-width: 0; }
        .pf-titles small { display: flex; align-items: center; gap: .5rem; font-size: .8rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--ph, #FACB2F); }
        .pf-titles small::before { content: ''; width: .55rem; height: .55rem; border-radius: 50%; background: var(--ph, #FACB2F); }
        .pf-titles h3 { margin: .35rem 0 0; font-size: 1.6rem; line-height: 1.2; color: var(--text); }
        .pf-tabs { flex: none; display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1rem; }
        .pf-tabs[hidden] { display: none; }
        .pf-tab { min-height: 2.6rem; padding: 0 1rem; border: 1px solid var(--line); border-radius: 999px; background: transparent; color: var(--text-2); font-size: .9rem; font-weight: 600; }
        .pf-tab[aria-selected="true"] { background: rgba(250, 203, 47, .16); border-color: #FACB2F; color: var(--text); }
        /* Le texte s'arrête avant le pictogramme (colonne de droite libre sur sa largeur). */
        .pf-body { flex: 1; min-height: 0; margin-top: 1.1rem; padding-right: 12rem; }
        /* Entrée : pictogramme qui surgit, puis titres et texte qui montent (après l'animation commune de la fenêtre). */
        .backdrop:not([hidden]):not(.out) .pf-art .pi-wrap { animation: pf-pop .6s cubic-bezier(.34, 1.4, .5, 1) .12s backwards; }
        .backdrop:not([hidden]):not(.out) .pf-art::after { animation: pf-fade .5s ease .12s backwards; }
        .backdrop:not([hidden]):not(.out) .pf-titles { animation: pf-rise .5s cubic-bezier(.22, .8, .24, 1) .18s backwards; }
        .backdrop:not([hidden]):not(.out) .pf-tabs, .backdrop:not([hidden]):not(.out) .pf-body { animation: pf-rise .5s cubic-bezier(.22, .8, .24, 1) .26s backwards; }
        /* Changement d'onglet : le pictogramme et le texte se renouvellent. */
        #dlg-pinfo.swap .pf-art .pi-wrap { animation: pf-pop .5s cubic-bezier(.34, 1.4, .5, 1) backwards; }
        #dlg-pinfo.swap .pf-titles h3, #dlg-pinfo.swap .pf-body { animation: pf-rise .4s cubic-bezier(.22, .8, .24, 1) backwards; }
        @keyframes pf-pop { from { opacity: 0; transform: scale(.55) translateY(1.5rem); } }
        @keyframes pf-rise { from { opacity: 0; transform: translateY(1rem); } }
        @keyframes pf-fade { from { opacity: 0; } }
        @media (prefers-reduced-motion: reduce) { .pf-art .pi-wrap, .pf-art::after, .pf-titles, .pf-tabs, .pf-body, .pf-titles h3 { animation: none !important; } }
        .qp-num { flex: none; width: 2.6rem; height: 2.6rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: var(--ph); color: var(--on-color); font-size: 1.15rem; font-weight: 800; }
        .qp-groups { flex: 1; overflow-y: auto; display: flex; flex-direction: column; gap: .4rem; padding: 0 0 .5rem; }
        /* Toute la ligne est la zone de toucher ; fond seulement à l'appui. */
        .qp-group { display: flex; align-items: center; gap: 1rem; width: 100%; min-height: 6.4rem; padding: .6rem .8rem .6rem .4rem; border: 0; border-radius: 1.1rem; background: transparent; color: var(--text); text-align: left; transition: background-color .15s, transform .1s; }
        .qp-group:not(:disabled):active { background: var(--card); transform: scale(.99); }
        /* Entrée de l'écran Protocole : titres de phase, traits et lignes apparaissent en cascade (--d posé par le script). */
        .qp-phase-head { animation: qp-head .5s cubic-bezier(.22, .8, .24, 1) both; animation-delay: var(--d, 0s); }
        .qp-group { animation: qp-row .46s cubic-bezier(.22, .8, .24, 1) both; animation-delay: var(--d, 0s); }
        .qp-group .qp-circle { animation: qp-pop .5s cubic-bezier(.34, 1.4, .5, 1) both; animation-delay: inherit; }
        @keyframes qp-head { from { opacity: 0; transform: translateY(-.8rem); } }
        @keyframes qp-row { from { opacity: 0; transform: translateY(1rem); } }
        @keyframes qp-pop { from { transform: scale(.6); } }
        @media (prefers-reduced-motion: reduce) { .qp-phase-head, .qp-group, .qp-group .qp-circle { animation: none; } }
        .qp-circle { flex: none; position: relative; width: 5.2rem; height: 5.2rem; border-radius: 50%; border: 2px solid var(--ph, var(--qc-sel)); background: var(--ph-tint, var(--qc-sel-tint)); display: flex; align-items: center; justify-content: center; overflow: hidden; color: var(--ph, var(--qc-sel)); }
        .qp-circle img { width: 100%; height: 100%; object-fit: cover; }
        .qp-circle svg { width: 2.1rem; height: 2.1rem; }
        /* Pictogrammes 2.5D (PROTO_ICONS) : remplissent le cercle, animations lentes et décalées. */
        .qp-circle .pi-wrap { display: flex; width: 100%; height: 100%; }
        .qp-circle svg.pi { width: 100%; height: 100%; overflow: visible; }
        .pi-shadow { fill: rgba(2, 10, 20, .45); }
        .pi-float { animation: pi-float 3.2s ease-in-out infinite; }
        @keyframes pi-float { 50% { transform: translateY(-2.5px); } }
        .pi-strap { transform-box: fill-box; transform-origin: center; animation: pi-strap 2.6s ease-in-out infinite; }
        @keyframes pi-strap { 0%, 60%, 100% { transform: scaleX(1); } 75% { transform: scaleX(.9); } }
        .pi-lace { stroke-dasharray: 60; animation: pi-lace 3.6s ease-in-out infinite; }
        @keyframes pi-lace { 0% { stroke-dashoffset: 60; } 45%, 100% { stroke-dashoffset: 0; } }
        .pi-wave { stroke-dasharray: 4 3; animation: pi-wave 1.4s linear infinite; }
        @keyframes pi-wave { to { stroke-dashoffset: -14; } }
        .pi-speed path { animation: pi-speed 1.1s linear infinite; }
        .pi-speed path:nth-child(2) { animation-delay: .35s; }
        .pi-speed path:nth-child(3) { animation-delay: .7s; }
        @keyframes pi-speed { from { transform: translateX(6px); opacity: 0; } 30% { opacity: 1; } to { transform: translateX(-6px); opacity: 0; } }
        .pi-run { animation: pi-run .55s ease-in-out infinite alternate; }
        @keyframes pi-run { to { transform: translateY(-1.5px); } }
        .pi-pull-l { animation: pi-pull-l 2.4s ease-in-out infinite; }
        .pi-pull-r { animation: pi-pull-r 2.4s ease-in-out infinite; }
        @keyframes pi-pull-l { 50% { transform: translateX(-4px); } }
        @keyframes pi-pull-r { 50% { transform: translateX(4px); } }
        .pi-elastic { transform-box: fill-box; transform-origin: center; animation: pi-elastic 2.4s ease-in-out infinite; }
        @keyframes pi-elastic { 50% { transform: scaleX(1.12); } }
        .pi-lift { animation: pi-lift 2.8s ease-in-out infinite; }
        @keyframes pi-lift { 0%, 55%, 100% { transform: none; } 70% { transform: translateY(-4px); } 80% { transform: translateY(0); } 86% { transform: translateY(-1px); } }
        .pi-badge { transform-box: fill-box; transform-origin: center; animation: pi-badge 2.8s ease-in-out infinite; }
        @keyframes pi-badge { 0%, 60%, 100% { transform: scale(1); } 72% { transform: scale(1.15); } }
        .pi-hop { animation: pi-hop 2.6s cubic-bezier(.4, 0, .3, 1) infinite; }
        @keyframes pi-hop { 0%, 10% { transform: translate(0, 0); } 30% { transform: translate(14px, -8px); } 40% { transform: translate(14px, -8px); }
            60% { transform: translate(28px, -16px); } 80% { transform: translate(28px, -16px); opacity: 1; } 92% { opacity: 0; transform: translate(28px, -16px); } 93% { transform: translate(0, 0); } 100% { opacity: 1; } }
        .pi-gleam { animation: pi-gleam 3.6s ease-in-out infinite; }
        @keyframes pi-gleam { 0%, 55% { transform: skewX(-20deg) translateX(0); } 100% { transform: skewX(-20deg) translateX(70px); } }
        /* Décalage : les pictogrammes d'une même colonne ne bougent pas ensemble. */
        .qp-group:nth-child(2) .pi * { animation-delay: .6s; }
        .qp-group:nth-child(3) .pi * { animation-delay: 1.2s; }
        .qp-group:disabled .pi * { animation: none; }
        .qp-group:disabled .pi-wrap { --i1: #4A6382 !important; --i2: #35506F !important; --i3: #22405F !important; }
        @media (prefers-reduced-motion: reduce) { .pi * { animation: none !important; } }
        .qp-text { flex: 1; min-width: 0; display: flex; flex-direction: column; gap: .2rem; }
        .qp-label { font-size: 1rem; font-weight: 600; line-height: 1.3; color: var(--text); }
        .qp-meta { font-size: .85rem; line-height: 1.3; color: var(--text-2); }
        .qp-meta b { color: var(--text); font-weight: 700; }
        .qp-count { display: inline-flex; align-items: center; gap: .35rem; margin-top: .25rem; padding: .28rem .8rem; border: 1.5px solid var(--ph); border-radius: 999px; background: var(--ph-tint); color: var(--ph); font-size: .85rem; font-weight: 600; }
        .qp-count b { color: var(--ph); font-size: .95rem; font-weight: 700; }
        .qp-meta .sk { display: inline-block; width: 5.5rem; height: .8rem; border-radius: .4rem; vertical-align: middle; }
        .qp-info { display: inline-flex; vertical-align: -.2em; margin-left: .4rem; color: #FACB2F; font-style: normal; }
        .qp-info svg { width: 1.15rem; height: 1.15rem; }
        .qp-group.info .qp-circle { border-color: #FACB2F; background: rgba(250, 203, 47, .14); color: #FACB2F; }
        /* Groupe sans produit pour ces critères : éteint, non cliquable. */
        .qp-group:disabled .qp-circle { border-color: var(--line); background: var(--card); color: var(--muted); }
        .qp-group:disabled img { opacity: .4; }
        .qp-group:disabled .qp-label, .qp-group:disabled .qp-meta { color: var(--muted); }


        /* Volet « Détails » des dispositifs : 30 % de large, depuis la droite. */
        .pd-drawer-back { position: absolute; inset: 0; z-index: 40; background: rgba(4, 14, 26, .55); opacity: 0; transition: opacity .3s ease; }
        .pd-drawer-back.on { opacity: 1; }
        .pd-drawer { position: absolute; top: 0; right: 0; bottom: 0; z-index: 41; width: 30%; min-width: 22rem; display: flex; flex-direction: column; background: var(--raised); border-left: 1px solid var(--line); transform: translateX(100%); visibility: hidden;
            /* Fermeture : glisse vers la droite, puis seulement devient invisible (sinon il disparaît d'un coup). */
            transition: transform .32s cubic-bezier(.55, 0, .75, .2), visibility 0s linear .32s; }
        .pd-drawer.on { transform: none; visibility: visible; transition: transform .38s cubic-bezier(.22, .8, .24, 1), visibility 0s; }
        .pd-drawer-head { flex: none; display: flex; align-items: center; gap: .8rem; padding: 1.1rem 1.1rem 1rem 1.3rem; border-bottom: 1px solid var(--line); }
        .pd-drawer-head h2 { flex: 1; margin: 0; font-size: 1.2rem; font-weight: 700; color: var(--text); }
        .pd-drawer-body { flex: 1; min-height: 0; overflow-y: auto; overscroll-behavior: contain; padding: 1rem 1.3rem 1.5rem; }
        .dw-sec { margin-bottom: 1.4rem; }
        .dw-sec > h3 { display: flex; align-items: center; gap: .55rem; margin: 0 0 .7rem; font-size: .8rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--text-2); }
        .dw-sec > h3 i { width: .65rem; height: .65rem; border-radius: 50%; background: var(--c); }
        .dw-row { margin-bottom: .7rem; }
        .dw-row small { display: block; margin-bottom: .3rem; font-size: .8rem; color: var(--muted); }
        .dw-chips { display: flex; flex-wrap: wrap; gap: .4rem; }
        .dw-chip { padding: .35rem .8rem; border: 1px solid var(--c); border-radius: 999px; background: var(--t); color: var(--text); font-size: .9rem; font-weight: 500; white-space: pre-line; }
        /* Volet Patient : couleur de la sphère Patient. */
        .pt-drawer { width: 36%; min-width: 26rem; --pt: #25C2C4; --pt-tint: #124459; }
        .pt-ico { flex: none; width: 2.6rem; height: 2.6rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: var(--pt, #25C2C4); color: var(--on-color); }
        .pt-ico svg { width: 1.35rem; height: 1.35rem; }
        .pt-drawer .pd-drawer-head h2 small { display: block; margin-top: .1rem; font-size: .8rem; font-weight: 500; color: var(--muted); }
        .pt-q { margin-bottom: 1.5rem; }
        .pt-q h3 { margin: 0 0 .7rem; font-size: .8rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--text-2); }
        .pt-chips { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .55rem; }
        .pt-chip { min-height: 3.4rem; padding: .5rem .8rem; border: 1.5px solid var(--pt); border-radius: 1rem; background: var(--card); color: var(--text); font-size: .98rem; font-weight: 500; line-height: 1.25; transition: background-color .15s, color .15s, transform .1s; }
        .pt-chip:active { transform: scale(.98); }
        .pt-chip.on { background: var(--pt); color: var(--on-color); font-weight: 700; }
        .pt-foot { flex: none; display: flex; gap: .7rem; padding: 1rem 1.3rem 1.2rem; border-top: 1px solid var(--line); }
        .pt-foot .qc-mode { flex: 1; width: auto; min-height: 3.6rem; margin: 0; }
        .pt-foot .qc-cta { flex: 2; width: auto; min-height: 3.6rem; }
        /* Bouton Patient de l'écran Pathologie : icône et couleur de la sphère Patient, résumé du profil choisi. */
        .qa-patient { margin-right: auto; display: flex; align-items: center; gap: .7rem; min-width: 13.6rem; max-width: 24rem; min-height: 3.8rem; padding: .45rem 1.1rem .45rem .5rem; border: 1.5px solid #25C2C4; border-radius: 999px; background: #124459; color: var(--text); text-align: left; }
        .qa-patient[hidden] { display: none; }
        /* « Choisir la pathologie » : couleur et icône de la sphère Pathologie. */
        .qc-cta.qa-path-btn { justify-content: center; gap: .8rem; background: #FB8D40; color: var(--on-color); font-weight: 700; }
        .qc-cta.qa-path-btn:not(:disabled):active { background: #E07A30; }
        .qc-cta.qa-path-btn:disabled { background: var(--card); color: var(--muted); }
        .qa-path-ico { flex: none; width: 2.5rem; height: 2.5rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: rgba(14, 40, 65, .18); }
        .qa-path-ico svg { width: 1.4rem; height: 1.4rem; }
        .qa-path-btn:disabled .qa-path-ico { background: var(--raised); }
        .qa-patient .pt-ico { --pt: #25C2C4; }
        .qa-patient:active { transform: scale(.98); }
        .qa-patient-txt { min-width: 0; display: flex; flex-direction: column; }
        .qa-patient-txt b { font-size: .95rem; }
        .qa-patient-txt small { font-size: .8rem; color: var(--text-2); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .qa-patient.set .qa-patient-txt small { color: #9DE4E4; font-weight: 600; }
        .dw-route { display: flex; flex-wrap: wrap; align-items: center; gap: .35rem; }
        .dw-sep { display: flex; color: var(--muted); }
        .dw-sep svg { width: .9rem; height: .9rem; }
        .dw-proto { border-radius: .9rem; background: var(--card); border: 1px solid var(--line); overflow: hidden; }
        .dw-phase { display: flex; align-items: center; gap: .8rem; padding: .8rem .9rem; background: var(--pt, var(--card)); border-bottom: 1px solid var(--c); }
        .dw-pnum { flex: none; width: 2.4rem; height: 2.4rem; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: var(--c); color: var(--on-color); font-size: 1.15rem; font-weight: 800; }
        .dw-ptxt { min-width: 0; display: flex; flex-direction: column; }
        .dw-ptxt small { font-size: .75rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--c); }
        .dw-ptxt b { font-size: 1.05rem; line-height: 1.25; color: var(--text); }
        .dw-pgroup { padding: .7rem .9rem 0; }
        .dw-pgroup small { display: block; font-size: .8rem; color: var(--muted); }
        .dw-pgroup span { display: block; margin-top: .15rem; font-size: 1rem; font-weight: 600; color: var(--text); }
        .dw-pname { padding: .35rem .9rem .8rem; font-size: .85rem; color: var(--text-2); }
        .dw-empty { color: var(--text-2); font-size: .95rem; }
        @media (prefers-reduced-motion: reduce) { .pd-drawer, .pd-drawer-back { transition: none; } }

        /* ===================== DISPOSITIFS (grille) + FICHE PRODUIT ===================== */
        /* Que choisir : grille pleine largeur, 3 ou 4 colonnes selon la largeur de l'écran. */
        .pl-full { flex: 1; min-height: 0; overflow-y: auto; padding: .2rem var(--edge) 1.2rem; }
        .pl-tiles { display: grid; grid-template-columns: repeat(auto-fill, minmax(17rem, 1fr)); gap: 1rem; }
        @media (min-width: 1500px) { .pl-tiles { grid-template-columns: repeat(4, minmax(0, 1fr)); } }
        .pl-tile { display: flex; flex-direction: column; padding: 0; border: 1px solid var(--qc-border); border-radius: 1.1rem; overflow: hidden; background: var(--card); text-align: left; transition: transform .12s; cursor: pointer; }
        .pl-tile:active { transform: scale(.98); }
        /* Photo pleine largeur ou pleine hauteur, sans marge ; chevrons si plusieurs photos. */
        .pl-tile .img { position: relative; flex: none; height: 12rem; background: #fff; }
        .pl-tile .img > img { display: block; width: 100%; height: 100%; object-fit: contain; animation: fade-in .25s ease both; }
        .pl-tile .img.empty { background: var(--raised); }
        .dots { position: absolute; left: 0; right: 0; bottom: .5rem; display: flex; justify-content: center; gap: .3rem; pointer-events: none; }
        .dots i { width: .45rem; height: .45rem; border-radius: 50%; background: rgba(14, 40, 65, .25); }
        /* Points posés sur l'image du produit (fond blanc) : couleur du fond de l'écran. */
        .dots i.on { background: var(--bg); }
        .tc-nav {
            position: absolute; top: 50%; z-index: 1; display: flex; align-items: center; justify-content: center;
            width: 2.6rem; height: 2.6rem; padding: 0; border: 1px solid var(--qc-border); border-radius: 50%;
            background: rgba(255, 255, 255, .92); color: var(--on-color); box-shadow: 0 2px 6px rgba(0, 0, 0, .18); transform: translateY(-50%);
        }
        .tc-nav svg { width: 1.3rem; height: 1.3rem; }
        .tc-nav.prev { left: .45rem; } .tc-nav.next { right: .45rem; }
        .tc-nav:active { background: var(--qc-bg); }
        .tc-nav.big { width: 3.4rem; height: 3.4rem; }
        .tc-nav.big svg { width: 1.6rem; height: 1.6rem; }
        .tc-nav.big.prev { left: 1rem; } .tc-nav.big.next { right: 1rem; }
        .pl-tile .info { flex: 1; display: flex; flex-direction: column; gap: .25rem; padding: .8rem 1rem 1rem; border-top: 1px solid var(--qc-border); }
        .pl-tile .mf { font-size: .7rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--qc-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .pl-tile .nm { font-size: 1.05rem; font-weight: 700; line-height: 1.25; color: var(--qc-text); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .pl-tile .ct { margin-top: auto; padding-top: .3rem; font-size: .78rem; color: var(--qc-text2); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .pl-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .6rem; height: 100%; color: var(--qc-text2); text-align: center; }
        .pl-empty svg { width: 3rem; height: 3rem; color: var(--qc-muted); }
        .pl-empty b { font-size: 1.1rem; color: var(--qc-text); }

        .pd { flex: 1; min-width: 0; position: relative; display: flex; flex-direction: column; border-radius: 1.3rem; background: var(--card); border: 1px solid var(--qc-border); overflow: hidden; margin-bottom: .4rem; }
        .pd.pd-full { flex-direction: row; margin: 0 var(--edge) 1rem; }
        .pd-full .pd-img { width: 42%; height: auto; border-right: 1px solid var(--qc-border); }
        .pd-full .pd-img { background: #fff; }
        .pd-full .pd-main { position: relative; padding: 0; }
        .pd-full .pd-main > img { width: 100%; height: 100%; animation: fade-in .35s ease both; }
        /* Glisser à gauche / à droite : photo suivante / précédente, onglet suivant / précédent. Le défilement vertical reste au navigateur. */
        .pd-main, .pd-body { touch-action: pan-y; }
        .pd-main > img.from-right { animation: lvl-right .35s cubic-bezier(.22, .8, .24, 1) both; }
        .pd-main > img.from-left { animation: lvl-left .35s cubic-bezier(.22, .8, .24, 1) both; }
        .pd-body > .from-right { animation: lvl-right .35s cubic-bezier(.22, .8, .24, 1) both; }
        .pd-body > .from-left { animation: lvl-left .35s cubic-bezier(.22, .8, .24, 1) both; }
        .pd-full .pd-thumbs { justify-content: center; padding-bottom: 1rem; }
        .pd-full .pd-thumbs button { width: 3.6rem; height: 3.6rem; }
        .pd-side { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .pd-full .pd-title { padding-top: 1.1rem; }
        .pd-empty { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .7rem; color: var(--qc-text2); padding: 2rem; text-align: center; }
        .pd-empty svg { width: 3rem; height: 3rem; color: var(--qc-muted); }
        .pd-img { flex: none; height: 13.5rem; display: flex; flex-direction: column; background: #fff; }
        .pd-main { flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; padding: .6rem; }
        .pd-main img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .pd-thumbs { flex: none; display: flex; gap: .4rem; padding: 0 .8rem .6rem; overflow-x: auto; }
        .pd-thumbs button { flex: none; width: 2.9rem; height: 2.9rem; padding: 0; border: 2px solid transparent; border-radius: .5rem; overflow: hidden; background: #fff; }
        .pd-thumbs button.on { border-color: var(--bg); }
        .pd-thumbs img { width: 100%; height: 100%; object-fit: cover; }
        .pd-title { flex: none; padding: .8rem 1.2rem .5rem; }
        .pd-title .mf { font-size: .72rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--qc-muted); }
        .pd-title .nm { margin: .1rem 0 0; font-size: 1.25rem; line-height: 1.2; font-weight: 700; color: var(--qc-text); }
        .pd-title .sb { margin-top: .2rem; font-size: .85rem; color: var(--qc-text2); }
        .pd-tabs { flex: none; display: flex; gap: .5rem; padding: 1rem 1.2rem .9rem; border-bottom: 1px solid var(--qc-border); overflow-x: auto; }
        /* Onglets en pastilles : plein foncé pour l'onglet ouvert, fond clair pour les autres. */
        .pd-tabs button { flex: none; min-height: 2.75rem; padding: 0 1.2rem; border: 0; border-radius: 999px; background: var(--raised); color: var(--qc-text2); font-size: .92rem; font-weight: 500; transition: background-color .15s, color .15s; }
        .pd-tabs button:active { background: var(--line); }
        .pd-tabs button.on { background: var(--text); color: var(--on-color); font-weight: 600; }
        /* Jamais de défilement horizontal : le contenu se plie à la largeur (le glisser latéral sert à changer d'onglet). */
        .pd-body { flex: 1; min-height: 0; overflow-x: hidden; overflow-y: auto; padding: 1rem 1.2rem 1.4rem; }
        .pd-body .md, .pd-body .sz-table { max-width: 100%; overflow-wrap: anywhere; }
        .pd-body .md table, .pd-body .sz-table { table-layout: fixed; }
        .pd-body .md th, .pd-body .md td { overflow-wrap: anywhere; hyphens: auto; }
        .pd-body .md img, .pd-body .md video, .pd-body .md iframe { max-width: 100%; height: auto; }
        .pd-body .md pre { white-space: pre-wrap; }
        .pd-body .md .yt { min-width: 0; }
        .pd-body .md .yt img { flex: none; max-width: 40%; }

        /* Tailles : colonne « Taille » + mesures, lignes compatibles avec les mesures choisies surlignées. */
        .sz-head { display: flex; align-items: center; gap: .6rem; margin-bottom: .7rem; }
        .sz-head b { font-size: 1rem; color: var(--qc-text); }
        .sz-badge { padding: .15rem .6rem; border: 1px solid var(--qc-sel); border-radius: 999px; background: var(--qc-sel-tint); color: var(--text); font-size: .75rem; font-weight: 600; }
        .sz-table { width: 100%; border-collapse: collapse; font-size: .88rem; }
        .sz-table th { padding: .55rem .6rem; background: var(--raised); color: var(--qc-text2); font-weight: 600; text-align: left; border-bottom: 1px solid var(--qc-border); }
        .sz-table td { padding: .6rem; border-bottom: 1px solid var(--qc-border); color: var(--qc-text); }
        .sz-table tr.hit td { background: var(--qc-sel-tint); }
        .sz-table tr.hit td:first-child { color: var(--qc-sel); font-weight: 700; }
        .sz-table td.on { color: var(--qc-sel); font-weight: 700; }
        .sz-table td.none { color: var(--qc-muted); }

        /* Markdown (fiches produit, protocole, pathologie). */
        .md { font-size: .95rem; line-height: 1.55; color: var(--qc-text); }
        .md h1, .md h2, .md h3, .md h4 { margin: 1rem 0 .4rem; line-height: 1.25; }
        .md h1 { font-size: 1.35rem; } .md h2 { font-size: 1.2rem; } .md h3 { font-size: 1.05rem; } .md h4 { font-size: .98rem; }
        .md > :first-child { margin-top: 0; }
        .md p, .dialog .md p { margin: .3rem 0; font-size: inherit; line-height: inherit; color: inherit; }
        .md ul { margin: .3rem 0; padding-left: 1.3rem; }
        .md li { margin: .2rem 0; }
        .md .lnk { display: inline; padding: 0; border: 0; background: none; font: inherit; color: var(--qc-sel); text-decoration: underline; text-underline-offset: .15em; text-align: left; cursor: pointer; }
        .link-backdrop { z-index: 80; }
        .link-dlg { max-width: 34rem; }
        .link-dlg .dlg-head { display: flex; align-items: flex-start; gap: 1rem; }
        .link-dlg .dlg-head h3 { flex: 1; margin: 0; }
        .link-dlg .dlg-head h3 { overflow-wrap: anywhere; }
        .lq-body { display: flex; align-items: center; gap: 1.4rem; margin-top: 1rem; }
        .lq-qr { flex: none; width: 11rem; height: 11rem; padding: .6rem; border-radius: 1rem; background: #fff; }
        .lq-qr svg { display: block; width: 100%; height: 100%; }
        .lq-txt { min-width: 0; display: flex; flex-direction: column; gap: .3rem; }
        .lq-kind { font-size: .75rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--qc-sel); }
        .lq-txt b { font-size: 1.05rem; color: var(--text); overflow-wrap: anywhere; }
        .lq-txt p { margin: .3rem 0 0; font-size: .92rem; line-height: 1.45; color: var(--text-2); }
        .md img.media { display: block; max-width: 100%; max-height: 16rem; margin: .6rem 0; border-radius: .6rem; }
        .md table { width: 100%; margin: .6rem 0; border-collapse: collapse; font-size: .88rem; }
        .md th, .md td { padding: .45rem .55rem; border: 1px solid var(--qc-border); text-align: left; vertical-align: top; }
        .md th { background: var(--raised); }
        /* Vidéo : pas de lien sortant sur l'écran, un QR à scanner avec son téléphone. */
        .md .yt { display: flex; align-items: center; gap: 1rem; margin: .6rem 0; padding: .7rem; border-radius: .8rem; background: var(--raised); }
        .md .yt img { width: 9rem; border-radius: .5rem; }
        .md .yt .qr { width: 5.5rem; height: 5.5rem; flex: none; }
        .md .yt span { font-size: .85rem; color: var(--qc-text2); }

        /* ===================== DISPOSITIFS MÉDICAUX (catalogue) ===================== */
        /* Recherche en haut à droite, filtres à gauche, grille à droite. */
        /* Même champ de recherche au catalogue (en haut à droite) et dans la fenêtre Mots-clés. */
        .fp-search { position: relative; }
        .pro-top .fp-search { flex: 0 1 26rem; }
        .dialog .fp-search { flex: none; margin-bottom: .9rem; }
        .fp-search svg { position: absolute; left: 1rem; top: 50%; width: 1.3rem; height: 1.3rem; transform: translateY(-50%); color: var(--qc-muted); pointer-events: none; }
        .fp-search input {
            width: 100%; height: 3.25rem; padding: 0 3.3rem 0 3rem; border: 1px solid var(--qc-border); border-radius: 999px;
            background: var(--card); color: var(--qc-text); font-size: 1.05rem; outline: none;
        }
        .fp-search input:focus { border-color: var(--accent); }
        .fp-search input::-webkit-search-cancel-button { display: none; }
        .fp-search .clear { position: absolute; right: .3rem; top: 50%; transform: translateY(-50%); width: 2.6rem; height: 2.6rem; border: 0; border-radius: 50%; background: var(--qc-bg); color: var(--qc-text2); font-size: 1.3rem; }
        /* Critères, dispositifs et catalogue : bandeau ombré, pas de pied de page (l'écran entier sert au contenu). */
        #view-qc .pro-top, #view-qc-products .pro-top, #view-find .pro-top { position: relative; z-index: 1; box-shadow: 0 8px 16px -10px rgba(0, 0, 0, .55); }
        body[data-view="qc"] #app-foot, body[data-view="qc-products"] #app-foot, body[data-view="find"] #app-foot,
        body[data-view="qc-home"] #app-foot, body[data-view="qc-anat"] #app-foot { display: none; }
        #view-qc-home.pro-page, #view-qc-anat.pro-page { padding-bottom: 0; }
        #view-qc.pro-page, #view-qc-products.pro-page, #view-find.pro-page { padding-bottom: 0; }
        #view-qc .qc-body { padding-top: 1rem; padding-bottom: .9rem; }
        #view-qc-products .pl-full { padding-top: 1.2rem; }
        .fp-body { flex: 1; min-height: 0; display: flex; padding-left: var(--edge); }
        .fp-body .pl-full { flex: 1; min-width: 0; padding-top: 1.2rem; padding-left: 1.25rem; }
        .fp-side { flex: none; width: 16rem; overflow-y: auto; padding: 1.2rem .6rem 1.2rem 0; border-right: 1px solid var(--qc-border); }
        .fp-group { margin-bottom: 1.4rem; }
        .fp-fold { display: flex; align-items: center; gap: .5rem; width: 100%; min-height: 2.8rem; margin-bottom: .1rem; padding: 0 .4rem 0 0; border: 0; border-radius: .6rem; background: none; text-align: left; }
        .fp-fold:active { background: var(--raised); }
        .fp-fold h3 { flex: 1; margin: 0 !important; }
        .fp-fold .cnt { min-width: 1.4rem; height: 1.4rem; padding: 0 .4rem; border-radius: 999px; background: var(--text); color: var(--on-color); font-size: .75rem; font-weight: 700; display: flex; align-items: center; justify-content: center; }
        .fp-fold svg { width: 1.1rem !important; height: 1.1rem !important; transform: rotate(90deg); transition: transform .2s; }
        .fp-group.fold.open .fp-fold svg { transform: rotate(-90deg); }
        .fp-group.fold.open .fp-list { animation: fade-in .2s ease both; }
        .fp-group h3 { margin: 0 0 .4rem; font-size: .8rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--qc-text2); }
        .fp-check { display: flex; align-items: center; gap: .7rem; width: 100%; min-height: 2.8rem; padding: .3rem .4rem; border: 0; border-radius: .6rem; background: none; text-align: left; color: var(--qc-text); font-size: .95rem; }
        .fp-check:active { background: var(--raised); }
        .fp-check i { flex: none; width: 1.35rem; height: 1.35rem; border: 2px solid #4F6E90; border-radius: .35rem; display: flex; align-items: center; justify-content: center; color: var(--on-color); background: transparent; }
        .fp-check i svg { width: .95rem; height: .95rem; opacity: 0; }
        .fp-check.on i { border-color: var(--qc-fab); background: var(--qc-fab); }
        .fp-check.on i svg { opacity: 1; }
        .fp-check .lbl { flex: 1; min-width: 0; line-height: 1.25; }
        .fp-check.on .lbl { font-weight: 600; }
        .fp-check .n { flex: none; font-size: .8rem; color: var(--qc-muted); }
        .fp-check:disabled { color: var(--qc-muted); }
        .fp-check:disabled i { border-color: var(--line); }
        .fp-reset { margin: 0 0 1rem; padding: .5rem .2rem; border: 0; background: none; color: var(--danger); font-size: .9rem; font-weight: 600; }

        /* ===================== FENÊTRES PRO ===================== */
        .dialog.wide { max-width: 44rem; max-height: 82vh; display: flex; flex-direction: column; text-align: left; }
        .dialog.wide .dlg-head { display: flex; align-items: flex-start; gap: 1rem; margin-bottom: .8rem; }
        .dialog.wide .dlg-head h3 { flex: 1; margin: 0; }
        .dialog.wide .dlg-head small { display: block; margin-top: .2rem; font-size: .85rem; color: var(--qc-text2); font-weight: 400; }
        .dlg-x { flex: none; display: flex; align-items: center; justify-content: center; width: 3rem; height: 3rem; border: 0; border-radius: 50%; background: var(--line); color: var(--text); }
        .dlg-x svg { width: 1.3rem; height: 1.3rem; }
        .dlg-x:active { background: #36587C; }

        /* Recherche par mots-clés : fenêtre en haut de l'écran (le clavier occupe le bas), qui descend en s'ouvrant. */
        /* Illustrations 2.5D de l'accueil Pro. */
        .pro-card .art-media svg.ph { width: 90%; height: 90%; overflow: visible; }
        .ph-tick { stroke-dasharray: 12; stroke-dashoffset: 12; animation: ph-tick 4.5s ease-out infinite; }
        @keyframes ph-tick { 0%, 8% { stroke-dashoffset: 12; } 18%, 80% { stroke-dashoffset: 0; } 90%, 100% { stroke-dashoffset: 12; } }
        .ph-ball { animation: ph-ball 3.2s ease-in-out infinite; }
        @keyframes ph-ball { 50% { transform: translateY(-5px); } }
        .ph-board { animation: ph-board 4.5s ease-in-out infinite; }
        @keyframes ph-board { 50% { transform: translateY(-4px); } }
        .ph-shadow { transform-box: fill-box; transform-origin: center; animation: ph-shadow 4.5s ease-in-out infinite; }
        @keyframes ph-shadow { 50% { transform: scale(.88); opacity: .7; } }
        .ph-lens { animation: ph-lens 5s ease-in-out infinite; }
        @keyframes ph-lens { 0%, 100% { transform: translate(-34px, 8px); } 45%, 55% { transform: translate(26px, -4px); } }
        @media (prefers-reduced-motion: reduce) { .ph * { animation: none !important; } .ph-tick { stroke-dashoffset: 0; } }
        .backdrop.top { align-items: flex-start; padding-top: calc(4vh + var(--sat)); }
        .backdrop.top:not([hidden]) { animation: fade-in .22s ease both; }
        .dialog.drop { max-height: calc(var(--vvh, 100vh) - 4vh - var(--sat) - 1.5rem); }
        .backdrop.top:not([hidden]) .dialog.drop { animation: dlg-drop .38s cubic-bezier(.22, .8, .24, 1) both; }
        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
        @keyframes dlg-drop { from { opacity: 0; transform: translateY(-1.5rem) scale(.97); } to { opacity: 1; transform: none; } }
        .dlg-scroll { flex: 1; min-height: 0; overflow-y: auto; }
        .srch-row { display: flex; align-items: center; gap: .8rem; width: 100%; min-height: 3.6rem; padding: .6rem .3rem; border: 0; border-bottom: 1px solid var(--qc-border); background: none; text-align: left; }
        .srch-row b { display: block; font-size: 1.05rem; color: var(--qc-text); font-weight: 600; }
        /* Passage trouvé : surlignage discret (jaune à 26 %), le texte garde sa couleur. */
        .srch-row b mark { background: rgba(250, 203, 47, .26); color: inherit; border-radius: .2rem; padding: 0 .08em; box-shadow: inset 0 -2px 0 rgba(250, 203, 47, .55); }
        /* Chemin complet jusqu'à l'option, chaque étape dans la teinte de sa section (Zone, Type de pathologie, Patient). */
        .srch-path { display: flex; flex-wrap: wrap; align-items: center; gap: .3rem; margin-top: .4rem; }
        .srch-path .crumb { padding: .15rem .55rem; border: 1px solid var(--strong, var(--line)); border-radius: 999px; background: var(--soft, var(--raised)); color: var(--txt, var(--text)); font-size: .8rem; font-weight: 500; }
        .srch-path .sep { color: var(--qc-muted); font-size: .8rem; }
        .srch-row .grow { flex: 1; min-width: 0; }
        .srch-empty { padding: 2rem 1rem; text-align: center; color: var(--qc-text2); font-size: .95rem; }
        /* Priorité fabricants : deux colonnes ; à droite, lignes numérotées qu'on déplace par appui long. */
        .dialog.labs { max-width: 58rem; }
        .dialog.labs .dlg-actions { justify-content: flex-end; }
        .dialog.labs .dlg-actions .btn { flex: none; min-width: 11rem; }
        .btn-dark { background: var(--text); color: var(--on-color); }
        .btn-dark:active { background: var(--text-2); }
        .lab-cols { flex: 1; min-height: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; }
        .lab-col { min-height: 0; display: flex; flex-direction: column; border: 1px solid var(--qc-border); border-radius: 1rem; background: var(--bg); }
        .lab-col.prio { background: var(--card); }
        .lab-col-head { display: flex; align-items: baseline; gap: .5rem; padding: .9rem 1rem .5rem; }
        .lab-col-head b { font-size: 1rem; color: var(--qc-text); }
        .lab-col-head span { font-size: .85rem; color: var(--qc-muted); }
        .lab-clear { margin-left: auto; padding: .2rem 0; border: 0; background: none; color: var(--danger); font-size: .85rem; font-weight: 600; }
        .dialog .lab-tip { margin: 0; padding: 0 1rem .5rem; font-size: .8rem; line-height: 1.4; color: var(--qc-text2); }
        .lab-col-body { position: relative; flex: 1; min-height: 14rem; max-height: 52vh; overflow-y: auto; padding: .2rem .7rem .9rem; }
        .lab-pills { display: flex; flex-wrap: wrap; gap: .5rem; }
        .lab-pill { display: inline-flex; align-items: center; gap: .35rem; min-height: 2.9rem; padding: 0 1rem 0 .7rem; border: 1px solid var(--qc-border); border-radius: 999px; background: var(--card); color: var(--qc-text); font-size: .95rem; font-weight: 500; }
        .lab-pill svg { width: 1rem; height: 1rem; color: var(--qc-text2); }
        .lab-pill:active { background: var(--qc-bg); }
        .lab-empty { display: flex; align-items: center; justify-content: center; height: 100%; min-height: 12rem; padding: 1rem; text-align: center; font-size: .9rem; color: var(--qc-muted); border: 2px dashed var(--qc-border); border-radius: .8rem; }
        .lab-item {
            display: flex; align-items: center; gap: .75rem; min-height: 3.5rem; margin-bottom: .5rem; padding: .3rem .4rem .3rem .7rem;
            border: 1px solid var(--qc-border); border-radius: .8rem; background: var(--raised); color: var(--qc-text); font-size: 1rem;
            transition: box-shadow .15s, background-color .15s; touch-action: pan-y;
        }
        .lab-item.in { animation: lab-drop .32s cubic-bezier(.22, .8, .24, 1) both; }
        @keyframes lab-drop { from { opacity: 0; transform: translateY(-.6rem) scale(.97); } to { opacity: 1; transform: none; } }
        .lab-item .grip { flex: none; display: flex; color: var(--qc-muted); touch-action: none; }
        .lab-item .grip svg { width: 1.3rem; height: 1.3rem; }
        .lab-item .rank { flex: none; width: 1.8rem; height: 1.8rem; border-radius: 50%; background: var(--text); color: var(--on-color); font-size: .85rem; font-weight: 700; display: flex; align-items: center; justify-content: center; }
        .lab-item .nm { flex: 1; min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .lab-item .rm { flex: none; width: 2.6rem; height: 2.6rem; padding: 0; border: 0; border-radius: 50%; background: none; color: var(--danger); display: flex; align-items: center; justify-content: center; }
        .lab-item .rm svg { width: 1.2rem; height: 1.2rem; }
        .lab-item.holding { background: var(--line); }
        .lab-item.dragging { position: relative; z-index: 2; background: var(--line); box-shadow: 0 10px 24px rgba(0, 0, 0, .45); transition: none; }
        .dlg-actions { display: flex; gap: .75rem; margin-top: 1rem; }
        .dlg-actions .btn { flex: 1; }
        
        /* ===================== SQUELETTES DE CHARGEMENT ===================== */
        .sk { display: block; border-radius: .5rem; background: linear-gradient(90deg, #1A3757 25%, #24456A 45%, #1A3757 65%); background-size: 300% 100%; animation: sk-shine 1.3s ease-in-out infinite; }
        @keyframes sk-shine { from { background-position: 100% 0; } to { background-position: 0 0; } }
        .sk-line { height: .8rem; margin-top: .55rem; }
        .sk-rail { display: flex; align-items: center; gap: .8rem; min-height: 4.2rem; padding: .6rem .9rem; }
        .sk-rail .sk-dot { flex: none; width: 1.4rem; height: 1.4rem; border-radius: 50%; }
        .sk-rail .grow { flex: 1; }
        .sk-pills { display: flex; flex-wrap: wrap; gap: .55rem; margin-top: .8rem; }
        .sk-pill { height: 3rem; border-radius: 999px; }
        .pl-tile.sk-tile { pointer-events: none; box-shadow: none; }
        .pl-tile .img.sk { border-radius: 0; padding: 0; background: linear-gradient(90deg, #1A3757 25%, #24456A 45%, #1A3757 65%); background-size: 300% 100%; }
        .pd-body .sk-line:first-child { margin-top: 0; }

        @media (prefers-reduced-motion: reduce) {
            .sk { animation: none; }
            #view-private .pro-top, .pro-tile .pro-card, .pro-tile h2, .pro-tile p, .qc-memo, .qc-memo-clip, .qc-memo-pic, .memo-paper, .memo-photo, .memo-scroll .md, .dialog.drop, .backdrop.top { transition-duration: .01s !important; transition-delay: 0s !important; animation: none !important; }
            .view.pro-page.enter { animation: none; }
        }


        /* ===================== QUESTIONNAIRE DE DÉPISTAGE (Recommandations) ===================== */
        .dialog.rq { --rq: #F2853A; position: relative; max-width: 48rem; min-height: 32rem; max-height: calc(100vh - 3rem); display: flex; flex-direction: column; padding: 0; overflow: hidden;
            border-top: .4rem solid var(--rq); }
        .rq-x { position: absolute; top: 1.4rem; right: 1.4rem; width: 2.6rem; height: 2.6rem; display: grid; place-items: center; border: 0; border-radius: 50%; background: var(--card); color: var(--text-2); }
        .rq-x svg { width: 1.1rem; height: 1.1rem; }
        /* En-tête : pastille à la couleur de la catégorie, puis « Questionnaire d'évaluation » et le titre. */
        .rq-head { display: flex; align-items: center; gap: 1.1rem; padding: 2rem 5rem 1.6rem 2.6rem; border-bottom: 1px solid var(--line);
            background: linear-gradient(color-mix(in srgb, var(--rq) 12%, transparent), transparent); }
        .rq-icon { flex: none; width: 3.6rem; height: 3.6rem; border-radius: 50%; display: grid; place-items: center; background: var(--rq); color: #FFFFFF; }
        .rq-icon svg { width: 1.9rem; height: 1.9rem; }
        .rq-title { margin: 0; font-size: 1.5rem; line-height: 1.2; font-weight: 500; color: var(--text); }
        .rq-kicker { margin-top: .25rem; font-size: .95rem; font-weight: 600; color: var(--rq); }
        .rq-body { flex: 1; min-height: 0; display: flex; flex-direction: column; padding: 1.8rem 2.6rem 2rem; animation: rq-in .35s ease both; }
        @keyframes rq-in { from { opacity: 0; transform: translateX(1.2rem); } }
        .rq-body.back { animation-name: rq-in-back; }
        @keyframes rq-in-back { from { opacity: 0; transform: translateX(-1.2rem); } }
        .rq-intro { flex: 1; display: flex; align-items: center; justify-content: center; padding: 1rem 1.5rem; text-align: center; }
        .rq-intro p { margin: 0; max-width: 30rem; font-size: 1.35rem; line-height: 1.45; color: var(--text-2); }
        .rq-intro b { color: var(--text); font-weight: 700; }
        /* Bouton (i) en bas à gauche : le détail du questionnaire en bulle. */
        .rq-introfoot { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .rq-introfoot .rq-actions { margin-top: 0; }
        .rq-info { position: relative; }
        .rq-info > button { width: 2.6rem; height: 2.6rem; border-radius: 50%; border: 2px solid var(--line); background: transparent; color: var(--text-2); font: italic 700 1.15rem/1 Georgia, serif; }
        .rq-info.open > button { border-color: var(--rq); color: var(--rq); }
        .rq-tip { position: absolute; left: 0; bottom: calc(100% + .7rem); width: 25rem; padding: 1rem 1.2rem; border-radius: 1rem; background: var(--bg); border: 1px solid var(--line);
            box-shadow: 0 1rem 2.5rem rgba(0, 0, 0, .45); font-size: .95rem; line-height: 1.45; color: var(--text-2); opacity: 0; transform: translateY(.4rem); pointer-events: none; transition: opacity .2s ease, transform .2s ease; }
        .rq-tip p { margin: 0 0 .5rem; } .rq-tip p:last-child { margin: 0; }
        .rq-tip b { color: var(--text); }
        .rq-tip::after { content: ''; position: absolute; left: 1rem; top: 100%; border: .45rem solid transparent; border-top-color: var(--bg); }
        .rq-info.open .rq-tip { opacity: 1; transform: none; pointer-events: auto; }
        /* Progression : 7 traits, verts quand la réponse est OUI. */
        .rq-prog { display: flex; gap: .35rem; margin-bottom: 1.3rem; }
        .rq-prog i { flex: 1; height: .35rem; border-radius: 1rem; background: var(--line); transition: background .3s ease; }
        .rq-prog i.ok { background: #5CCB95; }
        .rq-prog i.cur { background: var(--rq); }
        .rq-group { font-size: .8rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--rq); }
        .rq-q { margin: .5rem 0 0; white-space: pre-line; font-size: 1.6rem; line-height: 1.25; font-weight: 700; color: var(--text); }
        .rq-hint { margin: 0; font-size: 1rem; color: var(--text-2); }
        .rq-choices { display: flex; flex-direction: column; gap: .7rem; margin-top: 1.5rem; }
        .rq-choice { min-height: 3.8rem; padding: .7rem 1.3rem; border-radius: 1rem; border: 2px solid var(--line); background: var(--card); color: var(--text);
            font-size: 1.1rem; font-weight: 600; text-align: left; animation: rq-in .35s ease both; animation-delay: calc(var(--k, 0) * 50ms); }
        .rq-choice:active, .rq-choice.picked { border-color: var(--rq); background: color-mix(in srgb, var(--rq) 16%, var(--card)); }
        .rq-choice:active { transform: scale(.99); }
        .rq-foot { display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-top: auto; padding-top: 1.2rem; }
        .rq-link { padding: .5rem 0; border: 0; background: none; color: var(--text-2); font-size: .95rem; font-weight: 500; }
        .rq-link:disabled { visibility: hidden; }
        .rq-note { font-size: .85rem; color: var(--muted); }
        /* Résultats : alerte (rouge) ou entorse bénigne probable (vert). */
        .rq-res { display: flex; gap: 1rem; align-items: flex-start; padding: 1.1rem 1.2rem; border-radius: 1.2rem; }
        .rq-res svg { flex: none; width: 2.6rem; height: 2.6rem; }
        .rq-res h4 { margin: 0 0 .35rem; font-size: 1.3rem; font-weight: 700; }
        .rq-res p { margin: 0; font-size: 1rem; line-height: 1.45; }
        .rq-res.alert { background: rgba(255, 107, 107, .14); border: 2px solid #FF6B6B; color: #FFD6D6; animation: rq-alert .6s ease; }
        .rq-res.alert h4, .rq-res.alert svg { color: #FF8A8A; }
        @keyframes rq-alert { 0%, 100% { transform: none; } 20% { transform: translateX(-.4rem); } 40% { transform: translateX(.4rem); } 60% { transform: translateX(-.25rem); } 80% { transform: translateX(.2rem); } }
        .rq-res.ok { background: rgba(92, 203, 149, .14); border: 2px solid #5CCB95; color: #D4F5E5; }
        .rq-res.ok h4, .rq-res.ok svg { color: #7FE0B0; }
        .rq-why { margin: 1rem 0 0; padding: .9rem 1.1rem; border-radius: 1rem; background: var(--card); font-size: .95rem; line-height: 1.45; color: var(--text-2); }
        .rq-why b { display: block; margin-bottom: .2rem; color: var(--text); }
        .rq-scroll { flex: 1; min-height: 0; overflow-y: auto; margin-top: 1rem; padding-right: .3rem; }
        .rq-scroll h5 { margin: 1rem 0 .4rem; font-size: .85rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: var(--rq); }
        .rq-scroll ul { margin: 0; padding-left: 1.2rem; }
        .rq-scroll li { margin: .3rem 0; font-size: .95rem; line-height: 1.45; color: var(--text-2); }
        .rq-scroll li b { color: var(--text); }
        .rq-warn { display: flex; gap: .9rem; align-items: flex-start; margin-top: 1.1rem; padding: 1rem 1.2rem; border-radius: 1rem; background: var(--card); }
        .rq-warn svg { flex: none; width: 1.6rem; height: 1.6rem; color: var(--rq); margin-top: .1rem; }
        .rq-warn b { display: block; margin-bottom: .2rem; font-size: .8rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--rq); }
        .rq-warn span { font-size: 1rem; line-height: 1.45; color: var(--text); }
        .rq-actions { display: flex; justify-content: flex-end; gap: .8rem; margin-top: 1.2rem; }
        .rq-actions .btn { min-width: 10rem; }
        /* Bouton principal à la couleur de la catégorie (pas d'aplat blanc). */
        .rq .btn-rq { background: var(--rq); color: var(--rq-ink, #0E2841); }
        .rq .btn-rq:active { filter: brightness(.92); }
        /* Pastille de sous-catégorie avec questionnaire : un petit bouclier à la place du point. */
        .pw-sub i.rq-mark { width: 1rem; height: 1rem; background: none; color: var(--c); }
        .pw-sub i.rq-mark svg { width: 100%; height: 100%; display: block; }

        /* Confirmation de fermeture, par-dessus le questionnaire. */
        .rq-confirm { position: absolute; inset: 0; z-index: 5; display: grid; place-items: center; padding: 1.5rem; background: rgba(4, 14, 26, .72); animation: rq-fade .2s ease both; }
        .rq-confirm[hidden] { display: none; }
        @keyframes rq-fade { from { opacity: 0; } }
        .rq-confirm-box { width: 100%; max-width: 41rem; padding: 1.8rem 2rem; border-radius: 1.3rem; background: var(--raised); border: 1px solid var(--line); animation: rq-in .3s ease both; }
        .rq-confirm-box h4 { margin: 0 0 .4rem; font-size: 1.3rem; font-weight: 600; color: var(--text); }
        .rq-confirm-box p { margin: 0 0 1.4rem; font-size: 1rem; color: var(--text-2); }
        .rq-opts { display: flex; flex-direction: column; gap: .6rem; }
        .rq-opt { display: flex; align-items: center; gap: 1rem; width: 100%; padding: .85rem 1.1rem; border-radius: 1rem; border: 2px solid var(--line); background: var(--card); color: var(--text); text-align: left; }
        .rq-opt:active { transform: scale(.99); }
        .rq-opt-ic { flex: none; width: 2.4rem; height: 2.4rem; border-radius: 50%; display: grid; place-items: center; background: var(--raised); color: var(--text-2); }
        .rq-opt-ic svg { width: 1.2rem; height: 1.2rem; }
        .rq-opt b { display: block; font-size: 1.05rem; font-weight: 600; }
        .rq-opt small { display: block; margin-top: .15rem; font-size: .85rem; color: var(--text-2); }
        /* Poursuivre : couleur de la catégorie ; Quitter : rouge discret. */
        .rq-opt.go { border-color: var(--rq); background: color-mix(in srgb, var(--rq) 14%, var(--card)); }
        .rq-opt.go .rq-opt-ic { background: var(--rq); color: var(--rq-ink, #0E2841); }
        .rq-opt.quit .rq-opt-ic { background: rgba(255, 107, 107, .16); color: #FF8A8A; }
        .rq-opt.quit b { color: #FFB0B0; }
