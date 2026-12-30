/* Fiche produit et panier : les changements se font sans recharger la page. Sans JavaScript, liens et formulaires suffisent. */
(function () {
    var busy = false;

    /** Charge une page et remplace les blocs donnés. En cas de problème, on va simplement sur la page. */
    function swap(url, request, selectors, done) {
        if (busy) return;
        busy = true;
        fetch(url, Object.assign({ headers: { 'X-Requested-With': 'fetch' }, credentials: 'same-origin' }, request)).then(function (response) {
            if (!response.ok) throw new Error(response.status);
            return response.text().then(function (html) {
                var page = new DOMParser().parseFromString(html, 'text/html');
                var pairs = selectors.map(function (s) { return [document.querySelector(s), page.querySelector(s)]; });
                if (pairs.some(function (p) { return !p[0] || !p[1]; })) throw new Error('page');
                pairs.forEach(function (p) { p[0].replaceWith(p[1]); });
                busy = false;
                ready();
                done(response.url);
            });
        }).catch(function () { busy = false; request ? location.reload() : location.assign(url); });
    }

    /* --- Fiche : couleur, taille… --- */
    document.addEventListener('click', function (event) {
        var thumb = event.target.closest('.thumbs button');
        if (thumb) {
            document.getElementById('photo').src = thumb.dataset.src;
            document.querySelectorAll('.thumbs button').forEach(function (b) { b.setAttribute('aria-pressed', b === thumb); });
            return;
        }

        var choice = event.target.closest('.choice-values a');
        if (!choice || event.metaKey || event.ctrlKey || event.shiftKey) return;
        event.preventDefault();
        var id = choice.dataset.choice;
        document.querySelector('.product').setAttribute('aria-busy', 'true');
        swap(choice.href, null, ['.product'], function (url) {
            history.replaceState(null, '', url);
            var again = document.querySelector('[data-choice="' + id + '"]');
            if (again) again.focus({ preventScroll: true });
        });
    });

    /* --- Panier : − quantité + --- */
    var timer;
    function send(form) {
        clearTimeout(timer);
        if (busy) { timer = setTimeout(function () { send(form); }, 150); return; }
        if (!form.reportValidity()) return;
        var focused = document.activeElement && document.activeElement.dataset.step, id = form.quantity.id;
        swap(form.action, { method: 'POST', body: new FormData(form) }, ['main', '.top-links', '.tabs'], function () {
            var field = document.getElementById(id);
            var next = field && (focused ? field.form.querySelector('[data-step="' + focused + '"]') : field);
            if (next) next.focus({ preventScroll: true });
        });
    }
    document.addEventListener('click', function (event) {
        var step = event.target.closest('[data-step]');
        if (!step) return;
        var field = step.form.quantity;
        field.value = Math.min(+field.max, Math.max(0, (+field.value || 0) + +step.dataset.step));
        // Plusieurs appuis rapides ne font qu'un envoi.
        clearTimeout(timer);
        timer = setTimeout(function () { send(step.form); }, 350);
    });
    document.addEventListener('change', function (event) {
        if (event.target.matches('.stepper input')) send(event.target.form);
    });
    document.addEventListener('submit', function (event) {
        if (event.target.matches('.quantity')) { event.preventDefault(); send(event.target); }
    });

    function ready() {
        document.querySelectorAll('.quantity').forEach(function (form) {
            form.classList.add('auto');
            form.querySelectorAll('[data-step]').forEach(function (b) { b.hidden = false; });
        });
    }
    ready();
})();
