<?php

namespace GlaussChild\Performance;

/**
 * ImageOptimizer Class
 * 
 * Handles image optimization, format conversion (WebP/AVIF), and lazy loading
 * 
 * @package GlaussChild\Performance
 * @since 1.0.0
 */
class ImageOptimizer implements PerformanceInterface {
    
    /**
     * Singleton instance
     * 
     * @var ImageOptimizer|null
     */
    private static $instance = null;
    
    /**
     * Optimized images cache directory
     * 
     * @var string
     */
    private $cache_dir;
    
    /**
     * Optimized images cache URL
     * 
     * @var string
     */
    private $cache_url;
    
    /**
     * Supported image formats for conversion
     * 
     * @var array
     */
    private $supported_formats = array('jpeg', 'jpg', 'png', 'gif');
    
    /**
     * WebP support flag
     * 
     * @var bool
     */
    private $webp_supported;
    
    /**
     * AVIF support flag
     * 
     * @var bool
     */
    private $avif_supported;
    
    /**
     * Get singleton instance
     * 
     * @return ImageOptimizer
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
        $this->checkFormatSupport();
    }
    
    /**
     * Initialize the image optimizer
     */
    public function init() {
        // Hook into WordPress image processing
        add_filter('wp_generate_attachment_metadata', array($this, 'generateOptimizedVersions'), 10, 2);
        add_filter('wp_get_attachment_image_src', array($this, 'serveOptimizedImage'), 10, 4);
        add_filter('the_content', array($this, 'addLazyLoadingToImages'), 20);
        add_filter('post_thumbnail_html', array($this, 'addLazyLoadingToThumbnails'), 10, 5);
        
        // Add WebP/AVIF support to WordPress
        add_filter('wp_check_filetype_and_ext', array($this, 'addWebpAvifSupport'), 10, 4);
        add_filter('upload_mimes', array($this, 'addWebpAvifMimes'));
        
        // Enqueue lazy loading script
        add_action('wp_enqueue_scripts', array($this, 'enqueueLazyLoadingScript'));
        
        // Admin hooks
        add_action('admin_init', array($this, 'registerSettings'));
        add_action('wp_ajax_optimize_existing_images', array($this, 'optimizeExistingImages'));
    }
    
    /**
     * Setup cache directory for optimized images
     */
    private function setupCacheDirectory() {
        $upload_dir = wp_upload_dir();
        $this->cache_dir = $upload_dir['basedir'] . '/glauss-optimized-images';
        $this->cache_url = $upload_dir['baseurl'] . '/glauss-optimized-images';
        
        if (!file_exists($this->cache_dir)) {
            wp_mkdir_p($this->cache_dir);
            
            // Create .htaccess for proper image serving
            $htaccess_content = "
# Image Optimization Cache Headers
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpeg \"access plus 1 year\"
    ExpiresByType image/png \"access plus 1 year\"
    ExpiresByType image/gif \"access plus 1 year\"
    ExpiresByType image/webp \"access plus 1 year\"
    ExpiresByType image/avif \"access plus 1 year\"
</IfModule>

<IfModule mod_headers.c>
    Header set Cache-Control \"public, max-age=31536000\"
    Header set Vary \"Accept\"
</IfModule>

# WebP/AVIF serving based on browser support
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Serve AVIF if supported
    RewriteCond %{HTTP_ACCEPT} image/avif
    RewriteCond %{REQUEST_FILENAME} \.(jpe?g|png)$
    RewriteCond %{REQUEST_FILENAME}\.avif -f
    RewriteRule ^(.+)\.(jpe?g|png)$ $1.$2.avif [T=image/avif,E=avif:1,L]
    
    # Serve WebP if supported and AVIF not available
    RewriteCond %{HTTP_ACCEPT} image/webp
    RewriteCond %{REQUEST_FILENAME} \.(jpe?g|png)$
    RewriteCond %{REQUEST_FILENAME}\.webp -f
    RewriteRule ^(.+)\.(jpe?g|png)$ $1.$2.webp [T=image/webp,E=webp:1,L]
</IfModule>
";
            file_put_contents($this->cache_dir . '/.htaccess', $htaccess_content);
        }
    }
    
    /**
     * Check server support for WebP and AVIF formats
     */
    private function checkFormatSupport() {
        $this->webp_supported = function_exists('imagewebp') && function_exists('imagecreatefromwebp');
        $this->avif_supported = function_exists('imageavif') && function_exists('imagecreatefromavif');
    }
    
    /**
     * Generate optimized versions of uploaded images
     * 
     * @param array $metadata Image metadata
     * @param int $attachment_id Attachment ID
     * @return array Modified metadata
     */
    public function generateOptimizedVersions($metadata, $attachment_id) {
        if (!isset($metadata['file'])) {
            return $metadata;
        }
        
        $upload_dir = wp_upload_dir();
        $original_file = $upload_dir['basedir'] . '/' . $metadata['file'];
        
        if (!file_exists($original_file)) {
            return $metadata;
        }
        
        // Generate optimized versions
        $this->createOptimizedVersions($original_file, $attachment_id);
        
        // Generate optimized versions for all sizes
        if (isset($metadata['sizes']) && is_array($metadata['sizes'])) {
            foreach ($metadata['sizes'] as $size => $size_data) {
                $size_file = dirname($original_file) . '/' . $size_data['file'];
                if (file_exists($size_file)) {
                    $this->createOptimizedVersions($size_file, $attachment_id, $size);
                }
            }
        }
        
        return $metadata;
    }
    
    /**
     * Create optimized versions (WebP/AVIF) of an image
     * 
     * @param string $file_path Path to original image
     * @param int $attachment_id Attachment ID
     * @param string $size Image size name (optional)
     * @return bool Success status
     */
    private function createOptimizedVersions($file_path, $attachment_id, $size = 'full') {
        $file_info = pathinfo($file_path);
        $extension = strtolower($file_info['extension']);
        
        if (!in_array($extension, $this->supported_formats)) {
            return false;
        }
        
        // Create cache subdirectory
        $cache_subdir = $this->cache_dir . '/' . $attachment_id;
        if (!file_exists($cache_subdir)) {
            wp_mkdir_p($cache_subdir);
        }
        
        $base_filename = $file_info['filename'] . ($size !== 'full' ? '-' . $size : '');
        
        // Load original image
        $image_resource = $this->loadImageResource($file_path, $extension);
        if (!$image_resource) {
            return false;
        }
        
        $success = true;
        
        // Generate WebP version
        if ($this->webp_supported) {
            $webp_path = $cache_subdir . '/' . $base_filename . '.webp';
            if (!file_exists($webp_path)) {
                $webp_success = imagewebp($image_resource, $webp_path, 85);
                if (!$webp_success) {
                    $success = false;
                }
            }
        }
        
        // Generate AVIF version
        if ($this->avif_supported) {
            $avif_path = $cache_subdir . '/' . $base_filename . '.avif';
            if (!file_exists($avif_path)) {
                $avif_success = imageavif($image_resource, $avif_path, 85);
                if (!$avif_success) {
                    $success = false;
                }
            }
        }
        
        // Generate optimized original format
        $optimized_path = $cache_subdir . '/' . $base_filename . '.' . $extension;
        if (!file_exists($optimized_path)) {
            $this->saveOptimizedImage($image_resource, $optimized_path, $extension);
        }
        
        imagedestroy($image_resource);
        
        return $success;
    }
    
    /**
     * Load image resource from file
     * 
     * @param string $file_path Path to image file
     * @param string $extension File extension
     * @return resource|false Image resource or false on failure
     */
    private function loadImageResource($file_path, $extension) {
        switch ($extension) {
            case 'jpeg':
            case 'jpg':
                return imagecreatefromjpeg($file_path);
            case 'png':
                return imagecreatefrompng($file_path);
            case 'gif':
                return imagecreatefromgif($file_path);
            case 'webp':
                return $this->webp_supported ? imagecreatefromwebp($file_path) : false;
            case 'avif':
                return $this->avif_supported ? imagecreatefromavif($file_path) : false;
            default:
                return false;
        }
    }
    
    /**
     * Save optimized image with compression
     * 
     * @param resource $image_resource Image resource
     * @param string $output_path Output file path
     * @param string $format Output format
     * @return bool Success status
     */
    private function saveOptimizedImage($image_resource, $output_path, $format) {
        switch ($format) {
            case 'jpeg':
            case 'jpg':
                return imagejpeg($image_resource, $output_path, 85);
            case 'png':
                // Enable PNG compression
                imagesavealpha($image_resource, true);
                return imagepng($image_resource, $output_path, 6);
            case 'gif':
                return imagegif($image_resource, $output_path);
            case 'webp':
                return $this->webp_supported ? imagewebp($image_resource, $output_path, 85) : false;
            case 'avif':
                return $this->avif_supported ? imageavif($image_resource, $output_path, 85) : false;
            default:
                return false;
        }
    }
    
    /**
     * Serve optimized image based on browser support
     * 
     * @param array $image Image data array
     * @param int $attachment_id Attachment ID
     * @param string $size Image size
     * @param bool $icon Whether the image should be treated as an icon
     * @return array Modified image data
     */
    public function serveOptimizedImage($image, $attachment_id, $size, $icon) {
        if (!$image || $icon) {
            return $image;
        }
        
        $optimized_url = $this->getOptimizedImageUrl($attachment_id, $size);
        
        if ($optimized_url) {
            $image[0] = $optimized_url;
        }
        
        return $image;
    }
    
    /**
     * Get optimized image URL based on browser support
     * 
     * @param int $attachment_id Attachment ID
     * @param string $size Image size
     * @return string|false Optimized image URL or false if not available
     */
    private function getOptimizedImageUrl($attachment_id, $size) {
        $cache_subdir = $this->cache_url . '/' . $attachment_id;
        $metadata = wp_get_attachment_metadata($attachment_id);
        
        if (!$metadata) {
            return false;
        }
        
        // Determine base filename
        if ($size === 'full') {
            $original_file = $metadata['file'];
            $file_info = pathinfo($original_file);
            $base_filename = $file_info['filename'];
        } else {
            if (!isset($metadata['sizes'][$size])) {
                return false;
            }
            $size_data = $metadata['sizes'][$size];
            $file_info = pathinfo($size_data['file']);
            $base_filename = $file_info['filename'];
        }
        
        // Check browser support and return appropriate format
        if ($this->browserSupportsAvif() && $this->avif_supported) {
            $avif_url = $cache_subdir . '/' . $base_filename . '.avif';
            if ($this->urlExists($avif_url)) {
                return $avif_url;
            }
        }
        
        if ($this->browserSupportsWebp() && $this->webp_supported) {
            $webp_url = $cache_subdir . '/' . $base_filename . '.webp';
            if ($this->urlExists($webp_url)) {
                return $webp_url;
            }
        }
        
        // Fallback to optimized original format
        $original_extension = $file_info['extension'] ?? 'jpg';
        $optimized_url = $cache_subdir . '/' . $base_filename . '.' . $original_extension;
        
        if ($this->urlExists($optimized_url)) {
            return $optimized_url;
        }
        
        return false;
    }
    
    /**
     * Check if browser supports AVIF format
     * 
     * @return bool True if AVIF is supported
     */
    private function browserSupportsAvif() {
        return isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'image/avif') !== false;
    }
    
    /**
     * Check if browser supports WebP format
     * 
     * @return bool True if WebP is supported
     */
    private function browserSupportsWebp() {
        return isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'image/webp') !== false;
    }
    
    /**
     * Check if URL exists (simplified check)
     * 
     * @param string $url URL to check
     * @return bool True if URL exists
     */
    private function urlExists($url) {
        $file_path = str_replace($this->cache_url, $this->cache_dir, $url);
        return file_exists($file_path);
    }
    
    /**
     * Add lazy loading to images in content
     * 
     * @param string $content Post content
     * @return string Modified content with lazy loading
     */
    public function addLazyLoadingToImages($content) {
        if (is_admin() || is_feed() || wp_doing_ajax()) {
            return $content;
        }
        
        // Add lazy loading attributes to img tags
        $content = preg_replace_callback(
            '/<img([^>]+?)src=[\'"]?([^\'"\s>]+)[\'"]?([^>]*)>/i',
            array($this, 'addLazyLoadingAttributes'),
            $content
        );
        
        return $content;
    }
    
    /**
     * Add lazy loading to post thumbnails
     * 
     * @param string $html Post thumbnail HTML
     * @param int $post_id Post ID
     * @param int $post_thumbnail_id Thumbnail attachment ID
     * @param string $size Image size
     * @param array $attr Image attributes
     * @return string Modified HTML with lazy loading
     */
    public function addLazyLoadingToThumbnails($html, $post_id, $post_thumbnail_id, $size, $attr) {
        if (is_admin() || is_feed()) {
            return $html;
        }
        
        return preg_replace_callback(
            '/<img([^>]+?)src=[\'"]?([^\'"\s>]+)[\'"]?([^>]*)>/i',
            array($this, 'addLazyLoadingAttributes'),
            $html
        );
    }
    
    /**
     * Add lazy loading attributes to image tag
     * 
     * @param array $matches Regex matches
     * @return string Modified image tag
     */
    private function addLazyLoadingAttributes($matches) {
        $before_src = $matches[1];
        $src = $matches[2];
        $after_src = $matches[3];
        
        // Skip if already has lazy loading or is above the fold
        if (strpos($before_src . $after_src, 'loading=') !== false ||
            strpos($before_src . $after_src, 'data-src=') !== false ||
            strpos($before_src . $after_src, 'skip-lazy') !== false) {
            return $matches[0];
        }
        
        // Create placeholder image (1x1 transparent pixel)
        $placeholder = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1 1"%3E%3C/svg%3E';
        
        // Build new image tag with lazy loading
        $new_img = '<img' . $before_src . 
                   'src="' . $placeholder . '" ' .
                   'data-src="' . $src . '" ' .
                   'loading="lazy" ' .
                   'class="lazy-load" ' .
                   $after_src . '>';
        
        return $new_img;
    }
    
    /**
     * Enqueue lazy loading JavaScript
     */
    public function enqueueLazyLoadingScript() {
        if (is_admin()) {
            return;
        }
        
        wp_enqueue_script(
            'glauss-lazy-loading',
            get_stylesheet_directory_uri() . '/assets/js/lazy-loading.js',
            array(),
            wp_get_theme()->get('Version'),
            true
        );
        
        // Add inline script for immediate execution
        wp_add_inline_script('glauss-lazy-loading', $this->getLazyLoadingScript(), 'before');
    }
    
    /**
     * Get lazy loading JavaScript code
     * 
     * @return string JavaScript code
     */
    private function getLazyLoadingScript() {
        return "
        (function() {
            'use strict';
            
            // Intersection Observer for lazy loading
            if ('IntersectionObserver' in window) {
                const lazyImages = document.querySelectorAll('img.lazy-load');
                
                const imageObserver = new IntersectionObserver(function(entries, observer) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.classList.remove('lazy-load');
                            img.classList.add('lazy-loaded');
                            imageObserver.unobserve(img);
                        }
                    });
                }, {
                    rootMargin: '50px 0px',
                    threshold: 0.01
                });
                
                lazyImages.forEach(function(img) {
                    imageObserver.observe(img);
                });
            } else {
                // Fallback for browsers without Intersection Observer
                const lazyImages = document.querySelectorAll('img.lazy-load');
                lazyImages.forEach(function(img) {
                    img.src = img.dataset.src;
                    img.classList.remove('lazy-load');
                    img.classList.add('lazy-loaded');
                });
            }
        })();
        ";
    }
    
    /**
     * Add WebP and AVIF support to WordPress
     * 
     * @param array $data File data
     * @param string $file File path
     * @param string $filename File name
     * @param array $mimes Allowed mime types
     * @return array Modified file data
     */
    public function addWebpAvifSupport($data, $file, $filename, $mimes) {
        $filetype = wp_check_filetype($filename, $mimes);
        
        if ($filetype['ext'] === 'webp') {
            $data['ext'] = 'webp';
            $data['type'] = 'image/webp';
        } elseif ($filetype['ext'] === 'avif') {
            $data['ext'] = 'avif';
            $data['type'] = 'image/avif';
        }
        
        return $data;
    }
    
    /**
     * Add WebP and AVIF mime types
     * 
     * @param array $mimes Existing mime types
     * @return array Modified mime types
     */
    public function addWebpAvifMimes($mimes) {
        $mimes['webp'] = 'image/webp';
        $mimes['avif'] = 'image/avif';
        return $mimes;
    }
    
    /**
     * Optimize existing images in the media library
     */
    public function optimizeExistingImages() {
        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized');
        }
        
        $batch_size = 10;
        $offset = intval($_POST['offset'] ?? 0);
        
        $attachments = get_posts(array(
            'post_type' => 'attachment',
            'post_mime_type' => 'image',
            'posts_per_page' => $batch_size,
            'offset' => $offset,
            'post_status' => 'inherit'
        ));
        
        $processed = 0;
        foreach ($attachments as $attachment) {
            $metadata = wp_get_attachment_metadata($attachment->ID);
            if ($metadata) {
                $this->generateOptimizedVersions($metadata, $attachment->ID);
                $processed++;
            }
        }
        
        wp_send_json_success(array(
            'processed' => $processed,
            'offset' => $offset + $batch_size,
            'has_more' => count($attachments) === $batch_size
        ));
    }
    
    /**
     * Register admin settings
     */
    public function registerSettings() {
        register_setting('glauss_performance', 'glauss_enable_image_optimization');
        register_setting('glauss_performance', 'glauss_enable_lazy_loading');
        register_setting('glauss_performance', 'glauss_webp_quality');
        register_setting('glauss_performance', 'glauss_avif_quality');
    }
    
    /**
     * Implementation of PerformanceInterface methods
     */
    
    /**
     * Optimize assets (images in this case)
     * 
     * @param array $assets Array of image assets to optimize
     * @return array Optimized assets information
     */
    public function optimizeAssets($assets) {
        $optimized = array();
        
        foreach ($assets as $asset) {
            if (isset($asset['type']) && $asset['type'] === 'image') {
                $attachment_id = $asset['attachment_id'] ?? 0;
                $size = $asset['size'] ?? 'full';
                
                if ($attachment_id) {
                    $optimized_url = $this->getOptimizedImageUrl($attachment_id, $size);
                    $optimized[] = array(
                        'attachment_id' => $attachment_id,
                        'size' => $size,
                        'optimized_url' => $optimized_url,
                        'formats_available' => $this->getAvailableFormats($attachment_id, $size)
                    );
                }
            }
        }
        
        return $optimized;
    }
    
    /**
     * Cache content (not directly applicable for images, but required by interface)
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
     * Measure performance metrics
     * 
     * @param string $metric Metric to measure
     * @return mixed Metric value
     */
    public function measurePerformance($metric) {
        switch ($metric) {
            case 'optimized_images_count':
                return $this->getOptimizedImagesCount();
            case 'cache_size':
                return $this->getCacheSize();
            case 'webp_support':
                return $this->webp_supported;
            case 'avif_support':
                return $this->avif_supported;
            default:
                return null;
        }
    }
    
    /**
     * Get available formats for an image
     * 
     * @param int $attachment_id Attachment ID
     * @param string $size Image size
     * @return array Available formats
     */
    private function getAvailableFormats($attachment_id, $size) {
        $formats = array('original');
        $cache_subdir = $this->cache_dir . '/' . $attachment_id;
        
        if (!file_exists($cache_subdir)) {
            return $formats;
        }
        
        $metadata = wp_get_attachment_metadata($attachment_id);
        if (!$metadata) {
            return $formats;
        }
        
        // Determine base filename
        if ($size === 'full') {
            $original_file = $metadata['file'];
            $file_info = pathinfo($original_file);
            $base_filename = $file_info['filename'];
        } else {
            if (!isset($metadata['sizes'][$size])) {
                return $formats;
            }
            $size_data = $metadata['sizes'][$size];
            $file_info = pathinfo($size_data['file']);
            $base_filename = $file_info['filename'];
        }
        
        // Check for WebP
        if (file_exists($cache_subdir . '/' . $base_filename . '.webp')) {
            $formats[] = 'webp';
        }
        
        // Check for AVIF
        if (file_exists($cache_subdir . '/' . $base_filename . '.avif')) {
            $formats[] = 'avif';
        }
        
        return $formats;
    }
    
    /**
     * Get count of optimized images
     * 
     * @return int Number of optimized images
     */
    private function getOptimizedImagesCount() {
        if (!file_exists($this->cache_dir)) {
            return 0;
        }
        
        $count = 0;
        $directories = glob($this->cache_dir . '/*', GLOB_ONLYDIR);
        
        foreach ($directories as $dir) {
            $files = glob($dir . '/*');
            $count += count($files);
        }
        
        return $count;
    }
    
    /**
     * Get cache directory size
     * 
     * @return int Cache size in bytes
     */
    private function getCacheSize() {
        if (!file_exists($this->cache_dir)) {
            return 0;
        }
        
        $size = 0;
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($this->cache_dir, \RecursiveDirectoryIterator::SKIP_DOTS)
        );
        
        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $size += $file->getSize();
            }
        }
        
        return $size;
    }
}