const CACHE = "smart-power-v5";

const STATIC_FILES = [
  "./manifest.json",
  "./offline.html",

  "./assets/css/login.css",
  "./assets/css/style.css",

  "./assets/js/auth.js",
  "./assets/js/dashboard.js",

  "./assets/image/logo.png",
  "./assets/image/icon-192.png",
  "./assets/image/icon-512.png",
];

self.addEventListener("install", (e) => {
  e.waitUntil(caches.open(CACHE).then((cache) => cache.addAll(STATIC_FILES)));
  self.skipWaiting();
});

self.addEventListener("activate", (e) => {
  e.waitUntil(
    caches
      .keys()
      .then((keys) =>
        Promise.all(keys.map((k) => (k !== CACHE ? caches.delete(k) : null)))
      )
  );
  self.clients.claim();
});

self.addEventListener("fetch", (e) => {
  // Only handle safe GET requests
  if (e.request.method !== "GET") return;

  const req = e.request;
  const url = new URL(req.url);

  // Navigation → network first, then offline fallback
  if (req.mode === "navigate") {
    e.respondWith(fetch(req).catch(() => caches.match("./offline.html")));
    return;
  }

  // PHP pages → network first, fallback if previously cached
  if (url.pathname.endsWith(".php")) {
    e.respondWith(fetch(req).catch(() => caches.match(req)));
    return;
  }

  // Static files → cache first
  e.respondWith(caches.match(req).then((cached) => cached || fetch(req)));
});
