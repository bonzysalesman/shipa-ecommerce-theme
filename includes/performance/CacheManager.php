<?php

namespace GlaussChild\Performance;

/**
 * CacheManager Class
 * 
 * Handles multi-layer caching strategy, object caching, database optimization,
 * and performance monitoring for the WordPress/WooCommerce site
 * 
 * @package GlaussChild\Performance
 * @since 1.0.0
 */
class CacheManager implements PerformanceInterface {
    
    /**
     * Singleton instance
     * 
     * @var CacheManager|null
     */
    private static $instance = null;
    
    /**
     * Cache groups for different types of data
     * 
     * @var array
     */
    private $cache_groups = array(
        'database' => 'glauss_db_cache',
        'objects' => 'glauss_obj_cache',
        'pages' => 'glauss_page_cache',
        'fragments' => 'glauss_fragment_cache'
    );
    
    /**
     * Default cache expiration times (in seconds)
     * 
     * @var array
     */
    private $default_expiry = array(
        'database' => 3600,      // 1 hour
        'objects' => 1800,       // 30 minutes
        'pages' => 7200,         // 2 hours
        'fragments' => 900       // 15 minutes
    );
    
    /**
     * Performance metrics storage
     * 
     * @var array
     */
    private $performance_metrics = array();
    
    /**
     * Database query cache
     * 
     * @var array
     */
    private $query_cache = array();
    
    /**
     * Get singleton instance
     * 
     * @return CacheManager
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Private constructor to prevent direct instantiation
     */
    private function __construct() {
        $this->initializePerformanceTracking();
    }
    
    /**
     * Initialize the cache manager
     */
    public function init() {
        // Hook into WordPress caching system
        add_action('init', array($this, 'setupObjectCaching'));
        add_action('wp_loaded', array($this, 'setupPageCaching'));
        
        // Database optimization hooks
        add_action('pre_get_posts', array($this, 'optimizeMainQuery'));
        add_filter('posts_clauses', array($this, 'optimizePostsClauses'), 10, 2);
        
        // WooCommerce specific optimizations
        add_action('woocommerce_init', array($this, 'setupWooCommerceCaching'));
        add_filter('woocommerce_get_query_vars', array($this, 'cacheWooCommerceQueryVars'));
        
        // Browser caching headers
        add_action('send_headers', array($this, 'setBrowserCacheHeaders'));
        
        // Performance monitoring
        add_action('wp_footer', array($this, 'trackPagePerformance'));
        add_action('shutdown', array($this, 'logPerformanceMetrics'));
        
        // Admin hooks
        add_action('admin_init', array($this, 'registerSettings'));
        add_action('admin_menu', array($this, 'addAdminMenu'));
        add_action('wp_ajax_clear_all_cache', array($this, 'clearAllCache'));
        add_action('wp_ajax_get_performance_report', array($this, 'getPerformanceReport'));
    }
    
    /**
     * Initialize performance tracking
     */
    private function initializePerformanceTracking() {
        $this->performance_metrics['start_time'] = microtime(true);
        $this->performance_metrics['start_memory'] = memory_get_usage();
        $this->performance_metrics['queries_count'] = 0;
        $this->performance_metrics['cache_hits'] = 0;
        $this->performance_metrics['cache_misses'] = 0;
    }
    
    /**
     * Setup object caching for WordPress objects
     */
    public function setupObjectCaching() {
        // Cache WordPress options
        add_filter('pre_option_', array($this, 'cacheOption'), 10, 2);
        add_action('updated_option', array($this, 'invalidateoptioncache'), 10, 3);
        
        // Cache user metadata
        add_filter('get_user_metadata', array($this, 'cacheUserMeta'), 10, 4);
        add_action('updated_user_meta', array($this, 'invalidateUserMetaCache'), 10, 4);
        
        // Cache post metadata
        add_filter('get_post_metadata', array($this, 'cachePostMeta'), 10, 4);
        add_action('updated_post_meta', array($this, 'invalidatePostMetaCache'), 10, 4);
    }

    /**
     * Option cache pre-filter. Note: WordPress fires dynamic hooks per option name
     * (pre_option_{$option}). Since we cannot attach dynamically here without
     * the specific option, this is effectively a no-op placeholder to satisfy
     * the registered callback and avoid fatals.
     *
     * @param mixed  $pre_option Value to return instead of the option (short-circuit).
     * @param string $option     Option name.
     * @return mixed
     */
    public function cacheOption($pre_option, $option) {
        // Do not alter core option retrieval by default; just pass through
        return $pre_option;
    }

    /**
     * Invalidate option-related caches when an option is updated.
     *
     * @param string $option     Option name.
     * @param mixed  $old_value  Old value.
     * @param mixed  $value      New value.
     * @return void
     */
    public function invalidateoptioncache($option, $old_value, $value) {
        // Best-effort invalidation: remove any namespaced cache keys we might be using
        // Keep it conservative to avoid unintended side-effects
        $keys = array(
            'option_' . $option,
            'option_' . md5($option)
        );
        foreach ($keys as $key) {
            wp_cache_delete($key, $this->cache_groups['objects']);
        }
    }

    /**
     * User meta cache filter (pass-through by default).
     *
     * @param mixed  $value    The value to return (short-circuits get_metadata()).
     * @param int    $user_id  User ID.
     * @param string $meta_key Meta key.
     * @param bool   $single   Whether to return only the first value of the specified $meta_key.
     * @return mixed
     */
    public function cacheUserMeta($value, $user_id, $meta_key, $single) {
        return $value; // No-op by default
    }

    /**
     * Invalidate user meta cache after updates.
     *
     * @param int    $meta_id   Meta ID.
     * @param int    $user_id   User ID.
     * @param string $meta_key  Meta key.
     * @param mixed  $meta_value Meta value.
     * @return void
     */
    public function invalidateUserMetaCache($meta_id, $user_id, $meta_key, $meta_value) {
        $key = 'user_meta_' . $user_id . '_' . $meta_key;
        wp_cache_delete($key, $this->cache_groups['objects']);
    }

    /**
     * Post meta cache filter (pass-through by default).
     *
     * @param mixed  $value     The value to return (short-circuits get_metadata()).
     * @param int    $post_id   Post ID.
     * @param string $meta_key  Meta key.
     * @param bool   $single    Whether to return only the first value of the specified $meta_key.
     * @return mixed
     */
    public function cachePostMeta($value, $post_id, $meta_key, $single) {
        return $value; // No-op by default
    }

    /**
     * Invalidate post meta cache after updates.
     *
     * @param int    $meta_id   Meta ID.
     * @param int    $post_id   Post ID.
     * @param string $meta_key  Meta key.
     * @param mixed  $meta_value Meta value.
     * @return void
     */
    public function invalidatePostMetaCache($meta_id, $post_id, $meta_key, $meta_value) {
        $key = 'post_meta_' . $post_id . '_' . $meta_key;
        wp_cache_delete($key, $this->cache_groups['objects']);
    }
    
    /**
     * Setup page caching for full page output
     */
    public function setupPageCaching() {
        if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
            return;
        }
        
        // Start output buffering for page caching
        if (!headers_sent()) {
            ob_start(array($this, 'processPageCache'));
        }
    }
    
    /**
     * Setup WooCommerce specific caching
     */
    public function setupWooCommerceCaching() {
        // Cache product queries
        add_filter('woocommerce_product_query', array($this, 'cacheProductQuery'), 10, 2);
        
        // Cache cart fragments
        add_filter('woocommerce_add_to_cart_fragments', array($this, 'cacheCartFragments'));
        
        // Cache product data
        add_filter('woocommerce_product_get_', array($this, 'cacheProductData'), 10, 2);
        
        // Optimize WooCommerce database queries
        $this->optimizeWooCommerceQueries();
    }
    
    /**
     * Optimize main WordPress query
     * 
     * @param WP_Query $query The WP_Query instance
     */
    public function optimizeMainQuery($query) {
        if (!$query->is_main_query() || is_admin()) {
            return;
        }
        
        // Cache query results
        $cache_key = $this->generateQueryCacheKey($query);
        $cached_posts = $this->getCache($cache_key, 'database');
        
        if ($cached_posts !== false) {
            $query->posts = $cached_posts;
            $query->post_count = count($cached_posts);
            $this->performance_metrics['cache_hits']++;
            return;
        }
        
        $this->performance_metrics['cache_misses']++;
    }
    
    /**
     * Optimize posts clauses for better performance
     * 
     * @param array $clauses Query clauses
     * @param WP_Query $query The WP_Query instance
     * @return array Modified clauses
     */
    public function optimizePostsClauses($clauses, $query) {
        global $wpdb;
        
        // Add indexes hint for better performance
        if (isset($clauses['join']) && strpos($clauses['join'], $wpdb->postmeta) !== false) {
            $clauses['join'] = str_replace(
                $wpdb->postmeta,
                $wpdb->postmeta . ' USE INDEX (meta_key, meta_value)',
                $clauses['join']
            );
        }
        
        // Optimize ORDER BY clauses
        if (isset($clauses['orderby']) && strpos($clauses['orderby'], 'menu_order') !== false) {
            $clauses['orderby'] = str_replace(
                'menu_order',
                $wpdb->posts . '.menu_order',
                $clauses['orderby']
            );
        }
        
        return $clauses;
    }
    
    /**
     * Optimize WooCommerce database queries
     */
    private function optimizeWooCommerceQueries() {
        global $wpdb;
        
        // Add database indexes for better performance
        $indexes = array(
            // Product meta indexes
            "CREATE INDEX IF NOT EXISTS idx_postmeta_product_visibility 
             ON {$wpdb->postmeta} (meta_key, meta_value) 
             WHERE meta_key = '_visibility'",
            
            "CREATE INDEX IF NOT EXISTS idx_postmeta_product_stock 
             ON {$wpdb->postmeta} (meta_key, meta_value) 
             WHERE meta_key = '_stock_status'",
            
            "CREATE INDEX IF NOT EXISTS idx_postmeta_product_price 
             ON {$wpdb->postmeta} (meta_key, meta_value) 
             WHERE meta_key IN ('_price', '_regular_price', '_sale_price')",
            
            // Order meta indexes
            "CREATE INDEX IF NOT EXISTS idx_postmeta_order_status 
             ON {$wpdb->postmeta} (meta_key, meta_value) 
             WHERE meta_key = '_order_status'",
            
            // Term relationships index
            "CREATE INDEX IF NOT EXISTS idx_term_relationships_object_term 
             ON {$wpdb->term_relationships} (object_id, term_taxonomy_id)"
        );
        
        foreach ($indexes as $index_sql) {
            $wpdb->query($index_sql);
        }
    }
    
    /**
     * Cache WooCommerce query vars
     * 
     * @param array $query_vars Query variables
     * @return array Cached query variables
     */
    public function cacheWooCommerceQueryVars($query_vars) {
        $cache_key = 'wc_query_vars_' . md5(serialize($query_vars));
        $cached_vars = $this->getCache($cache_key, 'objects');
        
        if ($cached_vars !== false) {
            $this->performance_metrics['cache_hits']++;
            return $cached_vars;
        }
        
        $this->setCache($cache_key, $query_vars, 'objects');
        $this->performance_metrics['cache_misses']++;
        
        return $query_vars;
    }
    
    /**
     * Cache product query results
     * 
     * @param WP_Query $query Product query
     * @param WC_Product_Query $product_query WooCommerce product query
     * @return WP_Query Modified query
     */
    public function cacheProductQuery($query, $product_query) {
        $cache_key = 'product_query_' . md5(serialize($product_query->get_query_vars()));
        $cached_results = $this->getCache($cache_key, 'database');
        
        if ($cached_results !== false) {
            $query->posts = $cached_results['posts'];
            $query->found_posts = $cached_results['found_posts'];
            $query->max_num_pages = $cached_results['max_num_pages'];
            $this->performance_metrics['cache_hits']++;
            return $query;
        }
        
        // Store original query results for caching
        add_action('pre_get_posts', function($q) use ($cache_key) {
            if ($q === $query) {
                add_action('wp', function() use ($q, $cache_key) {
                    $cache_data = array(
                        'posts' => $q->posts,
                        'found_posts' => $q->found_posts,
                        'max_num_pages' => $q->max_num_pages
                    );
                    $this->setCache($cache_key, $cache_data, 'database');
                });
            }
        });
        
        $this->performance_metrics['cache_misses']++;
        return $query;
    }
    
    /**
     * Cache cart fragments for AJAX updates
     * 
     * @param array $fragments Cart fragments
     * @return array Cached fragments
     */
    public function cacheCartFragments($fragments) {
        if (!WC()->cart) {
            return $fragments;
        }
        
        $cart_hash = WC()->cart->get_cart_hash();
        $cache_key = 'cart_fragments_' . $cart_hash;
        
        $cached_fragments = $this->getCache($cache_key, 'fragments');
        
        if ($cached_fragments !== false) {
            $this->performance_metrics['cache_hits']++;
            return $cached_fragments;
        }
        
        $this->setCache($cache_key, $fragments, 'fragments', 300); // 5 minutes
        $this->performance_metrics['cache_misses']++;
        
        return $fragments;
    }
    
    /**
     * Cache product data
     * 
     * @param mixed $value Product data value
     * @param WC_Product $product Product object
     * @return mixed Cached or original value
     */
    public function cacheProductData($value, $product) {
        if (!$product || !$product->get_id()) {
            return $value;
        }
        
        $cache_key = 'product_data_' . $product->get_id() . '_' . current_filter();
        $cached_value = $this->getCache($cache_key, 'objects');
        
        if ($cached_value !== false) {
            $this->performance_metrics['cache_hits']++;
            return $cached_value;
        }
        
        $this->setCache($cache_key, $value, 'objects');
        $this->performance_metrics['cache_misses']++;
        
        return $value;
    }
    
    /**
     * Process page cache
     * 
     * @param string $content Page content
     * @return string Processed content
     */
    public function processPageCache($content) {
        if (is_admin() || wp_doing_ajax() || is_user_logged_in()) {
            return $content;
        }
        
        $cache_key = $this->generatePageCacheKey();
        
        // Don't cache if content is too small (likely an error page)
        if (strlen($content) < 255) {
            return $content;
        }
        
        // Add cache timestamp to HTML comment
        $cache_comment = "\n<!-- Cached by Glauss Cache Manager at " . date('Y-m-d H:i:s') . " -->\n";
        $content = $content . $cache_comment;
        
        // Store in cache
        $this->setCache($cache_key, $content, 'pages');
        
        return $content;
    }
    
    /**
     * Set browser cache headers
     */
    public function setBrowserCacheHeaders() {
        if (is_admin() || wp_doing_ajax()) {
            return;
        }
        
        $cache_duration = 86400; // 24 hours
        
        // Set cache headers for static assets
        if (preg_match('/\.(css|js|png|jpg|jpeg|gif|webp|avif|svg|woff|woff2|ttf|eot)$/i', $_SERVER['REQUEST_URI'])) {
            $cache_duration = 31536000; // 1 year for static assets
        }
        
        header('Cache-Control: public, max-age=' . $cache_duration);
        header('Expires: ' . gmdate('D, d M Y H:i:s', time() + $cache_duration) . ' GMT');
        header('Vary: Accept-Encoding');
        
        // Add ETag for better caching
        $etag = md5($_SERVER['REQUEST_URI'] . filemtime(__FILE__));
        header('ETag: "' . $etag . '"');
        
        // Check if client has cached version
        if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && $_SERVER['HTTP_IF_NONE_MATCH'] === '"' . $etag . '"') {
            http_response_code(304);
            exit;
        }
    }
    
    /**
     * Track page performance metrics
     */
    public function trackPagePerformance() {
        if (is_admin() || wp_doing_ajax()) {
            return;
        }
        
        $this->performance_metrics['end_time'] = microtime(true);
        $this->performance_metrics['end_memory'] = memory_get_usage();
        $this->performance_metrics['peak_memory'] = memory_get_peak_usage();
        
        // Calculate metrics
        $this->performance_metrics['execution_time'] = $this->performance_metrics['end_time'] - $this->performance_metrics['start_time'];
        $this->performance_metrics['memory_usage'] = $this->performance_metrics['end_memory'] - $this->performance_metrics['start_memory'];
        
        // Get database query count
        global $wpdb;
        $this->performance_metrics['queries_count'] = $wpdb->num_queries;
        
        // Add performance data to page (for debugging)
        if (current_user_can('manage_options') && isset($_GET['debug_performance'])) {
            echo $this->getPerformanceDebugInfo();
        }
    }
    
    /**
     * Log performance metrics
     */
    public function logPerformanceMetrics() {
        if (is_admin() || wp_doing_ajax()) {
            return;
        }
        
        // Store metrics in database for analysis
        $metrics_key = 'performance_metrics_' . date('Y-m-d-H');
        $existing_metrics = get_option($metrics_key, array());
        
        $existing_metrics[] = array(
            'timestamp' => time(),
            'url' => $_SERVER['REQUEST_URI'] ?? '',
            'execution_time' => $this->performance_metrics['execution_time'] ?? 0,
            'memory_usage' => $this->performance_metrics['memory_usage'] ?? 0,
            'queries_count' => $this->performance_metrics['queries_count'] ?? 0,
            'cache_hits' => $this->performance_metrics['cache_hits'] ?? 0,
            'cache_misses' => $this->performance_metrics['cache_misses'] ?? 0
        );
        
        // Keep only last 100 entries per hour
        if (count($existing_metrics) > 100) {
            $existing_metrics = array_slice($existing_metrics, -100);
        }
        
        update_option($metrics_key, $existing_metrics, false);
    }
    
    /**
     * Generate cache key for queries
     * 
     * @param WP_Query $query Query object
     * @return string Cache key
     */
    private function generateQueryCacheKey($query) {
        $key_parts = array(
            'query_vars' => $query->query_vars,
            'is_main_query' => $query->is_main_query(),
            'current_user' => get_current_user_id(),
            'locale' => get_locale()
        );
        
        return 'query_' . md5(serialize($key_parts));
    }
    
    /**
     * Generate cache key for pages
     * 
     * @return string Cache key
     */
    private function generatePageCacheKey() {
        $key_parts = array(
            'url' => $_SERVER['REQUEST_URI'] ?? '',
            'query_string' => $_SERVER['QUERY_STRING'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'is_mobile' => wp_is_mobile(),
            'locale' => get_locale()
        );
        
        return 'page_' . md5(serialize($key_parts));
    }
    
    /**
     * Get performance debug information
     * 
     * @return string Debug HTML
     */
    private function getPerformanceDebugInfo() {
        $cache_hit_rate = 0;
        $total_cache_requests = $this->performance_metrics['cache_hits'] + $this->performance_metrics['cache_misses'];
        
        if ($total_cache_requests > 0) {
            $cache_hit_rate = ($this->performance_metrics['cache_hits'] / $total_cache_requests) * 100;
        }
        
        return sprintf(
            '<!-- Performance Debug Info
            Execution Time: %.4f seconds
            Memory Usage: %s
            Peak Memory: %s
            Database Queries: %d
            Cache Hit Rate: %.2f%% (%d hits, %d misses)
            -->',
            $this->performance_metrics['execution_time'],
            size_format($this->performance_metrics['memory_usage']),
            size_format($this->performance_metrics['peak_memory']),
            $this->performance_metrics['queries_count'],
            $cache_hit_rate,
            $this->performance_metrics['cache_hits'],
            $this->performance_metrics['cache_misses']
        );
    }
    
    /**
     * Clear all cache
     */
    public function clearAllCache() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        
        // Clear WordPress object cache
        wp_cache_flush();
        
        // Clear transients
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%'");
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_site_transient_%'");
        
        // Clear our custom cache groups
        foreach ($this->cache_groups as $group) {
            wp_cache_flush_group($group);
        }
        
        // Clear performance metrics
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE 'performance_metrics_%'");
        
        wp_send_json_success(array('message' => 'All cache cleared successfully'));
    }
    
    /**
     * Get performance report
     */
    public function getPerformanceReport() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        
        $report = array(
            'cache_statistics' => $this->getCacheStatistics(),
            'performance_trends' => $this->getPerformanceTrends(),
            'database_performance' => $this->getDatabasePerformance(),
            'recommendations' => $this->getPerformanceRecommendations()
        );
        
        wp_send_json_success($report);
    }
    
    /**
     * Get cache statistics
     * 
     * @return array Cache statistics
     */
    private function getCacheStatistics() {
        return array(
            'total_hits' => $this->performance_metrics['cache_hits'],
            'total_misses' => $this->performance_metrics['cache_misses'],
            'hit_rate' => $this->calculateCacheHitRate(),
            'cache_size' => $this->getCacheSize()
        );
    }
    
    /**
     * Get performance trends
     * 
     * @return array Performance trends data
     */
    private function getPerformanceTrends() {
        global $wpdb;
        
        $trends = array();
        $hours = 24;
        
        for ($i = 0; $i < $hours; $i++) {
            $hour_key = 'performance_metrics_' . date('Y-m-d-H', strtotime("-{$i} hours"));
            $metrics = get_option($hour_key, array());
            
            if (!empty($metrics)) {
                $avg_execution_time = array_sum(array_column($metrics, 'execution_time')) / count($metrics);
                $avg_memory_usage = array_sum(array_column($metrics, 'memory_usage')) / count($metrics);
                $avg_queries = array_sum(array_column($metrics, 'queries_count')) / count($metrics);
                
                $trends[] = array(
                    'hour' => date('H:i', strtotime("-{$i} hours")),
                    'avg_execution_time' => $avg_execution_time,
                    'avg_memory_usage' => $avg_memory_usage,
                    'avg_queries' => $avg_queries,
                    'requests_count' => count($metrics)
                );
            }
        }
        
        return array_reverse($trends);
    }
    
    /**
     * Get database performance metrics
     * 
     * @return array Database performance data
     */
    private function getDatabasePerformance() {
        global $wpdb;
        
        // Get slow query log (if available)
        $slow_queries = $wpdb->get_results("SHOW VARIABLES LIKE 'slow_query_log'");
        
        // Get database size
        $db_size = $wpdb->get_var("
            SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 1) AS 'DB Size in MB' 
            FROM information_schema.tables 
            WHERE table_schema='{$wpdb->dbname}'
        ");
        
        return array(
            'database_size' => $db_size . ' MB',
            'slow_query_log_enabled' => isset($slow_queries[0]) ? $slow_queries[0]->Value : 'Unknown',
            'total_queries_today' => $this->getTotalQueriesToday()
        );
    }
    
    /**
     * Get performance recommendations
     * 
     * @return array Performance recommendations
     */
    private function getPerformanceRecommendations() {
        $recommendations = array();
        
        // Check cache hit rate
        $hit_rate = $this->calculateCacheHitRate();
        if ($hit_rate < 80) {
            $recommendations[] = array(
                'type' => 'cache',
                'message' => 'Cache hit rate is low (' . number_format($hit_rate, 1) . '%). Consider increasing cache expiration times.',
                'priority' => 'high'
            );
        }
        
        // Check average execution time
        $avg_execution_time = $this->getAverageExecutionTime();
        if ($avg_execution_time > 2.0) {
            $recommendations[] = array(
                'type' => 'performance',
                'message' => 'Average page load time is high (' . number_format($avg_execution_time, 2) . 's). Consider optimizing database queries.',
                'priority' => 'high'
            );
        }
        
        // Check database queries count
        $avg_queries = $this->getAverageQueriesCount();
        if ($avg_queries > 50) {
            $recommendations[] = array(
                'type' => 'database',
                'message' => 'High number of database queries (' . $avg_queries . ' per page). Consider query optimization.',
                'priority' => 'medium'
            );
        }
        
        return $recommendations;
    }
    
    /**
     * Calculate cache hit rate
     * 
     * @return float Cache hit rate percentage
     */
    private function calculateCacheHitRate() {
        $total = $this->performance_metrics['cache_hits'] + $this->performance_metrics['cache_misses'];
        return $total > 0 ? ($this->performance_metrics['cache_hits'] / $total) * 100 : 0;
    }
    
    /**
     * Get total queries count for today
     * 
     * @return int Total queries count
     */
    private function getTotalQueriesToday() {
        $today_metrics = array();
        
        for ($i = 0; $i < 24; $i++) {
            $hour_key = 'performance_metrics_' . date('Y-m-d-H', strtotime("-{$i} hours"));
            $metrics = get_option($hour_key, array());
            $today_metrics = array_merge($today_metrics, $metrics);
        }
        
        return array_sum(array_column($today_metrics, 'queries_count'));
    }
    
    /**
     * Get average execution time
     * 
     * @return float Average execution time
     */
    private function getAverageExecutionTime() {
        $recent_metrics = get_option('performance_metrics_' . date('Y-m-d-H'), array());
        
        if (empty($recent_metrics)) {
            return 0;
        }
        
        return array_sum(array_column($recent_metrics, 'execution_time')) / count($recent_metrics);
    }
    
    /**
     * Get average queries count
     * 
     * @return float Average queries count
     */
    private function getAverageQueriesCount() {
        $recent_metrics = get_option('performance_metrics_' . date('Y-m-d-H'), array());
        
        if (empty($recent_metrics)) {
            return 0;
        }
        
        return array_sum(array_column($recent_metrics, 'queries_count')) / count($recent_metrics);
    }
    
    /**
     * Add admin menu
     */
    public function addAdminMenu() {
        add_management_page(
            'Performance Cache',
            'Performance Cache',
            'manage_options',
            'glauss-performance-cache',
            array($this, 'adminPage')
        );
    }
    
    /**
     * Admin page for cache management
     */
    public function adminPage() {
        if (isset($_POST['clear_cache']) && wp_verify_nonce($_POST['_wpnonce'], 'clear_cache')) {
            $this->clearAllCache();
            echo '<div class="notice notice-success"><p>Cache cleared successfully!</p></div>';
        }
        
        $stats = $this->getStatistics();
        $trends = $this->getPerformanceTrends();
        
        ?>
        <div class="wrap">
            <h1>Performance Cache Management</h1>
            
            <div class="card">
                <h2>Cache Statistics</h2>
                <table class="widefat">
                    <tr>
                        <td><strong>Cache Hits:</strong></td>
                        <td><?php echo esc_html($stats['hits']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Cache Misses:</strong></td>
                        <td><?php echo esc_html($stats['misses']); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Hit Rate:</strong></td>
                        <td><?php echo esc_html(number_format($stats['hit_rate'], 2)); ?>%</td>
                    </tr>
                    <tr>
                        <td><strong>Total Requests:</strong></td>
                        <td><?php echo esc_html($stats['total_requests']); ?></td>
                    </tr>
                </table>
            </div>
            
            <div class="card">
                <h2>Performance Metrics</h2>
                <table class="widefat">
                    <tr>
                        <td><strong>Average Execution Time:</strong></td>
                        <td><?php echo esc_html(number_format($this->getAverageExecutionTime(), 4)); ?>s</td>
                    </tr>
                    <tr>
                        <td><strong>Average Memory Usage:</strong></td>
                        <td><?php echo esc_html(size_format($this->performance_metrics['memory_usage'] ?? 0)); ?></td>
                    </tr>
                    <tr>
                        <td><strong>Average Queries Count:</strong></td>
                        <td><?php echo esc_html(number_format($this->getAverageQueriesCount(), 0)); ?></td>
                    </tr>
                </table>
            </div>
            
            <div class="card">
                <h2>Cache Management</h2>
                <form method="post">
                    <?php wp_nonce_field('clear_cache'); ?>
                    <p>
                        <input type="submit" name="clear_cache" class="button button-secondary" 
                               value="Clear All Cache" 
                               onclick="return confirm('Are you sure you want to clear all cache?');">
                    </p>
                    <p class="description">
                        This will clear all cached data including object cache, page cache, and database query cache.
                    </p>
                </form>
            </div>
            
            <?php if (!empty($trends)): ?>
            <div class="card">
                <h2>Performance Trends (Last 24 Hours)</h2>
                <table class="widefat">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Avg Execution Time</th>
                            <th>Avg Memory Usage</th>
                            <th>Avg Queries</th>
                            <th>Requests</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($trends, -10) as $trend): ?>
                        <tr>
                            <td><?php echo esc_html($trend['hour']); ?></td>
                            <td><?php echo esc_html(number_format($trend['avg_execution_time'], 4)); ?>s</td>
                            <td><?php echo esc_html(size_format($trend['avg_memory_usage'])); ?></td>
                            <td><?php echo esc_html(number_format($trend['avg_queries'], 0)); ?></td>
                            <td><?php echo esc_html($trend['requests_count']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
            
            <div class="card">
                <h2>Recommendations</h2>
                <?php 
                $recommendations = $this->getPerformanceRecommendations();
                if (!empty($recommendations)): 
                ?>
                    <ul>
                        <?php foreach ($recommendations as $rec): ?>
                        <li class="<?php echo esc_attr($rec['priority']); ?>">
                            <strong><?php echo esc_html(ucfirst($rec['type'])); ?>:</strong>
                            <?php echo esc_html($rec['message']); ?>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No performance issues detected. Your cache is performing well!</p>
                <?php endif; ?>
            </div>
        </div>
        
        <style>
        .card { 
            background: #fff; 
            border: 1px solid #ccd0d4; 
            box-shadow: 0 1px 1px rgba(0,0,0,.04); 
            margin: 20px 0; 
            padding: 20px; 
        }
        .card h2 { 
            margin-top: 0; 
        }
        .widefat td { 
            padding: 8px 10px; 
        }
        .high { 
            color: #d63638; 
        }
        .medium { 
            color: #dba617; 
        }
        .low { 
            color: #00a32a; 
        }
        </style>
        <?php
    }
    
    /**
     * Register admin settings
     */
    public function registerSettings() {
        register_setting('glauss_performance', 'glauss_enable_object_caching');
        register_setting('glauss_performance', 'glauss_enable_page_caching');
        register_setting('glauss_performance', 'glauss_cache_expiry_times');
        register_setting('glauss_performance', 'glauss_enable_database_optimization');
    }
    
    /**
     * Implementation of PerformanceInterface methods
     */
    
    /**
     * Optimize assets (delegated to other optimizers)
     * 
     * @param array $assets Assets to optimize
     * @return array Optimized assets
     */
    public function optimizeAssets($assets) {
        // This method delegates to specific optimizers
        $optimized = array();
        
        foreach ($assets as $asset) {
            $cache_key = 'optimized_asset_' . md5(serialize($asset));
            $cached_asset = $this->getCache($cache_key, 'objects');
            
            if ($cached_asset !== false) {
                $optimized[] = $cached_asset;
                $this->performance_metrics['cache_hits']++;
            } else {
                $optimized[] = $asset;
                $this->setCache($cache_key, $asset, 'objects');
                $this->performance_metrics['cache_misses']++;
            }
        }
        
        return $optimized;
    }
    
    /**
     * Cache content with specified parameters
     * 
     * @param mixed $content Content to cache
     * @param string $key Cache key
     * @param int $expiry Cache expiry time in seconds
     * @return bool Success status
     */
    public function cacheContent($content, $key, $expiry) {
        return $this->setCache($key, $content, 'objects', $expiry);
    }
    
    /**
     * Measure performance metrics
     * 
     * @param string $metric Metric name to measure
     * @return mixed Metric value
     */
    public function measurePerformance($metric) {
        switch ($metric) {
            case 'cache_hit_rate':
                return $this->calculateCacheHitRate();
            case 'cache_size':
                return $this->getCacheSize();
            case 'execution_time':
                return $this->performance_metrics['execution_time'] ?? 0;
            case 'memory_usage':
                return $this->performance_metrics['memory_usage'] ?? 0;
            case 'queries_count':
                return $this->performance_metrics['queries_count'] ?? 0;
            case 'average_execution_time':
                return $this->getAverageExecutionTime();
            case 'average_queries_count':
                return $this->getAverageQueriesCount();
            default:
                return isset($this->performance_metrics[$metric]) ? $this->performance_metrics[$metric] : null;
        }
    }
    
    /**
     * Get cache with group support
     * 
     * @param string $key Cache key
     * @param string $group Cache group
     * @return mixed Cached value or false if not found
     */
    private function getCache($key, $group = 'objects') {
        $cache_group = $this->cache_groups[$group] ?? $group;
        return wp_cache_get($key, $cache_group);
    }
    
    /**
     * Set cache with group support
     * 
     * @param string $key Cache key
     * @param mixed $value Value to cache
     * @param string $group Cache group
     * @param int $expiry Cache expiry time
     * @return bool Success status
     */
    private function setCache($key, $value, $group = 'objects', $expiry = null) {
        $cache_group = $this->cache_groups[$group] ?? $group;
        $expiry = $expiry ?? $this->default_expiry[$group] ?? $this->default_expiry['objects'];
        
        return wp_cache_set($key, $value, $cache_group, $expiry);
    }
    
    /**
     * Get total cache size
     * 
     * @return int Cache size in bytes
     */
    private function getCacheSize() {
        // This is a simplified implementation
        // In a real scenario, you'd need to implement cache size calculation
        // based on your caching backend (Redis, Memcached, etc.)
        return 0;
    }
    
    /**
     * Public method to get cache data
     * 
     * @param string $key Cache key
     * @param string $group Cache group
     * @return mixed Cached value or false if not found
     */
    public function get($key, $group = 'objects') {
        return $this->getCache($key, $group);
    }
    
    /**
     * Public method to set cache data
     * 
     * @param string $key Cache key
     * @param mixed $value Value to cache
     * @param string $group Cache group
     * @param int $expiry Cache expiry time
     * @return bool Success status
     */
    public function set($key, $value, $group = 'objects', $expiry = null) {
        return $this->setCache($key, $value, $group, $expiry);
    }
    
    /**
     * Delete cache entry
     * 
     * @param string $key Cache key
     * @param string $group Cache group
     * @return bool Success status
     */
    public function delete($key, $group = 'objects') {
        $cache_group = $this->cache_groups[$group] ?? $group;
        return wp_cache_delete($key, $cache_group);
    }
    
    /**
     * Cache query results with callback
     * 
     * @param string $sql SQL query
     * @param array $args Query arguments
     * @param callable $callback Callback to execute if cache miss
     * @param int $expiry Cache expiry time
     * @return mixed Query results
     */
    public function cacheQuery($sql, $args, $callback, $expiry = null) {
        $cache_key = 'query_' . md5($sql . serialize($args));
        $cached_result = $this->getCache($cache_key, 'database');
        
        if ($cached_result !== false) {
            $this->performance_metrics['cache_hits']++;
            return $cached_result;
        }
        
        // Execute callback to get fresh data
        $result = call_user_func($callback);
        
        // Cache the result
        $expiry = $expiry ?? $this->default_expiry['database'];
        $this->setCache($cache_key, $result, 'database', $expiry);
        
        $this->performance_metrics['cache_misses']++;
        return $result;
    }
    
    /**
     * Get cache statistics
     * 
     * @return array Cache statistics
     */
    public function getStatistics() {
        $total_requests = $this->performance_metrics['cache_hits'] + $this->performance_metrics['cache_misses'];
        $hit_rate = $total_requests > 0 ? ($this->performance_metrics['cache_hits'] / $total_requests) * 100 : 0;
        
        return array(
            'hits' => $this->performance_metrics['cache_hits'],
            'misses' => $this->performance_metrics['cache_misses'],
            'hit_rate' => $hit_rate,
            'total_requests' => $total_requests
        );
    }
    
    /**
     * Flush all cache
     * 
     * @return bool Success status
     */
    public function flush() {
        // Clear WordPress object cache
        wp_cache_flush();
        
        // Clear our custom cache groups
        foreach ($this->cache_groups as $group) {
            wp_cache_flush_group($group);
        }
        
        // Reset performance metrics
        $this->performance_metrics['cache_hits'] = 0;
        $this->performance_metrics['cache_misses'] = 0;
        
        return true;
    }
    
    /**
     * Generate cache key from data
     * 
     * @param mixed $data Data to generate key from
     * @return string Generated cache key
     */
    public function generateKey($data) {
        return md5(serialize($data));
    }
}