<?php
/**
 * Tests for SearchEnhancement Class
 *
 * @package GlaussChild\Tests\Search
 * @since 1.0.0
 */

use PHPUnit\Framework\TestCase;
use GlaussChild\Search\SearchEnhancement;

class SearchEnhancementTest extends TestCase {
    
    private $search_enhancement;
    
    protected function setUp(): void {
        parent::setUp();
        
        // Mock WordPress functions
        if (!function_exists('wp_verify_nonce')) {
            function wp_verify_nonce($nonce, $action) {
                return true;
            }
        }
        
        if (!function_exists('sanitize_text_field')) {
            function sanitize_text_field($str) {
                return trim(strip_tags($str));
            }
        }
        
        if (!function_exists('wp_send_json_success')) {
            function wp_send_json_success($data) {
                echo json_encode(['success' => true, 'data' => $data]);
                exit;
            }
        }
        
        if (!function_exists('wp_die')) {
            function wp_die($message) {
                throw new Exception($message);
            }
        }
        
        if (!function_exists('get_search_query')) {
            function get_search_query() {
                return 'test query';
            }
        }
        
        $this->search_enhancement = SearchEnhancement::getInstance();
    }
    
    public function testSingletonInstance() {
        $instance1 = SearchEnhancement::getInstance();
        $instance2 = SearchEnhancement::getInstance();
        
        $this->assertSame($instance1, $instance2);
        $this->assertInstanceOf(SearchEnhancement::class, $instance1);
    }
    
    public function testSearchWithEmptyQuery() {
        $results = $this->search_enhancement->search('');
        
        $this->assertIsArray($results);
        $this->assertArrayHasKey('products', $results);
        $this->assertArrayHasKey('total', $results);
        $this->assertArrayHasKey('max_pages', $results);
    }
    
    public function testSearchWithValidQuery() {
        // Mock WP_Query results
        $this->mockWPQuery();
        
        $results = $this->search_enhancement->search('test product');
        
        $this->assertIsArray($results);
        $this->assertArrayHasKey('products', $results);
        $this->assertArrayHasKey('total', $results);
        $this->assertArrayHasKey('max_pages', $results);
    }
    
    public function testGetSuggestionsWithShortQuery() {
        $suggestions = $this->search_enhancement->getSuggestions('a');
        
        $this->assertIsArray($suggestions);
        $this->assertEmpty($suggestions);
    }
    
    public function testGetSuggestionsWithValidQuery() {
        // Mock WordPress functions for suggestions
        $this->mockWordPressFunctionsForSuggestions();
        
        $suggestions = $this->search_enhancement->getSuggestions('test', 5);
        
        $this->assertIsArray($suggestions);
        $this->assertLessThanOrEqual(5, count($suggestions));
    }
    
    public function testApplyFiltersWithEmptyFilters() {
        $results = [
            'products' => [
                ['id' => 1, 'price' => '25.00', 'categories' => ['clothing'], 'in_stock' => true, 'on_sale' => false],
                ['id' => 2, 'price' => '50.00', 'categories' => ['accessories'], 'in_stock' => false, 'on_sale' => true]
            ],
            'total' => 2
        ];
        
        $filtered = $this->search_enhancement->applyFilters([], $results);
        
        $this->assertEquals($results, $filtered);
    }
    
    public function testApplyFiltersWithPriceRange() {
        $results = [
            'products' => [
                ['id' => 1, 'price' => '25.00', 'categories' => ['clothing'], 'in_stock' => true, 'on_sale' => false],
                ['id' => 2, 'price' => '75.00', 'categories' => ['accessories'], 'in_stock' => false, 'on_sale' => true],
                ['id' => 3, 'price' => '45.00', 'categories' => ['shoes'], 'in_stock' => true, 'on_sale' => false]
            ],
            'total' => 3
        ];
        
        $filters = ['price_min' => 30, 'price_max' => 60];
        $filtered = $this->search_enhancement->applyFilters($filters, $results);
        
        $this->assertCount(1, $filtered['products']);
        $this->assertEquals(3, $filtered['products'][0]['id']);
        $this->assertEquals(1, $filtered['total']);
    }
    
    public function testApplyFiltersWithCategories() {
        $results = [
            'products' => [
                ['id' => 1, 'price' => '25.00', 'categories' => ['clothing'], 'in_stock' => true, 'on_sale' => false],
                ['id' => 2, 'price' => '50.00', 'categories' => ['accessories'], 'in_stock' => false, 'on_sale' => true],
                ['id' => 3, 'price' => '45.00', 'categories' => ['clothing', 'shoes'], 'in_stock' => true, 'on_sale' => false]
            ],
            'total' => 3
        ];
        
        $filters = ['categories' => ['clothing']];
        $filtered = $this->search_enhancement->applyFilters($filters, $results);
        
        $this->assertCount(2, $filtered['products']);
        $this->assertEquals(2, $filtered['total']);
    }
    
    public function testApplyFiltersWithStockStatus() {
        $results = [
            'products' => [
                ['id' => 1, 'price' => '25.00', 'categories' => ['clothing'], 'in_stock' => true, 'on_sale' => false],
                ['id' => 2, 'price' => '50.00', 'categories' => ['accessories'], 'in_stock' => false, 'on_sale' => true],
                ['id' => 3, 'price' => '45.00', 'categories' => ['shoes'], 'in_stock' => true, 'on_sale' => false]
            ],
            'total' => 3
        ];
        
        $filters = ['in_stock' => true];
        $filtered = $this->search_enhancement->applyFilters($filters, $results);
        
        $this->assertCount(2, $filtered['products']);
        $this->assertEquals(2, $filtered['total']);
    }
    
    public function testApplyFiltersWithSaleStatus() {
        $results = [
            'products' => [
                ['id' => 1, 'price' => '25.00', 'categories' => ['clothing'], 'in_stock' => true, 'on_sale' => false],
                ['id' => 2, 'price' => '50.00', 'categories' => ['accessories'], 'in_stock' => false, 'on_sale' => true],
                ['id' => 3, 'price' => '45.00', 'categories' => ['shoes'], 'in_stock' => true, 'on_sale' => false]
            ],
            'total' => 3
        ];
        
        $filters = ['on_sale' => true];
        $filtered = $this->search_enhancement->applyFilters($filters, $results);
        
        $this->assertCount(1, $filtered['products']);
        $this->assertEquals(2, $filtered['products'][0]['id']);
        $this->assertEquals(1, $filtered['total']);
    }
    
    public function testSortResultsByPrice() {
        $results = [
            ['id' => 1, 'price' => '50.00', 'title' => 'Product B'],
            ['id' => 2, 'price' => '25.00', 'title' => 'Product A'],
            ['id' => 3, 'price' => '75.00', 'title' => 'Product C']
        ];
        
        $sorted = $this->search_enhancement->sortResults($results, 'price_low', 'ASC');
        
        $this->assertEquals(2, $sorted[0]['id']);
        $this->assertEquals(1, $sorted[1]['id']);
        $this->assertEquals(3, $sorted[2]['id']);
    }
    
    public function testSortResultsByName() {
        $results = [
            ['id' => 1, 'title' => 'Product C', 'price' => '50.00'],
            ['id' => 2, 'title' => 'Product A', 'price' => '25.00'],
            ['id' => 3, 'title' => 'Product B', 'price' => '75.00']
        ];
        
        $sorted = $this->search_enhancement->sortResults($results, 'name', 'ASC');
        
        $this->assertEquals('Product A', $sorted[0]['title']);
        $this->assertEquals('Product B', $sorted[1]['title']);
        $this->assertEquals('Product C', $sorted[2]['title']);
    }
    
    public function testSortResultsByRelevance() {
        $results = [
            ['id' => 1, 'relevance_score' => 5.0, 'title' => 'Product A'],
            ['id' => 2, 'relevance_score' => 8.5, 'title' => 'Product B'],
            ['id' => 3, 'relevance_score' => 3.2, 'title' => 'Product C']
        ];
        
        $sorted = $this->search_enhancement->sortResults($results, 'relevance', 'DESC');
        
        $this->assertEquals(2, $sorted[0]['id']);
        $this->assertEquals(1, $sorted[1]['id']);
        $this->assertEquals(3, $sorted[2]['id']);
    }
    
    public function testGetAvailableFilters() {
        // Mock WordPress functions for filters
        $this->mockWordPressFunctionsForFilters();
        
        $filters = $this->search_enhancement->getAvailableFilters();
        
        $this->assertIsArray($filters);
        $this->assertArrayHasKey('categories', $filters);
        $this->assertArrayHasKey('price_ranges', $filters);
        $this->assertArrayHasKey('attributes', $filters);
        $this->assertArrayHasKey('stock_status', $filters);
    }
    
    public function testHandleAjaxSearchWithInvalidNonce() {
        $_POST['nonce'] = 'invalid_nonce';
        $_POST['query'] = 'test';
        
        // Mock wp_verify_nonce to return false
        if (!function_exists('wp_verify_nonce_false')) {
            function wp_verify_nonce_false($nonce, $action) {
                return false;
            }
        }
        
        $this->expectException(Exception::class);
        $this->expectExceptionMessage('Security check failed');
        
        // Temporarily replace wp_verify_nonce
        $original_function = 'wp_verify_nonce';
        if (function_exists($original_function)) {
            runkit_function_rename($original_function, $original_function . '_backup');
            runkit_function_rename('wp_verify_nonce_false', $original_function);
        }
        
        try {
            $this->search_enhancement->handleAjaxSearch();
        } finally {
            // Restore original function
            if (function_exists($original_function . '_backup')) {
                runkit_function_rename($original_function, 'wp_verify_nonce_false');
                runkit_function_rename($original_function . '_backup', $original_function);
            }
        }
    }
    
    public function testPerformanceWithLargeResultSet() {
        // Test search performance with large dataset
        $start_time = microtime(true);
        
        // Mock large result set
        $this->mockLargeWPQuery();
        
        $results = $this->search_enhancement->search('test', ['posts_per_page' => 100]);
        
        $end_time = microtime(true);
        $execution_time = $end_time - $start_time;
        
        // Should complete within reasonable time (1 second)
        $this->assertLessThan(1.0, $execution_time);
        $this->assertIsArray($results);
    }
    
    public function testSearchCaching() {
        // Mock WP_Query
        $this->mockWPQuery();
        
        // First search
        $start_time = microtime(true);
        $results1 = $this->search_enhancement->search('cached test');
        $first_time = microtime(true) - $start_time;
        
        // Second search (should be cached)
        $start_time = microtime(true);
        $results2 = $this->search_enhancement->search('cached test');
        $second_time = microtime(true) - $start_time;
        
        // Cached result should be faster
        $this->assertLessThan($first_time, $second_time);
        $this->assertEquals($results1, $results2);
    }
    
    /**
     * Mock WordPress functions for testing
     */
    private function mockWPQuery() {
        // WP_Query mock is defined at the bottom of the file
        
        if (!function_exists('wp_reset_postdata')) {
            function wp_reset_postdata() {
                // Mock function
            }
        }
        
        if (!function_exists('wc_get_product')) {
            function wc_get_product($id) {
                return new MockWCProduct($id);
            }
        }
        
        if (!function_exists('get_the_ID')) {
            function get_the_ID() {
                global $post;
                return $post ? $post->ID : 1;
            }
        }
    }
    
    private function mockLargeWPQuery() {
        // WP_Query_Large mock is defined at the bottom of the file
    }
    
    private function mockWordPressFunctionsForSuggestions() {
        if (!function_exists('get_terms')) {
            function get_terms($args) {
                return [
                    (object)['name' => 'Test Category', 'count' => 5, 'slug' => 'test-category']
                ];
            }
        }
        
        if (!function_exists('get_term_link')) {
            function get_term_link($term) {
                return 'http://example.com/category/' . $term->slug;
            }
        }
        
        if (!function_exists('get_the_title')) {
            function get_the_title() {
                return 'Test Product';
            }
        }
        
        if (!function_exists('get_permalink')) {
            function get_permalink() {
                return 'http://example.com/product/test';
            }
        }
        
        if (!function_exists('get_the_post_thumbnail_url')) {
            function get_the_post_thumbnail_url($id, $size) {
                return 'http://example.com/image.jpg';
            }
        }
    }
    
    private function mockWordPressFunctionsForFilters() {
        if (!function_exists('wc_get_attribute_taxonomies')) {
            function wc_get_attribute_taxonomies() {
                return [
                    (object)['attribute_name' => 'color', 'attribute_label' => 'Color'],
                    (object)['attribute_name' => 'size', 'attribute_label' => 'Size']
                ];
            }
        }
    }
}

/**
 * Mock WooCommerce Product class for testing
 */
class MockWCProduct {
    private $id;
    
    public function __construct($id) {
        $this->id = $id;
    }
    
    public function get_id() {
        return $this->id;
    }
    
    public function get_name() {
        return 'Test Product ' . $this->id;
    }
    
    public function get_permalink() {
        return 'http://example.com/product/' . $this->id;
    }
    
    public function get_price() {
        return '25.00';
    }
    
    public function get_regular_price() {
        return '30.00';
    }
    
    public function get_sale_price() {
        return '25.00';
    }
    
    public function is_on_sale() {
        return true;
    }
    
    public function is_in_stock() {
        return true;
    }
    
    public function get_image_id() {
        return 1;
    }
    
    public function get_short_description() {
        return 'Test product description';
    }
    
    public function get_total_sales() {
        return 10;
    }
    
    public function get_sku() {
        return 'TEST-' . $this->id;
    }
}

// Mock additional WordPress functions
if (!function_exists('wp_get_attachment_image_url')) {
    function wp_get_attachment_image_url($id, $size) {
        return 'http://example.com/image.jpg';
    }
}

if (!function_exists('wp_get_post_terms')) {
    function wp_get_post_terms($id, $taxonomy, $args = []) {
        return ['Clothing', 'Accessories'];
    }
}

if (!function_exists('get_the_date')) {
    function get_the_date($format, $id) {
        return date($format);
    }
}

/**
 * Mock WP_Query class for testing
 */
if (!class_exists('WP_Query')) {
    class WP_Query {
        public $found_posts = 5;
        public $max_num_pages = 1;
        private $posts = [];
        private $current_post = -1;
        
        public function __construct($args = []) {
            $this->posts = [
                (object)['ID' => 1, 'post_title' => 'Test Product 1'],
                (object)['ID' => 2, 'post_title' => 'Test Product 2'],
                (object)['ID' => 3, 'post_title' => 'Test Product 3']
            ];
        }
        
        public function have_posts() {
            return $this->current_post < count($this->posts) - 1;
        }
        
        public function the_post() {
            $this->current_post++;
            global $post;
            $post = $this->posts[$this->current_post];
        }
    }
}

/**
 * Mock WP_Query_Large class for testing
 */
if (!class_exists('WP_Query_Large')) {
    class WP_Query_Large extends WP_Query {
        public $found_posts = 1000;
        public $max_num_pages = 10;
        
        public function __construct($args = []) {
            // Simulate large dataset
            $this->posts = array_fill(0, 100, (object)['ID' => 1, 'post_title' => 'Test Product']);
        }
    }
}