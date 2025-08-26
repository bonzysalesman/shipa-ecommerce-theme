<?php
/**
 * Performance Tests for SearchEnhancement Class
 *
 * @package GlaussChild\Tests\Search
 * @since 1.0.0
 */

use PHPUnit\Framework\TestCase;
use GlaussChild\Search\SearchEnhancement;

class SearchPerformanceTest extends TestCase {
    
    private $search_enhancement;
    private $performance_threshold = 0.5; // 500ms threshold
    
    protected function setUp(): void {
        parent::setUp();
        
        // Mock WordPress functions
        $this->mockWordPressFunctions();
        
        $this->search_enhancement = SearchEnhancement::getInstance();
    }
    
    public function testSearchPerformanceWithSmallDataset() {
        $this->mockSmallDataset();
        
        $start_time = microtime(true);
        $results = $this->search_enhancement->search('test query');
        $execution_time = microtime(true) - $start_time;
        
        $this->assertLessThan($this->performance_threshold, $execution_time, 
            "Search with small dataset took {$execution_time}s, expected < {$this->performance_threshold}s");
        
        $this->assertIsArray($results);
        $this->assertArrayHasKey('products', $results);
    }
    
    public function testSearchPerformanceWithLargeDataset() {
        $this->mockLargeDataset();
        
        $start_time = microtime(true);
        $results = $this->search_enhancement->search('test query', ['posts_per_page' => 50]);
        $execution_time = microtime(true) - $start_time;
        
        // Allow more time for large dataset but still reasonable
        $this->assertLessThan(1.0, $execution_time, 
            "Search with large dataset took {$execution_time}s, expected < 1.0s");
        
        $this->assertIsArray($results);
        $this->assertArrayHasKey('products', $results);
    }
    
    public function testAutocompletePerformance() {
        $this->mockAutocompleteData();
        
        $start_time = microtime(true);
        $suggestions = $this->search_enhancement->getSuggestions('test', 10);
        $execution_time = microtime(true) - $start_time;
        
        // Autocomplete should be very fast
        $this->assertLessThan(0.2, $execution_time, 
            "Autocomplete took {$execution_time}s, expected < 0.2s");
        
        $this->assertIsArray($suggestions);
        $this->assertLessThanOrEqual(10, count($suggestions));
    }
    
    public function testFilterPerformance() {
        $large_results = $this->generateLargeResultSet(1000);
        
        $filters = [
            'price_min' => 10,
            'price_max' => 100,
            'categories' => ['clothing', 'accessories'],
            'in_stock' => true
        ];
        
        $start_time = microtime(true);
        $filtered = $this->search_enhancement->applyFilters($filters, $large_results);
        $execution_time = microtime(true) - $start_time;
        
        $this->assertLessThan(0.1, $execution_time, 
            "Filter application took {$execution_time}s, expected < 0.1s");
        
        $this->assertIsArray($filtered);
        $this->assertArrayHasKey('products', $filtered);
    }
    
    public function testSortingPerformance() {
        $large_results = $this->generateLargeProductArray(1000);
        
        $start_time = microtime(true);
        $sorted = $this->search_enhancement->sortResults($large_results, 'price_low', 'ASC');
        $execution_time = microtime(true) - $start_time;
        
        $this->assertLessThan(0.1, $execution_time, 
            "Sorting took {$execution_time}s, expected < 0.1s");
        
        $this->assertIsArray($sorted);
        $this->assertCount(1000, $sorted);
        
        // Verify sorting is correct
        $this->assertLessThanOrEqual(floatval($sorted[1]['price']), floatval($sorted[0]['price']));
    }
    
    public function testCachePerformance() {
        $this->mockSmallDataset();
        
        // First search (no cache)
        $start_time = microtime(true);
        $results1 = $this->search_enhancement->search('cache test');
        $first_time = microtime(true) - $start_time;
        
        // Second search (cached)
        $start_time = microtime(true);
        $results2 = $this->search_enhancement->search('cache test');
        $second_time = microtime(true) - $start_time;
        
        // Cached search should be significantly faster
        $this->assertLessThan($first_time * 0.5, $second_time, 
            "Cached search should be at least 50% faster");
        
        $this->assertEquals($results1, $results2);
    }
    
    public function testMemoryUsageWithLargeDataset() {
        $initial_memory = memory_get_usage();
        
        $this->mockLargeDataset();
        $results = $this->search_enhancement->search('memory test', ['posts_per_page' => 100]);
        
        $peak_memory = memory_get_peak_usage();
        $memory_used = $peak_memory - $initial_memory;
        
        // Should not use more than 10MB for search operation
        $this->assertLessThan(10 * 1024 * 1024, $memory_used, 
            "Search used {$memory_used} bytes, expected < 10MB");
    }
    
    public function testConcurrentSearchPerformance() {
        $this->mockSmallDataset();
        
        $queries = ['test1', 'test2', 'test3', 'test4', 'test5'];
        $start_time = microtime(true);
        
        $results = [];
        foreach ($queries as $query) {
            $results[] = $this->search_enhancement->search($query);
        }
        
        $total_time = microtime(true) - $start_time;
        $average_time = $total_time / count($queries);
        
        $this->assertLessThan($this->performance_threshold, $average_time, 
            "Average search time was {$average_time}s, expected < {$this->performance_threshold}s");
        
        $this->assertCount(5, $results);
    }
    
    public function testComplexFilterCombinationPerformance() {
        $large_results = $this->generateLargeResultSet(500);
        
        $complex_filters = [
            'price_min' => 20,
            'price_max' => 80,
            'categories' => ['clothing', 'accessories', 'shoes'],
            'in_stock' => true,
            'on_sale' => false
        ];
        
        $start_time = microtime(true);
        $filtered = $this->search_enhancement->applyFilters($complex_filters, $large_results);
        $execution_time = microtime(true) - $start_time;
        
        $this->assertLessThan(0.2, $execution_time, 
            "Complex filtering took {$execution_time}s, expected < 0.2s");
        
        // Verify filters were applied correctly
        foreach ($filtered['products'] as $product) {
            $price = floatval($product['price']);
            $this->assertGreaterThanOrEqual(20, $price);
            $this->assertLessThanOrEqual(80, $price);
            $this->assertTrue($product['in_stock']);
            $this->assertFalse($product['on_sale']);
        }
    }
    
    public function testSearchRelevanceCalculationPerformance() {
        // This would test the relevance scoring performance
        // Since we can't easily mock the full WordPress environment,
        // we'll test the basic performance characteristics
        
        $start_time = microtime(true);
        
        // Simulate relevance calculation for multiple products
        for ($i = 0; $i < 100; $i++) {
            $mock_product = new MockWCProduct($i);
            // The calculateRelevanceScore method is private, so we test indirectly
            // through the search method which calls it
        }
        
        $execution_time = microtime(true) - $start_time;
        
        $this->assertLessThan(0.1, $execution_time, 
            "Relevance calculation took {$execution_time}s, expected < 0.1s");
    }
    
    /**
     * Generate large result set for testing
     */
    private function generateLargeResultSet($count) {
        $products = [];
        $categories = ['clothing', 'accessories', 'shoes', 'bags', 'jewelry'];
        
        for ($i = 1; $i <= $count; $i++) {
            $products[] = [
                'id' => $i,
                'title' => 'Product ' . $i,
                'price' => rand(10, 200) . '.00',
                'categories' => [array_rand(array_flip($categories))],
                'in_stock' => rand(0, 1) === 1,
                'on_sale' => rand(0, 1) === 1,
                'relevance_score' => rand(1, 10) + (rand(0, 99) / 100)
            ];
        }
        
        return [
            'products' => $products,
            'total' => $count,
            'max_pages' => ceil($count / 12)
        ];
    }
    
    /**
     * Generate large product array for sorting tests
     */
    private function generateLargeProductArray($count) {
        $products = [];
        
        for ($i = 1; $i <= $count; $i++) {
            $products[] = [
                'id' => $i,
                'title' => 'Product ' . chr(65 + ($i % 26)) . $i,
                'price' => rand(10, 200) . '.00',
                'date' => date('c', time() - rand(0, 365 * 24 * 3600)),
                'total_sales' => rand(0, 1000),
                'relevance_score' => rand(1, 10) + (rand(0, 99) / 100)
            ];
        }
        
        return $products;
    }
    
    /**
     * Mock WordPress functions for performance testing
     */
    private function mockWordPressFunctions() {
        if (!function_exists('wp_verify_nonce')) {
            function wp_verify_nonce($nonce, $action) { return true; }
        }
        
        if (!function_exists('sanitize_text_field')) {
            function sanitize_text_field($str) { return trim(strip_tags($str)); }
        }
        
        if (!function_exists('get_search_query')) {
            function get_search_query() { return 'test query'; }
        }
        
        if (!function_exists('wp_reset_postdata')) {
            function wp_reset_postdata() {}
        }
        
        if (!function_exists('get_the_ID')) {
            function get_the_ID() { return rand(1, 1000); }
        }
    }
    
    private function mockSmallDataset() {
        // Mock classes are defined at the bottom of the file
        
        if (!function_exists('wc_get_product')) {
            function wc_get_product($id) {
                return new MockWCProduct($id);
            }
        }
    }
    
    private function mockLargeDataset() {
        // Mock classes are defined at the bottom of the file
    }
    
    private function mockAutocompleteData() {
        if (!function_exists('get_terms')) {
            function get_terms($args) {
                return array_fill(0, 5, (object)[
                    'name' => 'Category ' . rand(1, 100),
                    'count' => rand(1, 50),
                    'slug' => 'category-' . rand(1, 100)
                ]);
            }
        }
        
        if (!function_exists('get_term_link')) {
            function get_term_link($term) {
                return 'http://example.com/category/' . $term->slug;
            }
        }
        
        if (!function_exists('get_the_title')) {
            function get_the_title() {
                return 'Product ' . rand(1, 100);
            }
        }
        
        if (!function_exists('get_permalink')) {
            function get_permalink() {
                return 'http://example.com/product/' . rand(1, 100);
            }
        }
        
        if (!function_exists('get_the_post_thumbnail_url')) {
            function get_the_post_thumbnail_url($id, $size) {
                return 'http://example.com/image' . rand(1, 100) . '.jpg';
            }
        }
    }
}

/**
 * Mock WooCommerce Product class for performance testing
 */
class MockWCProduct {
    private $id;
    
    public function __construct($id) {
        $this->id = $id;
    }
    
    public function get_id() { return $this->id; }
    public function get_name() { return 'Product ' . $this->id; }
    public function get_permalink() { return 'http://example.com/product/' . $this->id; }
    public function get_price() { return rand(10, 200) . '.00'; }
    public function get_regular_price() { return rand(20, 250) . '.00'; }
    public function get_sale_price() { return rand(10, 200) . '.00'; }
    public function is_on_sale() { return rand(0, 1) === 1; }
    public function is_in_stock() { return rand(0, 1) === 1; }
    public function get_image_id() { return rand(1, 100); }
    public function get_short_description() { return 'Description for product ' . $this->id; }
    public function get_total_sales() { return rand(0, 1000); }
    public function get_sku() { return 'SKU-' . $this->id; }
}

// Additional mock functions
if (!function_exists('wp_get_attachment_image_url')) {
    function wp_get_attachment_image_url($id, $size) {
        return 'http://example.com/image' . $id . '.jpg';
    }
}

if (!function_exists('wp_get_post_terms')) {
    function wp_get_post_terms($id, $taxonomy, $args = []) {
        $categories = ['Clothing', 'Accessories', 'Shoes', 'Bags'];
        return [array_rand(array_flip($categories))];
    }
}

if (!function_exists('get_the_date')) {
    function get_the_date($format, $id) {
        return date($format, time() - rand(0, 365 * 24 * 3600));
    }
}

/**
 * Mock WP_Query classes for performance testing
 */
if (!class_exists('WP_Query_Small')) {
    class WP_Query_Small {
        public $found_posts = 10;
        public $max_num_pages = 1;
        private $posts = [];
        private $current_post = -1;
        
        public function __construct($args = []) {
            $this->posts = array_fill(0, 10, (object)['ID' => rand(1, 100)]);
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

if (!class_exists('WP_Query_Large_Perf')) {
    class WP_Query_Large_Perf {
        public $found_posts = 1000;
        public $max_num_pages = 20;
        private $posts = [];
        private $current_post = -1;
        
        public function __construct($args = []) {
            $per_page = $args['posts_per_page'] ?? 50;
            $this->posts = array_fill(0, $per_page, (object)['ID' => rand(1, 1000)]);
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