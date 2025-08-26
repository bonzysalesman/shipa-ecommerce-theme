<?php

use PHPUnit\Framework\TestCase;
use GlaussChild\SEO\SchemaMarkup;

/**
 * Test class for SchemaMarkup
 */
class SchemaMarkupTest extends TestCase {
    
    private $schema_markup;
    
    protected function setUp(): void {
        // Mock WordPress functions before creating instance
        $this->mockWordPressFunctions();
        $this->schema_markup = SchemaMarkup::getInstance();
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
            eval('function home_url($path = "") { return "https://example.com" . $path; }');
        }
        
        if (!function_exists('add_action')) {
            eval('function add_action($hook, $callback, $priority = 10, $accepted_args = 1) { return true; }');
        }
        
        if (!function_exists('get_theme_mod')) {
            eval('function get_theme_mod($name, $default = false) { return $default; }');
        }
        
        if (!function_exists('wp_get_attachment_image_url')) {
            eval('function wp_get_attachment_image_url($attachment_id, $size = "thumbnail") { return "https://example.com/logo.png"; }');
        }
        
        if (!function_exists('get_option')) {
            eval('function get_option($option, $default = false) { return $default; }');
        }
        
        if (!function_exists('is_home')) {
            eval('function is_home() { return false; }');
        }
        
        if (!function_exists('is_front_page')) {
            eval('function is_front_page() { return false; }');
        }
        
        if (!function_exists('wp_strip_all_tags')) {
            eval('function wp_strip_all_tags($string) { return strip_tags($string); }');
        }
        
        if (!function_exists('get_permalink')) {
            eval('function get_permalink($post_id = null) { return "https://example.com/test-post/"; }');
        }
        
        if (!function_exists('get_woocommerce_currency')) {
            eval('function get_woocommerce_currency() { return "USD"; }');
        }
        
        if (!function_exists('get_the_terms')) {
            eval('function get_the_terms($post_id, $taxonomy) { return false; }');
        }
        
        if (!function_exists('is_wp_error')) {
            eval('function is_wp_error($thing) { return false; }');
        }
        
        if (!function_exists('get_comments')) {
            eval('function get_comments($args = array()) { return array(); }');
        }
        
        if (!function_exists('get_comment_meta')) {
            eval('function get_comment_meta($comment_id, $key, $single = false) { return ""; }');
        }
        
        if (!function_exists('get_comment_date')) {
            eval('function get_comment_date($format = "", $comment_id = null) { return date("c"); }');
        }
        
        if (!function_exists('wp_json_encode')) {
            eval('function wp_json_encode($data, $options = 0) { return json_encode($data, $options); }');
        }
        
        if (!function_exists('add_query_arg')) {
            eval('function add_query_arg($args, $url = "") { return $url; }');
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
        
        if (!function_exists('get_queried_object')) {
            eval('function get_queried_object() { return null; }');
        }
        
        if (!function_exists('get_post_ancestors')) {
            eval('function get_post_ancestors($post_id) { return array(); }');
        }
        
        if (!function_exists('get_ancestors')) {
            eval('function get_ancestors($object_id, $object_type) { return array(); }');
        }
        
        if (!function_exists('get_category')) {
            eval('function get_category($category_id) { return null; }');
        }
        
        if (!function_exists('get_category_link')) {
            eval('function get_category_link($category_id) { return "https://example.com/category/test/"; }');
        }
        
        if (!function_exists('get_term_link')) {
            eval('function get_term_link($term) { return "https://example.com/term/test/"; }');
        }
        
        // Mock global $wp object
        global $wp;
        if (!isset($wp)) {
            $wp = new stdClass();
            $wp->request = '/test-page/';
        }
    }
    
    public function testSingletonInstance() {
        $instance1 = SchemaMarkup::getInstance();
        $instance2 = SchemaMarkup::getInstance();
        
        $this->assertSame($instance1, $instance2);
        $this->assertInstanceOf(SchemaMarkup::class, $instance1);
    }
    
    public function testCreateStructuredDataReturnsArray() {
        // Mock a simple product object
        $mock_product = new stdClass();
        $mock_product->id = 1;
        
        // Since we don't have WooCommerce functions, this should return empty array
        $structured_data = $this->schema_markup->createStructuredData($mock_product);
        
        $this->assertIsArray($structured_data);
    }
    
    public function testAddCustomSchema() {
        $custom_schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Event',
            'name' => 'Test Event'
        );
        
        $this->schema_markup->addSchema($custom_schema);
        $schemas = $this->schema_markup->getSchemas();
        
        $this->assertContains($custom_schema, $schemas);
    }
    
    public function testGetSchemasReturnsArray() {
        $schemas = $this->schema_markup->getSchemas();
        
        $this->assertIsArray($schemas);
    }
    
    public function testOrganizationSchemaGeneration() {
        // Use reflection to test private method
        $reflection = new ReflectionClass($this->schema_markup);
        $method = $reflection->getMethod('generateOrganizationSchema');
        $method->setAccessible(true);
        
        $org_schema = $method->invoke($this->schema_markup);
        
        $this->assertIsArray($org_schema);
        $this->assertEquals('https://schema.org', $org_schema['@context']);
        $this->assertEquals('Organization', $org_schema['@type']);
        $this->assertEquals('Test Site', $org_schema['name']);
        $this->assertEquals('https://example.com/', $org_schema['url']);
        $this->assertEquals('Test Site Description', $org_schema['description']);
    }
    
    public function testWebPageSchemaGeneration() {
        $reflection = new ReflectionClass($this->schema_markup);
        $method = $reflection->getMethod('generateWebPageSchema');
        $method->setAccessible(true);
        
        $webpage_schema = $method->invoke($this->schema_markup, null);
        
        $this->assertIsArray($webpage_schema);
        $this->assertEquals('https://schema.org', $webpage_schema['@context']);
        $this->assertEquals('WebPage', $webpage_schema['@type']);
        $this->assertArrayHasKey('name', $webpage_schema);
        $this->assertArrayHasKey('publisher', $webpage_schema);
    }
    
    public function testBreadcrumbSchemaGeneration() {
        // Mock breadcrumb items
        $reflection = new ReflectionClass($this->schema_markup);
        
        // Mock getBreadcrumbItems to return test data
        $breadcrumb_method = $reflection->getMethod('getBreadcrumbItems');
        $breadcrumb_method->setAccessible(true);
        
        // Since getBreadcrumbItems depends on WordPress functions, let's test the schema generation method
        $schema_method = $reflection->getMethod('generateBreadcrumbSchema');
        $schema_method->setAccessible(true);
        
        $breadcrumb_schema = $schema_method->invoke($this->schema_markup);
        
        // Should return a valid breadcrumb schema or null
        if ($breadcrumb_schema !== null) {
            $this->assertIsArray($breadcrumb_schema);
            $this->assertEquals('https://schema.org', $breadcrumb_schema['@context']);
            $this->assertEquals('BreadcrumbList', $breadcrumb_schema['@type']);
        } else {
            $this->assertNull($breadcrumb_schema);
        }
    }
    
    public function testLocalBusinessSchemaWithoutData() {
        // Test local business schema when no business data is configured
        $reflection = new ReflectionClass($this->schema_markup);
        $method = $reflection->getMethod('generateLocalBusinessSchema');
        $method->setAccessible(true);
        
        $local_business_schema = $method->invoke($this->schema_markup);
        
        // Should return null when no business data is configured
        $this->assertNull($local_business_schema);
    }
    
    public function testSocialProfilesRetrieval() {
        $reflection = new ReflectionClass($this->schema_markup);
        $method = $reflection->getMethod('getSocialProfiles');
        $method->setAccessible(true);
        
        $social_profiles = $method->invoke($this->schema_markup);
        
        $this->assertIsArray($social_profiles);
        // Should be empty since no social URLs are configured in mock
        $this->assertEmpty($social_profiles);
    }
    
    public function testPostExcerptGeneration() {
        $mock_post = new stdClass();
        $mock_post->post_excerpt = 'This is a test excerpt';
        $mock_post->post_content = 'This is test content that is much longer than the excerpt';
        
        $reflection = new ReflectionClass($this->schema_markup);
        $method = $reflection->getMethod('getPostExcerpt');
        $method->setAccessible(true);
        
        $excerpt = $method->invoke($this->schema_markup, $mock_post);
        
        $this->assertEquals('This is a test excerpt', $excerpt);
    }
    
    public function testPostExcerptFromContent() {
        $mock_post = new stdClass();
        $mock_post->post_excerpt = '';
        $mock_post->post_content = str_repeat('This is a very long piece of content. ', 20);
        
        $reflection = new ReflectionClass($this->schema_markup);
        $method = $reflection->getMethod('getPostExcerpt');
        $method->setAccessible(true);
        
        $excerpt = $method->invoke($this->schema_markup, $mock_post);
        
        // Should be truncated to reasonable length
        $this->assertLessThanOrEqual(160, strlen($excerpt));
        $this->assertStringEndsWith('...', $excerpt);
    }
    
    public function testCurrentUrlGeneration() {
        $reflection = new ReflectionClass($this->schema_markup);
        $method = $reflection->getMethod('getCurrentUrl');
        $method->setAccessible(true);
        
        $current_url = $method->invoke($this->schema_markup);
        
        $this->assertIsString($current_url);
        $this->assertStringStartsWith('https://', $current_url);
    }
    
    public function testSchemaMarkupInterface() {
        // Test that the class implements SEOInterface correctly
        $this->assertInstanceOf(\GlaussChild\SEO\SEOInterface::class, $this->schema_markup);
        
        // Test interface methods
        $meta_tags = $this->schema_markup->generateMetaTags(null);
        $this->assertIsArray($meta_tags);
        
        $sitemap_result = $this->schema_markup->updateSitemap(array());
        $this->assertTrue($sitemap_result);
    }
}