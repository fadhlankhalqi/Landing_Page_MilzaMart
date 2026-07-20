const CACHE_NAME = 'milza-mart-v1';
const LOCAL_ASSETS = [
  './',
  './index.html',
  './style.css',
  './script.js',
  './promos.json',
  './manifest.json',
  './logo-milza.jpeg',
  './logo-belanja-milza.jpeg',
  './assets/hero_groceries.png'
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => cache.addAll(LOCAL_ASSETS))
  );
  self.skipWaiting();
});

self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(keys => Promise.all(
      keys
        .filter(key => key !== CACHE_NAME)
        .map(key => caches.delete(key))
    ))
  );
  self.clients.claim();
});

self.addEventListener('fetch', event => {
  if (event.request.method !== 'GET') return;

  event.respondWith(
    caches.match(event.request).then(cachedResponse => (
      cachedResponse || fetch(event.request).catch(() => caches.match('./index.html'))
    ))
  );
});
