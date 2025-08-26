// SHIPA Service Worker for PWA functionality
const CACHE_NAME = 'shipa-v1.0.0';
const STATIC_CACHE_NAME = 'shipa-static-v1.0.0';
const DYNAMIC_CACHE_NAME = 'shipa-dynamic-v1.0.0';

// Assets to cache immediately
const STATIC_ASSETS = [
  '/',
  '/shop/',
  '/wp-content/themes/glauss-child/style.css',
  '/wp-content/themes/glauss-child/assets/css/navigation.css',
  '/wp-content/themes/glauss-child/assets/css/mobile-navigation.css',
  '/wp-content/themes/glauss-child/assets/css/mobile-product-gallery.css',
  '/wp-content/themes/glauss-child/assets/js/mobile-navigation.js',
  '/wp-content/themes/glauss-child/assets/js/product-gallery.js',
  '/wp-content/themes/glauss-child/assets/images/shipa-website-black-logo.png',
  'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'
];

// Assets to cache on demand
const DYNAMIC_ASSETS_PATTERNS = [
  /\/wp-content\/themes\/glauss-child\/assets\//,
  /\/wp-content\/uploads\//,
  /\/wp-json\//,
  /\/product\//,
  /\/shop\//
];

// Network-first patterns (always try network first)
const NETWORK_FIRST_PATTERNS = [
  /\/wp-admin\//,
  /\/cart\//,
  /\/checkout\//,
  /\/my-account\//,
  /\/wp-json\/wc\//
];

// Install event - cache static assets
self.addEventListener('install', (event) => {
  console.log('Service Worker: Installing...');
  
  event.waitUntil(
    caches.open(STATIC_CACHE_NAME)
      .then((cache) => {
        console.log('Service Worker: Caching static assets');
        return cache.addAll(STATIC_ASSETS);
      })
      .then(() => {
        console.log('Service Worker: Static assets cached');
        return self.skipWaiting();
      })
      .catch((error) => {
        console.error('Service Worker: Error caching static assets', error);
      })
  );
});

// Activate event - clean up old caches
self.addEventListener('activate', (event) => {
  console.log('Service Worker: Activating...');
  
  event.waitUntil(
    caches.keys()
      .then((cacheNames) => {
        return Promise.all(
          cacheNames.map((cacheName) => {
            if (cacheName !== STATIC_CACHE_NAME && cacheName !== DYNAMIC_CACHE_NAME) {
              console.log('Service Worker: Deleting old cache', cacheName);
              return caches.delete(cacheName);
            }
          })
        );
      })
      .then(() => {
        console.log('Service Worker: Activated');
        return self.clients.claim();
      })
  );
});

// Fetch event - handle requests with different strategies
self.addEventListener('fetch', (event) => {
  const { request } = event;
  const url = new URL(request.url);

  // Skip non-GET requests
  if (request.method !== 'GET') {
    return;
  }

  // Skip chrome-extension and other non-http requests
  if (!request.url.startsWith('http')) {
    return;
  }

  // Network-first strategy for critical dynamic content
  if (NETWORK_FIRST_PATTERNS.some(pattern => pattern.test(url.pathname))) {
    event.respondWith(networkFirst(request));
    return;
  }

  // Cache-first strategy for static assets
  if (STATIC_ASSETS.includes(url.pathname) || url.pathname.includes('/wp-content/themes/glauss-child/')) {
    event.respondWith(cacheFirst(request));
    return;
  }

  // Stale-while-revalidate for dynamic assets
  if (DYNAMIC_ASSETS_PATTERNS.some(pattern => pattern.test(url.pathname))) {
    event.respondWith(staleWhileRevalidate(request));
    return;
  }

  // Network-first with cache fallback for everything else
  event.respondWith(networkWithCacheFallback(request));
});

// Cache-first strategy
async function cacheFirst(request) {
  try {
    const cachedResponse = await caches.match(request);
    if (cachedResponse) {
      return cachedResponse;
    }

    const networkResponse = await fetch(request);
    if (networkResponse.ok) {
      const cache = await caches.open(STATIC_CACHE_NAME);
      cache.put(request, networkResponse.clone());
    }
    return networkResponse;
  } catch (error) {
    console.error('Cache-first strategy failed:', error);
    return new Response('Offline content not available', { status: 503 });
  }
}

// Network-first strategy
async function networkFirst(request) {
  try {
    const networkResponse = await fetch(request);
    if (networkResponse.ok) {
      const cache = await caches.open(DYNAMIC_CACHE_NAME);
      cache.put(request, networkResponse.clone());
    }
    return networkResponse;
  } catch (error) {
    console.log('Network failed, trying cache:', error);
    const cachedResponse = await caches.match(request);
    if (cachedResponse) {
      return cachedResponse;
    }
    return new Response('Content not available offline', { status: 503 });
  }
}

// Stale-while-revalidate strategy
async function staleWhileRevalidate(request) {
  const cache = await caches.open(DYNAMIC_CACHE_NAME);
  const cachedResponse = await cache.match(request);

  const fetchPromise = fetch(request).then((networkResponse) => {
    if (networkResponse.ok) {
      cache.put(request, networkResponse.clone());
    }
    return networkResponse;
  }).catch(() => {
    // Network failed, return cached version if available
    return cachedResponse;
  });

  return cachedResponse || fetchPromise;
}

// Network with cache fallback
async function networkWithCacheFallback(request) {
  try {
    const networkResponse = await fetch(request);
    if (networkResponse.ok) {
      const cache = await caches.open(DYNAMIC_CACHE_NAME);
      cache.put(request, networkResponse.clone());
    }
    return networkResponse;
  } catch (error) {
    const cachedResponse = await caches.match(request);
    if (cachedResponse) {
      return cachedResponse;
    }
    
    // Return offline page for navigation requests
    if (request.mode === 'navigate') {
      const offlinePage = await caches.match('/offline/');
      if (offlinePage) {
        return offlinePage;
      }
    }
    
    return new Response('Content not available', { status: 503 });
  }
}

// Background sync for form submissions
self.addEventListener('sync', (event) => {
  console.log('Service Worker: Background sync triggered', event.tag);
  
  if (event.tag === 'background-sync-cart') {
    event.waitUntil(syncCartData());
  }
  
  if (event.tag === 'background-sync-wishlist') {
    event.waitUntil(syncWishlistData());
  }
});

// Sync cart data when online
async function syncCartData() {
  try {
    // Get pending cart updates from IndexedDB
    const pendingUpdates = await getPendingCartUpdates();
    
    for (const update of pendingUpdates) {
      try {
        const response = await fetch('/wp-json/wc/v3/cart', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(update.data)
        });
        
        if (response.ok) {
          await removePendingCartUpdate(update.id);
        }
      } catch (error) {
        console.error('Failed to sync cart update:', error);
      }
    }
  } catch (error) {
    console.error('Background sync failed:', error);
  }
}

// Sync wishlist data when online
async function syncWishlistData() {
  try {
    // Implementation for wishlist sync
    console.log('Syncing wishlist data...');
  } catch (error) {
    console.error('Wishlist sync failed:', error);
  }
}

// Push notification handling
self.addEventListener('push', (event) => {
  console.log('Service Worker: Push notification received');
  
  const options = {
    body: 'Check out our latest arrivals!',
    icon: '/wp-content/themes/glauss-child/assets/images/icons/icon-192x192.png',
    badge: '/wp-content/themes/glauss-child/assets/images/icons/badge-72x72.png',
    vibrate: [100, 50, 100],
    data: {
      dateOfArrival: Date.now(),
      primaryKey: 1
    },
    actions: [
      {
        action: 'explore',
        title: 'Shop Now',
        icon: '/wp-content/themes/glauss-child/assets/images/icons/shop-icon-96x96.png'
      },
      {
        action: 'close',
        title: 'Close',
        icon: '/wp-content/themes/glauss-child/assets/images/icons/close-icon-96x96.png'
      }
    ]
  };

  if (event.data) {
    const data = event.data.json();
    options.body = data.body || options.body;
    options.title = data.title || 'SHIPA';
  }

  event.waitUntil(
    self.registration.showNotification('SHIPA', options)
  );
});

// Notification click handling
self.addEventListener('notificationclick', (event) => {
  console.log('Service Worker: Notification clicked');
  
  event.notification.close();

  if (event.action === 'explore') {
    event.waitUntil(
      clients.openWindow('/shop/')
    );
  } else if (event.action === 'close') {
    // Just close the notification
    return;
  } else {
    // Default action - open the app
    event.waitUntil(
      clients.openWindow('/')
    );
  }
});

// Helper functions for IndexedDB operations
async function getPendingCartUpdates() {
  // Implementation would use IndexedDB to store/retrieve pending updates
  return [];
}

async function removePendingCartUpdate(id) {
  // Implementation would remove the update from IndexedDB
  console.log('Removing pending cart update:', id);
}

// Message handling for communication with main thread
self.addEventListener('message', (event) => {
  console.log('Service Worker: Message received', event.data);
  
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
  
  if (event.data && event.data.type === 'GET_VERSION') {
    event.ports[0].postMessage({ version: CACHE_NAME });
  }
});