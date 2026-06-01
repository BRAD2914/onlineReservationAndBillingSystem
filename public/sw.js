// Service Worker disabled to prevent PWA icon loading errors
// This prevents 404 errors for apple-icon and android-icon files

console.log('Casa Rafael Service Worker - PWA features disabled');

// Minimal service worker that doesn't cache or reference any icons
self.addEventListener('install', (event) => {
    console.log('Service Worker installed (minimal mode)');
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    console.log('Service Worker activated (minimal mode)');
    self.clients.claim();
});

// No fetch handler to prevent no-op warning