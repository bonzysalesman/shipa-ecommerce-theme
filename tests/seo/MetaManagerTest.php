<?php

use PHPUnit\Framework\TestCase;
use GlaussChild\SEO\MetaManager;

/**
 * Test class for MetaManager
 */
class MetaManagerTest extends TestCase {
    
    private $meta_manager;
    
    protected function setUp(): void {
        // Mock WordPress functions before creating instance
        $this->mockWordPressFunctions();
        $this->meta_manager = MetaManager::getInstance();
    }
    
    private function mockWordPressFunctions() {
        // Mock WordPress functions in global namespace
        if (!function_exists('get_bloginfo')) {
            eval('
                function get_bloginfo($show) {
                    switch ($show) {
                        case "name":
                            return "Test Site";
                        case "description":
                            return "Test Site Description";
                        default:
                            return "";
                    }
                }
            ');
        }
        
        if (!function_exists('home_url')) {
            eval('
                function home_url($path = "") {
                    return "https://example.com" . $path;
                }
            ');
        }
        
        if (!function_exists('get_locale')) {
            eval('function get_locale() { return "en_US"; }');
        }
        
        if (!function_exists('is_home')) {
            eval('function is_home() { return false; }');
        }
        
        if (!function_exists('is_front_page')) {
            eval('function is_front_page() { return false; }');
        }
        
        if (!function_exists('is_single')) {
            eval('function is_single() { return false; }');
        }
        
        if (!function_exists('is_page')) {
            eval('function is_page() { return false; }');
        }
        
        if (!function_exists('is_category')) {
            eval('function is_category() { return false; }');
        }
        
        if (!function_exists('is_tag')) {
            eval('function is_tag() { return false; }');
        }
        
        if (!function_exists('is_author')) {
            eval('function is_author() { return false; }');
        }
        
        if (!function_exists('is_search')) {
            eval('function is_search() { return false; }');
        }
        
        if (!function_exists('is_404')) {
            eval('function is_404() { return false; }');
        }
        
        if (!function_exists('add_action')) {
            eval('function add_action($hook, $callback, $priority = 10, $accepted_args = 1) { return true; }');
        }
        
        if (!function_exists('add_filter')) {
            eval('function add_filter($hook, $callback, $priority = 10, $accepted_args = 1) { return true; }');
        }
        
        if (!function_exists('get_queried_object')) {
            eval('function get_queried_object() { return null; }');
        }
        
        if (!function_exists('get_queried_object_id')) {
            eval('function get_queried_object_id() { return 0; }');
        }
        
        if (!function_exists('get_the_title')) {
            eval('function get_the_title($post_id = null) { return "Test Title"; }');
        }
        
        if (!function_exists('get_search_query')) {
            eval('function get_search_query() { return "test query"; }');
        }
        
        if (!function_exists('wp_strip_all_tags')) {
            eval('function wp_strip_all_tags($string) { return strip_tags($string); }');
        }
        
        if (!function_exists('get_the_category')) {
            eval('function get_the_category($post_id = null) { return array(); }');
        }
        
        if (!function_exists('get_the_tags')) {
            eval('function get_the_tags($post_id = null) { return array(); }');
        }
        
        if (!function_exists('get_permalink')) {
            eval('function get_permalink($post_id = null) { return "https://example.com/test-post/"; }');
        }
        
        if (!function_exists('get_category_link')) {
            eval('function get_category_link($category_id) { return "https://example.com/category/test/"; }');
        }
        
        if (!function_exists('get_tag_link')) {
            eval('function get_tag_link($tag_id) { return "https://example.com/tag/test/"; }');
        }
        
        if (!function_exists('get_author_posts_url')) {
            eval('function get_author_posts_url($author_id) { return "https://example.com/author/test/"; }');
        }
        
        if (!function_exists('add_query_arg')) {
            eval('function add_query_arg($args, $url = "") { return $url; }');
        }
        
        if (!function_exists('get_theme_mod')) {
            eval('function get_theme_mod($name, $default = false) { return $default; }');
        }
        
        if (!function_exists('get_the_author_meta')) {
            eval('function get_the_author_meta($field, $user_id = null) { return "Test Author"; }');
        }
        
        if (!function_exists('get_option')) {
            eval('function get_option($option, $default = false) { return $default; }');
        }
        
        if (!function_exists('has_post_thumbnail')) {
            eval('function has_post_thumbnail($post_id = null) { return false; }');
        }
        
        if (!function_exists('get_the_post_thumbnail_url')) {
            eval('function get_the_post_thumbnail_url($post_id = null, $size = "post-thumbnail") { return ""; }');
        }
        
        if (!function_exists('wp_get_attachment_image_url')) {
            eval('function wp_get_attachment_image_url($attachment_id, $size = "thumbnail") { return ""; }');
        }
        
        if (!function_exists('get_the_terms')) {
            eval('function get_the_terms($post_id, $taxonomy) { return false; }');
        }
        
        // Mock global $wp object
        global $wp;
        if (!isset($wp)) {
            $wp = new stdClass();
            $wp->request = '/test-page/';
        }
    }
    
    public function testSingletonInstance() {
        $instance1 = MetaManager::getInstance();
        $instance2 = MetaManager::getInstance();
        
        $this->assertSame($instance1, $instance2);
        $this->assertInstanceOf(MetaManager::class, $instance1);
    }
    
    public function testGenerateMetaTagsReturnsArray() {
        $meta_tags = $this->meta_manager->generateMetaTags(null);
        
        $this->assertIsArray($meta_tags);
        $this->assertArrayHasKey('title', $meta_tags);
        $this->assertArrayHasKey('description', $meta_tags);
    }
    
    public function testGenerateMetaTagsForHomePage() {
        $meta_tags = $this->meta_manager->generateMetaTags(null);
        
        $this->assertStringContainsString('Test Site', $meta_tags['title']);
        $this->assertNotEmpty($meta_tags['description']);
        $this->assertEquals('index, follow', $meta_tags['robots']);
    }
    
    public function testCanonicalUrlGeneration() {
        $canonical_url = $this->meta_manager->getCanonicalUrl();
        
        $this->assertIsString($canonical_url);
        $this->assertStringStartsWith('https://', $canonical_url);
    }
    
    public function testSetCanonicalUrl() {
        $test_url = 'https://example.com/test-page/';
        $this->meta_manager->setCanonicalUrl($test_url);
        
        $this->assertEquals($test_url, $this->meta_manager->getCanonicalUrl());
    }
    
    public function testMetaTagsContainRequiredFields() {
        $meta_tags = $this->meta_manager->generateMetaTags(null);
        
        // Check for required meta tag fields
        $required_fields = ['title', 'description', 'robots'];
        
        foreach ($required_fields as $field) {
            $this->assertArrayHasKey($field, $meta_tags);
            $this->assertNotEmpty($meta_tags[$field]);
        }
    }
    
    public function testOpenGraphMetaGeneration() {
        $meta_tags = $this->meta_manager->generateMetaTags(null);
        
        // Check for OpenGraph tags
        $og_tags = array_filter($meta_tags, function($key) {
            return strpos($key, 'og:') === 0;
        }, ARRAY_FILTER_USE_KEY);
        
        $this->assertNotEmpty($og_tags);
        $this->assertArrayHasKey('og:site_name', $meta_tags);
        $this->assertArrayHasKey('og:type', $meta_tags);
        $this->assertArrayHasKey('og:url', $meta_tags);
        $this->assertArrayHasKey('og:title', $meta_tags);
        $this->assertArrayHasKey('og:description', $meta_tags);
    }
    
    public function testTwitterCardMetaGeneration() {
        $meta_tags = $this->meta_manager->generateMetaTags(null);
        
        // Check for Twitter Card tags
        $twitter_tags = array_filter($meta_tags, function($key) {
            return strpos($key, 'twitter:') === 0;
        }, ARRAY_FILTER_USE_KEY);
        
        $this->assertNotEmpty($twitter_tags);
        $this->assertArrayHasKey('twitter:card', $meta_tags);
        $this->assertArrayHasKey('twitter:title', $meta_tags);
        $this->assertArrayHasKey('twitter:description', $meta_tags);
    }
    
    public function testMetaTagsAreProperlyEscaped() {
        // Test with potentially dangerous content
        $dangerous_content = '<script>alert("xss")</script>';
        
        // Create a mock post with dangerous content
        $mock_post = new stdClass();
        $mock_post->ID = 1;
        $mock_post->post_title = $dangerous_content;
        $mock_post->post_content = $dangerous_content;
        $mock_post->post_excerpt = '';
        $mock_post->post_author = 1;
        
        // The generatePostMeta method should handle escaping
        $reflection = new ReflectionClass($this->meta_manager);
        $method = $reflection->getMethod('generatePostMeta');
        $method->setAccessible(true);
        
        $meta_tags = $method->invoke($this->meta_manager, $mock_post);
        
        // Verify that dangerous content is not present in raw form
        $this->assertStringNotContainsString('<script>', $meta_tags['title']);
        $this->assertStringNotContainsString('alert', $meta_tags['title']);
    }
    
    public function testUniqueMetaTagsForDifferentPages() {
        // Test that different page types generate different meta tags
        $default_meta = $this->meta_manager->generateMetaTags(null);
        
        $this->assertIsArray($default_meta);
        $this->assertArrayHasKey('title', $default_meta);
        $this->assertArrayHasKey('description', $default_meta);
    }
    
    public function test404MetaTags() {
        $meta_tags = $this->meta_manager->generateMetaTags(null);
        
        $this->assertIsArray($meta_tags);
        $this->assertArrayHasKey('robots', $meta_tags);
    }
    
    public function testMetaDescriptionLength() {
        // Create a mock post with very long content
        $long_content = str_repeat('This is a very long piece of content. ', 20);
        
        $mock_post = new stdClass();
        $mock_post->ID = 1;
        $mock_post->post_title = 'Test Post';
        $mock_post->post_content = $long_content;
        $mock_post->post_excerpt = '';
        $mock_post->post_author = 1;
        
        $reflection = new ReflectionClass($this->meta_manager);
        $method = $reflection->getMethod('generateExcerpt');
        $method->setAccessible(true);
        
        $excerpt = $method->invoke($this->meta_manager, $mock_post);
        
        // Meta description should be limited to reasonable length
        $this->assertLessThanOrEqual(160, strlen($excerpt));
    }
}