<?php

namespace GlaussChild\SEO;

/**
 * SitemapGenerator class for dynamic XML sitemap creation
 * Handles automatic sitemap updates, Google Search Console submission, and robots.txt management
 */
class SitemapGenerator implements SEOInterface {
    
    private static $instance = null;
    private $sitemap_urls = array();
    private $sitemap_path = '';
    
    /**
     * Get singleton instance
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
        $this->sitemap_path = ABSPATH . 'sitemap.xml';
        
        // Hook into WordPress actions
        add_action('init', array($this, 'addRewriteRules'));
        add_action('template_redirect', array($this, 'handleSitemapRequest'));
        add_action('save_post', array($this, 'scheduleUpdate'), 10, 2);
        add_action('delete_post', array($this, 'scheduleUpdate'));
        add_action('wp_update_nav_menu', array($this, 'scheduleUpdate'));
        
        // Schedule daily sitemap generation
        if (!wp_next_scheduled('generate_sitemap_daily')) {
            wp_schedule_event(time(), 'daily', 'generate_sitemap_daily');
        }
        add_action('generate_sitemap_daily', array($this, 'generateSitemap'));
    }
    
    /**
     * Initialize the sitemap generator
     */
    public function init() {
        // Generate initial sitemap if it doesn't exist
        if (!file_exists($this->sitemap_path)) {
            $this->generateSitemap();
        }
        
        // Update robots.txt
        $this->updateRobotsTxt();
    }
    
    /**
     * Generate meta tags for content (SEOInterface implementation)
     */
    public function generateMetaTags($content) {
        // This is handled by MetaManager
        return array();
    }
    
    /**
     * Create structured data for products (SEOInterface implementation)
     */
    public function createStructuredData($product) {
        // This is handled by SchemaMarkup
        return array();
    }
    
    /**
     * Update sitemap with URLs
     * 
     * @param array $urls URLs to include in sitemap
     * @return bool Success status
     */
    public function updateSitemap($urls) {
        if (is_array($urls)) {
            $this->sitemap_urls = array_merge($this->sitemap_urls, $urls);
        }
        
        return $this->generateSitemap();
    }
    
    /**
     * Add rewrite rules for sitemap
     */
    public function addRewriteRules() {
        add_rewrite_rule('^sitemap\.xml$', 'index.php?sitemap=1', 'top');
        add_rewrite_rule('^robots\.txt$', 'index.php?robots=1', 'top');
        
        // Add query vars
        add_filter('query_vars', function($vars) {
            $vars[] = 'sitemap';
            $vars[] = 'robots';
            return $vars;
        });
    }
    
    /**
     * Handle sitemap and robots.txt requests
     */
    public function handleSitemapRequest() {
        global $wp_query;
        
        if (get_query_var('sitemap')) {
            $this->outputSitemap();
            exit;
        }
        
        if (get_query_var('robots')) {
            $this->outputRobotsTxt();
            exit;
        }
    }
    
    /**
     * Generate XML sitemap
     */
    public function generateSitemap() {
        try {
            $urls = $this->collectUrls();
            $xml = $this->generateSitemapXML($urls);
            
            // Write sitemap to file
            $result = file_put_contents($this->sitemap_path, $xml);
            
            if ($result === false) {
                error_log('Failed to write sitemap to: ' . $this->sitemap_path);
                return false;
            }
            
            // Submit to search engines
            $this->submitToSearchEngines();
            
            return true;
            
        } catch (Exception $e) {
            error_log('Sitemap generation error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Collect all URLs for sitemap
     */
    private function collectUrls() {
        $urls = array();
        
        // Add homepage
        $urls[] = array(
            'url' => home_url('/'),
            'lastmod' => $this->getLastModified(),
            'changefreq' => 'daily',
            'priority' => '1.0'
        );
        
        // Add pages
        $pages = get_posts(array(
            'post_type' => 'page',
            'post_status' => 'publish',
            'numberposts' => -1,
            'meta_query' => array(
                array(
                    'key' => '_sitemap_exclude',
                    'compare' => 'NOT EXISTS'
                )
            )
        ));
        
        foreach ($pages as $page) {
            $urls[] = array(
                'url' => get_permalink($page->ID),
                'lastmod' => get_the_modified_date('c', $page->ID),
                'changefreq' => 'weekly',
                'priority' => '0.8'
            );
        }
        
        // Add blog posts
        $posts = get_posts(array(
            'post_type' => 'post',
            'post_status' => 'publish',
            'numberposts' => -1,
            'meta_query' => array(
                array(
                    'key' => '_sitemap_exclude',
                    'compare' => 'NOT EXISTS'
                )
            )
        ));
        
        foreach ($posts as $post) {
            $urls[] = array(
                'url' => get_permalink($post->ID),
                'lastmod' => get_the_modified_date('c', $post->ID),
                'changefreq' => 'monthly',
                'priority' => '0.6'
            );
        }
        
        // Add WooCommerce products
        if (function_exists('wc_get_products')) {
            $products = wc_get_products(array(
                'status' => 'publish',
                'limit' => -1
            ));
            
            foreach ($products as $product) {
                $urls[] = array(
                    'url' => get_permalink($product->get_id()),
                    'lastmod' => get_the_modified_date('c', $product->get_id()),
                    'changefreq' => 'weekly',
                    'priority' => '0.7'
                );
            }
            
            // Add shop page
            if (function_exists('wc_get_page_id')) {
                $shop_page_id = wc_get_page_id('shop');
                if ($shop_page_id && $shop_page_id > 0) {
                    $urls[] = array(
                        'url' => get_permalink($shop_page_id),
                        'lastmod' => get_the_modified_date('c', $shop_page_id),
                        'changefreq' => 'daily',
                        'priority' => '0.9'
                    );
                }
            }
            
            // Add product categories
            $product_categories = get_terms(array(
                'taxonomy' => 'product_cat',
                'hide_empty' => true
            ));
            
            if (!is_wp_error($product_categories)) {
                foreach ($product_categories as $category) {
                    $urls[] = array(
                        'url' => get_term_link($category),
                        'lastmod' => date('c'),
                        'changefreq' => 'weekly',
                        'priority' => '0.6'
                    );
                }
            }
        }
        
        // Add categories
        $categories = get_categories(array(
            'hide_empty' => true
        ));
        
        foreach ($categories as $category) {
            $urls[] = array(
                'url' => get_category_link($category->term_id),
                'lastmod' => date('c'),
                'changefreq' => 'weekly',
                'priority' => '0.5'
            );
        }
        
        // Add tags
        $tags = get_tags(array(
            'hide_empty' => true,
            'number' => 100 // Limit tags to prevent sitemap bloat
        ));
        
        foreach ($tags as $tag) {
            $urls[] = array(
                'url' => get_tag_link($tag->term_id),
                'lastmod' => date('c'),
                'changefreq' => 'monthly',
                'priority' => '0.4'
            );
        }
        
        // Add custom URLs from other sources
        $urls = array_merge($urls, $this->sitemap_urls);
        
        // Allow filtering of URLs
        $urls = apply_filters('sitemap_urls', $urls);
        
        // Remove duplicates and invalid URLs
        $urls = $this->cleanUrls($urls);
        
        return $urls;
    }
    
    /**
     * Generate XML sitemap content
     */
    private function generateSitemapXML($urls) {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        foreach ($urls as $url_data) {
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . esc_url($url_data['url']) . '</loc>' . "\n";
            
            if (isset($url_data['lastmod'])) {
                $xml .= '    <lastmod>' . esc_xml($url_data['lastmod']) . '</lastmod>' . "\n";
            }
            
            if (isset($url_data['changefreq'])) {
                $xml .= '    <changefreq>' . esc_xml($url_data['changefreq']) . '</changefreq>' . "\n";
            }
            
            if (isset($url_data['priority'])) {
                $xml .= '    <priority>' . esc_xml($url_data['priority']) . '</priority>' . "\n";
            }
            
            $xml .= '  </url>' . "\n";
        }
        
        $xml .= '</urlset>';
        
        return $xml;
    }
    
    /**
     * Clean and validate URLs
     */
    private function cleanUrls($urls) {
        $clean_urls = array();
        $seen_urls = array();
        
        foreach ($urls as $url_data) {
            if (!isset($url_data['url']) || empty($url_data['url'])) {
                continue;
            }
            
            $url = $url_data['url'];
            
            // Skip if already seen
            if (in_array($url, $seen_urls)) {
                continue;
            }
            
            // Validate URL
            if (!filter_var($url, FILTER_VALIDATE_URL)) {
                continue;
            }
            
            // Skip external URLs
            if (strpos($url, home_url()) !== 0) {
                continue;
            }
            
            $seen_urls[] = $url;
            $clean_urls[] = $url_data;
        }
        
        return $clean_urls;
    }
    
    /**
     * Output sitemap XML
     */
    public function outputSitemap() {
        header('Content-Type: application/xml; charset=utf-8');
        
        if (file_exists($this->sitemap_path)) {
            readfile($this->sitemap_path);
        } else {
            // Generate on-the-fly if file doesn't exist
            $urls = $this->collectUrls();
            echo $this->generateSitemapXML($urls);
        }
    }
    
    /**
     * Update robots.txt
     */
    public function updateRobotsTxt() {
        $robots_content = $this->generateRobotsTxt();
        $robots_path = ABSPATH . 'robots.txt';
        
        // Only update if content has changed
        $existing_content = file_exists($robots_path) ? file_get_contents($robots_path) : '';
        
        if ($existing_content !== $robots_content) {
            file_put_contents($robots_path, $robots_content);
        }
    }
    
    /**
     * Generate robots.txt content
     */
    private function generateRobotsTxt() {
        $content = "User-agent: *\n";
        $content .= "Disallow: /wp-admin/\n";
        $content .= "Disallow: /wp-includes/\n";
        $content .= "Disallow: /wp-content/plugins/\n";
        $content .= "Disallow: /wp-content/themes/\n";
        $content .= "Disallow: /wp-content/uploads/loan-documents/\n";
        $content .= "Disallow: /trackback/\n";
        $content .= "Disallow: /feed/\n";
        $content .= "Disallow: /comments/\n";
        $content .= "Disallow: /search\n";
        $content .= "Disallow: /?s=\n";
        $content .= "Disallow: /author/\n";
        $content .= "Disallow: */attachment/\n";
        $content .= "Disallow: */replytocom=\n";
        
        // Allow specific directories
        $content .= "Allow: /wp-content/uploads/\n";
        $content .= "Allow: /wp-content/themes/*/assets/\n";
        
        // Add sitemap reference
        $content .= "\nSitemap: " . home_url('/sitemap.xml') . "\n";
        
        // Allow filtering
        $content = apply_filters('robots_txt_content', $content);
        
        return $content;
    }
    
    /**
     * Output robots.txt
     */
    public function outputRobotsTxt() {
        header('Content-Type: text/plain; charset=utf-8');
        echo $this->generateRobotsTxt();
    }
    
    /**
     * Schedule sitemap update
     */
    public function scheduleUpdate($post_id = null, $post = null) {
        // Skip for autosaves and revisions
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        if ($post && $post->post_type === 'revision') {
            return;
        }
        
        // Schedule update for next minute to batch multiple changes
        if (!wp_next_scheduled('generate_sitemap_update')) {
            wp_schedule_single_event(time() + 60, 'generate_sitemap_update');
        }
        
        add_action('generate_sitemap_update', array($this, 'generateSitemap'));
    }
    
    /**
     * Submit sitemap to search engines
     */
    private function submitToSearchEngines() {
        $sitemap_url = home_url('/sitemap.xml');
        
        // Submit to Google
        $this->submitToGoogle($sitemap_url);
        
        // Submit to Bing
        $this->submitToBing($sitemap_url);
    }
    
    /**
     * Submit sitemap to Google Search Console
     */
    private function submitToGoogle($sitemap_url) {
        $google_url = 'https://www.google.com/ping?sitemap=' . urlencode($sitemap_url);
        
        $response = wp_remote_get($google_url, array(
            'timeout' => 30,
            'user-agent' => 'WordPress Sitemap Generator'
        ));
        
        if (is_wp_error($response)) {
            error_log('Failed to submit sitemap to Google: ' . $response->get_error_message());
        } else {
            $response_code = wp_remote_retrieve_response_code($response);
            if ($response_code === 200) {
                update_option('sitemap_last_google_submission', current_time('mysql'));
            }
        }
    }
    
    /**
     * Submit sitemap to Bing Webmaster Tools
     */
    private function submitToBing($sitemap_url) {
        $bing_url = 'https://www.bing.com/ping?sitemap=' . urlencode($sitemap_url);
        
        $response = wp_remote_get($bing_url, array(
            'timeout' => 30,
            'user-agent' => 'WordPress Sitemap Generator'
        ));
        
        if (is_wp_error($response)) {
            error_log('Failed to submit sitemap to Bing: ' . $response->get_error_message());
        } else {
            $response_code = wp_remote_retrieve_response_code($response);
            if ($response_code === 200) {
                update_option('sitemap_last_bing_submission', current_time('mysql'));
            }
        }
    }
    
    /**
     * Get last modified date for homepage
     */
    private function getLastModified() {
        // Get the most recent post modification date
        $recent_post = get_posts(array(
            'numberposts' => 1,
            'orderby' => 'modified',
            'order' => 'DESC',
            'post_status' => 'publish'
        ));
        
        if (!empty($recent_post)) {
            return get_the_modified_date('c', $recent_post[0]->ID);
        }
        
        return date('c');
    }
    
    /**
     * Get sitemap statistics
     */
    public function getSitemapStats() {
        $stats = array(
            'total_urls' => 0,
            'last_generated' => '',
            'file_size' => 0,
            'last_google_submission' => get_option('sitemap_last_google_submission', ''),
            'last_bing_submission' => get_option('sitemap_last_bing_submission', '')
        );
        
        if (file_exists($this->sitemap_path)) {
            $stats['file_size'] = filesize($this->sitemap_path);
            $stats['last_generated'] = date('Y-m-d H:i:s', filemtime($this->sitemap_path));
            
            // Count URLs in sitemap
            $xml_content = file_get_contents($this->sitemap_path);
            $stats['total_urls'] = substr_count($xml_content, '<url>');
        }
        
        return $stats;
    }
    
    /**
     * Validate sitemap XML
     */
    public function validateSitemap() {
        if (!file_exists($this->sitemap_path)) {
            return array('valid' => false, 'error' => 'Sitemap file does not exist');
        }
        
        $xml_content = file_get_contents($this->sitemap_path);
        
        // Basic XML validation
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($xml_content);
        
        if ($xml === false) {
            $errors = libxml_get_errors();
            $error_messages = array();
            foreach ($errors as $error) {
                $error_messages[] = $error->message;
            }
            return array('valid' => false, 'error' => implode(', ', $error_messages));
        }
        
        return array('valid' => true, 'url_count' => count($xml->url));
    }
}