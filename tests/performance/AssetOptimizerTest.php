<?php

use PHPUnit\Framework\TestCase;
use GlaussChild\Performance\AssetOptimizer;

/**
 * AssetOptimizer Test Class
 * 
 * Tests for the AssetOptimizer performance optimization functionality
 * 
 * @package GlaussChild\Tests\Performance
 * @since 1.0.0
 */
class AssetOptimizerTest extends TestCase {
    
    /**
     * AssetOptimizer instance
     * 
     * @var AssetOptimizer
     */
    private $optimizer;
    
    /**
     * Test CSS content
     * 
     * @var string
     */
    private $test_css;
    
    /**
     * Test JavaScript content
     * 
     * @var string
     */
    private $test_js;
    
    /**
     * Set up test environment
     */
    protected function setUp(): void {
        $this->optimizer = AssetOptimizer::getInstance();
        
        $this->test_css = '
        /* Test CSS Comment */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007cba;
            color: white;
            text-decoration: none;
        }
        ';
        
        $this->test_js = '
        // Test JavaScript Comment
        function testFunction() {
            var message = "Hello World";
            console.log(message);
            
            /* Multi-line comment
               for testing */
            return message;
        }
        
        document.addEventListener("DOMContentLoaded", function() {
            testFunction();
        });
        ';
    }
    
    /**
     * Test singleton pattern
     */
    public function testSingletonPattern() {
        $instance1 = AssetOptimizer::getInstance();
        $instance2 = AssetOptimizer::getInstance();
        
        $this->assertSame($instance1, $instance2);
        $this->assertInstanceOf(AssetOptimizer::class, $instance1);
    }
    
    /**
     * Test CSS minification
     */
    public function testCSSMinification() {
        $reflection = new ReflectionClass($this->optimizer);
        $minifyMethod = $reflection->getMethod('minifyCSS');
        $minifyMethod->setAccessible(true);
        
        $minified = $minifyMethod->invoke($this->optimizer, $this->test_css);
        
        // Should remove comments
        $this->assertStringNotContainsString('/* Test CSS Comment */', $minified);
        
        // Should remove extra whitespace
        $this->assertStringNotContainsString("\n", $minified);
        $this->assertStringNotContainsString("  ", $minified);
        
        // Should preserve CSS structure
        $this->assertStringContainsString('body{', $minified);
        $this->assertStringContainsString('margin:0;', $minified);
        $this->assertStringContainsString('.container{', $minified);
        
        // Should be significantly smaller
        $this->assertLessThan(strlen($this->test_css), strlen($minified));
    }
    
    /**
     * Test JavaScript minification
     */
    public function testJavaScriptMinification() {
        $reflection = new ReflectionClass($this->optimizer);
        $minifyMethod = $reflection->getMethod('minifyJS');
        $minifyMethod->setAccessible(true);
        
        $minified = $minifyMethod->invoke($this->optimizer, $this->test_js);
        
        // Should remove single-line comments
        $this->assertStringNotContainsString('// Test JavaScript Comment', $minified);
        
        // Should remove multi-line comments
        $this->assertStringNotContainsString('/* Multi-line comment', $minified);
        
        // Should remove extra whitespace
        $this->assertStringNotContainsString('  ', $minified);
        
        // Should preserve JavaScript functionality
        $this->assertStringContainsString('function testFunction()', $minified);
        $this->assertStringContainsString('console.log(message)', $minified);
        
        // Should be smaller
        $this->assertLessThan(strlen($this->test_js), strlen($minified));
    }
    
    /**
     * Test critical CSS extraction
     */
    public function testCriticalCSSExtraction() {
        $css_with_critical = '
        body { margin: 0; }
        .hero { height: 100vh; }
        .footer { margin-top: 50px; }
        .btn { padding: 10px; }
        .sidebar { width: 300px; }
        ';
        
        $reflection = new ReflectionClass($this->optimizer);
        $extractMethod = $reflection->getMethod('extractCriticalRules');
        $extractMethod->setAccessible(true);
        
        $critical = $extractMethod->invoke($this->optimizer, $css_with_critical);
        
        // Should include critical selectors
        $this->assertStringContainsString('body{', $critical);
        $this->assertStringContainsString('.btn{', $critical);
        
        // Should be minified
        $this->assertStringNotContainsString("\n", $critical);
    }
    
    /**
     * Test relative URL fixing in CSS
     */
    public function testRelativeURLFixing() {
        $css_with_urls = '
        .background {
            background-image: url("../images/bg.jpg");
        }
        .icon {
            background: url(icons/star.png);
        }
        .absolute {
            background: url("/assets/logo.png");
        }
        .external {
            background: url("https://example.com/image.jpg");
        }
        ';
        
        $reflection = new ReflectionClass($this->optimizer);
        $fixUrlMethod = $reflection->getMethod('fixRelativeUrls');
        $fixUrlMethod->setAccessible(true);
        
        $fixed = $fixUrlMethod->invoke($this->optimizer, $css_with_urls, '/wp-content/themes/glauss/css');
        
        // Should fix relative URLs
        $this->assertStringContainsString('url(/wp-content/themes/glauss/images/bg.jpg)', $fixed);
        $this->assertStringContainsString('url(/wp-content/themes/glauss/css/icons/star.png)', $fixed);
        
        // Should preserve absolute and external URLs
        $this->assertStringContainsString('url("/assets/logo.png")', $fixed);
        $this->assertStringContainsString('url("https://example.com/image.jpg")', $fixed);
    }
    
    /**
     * Test external URL detection
     */
    public function testExternalURLDetection() {
        $reflection = new ReflectionClass($this->optimizer);
        $isExternalMethod = $reflection->getMethod('isExternalUrl');
        $isExternalMethod->setAccessible(true);
        
        // Mock site_url for testing
        if (!function_exists('site_url')) {
            function site_url() {
                return 'https://example.com';
            }
        }
        
        // Test external URLs
        $this->assertTrue($isExternalMethod->invoke($this->optimizer, 'https://cdn.example.com/style.css'));
        $this->assertTrue($isExternalMethod->invoke($this->optimizer, 'http://other-site.com/script.js'));
        
        // Test local URLs (would be false if site_url is properly mocked)
        $this->assertFalse($isExternalMethod->invoke($this->optimizer, 'https://example.com/style.css'));
    }
    
    /**
     * Test asset optimization interface implementation
     */
    public function testOptimizeAssetsInterface() {
        $assets = array(
            array(
                'type' => 'css',
                'content' => $this->test_css,
                'handle' => 'test-css'
            ),
            array(
                'type' => 'js',
                'content' => $this->test_js,
                'handle' => 'test-js'
            )
        );
        
        $optimized = $this->optimizer->optimizeAssets($assets);
        
        $this->assertCount(2, $optimized);
        
        // Check CSS optimization
        $css_asset = $optimized[0];
        $this->assertEquals('css', $css_asset['type']);
        $this->assertEquals('test-css', $css_asset['handle']);
        $this->assertLessThan(strlen($this->test_css), strlen($css_asset['content']));
        
        // Check JS optimization
        $js_asset = $optimized[1];
        $this->assertEquals('js', $js_asset['type']);
        $this->assertEquals('test-js', $js_asset['handle']);
        $this->assertLessThan(strlen($this->test_js), strlen($js_asset['content']));
    }
    
    /**
     * Test cache content functionality
     */
    public function testCacheContent() {
        // Mock WordPress transient functions if not available
        if (!function_exists('set_transient')) {
            function set_transient($key, $value, $expiry) {
                return true;
            }
        }
        
        $result = $this->optimizer->cacheContent('test content', 'test_key', 3600);
        $this->assertTrue($result);
    }
    
    /**
     * Test performance measurement
     */
    public function testPerformanceMeasurement() {
        // Test cache size measurement
        $cache_size = $this->optimizer->measurePerformance('cache_size');
        $this->assertIsInt($cache_size);
        $this->assertGreaterThanOrEqual(0, $cache_size);
        
        // Test optimized files count
        $file_count = $this->optimizer->measurePerformance('optimized_files');
        $this->assertIsInt($file_count);
        $this->assertGreaterThanOrEqual(0, $file_count);
        
        // Test unknown metric
        $unknown = $this->optimizer->measurePerformance('unknown_metric');
        $this->assertNull($unknown);
    }
    
    /**
     * Test CSS selector prioritization for critical CSS
     */
    public function testCriticalCSSSelectors() {
        $css_content = '
        .non-critical { display: none; }
        body { margin: 0; }
        .header { position: fixed; }
        .footer { margin-top: 100px; }
        .btn { padding: 5px; }
        .modal { display: none; }
        ';
        
        $reflection = new ReflectionClass($this->optimizer);
        $extractMethod = $reflection->getMethod('extractCriticalRules');
        $extractMethod->setAccessible(true);
        
        $critical = $extractMethod->invoke($this->optimizer, $css_content);
        
        // Should include critical elements
        $this->assertStringContainsString('body{', $critical);
        $this->assertStringContainsString('.btn{', $critical);
        
        // Should be properly minified
        $this->assertStringNotContainsString(' {', $critical);
        $this->assertStringNotContainsString('{ ', $critical);
    }
    
    /**
     * Test error handling for invalid CSS
     */
    public function testInvalidCSSHandling() {
        $invalid_css = 'body { margin: 0; /* unclosed comment';
        
        $reflection = new ReflectionClass($this->optimizer);
        $minifyMethod = $reflection->getMethod('minifyCSS');
        $minifyMethod->setAccessible(true);
        
        // Should not throw exception and return some result
        $result = $minifyMethod->invoke($this->optimizer, $invalid_css);
        $this->assertIsString($result);
    }
    
    /**
     * Test error handling for invalid JavaScript
     */
    public function testInvalidJavaScriptHandling() {
        $invalid_js = 'function test() { console.log("unclosed string';
        
        $reflection = new ReflectionClass($this->optimizer);
        $minifyMethod = $reflection->getMethod('minifyJS');
        $minifyMethod->setAccessible(true);
        
        // Should not throw exception and return some result
        $result = $minifyMethod->invoke($this->optimizer, $invalid_js);
        $this->assertIsString($result);
    }
}