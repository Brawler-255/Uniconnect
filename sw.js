// UniConnect service worker
// Caches static assets (css/js/images/icons) for a fast, app-like feel.
// PHP pages are always fetched from the network first (session/data must stay fresh),
// falling back to a cached copy only when the device is offline.

const CACHE_NAME = "uniconnect-shell-v1";

const APP_SHELL = [
  "manifest.webmanifest",
  "images/Uniconnect.png",
  "icons/icon-48.png",
  "icons/icon-72.png",
  "icons/icon-96.png",
  "icons/icon-128.png",
  "icons/icon-144.png",
  "icons/icon-152.png",
  "icons/icon-192.png",
  "icons/icon-192-maskable.png",
  "icons/icon-384.png",
  "icons/icon-512.png",
  "icons/icon-512-maskable.png",
  "Css/auth.css",
  "js/app.js",
  "js/alerts.js",
  "js/modal.js"
];

self.addEventListener("install", (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(APP_SHELL)).catch(() => {})
  );
  self.skipWaiting();
});

self.addEventListener("activate", (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.filter((k) => k !== CACHE_NAME).map((k) => caches.delete(k)))
    )
  );
  self.clients.claim();
});

self.addEventListener("fetch", (event) => {
  const req = event.request;

  // Only handle GET requests; let POST/logins/uploads go straight to the network.
  if (req.method !== "GET") return;

  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;

  const isStaticAsset =
    /\.(css|js|png|jpg|jpeg|svg|webp|ico|webmanifest)$/.test(url.pathname);

  if (isStaticAsset) {
    // Cache-first for static assets.
    event.respondWith(
      caches.match(req).then((cached) => {
        if (cached) return cached;
        return fetch(req).then((res) => {
          const copy = res.clone();
          caches.open(CACHE_NAME).then((cache) => cache.put(req, copy));
          return res;
        });
      })
    );
  } else {
    // Network-first for dynamic PHP pages, so logged-in content is always current.
    event.respondWith(
      fetch(req)
        .then((res) => {
          const copy = res.clone();
          caches.open(CACHE_NAME).then((cache) => cache.put(req, copy)).catch(() => {});
          return res;
        })
        .catch(() => caches.match(req))
    );
  }
});
