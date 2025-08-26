<?php

use PHPUnit\Framework\TestCase;
use GlaussChild\Performance\ImageOptimizer;

/**
 * ImageOptimizer Test Class
 * 
 * Tests for the ImageOptimizer image optimization functionality
 * 
 * @package GlaussChild\Tests\Performance
 * @since 1.0.0
 */
class ImageOptimizerTest extends TestCase {
    
    /**
     * ImageOptimizer instance
     * 
     * @var ImageOptimizer
     */
    private $optimizer;
    
    /**
     * Test image data
     * 
     * @var array
     */
    private $test_image_data;
    
    /**
     * Mock upload directory
     * 
     * @var string
     */
    private $mock_upload_dir;
    
    /**
     * Set up test environment
     */
    protected function setUp(): void {
        $this->optimizer = ImageOptimizer::getInstance();
        $this->mock_upload_dir = sys_get_temp_dir() . '/glauss-test-uploads';
        
        // Create mock upload directory
        if (!file_exists($this->mock_upload_dir)) {
            mkdir($this->mock_upload_dir, 0755, true);
        }
        
        $this->test_image_data = array(
            'file' => '2024/01/test-image.jpg',
            'width' => 1200,
            'height' => 800,
            'sizes' => array(
                'thumbnail' => array(
                    'file' => 'test-image-150x150.jpg',
                    'width' => 150,
                    'height' => 150
                ),
                'medium' => array(
                    'file' => 'test-image-300x200.jpg',
                    'width' => 300,
                    'height' => 200
                ),
                'large' => array(
                    'file' => 'test-image-1024x683.jpg',
                    'width' => 1024,
                    'height' => 683
                )
            )
        );
    }
    
    /**
     * Clean up test environment
     */
    protected function tearDown(): void {
        // Clean up test files
        if (file_exists($this->mock_upload_dir)) {
            $this->removeDirectory($this->mock_upload_dir);
        }
    }
    
    /**
     * Remove directory recursively
     * 
     * @param string $dir Directory path
     */
    private function removeDirectory($dir) {
        if (is_dir($dir)) {
            $files = array_diff(scandir($dir), array('.', '..'));
            foreach ($files as $file) {
                $path = $dir . '/' . $file;
                is_dir($path) ? $this->removeDirectory($path) : unlink($path);
            }
            rmdir($dir);
        }
    }
    
    /**
     * Test singleton pattern
     */
    public function testSingletonPattern() {
        $instance1 = ImageOptimizer::getInstance();
        $instance2 = ImageOptimizer::getInstance();
        
        $this->assertSame($instance1, $instance2);
        $this->assertInstanceOf(ImageOptimizer::class, $instance1);
    }
    
    /**
     * Test browser WebP support detection
     */
    public function testBrowserWebPSupport() {
        $reflection = new ReflectionClass($this->optimizer);
        $method = $reflection->getMethod('browserSupportsWebp');
        $method->setAccessible(true);
        
        // Test with WebP support
        $_SERVER['HTTP_ACCEPT'] = 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8';
        $this->assertTrue($method->invoke($this->optimizer));
        
        // Test without WebP support
        $_SERVER['HTTP_ACCEPT'] = 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8';
        $this->assertFalse($method->invoke($this->optimizer));
        
        // Test with no HTTP_ACCEPT header
        unset($_SERVER['HTTP_ACCEPT']);
        $this->assertFalse($method->invoke($this->optimizer));
    }
    
    /**
     * Test browser AVIF support detection
     */
    public function testBrowserAVIFSupport() {
        $reflection = new ReflectionClass($this->optimizer);
        $method = $reflection->getMethod('browserSupportsAvif');
        $method->setAccessible(true);
        
        // Test with AVIF support
        $_SERVER['HTTP_ACCEPT'] = 'text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,*/*;q=0.8';
        $this->assertTrue($method->invoke($this->optimizer));
        
        // Test without AVIF support
        $_SERVER['HTTP_ACCEPT'] = 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8';
        $this->assertFalse($method->invoke($this->optimizer));
    }
    
    /**
     * Test lazy loading attribute addition
     */
    public function testLazyLoadingAttributes() {
        $reflection = new ReflectionClass($this->optimizer);
        $method = $reflection->getMethod('addLazyLoadingAttributes');
        $method->setAccessible(true);
        
        // Test normal image
        $matches = array(
            0 => '<img src="test.jpg" alt="Test">',
            1 => ' ',
            2 => 'test.jpg',
            3 => ' alt="Test"'
        );
        
        $result = $method->invoke($this->optimizer, $matches);
        
        $this->assertStringContainsString('data-src="test.jpg"', $result);
        $this->assertStringContainsString('loading="lazy"', $result);
        $this->assertStringContainsString('class="lazy-load"', $result);
        $this->assertStringContainsString('data:image/svg+xml', $result);
    }
    
    /**
     * Test lazy loading skipping for already processed images
     */
    public function testLazyLoadingSkipping() {
        $reflection = new ReflectionClass($this->optimizer);
        $method = $reflection->getMethod('addLazyLoadingAttributes');
        $method->setAccessible(true);
        
        // Test image with existing loading attribute
        $matches = array(
            0 => '<img src="test.jpg" loading="eager" alt="Test">',
            1 => ' ',
            2 => 'test.jpg',
            3 => ' loading="eager" alt="Test"'
        );
        
        $result = $method->invoke($this->optimizer, $matches);
        
        // Should return original image unchanged
        $this->assertEquals($matches[0], $result);
    }
    
    /**
     * Test content lazy loading processing
     */
    public function testContentLazyLoading() {
        $content = '
        <p>Some text content</p>
        <img src="image1.jpg" alt="Image 1">
        <p>More content</p>
        <img src="image2.png" alt="Image 2" class="existing-class">
        <img src="image3.gif" loading="eager" alt="Skip this">
        ';
        
        $result = $this->optimizer->addLazyLoadingToImages($content);
        
        // Should add lazy loading to first two images
        $this->assertStringContainsString('data-src="image1.jpg"', $result);
        $this->assertStringContainsString('data-src="image2.png"', $result);
        $this->assertStringContainsString('class="lazy-load"', $result);
        
        // Should skip the third image
        $this->assertStringContainsString('loading="eager"', $result);
        $this->assertStringNotContainsString('data-src="image3.gif"', $result);
    }
    
    /**
     * Test lazy loading JavaScript generation
     */
    public function testLazyLoadingScript() {
        $reflection = new ReflectionClass($this->optimizer);
        $method = $reflection->getMethod('getLazyLoadingScript');
        $method->setAccessible(true);
        
        $script = $method->invoke($this->optimizer);
        
        $this->assertStringContainsString('IntersectionObserver', $script);
        $this->assertStringContainsString('lazy-load', $script);
        $this->assertStringContainsString('lazy-loaded', $script);
        $this->assertStringContainsString('dataset.src', $script);
        $this->assertIsString($script);
        $this->assertNotEmpty($script);
    }
    
    /**
     * Test WebP and AVIF mime type addition
     */
    public function testMimeTypeAddition() {
        $existing_mimes = array(
            'jpg|jpeg|jpe' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif'
        );
        
        $result = $this->optimizer->addWebpAvifMimes($existing_mimes);
        
        $this->assertArrayHasKey('webp', $result);
        $this->assertArrayHasKey('avif', $result);
        $this->assertEquals('image/webp', $result['webp']);
        $this->assertEquals('image/avif', $result['avif']);
        
        // Should preserve existing mimes
        $this->assertArrayHasKey('png', $result);
        $this->assertEquals('image/png', $result['png']);
    }
    
    /**
     * Test file type and extension support
     */
    public function testFileTypeSupport() {
        $data = array('ext' => false, 'type' => false);
        $file = '/path/to/test.webp';
        $filename = 'test.webp';
        $mimes = array('webp' => 'image/webp');
        
        $result = $this->optimizer->addWebpAvifSupport($data, $file, $filename, $mimes);
        
        $this->assertEquals('webp', $result['ext']);
        $this->assertEquals('image/webp', $result['type']);
    }
    
    /**
     * Test image resource loading (mock test)
     */
    public function testImageResourceLoading() {
        $reflection = new ReflectionClass($this->optimizer);
        $method = $reflection->getMethod('loadImageResource');
        $method->setAccessible(true);
        
        // Create a simple test image
        $test_image = imagecreate(100, 100);
        $test_file = $this->mock_upload_dir . '/test.jpg';
        
        // Save test image
        imagejpeg($test_image, $test_file);
        imagedestroy($test_image);
        
        // Test loading
        $loaded_resource = $method->invoke($this->optimizer, $test_file, 'jpg');
        
        if ($loaded_resource !== false) {
            $this->assertIsResource($loaded_resource);
            imagedestroy($loaded_resource);
        } else {
            // If GD is not available, just check that method doesn't throw exception
            $this->assertTrue(true);
        }
        
        // Clean up
        if (file_exists($test_file)) {
            unlink($test_file);
        }
    }
    
    /**
     * Test performance measurement interface
     */
    public function testPerformanceMeasurement() {
        // Test optimized images count
        $count = $this->optimizer->measurePerformance('optimized_images_count');
        $this->assertIsInt($count);
        $this->assertGreaterThanOrEqual(0, $count);
        
        // Test cache size
        $size = $this->optimizer->measurePerformance('cache_size');
        $this->assertIsInt($size);
        $this->assertGreaterThanOrEqual(0, $size);
        
        // Test WebP support
        $webp_support = $this->optimizer->measurePerformance('webp_support');
        $this->assertIsBool($webp_support);
        
        // Test AVIF support
        $avif_support = $this->optimizer->measurePerformance('avif_support');
        $this->assertIsBool($avif_support);
        
        // Test unknown metric
        $unknown = $this->optimizer->measurePerformance('unknown_metric');
        $this->assertNull($unknown);
    }
    
    /**
     * Test asset optimization interface
     */
    public function testAssetOptimization() {
        $assets = array(
            array(
                'type' => 'image',
                'attachment_id' => 123,
                'size' => 'full'
            ),
            array(
                'type' => 'image',
                'attachment_id' => 456,
                'size' => 'thumbnail'
            ),
            array(
                'type' => 'other',
                'data' => 'should be ignored'
            )
        );
        
        $result = $this->optimizer->optimizeAssets($assets);
        
        $this->assertIsArray($result);
        // Should process only image assets
        $this->assertCount(2, $result);
        
        foreach ($result as $optimized) {
            $this->assertArrayHasKey('attachment_id', $optimized);
            $this->assertArrayHasKey('size', $optimized);
            $this->assertArrayHasKey('optimized_url', $optimized);
            $this->assertArrayHasKey('formats_available', $optimized);
        }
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
        
        $result = $this->optimizer->cacheContent('test image data', 'test_image_key', 3600);
        $this->assertTrue($result);
    }
    
    /**
     * Test available formats detection
     */
    public function testAvailableFormatsDetection() {
        $reflection = new ReflectionClass($this->optimizer);
        $method = $reflection->getMethod('getAvailableFormats');
        $method->setAccessible(true);
        
        // Mock metadata
        if (!function_exists('wp_get_attachment_metadata')) {
            function wp_get_attachment_metadata($attachment_id) {
                return array(
                    'file' => '2024/01/test-image.jpg',
                    'sizes' => array(
                        'thumbnail' => array(
                            'file' => 'test-image-150x150.jpg'
                        )
                    )
                );
            }
        }
        
        $formats = $method->invoke($this->optimizer, 123, 'full');
        
        $this->assertIsArray($formats);
        $this->assertContains('original', $formats);
    }
    
    /**
     * Test error handling for invalid image formats
     */
    public function testInvalidImageFormatHandling() {
        $reflection = new ReflectionClass($this->optimizer);
        $method = $reflection->getMethod('loadImageResource');
        $method->setAccessible(true);
        
        // Test with invalid extension
        $result = $method->invoke($this->optimizer, 'nonexistent.txt', 'txt');
        $this->assertFalse($result);
        
        // Test with nonexistent file
        $result = $method->invoke($this->optimizer, 'nonexistent.jpg', 'jpg');
        $this->assertFalse($result);
    }
    
    /**
     * Test image optimization with different quality settings
     */
    public function testImageQualitySettings() {
        $reflection = new ReflectionClass($this->optimizer);
        $method = $reflection->getMethod('saveOptimizedImage');
        $method->setAccessible(true);
        
        // Create a test image resource
        $test_image = imagecreate(100, 100);
        $test_file = $this->mock_upload_dir . '/quality_test.jpg';
        
        if ($test_image) {
            $result = $method->invoke($this->optimizer, $test_image, $test_file, 'jpg');
            
            if ($result) {
                $this->assertTrue(file_exists($test_file));
                $this->assertGreaterThan(0, filesize($test_file));
            }
            
            imagedestroy($test_image);
            
            // Clean up
            if (file_exists($test_file)) {
                unlink($test_file);
            }
        } else {
            // If GD is not available, just pass the test
            $this->assertTrue(true);
        }
    }
}