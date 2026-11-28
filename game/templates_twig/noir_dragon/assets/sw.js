/*
 * Noir Dragon service worker.
 * The game is live and server-driven, so nothing of it is cached. The only job
 * here is a friendly page when the phone has no connection, instead of the
 * browser's error. POSTs, partial page updates and assets go straight to the
 * network untouched.
 */
const CACHE = 'noir-dragon-v1';
const BASE = '/templates_twig/noir_dragon/assets/';
const OFFLINE = BASE + 'offline.html';

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE)
            .then((cache) => cache.addAll([OFFLINE, BASE + 'emblem.svg']))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys
                .filter((key) => key.startsWith('noir-dragon-') && key !== CACHE)
                .map((key) => caches.delete(key))))
            .then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const request = event.request;
    if (request.mode !== 'navigate' || request.method !== 'GET') {
        return;
    }
    event.respondWith(fetch(request).catch(() => caches.match(OFFLINE)));
});
