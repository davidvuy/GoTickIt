// Service worker: cachet alleen de offline-pagina en de iconen.
// Bewust geen pagina's of API-data, want daar staat iemands persoonlijke voorraad in.
// Lijst aangepast? Verhoog dan de versie, anders blijven gsm's de oude bestanden gebruiken.
const CACHE_NAME = 'gotickit-v1';
const OFFLINE_URL = '/offline.html';
const STATIC_FILES = [OFFLINE_URL, '/icons/icon-192.png', '/icons/icon-512.png'];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_FILES)));
    self.skipWaiting();
});

// Oude versies van de cache opruimen
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key)))
        )
    );
    self.clients.claim();
});

// Pagina's altijd van de server halen, enkel zonder internet de offline-pagina tonen
self.addEventListener('fetch', (event) => {
    if (event.request.mode !== 'navigate') {
        return;
    }

    event.respondWith(fetch(event.request).catch(() => caches.match(OFFLINE_URL)));
});
