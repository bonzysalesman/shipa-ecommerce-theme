/**
 * Lazy Loading JavaScript
 * 
 * Enhanced lazy loading implementation with Intersection Observer API
 * and fallback for older browsers
 * 
 * @package GlaussChild
 * @since 1.0.0
 */

(function() {
    'use strict';
    
    // Configuration
    const config = {
        rootMargin: '50px 0px',
        threshold: 0.01,
        loadingClass: 'lazy-load',
        loadedClass: 'lazy-loaded',
        errorClass: 'lazy-error'
    };
    
    /**
     * Initialize lazy loading
     */
    function initLazyLoading() {
        const lazyImages = document.querySelectorAll('img.' + config.loadingClass);
        
        if (lazyImages.length === 0) {
            return;
        }
        
        if ('IntersectionObserver' in window) {
            // Use Intersection Observer for modern browsers
            const imageObserver = new IntersectionObserver(handleIntersection, {
                rootMargin: config.rootMargin,
                threshold: config.threshold
            });
            
            lazyImages.forEach(function(img) {
                imageObserver.observe(img);
            });
        } else {
            // Fallback for older browsers
            loadAllImages(lazyImages);
        }
    }
    
    /**
     * Handle intersection observer callback
     * 
     * @param {Array} entries Intersection observer entries
     * @param {IntersectionObserver} observer Observer instance
     */
    function handleIntersection(entries, observer) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                const img = entry.target;
                loadImage(img);
                observer.unobserve(img);
            }
        });
    }
    
    /**
     * Load a single image
     * 
     * @param {HTMLImageElement} img Image element to load
     */
    function loadImage(img) {
        const src = img.dataset.src;
        
        if (!src) {
            return;
        }
        
        // Create a new image to preload
        const imageLoader = new Image();
        
        imageLoader.onload = function() {
            // Image loaded successfully
            img.src = src;
            img.classList.remove(config.loadingClass);
            img.classList.add(config.loadedClass);
            
            // Remove data-src attribute
            delete img.dataset.src;
            
            // Trigger custom event
            img.dispatchEvent(new CustomEvent('lazyloaded', {
                detail: { src: src }
            }));
        };
        
        imageLoader.onerror = function() {
            // Image failed to load
            img.classList.remove(config.loadingClass);
            img.classList.add(config.errorClass);
            
            // Set alt text as fallback
            if (img.alt) {
                img.title = 'Failed to load: ' + img.alt;
            }
            
            // Trigger custom event
            img.dispatchEvent(new CustomEvent('lazyerror', {
                detail: { src: src }
            }));
        };
        
        // Start loading
        imageLoader.src = src;
    }
    
    /**
     * Load all images immediately (fallback)
     * 
     * @param {NodeList} images Images to load
     */
    function loadAllImages(images) {
        images.forEach(function(img) {
            loadImage(img);
        });
    }
    
    /**
     * Handle dynamic content loading
     * 
     * @param {Element} container Container element
     */
    function handleDynamicContent(container) {
        const newImages = container.querySelectorAll('img.' + config.loadingClass);
        
        if (newImages.length === 0) {
            return;
        }
        
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(handleIntersection, {
                rootMargin: config.rootMargin,
                threshold: config.threshold
            });
            
            newImages.forEach(function(img) {
                imageObserver.observe(img);
            });
        } else {
            loadAllImages(newImages);
        }
    }
    
    /**
     * Add CSS for loading states
     */
    function addLoadingStyles() {
        const style = document.createElement('style');
        style.textContent = `
            .${config.loadingClass} {
                opacity: 0;
                transition: opacity 0.3s ease-in-out;
            }
            
            .${config.loadedClass} {
                opacity: 1;
            }
            
            .${config.errorClass} {
                opacity: 0.5;
                filter: grayscale(100%);
            }
            
            /* Loading placeholder */
            .${config.loadingClass}::before {
                content: '';
                display: block;
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
                background-size: 200% 100%;
                animation: loading 1.5s infinite;
            }
            
            @keyframes loading {
                0% { background-position: 200% 0; }
                100% { background-position: -200% 0; }
            }
            
            .${config.loadedClass}::before,
            .${config.errorClass}::before {
                display: none;
            }
        `;
        
        document.head.appendChild(style);
    }
    
    /**
     * Initialize when DOM is ready
     */
    function init() {
        addLoadingStyles();
        
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLazyLoading);
        } else {
            initLazyLoading();
        }
        
        // Handle AJAX content loading (for WooCommerce and other dynamic content)
        document.addEventListener('wc_fragments_refreshed', function() {
            initLazyLoading();
        });
        
        // Handle mutation observer for dynamic content
        if ('MutationObserver' in window) {
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.type === 'childList') {
                        mutation.addedNodes.forEach(function(node) {
                            if (node.nodeType === Node.ELEMENT_NODE) {
                                handleDynamicContent(node);
                            }
                        });
                    }
                });
            });
            
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        }
    }
    
    // Public API
    window.GlaussLazyLoading = {
        init: init,
        loadImage: loadImage,
        handleDynamicContent: handleDynamicContent,
        config: config
    };
    
    // Auto-initialize
    init();
    
})();