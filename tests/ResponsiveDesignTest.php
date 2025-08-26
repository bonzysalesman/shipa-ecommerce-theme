<?php
/**
 * Responsive Design Test Suite
 * 
 * Tests mobile navigation, touch targets, and responsive behavior
 * across multiple screen sizes and devices.
 *
 * @package GlaussChild\Tests
 */

namespace GlaussChild\Tests;

use PHPUnit\Framework\TestCase;

class ResponsiveDesignTest extends TestCase
{
    private $testViewports = [
        'mobile_portrait' => ['width' => 375, 'height' => 667],
        'mobile_landscape' => ['width' => 667, 'height' => 375],
        'tablet_portrait' => ['width' => 768, 'height' => 1024],
        'tablet_landscape' => ['width' => 1024, 'height' => 768],
        'desktop_small' => ['width' => 1200, 'height' => 800],
        'desktop_large' => ['width' => 1920, 'height' => 1080],
    ];

    private $touchTargetMinSize = 44; // Minimum touch target size in pixels

    /**
     * Test mobile navigation functionality
     */
    public function testMobileNavigationExists()
    {
        $baseDir = dirname(__DIR__);
        
        $this->assertTrue(
            file_exists($baseDir . '/assets/css/mobile-navigation.css'),
            'Mobile navigation CSS file should exist'
        );

        $this->assertTrue(
            file_exists($baseDir . '/assets/js/mobile-navigation.js'),
            'Mobile navigation JavaScript file should exist'
        );
    }

    /**
     * Test mobile menu toggle button accessibility
     */
    public function testMobileMenuToggleAccessibility()
    {
        $baseDir = dirname(__DIR__);
        $headerContent = file_get_contents($baseDir . '/header.php');
        
        // Check for mobile menu toggle button
        $this->assertStringContainsString(
            'mobile-menu-toggle',
            $headerContent,
            'Header should contain mobile menu toggle button'
        );

        // Check for proper ARIA attributes
        $this->assertStringContainsString(
            'aria-label',
            $headerContent,
            'Mobile menu toggle should have aria-label'
        );

        // Check for keyboard accessibility
        $this->assertStringContainsString(
            'tabindex',
            $headerContent,
            'Mobile menu should be keyboard accessible'
        );
    }

    /**
     * Test touch target sizes meet minimum requirements
     */
    public function testTouchTargetSizes()
    {
        $cssFiles = [
            '/assets/css/mobile-navigation.css',
            '/assets/css/navigation.css',
            '/assets/css/mobile-product-gallery.css'
        ];

        foreach ($cssFiles as $cssFile) {
            $cssContent = file_get_contents(get_stylesheet_directory() . $cssFile);
            
            // Check for minimum touch target sizes
            $this->assertRegExp(
                '/min-width:\s*44px|min-width:\s*2\.75rem/',
                $cssContent,
                "CSS file {$cssFile} should define minimum touch target widths"
            );

            $this->assertRegExp(
                '/min-height:\s*44px|min-height:\s*2\.75rem/',
                $cssContent,
                "CSS file {$cssFile} should define minimum touch target heights"
            );
        }
    }

    /**
     * Test responsive breakpoints are properly defined
     */
    public function testResponsiveBreakpoints()
    {
        $cssFiles = [
            '/assets/css/mobile-navigation.css',
            '/assets/css/mobile-product-gallery.css'
        ];

        $expectedBreakpoints = [
            '767.98px', // Mobile
            '991.98px', // Tablet
            '1199.98px' // Desktop
        ];

        foreach ($cssFiles as $cssFile) {
            $cssContent = file_get_contents(get_stylesheet_directory() . $cssFile);
            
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
     * Test mobile product gallery functionality
     */
    public function testMobileProductGallery()
    {
        $galleryCSS = file_get_contents(get_stylesheet_directory() . '/assets/css/mobile-product-gallery.css');
        $galleryJS = file_get_contents(get_stylesheet_directory() . '/assets/js/product-gallery.js');

        // Test touch gesture support
        $this->assertStringContainsString(
            'touchstart',
            $galleryJS,
            'Product gallery should support touch gestures'
        );

        $this->assertStringContainsString(
            'touchend',
            $galleryJS,
            'Product gallery should handle touch end events'
        );

        // Test swipe functionality
        $this->assertStringContainsString(
            'swipe',
            $galleryJS,
            'Product gallery should support swipe gestures'
        );

        // Test mobile-specific styles
        $this->assertStringContainsString(
            'aspect-ratio',
            $galleryCSS,
            'Mobile gallery should use aspect-ratio for consistent sizing'
        );

        $this->assertStringContainsString(
            'object-fit: cover',
            $galleryCSS,
            'Mobile gallery images should use object-fit for proper scaling'
        );
    }

    /**
     * Test PWA manifest file exists and is valid
     */
    public function testPWAManifest()
    {
        $manifestPath = get_stylesheet_directory() . '/manifest.json';
        
        $this->assertTrue(
            file_exists($manifestPath),
            'PWA manifest file should exist'
        );

        $manifestContent = file_get_contents($manifestPath);
        $manifest = json_decode($manifestContent, true);

        $this->assertNotNull($manifest, 'Manifest should be valid JSON');

        // Test required manifest properties
        $requiredProperties = [
            'name',
            'short_name',
            'start_url',
            'display',
            'background_color',
            'theme_color',
            'icons'
        ];

        foreach ($requiredProperties as $property) {
            $this->assertArrayHasKey(
                $property,
                $manifest,
                "Manifest should contain {$property} property"
            );
        }

        // Test icon sizes
        $this->assertGreaterThan(
            0,
            count($manifest['icons']),
            'Manifest should contain at least one icon'
        );

        $iconSizes = array_column($manifest['icons'], 'sizes');
        $this->assertContains('192x192', $iconSizes, 'Manifest should contain 192x192 icon');
        $this->assertContains('512x512', $iconSizes, 'Manifest should contain 512x512 icon');
    }

    /**
     * Test service worker file exists
     */
    public function testServiceWorker()
    {
        $serviceWorkerPath = get_stylesheet_directory() . '/assets/js/service-worker.js';
        
        $this->assertTrue(
            file_exists($serviceWorkerPath),
            'Service worker file should exist'
        );

        $serviceWorkerContent = file_get_contents($serviceWorkerPath);

        // Test essential service worker features
        $this->assertStringContainsString(
            'install',
            $serviceWorkerContent,
            'Service worker should handle install event'
        );

        $this->assertStringContainsString(
            'activate',
            $serviceWorkerContent,
            'Service worker should handle activate event'
        );

        $this->assertStringContainsString(
            'fetch',
            $serviceWorkerContent,
            'Service worker should handle fetch events'
        );

        $this->assertStringContainsString(
            'caches',
            $serviceWorkerContent,
            'Service worker should implement caching'
        );
    }

    /**
     * Test accessibility features for mobile
     */
    public function testMobileAccessibility()
    {
        $mobileNavCSS = file_get_contents(get_stylesheet_directory() . '/assets/css/mobile-navigation.css');
        $mobileNavJS = file_get_contents(get_stylesheet_directory() . '/assets/js/mobile-navigation.js');

        // Test focus management
        $this->assertStringContainsString(
            'focus',
            $mobileNavJS,
            'Mobile navigation should handle focus management'
        );

        // Test ARIA attributes
        $this->assertStringContainsString(
            'aria-',
            $mobileNavJS,
            'Mobile navigation should use ARIA attributes'
        );

        // Test keyboard navigation
        $this->assertStringContainsString(
            'keydown',
            $mobileNavJS,
            'Mobile navigation should support keyboard navigation'
        );

        // Test high contrast mode support
        $this->assertStringContainsString(
            'prefers-contrast: high',
            $mobileNavCSS,
            'Mobile navigation should support high contrast mode'
        );

        // Test reduced motion support
        $this->assertStringContainsString(
            'prefers-reduced-motion',
            $mobileNavCSS,
            'Mobile navigation should respect reduced motion preferences'
        );
    }

    /**
     * Test mobile performance optimizations
     */
    public function testMobilePerformanceOptimizations()
    {
        $galleryCSS = file_get_contents(get_stylesheet_directory() . '/assets/css/mobile-product-gallery.css');
        $galleryJS = file_get_contents(get_stylesheet_directory() . '/assets/js/product-gallery.js');

        // Test lazy loading
        $this->assertStringContainsString(
            'loading="lazy"',
            $galleryJS,
            'Product gallery should implement lazy loading'
        );

        // Test smooth scrolling for touch devices
        $this->assertStringContainsString(
            '-webkit-overflow-scrolling: touch',
            $galleryCSS,
            'Mobile gallery should use smooth scrolling on iOS'
        );

        // Test hardware acceleration
        $this->assertStringContainsString(
            'transform3d\|will-change',
            $galleryCSS,
            'Mobile gallery should use hardware acceleration'
        );
    }

    /**
     * Test responsive images implementation
     */
    public function testResponsiveImages()
    {
        $galleryCSS = file_get_contents(get_stylesheet_directory() . '/assets/css/mobile-product-gallery.css');

        // Test object-fit for responsive images
        $this->assertStringContainsString(
            'object-fit',
            $galleryCSS,
            'Gallery should use object-fit for responsive images'
        );

        // Test aspect-ratio for consistent sizing
        $this->assertStringContainsString(
            'aspect-ratio',
            $galleryCSS,
            'Gallery should use aspect-ratio for consistent image sizing'
        );
    }

    /**
     * Test dark mode support
     */
    public function testDarkModeSupport()
    {
        $cssFiles = [
            '/assets/css/mobile-navigation.css',
            '/assets/css/mobile-product-gallery.css'
        ];

        foreach ($cssFiles as $cssFile) {
            $cssContent = file_get_contents(get_stylesheet_directory() . $cssFile);
            
            $this->assertStringContainsString(
                'prefers-color-scheme: dark',
                $cssContent,
                "CSS file {$cssFile} should support dark mode"
            );
        }
    }

    /**
     * Test print styles
     */
    public function testPrintStyles()
    {
        $cssFiles = [
            '/assets/css/mobile-navigation.css',
            '/assets/css/mobile-product-gallery.css'
        ];

        foreach ($cssFiles as $cssFile) {
            $cssContent = file_get_contents(get_stylesheet_directory() . $cssFile);
            
            $this->assertStringContainsString(
                '@media print',
                $cssContent,
                "CSS file {$cssFile} should include print styles"
            );
        }
    }

    /**
     * Test mobile navigation JavaScript functionality
     */
    public function testMobileNavigationJavaScript()
    {
        $mobileNavJS = file_get_contents(get_stylesheet_directory() . '/assets/js/mobile-navigation.js');

        // Test class-based architecture
        $this->assertStringContainsString(
            'class MobileNavigation',
            $mobileNavJS,
            'Mobile navigation should use class-based architecture'
        );

        // Test touch gesture handling
        $this->assertStringContainsString(
            'TouchTargetEnhancer',
            $mobileNavJS,
            'Mobile navigation should include touch target enhancement'
        );

        // Test event delegation
        $this->assertStringContainsString(
            'addEventListener',
            $mobileNavJS,
            'Mobile navigation should use proper event handling'
        );

        // Test accessibility features
        $this->assertStringContainsString(
            'announceToScreenReader',
            $mobileNavJS,
            'Mobile navigation should announce changes to screen readers'
        );
    }

    /**
     * Test viewport meta tag configuration
     */
    public function testViewportConfiguration()
    {
        $headerContent = file_get_contents(get_stylesheet_directory() . '/header.php');
        
        $this->assertStringContainsString(
            'viewport',
            $headerContent,
            'Header should contain viewport meta tag'
        );

        $this->assertStringContainsString(
            'width=device-width',
            $headerContent,
            'Viewport should be set to device width'
        );

        $this->assertStringContainsString(
            'initial-scale=1',
            $headerContent,
            'Viewport should have initial scale of 1'
        );
    }

    /**
     * Test CSS Grid and Flexbox usage for responsive layouts
     */
    public function testModernLayoutTechniques()
    {
        $cssFiles = [
            '/assets/css/mobile-navigation.css',
            '/assets/css/mobile-product-gallery.css'
        ];

        foreach ($cssFiles as $cssFile) {
            $cssContent = file_get_contents(get_stylesheet_directory() . $cssFile);
            
            // Test Flexbox usage
            $this->assertRegExp(
                '/display:\s*flex|flex-direction|justify-content|align-items/',
                $cssContent,
                "CSS file {$cssFile} should use Flexbox for layouts"
            );

            // Test CSS Grid usage (optional)
            $this->assertRegExp(
                '/display:\s*grid|grid-template|grid-gap/',
                $cssContent,
                "CSS file {$cssFile} may use CSS Grid for complex layouts"
            );
        }
    }

    /**
     * Helper method to simulate different viewport sizes
     */
    private function simulateViewport($width, $height)
    {
        // This would be used with browser automation tools
        // For now, we'll just validate that responsive styles exist
        return [
            'width' => $width,
            'height' => $height,
            'isMobile' => $width < 768,
            'isTablet' => $width >= 768 && $width < 1200,
            'isDesktop' => $width >= 1200
        ];
    }

    /**
     * Test that all required responsive files exist
     */
    public function testRequiredResponsiveFiles()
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
            $filePath = get_stylesheet_directory() . $file;
            $this->assertTrue(
                file_exists($filePath),
                "Required responsive file should exist: {$file}"
            );

            $this->assertGreaterThan(
                0,
                filesize($filePath),
                "File should not be empty: {$file}"
            );
        }
    }
}