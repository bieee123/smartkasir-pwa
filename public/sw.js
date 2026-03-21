// SmartKasir Service Worker
// Version: 2.0 - Enhanced caching strategy for Phase 1 POS

const CACHE_VERSION = 'v2';
const CACHE_NAME = `smartkasir-${CACHE_VERSION}`;
const OFFLINE_PAGE = '/offline';

// Cache strategies for different request types
const CACHE_STRATEGIES = {
    // Cache-first for static assets
    static: ['cache-first', Infinity],
    // Network-first for API calls
    api: ['network-first', 5000],
    // Stale-while-revalidate for HTML pages
    pages: ['stale-while-revalidate', 3000],
};

// Static assets to cache on install
const STATIC_ASSETS = [
    '/',
    '/dashboard',
    '/manifest.json',
    '/offline',
];

// ============================================
// INSTALL EVENT - Cache static assets
// ============================================
self.addEventListener('install', (event) => {
    console.log('[SW] Installing service worker...');
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {
                console.log('[SW] Caching static assets');
                return cache.addAll(STATIC_ASSETS);
            })
            .then(() => {
                console.log('[SW] Installation complete, skipping waiting');
                return self.skipWaiting();
            })
            .catch((error) => {
                console.error('[SW] Cache installation failed:', error);
            })
    );
});

// ============================================
// ACTIVATE EVENT - Clean up old caches
// ============================================
self.addEventListener('activate', (event) => {
    console.log('[SW] Activating service worker...');
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => {
                return Promise.all(
                    cacheNames
                        .filter((cacheName) => {
                            // Delete old SmartKasir caches
                            return cacheName.startsWith('smartkasir-') && cacheName !== CACHE_NAME;
                        })
                        .map((cacheName) => {
                            console.log('[SW] Deleting old cache:', cacheName);
                            return caches.delete(cacheName);
                        })
                );
            })
            .then(() => {
                console.log('[SW] Activation complete, claiming clients');
                return self.clients.claim();
            })
    );
});

// ============================================
// FETCH EVENT - Handle requests with appropriate strategy
// ============================================
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Skip non-GET requests
    if (request.method !== 'GET') {
        return;
    }

    // Skip non-http(s) requests
    if (!url.protocol.startsWith('http')) {
        return;
    }

    // Skip cross-origin requests
    if (url.origin !== self.location.origin) {
        return;
    }

    // Determine cache strategy based on URL
    let strategy = 'pages'; // Default for pages

    if (isStaticAsset(url.pathname)) {
        strategy = 'static';
    } else if (isApiRequest(url.pathname)) {
        strategy = 'api';
    }

    event.respondWith(handleRequest(request, strategy));
});

// ============================================
// REQUEST HANDLERS
// ============================================

/**
 * Handle request with specified strategy
 */
async function handleRequest(request, strategy) {
    const [strategyType, timeout] = CACHE_STRATEGIES[strategy];

    try {
        switch (strategyType) {
            case 'cache-first':
                return cacheFirst(request);
            case 'network-first':
                return networkFirst(request, timeout);
            case 'stale-while-revalidate':
                return staleWhileRevalidate(request, timeout);
            default:
                return networkFirst(request, timeout);
        }
    } catch (error) {
        console.error('[SW] Request failed:', error);

        // Offline fallback for navigation
        if (request.mode === 'navigate') {
            const cachedResponse = await caches.match('/offline');
            if (cachedResponse) {
                return cachedResponse;
            }
        }

        throw error;
    }
}

/**
 * Cache-first strategy: Return from cache, fallback to network
 */
async function cacheFirst(request) {
    const cachedResponse = await caches.match(request);
    if (cachedResponse) {
        return cachedResponse;
    }

    const networkResponse = await fetch(request);
    if (networkResponse.ok) {
        const cache = await caches.open(CACHE_NAME);
        cache.put(request, networkResponse.clone());
    }
    return networkResponse;
}

/**
 * Network-first strategy: Try network, fallback to cache
 */
async function networkFirst(request, timeout = 5000) {
    const networkPromise = fetch(request).then(async (networkResponse) => {
        if (networkResponse.ok) {
            const cache = await caches.open(CACHE_NAME);
            cache.put(request, networkResponse.clone());
        }
        return networkResponse;
    });

    const timeoutPromise = new Promise((resolve) => {
        setTimeout(async () => {
            const cachedResponse = await caches.match(request);
            resolve(cachedResponse || networkPromise);
        }, timeout);
    });

    try {
        return await Promise.race([networkPromise, timeoutPromise]);
    } catch (error) {
        const cachedResponse = await caches.match(request);
        return cachedResponse || networkPromise;
    }
}

/**
 * Stale-while-revalidate: Return cache immediately, update in background
 */
async function staleWhileRevalidate(request, timeout = 3000) {
    const cachedResponse = await caches.match(request);

    const fetchPromise = fetch(request).then(async (networkResponse) => {
        if (networkResponse.ok) {
            const cache = await caches.open(CACHE_NAME);
            cache.put(request, networkResponse.clone());
        }
        return networkResponse;
    }).catch(() => cachedResponse);

    if (cachedResponse) {
        // Return cached response immediately, update in background
        event.waitUntil(fetchPromise);
        return cachedResponse;
    }

    return fetchPromise;
}

// ============================================
// HELPER FUNCTIONS
// ============================================

/**
 * Check if URL is a static asset
 */
function isStaticAsset(pathname) {
    const staticExtensions = ['.css', '.js', '.png', '.jpg', '.jpeg', '.gif', '.svg', '.woff', '.woff2', '.ttf', '.eot'];
    return staticExtensions.some(ext => pathname.endsWith(ext));
}

/**
 * Check if URL is an API request
 */
function isApiRequest(pathname) {
    return pathname.startsWith('/api/') || pathname.includes('/api/');
}

// ============================================
// MESSAGE HANDLER - Communication with main thread
// ============================================
self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }

    if (event.data && event.data.type === 'CLEAR_CACHE') {
        event.waitUntil(
            caches.keys().then((cacheNames) => {
                return Promise.all(
                    cacheNames.map((cacheName) => caches.delete(cacheName))
                );
            }).then(() => {
                return self.clients.matchAll().then((clients) => {
                    clients.forEach((client) => {
                        client.postMessage({ type: 'CACHE_CLEARED' });
                    });
                });
            })
        );
    }
});

console.log('[SW] Service worker loaded - Ready for Phase 1 POS');
