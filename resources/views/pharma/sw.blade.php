/* Écrans Pharma — version {{ $version }} */
'use strict';

const CACHE = 'pharma-{{ $version }}';
const PAGE = @json($base ?: '/');
const ASSETS = @json($assets);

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

    // Images et polices (y compris logo de la pharmacie sur S3) : cache d'abord, mis à jour en arrière-plan.
    if (request.destination === 'image' || request.destination === 'font' || request.destination === 'style') {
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
