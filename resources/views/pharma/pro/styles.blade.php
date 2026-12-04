        /* ===================== MODE PRO ===================== */
        /* Couleurs reprises de Que choisir (app OrthoMaster, lib/Theme.ts). */
        :root {
            --qc-bg: #FAF7F2; --qc-card: #FFFFFF; --qc-text: #2D3142; --qc-text2: #6B7280; --qc-muted: #9CA3AF;
            --qc-border: #EDE9E1; --qc-shadow: rgba(45, 49, 66, .08); --qc-fab: #2D3142;
        }
        .view.pro-page { flex-direction: column; background: var(--qc-bg); color: var(--qc-text); }
        .view.pro-page.enter { animation: view-in .45s ease both; }

        /* --- Bandeau commun des écrans Pro --- */
        .pro-top { flex: none; display: flex; align-items: center; gap: 1.25rem; padding: 1.3rem var(--edge) .9rem; }
        .pro-top .grow { flex: 1; min-width: 0; }
        .pro-badge { display: inline-flex; align-items: center; padding: .3rem .8rem; border-radius: 999px; background: var(--navy); color: #fff; font-size: .8rem; font-weight: 600; letter-spacing: .03em; }
        .pro-eyebrow { font-size: .8rem; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; color: var(--qc-muted); }
        .pro-title { margin: 0; font-size: 1.6rem; line-height: 1.2; font-weight: 700; color: var(--qc-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .pro-back {
            flex: none; display: inline-flex; align-items: center; justify-content: center; width: 3.25rem; height: 3.25rem;
            border: 1px solid var(--qc-border); border-radius: 50%; background: #fff; color: var(--qc-text);
        }
        .pro-back svg { width: 1.4rem; height: 1.4rem; }
        .pro-actions { display: flex; align-items: center; gap: .35rem; padding: .3rem; border-radius: 1rem; background: #fff; border: 1px solid var(--qc-border); }
        .pro-act {
            display: inline-flex; flex-direction: column; align-items: center; justify-content: center; gap: .15rem;
            min-width: 5rem; min-height: 3.4rem; padding: .3rem .7rem; border: 0; border-radius: .75rem; background: none;
            color: var(--qc-text); font-size: .75rem; font-weight: 500;
        }
        .pro-act svg { width: 1.3rem; height: 1.3rem; }
        .pro-act:active { background: var(--qc-bg); }
        .pro-act:disabled { color: var(--qc-muted); }
        .pro-act.on { color: #1F8A5B; }
        .pro-quit { min-height: 3.25rem; padding: 0 1.25rem; border-radius: .9rem; border: 1px solid var(--qc-border); background: #fff; color: var(--qc-text); font-size: .95rem; font-weight: 600; }
        .pro-quit:active { background: var(--qc-bg); }

        /* ===================== ACCUEIL PRO ===================== */
        .pro-home { flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; gap: 2.5rem; padding: 0 var(--edge) 1rem; }
        .pro-tile { display: flex; flex-direction: column; align-items: center; width: 31rem; }
        .pro-card {
            position: relative; width: 100%; height: 21rem; padding: 0; border: 0; border-radius: 2rem; overflow: hidden;
            background: var(--pl); box-shadow: 0 1.5rem 3rem rgba(20, 34, 74, .12);
            transition: transform .15s ease;
        }
        .pro-card:active { transform: scale(.98); }
        .pro-card .art-media { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: var(--pl); }
        .pro-card svg { width: 88%; height: 88%; }
        #sy-zoom .art-media { display: flex; align-items: center; justify-content: center; background: var(--pl, transparent); }
        #sy-zoom .art-media > svg { width: 88%; height: 88%; }
        .pro-tile h2 { margin: 1.3rem 0 0; font-size: 1.9rem; line-height: 1.2; font-weight: 700; color: var(--navy); text-align: center; }
        .pro-tile p { margin: .35rem 0 0; font-size: .95rem; color: var(--muted); text-align: center; max-width: 26rem; }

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

        /* ===================== QUE CHOISIR : CRITÈRES ===================== */
        .qc-body { flex: 1; min-height: 0; display: flex; gap: 1.5rem; padding: 0 var(--edge); }
        .qc-rail { flex: none; width: 17rem; display: flex; flex-direction: column; gap: .4rem; padding-top: .3rem; }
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
        .qc-rail-item .badge { flex: none; min-width: 1.6rem; height: 1.6rem; padding: 0 .45rem; border-radius: 999px; background: var(--strong); color: #fff; font-size: .8rem; font-weight: 700; display: flex; align-items: center; justify-content: center; }

        .qc-col { flex: 1; min-width: 0; display: flex; flex-direction: column; }
        .qc-scroll { flex: 1; min-height: 0; overflow-y: auto; padding: .3rem .4rem 1rem 0; -webkit-overflow-scrolling: touch; }
        .qc-section { margin-bottom: 1.6rem; }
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
            min-height: 3rem; padding: .55rem 1.1rem; border: 1px solid transparent; border-radius: 999px;
            background: var(--soft); color: var(--txt); font-size: .95rem; font-weight: 500; text-align: left;
            transition: background-color .16s, border-color .16s, transform .12s;
        }
        .qc-pill:active { transform: scale(.96); }
        .qc-pill.on { background: var(--strong); border-color: var(--strong); color: #fff; font-weight: 700; }

        .qc-locked { display: block; width: 100%; margin-bottom: .9rem; padding: 1rem 1.2rem; border: 1px dashed var(--qc-border); border-radius: 1.1rem; background: rgba(255, 255, 255, .55); text-align: left; }
        .qc-locked .t { display: flex; align-items: center; gap: .5rem; font-size: 1rem; font-weight: 600; color: var(--qc-muted); }
        .qc-locked .t svg { width: 1rem; height: 1rem; }
        .qc-hint { display: inline-flex; align-items: center; gap: .5rem; margin-top: .6rem; padding: .45rem .9rem; border: 1.5px solid var(--strong, var(--qc-border)); border-radius: 999px; color: var(--qc-text); font-size: .9rem; font-weight: 500; }
        .qc-hint svg { width: 1.2rem; height: 1.2rem; color: var(--strong); }

        /* Fiche pathologie : feuille posée sous les choix, ouverte en grand au toucher. */
        .qc-memo { display: block; width: 100%; margin-top: 1rem; padding: 1rem 1.1rem; border: 0; border-radius: .9rem; background: #FFFDF6; text-align: left; box-shadow: 0 2px 10px var(--qc-shadow); border-left: 4px solid #E0C46E; animation: memo-in .5s cubic-bezier(.22, .8, .24, 1) both; }
        @keyframes memo-in { from { opacity: 0; transform: translateY(.5rem) rotate(-.6deg); } to { opacity: 1; transform: none; } }
        .qc-memo b { display: block; font-size: .95rem; color: var(--qc-text); margin-bottom: .3rem; }
        .qc-memo p { margin: 0; font-size: .88rem; line-height: 1.45; color: var(--qc-text2); display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .qc-memo span { display: inline-block; margin-top: .5rem; font-size: .85rem; font-weight: 600; color: #7A5C12; }

        .qc-foot { flex: none; padding: .8rem .4rem .6rem 0; }
        .qc-cta {
            display: flex; align-items: center; justify-content: center; gap: .6rem; width: 100%; min-height: 3.75rem;
            border: 0; border-radius: 1.1rem; background: var(--qc-fab); color: #fff; font-size: 1.1rem; font-weight: 600;
        }
        .qc-cta svg { width: 1.3rem; height: 1.3rem; }
        .qc-cta:disabled { background: #E5E2DB; color: var(--qc-muted); }
        .qc-cta:not(:disabled):active { transform: scale(.99); }

        /* ===================== PROTOCOLE ===================== */
        .qp-body { flex: 1; min-height: 0; overflow-x: auto; overflow-y: hidden; padding: .3rem var(--edge) 1rem; }
        .qp-grid { display: flex; align-items: flex-start; gap: 1rem; height: 100%; }
        .qp-phase { flex: 0 0 auto; min-width: 15rem; max-width: 30rem; max-height: 100%; display: flex; flex-direction: column; border-radius: 1.1rem; overflow: hidden; background: #fff; border: 1px solid var(--qc-border); box-shadow: 0 2px 8px var(--qc-shadow); }
        .qp-phase-head { padding: .9rem 1rem; color: #fff; font-size: 1rem; font-weight: 700; line-height: 1.25; }
        .qp-groups { flex: 1; overflow-y: auto; display: flex; flex-wrap: wrap; align-content: flex-start; gap: 1rem .6rem; padding: 1rem; }
        .qp-group { width: 7.2rem; display: flex; flex-direction: column; align-items: center; gap: .45rem; padding: 0; border: 0; background: none; text-align: center; }
        .qp-circle { position: relative; width: 5.5rem; height: 5.5rem; border-radius: 50%; border: 2px solid #DBEAFE; background: #EFF6FF; display: flex; align-items: center; justify-content: center; overflow: hidden; color: #3B82F6; }
        .qp-circle img { width: 100%; height: 100%; object-fit: cover; }
        .qp-circle svg { width: 2.2rem; height: 2.2rem; }
        .qp-group.info .qp-circle { border-color: #FDE68A; background: #FEF3C7; color: #92400E; }
        .qp-group:disabled .qp-circle { border-color: #E2E8F0; background: #F1F5F9; color: #94A3B8; }
        .qp-group:disabled img { opacity: .45; }
        .qp-label { font-size: .85rem; line-height: 1.25; color: var(--qc-text); }
        .qp-group:disabled .qp-label { color: var(--qc-muted); }
        .qp-view { padding: .3rem .7rem; border-radius: 999px; background: var(--qc-fab); color: #fff; font-size: .72rem; font-weight: 600; }
        .qp-group:disabled .qp-view { background: #E5E2DB; color: var(--qc-muted); }
        .qp-group.info .qp-view { background: #FDE68A; color: #92400E; }

        /* ===================== LISTE + FICHE PRODUIT ===================== */
        .pl-split { flex: 1; min-height: 0; display: flex; gap: 1.25rem; padding: 0 var(--edge) .2rem; }
        .pl-list { flex: 1.15; min-width: 0; display: flex; flex-direction: column; }
        .pl-scroll { flex: 1; min-height: 0; overflow-y: auto; padding: .2rem .3rem 1rem 0; }
        .pl-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; }
        .pl-card { display: flex; height: 6.5rem; padding: 0; border: 1px solid var(--qc-border); border-radius: .9rem; overflow: hidden; background: #fff; text-align: left; box-shadow: 0 2px 8px var(--qc-shadow); transition: border-color .15s, box-shadow .15s; }
        .pl-card.on { border-color: var(--qc-fab); box-shadow: 0 0 0 2px var(--qc-fab); }
        .pl-card .img { flex: none; width: 6.5rem; height: 100%; background: #F3F0EA center / cover no-repeat; }
        .pl-card .info { flex: 1; min-width: 0; padding: .65rem .8rem; display: flex; flex-direction: column; justify-content: space-between; }
        .pl-card .mf { font-size: .7rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--qc-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .pl-card .nm { font-size: .98rem; font-weight: 700; line-height: 1.2; color: var(--qc-text); display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .pl-card .ct { font-size: .75rem; color: var(--qc-text2); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .pl-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .6rem; height: 100%; color: var(--qc-text2); text-align: center; }
        .pl-empty svg { width: 3rem; height: 3rem; color: var(--qc-muted); }
        .pl-empty b { font-size: 1.1rem; color: var(--qc-text); }
        .pl-back { flex: none; display: flex; align-items: center; justify-content: center; gap: .5rem; min-height: 3.4rem; margin: .5rem .3rem .4rem 0; border: 0; border-radius: 1rem; background: var(--qc-fab); color: #fff; font-size: 1rem; font-weight: 600; }
        .pl-back svg { width: 1.2rem; height: 1.2rem; }
        .pl-count { margin: 0 0 .6rem; font-size: .85rem; color: var(--qc-text2); }

        .pd { flex: 1; min-width: 0; position: relative; display: flex; flex-direction: column; border-radius: 1.3rem; background: #fff; border: 1px solid var(--qc-border); box-shadow: 0 4px 16px var(--qc-shadow); overflow: hidden; margin-bottom: .4rem; }
        .pd-empty { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: .7rem; color: var(--qc-text2); padding: 2rem; text-align: center; }
        .pd-empty svg { width: 3rem; height: 3rem; color: var(--qc-muted); }
        .pd-img { flex: none; height: 13.5rem; display: flex; flex-direction: column; background: #F7F5F0; }
        .pd-main { flex: 1; min-height: 0; display: flex; align-items: center; justify-content: center; padding: .6rem; }
        .pd-main img { max-width: 100%; max-height: 100%; object-fit: contain; }
        .pd-thumbs { flex: none; display: flex; gap: .4rem; padding: 0 .8rem .6rem; overflow-x: auto; }
        .pd-thumbs button { flex: none; width: 2.9rem; height: 2.9rem; padding: 0; border: 2px solid transparent; border-radius: .5rem; overflow: hidden; background: #fff; }
        .pd-thumbs button.on { border-color: var(--qc-fab); }
        .pd-thumbs img { width: 100%; height: 100%; object-fit: cover; }
        .pd-title { flex: none; padding: .8rem 1.2rem .5rem; }
        .pd-title .mf { font-size: .72rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--qc-muted); }
        .pd-title .nm { margin: .1rem 0 0; font-size: 1.25rem; line-height: 1.2; font-weight: 700; color: var(--qc-text); }
        .pd-title .sb { margin-top: .2rem; font-size: .85rem; color: var(--qc-text2); }
        .pd-tabs { flex: none; display: flex; gap: .3rem; padding: 0 1rem; border-bottom: 1px solid var(--qc-border); overflow-x: auto; }
        .pd-tabs button { flex: none; min-height: 2.9rem; padding: 0 .9rem; border: 0; border-bottom: 3px solid transparent; background: none; color: var(--qc-text2); font-size: .9rem; font-weight: 500; }
        .pd-tabs button.on { border-bottom-color: var(--qc-fab); color: var(--qc-text); font-weight: 700; }
        .pd-body { flex: 1; min-height: 0; overflow-y: auto; padding: 1rem 1.2rem 1.4rem; }
        .pd-loading { position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: rgba(255, 255, 255, .55); }
        .spinner { width: 2rem; height: 2rem; border-radius: 50%; border: 3px solid rgba(45, 49, 66, .15); border-top-color: var(--qc-fab); animation: spin .8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Tailles : colonne « Taille » + mesures, lignes compatibles avec les mesures choisies surlignées. */
        .sz-head { display: flex; align-items: center; gap: .6rem; margin-bottom: .7rem; }
        .sz-head b { font-size: 1rem; color: var(--qc-text); }
        .sz-badge { padding: .15rem .6rem; border-radius: 999px; background: #DBEAFE; color: #1D4ED8; font-size: .75rem; font-weight: 600; }
        .sz-table { width: 100%; border-collapse: collapse; font-size: .88rem; }
        .sz-table th { padding: .55rem .6rem; background: #F7F5F0; color: var(--qc-text2); font-weight: 600; text-align: left; border-bottom: 1px solid var(--qc-border); }
        .sz-table td { padding: .6rem; border-bottom: 1px solid var(--qc-border); color: var(--qc-text); }
        .sz-table tr.hit td { background: #EFF6FF; }
        .sz-table tr.hit td:first-child { color: #1D4ED8; font-weight: 700; }
        .sz-table td.on { color: #1D4ED8; font-weight: 700; }
        .sz-table td.none { color: var(--qc-muted); }

        /* Markdown (fiches produit, protocole, pathologie). */
        .md { font-size: .95rem; line-height: 1.55; color: var(--qc-text); }
        .md h1, .md h2, .md h3, .md h4 { margin: 1rem 0 .4rem; line-height: 1.25; }
        .md h1 { font-size: 1.35rem; } .md h2 { font-size: 1.2rem; } .md h3 { font-size: 1.05rem; } .md h4 { font-size: .98rem; }
        .md > :first-child { margin-top: 0; }
        .md p, .dialog .md p { margin: .3rem 0; font-size: inherit; line-height: inherit; color: inherit; }
        .md ul { margin: .3rem 0; padding-left: 1.3rem; }
        .md li { margin: .2rem 0; }
        .md .lnk { color: #2563D9; text-decoration: underline; }
        .md img.media { display: block; max-width: 100%; max-height: 16rem; margin: .6rem 0; border-radius: .6rem; }
        .md table { width: 100%; margin: .6rem 0; border-collapse: collapse; font-size: .88rem; }
        .md th, .md td { padding: .45rem .55rem; border: 1px solid var(--qc-border); text-align: left; vertical-align: top; }
        .md th { background: #F7F5F0; }
        /* Vidéo : pas de lien sortant sur l'écran, un QR à scanner avec son téléphone. */
        .md .yt { display: flex; align-items: center; gap: 1rem; margin: .6rem 0; padding: .7rem; border-radius: .8rem; background: #F7F5F0; }
        .md .yt img { width: 9rem; border-radius: .5rem; }
        .md .yt .qr { width: 5.5rem; height: 5.5rem; flex: none; }
        .md .yt span { font-size: .85rem; color: var(--qc-text2); }

        /* ===================== TROUVER UN PRODUIT ===================== */
        .fp-search { position: relative; margin-bottom: .7rem; }
        .fp-search svg { position: absolute; left: 1rem; top: 50%; width: 1.3rem; height: 1.3rem; transform: translateY(-50%); color: var(--qc-muted); pointer-events: none; }
        .fp-search input {
            width: 100%; height: 3.5rem; padding: 0 3.3rem 0 3rem; border: 1px solid var(--qc-border); border-radius: 999px;
            background: #fff; color: var(--qc-text); font-size: 1.05rem; outline: none;
        }
        .fp-search input:focus { border-color: var(--qc-fab); }
        .fp-search .clear { position: absolute; right: .4rem; top: 50%; transform: translateY(-50%); width: 2.75rem; height: 2.75rem; border: 0; border-radius: 50%; background: var(--qc-bg); color: var(--qc-text2); font-size: 1.3rem; }
        .fp-chips { display: flex; gap: .45rem; overflow-x: auto; padding-bottom: .6rem; margin-bottom: .2rem; }
        .fp-chip { flex: none; min-height: 2.6rem; padding: 0 1rem; border: 1px solid var(--qc-border); border-radius: 999px; background: #fff; color: var(--qc-text2); font-size: .85rem; font-weight: 500; }
        .fp-chip.on { background: var(--qc-fab); border-color: var(--qc-fab); color: #fff; }

        /* ===================== FENÊTRES PRO ===================== */
        .dialog.wide { max-width: 44rem; max-height: 82vh; display: flex; flex-direction: column; text-align: left; }
        .dialog.wide .dlg-head { display: flex; align-items: flex-start; gap: 1rem; margin-bottom: .8rem; }
        .dialog.wide .dlg-head h3 { flex: 1; margin: 0; }
        .dialog.wide .dlg-head small { display: block; margin-top: .2rem; font-size: .85rem; color: var(--qc-text2); font-weight: 400; }
        .dlg-x { flex: none; width: 2.9rem; height: 2.9rem; border: 0; border-radius: 50%; background: var(--qc-bg); color: var(--qc-text); font-size: 1.4rem; line-height: 1; }
        .dlg-scroll { flex: 1; min-height: 0; overflow-y: auto; }
        .srch-row { display: flex; align-items: center; gap: .8rem; width: 100%; min-height: 3.6rem; padding: .6rem .3rem; border: 0; border-bottom: 1px solid var(--qc-border); background: none; text-align: left; }
        .srch-row b { display: block; font-size: 1rem; color: var(--qc-text); font-weight: 600; }
        .srch-row span { display: block; font-size: .8rem; color: var(--qc-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .srch-row .grow { flex: 1; min-width: 0; }
        .srch-empty { padding: 2rem 1rem; text-align: center; color: var(--qc-text2); font-size: .95rem; }
        .lab-row { display: flex; align-items: center; gap: .9rem; width: 100%; min-height: 3.4rem; padding: .4rem .3rem; border: 0; border-bottom: 1px solid var(--qc-border); background: none; text-align: left; font-size: 1rem; color: var(--qc-text); }
        .lab-row i { flex: none; width: 2rem; height: 2rem; border-radius: 50%; border: 2px solid var(--qc-border); display: flex; align-items: center; justify-content: center; font-style: normal; font-size: .9rem; font-weight: 700; color: #fff; }
        .lab-row.on i { background: #1F8A5B; border-color: #1F8A5B; }
        .dlg-actions { display: flex; gap: .75rem; margin-top: 1rem; }
        .dlg-actions .btn { flex: 1; }
        .share-qr { width: 15rem; height: 15rem; margin: .3rem auto 1rem; }
        .share-qr svg { width: 100%; height: 100%; display: block; }

        @media (prefers-reduced-motion: reduce) {
            #view-private .pro-top, .pro-tile .pro-card, .pro-tile h2, .pro-tile p, .qc-memo { transition-duration: .01s !important; transition-delay: 0s !important; animation: none !important; }
            .view.pro-page.enter { animation: none; }
        }

