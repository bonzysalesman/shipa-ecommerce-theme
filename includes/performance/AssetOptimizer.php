<?php

namespace GlaussChild\Performance;

/**
 * AssetOptimizer Class
 * 
 * Handles CSS/JS minification, compression, versioning, and critical CSS extraction
 * 
 * @package GlaussChild\Performance
 * @since 1.0.0
 */
class AssetOptimizer implements PerformanceInterface {
    
    /**
     * Singleton instance
     * 
     * @var AssetOptimizer|null
     */
    private static $instance = null;
    
    /**
     * Cache directory for optimized assets
     * 
     * @var string
     */
    private $cache_dir;
    
    /**
     * Cache URL for optimized assets
     * 
     * @var string
     */
    private $cache_url;
    
    /**
     * Critical CSS cache
     * 
     * @var array
     */
    private $critical_css_cache = array();
    
    /**
     * Asset version for cache busting
     * 
     * @var string
     */
    private $asset_version;
    
    /**
     * Get singleton instance
     * 
     * @return AssetOptimizer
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
        $this->setupCacheDirectory();
        $this->asset_version = get_option('glauss_asset_version', time());
    }
    
    /**
     * Initialize the asset optimizer
     */
    public function init() {
        // Hook into WordPress asset enqueue system
        add_action('wp_enqueue_scripts', array($this, 'optimizeEnqueuedAssets'), 999);
        add_action('wp_head', array($this, 'inlineCriticalCSS'), 1);
        add_action('wp_footer', array($this, 'loadNonCriticalAssets'), 1);
        
        // Add admin hooks for cache management
        add_action('admin_init', array($this, 'registerSettings'));
        add_action('wp_ajax_clear_asset_cache', array($this, 'clearAssetCache'));
    }
    
    /**
     * Setup cache directory for optimized assets
     */
    private function setupCacheDirectory() {
        $upload_dir = wp_upload_dir();
        $this->cache_dir = $upload_dir['basedir'] . '/glauss-optimized-assets';
        $this->cache_url = $upload_dir['baseurl'] . '/glauss-optimized-assets';
        
        if (!file_exists($this->cache_dir)) {
            wp_mkdir_p($this->cache_dir);
            
            // Create .htaccess for proper caching headers
            $htaccess_content = "
# Asset Optimization Cache Headers
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType text/css \"access plus 1 year\"
    ExpiresByType application/javascript \"access plus 1 year\"
    ExpiresByType text/javascript \"access plus 1 year\"
</IfModule>

<IfModule mod_headers.c>
    Header set Cache-Control \"public, max-age=31536000\"
</IfModule>
";
            file_put_contents($this->cache_dir . '/.htaccess', $htaccess_content);
        }
    }
    
    /**
     * Optimize enqueued assets
     */
    public function optimizeEnqueuedAssets() {
        // Feature flag: do nothing unless explicitly enabled
        if (!$this->isEnabled()) {
            return;
        }
        global $wp_styles, $wp_scripts;
        
        if (is_admin() || wp_doing_ajax()) {
            return;
        }
        
        // Optimize CSS files
        $this->optimizeStylesheets($wp_styles);
        
        // Optimize JavaScript files
        $this->optimizeScripts($wp_scripts);
    }
    
    /**
     * Optimize stylesheets
     * 
     * @param WP_Styles $wp_styles WordPress styles object
     */
    private function optimizeStylesheets($wp_styles) {
        $critical_css_handles = apply_filters('glauss_critical_css_handles', array(
            'glauss-style',
            'glauss-child-woocommerce',
            'bootstrap'
        ));
        
        $non_critical_handles = array();
        $combined_css = '';
        
        foreach ($wp_styles->queue as $handle) {
            if (!isset($wp_styles->registered[$handle])) {
                continue;
            }
            
            $style = $wp_styles->registered[$handle];
            
            // Skip external stylesheets
            if ($this->isExternalUrl($style->src)) {
                continue;
            }
            
            if (in_array($handle, $critical_css_handles)) {
                // Extract critical CSS
                $this->extractCriticalCSS($handle, $style);
            } else {
                $non_critical_handles[] = $handle;
            }
        }
        
        // Combine and minify non-critical CSS
        if (!empty($non_critical_handles)) {
            $this->combineAndMinifyCSS($non_critical_handles, $wp_styles);
        }
    }
    
    /**
     * Optimize JavaScript files
     * 
     * @param WP_Scripts $wp_scripts WordPress scripts object
     */
    private function optimizeScripts($wp_scripts) {
        $critical_scripts = apply_filters('glauss_critical_scripts', array(
            'jquery-core',
            'jquery-migrate'
        ));
        
        $async_scripts = apply_filters('glauss_async_scripts', array(
            'glauss-child-product-tabs',
            'wc-add-to-cart',
            'wc-cart-fragments'
        ));
        
        foreach ($wp_scripts->queue as $handle) {
            if (!isset($wp_scripts->registered[$handle])) {
                continue;
            }
            
            $script = $wp_scripts->registered[$handle];
            
            // Skip external scripts
            if ($this->isExternalUrl($script->src)) {
                continue;
            }
            
            // Add async/defer attributes to non-critical scripts
            if (in_array($handle, $async_scripts)) {
                add_filter('script_loader_tag', function($tag, $script_handle) use ($handle) {
                    if ($script_handle === $handle) {
                        return str_replace('<script ', '<script async ', $tag);
                    }
                    return $tag;
                }, 10, 2);
            }
        }
        
        // Combine and minify JavaScript files
        $this->combineAndMinifyJS($wp_scripts);
    }
    
    /**
     * Extract critical CSS for above-the-fold content
     * 
     * @param string $handle Style handle
     * @param object $style Style object
     */
    private function extractCriticalCSS($handle, $style) {
        $cache_key = 'critical_css_' . $handle . '_' . $this->asset_version;
        $critical_css = get_transient($cache_key);
        
        if ($critical_css === false) {
            $file_path = $this->getLocalFilePath($style->src);
            
            if ($file_path && file_exists($file_path)) {
                $css_content = file_get_contents($file_path);
                
                // Extract critical CSS rules (simplified approach)
                $critical_css = $this->extractCriticalRules($css_content);
                
                // Cache for 24 hours
                set_transient($cache_key, $critical_css, DAY_IN_SECONDS);
            }
        }
        
        if ($critical_css) {
            $this->critical_css_cache[$handle] = $critical_css;
            
            // Dequeue the original style to prevent duplicate loading
            wp_dequeue_style($handle);
        }
    }
    
    /**
     * Extract critical CSS rules from full CSS content
     * 
     * @param string $css_content Full CSS content
     * @return string Critical CSS rules
     */
    private function extractCriticalRules($css_content) {
        // Critical selectors that should be inlined
        $critical_selectors = array(
            'body', 'html', 'header', 'nav', '.navbar', '.container',
            '.row', '.col-', 'h1', 'h2', 'h3', '.btn', '.form-control',
            '.hero', '.banner', '.above-fold', '.critical'
        );
        
        $critical_css = '';
        $lines = explode("\n", $css_content);
        $in_critical_rule = false;
        $brace_count = 0;
        $current_rule = '';
        
        foreach ($lines as $line) {
            $line = trim($line);
            
            if (empty($line) || strpos($line, '/*') === 0) {
                continue;
            }
            
            // Check if line contains critical selector
            if (!$in_critical_rule) {
                foreach ($critical_selectors as $selector) {
                    if (strpos($line, $selector) !== false) {
                        $in_critical_rule = true;
                        break;
                    }
                }
            }
            
            if ($in_critical_rule) {
                $current_rule .= $line . "\n";
                
                // Count braces to determine rule end
                $brace_count += substr_count($line, '{') - substr_count($line, '}');
                
                if ($brace_count === 0 && strpos($line, '}') !== false) {
                    $critical_css .= $current_rule;
                    $current_rule = '';
                    $in_critical_rule = false;
                }
            }
        }
        
        return $this->minifyCSS($critical_css);
    }
    
    /**
     * Combine and minify CSS files
     * 
     * @param array $handles Array of style handles
     * @param WP_Styles $wp_styles WordPress styles object
     */
    private function combineAndMinifyCSS($handles, $wp_styles) {
        $cache_key = 'combined_css_' . md5(implode('_', $handles)) . '_' . $this->asset_version;
        $cached_file = $this->cache_dir . '/' . $cache_key . '.css';
        $cached_url = $this->cache_url . '/' . $cache_key . '.css';
        
        if (!file_exists($cached_file)) {
            $combined_css = '';
            
            foreach ($handles as $handle) {
                if (!isset($wp_styles->registered[$handle])) {
                    continue;
                }
                
                $style = $wp_styles->registered[$handle];
                $file_path = $this->getLocalFilePath($style->src);
                
                if ($file_path && file_exists($file_path)) {
                    $css_content = file_get_contents($file_path);
                    
                    // Fix relative URLs in CSS
                    $css_content = $this->fixRelativeUrls($css_content, dirname($style->src));
                    
                    $combined_css .= "/* {$handle} */\n" . $css_content . "\n\n";
                    
                    // Dequeue original style
                    wp_dequeue_style($handle);
                }
            }
            
            // Minify combined CSS
            $minified_css = $this->minifyCSS($combined_css);
            
            // Save to cache
            file_put_contents($cached_file, $minified_css);
        } else {
            // Dequeue original styles if cached file exists
            foreach ($handles as $handle) {
                wp_dequeue_style($handle);
            }
        }
        
        // Enqueue combined and minified CSS
        wp_enqueue_style('glauss-combined-css', $cached_url, array(), $this->asset_version);
    }
    
    /**
     * Combine and minify JavaScript files
     * 
     * @param WP_Scripts $wp_scripts WordPress scripts object
     */
    private function combineAndMinifyJS($wp_scripts) {
        $combinable_scripts = array();
        
        foreach ($wp_scripts->queue as $handle) {
            if (!isset($wp_scripts->registered[$handle])) {
                continue;
            }
            
            $script = $wp_scripts->registered[$handle];
            
            // Skip jQuery and other critical scripts
            if (in_array($handle, array('jquery-core', 'jquery-migrate', 'jquery'))) {
                continue;
            }
            
            // Skip external scripts
            if ($this->isExternalUrl($script->src)) {
                continue;
            }
            
            $combinable_scripts[] = $handle;
        }
        
        if (!empty($combinable_scripts)) {
            $cache_key = 'combined_js_' . md5(implode('_', $combinable_scripts)) . '_' . $this->asset_version;
            $cached_file = $this->cache_dir . '/' . $cache_key . '.js';
            $cached_url = $this->cache_url . '/' . $cache_key . '.js';
            
            if (!file_exists($cached_file)) {
                $combined_js = '';
                
                foreach ($combinable_scripts as $handle) {
                    $script = $wp_scripts->registered[$handle];
                    $file_path = $this->getLocalFilePath($script->src);
                    
                    if ($file_path && file_exists($file_path)) {
                        $js_content = file_get_contents($file_path);
                        $combined_js .= "/* {$handle} */\n" . $js_content . "\n;\n";
                        
                        // Dequeue original script
                        wp_dequeue_script($handle);
                    }
                }
                
                // Minify combined JavaScript
                $minified_js = $this->minifyJS($combined_js);
                
                // Save to cache
                file_put_contents($cached_file, $minified_js);
            } else {
                // Dequeue original scripts if cached file exists
                foreach ($combinable_scripts as $handle) {
                    wp_dequeue_script($handle);
                }
            }
            
            // Enqueue combined and minified JavaScript
            wp_enqueue_script('glauss-combined-js', $cached_url, array('jquery'), $this->asset_version, true);
        }
    }
    
    /**
     * Inline critical CSS in the head
     */
    public function inlineCriticalCSS() {
        // Feature flag: only inline when enabled
        if (!$this->isEnabled()) {
            return;
        }
        if (!empty($this->critical_css_cache)) {
            echo "<style id='glauss-critical-css'>\n";
            foreach ($this->critical_css_cache as $handle => $css) {
                echo "/* Critical CSS for {$handle} */\n";
                echo $css . "\n";
            }
            echo "</style>\n";
        }
    }
    
    /**
     * Load non-critical assets asynchronously
     */
    public function loadNonCriticalAssets() {
        // Feature flag: only output loader when enabled
        if (!$this->isEnabled()) {
            return;
        }
        ?>
        <script>
        // Load non-critical CSS asynchronously
        function loadCSS(href) {
            var link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = href;
            document.head.appendChild(link);
        }
        
        // Load when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                // Add any non-critical CSS loading here
            });
        }
        </script>
        <?php
    }

    /**
     * Determine if optimization is enabled via settings
     *
     * @return bool
     */
    private function isEnabled() {
        return (bool) get_option('glauss_enable_asset_optimization', false);
    }
    
    /**
     * Minify CSS content
     * 
     * @param string $css CSS content to minify
     * @return string Minified CSS
     */
    private function minifyCSS($css) {
        // Remove comments
        $css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
        
        // Remove whitespace
        $css = str_replace(array("\r\n", "\r", "\n", "\t", '  ', '    ', '    '), '', $css);
        
        // Remove unnecessary spaces
        $css = preg_replace('/\s+/', ' ', $css);
        $css = str_replace(array(' {', '{ ', ' }', '} ', ': ', ' :', '; ', ' ;'), array('{', '{', '}', '}', ':', ':', ';', ';'), $css);
        
        return trim($css);
    }
    
    /**
     * Minify JavaScript content
     * 
     * @param string $js JavaScript content to minify
     * @return string Minified JavaScript
     */
    private function minifyJS($js) {
        // Remove single-line comments (but preserve URLs)
        $js = preg_replace('/(?<!:)\/\/.*$/m', '', $js);
        
        // Remove multi-line comments
        $js = preg_replace('/\/\*[\s\S]*?\*\//', '', $js);
        
        // Remove extra whitespace
        $js = preg_replace('/\s+/', ' ', $js);
        
        // Remove spaces around operators and punctuation
        $js = str_replace(array(' = ', ' + ', ' - ', ' * ', ' / ', ' == ', ' != ', ' < ', ' > ', ' <= ', ' >= '), 
                          array('=', '+', '-', '*', '/', '==', '!=', '<', '>', '<=', '>='), $js);
        
        return trim($js);
    }
    
    /**
     * Fix relative URLs in CSS content
     * 
     * @param string $css CSS content
     * @param string $base_path Base path for relative URLs
     * @return string CSS with fixed URLs
     */
    private function fixRelativeUrls($css, $base_path) {
        return preg_replace_callback('/url\([\'"]?([^\'")]+)[\'"]?\)/', function($matches) use ($base_path) {
            $url = $matches[1];
            
            // Skip absolute URLs and data URIs
            if (strpos($url, 'http') === 0 || strpos($url, 'data:') === 0 || strpos($url, '/') === 0) {
                return $matches[0];
            }
            
            // Convert relative URL to absolute
            $absolute_url = rtrim($base_path, '/') . '/' . ltrim($url, '/');
            return 'url(' . $absolute_url . ')';
        }, $css);
    }
    
    /**
     * Check if URL is external
     * 
     * @param string $url URL to check
     * @return bool True if external, false if local
     */
    private function isExternalUrl($url) {
        $site_url = site_url();
        return strpos($url, 'http') === 0 && strpos($url, $site_url) !== 0;
    }
    
    /**
     * Get local file path from URL
     * 
     * @param string $url Asset URL
     * @return string|false Local file path or false if not found
     */
    private function getLocalFilePath($url) {
        $site_url = site_url();
        
        if (strpos($url, $site_url) === 0) {
            $relative_path = str_replace($site_url, '', $url);
            return ABSPATH . ltrim($relative_path, '/');
        }
        
        return false;
    }
    
    /**
     * Clear asset cache
     */
    public function clearAssetCache() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        
        // Clear cache directory
        $files = glob($this->cache_dir . '/*');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
        
        // Clear transients
        global $wpdb;
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_critical_css_%'");
        $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_critical_css_%'");
        
        // Update asset version
        update_option('glauss_asset_version', time());
        
        wp_redirect(admin_url('admin.php?page=glauss-performance&cache_cleared=1'));
        exit;
    }
    
    /**
     * Register admin settings
     */
    public function registerSettings() {
        register_setting('glauss_performance', 'glauss_enable_asset_optimization');
        register_setting('glauss_performance', 'glauss_critical_css_handles');
        register_setting('glauss_performance', 'glauss_async_scripts');
    }
    
    /**
     * Implementation of PerformanceInterface methods
     */
    
    /**
     * Optimize assets
     * 
     * @param array $assets Array of assets to optimize
     * @return array Optimized assets
     */
    public function optimizeAssets($assets) {
        $optimized = array();
        
        foreach ($assets as $asset) {
            if (isset($asset['type']) && $asset['type'] === 'css') {
                $optimized[] = array(
                    'content' => $this->minifyCSS($asset['content']),
                    'type' => 'css',
                    'handle' => $asset['handle']
                );
            } elseif (isset($asset['type']) && $asset['type'] === 'js') {
                $optimized[] = array(
                    'content' => $this->minifyJS($asset['content']),
                    'type' => 'js',
                    'handle' => $asset['handle']
                );
            }
        }
        
        return $optimized;
    }
    
    /**
     * Cache content (not used in this context but required by interface)
     * 
     * @param mixed $content Content to cache
     * @param string $key Cache key
     * @param int $expiry Cache expiry time
     * @return bool Success status
     */
    public function cacheContent($content, $key, $expiry) {
        return set_transient($key, $content, $expiry);
    }
    
    /**
     * Measure performance (basic implementation)
     * 
     * @param string $metric Metric to measure
     * @return mixed Metric value
     */
    public function measurePerformance($metric) {
        switch ($metric) {
            case 'cache_size':
                return $this->getCacheSize();
            case 'optimized_files':
                return count(glob($this->cache_dir . '/*'));
            default:
                return null;
        }
    }
    
    /**
     * Get cache directory size
     * 
     * @return int Cache size in bytes
     */
    private function getCacheSize() {
        $size = 0;
        $files = glob($this->cache_dir . '/*');
        
        foreach ($files as $file) {
            if (is_file($file)) {
                $size += filesize($file);
            }
        }
        
        return $size;
    }
}