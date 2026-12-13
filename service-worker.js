const CACHE_NAME = "awedience-cache-v1";
const urlsToCache = [
  "index.php",
  "src/css/bootstrap.min.css",
  "src/css/style.css",
  "src/css/headers.css",
  "src/images/logo.png",
  "src/images/home_awedience.png",
  "src/images/AwedienceLogoWhite.png"
];

self.addEventListener("install", event => {
  event.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      return cache.addAll(urlsToCache);
    })
  );
});

self.addEventListener("fetch", event => {
  event.respondWith(
    caches.match(event.request).then(response => {
      return response || fetch(event.request);
    })
  );
});

self.addEventListener("activate", event => {
  const cacheWhitelist = [CACHE_NAME];
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.map(cacheName => {
          if (!cacheWhitelist.includes(cacheName)) {
            return caches.delete(cacheName);
          }
        })
      );
    })
  );
});
