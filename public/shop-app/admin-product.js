/* Fiche produit du CMS : choix (couleur, taille…) et une ligne de prix et de stock par combinaison. */
(function () {
    var data = window.shopProduct;
    var options = data.options;
    var rows = data.rows.map(function (r) { r.keys = r.keys ? r.keys.split('|') : []; return r; });
    // Clés des choix au moment où les lignes ont été faites : sert à suivre une ligne quand un choix est ajouté ou retiré.
    var order = options.map(function (o) { return o.key; });
    var box = document.getElementById('options');
    var body = document.querySelector('#variants tbody');
    var form = body.closest('form');

    function key() { return Math.random().toString(36).slice(2, 10) || 'k0'; }
    function el(tag, props, children) {
        var node = Object.assign(document.createElement(tag), props || {});
        (children || []).forEach(function (c) { node.append(c); });
        return node;
    }
    function input(props) { return el('input', Object.assign({ className: 'form-control', type: 'text' }, props)); }

    /* --- Choix --- */
    function drawOptions(focus) {
        box.replaceChildren.apply(box, options.map(function (option) {
            var name = input({ value: option.name, placeholder: 'Couleur, taille…', maxLength: 40, required: true, ariaLabel: 'Nom du choix' });
            name.setAttribute('list', 'option-names');
            name.oninput = function () {
                option.name = name.value;
                // « Couleur » : les pastilles sont presque toujours voulues.
                if (/^couleur$/i.test(name.value.trim()) && option.display === 'button') { option.display = 'color'; drawOptions(); box.querySelectorAll('.option-head input')[options.indexOf(option)].focus(); }
            };

            var display = el('select', { className: 'form-control', ariaLabel: 'Affichage dans la boutique' }, Object.keys(data.displays).map(function (d) {
                return el('option', { value: d, textContent: data.displays[d], selected: option.display === d });
            }));
            display.onchange = function () { option.display = display.value; drawOptions(); };

            var remove = el('button', { type: 'button', className: 'btn btn-sm btn-danger remove-option', textContent: 'Retirer ce choix' });
            remove.onclick = function () { options.splice(options.indexOf(option), 1); sync(); drawOptions(); };

            var values = option.values.map(function (value) {
                var label = input({ value: value.label, maxLength: 60, required: true, placeholder: 'Valeur', ariaLabel: 'Valeur' });
                label.dataset.key = value.key;
                label.oninput = function () { value.label = label.value; drawNames(); };
                label.onkeydown = function (e) { if (e.key === 'Enter') { e.preventDefault(); addValue(option); } };
                var drop = el('button', { type: 'button', textContent: '×', ariaLabel: 'Retirer ' + value.label });
                drop.onclick = function () {
                    if (option.values.length === 1) { alert('Gardez au moins une valeur, ou retirez le choix entier.'); return; }
                    option.values.splice(option.values.indexOf(value), 1); sync(); drawOptions();
                };
                var parts = [label, drop];
                if (option.display === 'color') {
                    value.color = value.color || '#ffffff';
                    var color = el('input', { type: 'color', value: value.color, ariaLabel: 'Couleur' });
                    color.oninput = function () { value.color = color.value; };
                    parts.unshift(color);
                }
                return el('span', { className: 'option-value' }, parts);
            });
            var add = el('button', { type: 'button', className: 'btn btn-sm btn-default add-value', textContent: 'Ajouter une valeur' });
            add.onclick = function () { addValue(option); };

            var help = option.display === 'photo' ? [el('p', { className: 'help-block', textContent: 'Après l’enregistrement, indiquez dans « Images » quelle photo montre chaque valeur.' })] : [];
            return el('div', { className: 'option-box' }, [el('div', { className: 'option-head' }, [name, display, remove]), el('div', { className: 'option-values' }, values.concat(add))].concat(help));
        }));
        document.getElementById('add-option').hidden = options.length >= data.maxOptions;
        if (focus) box.querySelector('[data-key="' + focus + '"]').focus();
    }

    function addValue(option) {
        var value = { key: key(), label: '', color: null };
        option.values.push(value);
        sync();
        drawOptions(value.key);
    }

    document.getElementById('add-option').onclick = function () {
        options.push({ key: key(), name: '', display: 'button', values: [{ key: key(), label: '', color: null }] });
        sync();
        drawOptions();
        box.lastElementChild.querySelector('input').focus();
    };

    /* --- Combinaisons --- */
    function combinations() {
        return options.reduce(function (all, option) {
            return all.flatMap(function (keys) { return option.values.map(function (v) { return keys.concat(v.key); }); });
        }, [[]]);
    }

    /** Refait les lignes. Une ligne existante garde son prix, son stock et son identifiant tant que ses valeurs existent. */
    function sync(first) {
        var left = rows.slice(), now = options.map(function (o) { return o.key; });
        var known = combinations().map(function (keys) {
            var i = left.findIndex(function (row) {
                return now.every(function (o, n) { var was = order.indexOf(o); return was < 0 || row.keys[was] === keys[n]; });
            });
            if (i < 0) return { keys: keys };
            var row = left.splice(i, 1)[0];
            return Object.assign({}, row, { keys: keys });
        });
        var model = rows.find(function (r) { return r.active; }) || {};
        rows = known.map(function (row) {
            // Au chargement, une combinaison sans ligne n'est pas vendue ; ajoutée à l'instant, elle l'est.
            return 'active' in row ? row : Object.assign(row, { active: !first || data.isNew, price_ht: model.price_ht, cost_ht: model.cost_ht, stock: 0, stock_alert: model.stock_alert === undefined ? 3 : model.stock_alert });
        });
        if (!options.length) rows[0].active = true;
        order = now;
        drawRows();
    }

    function label(keys) {
        return keys.map(function (k, i) { return (options[i].values.find(function (v) { return v.key === k; }) || {}).label || '…'; }).join(', ');
    }

    function drawRows() {
        document.getElementById('variants').closest('.panel').classList.toggle('simple', !options.length);
        document.getElementById('combo-help').hidden = !options.length;
        body.replaceChildren.apply(body, rows.map(function (row, i) {
            function field(name, props) {
                var node = input(Object.assign({ name: 'variants[' + i + '][' + name + ']', value: row[name] === null || row[name] === undefined ? '' : row[name], disabled: !row.active }, props));
                node.oninput = function () { row[name] = node.value; };
                return node;
            }
            function money(name, props) {
                var node = field(name, Object.assign({ inputMode: 'decimal' }, props));
                node.value = String(node.value).replace('.', ',');
                return node;
            }
            function hidden(name, value) { return el('input', { type: 'hidden', name: 'variants[' + i + '][' + name + ']', value: value, disabled: !row.active }); }

            var on = el('input', { type: 'checkbox', checked: row.active, ariaLabel: 'Vendre ' + label(row.keys) });
            on.onchange = function () { row.active = on.checked; drawRows(); };
            // Le stock d'une version existante se change dans l'onglet Stock, pour garder le journal.
            var stock = row.id
                ? el('a', { href: data.stockUrl.replace(/0$/, row.id), textContent: row.stock === undefined ? 'Voir' : row.stock })
                : field('stock', { type: 'number', min: 0, ariaLabel: 'Stock de départ' });

            return el('tr', { className: row.active ? '' : 'off' }, [
                el('td', { className: 'combo' }, [on]),
                el('td', { className: 'combo combo-name', textContent: label(row.keys) }),
                el('td', {}, [hidden('active', 1), hidden('id', row.id || ''), hidden('keys', row.keys.join('|')), field('sku', { maxLength: 60, ariaLabel: 'Référence' })]),
                el('td', {}, [money('price_ht', { required: true, ariaLabel: 'Prix HT' })]),
                el('td', {}, [money('cost_ht', { ariaLabel: 'Prix d’achat HT' })]),
                el('td', {}, [stock]),
                el('td', {}, [field('stock_alert', { type: 'number', min: 0, ariaLabel: 'Alerte de stock' })])
            ]);
        }));
    }

    function drawNames() {
        body.querySelectorAll('.combo-name').forEach(function (cell, i) { cell.textContent = label(rows[i].keys); });
    }

    document.getElementById('copy-price').onclick = function () {
        var model = rows.find(function (r) { return r.active; });
        if (!model) return;
        rows.forEach(function (r) { if (r.active) { r.price_ht = model.price_ht; r.cost_ht = model.cost_ht; } });
        drawRows();
    };

    form.addEventListener('submit', function () { document.getElementById('options-json').value = JSON.stringify(options); });

    drawOptions();
    sync(true);
})();
