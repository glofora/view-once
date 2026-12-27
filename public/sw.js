// ==============================================================
// View Once — Progressive Web App Service Worker
// Privacy First: Dynamic secret notes (/n/*) are NEVER cached.
// ==============================================================

const CACHE_NAME = 'view-once-pwa-v5';

// Static assets to precache for offline capability
const PRECACHE_ASSETS = [
    '/offline',
    '/pwa.js',
    '/favicon.svg',
    '/favicon.ico',
    '/manifest.json',
    '/icons/icon-72x72.png',
    '/icons/icon-96x96.png',
    '/icons/icon-128x128.png',
    '/icons/icon-144x144.png',
    '/icons/icon-152x152.png',
    '/icons/icon-192x192.png',
    '/icons/icon-384x384.png',
    '/icons/icon-512x512.png',
    '/icons/maskable-icon-192x192.png',
    '/icons/maskable-icon-512x512.png',
    '/icons/apple-touch-icon.png',
    '/build/community.css'
];

// Install: precache static shell and activate immediately
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(PRECACHE_ASSETS).catch((err) => {
                console.warn('[PWA SW] Precache partial error (ignored for non-critical):', err);
            });
        }).then(() => self.skipWaiting())
    );
});

// Activate: clean up outdated caches and claim clients
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((name) => {
                    if (name.startsWith('view-once-pwa-') && name !== CACHE_NAME) {
                        return caches.delete(name);
                    }
                })
            );
        }).then(() => self.clients.claim())
    );
});

// Fetch: Privacy-focused routing
self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    // Only handle HTTP/HTTPS requests
    if (url.origin !== self.location.origin) return;

    // Do not handle non-GET requests (e.g. POST note submissions)
    if (request.method !== 'GET') {
        return;
    }

    // ==========================================================
    // ZERO RETENTION SECURITY POLICY:
    // Any secret note routes (/n/*) are strictly NETWORK ONLY.
    // They must NEVER be stored in service worker offline caches!
    // ==========================================================
    if (url.pathname.startsWith('/n/')) {
        event.respondWith(
            fetch(request).catch(() => {
                if (request.mode === 'navigate') {
                    return caches.match('/offline');
                }
                return new Response(JSON.stringify({ error: 'Offline', offline: true }), {
                    status: 503,
                    headers: { 'Content-Type': 'application/json' }
                });
            })
        );
        return;
    }

    // Prefer current deploys over stale copies of CSS or security libraries.
    if (url.pathname.startsWith('/build/')) {
        event.respondWith(fetch(request, { cache: 'no-cache' }).catch(() => caches.match(request)));
        return;
    }

    // Static icons (cache first)
    if (
        url.pathname.startsWith('/icons/') ||
        url.pathname.endsWith('.png') ||
        url.pathname.endsWith('.svg') ||
        url.pathname.endsWith('.ico')
    ) {
        event.respondWith(
            caches.match(request).then((cached) => {
                if (cached) return cached;
                return fetch(request).then((networkResponse) => {
                    if (networkResponse && networkResponse.status === 200) {
                        const clone = networkResponse.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(request, clone));
                    }
                    return networkResponse;
                }).catch(() => cached);
            })
        );
        return;
    }

    // HTML Navigation requests (Network-First, with offline fallback)
    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request)
                .catch(() => {
                    return caches.match(request).then((cached) => {
                        return cached || caches.match('/offline');
                    });
                })
        );
        return;
    }

    // Default fallback
    event.respondWith(
        caches.match(request).then((cached) => {
            return cached || fetch(request).catch(() => caches.match('/offline'));
        })
    );
});
