/* RuangHadir Service Worker
 * Caches ONLY public static resources. Never caches private attendance
 * data, admin pages, or non-GET requests. Offline attendance is never
 * treated as successful — the app shows an offline banner instead.
 */
const CACHE = 'ruanghadir-static-v1';
const STATIC_ASSETS = [
    '/manifest.json',
    '/icons/icon-192.png',
    '/icons/icon-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE).then((cache) => cache.addAll(STATIC_ASSETS)).then(() => self.skipWaiting()),
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k))),
        ).then(() => self.clients.claim()),
    );
});

function isPrivateRequest(url) {
    return (
        url.pathname.startsWith('/employee') ||
        url.pathname.startsWith('/admin') ||
        url.pathname.startsWith('/login') ||
        url.pathname.startsWith('/logout')
    );
}

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return; // never cache POST/PUT/DELETE

    const url = new URL(req.url);
    if (url.origin !== self.location.origin) return; // ignore cross-origin (fonts, CDN)
    if (isPrivateRequest(url)) return; // never cache private/sensitive responses

    // Cache-first for built static assets, network-first otherwise.
    if (url.pathname.startsWith('/build/') || STATIC_ASSETS.includes(url.pathname)) {
        event.respondWith(
            caches.match(req).then((cached) => cached || fetch(req).then((res) => {
                const copy = res.clone();
                caches.open(CACHE).then((c) => c.put(req, copy));
                return res;
            })),
        );
    }
});