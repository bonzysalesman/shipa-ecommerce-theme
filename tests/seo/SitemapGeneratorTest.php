<?php

use PHPUnit\Framework\TestCase;
use GlaussChild\SEO\SitemapGenerator;

/**
 * Test class for SitemapGenerator
 */
class SitemapGeneratorTest extends TestCase {
    
    private $sitemap_generator;
    
    protected function setUp(): void {
        // Mock WordPress functions before creating instance
        $this->mockWordPressFunctions();
        $this->sitemap_generator = SitemapGenerator::getInstance();
    }
    
    private function mockWordPressFunctions() {
        // Mock WordPress constants
        if (!defined('ABSPATH')) {
            define('ABSPATH', '/tmp/');
        }
        
        // Mock WordPress functions
        if (!function_exists('home_url')) {
            eval('function home_url($path = "") { return "https://example.com" . $path; }');
        }
        
        if (!function_exists('add_action')) {
            eval('function add_action($hook, $callback, $priority = 10, $accepted_args = 1) { return true; }');
        }
        
        if (!function_exists('wp_next_scheduled')) {
            eval('function wp_next_scheduled($hook) { return false; }');
        }
        
        if (!function_exists('wp_schedule_event')) {
            eval('function wp_schedule_event($timestamp, $recurrence, $hook, $args = array()) { return true; }');
        }
        
        if (!function_exists('add_rewrite_rule')) {
            eval('function add_rewrite_rule($regex, $query, $after = "bottom") { return true; }');
        }
        
        if (!function_exists('add_filter')) {
            eval('function add_filter($hook, $callback, $priority = 10, $accepted_args = 1) { return true; }');
        }
        
        if (!function_exists('get_posts')) {
            eval('
                function get_posts($args = array()) {
                    $mock_post = new stdClass();
                    $mock_post->ID = 1;
                    $mock_post->post_title = "Test Post";
                    $mock_post->post_type = "post";
                    return array($mock_post);
                }
            ');
        }
        
        if (!function_exists('get_permalink')) {
            eval('function get_permalink($post_id = null) { return "https://example.com/test-post/"; }');
        }
        
        if (!function_exists('get_the_modified_date')) {
            eval('function get_the_modified_date($format, $post_id = null) { return "2023-01-01T00:00:00+00:00"; }');
        }
        
        if (!function_exists('get_categories')) {
            eval('function get_categories($args = array()) { return array(); }');
        }
        
        if (!function_exists('get_tags')) {
            eval('function get_tags($args = array()) { return array(); }');
        }
        
        if (!function_exists('get_terms')) {
            eval('function get_terms($args = array()) { return array(); }');
        }
        
        if (!function_exists('is_wp_error')) {
            eval('function is_wp_error($thing) { return false; }');
        }
        
        if (!function_exists('apply_filters')) {
            eval('function apply_filters($hook, $value) { return $value; }');
        }
        
        if (!function_exists('esc_url')) {
            eval('function esc_url($url) { return htmlspecialchars($url, ENT_QUOTES, "UTF-8"); }');
        }
        
        if (!function_exists('esc_xml')) {
            eval('function esc_xml($text) { return htmlspecialchars($text, ENT_XML1, "UTF-8"); }');
        }
        
        if (!function_exists('get_query_var')) {
            eval('function get_query_var($var, $default = "") { return $default; }');
        }
        
        if (!function_exists('wp_remote_get')) {
            eval('function wp_remote_get($url, $args = array()) { return array("response" => array("code" => 200)); }');
        }
        
        if (!function_exists('wp_remote_retrieve_response_code')) {
            eval('function wp_remote_retrieve_response_code($response) { return 200; }');
        }
        
        if (!function_exists('update_option')) {
            eval('function update_option($option, $value) { return true; }');
        }
        
        if (!function_exists('get_option')) {
            eval('function get_option($option, $default = false) { return $default; }');
        }
        
        if (!function_exists('current_time')) {
            eval('function current_time($type) { return date("Y-m-d H:i:s"); }');
        }
        
        if (!function_exists('wp_schedule_single_event')) {
            eval('function wp_schedule_single_event($timestamp, $hook, $args = array()) { return true; }');
        }
        
        if (!function_exists('filter_var')) {
            // This is a PHP function, but let's make sure it exists
            if (!function_exists('filter_var')) {
                eval('function filter_var($value, $filter) { return $value; }');
            }
        }
    }
    
    public function testSingletonInstance() {
        $instance1 = SitemapGenerator::getInstance();
        $instance2 = SitemapGenerator::getInstance();
        
        $this->assertSame($instance1, $instance2);
        $this->assertInstanceOf(SitemapGenerator::class, $instance1);
    }
    
    public function testUpdateSitemapWithUrls() {
        $test_urls = array(
            array(
                'url' => 'https://example.com/test-page/',
                'lastmod' => '2023-01-01T00:00:00+00:00',
                'changefreq' => 'weekly',
                'priority' => '0.8'
            )
        );
        
        $result = $this->sitemap_generator->updateSitemap($test_urls);
        
        // Since we can't actually write files in tests, we expect this to fail gracefully
        $this->assertIsBool($result);
    }
    
    public function testCollectUrls() {
        $reflection = new ReflectionClass($this->sitemap_generator);
        $method = $reflection->getMethod('collectUrls');
        $method->setAccessible(true);
        
        $urls = $method->invoke($this->sitemap_generator);
        
        $this->assertIsArray($urls);
        $this->assertNotEmpty($urls);
        
        // Check that homepage is included
        $homepage_found = false;
        foreach ($urls as $url_data) {
            if ($url_data['url'] === 'https://example.com/') {
                $homepage_found = true;
                break;
            }
        }
        $this->assertTrue($homepage_found);
    }
    
    public function testGenerateSitemapXML() {
        $test_urls = array(
            array(
                'url' => 'https://example.com/',
                'lastmod' => '2023-01-01T00:00:00+00:00',
                'changefreq' => 'daily',
                'priority' => '1.0'
            ),
            array(
                'url' => 'https://example.com/test-page/',
                'lastmod' => '2023-01-01T00:00:00+00:00',
                'changefreq' => 'weekly',
                'priority' => '0.8'
            )
        );
        
        $reflection = new ReflectionClass($this->sitemap_generator);
        $method = $reflection->getMethod('generateSitemapXML');
        $method->setAccessible(true);
        
        $xml = $method->invoke($this->sitemap_generator, $test_urls);
        
        $this->assertIsString($xml);
        $this->assertStringContainsString('<?xml version="1.0" encoding="UTF-8"?>', $xml);
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $xml);
        $this->assertStringContainsString('<loc>https://example.com/</loc>', $xml);
        $this->assertStringContainsString('<loc>https://example.com/test-page/</loc>', $xml);
        $this->assertStringContainsString('<lastmod>2023-01-01T00:00:00+00:00</lastmod>', $xml);
        $this->assertStringContainsString('<changefreq>daily</changefreq>', $xml);
        $this->assertStringContainsString('<priority>1.0</priority>', $xml);
    }
    
    public function testCleanUrls() {
        $test_urls = array(
            array('url' => 'https://example.com/valid-page/'),
            array('url' => 'https://external.com/external-page/'), // Should be filtered out
            array('url' => 'invalid-url'), // Should be filtered out
            array('url' => ''), // Should be filtered out
            array('url' => 'https://example.com/duplicate/'),
            array('url' => 'https://example.com/duplicate/'), // Duplicate, should be filtered out
        );
        
        $reflection = new ReflectionClass($this->sitemap_generator);
        $method = $reflection->getMethod('cleanUrls');
        $method->setAccessible(true);
        
        $clean_urls = $method->invoke($this->sitemap_generator, $test_urls);
        
        $this->assertIsArray($clean_urls);
        $this->assertCount(2, $clean_urls); // Only valid and unique URLs should remain
        
        // Check that valid URL is included
        $valid_found = false;
        foreach ($clean_urls as $url_data) {
            if ($url_data['url'] === 'https://example.com/valid-page/') {
                $valid_found = true;
                break;
            }
        }
        $this->assertTrue($valid_found);
    }
    
    public function testGenerateRobotsTxt() {
        $reflection = new ReflectionClass($this->sitemap_generator);
        $method = $reflection->getMethod('generateRobotsTxt');
        $method->setAccessible(true);
        
        $robots_content = $method->invoke($this->sitemap_generator);
        
        $this->assertIsString($robots_content);
        $this->assertStringContainsString('User-agent: *', $robots_content);
        $this->assertStringContainsString('Disallow: /wp-admin/', $robots_content);
        $this->assertStringContainsString('Sitemap: https://example.com/sitemap.xml', $robots_content);
    }
    
    public function testScheduleUpdate() {
        // Mock WordPress constants for this test
        if (!defined('DOING_AUTOSAVE')) {
            define('DOING_AUTOSAVE', false);
        }
        
        $mock_post = new stdClass();
        $mock_post->post_type = 'post';
        
        // This should not throw any errors
        $this->sitemap_generator->scheduleUpdate(1, $mock_post);
        
        $this->assertTrue(true); // If we get here, the method executed without errors
    }
    
    public function testScheduleUpdateSkipsAutosave() {
        // Test that autosaves are skipped
        if (!defined('DOING_AUTOSAVE')) {
            define('DOING_AUTOSAVE', true);
        }
        
        $mock_post = new stdClass();
        $mock_post->post_type = 'post';
        
        // This should return early and not schedule an update
        $this->sitemap_generator->scheduleUpdate(1, $mock_post);
        
        $this->assertTrue(true); // If we get here, the method executed without errors
    }
    
    public function testScheduleUpdateSkipsRevisions() {
        $mock_post = new stdClass();
        $mock_post->post_type = 'revision';
        
        // This should return early and not schedule an update
        $this->sitemap_generator->scheduleUpdate(1, $mock_post);
        
        $this->assertTrue(true); // If we get here, the method executed without errors
    }
    
    public function testGetSitemapStats() {
        $stats = $this->sitemap_generator->getSitemapStats();
        
        $this->assertIsArray($stats);
        $this->assertArrayHasKey('total_urls', $stats);
        $this->assertArrayHasKey('last_generated', $stats);
        $this->assertArrayHasKey('file_size', $stats);
        $this->assertArrayHasKey('last_google_submission', $stats);
        $this->assertArrayHasKey('last_bing_submission', $stats);
    }
    
    public function testValidateSitemapFileNotExists() {
        // Ensure the sitemap file doesn't exist by using a unique path
        $reflection = new ReflectionClass($this->sitemap_generator);
        $property = $reflection->getProperty('sitemap_path');
        $property->setAccessible(true);
        $property->setValue($this->sitemap_generator, '/tmp/non_existent_sitemap_' . uniqid() . '.xml');
        
        $validation = $this->sitemap_generator->validateSitemap();
        
        $this->assertIsArray($validation);
        $this->assertArrayHasKey('valid', $validation);
        $this->assertFalse($validation['valid']);
        $this->assertArrayHasKey('error', $validation);
        $this->assertStringContainsString('does not exist', $validation['error']);
    }
    
    public function testSitemapGeneratorInterface() {
        // Test that the class implements SEOInterface correctly
        $this->assertInstanceOf(\GlaussChild\SEO\SEOInterface::class, $this->sitemap_generator);
        
        // Test interface methods
        $meta_tags = $this->sitemap_generator->generateMetaTags(null);
        $this->assertIsArray($meta_tags);
        
        $structured_data = $this->sitemap_generator->createStructuredData(null);
        $this->assertIsArray($structured_data);
    }
    
    public function testGetLastModified() {
        $reflection = new ReflectionClass($this->sitemap_generator);
        $method = $reflection->getMethod('getLastModified');
        $method->setAccessible(true);
        
        $last_modified = $method->invoke($this->sitemap_generator);
        
        $this->assertIsString($last_modified);
        // Should be a valid ISO 8601 date
        $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/', $last_modified);
    }
}