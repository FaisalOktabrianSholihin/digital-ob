/* Service worker CLEANCHECK — halaman selalu diambil dari server (data selalu terbaru),
   hanya aset statis & pustaka CDN yang disimpan agar aplikasi terbuka cepat. */
const VERSI = 'cleancheck-v1';
const BASE = self.registration.scope;
const OFFLINE = BASE + 'offline.html';
const CDN = ['cdn.tailwindcss.com', 'unpkg.com', 'cdn.jsdelivr.net', 'cdnjs.cloudflare.com', 'fonts.googleapis.com', 'fonts.gstatic.com'];

self.addEventListener('install', (e) => {
  e.waitUntil(caches.open(VERSI).then((c) => c.addAll([OFFLINE, BASE + 'icons/icon-192.png'])).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (e) => {
  e.waitUntil(
    caches.keys().then((ks) => Promise.all(ks.filter((k) => k !== VERSI).map((k) => caches.delete(k)))).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (e) => {
  const req = e.request;
  if (req.method !== 'GET') return;           // POST (kirim checklist) tidak pernah dicegat
  const url = new URL(req.url);

  // Pindah halaman: selalu ke server; bila offline tampilkan halaman offline.
  if (req.mode === 'navigate') {
    e.respondWith(fetch(req).catch(() => caches.match(OFFLINE)));
    return;
  }

  const statisLokal = url.origin === location.origin && /\.(png|svg|ico)$/.test(url.pathname);
  if (CDN.includes(url.hostname) || statisLokal) {
    e.respondWith(
      caches.open(VERSI).then(async (c) => {
        const ada = await c.match(req);
        const jaringan = fetch(req)
          .then((r) => { if (r && (r.ok || r.type === 'opaque')) c.put(req, r.clone()); return r; })
          .catch(() => ada);
        return ada || jaringan;
      })
    );
  }
});
