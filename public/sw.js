// Script ini berfungsi untuk menghapus cache Service Worker lama (dari project lain)
// yang nyangkut di browser saat menjalankan localhost.

self.addEventListener('install', function(e) {
    self.skipWaiting();
});

self.addEventListener('activate', function(e) {
    e.waitUntil(
        caches.keys().then(function(cacheNames) {
            return Promise.all(
                cacheNames.map(function(cacheName) {
                    return caches.delete(cacheName);
                })
            );
        }).then(function() {
            self.registration.unregister();
        })
    );
});
