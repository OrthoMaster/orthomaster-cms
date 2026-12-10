/* Écrans Pharma — version {{ $version }} */
'use strict';

const CACHE = 'pharma-{{ $version }}';
const PAGE = @json($base ?: '/');
const ASSETS = @json($assets);

// Vidéo de l'économiseur : cache à part, jamais effacé par un changement de version de la page
// (son nom ne commence pas par « pharma- ») ; la page y garde une seule vidéo, la courante.
const SAVER_CACHE = 'pharmamedia';
const SAVER_PREFIX = (PAGE.replace(/\/$/, '')) + '/__saver/';

async function saverResponse(request) {
    const cache = await caches.open(SAVER_CACHE);
    const hit = await cache.match(request.url, { ignoreSearch: true });
    if (!hit) {
        return new Response('', { status: 404 });
    }
    const range = request.headers.get('range');
    const type = hit.headers.get('Content-Type') || 'video/mp4';
    if (!range) {
        return hit;
    }
    const blob = await hit.blob();
    const size = blob.size;
    const m = /bytes=(\d*)-(\d*)/.exec(range) || [];
    let start = m[1] === '' || m[1] === undefined ? NaN : parseInt(m[1], 10);
    let end = m[2] ? parseInt(m[2], 10) : size - 1;
    if (isNaN(start)) {
        // « bytes=-N » : les N derniers octets.
        start = Math.max(0, size - (parseInt(m[2], 10) || 0));
        end = size - 1;
    }
    end = Math.min(end, size - 1);
    if (start >= size || start > end) {
        return new Response('', { status: 416, headers: { 'Content-Range': 'bytes */' + size } });
    }
    return new Response(blob.slice(start, end + 1, type), {
        status: 206,
        headers: {
            'Content-Type': type,
            'Content-Length': String(end - start + 1),
            'Content-Range': 'bytes ' + start + '-' + end + '/' + size,
            'Accept-Ranges': 'bytes',
        },
    });
}

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE)
            .then((cache) => cache.addAll([PAGE, ...ASSETS]))
            .then(() => self.skipWaiting())
    );
});

// Les anciennes versions sont effacées : un écran ne garde qu'une copie de la page.
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((k) => k.startsWith('pharma-') && k !== CACHE).map((k) => caches.delete(k))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    if (request.method !== 'GET') {
        return;
    }

    const url = new URL(request.url);

    // Vidéo de l'économiseur gardée hors ligne (cache SAVER_CACHE, rempli par la page) : servie par morceaux
    // (Range → 206), sans quoi Safari ne lit pas une vidéo.
    if (url.origin === self.location.origin && url.pathname.startsWith(SAVER_PREFIX)) {
        event.respondWith(saverResponse(request));
        return;
    }

    // Les données ne sont jamais servies depuis le cache : l'écran doit savoir qu'il est hors ligne.
    if (url.origin === self.location.origin && url.pathname.startsWith('/api/')) {
        return;
    }

    // Page : réseau d'abord, copie hors ligne sinon.
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request)
                .then((response) => {
                    const copy = response.clone();
                    if (response.ok) {
                        caches.open(CACHE).then((cache) => cache.put(PAGE, copy));
                    }
                    return response;
                })
                .catch(() => caches.match(PAGE))
        );
        return;
    }

    // Images, polices et scripts (y compris logo de la pharmacie sur S3) : cache d'abord, mis à jour en arrière-plan.
    if (['image', 'font', 'style', 'script'].includes(request.destination)) {
        event.respondWith(
            caches.open(CACHE).then((cache) =>
                cache.match(request).then((cached) => {
                    const network = fetch(request)
                        .then((response) => {
                            if (response.ok || response.type === 'opaque') {
                                cache.put(request, response.clone());
                            }
                            return response;
                        })
                        .catch(() => cached);
                    return cached || network;
                })
            )
        );
    }
});
