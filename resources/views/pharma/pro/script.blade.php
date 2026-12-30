    /* =====================================================================
     * MODE PRO — accueil, « Que choisir ? » et « Trouver un produit ».
     *
     * Reprise de Que choisir de l'application OrthoMaster (branche que-choisir-web :
     * FunnelFilterScreen, ProtocolScreen, ProductsScreen, ProductDetailModal, SearchFilterModal),
     * adaptée à l'écran paysage tactile. Mêmes API et mêmes règles, servies sous /api/pharma/pro/*
     * avec le jeton Pro au lieu d'un compte utilisateur.
     * ===================================================================== */

    const PRO_API = '/pro';
    const MFG_PRIORITY_KEY = 'pharma.mfgPriority';
    const ALL_MANUFACTURERS = [
        'Innothera-Gibaud', 'Enovis-Donjoy', 'Thuasne', 'Orliman', 'Medi', 'L&R-Velpeau',
        'Cooper-Salva', 'Bauerfeind', 'Sigvaris-Mobilis', 'Cizeta', 'Essity-Actimovee',
    ];
    /* Teintes des étapes et des phases, palette du thème sombre (claude/pharma-dark-palette.md) :
       soft = teinte 18 % sur le fond, strong = couleur corrigée (≥ 4.5:1), text = texte posé sur la teinte (blanc).
       Ordre des étapes : Localisation (Phlébologie), Pathologie (Entorse), Patient (Rhumato), comme les sphères. */
    const ACCENTS = [
        { soft: '#154263', strong: '#36B6FF', text: '#FFFFFF' },
        { soft: '#393A41', strong: '#FB8D40', text: '#FFFFFF' },
        { soft: '#124459', strong: '#25C2C4', text: '#FFFFFF' },
        { soft: '#303E61', strong: '#CCA2F3', text: '#FFFFFF' },
        { soft: '#38453E', strong: '#FACB2F', text: '#FFFFFF' },
        { soft: '#353558', strong: '#E771BF', text: '#FFFFFF' },
    ];
    // En-têtes de phase du protocole : aplats de couleur, texte #0E2841.
    const PHASE_COLORS = ['#36B6FF', '#CCA2F3', '#73CF4B', '#FACB2F', '#E771BF', '#25C2C4'];
    const STEP_CONFIG = { zone: { order: 0, icon: 'body' }, path_type: { order: 1, icon: 'clip' }, patient: { order: 2, icon: 'person' } };
    const HINT_LABEL = {
        localisation: 'Préciser la Localisation', local_tronc: 'Préciser la Localisation', local_memi: 'Préciser la Localisation',
        local_mems: 'Préciser la Localisation', segment: 'Préciser le Segment', zone: 'Préciser la Zone',
        path_type: 'Préciser le Type de pathologie',
    };
    const ICON = {
        body: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="4.5" r="2.2"/><path d="M5 9h14M12 9v6m0 0-3 6m3-6 3 6"/></svg>',
        clip: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 10h6M9 14h6M9 18h3"/></svg>',
        person: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/></svg>',
        dot: '<svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="4"/></svg>',
        lock: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>',
        up: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg>',
        arrow: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
        chev: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width:1.1rem;height:1.1rem;flex:none;color:#9AA9B7"><path d="m9 6 6 6-6 6"/></svg>',
        cube: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5M12 13v8"/></svg>',
        doc: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H6a1 1 0 0 0-1 1v16a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>',
        // Recommandations : bouclier et point d'exclamation (questions de dépistage, alerte si réponse à risque).
        reco: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.5 4.5 5.5v5.5c0 4.6 3.2 8.6 7.5 10 4.3-1.4 7.5-5.4 7.5-10V5.5z"/><path d="M12 8v5"/><path d="M12 16.5v.01"/></svg>',
        bulb: '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a7 7 0 0 0-4 12.7V17a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-2.3A7 7 0 0 0 12 2zm-3 18h6v1a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1z"/></svg>',
        paperclip: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21.4 11.1-9.2 9.2a6 6 0 0 1-8.5-8.5l9.2-9.2a4 4 0 0 1 5.7 5.7l-9.2 9.2a2 2 0 0 1-2.8-2.8l8.5-8.5"/></svg>',
        check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>',
        left: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 6-6 6 6 6"/></svg>',
        right: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>',
        info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><path d="M12 7.6v.1"/></svg>',
        search: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>',
    };

    /* ---------- Données (une fois par session Pro) ---------- */

    const pro = {
        stack: [],          // pile des écrans Pro, du plus ancien au courant
        rules: null,        // arbre de règles (rules.json)
        protocols: null,
        memos: new Map(),   // fiches pathologie par db_id
        qc: null,           // état de l'étape 1 (sélections…)
        anat: null,         // écran du corps : dessin, cadrage courant
        products: null,     // grille des dispositifs : { selections, groupId, groupLabel, items, openId }
        catalog: null,      // tout le catalogue pour « Trouver un produit »
        find: { q: '', mfgs: new Set(), cats: new Set(), catsOpen: false },
        mfgPriority: [],
    };

    function proGet(path) {
        return api('GET', PRO_API + path).then(({ status, data }) => {
            // Jeton Pro expiré (ou écran détaché) : retour au mode client.
            if (status === 401) {
                if (data && data.reason === 'device') enterLock();
                else { enterPublic(); info('Mode Pro terminé', 'La session Pro a expiré. Présentez de nouveau votre carte pour continuer.'); }
                throw new Error('pro-auth');
            }
            if (status !== 200) throw new Error('http-' + status);
            return data;
        });
    }

    function loadRules() {
        if (pro.rules) return Promise.resolve(pro.rules);
        return proGet('/rules/products').then((d) => (pro.rules = Array.isArray(d) ? d : []));
    }

    function loadProtocols() {
        if (pro.protocols) return Promise.resolve(pro.protocols);
        return proGet('/protocols/products').then((d) => (pro.protocols = Array.isArray(d) ? d : []));
    }

    function loadMemo(dbId) {
        if (pro.memos.has(dbId)) return pro.memos.get(dbId);
        const p = proGet('/rules/pathology-summary/' + encodeURIComponent(dbId))
            .then((d) => (d && d.id != null ? d : null))
            .catch(() => null);
        pro.memos.set(dbId, p);
        return p;
    }

    function filterQuery(filters, groupId) {
        const parts = [];
        if (filters.length) parts.push('filters=' + encodeURIComponent(filters.join(',')));
        if (groupId) parts.push('group=' + encodeURIComponent(groupId));
        return parts.length ? '?' + parts.join('&') : '';
    }

    function proReset() {
        pro.stack = [];
        pro.qc = null;
        pro.anat = null;
        pro.products = null;
        pro.find = { q: '', mfgs: new Set(), cats: new Set(), catsOpen: false };
        try { pro.mfgPriority = JSON.parse(localStorage.getItem(MFG_PRIORITY_KEY) || '[]').filter((m) => ALL_MANUFACTURERS.includes(m)); }
        catch (e) { pro.mfgPriority = []; }
        const k = $('pro-kiosk-logo');
        fillLogo(k, state.kiosk);
        $('pro-kiosk-name').textContent = state.kiosk ? state.kiosk.name : '';
        $('view-private').classList.remove('open');
    }

    /* ---------- Navigation entre écrans Pro ---------- */

    function proOpen(view, enterFn) {
        // Un écran réaffiché rejoue ses animations CSS : la chute des sphères ne doit pas revenir au retour.
        $('view-qc-home').classList.remove('drop');
        closePatient(true);
        pro.stack.push(view);
        show(view);
        const el = $('view-' + view);
        el.classList.remove('enter');
        void el.offsetWidth;
        el.classList.add('enter');
        if (enterFn) enterFn();
    }

    function proBack() {
        // Volet Patient ouvert : le retour le ferme d'abord.
        if ($('pt-drawer').classList.contains('on')) { closePatient(); return; }
        // Pathologie ouverte depuis « Choisir la pathologie » : le retour du bandeau ramène à la localisation.
        if (pro.stack[pro.stack.length - 1] === 'qc-anat' && pro.anat && pro.anat.mode === 'path' && pro.anat.pathFrom === 'loc') {
            exitPath();
            return;
        }
        pro.stack.pop();
        const prev = pro.stack[pro.stack.length - 1];
        if (!prev) {
            show('private');
            proHomeEnter();
            return;
        }
        show(prev);
        const el = $('view-' + prev);
        el.classList.remove('enter');
        void el.offsetWidth;
        el.classList.add('enter');
        if (prev === 'qc' || prev === 'qc-anat') renderQc();
        if (prev === 'qc-home') { renderQc(); nudgeNextSphere(); }
    }

    document.querySelectorAll('[data-pro-back]').forEach((b) => b.addEventListener('click', proBack));

    /*
     * Défilement en glissant, vertical comme horizontal, dans toutes les zones qui défilent
     * (critères, grilles, fiches, listes des fenêtres, onglets, vignettes, protocole…).
     * Au doigt, c'est le navigateur qui défile ; ceci donne le même geste à la souris et au stylet,
     * avec l'élan au lâcher. L'axe se décide au premier mouvement (plus de 6 px), puis on prend
     * la zone la plus proche qui défile dans cet axe. Un glissé n'est pas un toucher : le clic qui suit est annulé.
     */
    (function dragScroll() {
        let drag = null;
        let glide = null;
        const scrollable = (n, axis) => {
            const cs = getComputedStyle(n);
            const ov = axis === 'x' ? cs.overflowX : cs.overflowY;
            if (ov !== 'auto' && ov !== 'scroll') return false;
            return axis === 'x' ? n.scrollWidth > n.clientWidth + 1 : n.scrollHeight > n.clientHeight + 1;
        };
        const scrollerOf = (el, axis) => {
            for (let n = el; n && n !== document.body; n = n.parentElement) if (scrollable(n, axis)) return n;
            return null;
        };
        const stopGlide = () => { if (glide) cancelAnimationFrame(glide); glide = null; };

        document.addEventListener('pointerdown', (e) => {
            stopGlide();
            if (e.pointerType === 'touch' || e.button !== 0) return;
            if (e.target.closest('input, textarea, select, .carousel')) return;
            drag = { target: e.target, x: e.clientX, y: e.clientY, axis: null, sc: null, start: 0, moved: false, samples: [] };
        });
        document.addEventListener('pointermove', (e) => {
            if (!drag) return;
            // Une ligne de la priorité fabricants est en cours de déplacement : c'est elle qui suit le pointeur.
            if (document.querySelector('.lab-item.dragging')) { drag = null; return; }
            const dx = e.clientX - drag.x;
            const dy = e.clientY - drag.y;
            if (!drag.axis) {
                if (Math.hypot(dx, dy) <= 6) return;
                drag.axis = Math.abs(dx) > Math.abs(dy) ? 'x' : 'y';
                drag.sc = scrollerOf(drag.target, drag.axis);
                if (!drag.sc) { drag = null; return; }
                drag.start = drag.axis === 'x' ? drag.sc.scrollLeft : drag.sc.scrollTop;
                drag.moved = true;
            }
            const d = drag.axis === 'x' ? dx : dy;
            if (drag.axis === 'x') drag.sc.scrollLeft = drag.start - d; else drag.sc.scrollTop = drag.start - d;
            const now = performance.now();
            drag.samples.push({ t: now, p: d });
            while (drag.samples.length > 2 && now - drag.samples[0].t > 80) drag.samples.shift();
        });
        const end = () => {
            if (!drag) return;
            const done = drag;
            drag = null;
            if (!done.moved) return;
            const swallow = (ev) => { ev.stopPropagation(); ev.preventDefault(); };
            document.addEventListener('click', swallow, { capture: true, once: true });
            setTimeout(() => document.removeEventListener('click', swallow, true), 0);
            // Élan : la vitesse des dernières 80 ms, qui décroît doucement.
            const s0 = done.samples[0];
            const s1 = done.samples[done.samples.length - 1];
            let v = s1 && s0 && s1.t > s0.t ? (s1.p - s0.p) / (s1.t - s0.t) : 0;
            if (reducedMotion() || Math.abs(v) < 0.1) return;
            let last = performance.now();
            const step = (now) => {
                const dt = now - last;
                last = now;
                const delta = v * dt;
                if (done.axis === 'x') done.sc.scrollLeft -= delta; else done.sc.scrollTop -= delta;
                v *= Math.pow(0.94, dt / 16);
                glide = Math.abs(v) > 0.02 ? requestAnimationFrame(step) : null;
            };
            glide = requestAnimationFrame(step);
        };
        document.addEventListener('pointerup', end);
        document.addEventListener('pointercancel', () => { drag = null; });
        document.addEventListener('wheel', stopGlide, { passive: true });
    })();

    /* =====================================================================
     * ACCUEIL PRO
     * ===================================================================== */

    const PRO_ENTRIES = [
        { id: 'qc', title: 'Que choisir ?', sub: 'Trouver le dispositif adapté à partir des critères du patient', color: '#36B6FF', illo: 'choose' },
        { id: 'find', title: 'Dispositifs médicaux', sub: 'Tout le catalogue, à parcourir par nom ou par laboratoire', color: '#25C2C4', illo: 'find' },
    ];

    /* Illustrations 2.5D de l'accueil Pro (même style que les pictogrammes des sphères et des protocoles) :
     * repère 200 × 130, trois tons --i1 (dessus éclairé), --i2 (face gauche), --i3 (face droite, ombre). */
    // Boîte isométrique : coin avant au sol (ox, oy), largeur a vers la droite, profondeur b vers la gauche, hauteur h.
    // tones = [dessus, face gauche, face droite] ; band = [bas, haut] d'une bande de couleur autour de la boîte (emballage).
    function isoBox(ox, oy, a, b, h, tones, band) {
        const P = (x, y) => x.toFixed(1) + ' ' + y.toFixed(1);
        const [top, left, right] = tones || ['var(--i1)', 'var(--i2)', 'var(--i3)'];
        const R = [ox + a, oy - a / 2], L = [ox - b, oy - b / 2], B = [ox + a - b, oy - a / 2 - b / 2];
        const face = (X, lo, hi, fill) => '<path d="M' + P(ox, oy - lo) + 'L' + P(X[0], X[1] - lo) + 'L' + P(X[0], X[1] - hi) + 'L' + P(ox, oy - hi) + 'z" fill="' + fill + '"/>';
        return '<g>' + face(L, 0, h, left) + face(R, 0, h, right)
            + (band ? face(L, band[0], band[1], 'var(--i2)') + face(R, band[0], band[1], 'var(--i3)') : '')
            + '<path d="M' + P(ox, oy - h) + 'L' + P(R[0], R[1] - h) + 'L' + P(B[0], B[1] - h) + 'L' + P(L[0], L[1] - h) + 'z" fill="' + top + '"/></g>';
    }
    const PACK = ['#FFFFFF', '#DDE6EE', '#B4C3D0'];
    // Petite sphère de verre (couleurs des sphères Que choisir).
    const miniSphere = (x, y, r, c, k) => '<g class="ph-ball" style="animation-delay:' + k + 's">'
        + '<ellipse cx="' + x + '" cy="' + (y + r + 7) + '" rx="' + (r * .8) + '" ry="' + (r * .22) + '" fill="rgba(2,10,20,.35)"/>'
        + '<circle cx="' + x + '" cy="' + y + '" r="' + r + '" fill="' + c + '"/>'
        + '<path d="M' + (x - r) + ' ' + y + 'a' + r + ' ' + r + ' 0 0 0 ' + (2 * r) + ' 0a' + r + ' ' + (r * .55) + ' 0 0 1-' + (2 * r) + ' 0z" fill="#0E2841" opacity=".22"/>'
        + '<ellipse cx="' + (x - r * .35) + '" cy="' + (y - r * .4) + '" rx="' + (r * .38) + '" ry="' + (r * .26) + '" fill="#FFFFFF" opacity=".75" transform="rotate(-30 ' + (x - r * .35) + ' ' + (y - r * .4) + ')"/></g>';
    const PRO_ILLUSTRATIONS = {
        // Que choisir ? : planchette de critères qui se cochent l'un après l'autre ; les trois sphères (localisation, pathologie, patient) flottent autour.
        choose: () => '<svg class="ph" viewBox="0 0 200 130" aria-hidden="true">'
            // Pas de socle : la planchette flotte, son ombre au sol respire avec elle.
            + '<ellipse class="ph-shadow" cx="102" cy="122" rx="30" ry="4.5" fill="rgba(2,10,20,.4)"/>'
            + '<g class="ph-board">'
            + '<rect x="71" y="16" width="60" height="86" rx="6" fill="var(--i2)"/>'
            + '<path d="M71 22a6 6 0 0 1 6-6h10v86H77a6 6 0 0 1-6-6z" fill="var(--i1)" opacity=".35"/>'
            + '<rect x="78" y="27" width="46" height="68" rx="3.5" fill="#FFFFFF"/>'
            + '<path d="M90 9h22a3.5 3.5 0 0 1 3.5 3.5V22h-29v-9.5A3.5 3.5 0 0 1 90 9z" fill="var(--i3)"/><circle cx="101" cy="14" r="2.3" fill="#FFFFFF"/>'
            + [38, 56, 74].map((y, k) => '<rect x="84" y="' + y + '" width="11" height="11" rx="3" fill="none" stroke="var(--i3)" stroke-width="2"/>'
                + '<path class="ph-tick" style="animation-delay:' + (k * .55) + 's" d="M86.3 ' + (y + 5.6) + 'l2.9 2.9 5.4-6.2" fill="none" stroke="var(--i2)" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>'
                + '<rect x="100" y="' + (y + 3) + '" width="' + [19, 14, 17][k] + '" height="5" rx="2.5" fill="var(--i1)"/>').join('')
            + '</g>'
            + miniSphere(46, 46, 12, '#36B6FF', 0) + miniSphere(160, 34, 10, '#FB8D40', .7) + miniSphere(158, 84, 9, '#25C2C4', 1.4)
            + '</svg>',
        // Dispositifs médicaux : boîtes sur un plateau, une loupe passe devant.
        find: () => '<svg class="ph" viewBox="0 0 200 130" aria-hidden="true">'
            + isoBox(100, 122, 62, 62, 5)
            + isoBox(86, 94, 16, 16, 44, PACK, [26, 34])
            + isoBox(68, 110, 15, 15, 26)
            + isoBox(118, 108, 17, 17, 32, PACK, [14, 22])
            + '<g class="ph-lens"><path d="M117 82l15 15" stroke="var(--i3)" stroke-width="8" stroke-linecap="round"/>'
            + '<circle cx="103" cy="68" r="19" fill="#FFFFFF" fill-opacity=".25" stroke="var(--i3)" stroke-width="5.5"/>'
            + '<circle cx="103" cy="68" r="19" fill="none" stroke="#FFFFFF" stroke-width="1.5" opacity=".6"/>'
            + '<path d="M92 61a13 13 0 0 1 9-8" stroke="#FFFFFF" stroke-width="3.2" stroke-linecap="round" fill="none" opacity=".9"/></g>'
            + '</svg>',
    };

    function buildProHome() {
        const home = $('pro-home');
        buildProWheel();
        PRO_ENTRIES.forEach((e) => {
            const tile = document.createElement('div');
            tile.className = 'pro-tile';
            tile.style.setProperty('--p', e.color);
            tile.style.setProperty('--pl', mixHex(e.color, BG, .18));
            tile.style.setProperty('--pm', shade(e.color, .6));
            tile.style.setProperty('--pd', shade(e.color, -.35));

            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'pro-card';
            card.innerHTML = '<div class="art-media">' + PRO_ILLUSTRATIONS[e.illo]() + '</div><div class="pro-txt"></div>';
            const art = card.querySelector('svg.ph');
            if (art) {
                art.style.setProperty('--i1', mixHex('#FFFFFF', e.color, .5));
                art.style.setProperty('--i2', e.color);
                art.style.setProperty('--i3', mixHex(e.color, '#0E2841', .55));
            }
            const h = document.createElement('h2');
            h.textContent = e.title;
            const p = document.createElement('p');
            p.textContent = e.sub;
            card.querySelector('.pro-txt').append(h, p);
            tile.append(card);
            home.appendChild(tile);

            card.addEventListener('click', () => openProEntry(e, card));
        });
    }

    /* ---------- Barillet des catégories (essai) ----------
     * Chambres réparties sur tout le cercle (pas = 360° / nombre) ; seule la moitié droite dépasse du bord gauche.
     * Position continue pw.pos (indice flottant) : le doigt la fait varier, l'inertie puis un ressort la ramènent
     * sur une chambre entière. Toucher une autre chambre la fait venir en face du repère. */
    const pw = { pos: 0, vel: 0, target: null, raf: 0, drag: null, dots: [], geo: null, active: -1, fanFor: -1 };

    /** Sous-catégories de démonstration (à venir du CMS : chacune liée à une pathologie). */
    const PW_SUBS = {
        'dos': [['Lombalgie commune', 'Lombalgie commune unilatérale'], ['Sciatique L5', 'Sciatique radiculaire L5'], ['Hernie discale', 'Hernie discale'],
            ['Torticolis', 'Torticolis aigu'], ['Cervicarthrose', 'Cervicarthrose']],
        'traumatologie': [['Luxation du coude', 'Luxation du coude'], ['Luxation de la rotule', 'Luxation patellaire'],
            ['Rupture du tendon d\'Achille', 'Rupture du tendon d\'Achille'], ['Pseudarthrose du scaphoïde', 'Pseudarthrose du scaphoïde']],
        'entorses': [['Entorse externe de cheville', 'Entorse du LCL (Talo-Fibulaire Antérieur)', 'eebc'], ['Entorse du genou (LCM)', 'Entorse du LCM Grade III'], ['Entorse fémoro-patellaire', 'Entorse fémoro-patellaire'], ['Entorse d\'un doigt', 'Entorse IPP']],
        'arthrose': [['Gonarthrose', 'Gonarthrose fémoro-tibiale médiale'], ['Coxarthrose', 'Coxarthrose irradiante'], ['Cervicarthrose', 'Cervicarthrose'],
            ['Arthrose costo-vertébrale', 'Arthrose costo-vertébrale']],
        'neuro-rhumato': [['Canal carpien', 'Syndrome du canal carpien'], ['Épicondylite', 'Épicondylite latérale'],
            ['Coiffe des rotateurs', 'Tendinopathie calcifiante de la coiffe'], ['Synovite rhumatismale', 'Synovite rhumatismale du canal carpien']],
        'pediatrie': [['Osgood-Schlatter', 'Maladie d\'Osgood-Schlatter'], ['Maladie de Sever', 'Maladie de Sever']],
        'phlebologie': [['Insuffisance veineuse', 'Insuffisance veineuse chronique (Ulcère veineux)'], ['Grande saphène', 'Insuffisance veineuse de la grande saphène']],
        'podologie': [['Hallux valgus', 'Hallux valgus'], ['Hallux rigidus', 'Hallux rigidus'], ['Fasciite plantaire', 'Fasciite plantaire'], ['Épine calcanéenne', 'Épine calcanéenne']],
        'maternite': [['Pubalgie de grossesse', 'Pubalgie liée à la grossesse']],
        'performance': [['Périostite tibiale', 'Périostite tibiale (MTSS)'], ['Pubalgie du sportif', 'Pubalgie du sportif (ostéo-arthropathie pubienne)'],
            ['Déchirure du mollet', 'Déchirure du gastrocnémien médial']],
    };

    function buildProWheel() {
        const el = $('pro-wheel');
        if (!el || typeof SYMPTOMS === 'undefined' || !SYMPTOMS.length) { if (el) el.remove(); return; }
        el.innerHTML = '<div class="pw-body"></div><div class="pw-sight"></div><div class="pw-label"><b></b><small></small></div><div class="pw-fan"></div><div class="pw-hint">Faites tourner ↕</div>';
        pw.dots = SYMPTOMS.slice(0, 10).map((sym, i) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'pw-dot';
            b.style.setProperty('--c', sym.c1);
            const ic = typeof SYMPTOM_ICONS !== 'undefined' && SYMPTOM_ICONS[sym.icon];
            b.innerHTML = ic ? '<svg viewBox="' + ic.vb + '" aria-hidden="true"><path fill="#FFFFFF" fill-rule="evenodd" d="' + ic.d + '"/></svg>' : '';
            b.setAttribute('aria-label', sym.title);
            b.addEventListener('click', (e) => {
                if (pw.moved) return;
                if (i === pw.active) wheelActivate(i, b);
                else wheelGo(pw.pos + wheelWrap(i - pw.pos));
            });
            el.appendChild(b);
            return b;
        });
        wheelLayout();
        window.addEventListener('resize', wheelLayout);

        // Doigt : déplacement vertical = rotation ; vitesse gardée pour l'inertie.
        el.addEventListener('pointerdown', (e) => {
            cancelAnimationFrame(pw.raf);
            pw.target = null;
            pw.moved = false;
            pw.drag = { y: e.clientY, pos: pw.pos, t: performance.now(), lastY: e.clientY };
            pw.vel = 0;
        });
        el.addEventListener('pointermove', (e) => {
            if (!pw.drag) return;
            const g = pw.geo, dy = e.clientY - pw.drag.y;
            if (Math.abs(dy) > 6 && !pw.moved) { pw.moved = true; try { el.setPointerCapture(e.pointerId); } catch (_) {} }
            if (!pw.moved) return;
            const now = performance.now(), dt = Math.max(1, now - pw.drag.t);
            const dPos = -(e.clientY - pw.drag.lastY) / (g.r * g.step);
            pw.vel = .8 * (dPos / dt * 16) + .2 * pw.vel;
            pw.drag.t = now; pw.drag.lastY = e.clientY;
            pw.pos = pw.drag.pos - dy / (g.r * g.step);
            wheelPaint();
        });
        const end = () => {
            if (!pw.drag) return;
            pw.drag = null;
            if (pw.moved) wheelGlide();
            setTimeout(() => { pw.moved = false; }, 0);
        };
        el.addEventListener('pointerup', end);
        el.addEventListener('pointercancel', end);
        // Molette / pavé tactile (essais sur ordinateur).
        el.addEventListener('wheel', (e) => {
            e.preventDefault();
            clearTimeout(pw.wheelT);
            cancelAnimationFrame(pw.raf);
            pw.pos += e.deltaY / (pw.geo.r * pw.geo.step);
            wheelPaint();
            pw.wheelT = setTimeout(() => wheelGo(Math.round(pw.pos)), 120);
        }, { passive: false });
    }

    const wheelN = () => pw.dots.length;
    function wheelWrap(d) { const n = wheelN(); return ((d % n) + n * 1.5) % n - n / 2; }

    function wheelLayout() {
        const el = $('pro-wheel');
        if (!el || !pw.dots.length) return;
        const h = el.clientHeight || 600;
        const rem = parseFloat(getComputedStyle(document.documentElement).fontSize) || 16;
        const n = wheelN();
        const step = 2 * Math.PI / Math.max(n, 6);
        const d = Math.min(h * .2, 9.5 * rem);               // diamètre de la chambre active
        const r = Math.min(h * .4, Math.max(d * 1.15 / step, h * .3)); // rayon du cercle des chambres
        const cx = -r * .3, cy = h / 2;
        const w = cx + r + d * .62 + 5 * rem + 17 * rem;      // largeur : barillet, arc des sous-catégories et leurs noms
        pw.geo = { h, r, cx, cy, d, step, rem };
        el.parentElement.style.setProperty('--pw-w', Math.round(w) + 'px');
        el.style.setProperty('--pw-d', d + 'px');
        const body = el.querySelector('.pw-body'), R = r + d * .62;
        Object.assign(body.style, { width: 2 * R + 'px', height: 2 * R + 'px', left: (cx - R) + 'px', top: (cy - R) + 'px' });
        body.style.setProperty('--pw-step', (360 / Math.max(n, 6)) + 'deg');
        const sight = el.querySelector('.pw-sight');
        sight.style.left = (cx + R + .5 * rem) + 'px';
        sight.style.top = (cy - .7 * rem) + 'px';
        el.querySelector('.pw-label').style.left = (cx + R + 2 * rem) + 'px';
        el.querySelector('.pw-label').style.top = cy + 'px';
        // Nouvelle géométrie : l'éventail est recalculé (positions de l'arc).
        pw.fanFor = -1;
        wheelPaint();
    }

    function wheelPaint() {
        const g = pw.geo;
        if (!g) return;
        const el = $('pro-wheel');
        pw.dots.forEach((b, i) => {
            const k = wheelWrap(i - pw.pos), th = k * g.step, c = Math.cos(th);
            const x = g.cx + g.r * Math.cos(th), y = g.cy + g.r * Math.sin(th);
            const sc = .55 + .45 * Math.max(0, c) ** 3;
            b.style.transform = 'translate(' + (x - g.d / 2) + 'px,' + (y - g.d / 2) + 'px) scale(' + sc.toFixed(3) + ')';
            b.style.opacity = c > -.05 ? Math.min(1, .35 + c * .9).toFixed(3) : '0';
            b.style.zIndex = Math.round(10 + c * 10);
            b.style.pointerEvents = c > .3 ? '' : 'none';
        });
        // Rainures du barillet : tournent avec les chambres.
        el.querySelector('.pw-body').style.setProperty('--pw-rot', (-pw.pos * 360 / Math.max(wheelN(), 6) + 90 - 180 / Math.max(wheelN(), 6)) + 'deg');
        const a = ((Math.round(pw.pos) % wheelN()) + wheelN()) % wheelN();
        if (a !== pw.active) {
            if (pw.dots[pw.active]) pw.dots[pw.active].classList.remove('on');
            pw.active = a;
            pw.dots[a].classList.add('on');
            const sym = SYMPTOMS[a], lab = el.querySelector('.pw-label');
            lab.querySelector('b').textContent = sym.title;
            lab.querySelector('small').textContent = sym.sub || '';
            lab.classList.remove('swap'); void lab.offsetWidth; lab.classList.add('swap');
            el.querySelector('.pw-sight').style.setProperty('--c', sym.c1);
        }
        // Le barillet bouge : l'éventail se replie ; il se redéploie à l'arrêt.
        if (Math.abs(pw.pos - Math.round(pw.pos)) > .04) fanClose();
        clearTimeout(pw.fanT);
        pw.fanT = setTimeout(fanOpen, 160);
    }

    /**
     * Éventail des sous-catégories : sur un arc concentrique au barillet, autour de la chambre active, comme des
     * repères gravés sur un cadran. Chaque pastille part du centre de la chambre et glisse jusqu'à sa place.
     */
    function fanOpen() {
        const g = pw.geo, el = $('pro-wheel');
        if (!g || pw.drag || Math.abs(pw.pos - Math.round(pw.pos)) > .04) return;
        if (pw.fanFor === pw.active) return;
        pw.fanFor = pw.active;
        const sym = SYMPTOMS[pw.active];
        const subs = (PW_SUBS[sym.key] || []).slice(0, 6);
        const fan = el.querySelector('.pw-fan');
        fan.textContent = '';
        fan.style.setProperty('--c', sym.c1);
        el.classList.toggle('has-fan', subs.length > 0);
        if (!subs.length) return;
        const rs = g.r + g.d * .62 + 4.6 * g.rem;              // arc un peu au-delà du bord du barillet
        const slot = Math.min(.21, (3.8 * g.rem) / rs);         // écart angulaire entre deux pastilles (aéré)
        const a0 = -slot * (subs.length - 1) / 2;
        // Le nom de la catégorie se place au-dessus de la première pastille, aligné sur elle.
        const lab = el.querySelector('.pw-label');
        const topX = g.cx + rs * Math.cos(a0), topY = g.cy + rs * Math.sin(a0);
        el.style.setProperty('--pw-fan-dx', (topX - parseFloat(lab.style.left)) + 'px');
        el.style.setProperty('--pw-fan-up', (g.cy - topY + 3.2 * g.rem) + 'px');
        subs.forEach(([label, patho, rqKey], k) => {
            const th = a0 + k * slot;
            const x = g.cx + rs * Math.cos(th), y = g.cy + rs * Math.sin(th);
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'pw-sub';
            b.innerHTML = rqKey ? '<i class="rq-mark">' + ICON.reco + '</i><span></span>' : '<i></i><span></span>';
            b.lastChild.textContent = label;
            // Départ : centre de la chambre active ; arrivée : sa place sur l'arc (CSS --x0/--y0 → --x/--y).
            b.style.setProperty('--x0', (g.cx + g.r) + 'px');
            b.style.setProperty('--y0', g.cy + 'px');
            b.style.setProperty('--x', x + 'px');
            b.style.setProperty('--y', y + 'px');
            b.style.setProperty('--k', k);
            b.addEventListener('click', () => {
                b.classList.remove('tap'); void b.offsetWidth; b.classList.add('tap');
                // Pathologie avec questionnaire : on évalue d'abord ; « Voir la pathologie » ouvre ensuite l'écran.
                if (rqKey && RQ[rqKey]) openRq(rqKey, () => openSubPathology(patho, b));
                else openSubPathology(patho, b);
            });
            fan.appendChild(b);
        });
        requestAnimationFrame(() => requestAnimationFrame(() => fan.classList.add('open')));
    }

    /**
     * Sous-catégorie touchée : écran Pathologie de la pathologie liée, déjà choisie avec toute sa localisation
     * (même enchaînement de filtres que la recherche Mots-clés). Démo : liaison par le libellé exact de rules.json.
     */
    function openSubPathology(patho, btn) {
        if (pw.opening) return;
        pw.opening = true;
        btn.classList.add('wait');
        pro.qc = null;
        pro.anat = null;
        initQc().then(() => {
            searchIndex = searchIndex || buildSearchIndex(pro.rules);
            const r = searchIndex.all.find((x) => x.label === patho && (stepAccentOf(x.nodeId) || {}).node && stepAccentOf(x.nodeId).node.id === 'path_type');
            if (!r) { info('Pathologie introuvable', '« ' + patho + ' » n\'existe pas dans les règles actuelles.'); return; }
            const chain = [];
            ancestorChain(r.nodeId, r.childId, searchIndex.byId, chain, new Set());
            chain.push({ nodeId: r.nodeId, childId: r.childId });
            chain.forEach((st) => {
                if ((pro.qc.selections[st.nodeId] || []).includes(st.childId)) return;
                pro.qc.selections = toggleSelection(pro.rules, pro.qc.selections, st.nodeId, st.childId);
            });
            openAnat('path');
        }).catch(() => {}).finally(() => { pw.opening = false; btn.classList.remove('wait'); });
    }

    function fanClose() {
        if (pw.fanFor === -1) return;
        pw.fanFor = -1;
        const el = $('pro-wheel');
        el.querySelector('.pw-fan').classList.remove('open');
        el.classList.remove('has-fan');
    }

    /** Inertie après le lâcher, puis ressort vers la chambre la plus proche dans le sens du mouvement. */
    function wheelGlide() {
        cancelAnimationFrame(pw.raf);
        const tick = () => {
            pw.vel *= .93;
            pw.pos += pw.vel;
            wheelPaint();
            if (Math.abs(pw.vel) > .02) pw.raf = requestAnimationFrame(tick);
            else wheelGo(Math.round(pw.pos + pw.vel * 4));
        };
        pw.raf = requestAnimationFrame(tick);
    }

    function wheelGo(target) {
        cancelAnimationFrame(pw.raf);
        let v = 0;
        const tick = () => {
            const f = (target - pw.pos) * .16;
            v = v * .62 + f;
            pw.pos += v;
            wheelPaint();
            if (Math.abs(target - pw.pos) > .002 || Math.abs(v) > .002) pw.raf = requestAnimationFrame(tick);
            else { pw.pos = target; wheelPaint(); }
        };
        pw.raf = requestAnimationFrame(tick);
    }

    /** Chambre active touchée (essai) : rebond ; l'action reste à définir. */
    function wheelActivate(i, b) {
        b.classList.remove('tap'); void b.offsetWidth; b.classList.add('tap');
    }

    function proHomeEnter() {
        const view = $('view-private');
        requestAnimationFrame(wheelLayout);
        view.classList.remove('open');
        requestAnimationFrame(() => requestAnimationFrame(() => view.classList.add('open')));
    }

    function openProEntry(entry, card) {
        if ($('sy-zoom')) return;
        const go = () => (entry.id === 'qc' ? openQcHome() : openFind());
        if (reducedMotion()) { go(); return; }
        // Même passage que la fiche symptôme : la carte grandit et prend le fond de l'écran suivant.
        const art = card.querySelector('.art-media').cloneNode(true);
        // La copie vit hors de la tuile : elle reprend ses couleurs pour que l'illustration reste peinte.
        ['--p', '--pl', '--pm', '--pd'].forEach((v) => art.style.setProperty(v, card.parentNode.style.getPropertyValue(v)));
        zoomCover(card, mixHex(entry.color, BG, .18), BG, art, go);
    }

    /* =====================================================================
     * QUE CHOISIR ? — ÉTAPE 1 : CRITÈRES PATIENT
     * ===================================================================== */

    /* ---------- Règles (lib/Logic.ts, lib/NodeGraph.ts) ---------- */

    function evaluateRule(rule, sel) {
        if (!rule) return true;
        if ('kind' in rule) {
            if (rule.kind === 'selected') return (sel[rule.nodeId] || []).includes(rule.childId);
            if (rule.kind === 'any_selected') return (sel[rule.nodeId] || []).length > 0;
        }
        if ('op' in rule) {
            if (rule.op === 'AND') return rule.rules.every((r) => evaluateRule(r, sel));
            if (rule.op === 'OR') return rule.rules.some((r) => evaluateRule(r, sel));
            if (rule.op === 'NOT') return !evaluateRule(rule.rule, sel);
        }
        return false;
    }

    const isChildVisible = (child, sel) => evaluateRule(child.visibilityRule, sel);

    function isNodeVisible(node, sel) {
        if (!evaluateRule(node.visibilityRule, sel)) return false;
        if (node.visibilityRule) return node.children.some((c) => isChildVisible(c, sel));
        return true;
    }

    function pruneInvalid(nodes, sel) {
        const next = Object.assign({}, sel);
        let changed = true;
        while (changed) {
            changed = false;
            for (const nodeId of Object.keys(next)) {
                const node = nodes.find((n) => n.id === nodeId);
                if (!node || !isNodeVisible(node, next)) { delete next[nodeId]; changed = true; continue; }
                const kept = next[nodeId].filter((cid) => {
                    const c = node.children.find((x) => x.id === cid);
                    return c && isChildVisible(c, next);
                });
                if (kept.length !== next[nodeId].length) {
                    if (kept.length === 0) delete next[nodeId]; else next[nodeId] = kept;
                    changed = true;
                }
            }
        }
        return next;
    }

    function toggleSelection(nodes, sel, nodeId, childId) {
        const node = nodes.find((n) => n.id === nodeId);
        if (!node) return sel;
        const cur = sel[nodeId] || [];
        let next;
        if (cur.includes(childId)) next = cur.filter((c) => c !== childId);
        else if (node.selectionType === 'single') next = [childId];
        else next = cur.concat(childId);
        const draft = Object.assign({}, sel);
        if (next.length === 0) delete draft[nodeId]; else draft[nodeId] = next;
        return pruneInvalid(nodes, draft);
    }

    function collectLeaves(rule, out) {
        out = out || [];
        if (!rule) return out;
        if ('kind' in rule) {
            if (rule.kind === 'selected') out.push({ nodeId: rule.nodeId, childId: rule.childId });
            else if (rule.kind === 'any_selected') out.push({ nodeId: rule.nodeId });
            return out;
        }
        if ('op' in rule) {
            if (rule.op === 'AND' || rule.op === 'OR') rule.rules.forEach((r) => collectLeaves(r, out));
            else if (rule.op === 'NOT') collectLeaves(rule.rule, out);
        }
        return out;
    }

    function buildOwnership(nodes, roots) {
        const rootIds = new Set(roots.map((r) => r.id));
        const owner = new Map();
        roots.forEach((r) => owner.set(r.id, r.id));
        nodes.forEach((n) => {
            const p = n.parentNodeId;
            if (typeof p === 'string' && p !== '' && rootIds.has(p) && !owner.has(n.id)) owner.set(n.id, p);
        });
        for (const root of roots) {
            let changed = true;
            while (changed) {
                changed = false;
                for (const n of nodes) {
                    if (owner.has(n.id)) continue;
                    const refs = new Set(collectLeaves(n.visibilityRule).map((l) => l.nodeId));
                    n.children.forEach((c) => collectLeaves(c.visibilityRule).forEach((l) => refs.add(l.nodeId)));
                    let hit = false;
                    refs.forEach((ref) => { if (owner.get(ref) === root.id) hit = true; });
                    if (hit) { owner.set(n.id, root.id); changed = true; }
                }
            }
        }
        return owner;
    }

    /** visible / hidden / locked (avec les nœuds encore manquants), comme nodeGate() de l'application. */
    function nodeGate(node, sel) {
        if (isNodeVisible(node, sel)) return { state: 'visible' };
        const ruleOk = evaluateRule(node.visibilityRule, sel);
        const leaves = [];
        if (ruleOk) node.children.forEach((c) => collectLeaves(c.visibilityRule, leaves));
        else collectLeaves(node.visibilityRule, leaves);

        const byNode = new Map();
        leaves.forEach((lf) => {
            const arr = sel[lf.nodeId] || [];
            const ok = lf.childId ? arr.includes(lf.childId) : arr.length > 0;
            byNode.set(lf.nodeId, (byNode.get(lf.nodeId) || false) || ok);
        });
        if (byNode.size === 0) return { state: 'hidden' };
        let satisfied = 0;
        const missing = [];
        byNode.forEach((ok, nid) => { if (ok) satisfied += 1; else missing.push(nid); });
        if (satisfied === 0) return { state: 'hidden' };
        return { state: 'locked', missing };
    }

    function defaultSelections(nodes) {
        const out = {};
        nodes.forEach((n) => {
            if (n.visibilityRule == null && n.selectionType === 'multi') out[n.id] = n.children.map((c) => c.id);
        });
        return out;
    }

    const flatSelections = (sel) => Object.values(sel).flat();

    function resolveProtocolId(sel, nodes) {
        for (const [nodeId, ids] of Object.entries(sel)) {
            const node = nodes.find((n) => n.id === nodeId);
            if (!node) continue;
            for (const cid of ids) {
                const c = node.children.find((x) => x.id === cid);
                if (c && c.protocolId) return c.protocolId;
            }
        }
        return null;
    }

    /* ---------- Squelettes de chargement ---------- */

    const skLine = (w) => '<span class="sk sk-line" style="width:' + w + '%"></span>';

    /** Étape 1 en cours de chargement : rail et cartes de choix en gris animé, à leur taille réelle. */
    function qcSkeleton() {
        $('qc-rail').innerHTML = [62, 78, 50].map((w) => '<div class="sk-rail"><span class="sk sk-dot"></span><span class="grow">'
            + '<span class="sk" style="height:1rem;width:' + w + '%"></span>' + skLine(40) + '</span></div>').join('');
        const card = (pills) => '<div class="qc-card"><span class="sk" style="height:1.1rem;width:28%"></span><div class="sk-pills">'
            + pills.map((w) => '<span class="sk sk-pill" style="width:' + w + 'rem"></span>').join('') + '</div></div>';
        $('qc-scroll').innerHTML = '<div class="qc-section"><div class="qc-step-head"><span class="sk" style="width:.35rem;height:1.6rem"></span>'
            + '<span class="sk" style="height:1.3rem;width:11rem"></span></div>' + card([6, 11, 10]) + card([13, 12, 7, 8]) + card([8, 9]) + '</div>';
    }

    /** Grille de dispositifs en cours de chargement. */
    function gridSkeleton(box) {
        let html = '<div class="pl-tiles">';
        for (let i = 0; i < 8; i++) {
            html += '<div class="pl-tile sk-tile"><span class="img sk"></span><span class="info">'
                + '<span class="sk" style="height:.65rem;width:35%"></span>' + skLine(85) + skLine(60) + '</span></div>';
        }
        box.innerHTML = html + '</div>';
    }

    /* ---------- Écran ---------- */

    /** Règles et état des critères, partagés par les sphères, le corps et l'étape 1. */
    function initQc() {
        return Promise.all([loadRules(), loadProtocols()]).then(([rules]) => {
            const steps = rules
                .filter((n) => n.visibilityRule == null)
                .map((node) => ({ node, cfg: STEP_CONFIG[node.id] || { order: 99, icon: 'dot' } }))
                .sort((a, b) => a.cfg.order - b.cfg.order)
                .map((s, i) => ({ node: s.node, icon: s.cfg.icon, accent: ACCENTS[i % ACCENTS.length] }));
            const order = new Map(rules.map((n, i) => [n.id, i]));
            pro.qc = {
                steps,
                ownership: buildOwnership(rules, steps.map((s) => s.node)),
                order,
                selections: defaultSelections(rules),
                count: null,
                countSeq: 0,
                activeStep: steps[0] ? steps[0].node.id : null,
            };
        });
    }

    /** Étape 1 (toutes les étapes en cartes), ouverte depuis une sphère : on descend directement à cette étape. */
    function openQc(stepId) {
        proOpen('qc');
        const go = () => {
            renderQc(true);
            if (stepId) requestAnimationFrame(() => scrollToStep(stepId));
        };
        if (pro.qc) { go(); return; }
        qcSkeleton();
        initQc().then(go).catch((e) => {
            if (e.message === 'pro-auth') return;
            $('qc-scroll').innerHTML = '<div class="pl-empty"><b>Chargement impossible</b>Vérifiez la connexion puis réessayez.</div>';
        });
    }

    function nodesForStep(rootId) {
        const qc = pro.qc;
        return pro.rules
            .filter((n) => qc.ownership.get(n.id) === rootId)
            .sort((a, b) => (qc.order.get(a.id) || 0) - (qc.order.get(b.id) || 0));
    }

    function countForStep(root) {
        const sel = pro.qc.selections;
        return nodesForStep(root.id).reduce((sum, n) => {
            if (n.id === root.id && root.selectionType === 'multi') return sum;
            return sum + ((sel[n.id] || []).length);
        }, 0);
    }

    function totalSelected() {
        let count = 0;
        for (const [nodeId, arr] of Object.entries(pro.qc.selections)) {
            const node = pro.rules.find((n) => n.id === nodeId);
            if (!node || (node.visibilityRule == null && node.selectionType === 'multi')) continue;
            count += arr.length;
        }
        return count;
    }

    function renderQc(fresh) {
        const qc = pro.qc;
        if (!qc) return;
        const scroll = $('qc-scroll');
        const keepTop = scroll.scrollTop;

        // Rail : une entrée par étape, avec son nombre de sélections.
        const rail = $('qc-rail');
        rail.textContent = '';
        qc.steps.forEach((step) => {
            const n = countForStep(step.node);
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'qc-rail-item' + (qc.activeStep === step.node.id ? ' on' : '');
            b.style.setProperty('--soft', step.accent.soft);
            b.style.setProperty('--strong', step.accent.strong);
            b.innerHTML = ICON[step.icon] + '<span class="lbl"><b></b><span></span></span>' + (n > 0 ? '<span class="badge">' + n + '</span>' : '');
            b.querySelector('b').textContent = step.node.title;
            b.querySelector('.lbl span').textContent = n > 0 ? n + ' sélection' + (n > 1 ? 's' : '') : 'À renseigner';
            b.addEventListener('click', () => scrollToStep(step.node.id));
            rail.appendChild(b);
        });

        // Colonne : toutes les étapes à la suite (écran large de l'application).
        scroll.textContent = '';
        qc.steps.forEach((step) => {
            const sec = document.createElement('section');
            sec.className = 'qc-section';
            sec.dataset.step = step.node.id;
            sec.style.setProperty('--soft', step.accent.soft);
            sec.style.setProperty('--strong', step.accent.strong);
            sec.style.setProperty('--txt', step.accent.text);
            const n = countForStep(step.node);
            sec.innerHTML = '<div class="qc-step-head"><i></i><b></b><span></span></div>';
            sec.querySelector('b').textContent = step.node.title;
            sec.querySelector('span').textContent = n + ' sélection' + (n > 1 ? 's' : '');

            nodesForStep(step.node.id).forEach((node) => {
                // Racine à choix multiple (Patient : Type, Âge, Activité) : toujours tout cochée, jamais affichée.
                if (node.visibilityRule == null && node.selectionType === 'multi') return;
                const gate = nodeGate(node, qc.selections);
                if (gate.state === 'hidden') return;
                if (gate.state === 'locked') gate.missing.forEach((nid) => sec.appendChild(lockedCard(node, nid)));
                else {
                    const card = optionCard(node);
                    if (card) sec.appendChild(card);
                }
            });
            scroll.appendChild(sec);
        });
        scroll.scrollTop = fresh ? 0 : keepTop;

        // Effacer : grisé dans l'étape 1, absent des sphères tant que rien n'est choisi.
        const none = totalSelected() === 0;
        $('qc-reset').disabled = none;
        document.querySelectorAll('.qh-btn[data-qc-reset]').forEach((b) => { b.hidden = none; });
        // « Mode d'action » toujours affiché, actif seulement quand une pathologie choisie a un protocole connu.
        const protocolId = resolveProtocolId(qc.selections, pro.rules);
        const noProtocol = !(protocolId && (pro.protocols || []).some((p) => p.id === protocolId));
        ['qc-mode', 'qh-mode', 'qa-mode'].forEach((id) => { $(id).disabled = noProtocol; });
        paintSpheres();
        paintPatient();
        if (pro.anat) renderAnat();
        refreshCount();
    }

    function optionCard(node) {
        const sel = pro.qc.selections[node.id] || [];
        const visible = node.children.filter((c) => isChildVisible(c, pro.qc.selections));
        if (visible.length === 0) return null;

        const card = document.createElement('div');
        card.className = 'qc-card';
        card.innerHTML = '<div class="qc-card-head"><b></b><span></span></div><div class="qc-pills"></div>';
        card.querySelector('b').textContent = node.title;
        card.querySelector('span').textContent = node.selectionType === 'multi' ? 'Choix multiple' : 'Choix unique';
        const pills = card.querySelector('.qc-pills');

        visible.forEach((child) => {
            const pill = document.createElement('button');
            pill.type = 'button';
            pill.className = 'qc-pill' + (sel.includes(child.id) ? ' on' : '');
            pill.textContent = child.label;
            pill.addEventListener('click', () => {
                pro.qc.selections = toggleSelection(pro.rules, pro.qc.selections, node.id, child.id);
                renderQc();
            });
            pills.appendChild(pill);
        });

        // Fiche mémo des choix retenus qui en ont une (db_id), comme PathologyPreviewCard.
        // Rien n'est réservé avant l'arrivée de la fiche : la feuille se déroule sur un espace vide.
        visible.filter((c) => sel.includes(c.id) && c.db_id).forEach((child) => {
            const slot = document.createElement('div');
            card.appendChild(slot);
            loadMemo(child.db_id).then((memo) => {
                if (!memo || !memo.content || !memo.content.trim()) return;
                slot.appendChild(memoNote(memo, child.label));
            });
        });
        return card;
    }

    // Une fiche déjà vue ne rejoue pas son déroulé à chaque nouveau choix.
    const memosShown = new Set();

    /** Image d'une fiche mémo : chemin Voyager relatif (S3) ou URL complète. */
    function memoImage(memo) {
        const v = memo && typeof memo.image === 'string' ? memo.image.trim() : '';
        if (!v) return '';
        return /^(https?:)?\/\//.test(v) ? v : STORAGE_URL + v.replace(/^\/+/, '');
    }

    function memoNote(memo, fallbackTitle) {
        const heading = (memo.title || '').trim() || fallbackTitle;
        const wrap = document.createElement('div');
        wrap.className = 'qc-memo-wrap';
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'qc-memo';
        b.innerHTML = '<span class="head">' + ICON.bulb + 'Fiche mémo</span><span class="bd">'
            + (memo.segment ? '<span class="seg"></span>' : '') + '<span class="ttl"></span><span class="intro"></span>'
            + '<span class="more">Voir fiche complète' + ICON.arrow + '</span></span>';
        if (memo.segment) b.querySelector('.seg').textContent = memo.segment;
        b.querySelector('.ttl').textContent = heading;
        const intro = extractIntro(memo.content);
        if (intro) b.querySelector('.intro').textContent = intro; else b.querySelector('.intro').remove();
        b.addEventListener('click', () => showMemo(memo, heading));
        const clip = document.createElement('span');
        clip.className = 'qc-memo-clip';
        clip.innerHTML = ICON.paperclip;
        const note = document.createElement('div');
        note.className = 'qc-memo-note';
        note.append(b, clip);
        const row = document.createElement('div');
        row.className = 'qc-memo-row';
        row.appendChild(note);
        // Image de la fiche à côté du post-it ; elle ouvre aussi la fiche complète.
        const img = memoImage(memo);
        if (img) {
            const pic = document.createElement('button');
            pic.type = 'button';
            pic.className = 'qc-memo-pic';
            const im = document.createElement('img');
            im.alt = '';
            im.draggable = false;
            im.addEventListener('error', () => pic.remove());
            im.src = img;
            pic.appendChild(im);
            pic.addEventListener('click', () => showMemo(memo, heading));
            row.appendChild(pic);
        }
        wrap.appendChild(row);
        if (memosShown.has(memo.id)) wrap.querySelectorAll('.qc-memo, .qc-memo-clip, .qc-memo-pic').forEach((el) => { el.style.animation = 'none'; });
        memosShown.add(memo.id);
        return wrap;
    }

    function showMemo(memo, heading) {
        $('memo-seg').textContent = memo.segment || '';
        $('memo-seg').hidden = !memo.segment;
        $('memo-title').textContent = heading;
        document.querySelector('#dlg-memo .memo-bulb').innerHTML = ICON.bulb;
        const body = $('memo-body');
        body.textContent = '';
        // Image à côté de la feuille, pas dedans.
        const photo = $('memo-photo');
        photo.textContent = '';
        const img = memoImage(memo);
        photo.hidden = !img;
        if (img) {
            const im = document.createElement('img');
            im.alt = '';
            im.draggable = false;
            im.addEventListener('error', () => { photo.hidden = true; });
            im.src = img;
            photo.appendChild(im);
        }
        body.appendChild(renderMarkdown(memo.content || ''));
        body.parentNode.scrollTop = 0;
        openDialog('dlg-memo');
    }

    function lockedCard(node, missingId) {
        const target = pro.rules.find((n) => n.id === missingId);
        const ownerId = pro.qc.ownership.get(missingId);
        const owner = pro.qc.steps.find((s) => s.node.id === ownerId);
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'qc-locked';
        if (owner) b.style.setProperty('--strong', owner.accent.strong);
        b.innerHTML = '<div class="t">' + ICON.lock + '<span></span></div><span class="qc-hint">' + ICON.up + '<span></span></span>';
        b.querySelector('.t span').textContent = node.title;
        b.querySelector('.qc-hint span').textContent = HINT_LABEL[missingId] || ('Préciser : ' + (target ? target.title : missingId));
        b.addEventListener('click', () => { if (ownerId) scrollToStep(ownerId); });
        return b;
    }

    function scrollToStep(rootId) {
        const scroll = $('qc-scroll');
        const sec = scroll.querySelector('[data-step="' + rootId + '"]');
        pro.qc.activeStep = rootId;
        $('qc-rail').querySelectorAll('.qc-rail-item').forEach((b, i) => b.classList.toggle('on', pro.qc.steps[i].node.id === rootId));
        if (sec) scroll.scrollTo({ top: Math.max(0, sec.offsetTop - 10), behavior: 'smooth' });
    }

    // Le rail suit la lecture : l'étape dont le titre est passé en haut devient active.
    $('qc-scroll').addEventListener('scroll', () => {
        const qc = pro.qc;
        if (!qc) return;
        const y = $('qc-scroll').scrollTop;
        let current = qc.steps[0] && qc.steps[0].node.id;
        $('qc-scroll').querySelectorAll('.qc-section').forEach((sec) => { if (sec.offsetTop - 140 <= y) current = sec.dataset.step; });
        if (current !== qc.activeStep) {
            qc.activeStep = current;
            $('qc-rail').querySelectorAll('.qc-rail-item').forEach((b, i) => b.classList.toggle('on', qc.steps[i].node.id === current));
        }
    }, { passive: true });

    /* Compteur du bouton : 300 ms après le dernier choix, seule la dernière réponse compte. */
    let countTimer = null;
    function refreshCount() {
        const qc = pro.qc;
        const seq = ++qc.countSeq;
        clearTimeout(countTimer);
        countTimer = setTimeout(() => {
            proGet('/products/count' + filterQuery(flatSelections(qc.selections)))
                .then((d) => {
                    if (seq !== qc.countSeq) return;
                    qc.count = (d && typeof d.count === 'number') ? d.count : 0;
                    paintCta();
                })
                .catch(() => {});
        }, 300);
        if (qc.count === null) ['qc-cta', 'qh-cta', 'qa-cta'].forEach((id) => { $(id).disabled = true; $(id).textContent = 'Calcul…'; });
    }

    function paintCta() {
        const n = pro.qc.count || 0;
        ['qc-cta', 'qh-cta', 'qa-cta'].forEach((id) => {
            const cta = $(id);
            cta.disabled = n === 0;
            cta.textContent = n === 0 ? 'Aucun dispositif ne correspond' : 'Voir ' + n + ' ' + (n > 1 ? 'Dispositifs Médicaux' : 'Dispositif Médical');
        });
    }

    ['qc-cta', 'qh-cta', 'qa-cta'].forEach((id) => $(id).addEventListener('click', () => {
        const qc = pro.qc;
        if (!qc || !qc.count) return;
        // Le protocole a son propre bouton (« Mode d'action ») : celui-ci mène toujours aux dispositifs.
        openProducts(qc.selections, null, null);
    }));

    ['qc-mode', 'qh-mode', 'qa-mode'].forEach((id) => $(id).addEventListener('click', () => {
        const qc = pro.qc;
        const protocolId = qc && resolveProtocolId(qc.selections, pro.rules);
        if (protocolId) openProtocol(protocolId, qc.selections);
    }));

    document.querySelectorAll('[data-qc-reset]').forEach((b) => b.addEventListener('click', () => {
        if (!pro.qc) return;
        confirmDialog('Effacer les critères patient ?', 'Vos sélections seront perdues.', 'Effacer', true, () => {
            pro.qc.selections = defaultSelections(pro.rules);
            renderQc(true);
        });
    }));

    /* =====================================================================
     * QUE CHOISIR ? — SPHÈRES (premier écran) ET LOCALISATION SUR LE CORPS
     * ===================================================================== */

    /* Une sphère par étape racine. Verre teinté : g1 (côté lumière) → g3 (bord), g4 = ombre interne, g5 = épaisseur du bord. */
    const SPHERES = {
        zone: {
            name: 'Localisation', empty: 'À compléter', size: 23, vh: 45, base: '#36B6FF', ink: '#FFFFFF', icon: 'body',
            glass: ['rgba(165, 222, 255, .6)', 'rgba(54, 182, 255, .66)', 'rgba(39, 131, 184, .92)', 'rgba(23, 76, 107, .55)', 'rgba(22, 73, 102, .95)'],
        },
        path_type: {
            name: 'Pathologie', empty: 'À compléter', size: 19, vh: 37, base: '#FB8D40', ink: '#FFFFFF', icon: 'stetho',
            glass: ['rgba(253, 204, 169, .6)', 'rgba(251, 141, 64, .66)', 'rgba(181, 102, 46, .92)', 'rgba(105, 59, 27, .55)', 'rgba(100, 56, 26, .95)'],
        },
        patient: {
            name: 'Patient', empty: 'Facultatif', size: 16, vh: 31, base: '#25C2C4', ink: '#FFFFFF', icon: 'person',
            glass: ['rgba(157, 228, 228, .6)', 'rgba(37, 194, 196, .66)', 'rgba(27, 140, 141, .92)', 'rgba(16, 81, 82, .55)', 'rgba(15, 78, 78, .95)'],
        },
    };
    const SPHERE_FALLBACK = SPHERES.patient;
    const SPHERE_ICONS = {
        body: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="4.2" r="2.2"/><path d="M5 8.6h14M12 8.6v6.4m0 0-3.2 6.4m3.2-6.4 3.2 6.4M3 3v3M3 18v3M21 3v3M21 18v3"/></svg>',
        stetho: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 3h2M13 3h2M6 3v5a4 4 0 0 0 8 0V3"/><path d="M10 12v2.5a4.5 4.5 0 0 0 9 0V12"/><circle cx="19" cy="10" r="2"/></svg>',
        person: ICON.person,
        dot: ICON.dot,
    };
    /* Pictogrammes 2.5D dans les sphères (même dessin que ceux des protocoles, repère 80 × 80) :
     * --s1 blanc (face éclairée), --s2 blanc teinté de la couleur de la sphère, --s3 couleur assombrie (ombre). */
    const SPHERE_PICTOS = {
        // Localisation : silhouette en volume, un point sur l'épaule qui émet des ondes.
        zone: () =>
            '<ellipse cx="40" cy="74" rx="15" ry="3" fill="var(--s3)" opacity=".45"/>'
            + '<g stroke-linecap="round" fill="none"><path d="M29.5 26l-6.5 18" stroke="var(--s1)" stroke-width="5.5"/><path d="M50.5 26l6.5 18" stroke="var(--s2)" stroke-width="5.5"/>'
            + '<path d="M35 52l-1.5 19" stroke="var(--s1)" stroke-width="7"/><path d="M45 52l1.5 19" stroke="var(--s2)" stroke-width="7"/></g>'
            + '<path d="M28.5 25.5Q33 21.5 40 21.5t11.5 4l-1.8 10.5q-1.6 5 -.4 11Q40 50 30.7 47q1.2-6-.4-11z" fill="var(--s2)"/>'
            + '<path d="M28.5 25.5Q33 21.5 40 21.5q-6 1.5-7.2 14.5-1 5 .3 12.2-1.4-.4-2.4-1.2 1.2-6-.4-11z" fill="var(--s1)"/>'
            + '<path d="M30.5 46.5q9.5 2.5 19 0l1 6.5q-10.5 3.5-21 0z" fill="var(--s2)"/>'
            + '<rect x="37.5" y="17" width="5" height="6" rx="2" fill="var(--s2)"/>'
            + '<circle cx="40" cy="12" r="7" fill="var(--s2)"/><path d="M35 7a7 7 0 0 1 7.5-1.5A7 7 0 0 0 34 15.5a7 7 0 0 1 1-8.5z" fill="var(--s1)"/>'
            + '<ellipse cx="33" cy="72" rx="4" ry="1.8" fill="var(--s1)"/><ellipse cx="47.5" cy="72" rx="4" ry="1.8" fill="var(--s2)"/>'
            // Un seul point, sur l'épaule : deux anneaux (petit puis grand) partent du centre en rythme.
            + '<circle class="sp-wave" cx="50.5" cy="26" r="5.5" fill="none" stroke="var(--s3)" stroke-width="1.8"/>'
            + '<circle class="sp-wave sp-wave-2" cx="50.5" cy="26" r="8" fill="none" stroke="var(--s3)" stroke-width="1.5"/>'
            + '<circle cx="50.5" cy="26" r="3.4" fill="var(--s3)" stroke="var(--s1)" stroke-width="1.4"/>',
        // Pathologie : planchette de diagnostic, tracé du pouls qui se dessine, croix médicale.
        path_type: () =>
            '<ellipse cx="40" cy="73" rx="17" ry="3" fill="var(--s3)" opacity=".45"/>'
            + '<path d="M25 14h34a3 3 0 0 1 3 3v50a3 3 0 0 1-3 3H25z" fill="var(--s3)"/>'
            + '<rect x="19" y="12" width="40" height="58" rx="4" fill="var(--s2)"/>'
            + '<rect x="24" y="19" width="30" height="45" rx="2" fill="var(--s1)"/>'
            + '<path d="M31 9h16a2 2 0 0 1 2 2v6H29v-6a2 2 0 0 1 2-2z" fill="var(--s3)"/><circle cx="39" cy="12" r="1.8" fill="var(--s1)"/>'
            + '<path class="sp-pulse" d="M27 37h6l3-7 4 14 3-7h8" fill="none" stroke="var(--s3)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>'
            + '<path d="M28 50h20M28 55h14" stroke="var(--s2)" stroke-width="2.4" stroke-linecap="round"/>'
            + '<g class="sp-cross"><circle cx="58" cy="60" r="9" fill="var(--s3)"/><path d="M58 55.5v9M53.5 60h9" stroke="var(--s1)" stroke-width="3" stroke-linecap="round"/></g>',
        // Patient : buste en volume qui respire, fiche profil à côté.
        patient: () =>
            '<ellipse cx="36" cy="73" rx="19" ry="3" fill="var(--s3)" opacity=".45"/>'
            + '<g class="sp-breathe"><path d="M14 72c0-15 9-23 22-23s22 8 22 23z" fill="var(--s2)"/>'
            + '<path d="M14 72c0-15 9-23 22-23-6 3-10 11-10 23z" fill="var(--s1)"/>'
            + '<path d="M58 72c0-15-9-23-22-23 9 3 13 11 13 23z" fill="var(--s3)" opacity=".5"/></g>'
            + '<circle cx="36" cy="32" r="12" fill="var(--s2)"/><path d="M30 22a12 12 0 0 1 12-2 12 12 0 0 0-15 18 12 12 0 0 1 3-16z" fill="var(--s1)"/>'
            + '<path d="M45 25a12 12 0 0 1-2 17 12 12 0 0 0 5-6 12 12 0 0 0-3-11z" fill="var(--s3)" opacity=".45"/>'
            + '<g class="sp-card"><rect x="52" y="14" width="20" height="25" rx="3" fill="var(--s3)"/><rect x="50" y="12" width="20" height="25" rx="3" fill="var(--s1)"/>'
            + '<circle cx="56" cy="19" r="2.6" fill="var(--s3)"/><path d="M61 18h6M61 21h4M54 27h12M54 31h9" stroke="var(--s2)" stroke-width="2" stroke-linecap="round"/></g>',
    };

    function spherePicto(id, base) {
        const style = '--s1:#FFFFFF;--s2:' + mixHex('#FFFFFF', base, .72) + ';--s3:' + mixHex(base, '#0E2841', .5);
        // La silhouette est plus haute que large : cadrage resserré pour qu'elle remplisse la sphère.
        const vb = id === 'zone' ? '15 3 50 74' : '0 0 80 80';
        return '<svg class="sp sp-' + id + '" viewBox="' + vb + '" style="' + style + '" aria-hidden="true">' + SPHERE_PICTOS[id]() + '</svg>';
    }

    // Délai de rebond propre à chaque sphère : elles ne sautent jamais ensemble.
    const SPHERE_DELAYS = [0, .5, 1];

    const firstLine = (label) => String(label || '').split('\n')[0];

    /** Libellés choisis dans une étape, dans l'ordre des règles (sans la racine à choix multiple pré-cochée). */
    function stepPicks(rootId) {
        const sel = pro.qc.selections;
        const out = [];
        nodesForStep(rootId).forEach((n) => {
            if (n.visibilityRule == null && n.selectionType === 'multi') return;
            (sel[n.id] || []).forEach((cid) => {
                const c = n.children.find((x) => x.id === cid);
                if (c) out.push(firstLine(c.label));
            });
        });
        return out;
    }

    /** Résumé court sous la sphère :
     *  - Localisation : le dernier niveau choisi seulement ;
     *  - Pathologie : la pathologie si elle est choisie, sinon le type de pathologie ;
     *  - Patient : tout le profil. */
    function sphereSummary(rootId) {
        const picks = stepPicks(rootId);
        if (!picks.length) return '';
        if (rootId === 'patient') return picks.join(' · ');
        if (rootId === 'path_type') {
            const sel = pro.qc.selections;
            // Nœud pathologie : celui dont les choix ont une fiche (db_id).
            const pathoNode = nodesForStep('path_type').find((n) => n.children.some((c) => c.db_id != null) && (sel[n.id] || []).length);
            const pick = (node) => node && (sel[node.id] || []).map((id) => (node.children.find((c) => c.id === id) || {}).label).filter(Boolean).map(firstLine)[0];
            return pick(pathoNode) || pick(pro.rules.find((n) => n.id === 'path_type')) || picks[0];
        }
        return picks[picks.length - 1];
    }

    function openQcHome() {
        pro.qc = null;
        pro.anat = null;
        proOpen('qc-home');
        $('qh-stage').textContent = '';
        ['qh-cta', 'qc-cta', 'qa-cta'].forEach((id) => { $(id).disabled = true; $(id).textContent = 'Chargement…'; });
        $('qh-mode').disabled = true;
        $('qa-mode').disabled = true;
        document.querySelectorAll('.qh-btn[data-qc-reset]').forEach((b) => { b.hidden = true; });
        initQc().then(() => {
            buildSpheres();
            renderQc(true);
            prefetchAnat();
        }).catch((e) => {
            if (e.message === 'pro-auth') return;
            $('qh-stage').innerHTML = '<div class="pl-empty"><b>Chargement impossible</b>Vérifiez la connexion puis réessayez.</div>';
        });
    }

    function buildSpheres() {
        const stage = $('qh-stage');
        stage.textContent = '';
        const row = document.createElement('div');
        row.className = 'qh-row';
        stage.appendChild(row);
        // La chute d'entrée ne se joue qu'à l'ouverture : proOpen retire la classe dès qu'on quitte l'écran.
        $('view-qc-home').classList.add('drop');
        pro.qc.steps.forEach((step, i) => {
            const cfg = SPHERES[step.node.id] || Object.assign({}, SPHERE_FALLBACK, { name: step.node.title });
            const col = document.createElement('button');
            col.type = 'button';
            col.className = 'qh-col';
            col.dataset.step = step.node.id;
            // Les sphères occupent l'écran : bornées par la hauteur pour garder nom et résumé visibles.
            col.style.setProperty('--size', 'min(' + cfg.size + 'rem, ' + cfg.vh + 'vh)');
            col.style.setProperty('--delay', (SPHERE_DELAYS[i] || 0) + 's');
            col.style.setProperty('--drop', (i * .16) + 's');
            col.style.setProperty('--base', cfg.base);
            col.style.setProperty('--ink', cfg.ink);
            cfg.glass.forEach((g, k) => col.style.setProperty('--g' + (k + 1), g));
            col.innerHTML = '<span class="qh-ground"><span class="qh-shadow"></span><span class="qh-orb"><span class="glass"></span>'
                + '<span class="core">' + (SPHERE_PICTOS[step.node.id] ? spherePicto(step.node.id, cfg.base) : (SPHERE_ICONS[cfg.icon] || ICON.dot)) + '</span></span></span>'
                + '<span class="qh-name"></span><span class="qh-chip"></span>';
            col.querySelector('.qh-name').textContent = cfg.name;
            col.addEventListener('click', () => openSphere(col, step.node.id));
            // Appui maintenu : la sphère reste écrasée tant que le doigt est posé ; doigt glissé hors d'elle = rien ne s'ouvre.
            col.addEventListener('pointerdown', () => col.classList.add('press'));
            ['pointerup', 'pointercancel', 'pointerleave'].forEach((ev) => col.addEventListener(ev, () => col.classList.remove('press')));
            row.appendChild(col);
        });
    }

    function paintSpheres() {
        if (!pro.qc) return;
        $('qh-stage').querySelectorAll('.qh-col').forEach((col) => {
            const id = col.dataset.step;
            const cfg = SPHERES[id] || SPHERE_FALLBACK;
            const text = sphereSummary(id);
            const chip = col.querySelector('.qh-chip');
            // Pathologie : verrouillée tant que la localisation n'est pas complète (la liste en dépend).
            const locked = id === 'path_type' && !text && !locationDone();
            col.classList.toggle('locked', locked);
            chip.classList.toggle('on', !!text);
            chip.textContent = text || (locked ? 'Choisir la localisation d\'abord' : cfg.empty);
        });
    }

    /** Localisation complète : chaque niveau visible du corps a un choix (jusqu'à la localisation précise). */
    function locationDone() {
        if (!pro.qc) return false;
        const levels = anatLevels();
        return levels.length > 1 && levels.every((n) => (pro.qc.selections[n.id] || []).length > 0);
    }

    /** Sphère verrouillée touchée : elle refuse (secousse), la sphère Localisation saute pour montrer où commencer. */
    function refuseSphere(col) {
        if (reducedMotion()) return;
        col.classList.remove('nope');
        void col.offsetWidth;
        col.classList.add('nope');
        setTimeout(() => col.classList.remove('nope'), 600);
        const chip = col.querySelector('.qh-chip');
        chip.classList.remove('flash');
        void chip.offsetWidth;
        chip.classList.add('flash');
        setTimeout(() => jumpSphere($('qh-stage').querySelector('[data-step="zone"]')), 380);
    }

    function jumpSphere(col) {
        if (!col || reducedMotion()) return;
        col.classList.remove('jump');
        void col.offsetWidth;
        col.classList.add('jump');
        setTimeout(() => col.classList.remove('jump'), 720);
    }

    /** Toucher une sphère : elle saute, puis on ouvre son étape (le corps pour la localisation). */
    let sphereBusy = false;
    function openSphere(col, stepId) {
        if (sphereBusy) return;
        if (col.classList.contains('locked')) { refuseSphere(col); return; }
        sphereBusy = true;
        jumpSphere(col);
        setTimeout(() => {
            sphereBusy = false;
            if (stepId === 'zone') openAnat();
            // Pathologie : sur l'écran du corps (image resserrée à gauche), la localisation étant complète.
            else if (stepId === 'path_type' && pro.qc && anatSel('zone')) openAnat('path');
            else if (stepId === 'patient' && pro.qc) openPatient();
            else openQc(stepId);
        }, reducedMotion() ? 0 : 380);
    }

    /** Au retour sur les sphères : la prochaine étape encore vide saute pour attirer l'œil. */
    function nudgeNextSphere() {
        if (!pro.qc) return;
        const next = pro.qc.steps.find((s) => s.node.id !== 'patient' && !stepPicks(s.node.id).length);
        if (next) setTimeout(() => jumpSphere($('qh-stage').querySelector('[data-step="' + next.node.id + '"]')), 350);
    }

    /* ---------- Corps : silhouette schématique, face et dos ----------
     * Coordonnées dans un repère 400 × 410 : face centrée sur x = 100, dos sur x = 300.
     * Chaque partie porte la zone et le segment (identifiants de rules.json) qu'elle désigne.
     * Les membres sont dessinés côté gauche de l'image, puis repris en miroir.
     * Quand les rendus anatomiques existeront, ils remplaceront ce dessin niveau par niveau (ANAT_BOXES garde les cadrages). */
    const ANAT_VIEWBOX = [0, 0, 400, 410];
    const ANAT_ZONE_TINT = { tronc: '#DCE6FA', 'mem-sup': '#DDF1E9', 'mem-inf': '#FBE3D6' };
    const LIMB_PARTS = [
        { zone: 'mem-sup', seg: 'mem-sup-epa', d: 'M56,64a10,10 0 1,0 20,0a10,10 0 1,0 -20,0' },
        { zone: 'mem-sup', seg: null, d: 'M57,70 L71,73 L64,112 L50,110 Z' },
        { zone: 'mem-sup', seg: 'mem-sup-cou', d: 'M50,108 L64,110 L58,162 L46,160 Z' },
        { zone: 'mem-sup', seg: 'mem-sup-poi', d: 'M45,160 L59,162 L60,181 L44,181 Z' },
        { zone: 'mem-sup', seg: 'mem-sup-doi', d: 'M44,181 L60,181 L59,192 Q52,201 45,192 Z' },
        { zone: 'mem-inf', seg: 'mem-inf-cui', d: 'M70,176 L99,184 L95,262 L74,262 Z' },
        { zone: 'mem-inf', seg: 'mem-inf-gen', d: 'M74,262 L95,262 L94,284 L75,284 Z' },
        { zone: 'mem-inf', seg: 'mem-inf-che', d: 'M75,284 L94,284 L91,368 L79,368 Z' },
        { zone: 'mem-inf', seg: 'mem-inf-pie', d: 'M79,368 L91,368 L93,384 Q80,390 68,386 Q70,376 79,368 Z' },
    ];
    const TORSO = {
        haut: 'M92,44 L108,44 L108,56 Q118,57 128,59 L132,108 L68,108 L72,59 Q82,57 92,56 Z',
        milieu: 'M68,108 L132,108 L128,150 L72,150 Z',
        bas: 'M72,150 L128,150 L132,180 Q116,188 100,184 Q84,188 68,180 Z',
    };
    const ANAT_PARTS = (() => {
        const parts = [];
        // Face, puis dos : membres (et leur miroir) d'abord, le tronc par-dessus pour couvrir les jonctions.
        [{ side: 'face', dx: 0, mid: 'tronc-abd' }, { side: 'dos', dx: 200, mid: 'tronc-rac-bas' }].forEach((v) => {
            LIMB_PARTS.forEach((p) => {
                parts.push(Object.assign({}, p, { tf: 'translate(' + v.dx + ',0)' }));
                parts.push(Object.assign({}, p, { tf: 'translate(' + (v.dx + 200) + ',0) scale(-1,1)' }));
            });
            parts.push({ zone: 'tronc', seg: 'tronc-rac-hau', d: TORSO.haut, tf: 'translate(' + v.dx + ',0)' });
            parts.push({ zone: 'tronc', seg: v.mid, d: TORSO.milieu, tf: 'translate(' + v.dx + ',0)' });
            parts.push({ zone: 'tronc', seg: 'tronc-bas', d: TORSO.bas, tf: 'translate(' + v.dx + ',0)' });
            parts.push({ zone: null, seg: null, d: 'M86,26a14,18 0 1,0 28,0a14,18 0 1,0 -28,0', tf: 'translate(' + v.dx + ',0)' });
        });
        return parts;
    })();
    /* Cadrage de chaque zone et segment [x, y, largeur, hauteur], et position de son nom sur le dessin. */
    const ANAT_BOXES = {
        tronc: [50, 34, 300, 160],
        'mem-sup': [-40, 40, 175, 165],
        'mem-inf': [30, 170, 165, 224],
        'tronc-rac-hau': [55, 32, 290, 86],
        'tronc-rac-bas': [255, 96, 90, 64],
        'tronc-abd': [55, 96, 90, 64],
        'tronc-bas': [55, 140, 290, 54],
        'mem-sup-epa': [38, 42, 62, 48],
        'mem-sup-cou': [26, 98, 58, 74],
        'mem-sup-poi': [28, 150, 48, 42],
        'mem-sup-doi': [30, 170, 44, 36],
        'mem-inf-cui': [52, 168, 66, 104],
        'mem-inf-gen': [58, 248, 54, 50],
        'mem-inf-che': [56, 276, 58, 104],
        'mem-inf-pie': [56, 352, 56, 44],
    };
    /* Pastilles sur le dessin : point d'accroche [x, y] dans le repère 400 × 410 et côté où pose la pastille.
       middle : centrée sur le point ; start : commence au point ; end : finit au point. */
    const ANAT_PIN_POS = {
        tronc: [100, 128, 'middle'], 'mem-sup': [57, 136, 'middle'], 'mem-inf': [85, 322, 'middle'],
        'tronc-rac-hau': [100, 86, 'middle'], 'tronc-abd': [100, 130, 'middle'], 'tronc-rac-bas': [300, 130, 'middle'], 'tronc-bas': [100, 168, 'middle'],
        'mem-sup-epa': [52, 58, 'end'], 'mem-sup-cou': [43, 136, 'end'], 'mem-sup-poi': [41, 172, 'end'], 'mem-sup-doi': [41, 192, 'end'],
        'mem-inf-cui': [130, 222, 'start'], 'mem-inf-gen': [130, 273, 'start'], 'mem-inf-che': [130, 326, 'start'], 'mem-inf-pie': [134, 382, 'start'],
    };
    const SVG_NS = 'http://www.w3.org/2000/svg';
    const ANAT_ROOT = 'zone';
    /* Rendus anatomiques (Z-Anatomy / BodyParts3D) : scenes.json donne, par segment ou localisation, l'image,
       la place des pastilles (fractions de l'image) et le calque bleu de chaque structure. */
    const ANAT_URL = @json(asset('pharma-app/anatomy')) + '/';
    let anatScenes = null;
    function loadAnatScenes() {
        if (!anatScenes) {
            anatScenes = fetch(ANAT_URL + 'scenes.json', { cache: 'no-cache' })
                .then((r) => (r.ok ? r.json() : {}))
                .catch(() => ({}));
        }
        return anatScenes;
    }

    function openAnat(mode) {
        if (!pro.qc) return;
        proOpen('qc-anat');
        const canvas = $('qa-canvas');
        canvas.textContent = '';
        // Tant que scenes.json n'est pas là, rien du dessin schématique (ancien croquis face / dos) : il ne sert que de secours.
        canvas.classList.add('booting');
        const svgEl = document.createElementNS(SVG_NS, 'svg');
        svgEl.setAttribute('viewBox', ANAT_VIEWBOX.join(' '));
        svgEl.setAttribute('preserveAspectRatio', 'xMidYMid meet');
        const parts = ANAT_PARTS.map((p) => {
            const el = document.createElementNS(SVG_NS, 'path');
            el.setAttribute('d', p.d);
            el.setAttribute('transform', p.tf);
            el.setAttribute('class', 'qa-part');
            el.addEventListener('click', () => pickPart(p));
            svgEl.appendChild(el);
            return { def: p, el };
        });
        [['FACE', 100], ['DOS', 300]].forEach(([t, x]) => {
            const tx = document.createElementNS(SVG_NS, 'text');
            tx.setAttribute('x', x);
            tx.setAttribute('y', 404);
            tx.setAttribute('text-anchor', 'middle');
            tx.setAttribute('class', 'qa-view');
            tx.textContent = t;
            svgEl.appendChild(tx);
        });
        canvas.appendChild(svgEl);
        // Rendu anatomique par-dessus le dessin, calque de la structure choisie, pastilles, mention des sources.
        const scene = document.createElement('div');
        scene.className = 'qa-scene';
        scene.innerHTML = '<img class="base" alt="" draggable="false"><img class="ov" alt="" draggable="false">';
        const pins = document.createElement('div');
        pins.className = 'qa-pins';
        const credit = document.createElement('div');
        credit.className = 'qa-credit';
        const loading = document.createElement('div');
        loading.className = 'qa-loading';
        loading.textContent = 'Chargement…';
        canvas.appendChild(loading);
        const up = document.createElement('button');
        up.type = 'button';
        up.className = 'qa-up';
        up.setAttribute('aria-label', 'Niveau précédent');
        up.innerHTML = ICON.left + '<span>Retour</span>';
        up.addEventListener('click', anatUp);
        // Pathologie : image de la fiche mémo dans le cadre.
        const photo = document.createElement('div');
        photo.className = 'qa-photo';
        photo.innerHTML = '<img alt="" draggable="false">';
        // Repère d'orientation, en bas à gauche : silhouette au trait (face, dos, profil) et cadre de la zone affichée.
        const mini = document.createElement('div');
        mini.className = 'qa-mini';
        mini.innerHTML = '<div class="fig">'
            + ['face', 'dos', 'droit', 'gauche'].map((v) => '<img class="v-' + v + '" alt="" draggable="false" src="' + ANAT_URL + 'mini/' + v + '.png">').join('')
            + '<span class="box"></span></div><span class="lab"></span>';
        canvas.append(scene, pins, credit, up, photo, mini);
        pro.anat = {
            svg: svgEl, parts, scene, pins, credit, up, photo, mini, vb: ANAT_VIEWBOX.slice(), anim: null, focus: null,
            scenes: {}, sceneId: null, moving: false, mode: 'loc', pathKey: null,
        };
        pro.anat.pathFrom = 'sphere';
        setAnatMode(mode === 'path' ? 'path' : 'loc', true);
        loadAnatScenes().then((d) => {
            if (!pro.anat) return;
            pro.anat.scenes = (d && d.scenes) || {};
            credit.textContent = (d && d.credit) || '';
            renderAnat();
            canvas.classList.remove('booting');
        });
        renderAnat();
    }

    /** Dès l'écran des sphères : scenes.json et l'image du corps entier, pour que la localisation s'ouvre sans attente. */
    function prefetchAnat() {
        loadAnatScenes().then((d) => {
            const sc = d && d.scenes && d.scenes.corps;
            if (sc) new Image().src = ANAT_URL + sc.img;
        });
    }

    const anatSel = (nodeId) => ((pro.qc.selections[nodeId] || [])[0] || null);

    /** Niveaux du corps encore visibles, dans l'ordre : zone, segment, localisation, localisation précise. */
    function anatLevels() {
        const sel = pro.qc.selections;
        return nodesForStep(ANAT_ROOT).filter((n) => isNodeVisible(n, sel));
    }

    function choiceOk(nodeId, childId) {
        const node = pro.rules.find((n) => n.id === nodeId);
        const child = node && node.children.find((c) => c.id === childId);
        return !!(child && isChildVisible(child, pro.qc.selections));
    }

    function pickPart(p) {
        if (!p.zone) return;
        const zone = anatSel('zone');
        if (p.zone !== zone) {
            if (choiceOk('zone', p.zone)) applyAnat('zone', p.zone, true);
            return;
        }
        if (p.seg && p.seg !== anatSel('segment') && choiceOk('segment', p.seg)) applyAnat('segment', p.seg, true);
    }

    /** Un choix sur le corps, une pastille ou la liste. Toucher à nouveau le choix en cours le retire (sauf keepIfSelected).
     * On reste sur l'écran : c'est le pharmacien qui choisit d'aller à la pathologie ou de revenir aux sphères. */
    function applyAnat(nodeId, childId, keepIfSelected) {
        const cur = pro.qc.selections[nodeId] || [];
        if (cur.includes(childId)) {
            // Second toucher sur le choix en cours : on le retire, et avec lui les niveaux suivants.
            if (!keepIfSelected) clearAnatFrom(nodeId);
            return;
        }
        pro.qc.selections = toggleSelection(pro.rules, pro.qc.selections, nodeId, childId);
        renderQc();
    }

    /** Bouton du cadre : on retire le choix le plus profond, l'image revient au niveau d'avant. */
    function anatUp() {
        const sel = pro.qc.selections;
        const done = anatLevels().filter((n) => (sel[n.id] || []).length);
        if (done.length) clearAnatFrom(done[done.length - 1].id);
    }

    $('qa-path').addEventListener('click', () => enterPath());
    $('qa-q-up').addEventListener('click', () => pathUp());
    $('qa-home').addEventListener('click', () => proBack());

    /** Revenir à un niveau : on retire ce choix, les niveaux suivants tombent avec lui. */
    function clearAnatFrom(nodeId) {
        const draft = Object.assign({}, pro.qc.selections);
        delete draft[nodeId];
        pro.qc.selections = pruneInvalid(pro.rules, draft);
        renderQc();
    }

    /** Scène rendue pour l'état courant : la plus précise disponible (localisation, segment, zone, corps entier). */
    function currentScene() {
        const a = pro.anat;
        const loc = anatSel('localisation');
        const seg = anatSel('segment');
        const zone = anatSel('zone');
        if (loc && a.scenes[loc]) return loc;
        if (seg && a.scenes[seg]) return seg;
        if (zone && a.scenes[zone]) return zone;
        if (!zone && a.scenes.corps) return 'corps';
        return null;
    }

    /** Niveau dont on montre les pastilles : le premier encore vide, sinon le dernier (pour voir le choix fait). */
    function pinLevel() {
        const sel = pro.qc.selections;
        const levels = anatLevels();
        return levels.find((n) => !(sel[n.id] || []).length) || levels[levels.length - 1] || null;
    }

    function renderAnat() {
        const a = pro.anat;
        if (!a || !pro.qc) return;
        const zone = anatSel('zone');
        const seg = anatSel('segment');

        a.parts.forEach(({ def, el }) => {
            const cls = ['qa-part'];
            if (def.zone) cls.push('pick');
            if (!zone) { if (def.zone) cls.push('zone'); }
            else if (def.zone === zone) {
                if (seg && def.seg === seg) cls.push('on');
                else cls.push('zone');
                if (seg && def.seg !== seg) cls.push('dim');
            } else cls.push('dim');
            el.setAttribute('class', cls.join(' '));
            el.style.setProperty('--zone-soft', ANAT_ZONE_TINT[def.zone] || '#EAE3D8');
        });

        const focus = (seg && ANAT_BOXES[seg]) ? seg : (zone && ANAT_BOXES[zone] ? zone : null);
        if (focus !== a.focus) { a.focus = focus; zoomAnat(focus ? anatFrame(focus, focus === seg) : ANAT_VIEWBOX); }

        // Sans zone, plus de localisation à garder à gauche : retour au corps entier.
        if (a.mode === 'path' && !zone) setAnatMode('loc');
        paintScene();
        buildPins();
        document.querySelectorAll('#view-qc-anat .qa-stickies').forEach((el) => el.remove());
        if (a.mode === 'path') renderPathSide(); else renderAnatSide();
        paintPathPhoto();
        a.up.hidden = !zone;
        $('qa-foot').hidden = !zone;
    }

    /** Image rendue : fondu à chaque changement de scène, calque bleu de la structure choisie. */
    function paintScene() {
        const a = pro.anat;
        const sid = currentScene();
        const sc = sid ? a.scenes[sid] : null;
        const base = a.scene.querySelector('.base');
        const ov = a.scene.querySelector('.ov');
        a.scene.classList.toggle('on', !!sc);
        paintMini(sc);
        a.credit.classList.toggle('on', !!sc);
        $('qa-canvas').classList.toggle('photo', !!sc);
        if (sid !== a.sceneId) {
            // Changement d'angle de caméra (face → dos, face → côté…) : l'image tourne au lieu de zoomer.
            const prev = a.sceneId ? a.scenes[a.sceneId] : null;
            let turn = 0;
            if (prev && sc && prev.az != null && sc.az != null) {
                const d = ((sc.az - prev.az + 540) % 360) - 180;
                if (Math.abs(d) >= 60) turn = d === -180 || d > 0 ? 1 : -1;
            }
            a.sceneId = sid;
            ov.classList.remove('on');
            // Sens du mouvement : on s'enfonce (zoom avant) ou on remonte (zoom arrière).
            const depth = anatLevels().filter((n) => (pro.qc.selections[n.id] || []).length).length;
            const deeper = depth >= (a.depth || 0);
            a.depth = depth;
            if (sc) swapImage(base, ANAT_URL + sc.img, deeper, turn);
            else base.classList.remove('ready');
            if (sc) Object.values(a.scenes).forEach((other) => { if (other.from === sid) new Image().src = ANAT_URL + other.img; });
        }
        // Structure choisie (ou localisation choisie sur la vue d'ensemble) : son calque bleu par-dessus.
        let picked = null;
        if (sc && sc.overlays) {
            Object.values(pro.qc.selections).flat().forEach((cid) => { if (sc.overlays[cid]) picked = sc.overlays[cid]; });
        }
        if (picked) {
            if (ov.getAttribute('src') !== ANAT_URL + picked) { ov.classList.remove('on'); ov.onload = () => ov.classList.add('on'); ov.src = ANAT_URL + picked; }
            else ov.classList.add('on');
        } else ov.classList.remove('on');
    }

    /**
     * Passage d'une image à l'autre.
     * En descendant : l'ancienne image reste au-dessus (copie) et grossit en s'effaçant pendant que la nouvelle
     * apparaît déjà dessous, à 70 % puis pleine : le cadre n'est jamais vide. Si la nouvelle tarde, l'ancienne
     * reste immobile jusqu'à son arrivée.
     * En remontant : l'ancienne rapetisse en s'effaçant, la nouvelle arrive en se réduisant.
     * Image qui tarde : reflet qui balaie le cadre et « Chargement… » ; les pastilles n'apparaissent qu'une fois l'image là.
     */
    let swapSeq = 0;
    function swapImage(base, url, deeper, turn) {
        const a = pro.anat;
        const canvas = $('qa-canvas');
        const seq = ++swapSeq;
        const hadImage = base.classList.contains('ready');
        const instant = reducedMotion() || !hadImage;
        // Vue d'un autre côté du corps : les deux images sont deux faces d'un cube qui pivote autour de l'axe vertical.
        const turning = !!turn && !instant;
        canvas.classList.toggle('turning', turning);
        if (turning) {
            canvas.style.setProperty('--qa-half', Math.round(Math.min(canvas.clientWidth, canvas.clientHeight) / 2) + 'px');
            canvas.style.setProperty('--qa-rot-in', (turn * 90) + 'deg');
            canvas.style.setProperty('--qa-rot-out', (-turn * 90) + 'deg');
            setTimeout(() => { if (seq === swapSeq) canvas.classList.remove('turning'); }, 1400);
        }
        canvas.style.setProperty('--qa-out', deeper ? '1.08' : '.92');
        canvas.style.setProperty('--qa-in', deeper ? '.96' : '1.08');
        a.pins.classList.remove('enter');
        a.scene.querySelectorAll('.ghost').forEach((g) => g.remove());
        const slow = setTimeout(() => { if (seq === swapSeq) canvas.classList.add('loading'); }, 250);

        // Copie de l'image actuelle, posée au-dessus, qui part en grossissant une fois la nouvelle prête.
        let ghost = null;
        if ((deeper || turning) && hadImage && !instant) {
            ghost = base.cloneNode();
            ghost.className = 'ghost';
            ghost.removeAttribute('id');
            base.after(ghost);
        }
        canvas.classList.toggle('deeper', !!ghost && !turning);
        const show = () => {
            if (seq !== swapSeq) return;
            clearTimeout(slow);
            canvas.classList.remove('loading');
            base.classList.remove('out');
            base.classList.add(ghost ? 'pre-in' : 'pre');
            void base.offsetWidth;
            // Les pastilles se placent (et se montrent) une fois l'image marquée prête : placePins les masque avant.
            const revealPins = () => {
                placePins();
                void a.pins.offsetWidth;
                a.pins.classList.add('enter');
                // Une fois entrées, les pastilles ne rejouent pas l'animation à chaque choix sur la même image.
                setTimeout(() => { if (seq === swapSeq) a.pins.classList.remove('enter'); }, 1100);
            };
            if (ghost) {
                // L'état de départ (70 %, réduite) doit être peint avant de lancer la montée, sinon elle saute à 100 %.
                const g = ghost;
                requestAnimationFrame(() => requestAnimationFrame(() => {
                    if (seq !== swapSeq) return;
                    base.classList.remove('pre-in');
                    base.classList.add('ready');
                    g.classList.add('leave');
                    // Pendant une rotation, les pastilles attendent que la nouvelle face soit de front.
                    if (turning) setTimeout(() => { if (seq === swapSeq) revealPins(); }, 720);
                    else revealPins();
                }));
                setTimeout(() => g.remove(), 1100);
            } else {
                base.classList.remove('pre', 'pre-in');
                base.classList.add('ready');
                revealPins();
            }
        };
        const load = () => {
            if (seq !== swapSeq) return;
            base.onload = show;
            base.onerror = () => { clearTimeout(slow); canvas.classList.remove('loading'); if (ghost) ghost.remove(); };
            base.src = url;
            if (base.complete && base.naturalWidth) show();
        };
        if (ghost) {
            // La nouvelle image se charge sous la copie : rien ne disparaît avant qu'elle soit là.
            base.classList.remove('ready');
            base.classList.add('pre-in');
            load();
        } else {
            base.classList.remove('ready');
            base.classList.add('out');
            setTimeout(load, instant ? 0 : 230);
        }
    }

    /** Repère : la silhouette du côté vu, le cadre (quatre coins) sur la zone que montre l'image. */
    const MINI_LABELS = { face: 'Face', dos: 'Dos', droit: 'Profil droit', gauche: 'Profil gauche' };
    // Angle de chaque silhouette (même repère que az des scènes : 0 face, 90 côté droit, 180 dos, -90 côté gauche).
    const MINI_AZ = { face: 0, droit: 90, dos: 180, gauche: -90 };
    const miniAt = (az) => ({ 0: 'face', 90: 'droit', 180: 'dos', '-90': 'gauche' })[((az % 360) + 540) % 360 - 180 === -180 ? 180 : ((az % 360) + 540) % 360 - 180];

    /** Repère d'orientation. Quand la vue change, la silhouette tourne jusqu'à la nouvelle : quart de tour par
     * quart de tour (face → profil → dos), en basculant vers l'arrière pour la vue de dessus ; le cadre suit ensuite. */
    function paintMini(sc) {
        const m = pro.anat.mini;
        const info = sc && sc.mini;
        m.classList.toggle('on', !!info);
        if (!info) return;
        const fig = m.querySelector('.fig');
        const box = m.querySelector('.box');
        const lab = m.querySelector('.lab');
        const show = (v) => fig.querySelectorAll('img').forEach((img) => img.classList.toggle('on', img.classList.contains('v-' + v)));
        const frame = () => {
            const [x0, y0, x1, y1] = info.box;
            // Un cadre trop petit ne se verrait plus : au moins 9 % de large et 5 % de haut, centré sur la zone.
            const w = Math.max(x1 - x0, .09);
            const h = Math.max(y1 - y0, .05);
            box.style.left = ((x0 + x1) / 2 - w / 2) * 100 + '%';
            box.style.top = ((y0 + y1) / 2 - h / 2) * 100 + '%';
            box.style.width = w * 100 + '%';
            box.style.height = h * 100 + '%';
        };
        const label = info.top ? 'Dessus' : MINI_LABELS[info.v];
        const prevV = m.dataset.v;
        const prevTop = m.dataset.top === '1';
        m.dataset.v = info.v;
        m.dataset.top = info.top ? '1' : '';
        const token = (m._turn = (m._turn || 0) + 1);
        // Étapes : [axe, sens, silhouette affichée après l'étape].
        const steps = [];
        if (prevV && prevV !== info.v) {
            const d = ((MINI_AZ[info.v] - MINI_AZ[prevV] + 540) % 360) - 180;
            const sgn = d === -180 || d > 0 ? 1 : -1;
            for (let k = 1; k <= Math.round(Math.abs(d) / 90); k++) steps.push(['Y', sgn, miniAt(MINI_AZ[prevV] + sgn * 90 * k)]);
        }
        if (prevV && prevTop !== !!info.top) steps.push(['X', info.top ? 1 : -1, info.v]);
        if (!steps.length || reducedMotion() || !fig.animate) {
            fig.getAnimations && fig.getAnimations().forEach((an) => an.cancel());
            fig.classList.remove('turning');
            show(info.v);
            frame();
            lab.textContent = label;
            box.style.opacity = '';
            return;
        }
        fig.classList.add('turning');
        box.style.opacity = '0';
        const T = steps.length > 1 ? 190 : 240;
        const rot = (ax, deg) => 'rotate' + ax + '(' + deg + 'deg)';
        (async () => {
            for (const [ax, sgn, v] of steps) {
                // Rotation Y : même sens que la grande image (az qui augmente → le bord gauche vient vers nous).
                const out = ax === 'Y' ? -sgn * 90 : sgn * 90;
                await fig.animate([{ transform: rot(ax, 0) }, { transform: rot(ax, out) }], { duration: T, easing: 'ease-in', fill: 'forwards' }).finished.catch(() => {});
                if (token !== m._turn) return;
                show(v);
                await fig.animate([{ transform: rot(ax, -out) }, { transform: rot(ax, 0) }], { duration: T, easing: 'ease-out', fill: 'forwards' }).finished.catch(() => {});
                if (token !== m._turn) return;
            }
            fig.getAnimations().forEach((an) => an.cancel());
            fig.classList.remove('turning');
            lab.textContent = label;
            frame();
            box.style.opacity = '';
        })();
    }

    /** Une pastille par choix du niveau courant, posée sur l'image ou le dessin ; sans position connue, rangée en bas. */
    function buildPins() {
        const a = pro.anat;
        const node = pinLevel();
        const sel = pro.qc.selections;
        a.pins.textContent = '';
        a.pinItems = [];
        if (!node) return;
        const sid = currentScene();
        const sc = sid ? a.scenes[sid] : null;
        const row = document.createElement('div');
        row.className = 'qa-pinrow';
        node.children.filter((c) => isChildVisible(c, sel)).forEach((c) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'qa-pin' + ((sel[node.id] || []).includes(c.id) ? ' on' : '');
            b.dataset.id = c.id;
            b.textContent = firstLine(c.label);
            b.addEventListener('click', () => applyAnat(node.id, c.id));
            let pos = null;
            // free : place choisie à la main (vue de dos, genou entier…), sans point posé sur une structure.
            if (sc && sc.pills && sc.pills[c.id]) pos = { kind: 'img', at: sc.pills[c.id], side: (sc.free || []).includes(c.id) ? 'middle' : 'dot', behind: (sc.behind || []).includes(c.id) };
            else if (!sc && ANAT_PIN_POS[c.id]) pos = { kind: 'svg', at: ANAT_PIN_POS[c.id], side: ANAT_PIN_POS[c.id][2] };
            b.style.setProperty('--i', a.pinItems.length + row.children.length);
            if (pos) {
                const dot = pos.side === 'dot' ? document.createElement('span') : null;
                if (dot) { dot.className = 'qa-dot' + (b.classList.contains('on') ? ' on' : '') + (pos.behind ? ' behind' : ''); a.pins.appendChild(dot); }
                a.pins.appendChild(b);
                a.pinItems.push({ b, dot, pos });
            } else row.appendChild(b);
        });
        if (row.children.length) a.pins.appendChild(row);
        placePins();
    }

    /** Coordonnées écran des pastilles. Pendant un zoom elles sont masquées, puis replacées à l'arrivée.
     * Sur une image, chaque pastille part vers le bord le plus proche de son point (gauche ou droite),
     * reliée à lui par un trait : les points peuvent être serrés sans que les étiquettes se cachent. */
    function placePins() {
        const a = pro.anat;
        if (!a || !a.pinItems) return;
        const W = a.pins.clientWidth;
        const H = a.pins.clientHeight;
        if (!W || !H) return;
        a.pins.classList.toggle('moving', a.moving);
        const base = a.scene.querySelector('.base');
        const side = Math.min(W, H);
        const vb = a.target || a.vb;
        const k = Math.min(W / vb[2], H / vb[3]);
        const GAP = 34;
        // Écart vertical minimal entre deux étiquettes : assez pour qu'on les lise comme deux choix distincts.
        const SPACE = 20;
        const groups = { left: [], right: [], free: [] };
        const scn = a.scenes && a.sceneId ? a.scenes[a.sceneId] : null;
        const edge = scn && scn.edge;
        a.pinItems.forEach((it) => {
            const { b, dot, pos } = it;
            let x;
            let y;
            if (pos.kind === 'img') {
                // Image carrée en « contain » : même cadre que la balise img.
                x = (W - side) / 2 + pos.at[0] * side;
                y = (H - side) / 2 + pos.at[1] * side;
                b.hidden = !base.classList.contains('ready');
            } else {
                x = (W - vb[2] * k) / 2 + (pos.at[0] - vb[0]) * k;
                y = (H - vb[3] * k) / 2 + (pos.at[1] - vb[1]) * k;
            }
            b.classList.remove('wrap');
            let w = b.offsetWidth;
            let h = b.offsetHeight;
            it.x = x;
            it.y = y;
            it.w = w;
            it.h = h;
            it.top = y - h / 2;
            if (pos.side === 'dot') {
                dot.style.left = x + 'px';
                dot.style.top = y + 'px';
                dot.hidden = b.hidden;
                it.dir = x < W / 2 ? 'left' : 'right';
                // Étiquette longue qui ne tient pas de son côté : elle passe de l'autre, sinon elle couvrirait son propre point.
                const fitsLeft = x - GAP - w >= 8;
                const fitsRight = x + GAP + w <= W - 8;
                if (it.dir === 'left' && !fitsLeft && fitsRight) it.dir = 'right';
                else if (it.dir === 'right' && !fitsRight && fitsLeft) it.dir = 'left';
                it.left = it.dir === 'left' ? x - GAP - w : x + GAP;
                // Scène « edge » : l'étiquette sort de la silhouette (contour de l'image autour de sa hauteur), si la place le permet,
                // au besoin de l'autre côté.
                if (edge && pos.kind === 'img') {
                    const ox = (W - side) / 2;
                    const oy = (H - side) / 2;
                    const rows = edge.filter((r, k) => r && Math.abs(oy + ((k + .5) / edge.length) * side - y) < h * .9 + 10);
                    if (rows.length) {
                        const xl = ox + Math.min(...rows.map((r) => r[0])) * side - 14;
                        const br = ox + Math.max(...rows.map((r) => r[1])) * side + 14;
                        const fit = () => ({ L: xl - w >= 8, R: br + w <= W - 8 });
                        let f = fit();
                        const own = () => (it.dir === 'left' ? f.L : f.R);
                        // Trop longue pour sortir de son côté : on la passe sur deux lignes et on réessaie.
                        if (!own()) {
                            b.classList.add('wrap');
                            w = b.offsetWidth;
                            h = b.offsetHeight;
                            it.w = w;
                            it.h = h;
                            it.top = y - h / 2;
                            f = fit();
                        }
                        // Toujours pas : de son côté collée au bord du cadre si elle ne mord que peu sur l'image,
                        // sinon de l'autre côté si elle y tient dehors.
                        const over = it.dir === 'left' ? w + 8 - xl : br + w - (W - 8);
                        if (!own() && over > 48 && (it.dir === 'left' ? f.R : f.L)) it.dir = it.dir === 'left' ? 'right' : 'left';
                        if (it.dir === 'left') it.left = f.L ? Math.min(x - GAP - w, xl - w) : 8;
                        else it.left = f.R ? Math.max(x + GAP, br) : W - 8 - w;
                    }
                }
                // Structure située derrière (rachis vu de face…) : étiquette un peu plus écartée, hors du corps.
                if (pos.behind) it.left = Math.max(12, Math.min(W - w - 12, it.dir === 'left' ? x - GAP - 56 - w : x + GAP + 56));
                groups[it.dir].push(it);
            } else {
                if (pos.side === 'start') it.left = x;
                else if (pos.side === 'end') it.left = x - w;
                else it.left = x - w / 2;
                groups.free.push(it);
            }
            it.left = Math.max(8, Math.min(W - w - 8, it.left));
        });
        // Dans chaque colonne, les étiquettes qui se chevauchent descendent ; on recentre ensuite le paquet sur ses points.
        const settle = (list, sameColumn) => {
            list.sort((p, q) => p.top - q.top);
            list.forEach((p, i) => {
                for (let j = 0; j < i; j++) {
                    const q = list[j];
                    const overlapX = sameColumn || (p.left < q.left + q.w + 6 && q.left < p.left + p.w + 6);
                    if (overlapX && p.top < q.top + q.h + SPACE) p.top = q.top + q.h + SPACE;
                }
            });
            if (sameColumn && list.length > 1) {
                const want = list.reduce((m, p) => m + p.y, 0) / list.length;
                const have = list.reduce((m, p) => m + p.top + p.h / 2, 0) / list.length;
                list.forEach((p) => { p.top += want - have; });
            }
            const minTop = 8;
            const shift = list.length ? Math.max(0, minTop - Math.min(...list.map((p) => p.top))) : 0;
            list.forEach((p) => { p.top = Math.min(H - p.h - 8, p.top + shift); });
        };
        settle(groups.left, true);
        settle(groups.right, true);
        settle(groups.free, false);
        // Une étiquette ne doit cacher ni le point d'une autre, ni une autre étiquette : sinon on la monte ou la descend
        // jusqu'à la place libre la plus proche.
        const shown = a.pinItems.filter((it) => !it.b.hidden && it.left != null);
        const dots = shown.filter((it) => it.pos.side === 'dot');
        const R = 9;
        const clash = (p, top) => {
            if (top < 8 || top + p.h > H - 8) return true;
            // Aucun point, le sien compris (une étiquette trop longue pour les deux côtés peut sinon le recouvrir).
            if (dots.some((d) => d.x > p.left - R && d.x < p.left + p.w + R && d.y > top - R && d.y < top + p.h + R)) return true;
            return shown.some((q) => q !== p && p.left < q.left + q.w + SPACE && q.left < p.left + p.w + SPACE && top < q.top + q.h + SPACE - 2 && q.top < top + p.h + SPACE - 2);
        };
        shown.forEach((p) => {
            if (!clash(p, p.top)) return;
            const tries = [];
            dots.forEach((d) => tries.push(d.y - R - p.h, d.y + R));
            shown.forEach((q) => { if (q !== p) tries.push(q.top - p.h - SPACE, q.top + q.h + SPACE); });
            const ok = tries.filter((t) => !clash(p, t)).sort((u, v) => Math.abs(u - p.top) - Math.abs(v - p.top));
            if (ok.length) p.top = ok[0];
        });
        a.pinItems.forEach((p) => {
            if (p.left == null) return;
            p.b.style.left = p.left + 'px';
            p.b.style.top = p.top + 'px';
        });
        // Traits du point à l'étiquette.
        let lines = a.pins.querySelector('.qa-lines');
        if (!lines) {
            lines = document.createElementNS(SVG_NS, 'svg');
            lines.setAttribute('class', 'qa-lines');
            a.pins.prepend(lines);
        }
        lines.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
        lines.textContent = '';
        // Pathologie : on zoome sur le point choisi (origine du zoom = ce point, dans le cadre resserré).
        const canvasEl = $('qa-canvas');
        const picked = a.pinItems.find((it) => it.b.classList.contains('on') && it.pos.kind === 'img');
        if (picked) { canvasEl.style.setProperty('--px', picked.x + 'px'); canvasEl.style.setProperty('--py', picked.y + 'px'); }
        else { canvasEl.style.removeProperty('--px'); canvasEl.style.removeProperty('--py'); }
        canvasEl.style.setProperty('--pz', picked ? '1.45' : '1');
        groups.left.concat(groups.right).forEach((p) => {
            if (p.b.hidden) return;
            const ex = p.dir === 'left' ? p.left + p.w : p.left;
            const ln = document.createElementNS(SVG_NS, 'path');
            ln.setAttribute('d', 'M' + p.x + ',' + p.y + ' L' + (p.dir === 'left' ? ex + 10 : ex - 10) + ',' + (p.top + p.h / 2) + ' L' + ex + ',' + (p.top + p.h / 2));
            ln.setAttribute('class', (p.b.classList.contains('on') ? 'on' : '') + (p.pos.behind ? ' behind' : ''));
            lines.appendChild(ln);
        });
    }
    window.addEventListener('resize', () => placePins());

    function renderAnatSide() {
        const sel = pro.qc.selections;
        const levels = anatLevels();
        const crumbs = $('qa-crumbs');
        crumbs.textContent = '';
        const crumb = (text, on, action) => {
            if (crumbs.children.length) { const s = document.createElement('span'); s.className = 'sep'; s.textContent = '›'; crumbs.appendChild(s); }
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'qa-crumb' + (on ? ' on' : '');
            b.textContent = text;
            b.addEventListener('click', action);
            crumbs.appendChild(b);
        };
        crumb('Corps entier', !anatSel('zone'), () => clearAnatFrom('zone'));
        levels.forEach((n) => {
            const cid = (sel[n.id] || [])[0];
            const c = cid && n.children.find((x) => x.id === cid);
            if (c) crumb(firstLine(c.label), false, () => clearAnatFrom(n.id));
        });

        const list = $('qa-list');
        list.textContent = '';
        const current = pinLevel();
        if (!current) return;
        $('qa-q').textContent = current.title;
        current.children.filter((c) => isChildVisible(c, sel)).forEach((c) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'qa-opt' + ((sel[current.id] || []).includes(c.id) ? ' on' : '');
            b.innerHTML = '<span class="dot"></span><span></span>';
            b.lastChild.textContent = c.label;
            // Au niveau des zones, la pastille reprend la teinte de la zone sur le dessin.
            if (current.id === 'zone' && ANAT_ZONE_TINT[c.id]) b.querySelector('.dot').style.background = ANAT_ZONE_TINT[c.id];
            b.addEventListener('click', () => applyAnat(current.id, c.id));
            list.appendChild(b);
        });
        list.scrollTop = 0;
    }

    /* =====================================================================
     * PATHOLOGIE — même écran que le corps : l'image se resserre à gauche, la droite devient le choix.
     * Niveaux : type (traumato / rhumato / neuro) → pathologie (liste filtrée par la localisation et le type)
     * → « Préciser » (temporalité, douleur, trophique : facultatifs, sur un seul écran).
     * Fil d'Ariane commun (localisation en bleu, pathologie à la couleur du type) ; chaque élément ramène à son niveau.
     * ===================================================================== */

    const PATH_TYPE_COLORS = {
        traumato: { c: '#F66C6D', t: '#383449' },
        rhumato: { c: '#25C2C4', t: '#124459' },
        neuro: { c: '#C372DB', t: '#2F355D' },
    };
    const typeColor = (id) => PATH_TYPE_COLORS[id] || { c: '#36B6FF', t: '#154263' };

    /** Le nœud des pathologies visible pour la zone choisie (ses choix portent un db_id : une fiche mémo). */
    /** Libellé de la pathologie choisie, ou chaîne vide. */
    function pathologyLabel() {
        if (!pro.qc) return '';
        const patho = pathologyNode();
        const id = patho && (pro.qc.selections[patho.id] || [])[0];
        const c = id && patho.children.find((x) => x.id === id);
        return c ? c.label : '';
    }

    function pathologyNode() {
        const sel = pro.qc.selections;
        // Règle du nœud seule (la zone) : ses choix dépendent aussi du type, qu'on n'a pas encore à ce stade.
        return pro.rules.find((n) => n.id !== 'path_type' && n.children.some((c) => c.db_id != null) && evaluateRule(n.visibilityRule, sel)) || null;
    }

    /** Critères facultatifs de « Préciser » : les autres nœuds de l'étape pathologie, visibles. */
    function refineNodes() {
        const sel = pro.qc.selections;
        const patho = pathologyNode();
        return nodesForStep('path_type').filter((n) => n.id !== 'path_type' && (!patho || n.id !== patho.id)
            && !n.children.some((c) => c.db_id != null) && isNodeVisible(n, sel) && n.children.some((c) => isChildVisible(c, sel)));
    }

    /**
     * Toutes les pathologies possibles ici, tous types confondus : un choix est retenu s'il serait visible
     * avec l'un des types (traumato, rhumato, neuro). On ne choisit plus le type d'abord : il vient avec la pathologie.
     */
    function pathChoices() {
        const sel = pro.qc.selections;
        const patho = pathologyNode();
        const tn = pro.rules.find((n) => n.id === 'path_type');
        if (!patho || !tn) return [];
        const out = [];
        tn.children.forEach((t) => {
            const as = Object.assign({}, sel, { path_type: [t.id] });
            patho.children.forEach((c) => { if (isChildVisible(c, as)) out.push({ c, t }); });
        });
        return out;
    }

    /** Niveau courant : 'patho' (liste de toutes les pathologies), 'refine' (Préciser), ou 'type' si aucune pathologie n'existe ici. */
    function pathLevel() {
        const sel = pro.qc.selections;
        const patho = pathologyNode();
        if (patho && (sel[patho.id] || []).length) return 'refine';
        if (pathChoices().length) return 'patho';
        return (sel.path_type || []).length ? 'refine' : 'type';
    }
    const PATH_DEPTH = { type: 0, patho: 0, refine: 1 };

    function setAnatMode(mode, instant) {
        const a = pro.anat;
        if (!a) return;
        a.mode = mode;
        a.pathKey = null;
        const body = document.querySelector('#view-qc-anat .qa-body');
        const canvas = $('qa-canvas');
        $('qa-title').textContent = mode === 'path' ? (pathologyLabel() || 'Pathologie') : 'Localisation';
        $('qa-q-up').hidden = mode !== 'path';
        if (instant) body.classList.add('instant');
        // Pendant que le cadre change de largeur, les pastilles sont masquées puis replacées.
        canvas.classList.add('resizing');
        canvas.classList.remove('zoomed');
        body.classList.toggle('path', mode === 'path');
        canvas.classList.toggle('path', mode === 'path');
        const settle = () => {
            body.classList.remove('instant');
            canvas.classList.remove('resizing');
            placePins();
            if (pro.anat && pro.anat.mode === 'path') requestAnimationFrame(() => canvas.classList.add('zoomed'));
        };
        if (instant || reducedMotion()) requestAnimationFrame(settle);
        else setTimeout(settle, 680);
    }

    function enterPath() {
        if (!pro.anat || pro.anat.mode === 'path') return;
        pro.anat.pathFrom = 'loc';
        setAnatMode('path');
        renderAnat();
    }

    function exitPath() {
        if (!pro.anat || pro.anat.mode !== 'path') return;
        setAnatMode('loc');
        renderAnat();
    }

    /** Flèche : Préciser → retour à la liste (pathologie et type retirés) ; liste → retour à la localisation. */
    function pathUp() {
        const sel = pro.qc.selections;
        if (pathLevel() === 'refine' && (sel.path_type || []).length) clearAnatFrom('path_type');
        else exitPath();
    }

    /** Choisir une pathologie : son type est posé en même temps (la pathologie en dépend). Toucher la pathologie choisie la retire. */
    function pickPathology(patho, c, t) {
        const sel = pro.qc.selections;
        if ((sel[patho.id] || []).includes(c.id)) { clearAnatFrom('path_type'); return; }
        let next = sel;
        if (!(next.path_type || []).includes(t.id)) next = toggleSelection(pro.rules, next, 'path_type', t.id);
        next = toggleSelection(pro.rules, next, patho.id, c.id);
        pro.qc.selections = next;
        renderQc();
    }

    /** Toucher un choix : sélection ; toucher à nouveau : on le retire (et ce qui en dépend). */
    function pickPath(nodeId, childId) {
        pro.qc.selections = toggleSelection(pro.rules, pro.qc.selections, nodeId, childId);
        renderQc();
    }

    function renderPathSide() {
        const a = pro.anat;
        const sel = pro.qc.selections;
        const level = pathLevel();
        const patho = pathologyNode();
        // Titre de l'écran : la pathologie choisie (« Pathologie » tant qu'aucune n'est choisie).
        $('qa-title').textContent = pathologyLabel() || 'Pathologie';
        const typeId = (sel.path_type || [])[0];
        const tc = typeColor(typeId);

        // Fil d'Ariane : localisation (retour à la localisation), puis type et pathologie.
        const crumbs = $('qa-crumbs');
        const before = crumbs.children.length;
        crumbs.textContent = '';
        const crumb = (text, cls, action, colors) => {
            if (crumbs.children.length) { const sp = document.createElement('span'); sp.className = 'sep'; sp.textContent = '›'; crumbs.appendChild(sp); }
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'qa-crumb ' + cls;
            if (colors) { b.style.setProperty('--tc', colors.c); b.style.setProperty('--tt', colors.t); }
            b.textContent = text;
            b.addEventListener('click', action);
            crumbs.appendChild(b);
            return b;
        };
        const locs = anatLevels().map((n) => {
            const cid = (sel[n.id] || [])[0];
            const c = cid && n.children.find((x) => x.id === cid);
            return c ? { n, c } : null;
        }).filter(Boolean);
        // Seulement les deux derniers niveaux du corps : le fil reste sur une ligne ou deux.
        locs.slice(-2).forEach(({ n, c }) => crumb(firstLine(c.label), 'loc', () => { exitPath(); clearAnatFrom(n.id); }));
        // La pathologie choisie, à la couleur de son type (le type n'a plus de niveau à lui) ; sinon le type seul, s'il y en a un.
        const pid = patho && (sel[patho.id] || [])[0];
        const pc = pid && patho.children.find((x) => x.id === pid);
        if (pc) crumb(firstLine(pc.label), 'typ', () => clearAnatFrom('path_type'), tc);
        else if (typeId) {
            const tn = pro.rules.find((n) => n.id === 'path_type');
            const t = tn && tn.children.find((x) => x.id === typeId);
            if (t) crumb(firstLine(t.label), 'typ', () => clearAnatFrom('path_type'), tc);
        }
        if (crumbs.children.length > before && before) crumbs.lastElementChild.classList.add('pop');

        // Question et choix du niveau courant ; glissé selon le sens (plus profond : de droite).
        const key = level + '|' + typeId + '|' + (pid || '');
        const depth = PATH_DEPTH[level];
        const moved = a.pathKey !== null && a.pathKey.split('|')[0] !== level;
        const dir = moved ? (depth >= (a.pathDepth || 0) ? 'from-right' : 'from-left') : '';
        a.pathKey = key;
        a.pathDepth = depth;

        const q = $('qa-q');
        const list = $('qa-list');
        list.textContent = '';
        if (level === 'type') {
            const tn = pro.rules.find((n) => n.id === 'path_type');
            q.textContent = tn ? tn.title : 'Type de pathologie';
            (tn ? tn.children : []).filter((c) => isChildVisible(c, sel)).forEach((c) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'qa-opt typ' + ((sel.path_type || []).includes(c.id) ? ' on' : '');
                const col = typeColor(c.id);
                b.style.setProperty('--tc', col.c);
                b.innerHTML = '<span class="dot"></span><span></span>';
                b.lastChild.textContent = c.label;
                b.addEventListener('click', () => pickPath('path_type', c.id));
                list.appendChild(b);
            });
        } else if (level === 'patho') {
            q.textContent = patho.title || 'Pathologie';
            pathChoices().forEach(({ c, t }) => list.appendChild(pathRow(patho, c, t)));
        } else {
            q.innerHTML = 'Préciser <small>facultatif</small>';
            if (!pc && typeId) {
                const empty = document.createElement('div');
                empty.className = 'qa-empty';
                empty.textContent = patho
                    ? 'Aucune pathologie répertoriée pour ce type à cet endroit. Vous pouvez préciser ci-dessous ou voir les dispositifs.'
                    : 'Précisez la localisation pour voir les pathologies.';
                list.appendChild(empty);
            }
            if (pc) {
                // Post-its collés à droite de la question, l'un sous l'autre : « Fiche mémo » (si la pathologie en a une),
                // puis « Recommandations » (action à définir).
                const row = $('qa-q').parentNode;
                row.querySelectorAll('.qa-stickies').forEach((el) => el.remove());
                const stack = document.createElement('div');
                stack.className = 'qa-stickies';
                const reco = document.createElement('button');
                reco.type = 'button';
                reco.className = 'qa-sticky reco';
                reco.innerHTML = ICON.reco + '<span>Recomman&shy;dations</span>';
                const rqKey = Object.keys(RQ).find((k) => RQ[k].patho === pc.label);
                reco.addEventListener('click', () => {
                    if (rqKey) openRq(rqKey, null);
                    else info('Recommandations', 'Les recommandations pour cette pathologie arrivent bientôt.');
                });
                stack.appendChild(reco);
                row.appendChild(stack);
                // Même largeur que le bouton « Mots-clés » du bandeau, au-dessus.
                const kw = document.querySelector('#view-qc-anat [data-qc-search]');
                if (kw && kw.offsetWidth) stack.style.setProperty('--sticky-w', kw.offsetWidth + 'px');
                if (pc.db_id != null) {
                    Promise.resolve(loadMemo(pc.db_id)).then((memo) => {
                        if (!memo || pathLevel() !== 'refine' || pro.anat.mode !== 'path' || !stack.isConnected) return;
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'qa-sticky';
                        btn.innerHTML = ICON.bulb + '<span>Fiche mémo</span>';
                        btn.addEventListener('click', () => showMemo(memo, (memo.title || '').trim() || firstLine(pc.label)));
                        stack.prepend(btn);
                    });
                }
            }
            const acc = ACCENTS[1];
            refineNodes().forEach((n) => {
                const g = document.createElement('div');
                g.className = 'qa-group';
                g.innerHTML = '<b></b><div class="qc-pills"></div>';
                g.querySelector('b').textContent = n.title;
                const pills = g.querySelector('.qc-pills');
                g.style.setProperty('--soft', acc.soft);
                g.style.setProperty('--strong', acc.strong);
                g.style.setProperty('--txt', acc.text);
                n.children.filter((c) => isChildVisible(c, sel)).forEach((c) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'qc-pill' + ((sel[n.id] || []).includes(c.id) ? ' on' : '');
                    b.textContent = c.label;
                    b.addEventListener('click', () => pickPath(n.id, c.id));
                    pills.appendChild(b);
                });
                list.appendChild(g);
            });
        }
        if (dir) {
            [list, q.parentNode].forEach((el) => {
                el.classList.remove('from-right', 'from-left');
                void el.offsetWidth;
                el.classList.add(dir);
            });
        }
        if (moved) list.scrollTop = 0;
    }

    /** Une pathologie : vignette de sa fiche mémo (sinon la couleur du type), type au-dessus du nom, liseré à la couleur du type. */
    function pathRow(patho, c, t) {
        const sel = pro.qc.selections;
        const tc = typeColor(t.id);
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'qa-opt pat' + ((sel[patho.id] || []).includes(c.id) ? ' on' : '');
        b.style.setProperty('--tc', tc.c);
        b.innerHTML = '<span class="thumb"><i></i></span><span class="lbl"><small></small><span></span></span>';
        b.querySelector('.lbl small').textContent = firstLine(t.label);
        b.querySelector('.lbl > span').textContent = c.label;
        b.addEventListener('click', () => pickPathology(patho, c, t));
        if (c.db_id != null) {
            Promise.resolve(loadMemo(c.db_id)).then((memo) => {
                if (!memo) return;
                const src = memoImage(memo);
                if (src) {
                    const th = b.querySelector('.thumb');
                    const im = new Image();
                    im.alt = '';
                    im.draggable = false;
                    im.onload = () => { th.textContent = ''; th.classList.add('img'); th.appendChild(im); };
                    im.src = src;
                }
                const m = document.createElement('span');
                m.className = 'memo';
                m.setAttribute('role', 'button');
                m.setAttribute('aria-label', 'Fiche mémo');
                m.innerHTML = ICON.bulb;
                m.addEventListener('click', (e) => { e.stopPropagation(); showMemo(memo, (memo.title || '').trim() || firstLine(c.label)); });
                b.appendChild(m);
            });
        }
        return b;
    }

    /** Dans le cadre resserré : l'image de la fiche mémo de la pathologie choisie, si elle en a une. */
    let photoSeq = 0;
    function paintPathPhoto() {
        const a = pro.anat;
        const seq = ++photoSeq;
        const hide = () => { a.photo.classList.remove('on'); $('qa-canvas').classList.remove('photo-on'); };
        if (a.mode !== 'path') { hide(); return; }
        const sel = pro.qc.selections;
        const patho = pathologyNode();
        const pid = patho && (sel[patho.id] || [])[0];
        const pc = pid && patho.children.find((x) => x.id === pid);
        if (!pc || pc.db_id == null) { hide(); return; }
        Promise.resolve(loadMemo(pc.db_id)).then((memo) => {
            if (seq !== photoSeq) return;
            const src = memo && memoImage(memo);
            if (!src) { hide(); return; }
            const img = a.photo.querySelector('img');
            const on = () => { a.photo.classList.add('on'); $('qa-canvas').classList.add('photo-on'); };
            if (img.getAttribute('src') === src && img.complete) { on(); return; }
            img.onload = () => { if (seq === photoSeq) on(); };
            img.src = src;
        });
    }

    /** Cadre d'une zone, ou d'un segment avec ce qui l'entoure : sur la silhouette, un segment seul ne se reconnaît plus. */
    function anatFrame(id, isSegment) {
        const b = ANAT_BOXES[id];
        if (!isSegment) return b;
        const w = Math.max(b[2] * 2.2, 100);
        const h = Math.max(b[3] * 2.2, 100);
        return [b[0] + b[2] / 2 - w / 2, b[1] + b[3] / 2 - h / 2, w, h];
    }

    /** Zoom du dessin : la viewBox glisse vers le cadre visé (marge de 8 %). */
    function zoomAnat(box) {
        const a = pro.anat;
        const pad = box === ANAT_VIEWBOX ? 0 : .08;
        const target = [box[0] - box[2] * pad, box[1] - box[3] * pad, box[2] * (1 + 2 * pad), box[3] * (1 + 2 * pad)];
        cancelAnimationFrame(a.anim);
        const from = a.vb.slice();
        const set = (vb) => { a.vb = vb; a.svg.setAttribute('viewBox', vb.map((v) => v.toFixed(2)).join(' ')); };
        a.target = target;
        if (reducedMotion()) { set(target); return; }
        a.moving = true;
        const t0 = performance.now();
        const dur = 650;
        const step = (now) => {
            const t = Math.min(1, (now - t0) / dur);
            const e = t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
            set(from.map((v, i) => v + (target[i] - v) * e));
            if (t < 1) a.anim = requestAnimationFrame(step);
            else { a.moving = false; placePins(); }
        };
        a.anim = requestAnimationFrame(step);
    }

    /* ---------- Recherche par mots-clés (SearchFilterModal) ---------- */

    let searchIndex = null;

    function buildSearchIndex(nodes) {
        const byId = new Map(nodes.map((n) => [n.id, n]));
        const all = [];
        nodes.forEach((node) => {
            const ownTitle = node.selectionType === 'multi';
            node.children.forEach((child) => {
                const label = child.label || child.id;
                const rule = child.visibilityRule || node.visibilityRule;
                const paths = rule ? pathsOfRule(rule, byId, new Set([node.id])) : [];
                (paths.length ? paths : [[]]).forEach((anc, pi) => {
                    // Étapes du chemin : { text, nodeId } — nodeId donne la section, donc la teinte.
                    const crumbs = anc.slice();
                    if (ownTitle) crumbs.push({ text: node.title, nodeId: node.id });
                    all.push({ key: node.id + '::' + child.id + '::' + pi, nodeId: node.id, childId: child.id, label, crumbs });
                });
            });
        });
        return { byId, all };
    }

    function pathsOfNode(node, byId, visiting) {
        return node.visibilityRule == null ? [] : pathsOfRule(node.visibilityRule, byId, visiting);
    }

    function pathsOfRule(rule, byId, visiting) {
        if (!rule) return [];
        if ('kind' in rule) {
            const ref = byId.get(rule.nodeId);
            if (!ref || visiting.has(ref.id)) return [];
            const nextV = new Set(visiting); nextV.add(ref.id);
            const parents = pathsOfNode(ref, byId, nextV);
            return (parents.length ? parents : [[]]).map((chain) => {
                const ext = chain.slice();
                let text = ref.title;
                if (ref.selectionType !== 'multi' && rule.kind === 'selected' && rule.childId) {
                    const ch = ref.children.find((c) => c.id === rule.childId);
                    if (ch) text = ch.label || ch.id;
                }
                ext.push({ text, nodeId: ref.id });
                return ext;
            });
        }
        if ('op' in rule) {
            if (rule.op === 'OR') return rule.rules.flatMap((r) => pathsOfRule(r, byId, visiting));
            if (rule.op === 'AND') {
                let combos = [[]];
                rule.rules.forEach((r) => {
                    const sub = pathsOfRule(r, byId, visiting);
                    if (!sub.length) return;
                    const next = [];
                    combos.forEach((base) => sub.forEach((sc) => next.push(base.concat(sc))));
                    combos = next;
                });
                return combos;
            }
            if (rule.op === 'NOT') return pathsOfRule(rule.rule, byId, visiting);
        }
        return [];
    }

    function requiredFromRule(rule) {
        if (!rule) return [];
        if ('kind' in rule) return rule.kind === 'selected' && rule.childId ? [{ nodeId: rule.nodeId, childId: rule.childId }] : [];
        if ('op' in rule) {
            if (rule.op === 'AND') return (rule.rules || []).flatMap(requiredFromRule);
            if (rule.op === 'OR') {
                for (const sub of (rule.rules || [])) { const r = requiredFromRule(sub); if (r.length) return r; }
                return [];
            }
        }
        return [];
    }

    /** Choisir une option sélectionne aussi ce qu'elle exige en amont (zone, segment…), dans l'ordre. */
    function ancestorChain(nodeId, childId, byId, chain, visited) {
        const key = childId ? nodeId + ':' + childId : nodeId;
        if (visited.has(key)) return;
        visited.add(key);
        const node = byId.get(nodeId);
        if (!node) return;
        const reqs = requiredFromRule(node.visibilityRule);
        if (childId) {
            const child = node.children.find((c) => c.id === childId);
            if (child) reqs.push(...requiredFromRule(child.visibilityRule));
        }
        reqs.forEach((req) => {
            ancestorChain(req.nodeId, req.childId, byId, chain, visited);
            if (!chain.some((s) => s.nodeId === req.nodeId && s.childId === req.childId)) chain.push(req);
        });
    }

    document.querySelectorAll('[data-qc-search]').forEach((b) => b.addEventListener('click', () => {
        if (!pro.rules || !pro.qc) return;
        searchIndex = searchIndex || buildSearchIndex(pro.rules);
        $('qs-input').value = '';
        renderSearch();
        openDialog('dlg-qc-search');
        // Focus dans le geste du toucher : c'est ce qui fait apparaître le clavier sur tablette.
        $('qs-input').focus({ preventScroll: true });
    }));

    /* Clavier à l'écran : la hauteur visible sert de limite à la fenêtre de recherche (--vvh). */
    if (window.visualViewport) {
        const syncVvh = () => document.documentElement.style.setProperty('--vvh', window.visualViewport.height + 'px');
        window.visualViewport.addEventListener('resize', syncVvh);
        syncVvh();
    }

    function stepAccentOf(nodeId) {
        const qc = pro.qc;
        const rootId = qc && qc.ownership.get(nodeId);
        const step = qc && qc.steps.find((st) => st.node.id === rootId);
        return step || null;
    }
    $('qs-input').addEventListener('input', renderSearch);
    $('qs-input').addEventListener('keydown', (e) => { if (e.key === 'Enter') e.target.blur(); });
    $('qs-clear').addEventListener('click', () => { $('qs-input').value = ''; renderSearch(); $('qs-input').focus({ preventScroll: true }); });

    /* ---------- Questionnaires de dépistage (Recommandations) ----------
     * Démo en dur, en attendant le CMS. Réponse OUI seulement si c'est sans aucun doute exact ; un NON arrête le
     * questionnaire et affiche aussitôt l'alerte, avec l'explication de la question. Sept OUI : conseils du pharmacien.
     * Source : « Questionnaire d'évaluation des entorses externes bénignes récentes de la cheville » (UTIP, Fondation SOPHIA ;
     * Hodaj E. et al., J Traumatol Sport 2014). */
    const RQ = {
        eebc: {
            title: 'Entorse externe bénigne récente',
            cat: 'entorses',
            patho: 'Entorse du LCL (Talo-Fibulaire Antérieur)',
            lead: 'Pour un(e) patient(e) qui arrive <b>sans examen médical ou radiologique</b>.',
            // Détail, dans la bulle (i) en bas à gauche.
            intro: [
                'Sept questions simples, à poser au patient ou à vérifier vous-même, pour savoir si l\'entorse est probablement <b>bénigne</b> et peut être prise en charge ici, ou s\'il faut l\'<b>orienter vers un médecin</b>.',
                'À faire de préférence dans les heures qui suivent la blessure.',
            ],
            // Chaque réponse : ok = compatible avec une entorse bénigne. Une seule réponse non compatible suffit à l'écarter.
            questions: [
                { group: 'À demander', q: 'Quel âge a le patient ?', choices: [['Moins de 12 ans', false], ['Entre 12 et 55 ans', true], ['Plus de 55 ans', false]],
                  why: 'Avant 12 ans et après 55 ans, le risque de lésions diverses (fracture-décollement épiphysaire du péroné, fractures) est élevé, même sous l\'aspect rassurant d\'une entorse bénigne.' },
                { group: 'À demander', q: '« Crac » entendu ou déchirure ressentie ?',
                  choices: [['Non', true], ['Oui / Je ne sais pas', false]],
                  why: 'Un craquement entendu ou une sensation de déchirure exclut l\'entorse bénigne ; un doute ne permet pas de la retenir.' },
                { group: 'À demander', q: 'Type de douleur au moment de l\'entorse ?',
                  choices: [['Légère / modérée / localisée', true], ['Forte / étendue', false], ['Très intense', false]],
                  why: 'Une douleur moyenne à forte ou étendue rend l\'entorse bénigne peu probable ; une douleur très intense, voire un malaise, l\'exclut : elle caractérise les entorses graves.' },
                { group: 'À demander', q: 'Juste après, pouviez-vous reposer le pied par terre ?',
                  choices: [['Tout de suite', true], ['Difficilement', false], ['Impossible', false]],
                  why: 'Une reprise d\'appui difficile rend l\'entorse bénigne peu probable ; un appui impossible l\'exclut.' },
                { group: 'À observer', q: 'La cheville est-elle gonflée ?',
                  choices: [['Non / Très peu', true], ['Oui, nettement', false], ['Oui, une grosse bosse apparue tout de suite, qui s\'étend', false]],
                  why: 'Un gonflement franc rend l\'entorse bénigne peu probable ; une bosse immédiate « en œuf de pigeon » qui s\'étend au pied et à la jambe l\'exclut (entorse grave).' },
                { group: 'À observer', q: 'Demandez au patient de faire quelques pas.\nIl marche…',
                  choices: [['Normale / petite gêne', true], ['Gêne évidente', false], ['Très difficile / ne marche pas', false]],
                  why: 'Une marche possible mais avec une gêne notable rend l\'entorse bénigne peu probable ; impossible ou très difficile, elle l\'exclut.' },
                { group: 'À palper', q: 'En appuyant doucement ou en le faisant faire au patient, où a-t-il mal ?',
                  choices: [['À un point précis, devant la malléole externe', true], ['Sur une grande partie de la cheville', false], ['À plusieurs endroits, cheville et pied', false]],
                  why: 'Dans l\'entorse bénigne, la zone douloureuse reste ponctuelle ; plus étendue ou multifocale, elle évoque une lésion plus grave.' },
            ],
            ok: {
                title: 'Entorse externe bénigne très probable',
                text: 'Les réponses du patient sont toutes compatibles avec une entorse externe bénigne : elle peut être prise en charge à la pharmacie.',
                warn: 'Sans amélioration dans les 48 heures, le patient doit consulter son médecin traitant.',
            },
            alert: {
                title: 'Entorse bénigne non confirmée',
                text: 'Cette réponse ne permet pas de retenir une entorse externe bénigne. Orientez le patient vers un médecin pour un examen.',
            },
        },
    };

    const rq = { key: null, i: 0, answers: [], onPath: null };
    const RQ_WARN = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.3 3.9 2.4 17.6A2 2 0 0 0 4.1 20.6h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9.5v4.5M12 17.2v.01"/></svg>';
    const RQ_OK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9.5"/><path d="m7.8 12.3 2.8 2.8 5.6-5.9"/></svg>';

    /** Ouvre le questionnaire ; onPath : action du bouton « Voir la pathologie » (absent si on y est déjà). */
    function openRq(key, onPath) {
        const def = RQ[key];
        rq.key = key; rq.i = -1; rq.answers = []; rq.onPath = onPath;
        $('rq-icon').innerHTML = ICON.reco;
        $('rq-sub').textContent = def.title;
        $('rq-confirm').hidden = true;
        rq.stage = 'intro';
        // Couleur de la catégorie du questionnaire (Entorses : orange) ; encre lisible sur cette couleur.
        const sym = (typeof SYMPTOMS !== 'undefined' ? SYMPTOMS : []).find((x) => x.key === def.cat);
        const c = sym ? sym.c1 : '#F2853A';
        const dlg = document.querySelector('#dlg-rq .dialog');
        dlg.style.setProperty('--rq', c);
        dlg.style.setProperty('--rq-ink', rqInk(c));
        rqPaint();
        openDialog('dlg-rq');
    }

    /** Fermer : pendant les questions, on demande d'abord (annuler, fermer, ou poursuivre la prise en charge). */
    function rqRequestClose() {
        if (rq.stage !== 'q') { closeDialogs(); return; }
        $('rq-c-go').hidden = !rq.onPath;
        $('rq-confirm').hidden = false;
    }
    $('rq-x').addEventListener('click', rqRequestClose);
    // Toucher le fond pendant les questions : même confirmation (écouteur en capture, avant la fermeture générale).
    $('dlg-rq').addEventListener('click', (e) => {
        if (e.target !== $('dlg-rq') || rq.stage !== 'q') return;
        e.stopImmediatePropagation();
        rqRequestClose();
    }, true);
    $('rq-c-cancel').addEventListener('click', () => { $('rq-confirm').hidden = true; });
    $('rq-c-close').addEventListener('click', () => { $('rq-confirm').hidden = true; closeDialogs(); });
    $('rq-c-go').addEventListener('click', () => {
        $('rq-confirm').hidden = true;
        const go = rq.onPath;
        closeDialogs();
        if (go) go();
    });

    /** Navy ou blanc sur la couleur, selon le contraste. */
    function rqInk(hex) {
        const lin = (v) => { v /= 255; return v <= .03928 ? v / 12.92 : Math.pow((v + .055) / 1.055, 2.4); };
        const n = parseInt(hex.slice(1), 16);
        const L = .2126 * lin(n >> 16) + .7152 * lin((n >> 8) & 255) + .0722 * lin(n & 255);
        return (L + .05) / .0675 >= 1.05 / (L + .05) ? '#0E2841' : '#FFFFFF';
    }

    function rqBody(back) {
        const body = $('rq-body');
        body.textContent = '';
        body.className = 'rq-body' + (back ? ' back' : '');
        void body.offsetWidth;
        return body;
    }

    function rqBtn(cls, text, fn) {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = cls;
        b.textContent = text;
        b.addEventListener('click', fn);
        return b;
    }

    function rqPathBtn(actions) {
        if (!rq.onPath) { actions.appendChild(rqBtn('btn btn-rq', 'Fermer', closeDialogs)); return; }
        const go = rq.onPath;
        actions.appendChild(rqBtn('btn btn-rq', 'Poursuivre la prise en charge', () => { closeDialogs(); go(); }));
    }

    function rqPaint(back) {
        const def = RQ[rq.key], body = rqBody(back);
        // Accueil : mode d'emploi.
        if (rq.i < 0) {
            rq.stage = 'intro';
            const intro = document.createElement('div');
            intro.className = 'rq-intro';
            intro.innerHTML = '<p>' + def.lead + '</p>';
            const foot = document.createElement('div');
            foot.className = 'rq-introfoot';
            const inf = document.createElement('div');
            inf.className = 'rq-info';
            inf.innerHTML = '<button type="button" aria-label="En savoir plus">i</button><div class="rq-tip">' + def.intro.map((t) => '<p>' + t + '</p>').join('') + '</div>';
            inf.firstChild.addEventListener('click', (e) => { e.stopPropagation(); inf.classList.toggle('open'); });
            body.addEventListener('click', (e) => { if (!inf.contains(e.target)) inf.classList.remove('open'); });
            const actions = document.createElement('div');
            actions.className = 'rq-actions';
            foot.append(inf, actions);
            // Passer : directement à la pathologie, sans le questionnaire (ou fermer, si on y est déjà).
            const go = rq.onPath;
            actions.appendChild(rqBtn('btn btn-ghost', 'Passer', () => { closeDialogs(); if (go) go(); }));
            actions.appendChild(rqBtn('btn btn-rq', 'Commencer', () => { rq.i = 0; rqPaint(); }));
            body.append(intro, foot);
            return;
        }
        // Une question.
        rq.stage = 'q';
        const q = def.questions[rq.i], n = def.questions.length;
        const prog = document.createElement('div');
        prog.className = 'rq-prog';
        for (let k = 0; k < n; k++) {
            const t = document.createElement('i');
            if (k < rq.i) t.className = 'ok';
            else if (k === rq.i) t.className = 'cur';
            prog.appendChild(t);
        }
        const g = document.createElement('div');
        g.className = 'rq-group';
        g.textContent = (rq.i + 1) + ' / ' + n;
        const h = document.createElement('div');
        h.className = 'rq-q';
        h.textContent = q.q;
        body.append(prog, g, h);
        if (q.hint) {
            const p = document.createElement('p');
            p.className = 'rq-hint';
            p.textContent = q.hint;
            body.appendChild(p);
        }
        // Réponses en toutes lettres ; une réponse non compatible déclenche l'alerte tout de suite.
        const ch = document.createElement('div');
        ch.className = 'rq-choices';
        q.choices.forEach(([t, ok], k) => {
            const b = rqBtn('rq-choice', t, () => {
                rq.answers[rq.i] = k;
                if (!ok) { rqAlert(); return; }
                if (rq.i + 1 < n) { rq.i++; rqPaint(); } else rqDone();
            });
            if (rq.answers[rq.i] === k) b.classList.add('picked');
            b.style.setProperty('--k', k);
            ch.appendChild(b);
        });
        const foot = document.createElement('div');
        foot.className = 'rq-foot';
        const prev = rqBtn('rq-link', '‹ Question précédente', () => { rq.i--; rqPaint(true); });
        prev.disabled = rq.i === 0;
        foot.appendChild(prev);
        body.append(ch, foot);
    }

    /** Réponse à risque : alerte immédiate, avec la raison tirée de la question. */
    function rqAlert() {
        rq.stage = 'alert';
        const def = RQ[rq.key], q = def.questions[rq.i], body = rqBody();
        const box = document.createElement('div');
        box.className = 'rq-res alert';
        box.innerHTML = RQ_WARN + '<div><h4></h4><p></p></div>';
        box.querySelector('h4').textContent = def.alert.title;
        box.querySelector('p').textContent = def.alert.text;
        const why = document.createElement('div');
        why.className = 'rq-why';
        why.innerHTML = '<b></b><span></span>';
        why.firstChild.textContent = q.q.replace('\n', ' ') + ' — ' + q.choices[rq.answers[rq.i]][0];
        why.lastChild.textContent = q.why;
        const actions = document.createElement('div');
        actions.className = 'rq-actions';
        actions.style.marginTop = 'auto';
        actions.appendChild(rqBtn('btn btn-ghost', 'Modifier la réponse', () => rqPaint(true)));
        rqPathBtn(actions);
        body.append(box, why, actions);
    }

    /** Sept OUI : entorse bénigne probable, conseils du pharmacien. */
    function rqDone() {
        rq.stage = 'done';
        const def = RQ[rq.key], body = rqBody();
        const box = document.createElement('div');
        box.className = 'rq-res ok';
        box.innerHTML = RQ_OK + '<div><h4></h4><p></p></div>';
        box.querySelector('h4').textContent = def.ok.title;
        box.querySelector('p').textContent = def.ok.text;
        // Avertissement seul, en encadré discret sous le résultat.
        const sc = document.createElement('div');
        sc.className = 'rq-warn';
        sc.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9.5"/><path d="M12 11v5.5M12 7.6v.01"/></svg><div><b>Avertissement</b><span></span></div>';
        sc.querySelector('span').textContent = def.ok.warn;
        const actions = document.createElement('div');
        actions.className = 'rq-actions';
        actions.style.marginTop = 'auto';
        actions.appendChild(rqBtn('btn btn-ghost', 'Recommencer', () => { rq.i = 0; rq.answers = []; rqPaint(true); }));
        rqPathBtn(actions);
        body.append(box, sc, actions);
    }

    /** Après un choix de pathologie dans la recherche : écran Pathologie (déjà ouvert : il se met à jour seul). */
    function openPathFromSearch() {
        if (pro.anat && pro.anat.mode === 'path' && currentView === 'qc-anat') return;
        const col = $('qh-stage').querySelector('[data-step="path_type"]');
        if (currentView === 'qc-home' && col) openSphere(col, 'path_type');
        else if (anatSel('zone')) {
            if (currentView === 'qc-anat' && pro.anat) enterPath();
            else openAnat('path');
        }
    }

    function renderSearch() {
        const q = $('qs-input').value.trim().toLowerCase();
        $('qs-clear').hidden = $('qs-input').value === '';
        const box = $('qs-results');
        box.textContent = '';
        if (q.length < 2) {
            box.innerHTML = '<div class="srch-empty">Tapez au moins 2 caractères pour trouver une option parmi tous les filtres.</div>';
            return;
        }
        const hits = searchIndex.all.filter((r) => r.label.toLowerCase().includes(q)).slice(0, 80);
        if (!hits.length) {
            const d = document.createElement('div');
            d.className = 'srch-empty';
            d.textContent = 'Rien ne correspond à « ' + $('qs-input').value.trim() + ' ». Essayez un terme différent ou plus court.';
            box.appendChild(d);
            return;
        }
        hits.forEach((r) => {
            const row = document.createElement('button');
            row.type = 'button';
            row.className = 'srch-row';
            row.innerHTML = '<span class="grow"><b></b><span class="srch-path"></span></span>' + ICON.chev;
            // Libellé avec le terme cherché surligné.
            const b = row.querySelector('b');
            const at = r.label.toLowerCase().indexOf(q);
            const mark = document.createElement('mark');
            mark.textContent = r.label.slice(at, at + q.length);
            b.append(r.label.slice(0, at), mark, r.label.slice(at + q.length));
            // Chemin complet : la section (Zone, Type de pathologie…), puis chaque étape jusqu'à l'option.
            const path = row.querySelector('.srch-path');
            const ownerStep = stepAccentOf(r.nodeId);
            const crumbs = r.crumbs.slice();
            const first = crumbs[0] ? stepAccentOf(crumbs[0].nodeId) : ownerStep;
            if (first && !(crumbs[0] && crumbs[0].nodeId === first.node.id)) crumbs.unshift({ text: first.node.title, nodeId: first.node.id });
            crumbs.forEach((c, i) => {
                if (i) { const sep = document.createElement('span'); sep.className = 'sep'; sep.textContent = '›'; path.appendChild(sep); }
                const step = stepAccentOf(c.nodeId) || ownerStep;
                const chip = document.createElement('span');
                chip.className = 'crumb';
                if (step) { chip.style.setProperty('--soft', step.accent.soft); chip.style.setProperty('--txt', step.accent.text); chip.style.setProperty('--strong', step.accent.strong); }
                chip.textContent = c.text;
                path.appendChild(chip);
            });
            if (!crumbs.length) path.remove();
            row.addEventListener('click', () => {
                const chain = [];
                ancestorChain(r.nodeId, r.childId, searchIndex.byId, chain, new Set());
                chain.push({ nodeId: r.nodeId, childId: r.childId });
                chain.forEach((stepSel) => {
                    if ((pro.qc.selections[stepSel.nodeId] || []).includes(stepSel.childId)) return;
                    pro.qc.selections = toggleSelection(pro.rules, pro.qc.selections, stepSel.nodeId, stepSel.childId);
                });
                closeDialogs();
                renderQc();
                // Option de l'étape Pathologie : on ouvre aussi l'écran Pathologie, comme en touchant sa sphère.
                if (ownerStep && ownerStep.node.id === 'path_type') openPathFromSearch();
            });
            box.appendChild(row);
        });
    }

    /* =====================================================================
     * PROTOCOLE
     * ===================================================================== */

    function openProtocol(protocolId, selections) {
        const protocol = (pro.protocols || []).find((p) => p.id === protocolId);
        proOpen('qc-protocol');
        const grid = $('qp-grid');
        grid.textContent = '';
        $('qp-title').textContent = protocol ? protocol.title : 'Protocole introuvable';
        if (!protocol) {
            grid.innerHTML = '<div class="pl-empty"><b>Protocole introuvable</b>Le protocole demandé n\'existe pas ou n\'est plus disponible.</div>';
            return;
        }

        const filterGroups = protocol.phases.flatMap((ph) => ph.groups.filter((g) => g.type === 'filter').map((g) => g.id));
        const buttons = new Map();

        protocol.phases.forEach((phase, idx) => {
            const col = document.createElement('div');
            col.className = 'qp-phase';
            col.innerHTML = '<div class="qp-phase-head"><span class="qp-num"></span><span class="qp-phase-title"><span></span></span></div><div class="qp-groups"></div>';
            const head = col.querySelector('.qp-phase-head');
            // Entrée : colonne après colonne, puis ligne après ligne (voir .qp-in).
            col.style.setProperty('--d', (idx * .12) + 's');
            const phColor = PHASE_COLORS[idx % PHASE_COLORS.length];
            // Couleur de la phase pour toute la colonne : numéro, pastille « N produits ».
            col.style.setProperty('--ph', phColor);
            col.style.setProperty('--ph-tint', mixHex(phColor, '#22405F', .16));
            head.querySelector('.qp-num').textContent = String(idx + 1);
            // Le numéro est dans la pastille : « Phase 1 — Phase aiguë » devient « Phase aiguë ».
            const phaseName = (phase.title || '').replace(/^\s*phase\s*\d+\s*[—–:.-]\s*/i, '') || phase.title;
            head.querySelector('.qp-phase-title > span').textContent = phaseName;
            const groups = col.querySelector('.qp-groups');

            // Groupes d'information de la phase : plus de ligne dans la liste, un bouton ⓘ à côté du nom de la phase.
            const infos = phase.groups.filter((g) => g.type !== 'filter');
            if (infos.length) {
                // Tout le titre (nom + pastille « i ») est la zone de toucher qui ouvre les informations.
                const old = head.querySelector('.qp-phase-title');
                const tb = document.createElement('button');
                tb.type = 'button';
                tb.className = 'qp-phase-title has-info';
                tb.setAttribute('aria-label', phaseName + ' — informations : ' + infos.map((g) => g.label).join(', '));
                tb.innerHTML = '<span></span><span class="qp-head-info" aria-hidden="true">'
                    // « i » plein (point + jambage arrondis), lisible en petit.
                    + '<svg viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="6.2" r="2.1"/><rect x="10.1" y="10" width="3.8" height="10" rx="1.9"/></svg></span>';
                tb.firstChild.textContent = phaseName;
                tb.addEventListener('click', () => openPhaseInfo(infos, idx + 1, phaseName, phColor));
                old.replaceWith(tb);
            }

            phase.groups.filter((g) => g.type === 'filter').forEach((g) => {
                const isFilter = g.type === 'filter';
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'qp-group' + (isFilter ? '' : ' info');
                b.style.setProperty('--d', (idx * .12 + .18 + phase.groups.indexOf(g) * .08) + 's');
                // Pas d'icône en bout de ligne ; le groupe d'information porte un ⓘ à côté de son nom.
                b.innerHTML = '<span class="qp-circle"></span><span class="qp-text"><span class="qp-label"><span></span>'
                    + (isFilter ? '' : '<i class="qp-info">' + ICON.info + '</i>') + '</span><span class="qp-meta"></span></span>';
                const circle = b.querySelector('.qp-circle');
                const icon = isFilter ? ICON.cube : ICON.doc;
                // Image d'exemple (placehold.co) = pas d'image : le pictogramme 2.5D passe avant.
                const src = /placehold\.co/.test(g.image || '') ? '' : assetUrl(g.image);
                const pkey = !src || g.icon ? protoIconFor(g) : null;
                if (pkey) {
                    circle.classList.add('has-pi');
                    circle.appendChild(protoIconSvg(pkey, isFilter ? phColor : '#FACB2F'));
                } else if (src) {
                    const img = document.createElement('img');
                    img.src = src;
                    img.alt = '';
                    img.draggable = false;
                    // Image injoignable : l'icône du type de groupe, pas une image cassée.
                    img.addEventListener('error', () => { circle.innerHTML = icon; });
                    circle.appendChild(img);
                } else circle.innerHTML = icon;
                b.querySelector('.qp-label > span').textContent = g.label;
                const meta = b.querySelector('.qp-meta');
                // Filtre : le nombre de produits arrive après (squelette en attendant) ; info : texte à lire.
                if (isFilter) meta.innerHTML = '<span class="sk"></span>';
                else meta.textContent = 'Informations à lire';
                b.addEventListener('click', () => {
                    if (isFilter) openProducts(selections, g.id, g.label, {
                        protocol: protocol.title, phase: phase.title, phaseNum: idx + 1, phaseCount: protocol.phases.length,
                        phaseColor: PHASE_COLORS[idx % PHASE_COLORS.length],
                    });
                    else showMarkdown(g.label, g.content || '');
                });
                if (isFilter) buttons.set(g.id, b);
                groups.appendChild(b);
            });
            grid.appendChild(col);
        });

        // Nombre de produits par groupe pour ces critères : affiché sur la ligne ; zéro = ligne éteinte, non cliquable.
        const setMeta = (b, n) => {
            const meta = b.querySelector('.qp-meta');
            if (n == null) { meta.textContent = 'Voir les produits'; return; }
            b.disabled = n === 0;
            if (n === 0) meta.textContent = 'Aucun produit';
            // Pastille contour à la couleur de la phase : « N produit(s) », tout à la couleur de la phase.
            else meta.innerHTML = '<span class="qp-count"><b>' + n + '</b>produit' + (n > 1 ? 's' : '') + '</span>';
        };
        if (filterGroups.length) {
            const fq = filterQuery(flatSelections(selections));
            proGet('/products/counts-by-group' + fq + (fq ? '&' : '?') + 'groups=' + encodeURIComponent(filterGroups.join(',')))
                .then((counts) => buttons.forEach((b, id) => setMeta(b, counts && typeof counts[id] === 'number' ? counts[id] : null)))
                .catch(() => buttons.forEach((b) => setMeta(b, null)));
        }
    }


    /* ---------- Pictogrammes 2.5D des groupes de protocole ----------
     * Dessinés en SVG (repère 80 × 80), trois tons : --i1 face éclairée, --i2 face principale, --i3 face dans l'ombre,
     * calculés depuis la couleur de la phase (jaune pour les groupes d'information, gris pour un groupe sans produit).
     * Animations discrètes en boucle (classes pi-*, styles.blade.php). Un groupe choisit son pictogramme par `icon`
     * (clé de PROTO_ICONS) ; sinon il est deviné d'après son nom (protoIconFor). */
    const PI_SHADOW = '<ellipse class="pi-shadow" cx="40" cy="68" rx="20" ry="4.5"/>';
    // Torse stylisé (neutre, coupé par le cercle) autour duquel on pose les ceintures : c'est lui qui dit « dos ».
    const PI_TORSO = '<ellipse cx="40" cy="40" rx="18.5" ry="6" fill="none" stroke="var(--i3)" stroke-width="5"/>'
        + '<path d="M16 0C16 20 23 29 23 41S15 62 15 80h50c0-18-8-27-8-39s7-21 7-41z" fill="#9AAABA"/>'
        + '<path d="M16 0C16 20 23 29 23 41S15 62 15 80h12c0-18 3-27 3-39S28 20 28 0z" fill="#C9D3DC"/>'
        + '<path d="M64 0C64 20 57 29 57 41s8 21 8 39H55c0-18-3-27-3-39s2-21 2-41z" fill="#7A8B9C"/>'
        + '<g stroke="#7A8B9C" stroke-width="2" stroke-linecap="round" opacity=".8"><path d="M40 6v3M40 15v3M40 24v3M40 58v3M40 67v3"/></g>';
    // Ceinture posée sur la taille : face avant d'un anneau (rayon 18.5), de y à y + h.
    const piBand = (y, h, extra) => PI_TORSO + '<g class="pi-float">'
        + '<path d="M21.5 ' + y + 'v' + h + 'a18.5 6 0 0 0 37 0v-' + h + 'a18.5 6 0 0 1-37 0z" fill="var(--i2)"/>'
        + '<path d="M21.5 ' + y + 'v' + h + 'a18.5 6 0 0 0 7 4.6V' + (y + 4.6) + 'A18.5 6 0 0 1 21.5 ' + y + 'z" fill="var(--i1)" opacity=".55"/>'
        + '<path d="M58.5 ' + y + 'v' + h + 'a18.5 6 0 0 1-7 4.6V' + (y + 4.6) + 'A18.5 6 0 0 0 58.5 ' + y + 'z" fill="var(--i3)" opacity=".6"/>'
        + '<path d="M21.5 ' + y + 'a18.5 6 0 0 0 37 0" fill="none" stroke="var(--i1)" stroke-width="2"/>'
        + (extra || '') + '</g>';
    const PROTO_ICONS = {
        // Contention rigide : corset haut, baleines verticales, laçage au milieu.
        corset: () => piBand(24, 30,
            '<g fill="var(--i1)" opacity=".9"><rect x="30.5" y="31" width="2.6" height="28" rx="1.3"/><rect x="46.9" y="31" width="2.6" height="28" rx="1.3"/></g>'
            + '<path class="pi-lace" d="M36 32l8 5m-8 0 8-5m-8 9 8 5m-8 0 8-5m-8 9 8 5m-8 0 8-5" stroke="var(--i3)" stroke-width="1.8" stroke-linecap="round" fill="none"/>'),
        // Ceinture lombaire : bande et sangle velcro qui se resserre.
        belt: () => piBand(32, 16,
            '<g class="pi-strap"><path d="M30 39h20l1.5 10h-23z" fill="var(--i1)"/><path d="M32 42.5h16M31.5 45.5h17" stroke="var(--i3)" stroke-width="1.2" opacity=".55"/></g>'),
        // Ceinture souple : bande élastique, mailles qui ondulent.
        'belt-soft': () => piBand(33, 14,
            '<path class="pi-wave" d="M23 40q3-3 6 0t6 0 6 0 6 0 6 0 6 0M23 45q3-3 6 0t6 0 6 0 6 0 6 0 6 0" fill="none" stroke="var(--i1)" stroke-width="1.8" stroke-linecap="round"/>'),
        // Ceinture de maintien : bande large + sangles croisées.
        'belt-support': () => piBand(29, 20,
            '<g class="pi-strap"><path d="M25 35l30 17M55 35 25 52" stroke="var(--i1)" stroke-width="4.5" stroke-linecap="round"/>'
            + '<circle cx="40" cy="43.5" r="4.5" fill="var(--i3)" stroke="var(--i1)" stroke-width="2"/></g>'),
        // Soutien sport : bande fine avec éclair, traits de vitesse qui défilent.
        sport: () => '<g class="pi-run">' + piBand(34, 11,
            '<path d="M42 36.5l-5 6h5l-4 6.5" fill="none" stroke="var(--i1)" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>') + '</g>'
            + '<g class="pi-speed" stroke="var(--i1)" stroke-width="2.6" stroke-linecap="round"><path d="M7 34h7"/><path d="M5 41h9"/><path d="M8 48h6"/></g>',
        // Aide à la rééducation : élastique tendu entre deux poignées.
        rehab: () => PI_SHADOW
            + '<path class="pi-elastic" d="M17 34Q40 46 63 34M17 46Q40 58 63 46" fill="none" stroke="var(--i1)" stroke-width="4" stroke-linecap="round"/>'
            + '<g class="pi-pull-l"><rect x="8" y="26" width="12" height="28" rx="6" fill="var(--i2)"/><rect x="8" y="26" width="5" height="28" rx="2.5" fill="var(--i1)"/><ellipse cx="14" cy="27" rx="6" ry="2.2" fill="var(--i1)"/></g>'
            + '<g class="pi-pull-r"><rect x="60" y="26" width="12" height="28" rx="6" fill="var(--i2)"/><rect x="67" y="26" width="5" height="28" rx="2.5" fill="var(--i3)"/><ellipse cx="66" cy="27" rx="6" ry="2.2" fill="var(--i1)"/></g>',
        // Positions à éviter : charge lourde (cube) qui se soulève à peine, pastille « interdit ».
        avoid: () => PI_SHADOW + '<g class="pi-lift">'
            + '<path d="M40 30l18 10-18 10-18-10z" fill="var(--i1)"/><path d="M22 40l18 10v18L22 58z" fill="var(--i2)"/><path d="M58 40 40 50v18l18-10z" fill="var(--i3)"/>'
            + '<path d="M31 35l18 10" stroke="var(--i3)" stroke-width="2" opacity=".5"/></g>'
            + '<g class="pi-badge"><circle cx="58" cy="22" r="11" fill="#F66C6D"/><path d="M52.5 16.5l11 11" stroke="#0E2841" stroke-width="3.2" stroke-linecap="round"/></g>',
        // Mobilisation progressive : marches de plus en plus hautes, une bille qui les gravit.
        steps: () => PI_SHADOW
            + '<path d="M14 52l10-5 10 5-10 5z" fill="var(--i1)"/><path d="M14 52v8l10 5v-8z" fill="var(--i2)"/><path d="M34 52v8l-10 5v-8z" fill="var(--i3)"/>'
            + '<path d="M28 44l10-5 10 5-10 5z" fill="var(--i1)"/><path d="M28 44v16l10 5V49z" fill="var(--i2)"/><path d="M48 44v16l-10 5V49z" fill="var(--i3)"/>'
            + '<path d="M42 36l10-5 10 5-10 5z" fill="var(--i1)"/><path d="M42 36v24l10 5V41z" fill="var(--i2)"/><path d="M62 36v24l-10 5V41z" fill="var(--i3)"/>'
            + '<circle class="pi-hop" cx="24" cy="45" r="4" fill="#FFFFFF"/>',
        // Prévention des récidives : bouclier en relief, reflet qui passe.
        shield: () => PI_SHADOW + '<g class="pi-float">'
            + '<path d="M43 15l20 7v15c0 14-9 23-20 28z" fill="var(--i3)"/>'
            + '<path d="M38 13l20 7v15c0 14-9 23-20 28-11-5-20-14-20-28V20z" fill="var(--i2)"/>'
            + '<path d="M38 13v50c-11-5-20-14-20-28V20z" fill="var(--i1)" opacity=".55"/>'
            + '<path d="M29 37l7 7 13-14" fill="none" stroke="#FFFFFF" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>'
            + '<clipPath id="pi-sh-clip"><path d="M38 13l20 7v15c0 14-9 23-20 28-11-5-20-14-20-28V20z"/></clipPath>'
            + '<rect class="pi-gleam" x="6" y="8" width="10" height="64" fill="#FFFFFF" opacity=".35" transform="skewX(-20)" clip-path="url(#pi-sh-clip)"/></g>',
    };

    /** Pictogramme d'un groupe : `icon` s'il est donné, sinon deviné d'après le nom. */
    function protoIconFor(g) {
        if (g.icon && PROTO_ICONS[g.icon]) return g.icon;
        const t = String(g.label || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
        const rules = [
            [/rigide|corset/, 'corset'], [/souple|elasti/, 'belt-soft'], [/maintien/, 'belt-support'], [/sport/, 'sport'],
            [/reeduc|exercice|elastique/, 'rehab'], [/ceinture|lombaire/, 'belt'], [/eviter|interdit/, 'avoid'],
            [/mobilis|progress|reprise/, 'steps'], [/preven|recidiv/, 'shield'],
        ];
        const hit = rules.find(([re]) => re.test(t));
        return hit ? hit[1] : null;
    }

    function protoIconSvg(key, color) {
        const svg = '<svg class="pi" viewBox="0 0 80 80" aria-hidden="true">' + PROTO_ICONS[key]() + '</svg>';
        const wrap = document.createElement('span');
        wrap.className = 'pi-wrap';
        wrap.style.setProperty('--i1', mixHex('#FFFFFF', color, .45));
        wrap.style.setProperty('--i2', color);
        wrap.style.setProperty('--i3', mixHex(color, '#0E2841', .55));
        wrap.innerHTML = svg;
        return wrap;
    }

    /** Chemin d'image : URL complète telle quelle, sinon chemin du disque (comme les images des fiches mémo). */
    function assetUrl(v) {
        v = typeof v === 'string' ? v.trim() : '';
        if (!v) return '';
        return /^(https?:)?\/\//.test(v) || v.startsWith('/') ? v : STORAGE_URL + v;
    }

    /* =====================================================================
     * ÉTAPE 2 : DISPOSITIFS + FICHE PRODUIT
     * ===================================================================== */

    function openProducts(selections, groupId, groupLabel, from) {
        pro.products = { selections, groupId, groupLabel, from: from || null, items: null, openId: null };
        closeDrawer(true);
        proOpen('qc-products');
        $('pl-title').textContent = groupLabel || 'Dispositifs médicaux';
        $('pl-eyebrow').textContent = 'Que choisir ? · Dispositifs';
        $('pl-labos').classList.toggle('on', pro.mfgPriority.length > 0);
        gridSkeleton($('pl-scroll'));

        proGet('/products' + filterQuery(flatSelections(selections), groupId))
            .then((d) => {
                if (pro.products === null) return;
                pro.products.items = (d && d.data) || [];
                const n = pro.products.items.length;
                $('pl-eyebrow').textContent = 'Que choisir ? · ' + n + ' dispositif' + (n > 1 ? 's' : '');
                renderProductList();
            })
            .catch((e) => {
                if (e.message === 'pro-auth') return;
                $('pl-scroll').innerHTML = '<div class="pl-empty"><b>Chargement impossible</b>Vérifiez la connexion puis réessayez.</div>';
            });
    }

    function sortByPriority(items) {
        if (!pro.mfgPriority.length) return items;
        const rank = new Map(pro.mfgPriority.map((m, i) => [m, i]));
        return items.slice().sort((a, b) => (rank.has(a.manufacturer) ? rank.get(a.manufacturer) : 1e9) - (rank.has(b.manufacturer) ? rank.get(b.manufacturer) : 1e9));
    }

    function renderProductList() {
        const p = pro.products;
        const box = $('pl-scroll');
        box.textContent = '';
        if (!p.items.length) {
            box.innerHTML = '<div class="pl-empty">' + ICON.search + '<b>Aucun dispositif trouvé.</b></div>';
            return;
        }
        box.appendChild(productGrid(sortByPriority(p.items), (item) => openProductPage(item, userFilterSet(p.selections))));
    }

    /** Fiche d'un dispositif sur son propre écran ; « Retour » ramène à la grille, à la même position. */
    function openProductPage(item, userFilters) {
        pro.openId = item.id;
        proOpen('qc-product');
        $('pp-eyebrow').textContent = item.manufacturer || 'Dispositif';
        $('pp-title').textContent = item.name;
        openProductDetail($('pp-detail'), item, userFilters || new Set(),
            () => pro.openId === item.id && currentView === 'qc-product');
    }

    const imagesOf = (item) => (Array.isArray(item.images) && item.images.length ? item.images : (item.image ? [item.image] : []));

    /**
     * Grille de dispositifs. Chaque carte montre la photo en entier (sans marge) ; s'il y en a plusieurs,
     * des chevrons et des points permettent de les faire défiler sans ouvrir la fiche.
     * Squelette animé sur la zone photo tant que l'image n'est pas chargée.
     */
    function productGrid(items, onPick) {
        const grid = document.createElement('div');
        grid.className = 'pl-tiles';
        items.forEach((item) => {
            const images = imagesOf(item);
            // Carte = div : elle contient des boutons (chevrons), un bouton ne peut pas en contenir.
            const card = document.createElement('div');
            card.className = 'pl-tile';
            card.setAttribute('role', 'button');
            card.tabIndex = 0;
            card.innerHTML = '<span class="img"></span><span class="info"><span class="mf"></span><span class="nm"></span><span class="ct"></span></span>';
            card.querySelector('.mf').textContent = item.manufacturer || '';
            card.querySelector('.nm').textContent = item.name;
            card.querySelector('.ct').textContent = item.category || '';
            const frame = card.querySelector('.img');

            let cur = 0;
            const show = (i) => {
                cur = (i + images.length) % images.length;
                frame.classList.add('sk');
                const img = document.createElement('img');
                img.alt = '';
                img.draggable = false;
                img.addEventListener('load', () => frame.classList.remove('sk'));
                img.addEventListener('error', () => { frame.classList.remove('sk'); img.remove(); });
                img.src = images[cur];
                frame.querySelectorAll('img').forEach((o) => o.remove());
                frame.prepend(img);
                frame.querySelectorAll('.dots i').forEach((d, k) => d.classList.toggle('on', k === cur));
            };
            if (images.length) show(0);
            else frame.classList.add('empty');

            if (images.length > 1) {
                const nav = (dir, html, label) => {
                    const b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'tc-nav ' + (dir < 0 ? 'prev' : 'next');
                    b.setAttribute('aria-label', label);
                    b.innerHTML = html;
                    b.addEventListener('click', (e) => { e.stopPropagation(); show(cur + dir); });
                    return b;
                };
                const dots = document.createElement('span');
                dots.className = 'dots';
                dots.innerHTML = images.map((_, k) => '<i' + (k === 0 ? ' class="on"' : '') + '></i>').join('');
                frame.append(nav(-1, ICON.left, 'Photo précédente'), nav(1, ICON.right, 'Photo suivante'), dots);
            }
            card.addEventListener('click', () => onPick(item));
            grid.appendChild(card);
        });
        return grid;
    }

    const userFilterSet = (sel) => new Set(flatSelections(sel || {}));

    function openProductDetail(panel, item, userFilters, stillWanted) {
        // Fiche courte tout de suite (liste), complétée par /products/{id}.
        renderDetail(panel, { id: item.id, name: item.name, sub: item.sub, manufacturer: item.manufacturer, category: item.category, images: imagesOf(item), description_tabs: [], sizes: null }, userFilters, true);
        Promise.all([proGet('/products/' + encodeURIComponent(item.id)), loadRules()])
            .then(([d]) => { if (stillWanted() && d && d.data) renderDetail(panel, d.data, userFilters, false); })
            .catch(() => { if (stillWanted()) renderDetail(panel, null); });
    }

    /** Photos de la fiche : défilement automatique toutes les 5 s (repart de zéro après un geste). */
    const DETAIL_AUTOPLAY_MS = 5000;
    let detailTimer = null;

    /**
     * Glissement horizontal net (≥ 60 px, nettement plus horizontal que vertical) sur el : fn(+1) vers la gauche, fn(-1) vers la droite.
     * Ignoré quand le doigt part d'un élément qui défile lui-même en largeur (tableau large) ; le clic qui suit est avalé.
     */
    function onSwipe(el, fn) {
        let start = null;
        const scrollsX = (node) => {
            for (let n = node; n && n !== el; n = n.parentElement) {
                if (n.scrollWidth > n.clientWidth + 2 && /auto|scroll/.test(getComputedStyle(n).overflowX)) return true;
            }
            return false;
        };
        el.addEventListener('pointerdown', (e) => {
            if (e.button > 0 || scrollsX(e.target)) { start = null; return; }
            start = { id: e.pointerId, x: e.clientX, y: e.clientY };
        });
        el.addEventListener('pointercancel', () => { start = null; });
        el.addEventListener('pointerup', (e) => {
            if (!start || e.pointerId !== start.id) return;
            const dx = e.clientX - start.x;
            const dy = e.clientY - start.y;
            start = null;
            if (Math.abs(dx) < 60 || Math.abs(dx) < Math.abs(dy) * 1.6) return;
            const swallow = (ev) => { ev.stopPropagation(); ev.preventDefault(); };
            el.addEventListener('click', swallow, { capture: true, once: true });
            setTimeout(() => el.removeEventListener('click', swallow, { capture: true }), 400);
            fn(dx < 0 ? 1 : -1);
        });
    }

    function renderDetail(panel, product, userFilters, loading) {
        clearInterval(detailTimer);
        detailTimer = null;
        panel.textContent = '';
        if (!product) {
            panel.innerHTML = '<div class="pd-empty">' + ICON.cube + '<span>' + (panel.classList.contains('pd-full')
                ? 'Fiche indisponible pour le moment. Revenez à la liste et réessayez.'
                : 'Sélectionnez un produit pour afficher ses détails.') + '</span></div>';
            return;
        }

        // Images : une grande, des vignettes dessous s'il y en a plusieurs.
        const images = product.images || [];
        const imgArea = document.createElement('div');
        imgArea.className = 'pd-img';
        imgArea.innerHTML = '<div class="pd-main"></div>';
        const main = imgArea.firstChild;
        let cur = 0;
        const showImg = (i, dir) => {
            if (!images.length) return;
            cur = (i + images.length) % images.length;
            main.querySelectorAll('img').forEach((o) => o.remove());
            const img = document.createElement('img');
            img.src = images[cur];
            img.alt = '';
            img.draggable = false;
            if (dir) img.className = dir > 0 ? 'from-right' : 'from-left';
            main.prepend(img);
            imgArea.querySelectorAll('.pd-thumbs button').forEach((t, k) => t.classList.toggle('on', k === cur));
        };
        const restartAutoplay = () => {
            clearInterval(detailTimer);
            if (images.length < 2) return;
            detailTimer = setInterval(() => {
                // Fiche quittée (retour, mode client…) : on s'arrête.
                if (!panel.isConnected || !panel.closest('.view.on')) { clearInterval(detailTimer); detailTimer = null; return; }
                showImg(cur + 1);
            }, DETAIL_AUTOPLAY_MS);
        };
        const go = (i, dir) => { showImg(i, dir); restartAutoplay(); };
        // Glisser sur la photo : suivante (vers la gauche) ou précédente (vers la droite), comme les chevrons.
        if (images.length > 1) onSwipe(main, (dir) => go(cur + dir, dir));
        if (images.length > 1) {
            [[-1, ICON.left, 'Photo précédente'], [1, ICON.right, 'Photo suivante']].forEach(([dir, html, label]) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'tc-nav big ' + (dir < 0 ? 'prev' : 'next');
                b.setAttribute('aria-label', label);
                b.innerHTML = html;
                b.addEventListener('click', () => go(cur + dir, dir));
                main.appendChild(b);
            });
        }
        if (images.length > 1) {
            const thumbs = document.createElement('div');
            thumbs.className = 'pd-thumbs';
            images.forEach((src, i) => {
                const t = document.createElement('button');
                t.type = 'button';
                t.innerHTML = '<img alt="" draggable="false">';
                t.firstChild.src = src;
                t.addEventListener('click', () => go(i));
                thumbs.appendChild(t);
            });
            imgArea.appendChild(thumbs);
        }
        showImg(0);
        restartAutoplay();

        const title = document.createElement('div');
        title.className = 'pd-title';
        title.innerHTML = '<div class="mf"></div><h2 class="nm"></h2>' + (product.sub ? '<div class="sb"></div>' : '');
        title.querySelector('.mf').textContent = product.manufacturer || '';
        title.querySelector('.nm').textContent = product.name;
        if (product.sub) title.querySelector('.sb').textContent = product.sub;

        // Onglets : « Tailles » d'abord s'il y en a, puis les onglets de description.
        const tabs = [];
        const opts = ((product.sizes && product.sizes.options) || []).filter((o) => (o.label || '').trim() !== '');
        if (opts.length) tabs.push({ kind: 'sizes', title: 'Tailles', options: opts });
        (product.description_tabs || []).forEach((t) => {
            const content = t.content != null ? t.content : (t.content_markdown || '');
            const ttl = (t.title || '').trim();
            if (ttl === '' && !String(content).trim()) return;
            tabs.push({ kind: 'md', title: ttl || 'Onglet', content: String(content) });
        });

        const tabBar = document.createElement('div');
        tabBar.className = 'pd-tabs';
        const body = document.createElement('div');
        body.className = 'pd-body';
        let curTab = 0;
        const showTab = (i, dir) => {
            curTab = i;
            tabBar.querySelectorAll('button').forEach((b, k) => b.classList.toggle('on', k === i));
            const btn = tabBar.children[i];
            if (btn && btn.scrollIntoView) btn.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: 'smooth' });
            body.textContent = '';
            body.scrollTop = 0;
            const t = tabs[i];
            let el;
            if (t.kind === 'sizes') el = sizesTable(t.options, userFilters);
            else {
                el = document.createElement('div');
                el.className = 'md';
                el.appendChild(renderMarkdown(t.content));
            }
            if (dir) el.classList.add(dir > 0 ? 'from-right' : 'from-left');
            body.appendChild(el);
        };
        // Glisser sur le texte : onglet suivant / précédent (sans boucler), comme toucher l'onglet.
        onSwipe(body, (dir) => {
            const next = curTab + dir;
            if (tabs.length > 1 && next >= 0 && next < tabs.length) showTab(next, dir);
        });
        tabs.forEach((t, i) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.textContent = t.title;
            b.addEventListener('click', () => { if (i !== curTab) showTab(i, i > curTab ? 1 : -1); });
            tabBar.appendChild(b);
        });

        // Écran fiche : image à gauche, texte à droite ; le nom est déjà dans le bandeau.
        if (panel.classList.contains('pd-full')) {
            const side = document.createElement('div');
            side.className = 'pd-side';
            // Ni sous-titre ni catégorie au-dessus des onglets : le bandeau porte déjà fabricant et nom.
            side.append(tabBar, body);
            panel.append(imgArea, side);
            if (product.name) $('pp-title').textContent = product.name;
        } else panel.append(imgArea, title, tabBar, body);
        if (loading && !tabs.length) {
            // Fiche complète en route : onglets et texte en squelette plutôt qu'un voile.
            tabBar.innerHTML = '<span class="sk" style="height:2.75rem;width:6.5rem;border-radius:999px"></span><span class="sk" style="height:2.75rem;width:8rem;border-radius:999px"></span>';
            body.innerHTML = [92, 100, 84, 96, 70, 0, 88, 76].map((w) => (w ? skLine(w) : '<span style="display:block;height:1rem"></span>')).join('');
        } else if (tabs.length) showTab(0);
        else if (!loading) body.innerHTML = '<div class="pd-empty">' + ICON.doc + '<b>Aucun détail disponible</b><span>Ce produit n\'a pas encore de description.</span></div>';

    }

    /** Tableau des tailles : les lignes compatibles avec les mesures choisies sont surlignées (« Suggestion »). */
    function sizesTable(options, userFilters) {
        const rules = pro.rules || [];
        const buckets = [];
        const dimTitles = new Map();
        rules.forEach((node) => {
            if (!node.dimensionKey) return;
            if (node.title) dimTitles.set(node.dimensionKey, node.title);
            node.children.forEach((c) => {
                if (userFilters && userFilters.has(c.id) && typeof c.min === 'number' && typeof c.max === 'number') {
                    buckets.push({ dimKey: node.dimensionKey, min: c.min, max: c.max });
                }
            });
        });

        const rows = options.map((opt) => {
            const perDim = {};
            if (!buckets.length) return { opt, matched: false, perDim };
            let all = true;
            let any = false;
            buckets.forEach((bk) => {
                const m = opt.measurements && opt.measurements[bk.dimKey];
                if (!m || typeof m.min !== 'number' || typeof m.max !== 'number') { all = false; return; }
                any = true;
                if (m.min <= bk.max && bk.min <= m.max) perDim[bk.dimKey] = true; else all = false;
            });
            return { opt, matched: all && any, perDim };
        });

        const dims = [];
        rows.forEach((r) => Object.keys(r.opt.measurements || {}).forEach((k) => { if (!dims.includes(k)) dims.push(k); }));
        const human = (k) => k.split('_').map((w) => (w ? w[0].toUpperCase() + w.slice(1) : w)).join(' ');

        const wrap = document.createElement('div');
        wrap.innerHTML = '<div class="sz-head"><b>Tailles disponibles</b>' + (rows.some((r) => r.matched) ? '<span class="sz-badge">✓ Suggestion</span>' : '') + '</div>';
        const table = document.createElement('table');
        table.className = 'sz-table';
        const head = document.createElement('tr');
        ['Taille'].concat(dims.map((d) => dimTitles.get(d) || human(d))).forEach((h) => {
            const th = document.createElement('th');
            th.textContent = h;
            head.appendChild(th);
        });
        table.appendChild(head);
        rows.forEach((r) => {
            const tr = document.createElement('tr');
            if (r.matched) tr.className = 'hit';
            const first = document.createElement('td');
            first.textContent = (r.matched ? '✓ ' : '') + r.opt.label;
            tr.appendChild(first);
            dims.forEach((d) => {
                const m = r.opt.measurements && r.opt.measurements[d];
                const td = document.createElement('td');
                td.textContent = m ? (m.displayRange || (m.min + '–' + m.max)) : '—';
                if (!m) td.className = 'none';
                else if (r.perDim[d]) td.className = 'on';
                tr.appendChild(td);
            });
            table.appendChild(tr);
        });
        wrap.appendChild(table);
        return wrap;
    }

    /* ---------- Labos prioritaires ---------- */

    let labDraft = [];
    /* ---------- Volet Patient : les questions sous la racine Patient (toujours toute cochée, jamais affichée) ---------- */
    function patientRoot() {
        return pro.qc && pro.qc.steps.find((s) => s.node.id === 'patient');
    }

    function patientNodes() {
        const sel = pro.qc.selections;
        return nodesForStep('patient')
            .filter((n) => !(n.visibilityRule == null && n.selectionType === 'multi'))
            .filter((n) => nodeGate(n, sel).state === 'visible')
            .map((n) => ({ node: n, children: n.children.filter((c) => isChildVisible(c, sel)) }))
            .filter((q) => q.children.length);
    }

    function renderPatient() {
        const body = $('pt-drawer-body');
        const sel = pro.qc.selections;
        body.textContent = '';
        patientNodes().forEach(({ node, children }) => {
            const sec = document.createElement('section');
            sec.className = 'pt-q';
            sec.innerHTML = '<h3></h3><div class="pt-chips"></div>';
            sec.querySelector('h3').textContent = node.title;
            const chips = sec.lastChild;
            const cur = sel[node.id] || [];
            children.forEach((c) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'pt-chip' + (cur.includes(c.id) ? ' on' : '');
                b.setAttribute('aria-pressed', cur.includes(c.id) ? 'true' : 'false');
                b.textContent = firstLine(c.label);
                // Toucher le choix actif l'enlève : tout est facultatif.
                b.addEventListener('click', () => {
                    pro.qc.selections = toggleSelection(pro.rules, pro.qc.selections, node.id, c.id);
                    renderQc();
                });
                chips.appendChild(b);
            });
            body.appendChild(sec);
        });
        if (!body.childNodes.length) body.innerHTML = '<p class="dw-empty">Aucun critère patient.</p>';
        $('pt-clear').disabled = stepPicks('patient').length === 0;
    }

    /** Résumé sur le bouton Patient de l'écran Pathologie, et contenu du volet s'il est ouvert. */
    function paintPatient() {
        if (!pro.qc) return;
        const sum = sphereSummary('patient');
        $('qa-patient-sum').textContent = sum || 'Facultatif';
        $('qa-patient').classList.toggle('set', !!sum);
        $('qa-patient').hidden = !patientRoot();
        if ($('pt-drawer').classList.contains('on')) renderPatient();
    }

    function openPatient() {
        if (!pro.qc) return;
        const view = document.querySelector('.view.on') || $('view-qc-home');
        const back = $('pt-drawer-back');
        const drawer = $('pt-drawer');
        // Un seul volet, posé dans l'écran courant (sphères ou pathologie).
        if (back.parentNode !== view) view.append(back, drawer);
        renderPatient();
        drawer.querySelector('.pd-drawer-body').scrollTop = 0;
        back.hidden = false;
        void back.offsetWidth;
        back.classList.add('on');
        drawer.classList.add('on');
        drawer.setAttribute('aria-hidden', 'false');
    }

    function closePatient(instant) {
        const back = $('pt-drawer-back');
        const drawer = $('pt-drawer');
        drawer.classList.remove('on');
        drawer.setAttribute('aria-hidden', 'true');
        back.classList.remove('on');
        if (instant) back.hidden = true;
        else setTimeout(() => { if (!back.classList.contains('on')) back.hidden = true; }, 320);
    }

    $('qa-patient').addEventListener('click', openPatient);
    $('pt-drawer-x').addEventListener('click', () => closePatient());
    $('pt-drawer-back').addEventListener('click', () => closePatient());
    $('pt-done').addEventListener('click', () => closePatient());
    $('pt-clear').addEventListener('click', () => {
        if (!pro.qc) return;
        const draft = Object.assign({}, pro.qc.selections);
        nodesForStep('patient').forEach((n) => { if (!(n.visibilityRule == null && n.selectionType === 'multi')) delete draft[n.id]; });
        pro.qc.selections = draft;
        renderQc();
    });

    /* ---------- Volet « Détails » : critères choisis, par étape, et le protocole d'où l'on vient ---------- */
    function openDrawer() {
        const p = pro.products;
        if (!p) return;
        const body = $('pl-drawer-body');
        body.textContent = '';
        const sel = p.selections || {};
        const SECTIONS = [
            // route : le chemin choisi, sans les titres de niveaux (Segment, Type de pathologie…).
            { root: 'zone', name: 'Localisation', c: '#36B6FF', t: '#154263', route: true },
            { root: 'path_type', name: 'Pathologie', c: '#FB8D40', t: '#393A41', route: true },
            { root: 'patient', name: 'Patient', c: '#25C2C4', t: '#124459', pills: true },
        ];
        let any = false;
        SECTIONS.forEach((sec) => {
            // Comme le résumé des sphères : on saute les nœuds racine à choix multiple (ce sont des cases « à afficher »,
            // pas des critères), et l'on range type puis pathologie avant les critères facultatifs.
            const rank = (n) => (n.id === 'path_type' ? 0 : n.children.some((c) => c.db_id != null) ? 1 : 2);
            const rows = nodesForStep(sec.root)
                .filter((n) => !(n.visibilityRule == null && n.selectionType === 'multi'))
                .sort((x, y) => (sec.root === 'path_type' ? rank(x) - rank(y) : 0))
                .map((n) => {
                    const ids = sel[n.id] || [];
                    const labels = ids.map((id) => (n.children.find((c) => c.id === id) || {}).label).filter(Boolean).map(firstLine);
                    return labels.length ? { title: n.title, labels } : null;
                }).filter(Boolean);
            if (!rows.length) return;
            any = true;
            const el = document.createElement('section');
            el.className = 'dw-sec';
            el.style.setProperty('--c', sec.c);
            el.style.setProperty('--t', sec.t);
            el.innerHTML = '<h3><i></i><span></span></h3>';
            el.querySelector('h3 span').textContent = sec.name;
            // Localisation, Pathologie : le chemin choisi (›). Patient : les choix seuls, à la suite.
            if (sec.route || sec.pills) {
                const route = document.createElement('div');
                route.className = sec.route ? 'dw-route' : 'dw-chips';
                rows.flatMap((r) => r.labels).forEach((l, i) => {
                    if (i && sec.route) route.insertAdjacentHTML('beforeend', '<span class="dw-sep">' + ICON.right + '</span>');
                    const chip = document.createElement('span');
                    chip.className = 'dw-chip';
                    chip.textContent = l;
                    route.appendChild(chip);
                });
                el.appendChild(route);
                body.appendChild(el);
                return;
            }
            rows.forEach((r) => {
                const row = document.createElement('div');
                row.className = 'dw-row';
                row.innerHTML = '<small></small><div class="dw-chips"></div>';
                row.querySelector('small').textContent = r.title;
                r.labels.forEach((l) => {
                    const chip = document.createElement('span');
                    chip.className = 'dw-chip';
                    chip.textContent = l;
                    row.lastChild.appendChild(chip);
                });
                el.appendChild(row);
            });
            body.appendChild(el);
        });
        if (p.from && p.groupLabel) {
            any = true;
            const el = document.createElement('section');
            el.className = 'dw-sec';
            const f = p.from;
            el.style.setProperty('--c', f.phaseColor || '#CCA2F3');
            el.style.setProperty('--pt', mixHex(f.phaseColor || '#CCA2F3', '#1A3757', .2));
            // La phase d'abord, bien visible : numéro coloré « Phase 2/3 » + son titre ; puis le groupe et le protocole.
            el.innerHTML = '<h3><i></i><span>Protocole</span></h3>'
                + '<div class="dw-proto"><div class="dw-phase"><span class="dw-pnum"></span><span class="dw-ptxt"><small></small><b></b></span></div>'
                + '<div class="dw-pgroup"><small>Groupe</small><span></span></div><div class="dw-pname"></div></div>';
            el.querySelector('.dw-pnum').textContent = f.phaseNum || '•';
            el.querySelector('.dw-ptxt small').textContent = f.phaseNum ? 'Phase ' + f.phaseNum + (f.phaseCount ? ' sur ' + f.phaseCount : '') : 'Phase';
            // « Phase 1 — Phase aiguë » : le numéro est déjà au-dessus, on ne garde que le titre.
            el.querySelector('.dw-ptxt b').textContent = (f.phase || '').replace(/^\s*phase\s*\d+\s*[—–:.-]\s*/i, '');
            el.querySelector('.dw-pgroup span').textContent = p.groupLabel;
            el.querySelector('.dw-pname').textContent = f.protocol || '';
            body.appendChild(el);
        }
        if (!any) body.innerHTML = '<p class="dw-empty">Aucun critère sélectionné.</p>';
        const back = $('pl-drawer-back');
        back.hidden = false;
        void back.offsetWidth;
        back.classList.add('on');
        $('pl-drawer').classList.add('on');
        $('pl-drawer').setAttribute('aria-hidden', 'false');
    }

    function closeDrawer(instant) {
        const back = $('pl-drawer-back');
        const drawer = $('pl-drawer');
        drawer.classList.remove('on');
        drawer.setAttribute('aria-hidden', 'true');
        back.classList.remove('on');
        if (instant) back.hidden = true;
        else setTimeout(() => { if (!back.classList.contains('on')) back.hidden = true; }, 320);
    }

    $('pl-details').addEventListener('click', openDrawer);
    $('pl-drawer-x').addEventListener('click', () => closeDrawer());
    $('pl-drawer-back').addEventListener('click', () => closeDrawer());

    $('pl-labos').addEventListener('click', () => {
        labDraft = pro.mfgPriority.slice();
        renderLabs();
        openDialog('dlg-labos');
    });

    const GRIP = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M5 8h14M5 12h14M5 16h14"/></svg>';
    const PLUS = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>';
    const CROSS = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>';

    /**
     * Priorité fabricants, comme ManufacturerPriorityModal de l'application :
     * à gauche les fabricants non choisis (toucher = ajouter en fin de liste), à droite la liste
     * de priorité numérotée. « fresh » : nom qui vient d'arriver, il « tombe » dans la liste.
     */
    function renderLabs(fresh) {
        const avail = ALL_MANUFACTURERS.filter((m) => !labDraft.includes(m)).sort((x, y) => x.localeCompare(y, 'fr'));
        $('lab-avail-n').textContent = '(' + avail.length + ')';
        $('lab-prio-n').textContent = labDraft.length ? '(' + labDraft.length + ')' : '';
        $('lab-reset').hidden = labDraft.length === 0;
        $('lab-tip').hidden = labDraft.length < 2;

        const left = $('lab-avail');
        left.textContent = '';
        if (!avail.length) left.innerHTML = '<div class="lab-empty">Tous les fabricants sont dans la liste de priorité.</div>';
        else {
            const pills = document.createElement('div');
            pills.className = 'lab-pills';
            avail.forEach((m) => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'lab-pill';
                b.innerHTML = PLUS + '<span></span>';
                b.querySelector('span').textContent = m;
                b.addEventListener('click', () => { labDraft = labDraft.concat(m); renderLabs(m); });
                pills.appendChild(b);
            });
            left.appendChild(pills);
        }

        const right = $('lab-prio');
        right.textContent = '';
        if (!labDraft.length) {
            right.innerHTML = '<div class="lab-empty">Aucun fabricant prioritaire. Touchez un nom à gauche pour l\'ajouter.</div>';
            return;
        }
        labDraft.forEach((m, i) => {
            const row = document.createElement('div');
            row.className = 'lab-item' + (m === fresh ? ' in' : '');
            row.dataset.name = m;
            row.innerHTML = '<span class="grip">' + GRIP + '</span><span class="rank">' + (i + 1) + '</span><span class="nm"></span>'
                + '<button type="button" class="rm" aria-label="Retirer">' + CROSS + '</button>';
            row.querySelector('.nm').textContent = m;
            row.querySelector('.rm').addEventListener('click', () => { labDraft = labDraft.filter((x) => x !== m); renderLabs(); });
            makeReorderable(row, right);
            right.appendChild(row);
        });
        if (fresh) {
            const added = right.querySelector('.lab-item.in');
            if (added) added.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
        }
    }

    /**
     * Déplacer une ligne : appui long (350 ms) n'importe où sur la ligne, ou appui direct sur la poignée,
     * puis glisser. La ligne suit le doigt et prend la place des voisines qu'elle dépasse à moitié.
     * Un glissé avant la fin de l'appui long reste un défilement de la liste.
     */
    const HOLD_MS = 350;
    function makeReorderable(row, list) {
        let timer = null;
        let drag = null;
        const startDrag = (e) => {
            drag = { y: e.clientY, pid: e.pointerId };
            row.classList.remove('holding');
            row.classList.add('dragging');
            try { row.setPointerCapture(e.pointerId); } catch (err) { /* capture impossible : le suivi reste au document */ }
            if (navigator.vibrate) navigator.vibrate(15);
        };
        const cancelHold = () => { clearTimeout(timer); timer = null; row.classList.remove('holding'); };

        row.addEventListener('pointerdown', (e) => {
            if (e.button !== 0 || e.target.closest('.rm')) return;
            const onGrip = !!e.target.closest('.grip');
            const down = { x: e.clientX, y: e.clientY, pointerId: e.pointerId, clientY: e.clientY };
            if (onGrip) { e.preventDefault(); startDrag(down); return; }
            row.classList.add('holding');
            timer = setTimeout(() => { timer = null; startDrag(down); }, HOLD_MS);
            // Pendant l'appui, le pointeur peut quitter la ligne (défilement rapide) : on le suit sur tout le document.
            const watchMove = (ev) => { if (ev.pointerId === down.pointerId && Math.hypot(ev.clientX - down.x, ev.clientY - down.y) > 8) stopWatch(); };
            const stopWatch = () => {
                cancelHold();
                document.removeEventListener('pointermove', watchMove);
                document.removeEventListener('pointerup', stopWatch);
                document.removeEventListener('pointercancel', stopWatch);
            };
            document.addEventListener('pointermove', watchMove);
            document.addEventListener('pointerup', stopWatch);
            document.addEventListener('pointercancel', stopWatch);
        });
        row.addEventListener('pointermove', (e) => {
            if (!drag) return;
            e.preventDefault();
            let dy = e.clientY - drag.y;
            // Passer au-dessus / au-dessous d'une voisine quand on la dépasse de moitié.
            const prev = row.previousElementSibling;
            const next = row.nextElementSibling;
            const before = row.offsetTop;
            // On déplace toujours la voisine, jamais la ligne tenue : retirée du DOM, elle perdrait le pointeur.
            if (prev && dy < -prev.offsetHeight / 2) list.insertBefore(prev, row.nextSibling);
            else if (next && dy > next.offsetHeight / 2) list.insertBefore(next, row);
            drag.y += row.offsetTop - before;
            dy = e.clientY - drag.y;
            row.style.transform = 'translateY(' + dy + 'px)';
            // Près des bords de la liste : elle défile toute seule.
            const box = list.getBoundingClientRect();
            if (e.clientY < box.top + 30) list.scrollTop -= 8;
            else if (e.clientY > box.bottom - 30) list.scrollTop += 8;
        });
        // Pendant un déplacement au doigt, la liste ne doit pas défiler.
        row.addEventListener('touchmove', (e) => { if (drag) e.preventDefault(); }, { passive: false });
        const finish = () => {
            cancelHold();
            if (!drag) return;
            drag = null;
            row.classList.remove('dragging');
            row.style.transform = '';
            labDraft = Array.from(list.querySelectorAll('.lab-item')).map((r) => r.dataset.name);
            renderLabs();
        };
        row.addEventListener('pointerup', finish);
        row.addEventListener('pointercancel', finish);
    }

    $('lab-reset').addEventListener('click', () => { labDraft = []; renderLabs(); });
    $('lab-apply').addEventListener('click', () => {
        pro.mfgPriority = labDraft.slice();
        try { localStorage.setItem(MFG_PRIORITY_KEY, JSON.stringify(pro.mfgPriority)); } catch (e) { /* préférence perdue au rechargement */ }
        closeDialogs();
        $('pl-labos').classList.toggle('on', pro.mfgPriority.length > 0);
        if (pro.products && pro.products.items) renderProductList();
        if (currentView === 'find') renderFind();
    });

    /* QR (vidéos des fiches : à scanner avec son téléphone). */
    function qrSvg(text) {
        const qr = qrcode(0, 'M');
        qr.addData(text);
        qr.make();
        const size = qr.getModuleCount();
        let path = '';
        for (let r = 0; r < size; r++) for (let c = 0; c < size; c++) if (qr.isDark(r, c)) path += 'M' + c + ' ' + r + 'h1v1h-1z';
        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="-2 -2 ' + (size + 4) + ' ' + (size + 4) + '" shape-rendering="crispEdges"><path fill="#14224A" d="' + path + '"/></svg>';
    }

    /* =====================================================================
     * DISPOSITIFS MÉDICAUX — tout le catalogue en grille, recherche sur l'écran
     * ===================================================================== */

    function openFind() {
        proOpen('find');
        $('fp-input').value = pro.find.q;
        if (pro.catalog) { renderFind(); return; }
        findSideSkeleton();
        gridSkeleton($('fp-scroll'));
        proGet('/products')
            .then((d) => { pro.catalog = (d && d.data) || []; renderFind(); })
            .catch((e) => {
                if (e.message === 'pro-auth') return;
                $('fp-side').textContent = '';
                $('fp-scroll').innerHTML = '<div class="pl-empty"><b>Chargement impossible</b>Vérifiez la connexion puis réessayez.</div>';
            });
    }

    function findSideSkeleton() {
        const group = (n) => '<div class="fp-group"><span class="sk" style="height:.9rem;width:55%;margin-bottom:.9rem"></span>'
            + Array.from({ length: n }, (_, i) => '<div class="sk-rail" style="min-height:2.6rem;padding:.3rem 0"><span class="sk" style="width:1.3rem;height:1.3rem;border-radius:.35rem"></span><span class="sk" style="height:.85rem;width:' + (45 + (i * 13) % 35) + '%"></span></div>').join('') + '</div>';
        $('fp-side').innerHTML = group(6) + group(4);
    }

    const norm = (s) => (s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');

    /** Produits qui passent la recherche et les filtres, sauf la facette « skip » (pour compter ses options). */
    function findMatches(skip) {
        const f = pro.find;
        const words = norm(f.q).split(/\s+/).filter(Boolean);
        return pro.catalog.filter((p) => {
            if (skip !== 'mfg' && f.mfgs.size && !f.mfgs.has(p.manufacturer)) return false;
            if (skip !== 'cat' && f.cats.size && !f.cats.has(p.category)) return false;
            const hay = norm([p.name, p.sub, p.manufacturer, p.category].join(' '));
            return words.every((w) => hay.includes(w));
        });
    }

    /**
     * Colonne de filtres (comme une boutique en ligne) : Laboratoires et Catégories, cases à cocher
     * avec le nombre de produits. Chaque nombre tient compte de la recherche et de l'autre filtre.
     */
    function renderFindSide() {
        const f = pro.find;
        const side = $('fp-side');
        const keepTop = side.scrollTop;
        side.textContent = '';
        if (f.mfgs.size || f.cats.size) {
            const reset = document.createElement('button');
            reset.type = 'button';
            reset.className = 'fp-reset';
            reset.textContent = 'Effacer les filtres';
            reset.addEventListener('click', () => { f.mfgs.clear(); f.cats.clear(); renderFind(); });
            side.appendChild(reset);
        }
        // « collapsible » : titre cliquable qui replie / déplie la liste (fermée par défaut).
        const facet = (title, key, set, field, collapsible) => {
            const counts = new Map();
            findMatches(key).forEach((p) => { if (p[field]) counts.set(p[field], (counts.get(p[field]) || 0) + 1); });
            const values = Array.from(new Set(pro.catalog.map((p) => p[field]).filter(Boolean))).sort((a, b) => a.localeCompare(b, 'fr'));
            if (!values.length) return;
            const g = document.createElement('div');
            g.className = 'fp-group';
            if (collapsible) {
                const open = f.catsOpen;
                g.classList.add('fold');
                g.classList.toggle('open', open);
                const head = document.createElement('button');
                head.type = 'button';
                head.className = 'fp-fold';
                head.setAttribute('aria-expanded', open ? 'true' : 'false');
                // Repliée avec des cases cochées : le nombre reste visible à côté du titre.
                head.innerHTML = '<h3></h3>' + (set.size ? '<span class="cnt">' + set.size + '</span>' : '') + ICON.chev;
                head.querySelector('h3').textContent = title;
                head.addEventListener('click', () => { f.catsOpen = !f.catsOpen; renderFindSide(); });
                g.appendChild(head);
            } else {
                g.innerHTML = '<h3></h3>';
                g.querySelector('h3').textContent = title;
            }
            const list = document.createElement('div');
            list.className = 'fp-list';
            if (collapsible && !f.catsOpen) list.hidden = true;
            g.appendChild(list);
            values.forEach((v) => {
                const n = counts.get(v) || 0;
                const row = document.createElement('button');
                row.type = 'button';
                row.className = 'fp-check' + (set.has(v) ? ' on' : '');
                row.disabled = n === 0 && !set.has(v);
                row.innerHTML = '<i>' + ICON.check + '</i><span class="lbl"></span><span class="n"></span>';
                row.querySelector('.lbl').textContent = v;
                row.querySelector('.n').textContent = n;
                row.addEventListener('click', () => { if (set.has(v)) set.delete(v); else set.add(v); renderFind(); });
                list.appendChild(row);
            });
            side.appendChild(g);
        };
        facet('Laboratoires', 'mfg', f.mfgs, 'manufacturer');
        facet('Catégories', 'cat', f.cats, 'category', true);
        side.scrollTop = keepTop;
    }

    function renderFind() {
        if (!pro.catalog) return;
        const f = pro.find;
        $('fp-clear').hidden = f.q === '';
        renderFindSide();

        // Ordre du catalogue tel quel : la priorité fabricants (Labos) ne vaut que pour Que choisir.
        const hits = findMatches(null);
        const box = $('fp-scroll');
        box.textContent = '';
        box.scrollTop = 0;
        if (!hits.length) {
            box.innerHTML = '<div class="pl-empty">' + ICON.search + '<b>Aucun produit trouvé.</b>Essayez un autre mot ou retirez un filtre.</div>';
            return;
        }
        // Même grille et même fiche (écran à part) que l'étape dispositifs de Que choisir.
        box.appendChild(productGrid(hits, (item) => {
            if (document.activeElement) document.activeElement.blur();
            openProductPage(item, new Set());
        }));
    }

    $('fp-input').addEventListener('input', () => { pro.find.q = $('fp-input').value; renderFind(); });
    $('fp-input').addEventListener('keydown', (e) => { if (e.key === 'Enter') e.target.blur(); });
    $('fp-clear').addEventListener('click', () => { pro.find.q = ''; $('fp-input').value = ''; renderFind(); });

    /* =====================================================================
     * FENÊTRES ET MARKDOWN
     * ===================================================================== */

    /* Fenêtre « informations » d'une phase : pictogramme 2.5D en grand (même dessin que dans la liste), texte à droite ;
       plusieurs groupes d'information dans la phase → onglets. Entrée : la fenêtre (animation commune), puis le
       pictogramme qui surgit et le texte qui monte ; sortie : animation commune des fenêtres. */
    function openPhaseInfo(infos, num, phaseName, phColor) {
        const dlg = $('dlg-pinfo');
        dlg.style.setProperty('--ph', phColor);
        $('pf-kicker').textContent = 'Phase ' + num + ' · ' + phaseName;
        const tabs = $('pf-tabs');
        tabs.textContent = '';
        tabs.hidden = infos.length < 2;
        const show = (i, animate) => {
            const g = infos[i];
            $('pf-title').textContent = g.label;
            const art = $('pf-art');
            art.textContent = '';
            const key = protoIconFor(g) || 'shield';
            art.appendChild(protoIconSvg(key, '#FACB2F'));
            const body = $('pf-body');
            body.textContent = '';
            body.appendChild(renderMarkdown(g.content || ''));
            // Le texte commence souvent par le nom du groupe : déjà le titre de la fenêtre, on ne le répète pas.
            const first = body.querySelector('.md > :first-child, :scope > :first-child');
            const norm = (t) => String(t || '').trim().toLowerCase();
            if (first && /^H[1-4]$/.test(first.tagName) && norm(first.textContent) === norm(g.label)) first.remove();
            body.scrollTop = 0;
            tabs.querySelectorAll('button').forEach((b, k) => b.setAttribute('aria-selected', k === i ? 'true' : 'false'));
            if (animate) {
                dlg.classList.remove('swap');
                void dlg.offsetWidth;
                dlg.classList.add('swap');
            }
        };
        infos.forEach((g, i) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'pf-tab';
            b.textContent = g.label;
            b.addEventListener('click', () => show(i, true));
            tabs.appendChild(b);
        });
        show(0, false);
        dlg.classList.remove('swap');
        openDialog('dlg-pinfo');
    }

    function showMarkdown(title, content) {
        $('md-title').textContent = title;
        const body = $('md-body');
        body.textContent = '';
        body.appendChild(renderMarkdown(content || ''));
        body.scrollTop = 0;
        openDialog('dlg-md');
    }

    let confirmAction = null;
    function confirmDialog(title, text, okLabel, danger, action) {
        $('cf-title').textContent = title;
        $('cf-text').textContent = text;
        $('cf-ok').textContent = okLabel;
        $('cf-ok').className = 'btn ' + (danger ? 'btn-danger' : 'btn-primary');
        confirmAction = action;
        openDialog('dlg-confirm');
    }
    $('cf-ok').addEventListener('click', () => { const a = confirmAction; confirmAction = null; closeDialogs(); if (a) a(); });

    /** Premier paragraphe utile d'une fiche (lib/MarkdownIntro.ts). */
    function extractIntro(md) {
        if (!md) return '';
        const lines = md.replace(/\r\n?/g, '\n').split('\n');
        const isHeading = (l) => /^\s{0,3}#{1,6}\s+/.test(l);
        const sections = [];
        let cur = [];
        lines.forEach((l) => { if (isHeading(l)) { sections.push(cur); cur = []; } else cur.push(l); });
        sections.push(cur);
        const ordered = sections.length > 1 ? [sections[1]].concat(sections.slice(2), [sections[0]]) : sections;
        for (const sec of ordered) {
            const t = sec.join('\n')
                .replace(/```[\s\S]*?```/g, ' ').replace(/^\s*>\s?/gm, '').replace(/^\s*[-*+]\s+/gm, '').replace(/^\s*\d+\.\s+/gm, '')
                .replace(/!\[[^\]]*\]\([^)]*\)/g, '').replace(/\[([^\]]*)\]\([^)]*\)/g, '$1').replace(/[*_`|]/g, '')
                .replace(/\s+/g, ' ').trim();
            if (t) return t;
        }
        return '';
    }

    /*
     * Markdown des fiches (SimpleMarkdown de l'application) : titres, listes, tableaux, gras, italique.
     * Sur l'écran, rien ne mène ailleurs : les liens restent du texte, une vidéo YouTube devient un QR à scanner,
     * un SVG intégré est affiché comme image (jamais injecté tel quel dans la page).
     */
    /* Lien [texte](url) : la borne ne sort pas sur le web ; toucher le lien ouvre un QR code à scanner avec son téléphone. */
    function mdLink(text, url) {
        url = String(url || '').trim();
        const label = String(text || '').trim() || url;
        if (!/^https?:\/\//i.test(url)) { const s = document.createElement('span'); s.textContent = label; return s; }
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'lnk';
        b.textContent = label;
        b.addEventListener('click', (e) => { e.stopPropagation(); showLinkQr(label, url); });
        return b;
    }

    function mdImage(url) {
        const img = document.createElement('img');
        img.className = 'media';
        img.alt = '';
        img.draggable = false;
        img.addEventListener('error', () => img.remove());
        img.src = assetUrl(url);
        return img;
    }

    function showLinkQr(label, url) {
        $('lq-title').textContent = label;
        $('lq-qr').innerHTML = qrSvg(url);
        let host = url;
        try { host = new URL(url).hostname.replace(/^www\./, ''); } catch (e) { /* URL illisible : on l'affiche telle quelle */ }
        $('lq-host').textContent = host;
        $('lq-kind').textContent = /\.pdf(\?|#|$)/i.test(url) ? 'Document PDF' : 'Page web';
        openDialog('dlg-link');
    }
    $('lq-x').addEventListener('click', () => hideDialog($('dlg-link')));

    function renderMarkdown(content) {
        const frag = document.createDocumentFragment();
        const lines = String(content || '').replace(/\r\n/g, '\n').split('\n');
        const divider = /^\s*\|?\s*:?-{2,}:?\s*(\|\s*:?-{2,}:?\s*)*\|?\s*$/;
        const isRow = (l) => l.trim().startsWith('|') || l.includes('|');
        const cells = (l) => { let s = l.trim(); if (s.startsWith('|')) s = s.slice(1); if (s.endsWith('|')) s = s.slice(0, -1); return s.split('|').map((c) => c.trim()); };
        let list = null;

        const inline = (el, text) => {
            String(text).split(/(\[[^\]]*\]\([^)]*\)|\*\*[^*]+\*\*|\*[^*]+\*)/g).filter((t) => t !== '').forEach((tok) => {
                const link = tok.match(/^\[([^\]]*)\]\(([^)]*)\)$/);
                // Sans texte au milieu d'une ligne : une image aussi.
                if (link) el.appendChild(!link[1].trim() && !/(youtube\.com\/|youtu\.be\/)/i.test(link[2]) ? mdImage(link[2].trim()) : mdLink(link[1], link[2]));
                else if (/^\*\*.+\*\*$/.test(tok)) { const b = document.createElement('strong'); b.textContent = tok.slice(2, -2); el.appendChild(b); }
                else if (/^\*.+\*$/.test(tok)) { const i = document.createElement('em'); i.textContent = tok.slice(1, -1); el.appendChild(i); }
                else el.appendChild(document.createTextNode(tok));
            });
            return el;
        };

        for (let i = 0; i < lines.length; i++) {
            const t = lines[i].trim();
            const lm = t.match(/^[-*]\s+(.*)$/);
            if (!lm) list = null;
            if (t === '') continue;

            if (/<svg[\s>]/i.test(t)) {
                let j = i;
                const buf = [];
                while (j < lines.length) { buf.push(lines[j]); if (/<\/svg>/i.test(lines[j])) break; j++; }
                if (j < lines.length) {
                    const img = document.createElement('img');
                    img.className = 'media';
                    img.alt = '';
                    img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(buf.join('\n'));
                    frag.appendChild(img);
                    i = j;
                    continue;
                }
            }

            if (isRow(t) && i + 1 < lines.length && divider.test(lines[i + 1])) {
                const table = document.createElement('table');
                const header = cells(t);
                const htr = document.createElement('tr');
                header.forEach((c) => htr.appendChild(inline(document.createElement('th'), c)));
                table.appendChild(htr);
                let j = i + 2;
                while (j < lines.length && lines[j].trim() !== '' && isRow(lines[j])) {
                    const row = cells(lines[j]);
                    const tr = document.createElement('tr');
                    header.forEach((_, k) => tr.appendChild(inline(document.createElement('td'), row[k] || '')));
                    table.appendChild(tr);
                    j++;
                }
                frag.appendChild(table);
                i = j - 1;
                continue;
            }

            // [](url) : sans texte = média (vidéo YouTube, sinon image). [texte](url) = lien, voir mdLink.
            const media = t.match(/^\[\s*\]\(([^)]*)\)$/);
            if (media) {
                const url = media[1].trim();
                if (!/(youtube\.com\/|youtu\.be\/)/i.test(url)) {
                    frag.appendChild(mdImage(url));
                    continue;
                }
                if (/(youtube\.com\/|youtu\.be\/)/i.test(url)) {
                    const id = (url.match(/[?&]v=([\w-]{6,})/) || url.match(/youtu\.be\/([\w-]{6,})/) || url.match(/youtube\.com\/(?:embed|shorts)\/([\w-]{6,})/) || [])[1];
                    const box = document.createElement('div');
                    box.className = 'yt';
                    if (id) { const th = document.createElement('img'); th.src = 'https://img.youtube.com/vi/' + id + '/hqdefault.jpg'; th.alt = ''; box.appendChild(th); }
                    const qr = document.createElement('div');
                    qr.className = 'qr';
                    qr.innerHTML = qrSvg(url);
                    const cap = document.createElement('span');
                    cap.textContent = 'Vidéo : scannez le code avec votre téléphone pour la regarder.';
                    box.append(qr, cap);
                    frag.appendChild(box);
                    continue;
                }
            }

            const h = t.match(/^(#{1,4})\s+(.*)$/);
            if (h) { frag.appendChild(inline(document.createElement('h' + h[1].length), h[2])); continue; }
            if (lm) {
                if (!list) { list = document.createElement('ul'); frag.appendChild(list); }
                list.appendChild(inline(document.createElement('li'), lm[1]));
                continue;
            }
            frag.appendChild(inline(document.createElement('p'), t));
        }
        return frag;
    }
