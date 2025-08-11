// sw.js - Versão 3, focada em robustez

const CACHE_NAME = 'hero-metodos-cache-v3'; // Nova versão para forçar atualização
const urlsToCache = [
  './painel.php',
  './perfil.php',
  './manifest.json',
  './css/style.css',
  './js/script.js',
  './js/menu.js',
  './images/icons/icon-192x192.png',
  './images/icons/icon-512x512.png'
];

// Instalação: Guarda os ficheiros essenciais
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        console.log('[Service Worker] Cache aberto, a guardar ficheiros essenciais.');
        return cache.addAll(urlsToCache);
      })
      .catch(error => {
        console.error('[Service Worker] Falha ao guardar ficheiros no cache:', error);
      })
  );
  self.skipWaiting();
});

// Ativação: Limpa caches antigos
self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.map(cacheName => {
          if (cacheName !== CACHE_NAME) {
            console.log('[Service Worker] A apagar cache antigo:', cacheName);
            return caches.delete(cacheName);
          }
        })
      );
    }).then(() => self.clients.claim())
  );
});

// Fetch: Tenta buscar na rede primeiro, se falhar, usa o cache (Estratégia Network First)
self.addEventListener('fetch', event => {
    event.respondWith(
        fetch(event.request).catch(() => {
            return caches.match(event.request);
        })
    );
});