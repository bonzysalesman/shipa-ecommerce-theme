<?php
/**
 * Simple Responsive Design Test Suite
 * 
 * Basic validation of mobile optimization files and content
 *
 * @package GlaussChild\Tests
 */

namespace GlaussChild\Tests;

use PHPUnit\Framework\TestCase;

class ResponsiveDesignSimpleTest extends TestCase
{
    private $baseDir;

    protected function setUp(): void
    {
        $this->baseDir = dirname(__DIR__);
    }

    /**
     * Test that all required mobile files exist
     */
    public function testRequiredMobileFilesExist()
    {
        $requiredFiles = [
            '/assets/css/mobile-navigation.css',
            '/assets/css/mobile-product-gallery.css',
            '/assets/js/mobile-navigation.js',
            '/assets/js/pwa-init.js',
            '/assets/js/service-worker.js',
            '/manifest.json'
        ];

        foreach ($requiredFiles as $file) {
            $filePath = $this->baseDir . $file;
            $this->assertFileExists($filePath, "Required file should exist: {$file}");
            $this->assertGreaterThan(0, filesize($filePath), "File should not be empty: {$file}");
        }
    }

    /**
     * Test mobile navigation CSS contains required responsive styles
     */
    public function testMobileNavigationCSS()
    {
        $cssFile = $this->baseDir . '/assets/css/mobile-navigation.css';
        $this->assertFileExists($cssFile);
        
        $cssContent = file_get_contents($cssFile);
        
        // Test for mobile-first approach
        $this->assertStringContainsString('mobile-menu-toggle', $cssContent);
        $this->assertStringContainsString('side-menu', $cssContent);
        
        // Test for touch targets
        $this->assertStringContainsString('min-width: 44px', $cssContent);
        $this->assertStringContainsString('min-height: 44px', $cssContent);
        
        // Test for responsive breakpoints
        $this->assertStringContainsString('@media (max-width: 991', $cssContent);
        
        // Test for accessibility features
        $this->assertStringContainsString('prefers-contrast: high', $cssContent);
        $this->assertStringContainsString('prefers-reduced-motion', $cssContent);
    }

    /**
     * Test mobile navigation JavaScript functionality
     */
    public function testMobileNavigationJS()
    {
        $jsFile = $this->baseDir . '/assets/js/mobile-navigation.js';
        $this->assertFileExists($jsFile);
        
        $jsContent = file_get_contents($jsFile);
        
        // Test for class-based architecture
        $this->assertStringContainsString('class MobileNavigation', $jsContent);
        $this->assertStringContainsString('class TouchTargetEnhancer', $jsContent);
        
        // Test for touch gesture support
        $this->assertStringContainsString('touchstart', $jsContent);
        $this->assertStringContainsString('touchend', $jsContent);
        
        // Test for accessibility features
        $this->assertStringContainsString('aria-expanded', $jsContent);
        $this->assertStringContainsString('announceToScreenReader', $jsContent);
    }

    /**
     * Test mobile product gallery CSS
     */
    public function testMobileProductGalleryCSS()
    {
        $cssFile = $this->baseDir . '/assets/css/mobile-product-gallery.css';
        $this->assertFileExists($cssFile);
        
        $cssContent = file_get_contents($cssFile);
        
        // Test for mobile-optimized gallery
        $this->assertStringContainsString('aspect-ratio', $cssContent);
        $this->assertStringContainsString('object-fit: cover', $cssContent);
        $this->assertStringContainsString('-webkit-overflow-scrolling: touch', $cssContent);
        
        // Test for swipe indicators
        $this->assertStringContainsString('swipe-indicator', $cssContent);
        $this->assertStringContainsString('swipe-dot', $cssContent);
        
        // Test for responsive breakpoints
        $this->assertStringContainsString('@media (max-width: 767.98px)', $cssContent);
    }

    /**
     * Test PWA manifest file
     */
    public function testPWAManifest()
    {
        $manifestFile = $this->baseDir . '/manifest.json';
        $this->assertFileExists($manifestFile);
        
        $manifestContent = file_get_contents($manifestFile);
        $manifest = json_decode($manifestContent, true);
        
        $this->assertNotNull($manifest, 'Manifest should be valid JSON');
        
        // Test required properties
        $this->assertArrayHasKey('name', $manifest);
        $this->assertArrayHasKey('short_name', $manifest);
        $this->assertArrayHasKey('start_url', $manifest);
        $this->assertArrayHasKey('display', $manifest);
        $this->assertArrayHasKey('icons', $manifest);
        
        // Test display mode
        $this->assertEquals('standalone', $manifest['display']);
        
        // Test icons
        $this->assertIsArray($manifest['icons']);
        $this->assertGreaterThan(0, count($manifest['icons']));
    }

    /**
     * Test service worker file
     */
    public function testServiceWorker()
    {
        $swFile = $this->baseDir . '/assets/js/service-worker.js';
        $this->assertFileExists($swFile);
        
        $swContent = file_get_contents($swFile);
        
        // Test essential service worker features
        $this->assertStringContainsString("addEventListener('install'", $swContent);
        $this->assertStringContainsString("addEventListener('activate'", $swContent);
        $this->assertStringContainsString("addEventListener('fetch'", $swContent);
        
        // Test caching strategies
        $this->assertStringContainsString('caches.open', $swContent);
        $this->assertStringContainsString('cache.addAll', $swContent);
        
        // Test background sync
        $this->assertStringContainsString("addEventListener('sync'", $swContent);
    }

    /**
     * Test PWA initialization JavaScript
     */
    public function testPWAInitialization()
    {
        $pwaFile = $this->baseDir . '/assets/js/pwa-init.js';
        $this->assertFileExists($pwaFile);
        
        $pwaContent = file_get_contents($pwaFile);
        
        // Test PWA manager class
        $this->assertStringContainsString('class PWAManager', $pwaContent);
        
        // Test service worker registration
        $this->assertStringContainsString('registerServiceWorker', $pwaContent);
        
        // Test install prompt
        $this->assertStringContainsString('beforeinstallprompt', $pwaContent);
        
        // Test offline handling
        $this->assertStringContainsString('setupOfflineHandling', $pwaContent);
    }

    /**
     * Test header file contains PWA meta tags
     */
    public function testHeaderPWAMetaTags()
    {
        $headerFile = $this->baseDir . '/header.php';
        $this->assertFileExists($headerFile);
        
        $headerContent = file_get_contents($headerFile);
        
        // Test viewport meta tag
        $this->assertStringContainsString('viewport-fit=cover', $headerContent);
        
        // Test PWA meta tags
        $this->assertStringContainsString('rel="manifest"', $headerContent);
        $this->assertStringContainsString('name="theme-color"', $headerContent);
        $this->assertStringContainsString('apple-mobile-web-app-capable', $headerContent);
        
        // Test mobile menu toggle
        $this->assertStringContainsString('mobile-menu-toggle', $headerContent);
    }

    /**
     * Test responsive breakpoints are consistent
     */
    public function testResponsiveBreakpoints()
    {
        $cssFiles = [
            '/assets/css/mobile-navigation.css',
            '/assets/css/mobile-product-gallery.css'
        ];

        $expectedBreakpoints = [
            '767.98px', // Mobile
            '991.98px'  // Tablet
        ];

        foreach ($cssFiles as $cssFile) {
            $filePath = $this->baseDir . $cssFile;
            $this->assertFileExists($filePath);
            
            $cssContent = file_get_contents($filePath);
            
            foreach ($expectedBreakpoints as $breakpoint) {
                $this->assertStringContainsString(
                    $breakpoint,
                    $cssContent,
                    "CSS file {$cssFile} should contain breakpoint {$breakpoint}"
                );
            }
        }
    }

    /**
     * Test accessibility features are implemented
     */
    public function testAccessibilityFeatures()
    {
        $jsFile = $this->baseDir . '/assets/js/mobile-navigation.js';
        $cssFile = $this->baseDir . '/assets/css/mobile-navigation.css';
        
        $this->assertFileExists($jsFile);
        $this->assertFileExists($cssFile);
        
        $jsContent = file_get_contents($jsFile);
        $cssContent = file_get_contents($cssFile);
        
        // Test ARIA attributes in JavaScript
        $this->assertStringContainsString('aria-expanded', $jsContent);
        $this->assertStringContainsString('aria-label', $jsContent);
        $this->assertStringContainsString("'role':", $jsContent);
        
        // Test focus management
        $this->assertStringContainsString('focus()', $jsContent);
        $this->assertStringContainsString('setupFocusTrap', $jsContent);
        
        // Test reduced motion support in CSS
        $this->assertStringContainsString('prefers-reduced-motion: reduce', $cssContent);
        
        // Test high contrast support
        $this->assertStringContainsString('prefers-contrast: high', $cssContent);
    }
}