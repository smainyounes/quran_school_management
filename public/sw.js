// Shows a friendly page when there is no connection. Pages themselves are never stored:
// they hold personal data and must always be current.
const CACHE = 'offline-v1';
const PAGE = '/offline.html';

self.addEventListener('install', (e) => {
    e.waitUntil(caches.open(CACHE).then((c) => c.addAll([PAGE, '/img/logo.webp'])).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (e) => {
    e.waitUntil(caches.keys().then((keys) => Promise.all(keys.filter((k) => k !== CACHE).map((k) => caches.delete(k)))).then(() => self.clients.claim()));
});

self.addEventListener('fetch', (e) => {
    const { request } = e, { pathname } = new URL(request.url);
    if (request.mode === 'navigate') {
        // After a form that could not be sent, "retry" must return to the form
        e.respondWith(fetch(request).catch(() => (request.method === 'GET' ? caches.match(PAGE) : Response.redirect(`${PAGE}?back`))));
    } else if (pathname === '/img/logo.webp') {
        e.respondWith(fetch(request).catch(() => caches.match(pathname)));
    }
});
