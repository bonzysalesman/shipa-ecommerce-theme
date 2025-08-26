<?php
/**
 * Search Enhancement Class
 *
 * Provides enhanced search functionality with AJAX, autocomplete, filters, and sorting
 *
 * @package GlaussChild\Search
 * @since 1.0.0
 */

namespace GlaussChild\Search;

use WP_Query;

/**
 * Class SearchEnhancement
 *
 * Implements enhanced search functionality for WooCommerce products
 */
class SearchEnhancement implements SearchInterface {
    
    /**
     * Singleton instance
     *
     * @var SearchEnhancement
     */
    private static $instance = null;
    
    /**
     * Search cache
     *
     * @var array
     */
    private $search_cache = [];
    
    /**
     * Available sort options
     *
     * @var array
     */
    private $sort_options = [
        'relevance' => 'Relevance',
        'date' => 'Date',
        'price_low' => 'Price: Low to High',
        'price_high' => 'Price: High to Low',
        'name' => 'Name',
        'popularity' => 'Popularity'
    ];
    
    /**
     * Get singleton instance
     *
     * @return SearchEnhancement
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        // Don't initialize hooks in constructor to allow manual initialization
    }
    
    /**
     * Initialize the search enhancement
     */
    public function init() {
        $this->initHooks();
    }
    
    /**
     * Initialize WordPress hooks
     */
    private function initHooks() {
        // AJAX hooks for search
        add_action('wp_ajax_enhanced_search', [$this, 'handleAjaxSearch']);
        add_action('wp_ajax_nopriv_enhanced_search', [$this, 'handleAjaxSearch']);
        
        // AJAX hooks for autocomplete
        add_action('wp_ajax_search_autocomplete', [$this, 'handleAutocomplete']);
        add_action('wp_ajax_nopriv_search_autocomplete', [$this, 'handleAutocomplete']);
        
        // Enqueue scripts and styles
        add_action('wp_enqueue_scripts', [$this, 'enqueueAssets']);
        
        // Modify main search query
        add_action('pre_get_posts', [$this, 'modifySearchQuery']);
        
        // Add search form shortcode
        add_shortcode('enhanced_search_form', [$this, 'renderSearchForm']);
    }
    
    /**
     * Perform enhanced search
     *
     * @param string $query Search query
     * @param array $args Search arguments
     * @return array Search results
     */
    public function search($query, $args = []) {
        // Cache key for this search
        $cache_key = md5($query . serialize($args));
        
        // Check cache first
        if (isset($this->search_cache[$cache_key])) {
            return $this->search_cache[$cache_key];
        }
        
        $defaults = [
            'post_type' => 'product',
            'posts_per_page' => 12,
            'post_status' => 'publish',
            'meta_query' => [],
            'tax_query' => [],
            'orderby' => 'relevance',
            'order' => 'DESC'
        ];
        
        $args = wp_parse_args($args, $defaults);
        
        // Enhanced search query
        $search_args = [
            'post_type' => $args['post_type'],
            'posts_per_page' => $args['posts_per_page'],
            'post_status' => $args['post_status'],
            's' => $query,
            'meta_query' => $this->buildMetaQuery($args),
            'tax_query' => $this->buildTaxQuery($args),
        ];
        
        // Add custom search fields
        add_filter('posts_search', [$this, 'enhanceSearchQuery'], 10, 2);
        
        $wp_query = new WP_Query($search_args);
        
        // Remove filter after use
        remove_filter('posts_search', [$this, 'enhanceSearchQuery']);
        
        $results = [
            'products' => [],
            'total' => $wp_query->found_posts,
            'max_pages' => $wp_query->max_num_pages
        ];
        
        if ($wp_query->have_posts()) {
            while ($wp_query->have_posts()) {
                $wp_query->the_post();
                $product = wc_get_product(get_the_ID());
                
                if ($product) {
                    $results['products'][] = $this->formatProductResult($product);
                }
            }
            wp_reset_postdata();
        }
        
        // Apply sorting if specified
        if (isset($args['orderby']) && $args['orderby'] !== 'relevance') {
            $results['products'] = $this->sortResults($results['products'], $args['orderby'], $args['order']);
        }
        
        // Cache results
        $this->search_cache[$cache_key] = $results;
        
        return $results;
    }
    
    /**
     * Get search suggestions for autocomplete
     *
     * @param string $query Partial search query
     * @param int $limit Maximum suggestions
     * @return array Suggestions
     */
    public function getSuggestions($query, $limit = 10) {
        if (strlen($query) < 2) {
            return [];
        }
        
        $suggestions = [];
        
        // Product name suggestions
        $products = new WP_Query([
            'post_type' => 'product',
            'posts_per_page' => $limit,
            's' => $query,
            'post_status' => 'publish'
        ]);
        
        if ($products->have_posts()) {
            while ($products->have_posts()) {
                $products->the_post();
                $suggestions[] = [
                    'type' => 'product',
                    'title' => get_the_title(),
                    'url' => get_permalink(),
                    'image' => get_the_post_thumbnail_url(get_the_ID(), 'thumbnail')
                ];
            }
            wp_reset_postdata();
        }
        
        // Category suggestions
        $categories = get_terms([
            'taxonomy' => 'product_cat',
            'name__like' => $query,
            'number' => 5,
            'hide_empty' => true
        ]);
        
        foreach ($categories as $category) {
            $suggestions[] = [
                'type' => 'category',
                'title' => $category->name,
                'url' => get_term_link($category),
                'count' => $category->count
            ];
        }
        
        return array_slice($suggestions, 0, $limit);
    }    
    
/**
     * Apply search filters
     *
     * @param array $filters Filters to apply
     * @param array $results Current results
     * @return array Filtered results
     */
    public function applyFilters($filters, $results) {
        if (empty($filters) || empty($results['products'])) {
            return $results;
        }
        
        $filtered_products = $results['products'];
        
        // Price range filter
        if (isset($filters['price_min']) || isset($filters['price_max'])) {
            $filtered_products = array_filter($filtered_products, function($product) use ($filters) {
                $price = floatval($product['price']);
                
                if (isset($filters['price_min']) && $price < floatval($filters['price_min'])) {
                    return false;
                }
                
                if (isset($filters['price_max']) && $price > floatval($filters['price_max'])) {
                    return false;
                }
                
                return true;
            });
        }
        
        // Category filter
        if (isset($filters['categories']) && !empty($filters['categories'])) {
            $filtered_products = array_filter($filtered_products, function($product) use ($filters) {
                return !empty(array_intersect($product['categories'], $filters['categories']));
            });
        }
        
        // In stock filter
        if (isset($filters['in_stock']) && $filters['in_stock']) {
            $filtered_products = array_filter($filtered_products, function($product) {
                return $product['in_stock'];
            });
        }
        
        // On sale filter
        if (isset($filters['on_sale']) && $filters['on_sale']) {
            $filtered_products = array_filter($filtered_products, function($product) {
                return $product['on_sale'];
            });
        }
        
        $results['products'] = array_values($filtered_products);
        $results['total'] = count($filtered_products);
        
        return $results;
    }
    
    /**
     * Sort search results
     *
     * @param array $results Results to sort
     * @param string $sort_by Sort criteria
     * @param string $order Sort order
     * @return array Sorted results
     */
    public function sortResults($results, $sort_by = 'relevance', $order = 'DESC') {
        if (empty($results)) {
            return $results;
        }
        
        usort($results, function($a, $b) use ($sort_by, $order) {
            $comparison = 0;
            
            switch ($sort_by) {
                case 'price_low':
                    $comparison = floatval($a['price']) <=> floatval($b['price']);
                    break;
                case 'price_high':
                    $comparison = floatval($b['price']) <=> floatval($a['price']);
                    break;
                case 'name':
                    $comparison = strcasecmp($a['title'], $b['title']);
                    break;
                case 'date':
                    $comparison = strtotime($b['date']) <=> strtotime($a['date']);
                    break;
                case 'popularity':
                    $comparison = intval($b['total_sales']) <=> intval($a['total_sales']);
                    break;
                case 'relevance':
                default:
                    $comparison = floatval($b['relevance_score']) <=> floatval($a['relevance_score']);
                    break;
            }
            
            return $order === 'ASC' ? $comparison : -$comparison;
        });
        
        return $results;
    }
    
    /**
     * Get available search filters
     *
     * @return array Available filters
     */
    public function getAvailableFilters() {
        return [
            'categories' => $this->getProductCategories(),
            'price_ranges' => $this->getPriceRanges(),
            'attributes' => $this->getProductAttributes(),
            'stock_status' => [
                'in_stock' => __('In Stock', 'glauss-child'),
                'on_sale' => __('On Sale', 'glauss-child')
            ]
        ];
    }
    
    /**
     * Handle AJAX search request
     */
    public function handleAjaxSearch() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'enhanced_search_nonce')) {
            wp_die('Security check failed');
        }
        
        $query = sanitize_text_field($_POST['query'] ?? '');
        $filters = $this->sanitizeFilters($_POST['filters'] ?? []);
        $page = intval($_POST['page'] ?? 1);
        $per_page = intval($_POST['per_page'] ?? 12);
        
        $args = [
            'posts_per_page' => $per_page,
            'paged' => $page
        ];
        
        // Merge filters into args
        $args = array_merge($args, $filters);
        
        $results = $this->search($query, $args);
        
        // Apply client-side filters
        if (!empty($filters)) {
            $results = $this->applyFilters($filters, $results);
        }
        
        wp_send_json_success($results);
    }
    
    /**
     * Handle autocomplete AJAX request
     */
    public function handleAutocomplete() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'search_autocomplete_nonce')) {
            wp_die('Security check failed');
        }
        
        $query = sanitize_text_field($_POST['query'] ?? '');
        $limit = intval($_POST['limit'] ?? 10);
        
        $suggestions = $this->getSuggestions($query, $limit);
        
        wp_send_json_success($suggestions);
    }
    
    /**
     * Enqueue search assets
     */
    public function enqueueAssets() {
        if (is_shop() || is_product_category() || is_search() || is_front_page()) {
            wp_enqueue_script(
                'enhanced-search',
                get_stylesheet_directory_uri() . '/assets/js/enhanced-search.js',
                ['jquery'],
                '1.0.0',
                true
            );
            
            wp_enqueue_style(
                'enhanced-search',
                get_stylesheet_directory_uri() . '/assets/css/enhanced-search.css',
                [],
                '1.0.0'
            );
            
            // Localize script
            wp_localize_script('enhanced-search', 'enhancedSearch', [
                'ajaxUrl' => admin_url('admin-ajax.php'),
                'searchNonce' => wp_create_nonce('enhanced_search_nonce'),
                'autocompleteNonce' => wp_create_nonce('search_autocomplete_nonce'),
                'strings' => [
                    'searching' => __('Searching...', 'glauss-child'),
                    'noResults' => __('No products found.', 'glauss-child'),
                    'loadMore' => __('Load More', 'glauss-child')
                ]
            ]);
        }
    }
    
    /**
     * Modify main search query for better results
     *
     * @param WP_Query $query
     */
    public function modifySearchQuery($query) {
        if (!is_admin() && $query->is_main_query() && $query->is_search()) {
            // Only search products on shop pages
            if (is_shop() || is_product_category()) {
                $query->set('post_type', 'product');
            }
            
            // Improve search relevance
            $query->set('orderby', 'relevance');
            $query->set('order', 'DESC');
        }
    }
    
    /**
     * Enhance search query to include custom fields
     *
     * @param string $search
     * @param WP_Query $wp_query
     * @return string
     */
    public function enhanceSearchQuery($search, $wp_query) {
        global $wpdb;
        
        if (empty($search) || !$wp_query->is_search()) {
            return $search;
        }
        
        $search_term = $wp_query->query_vars['s'];
        
        if (empty($search_term)) {
            return $search;
        }
        
        // Search in product meta fields
        $search .= " OR (
            {$wpdb->posts}.ID IN (
                SELECT post_id FROM {$wpdb->postmeta} 
                WHERE meta_value LIKE '%{$search_term}%'
                AND meta_key IN ('_sku', '_product_attributes')
            )
        )";
        
        return $search;
    }
    
    /**
     * Format product result for API response
     *
     * @param \WC_Product $product
     * @return array
     */
    private function formatProductResult($product) {
        return [
            'id' => $product->get_id(),
            'title' => $product->get_name(),
            'url' => $product->get_permalink(),
            'price' => $product->get_price(),
            'regular_price' => $product->get_regular_price(),
            'sale_price' => $product->get_sale_price(),
            'on_sale' => $product->is_on_sale(),
            'in_stock' => $product->is_in_stock(),
            'image' => wp_get_attachment_image_url($product->get_image_id(), 'medium'),
            'categories' => wp_get_post_terms($product->get_id(), 'product_cat', ['fields' => 'names']),
            'short_description' => $product->get_short_description(),
            'date' => get_the_date('c', $product->get_id()),
            'total_sales' => $product->get_total_sales(),
            'relevance_score' => $this->calculateRelevanceScore($product)
        ];
    }
    
    /**
     * Calculate relevance score for search results
     *
     * @param \WC_Product $product
     * @return float
     */
    private function calculateRelevanceScore($product) {
        $score = 0;
        $search_term = get_search_query();
        
        if (empty($search_term)) {
            return $score;
        }
        
        $search_term = strtolower($search_term);
        
        // Title match (highest weight)
        if (stripos($product->get_name(), $search_term) !== false) {
            $score += 10;
            // Exact match gets bonus
            if (strtolower($product->get_name()) === $search_term) {
                $score += 5;
            }
        }
        
        // SKU match
        if (stripos($product->get_sku(), $search_term) !== false) {
            $score += 8;
        }
        
        // Category match
        $categories = wp_get_post_terms($product->get_id(), 'product_cat', ['fields' => 'names']);
        foreach ($categories as $category) {
            if (stripos($category, $search_term) !== false) {
                $score += 5;
            }
        }
        
        // Description match
        if (stripos($product->get_short_description(), $search_term) !== false) {
            $score += 3;
        }
        
        // Popularity bonus
        $score += min($product->get_total_sales() / 10, 5);
        
        return $score;
    }
    
    /**
     * Build meta query for search
     *
     * @param array $args
     * @return array
     */
    private function buildMetaQuery($args) {
        $meta_query = ['relation' => 'AND'];
        
        // Price range
        if (isset($args['price_min']) || isset($args['price_max'])) {
            $price_query = ['key' => '_price', 'type' => 'NUMERIC'];
            
            if (isset($args['price_min']) && isset($args['price_max'])) {
                $price_query['value'] = [floatval($args['price_min']), floatval($args['price_max'])];
                $price_query['compare'] = 'BETWEEN';
            } elseif (isset($args['price_min'])) {
                $price_query['value'] = floatval($args['price_min']);
                $price_query['compare'] = '>=';
            } else {
                $price_query['value'] = floatval($args['price_max']);
                $price_query['compare'] = '<=';
            }
            
            $meta_query[] = $price_query;
        }
        
        // Stock status
        if (isset($args['in_stock']) && $args['in_stock']) {
            $meta_query[] = [
                'key' => '_stock_status',
                'value' => 'instock',
                'compare' => '='
            ];
        }
        
        return $meta_query;
    }
    
    /**
     * Build taxonomy query for search
     *
     * @param array $args
     * @return array
     */
    private function buildTaxQuery($args) {
        $tax_query = ['relation' => 'AND'];
        
        // Categories
        if (isset($args['categories']) && !empty($args['categories'])) {
            $tax_query[] = [
                'taxonomy' => 'product_cat',
                'field' => 'slug',
                'terms' => $args['categories'],
                'operator' => 'IN'
            ];
        }
        
        return $tax_query;
    }
    
    /**
     * Get product categories for filters
     *
     * @return array
     */
    private function getProductCategories() {
        $categories = get_terms([
            'taxonomy' => 'product_cat',
            'hide_empty' => true,
            'orderby' => 'count',
            'order' => 'DESC'
        ]);
        
        $result = [];
        foreach ($categories as $category) {
            $result[] = [
                'slug' => $category->slug,
                'name' => $category->name,
                'count' => $category->count
            ];
        }
        
        return $result;
    }
    
    /**
     * Get price ranges for filters
     *
     * @return array
     */
    private function getPriceRanges() {
        return [
            ['min' => 0, 'max' => 25, 'label' => '$0 - $25'],
            ['min' => 25, 'max' => 50, 'label' => '$25 - $50'],
            ['min' => 50, 'max' => 100, 'label' => '$50 - $100'],
            ['min' => 100, 'max' => 200, 'label' => '$100 - $200'],
            ['min' => 200, 'max' => null, 'label' => '$200+']
        ];
    }
    
    /**
     * Get product attributes for filters
     *
     * @return array
     */
    private function getProductAttributes() {
        $attributes = wc_get_attribute_taxonomies();
        $result = [];
        
        foreach ($attributes as $attribute) {
            $terms = get_terms([
                'taxonomy' => 'pa_' . $attribute->attribute_name,
                'hide_empty' => true
            ]);
            
            if (!empty($terms)) {
                $result[$attribute->attribute_name] = [
                    'label' => $attribute->attribute_label,
                    'terms' => array_map(function($term) {
                        return [
                            'slug' => $term->slug,
                            'name' => $term->name,
                            'count' => $term->count
                        ];
                    }, $terms)
                ];
            }
        }
        
        return $result;
    }
    
    /**
     * Sanitize search filters
     *
     * @param array $filters
     * @return array
     */
    private function sanitizeFilters($filters) {
        $sanitized = [];
        
        if (isset($filters['price_min'])) {
            $sanitized['price_min'] = floatval($filters['price_min']);
        }
        
        if (isset($filters['price_max'])) {
            $sanitized['price_max'] = floatval($filters['price_max']);
        }
        
        if (isset($filters['categories'])) {
            $sanitized['categories'] = array_map('sanitize_text_field', (array)$filters['categories']);
        }
        
        if (isset($filters['in_stock'])) {
            $sanitized['in_stock'] = (bool)$filters['in_stock'];
        }
        
        if (isset($filters['on_sale'])) {
            $sanitized['on_sale'] = (bool)$filters['on_sale'];
        }
        
        return $sanitized;
    }
    
    /**
     * Render enhanced search form
     *
     * @param array $atts Shortcode attributes
     * @return string
     */
    public function renderSearchForm($atts = []) {
        $atts = shortcode_atts([
            'placeholder' => __('Search products...', 'glauss-child'),
            'show_filters' => true,
            'show_sorting' => true
        ], $atts);
        
        ob_start();
        include get_stylesheet_directory() . '/templates/enhanced-search-form.php';
        return ob_get_clean();
    }
}