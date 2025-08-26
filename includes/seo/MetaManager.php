<?php

namespace GlaussChild\SEO;

/**
 * MetaManager class for dynamic meta tag generation
 * Handles unique title and description generation, OpenGraph, Twitter Cards, and canonical URLs
 */
class MetaManager implements SEOInterface {
    
    private static $instance = null;
    private $meta_tags = array();
    private $canonical_url = '';
    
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
        // Initialize hooks
        add_action('wp_head', array($this, 'outputMetaTags'), 1);
        add_action('wp_head', array($this, 'outputCanonicalUrl'), 2);
        add_filter('wp_title', array($this, 'filterTitle'), 10, 2);
    }
    
    /**
     * Initialize the meta manager
     */
    public function init() {
        // Generate meta tags for current page
        $this->generateCurrentPageMeta();
    }
    
    /**
     * Generate meta tags for content
     * 
     * @param mixed $content The content to generate meta tags for
     * @return array Generated meta tags
     */
    public function generateMetaTags($content) {
        global $post, $wp_query;
        
        $meta_tags = array();
        
        // Determine page type and generate appropriate meta tags
        if (is_home() || is_front_page()) {
            $meta_tags = $this->generateHomeMeta();
        } elseif (is_single() || is_page()) {
            $meta_tags = $this->generatePostMeta($post);
        } elseif (is_category()) {
            $meta_tags = $this->generateCategoryMeta();
        } elseif (is_tag()) {
            $meta_tags = $this->generateTagMeta();
        } elseif (is_author()) {
            $meta_tags = $this->generateAuthorMeta();
        } elseif (function_exists('is_shop') && is_shop()) {
            $meta_tags = $this->generateShopMeta();
        } elseif (function_exists('is_product') && is_product()) {
            $meta_tags = $this->generateProductMeta($post);
        } elseif (function_exists('is_product_category') && is_product_category()) {
            $meta_tags = $this->generateProductCategoryMeta();
        } elseif (is_search()) {
            $meta_tags = $this->generateSearchMeta();
        } elseif (is_404()) {
            $meta_tags = $this->generate404Meta();
        } else {
            $meta_tags = $this->generateDefaultMeta();
        }
        
        // Add OpenGraph and Twitter Card meta tags
        $meta_tags = array_merge($meta_tags, $this->generateOpenGraphMeta($content));
        $meta_tags = array_merge($meta_tags, $this->generateTwitterCardMeta($content));
        
        return $meta_tags;
    }
    
    /**
     * Generate meta tags for home page
     */
    private function generateHomeMeta() {
        $site_name = get_bloginfo('name');
        $site_description = get_bloginfo('description');
        
        return array(
            'title' => $site_name . ' - ' . $site_description,
            'description' => $site_description,
            'keywords' => 'ecommerce, online store, fashion, streetwear, clothing',
            'robots' => 'index, follow'
        );
    }
    
    /**
     * Generate meta tags for posts and pages
     */
    private function generatePostMeta($post) {
        if (!$post) return array();
        
        $title = get_the_title($post->ID);
        $excerpt = $this->generateExcerpt($post);
        $keywords = $this->generateKeywords($post);
        
        return array(
            'title' => $title . ' - ' . get_bloginfo('name'),
            'description' => $excerpt,
            'keywords' => $keywords,
            'robots' => 'index, follow',
            'author' => get_the_author_meta('display_name', $post->post_author)
        );
    }
    
    /**
     * Generate meta tags for WooCommerce products
     */
    private function generateProductMeta($post) {
        if (!$post || !function_exists('wc_get_product')) return array();
        
        $product = wc_get_product($post->ID);
        if (!$product) return array();
        
        $title = $product->get_name();
        $description = $this->generateProductDescription($product);
        $keywords = $this->generateProductKeywords($product);
        
        return array(
            'title' => $title . ' - ' . get_bloginfo('name'),
            'description' => $description,
            'keywords' => $keywords,
            'robots' => 'index, follow',
            'product:price:amount' => $product->get_price(),
            'product:price:currency' => get_woocommerce_currency(),
            'product:availability' => $product->is_in_stock() ? 'in stock' : 'out of stock'
        );
    }
    
    /**
     * Generate meta tags for shop page
     */
    private function generateShopMeta() {
        return array(
            'title' => 'Shop - ' . get_bloginfo('name'),
            'description' => 'Browse our collection of premium streetwear and fashion items. Quality clothing and accessories for the modern lifestyle.',
            'keywords' => 'shop, ecommerce, fashion, streetwear, clothing, accessories',
            'robots' => 'index, follow'
        );
    }
    
    /**
     * Generate meta tags for product categories
     */
    private function generateProductCategoryMeta() {
        $term = get_queried_object();
        if (!$term) return array();
        
        $title = $term->name;
        $description = $term->description ?: 'Browse our ' . strtolower($term->name) . ' collection. Quality products at great prices.';
        
        return array(
            'title' => $title . ' - ' . get_bloginfo('name'),
            'description' => $description,
            'keywords' => $term->name . ', products, ecommerce, shop',
            'robots' => 'index, follow'
        );
    }
    
    /**
     * Generate meta tags for categories
     */
    private function generateCategoryMeta() {
        $category = get_queried_object();
        if (!$category) return array();
        
        return array(
            'title' => $category->name . ' - ' . get_bloginfo('name'),
            'description' => $category->description ?: 'Articles in the ' . $category->name . ' category.',
            'keywords' => $category->name . ', blog, articles',
            'robots' => 'index, follow'
        );
    }
    
    /**
     * Generate meta tags for tags
     */
    private function generateTagMeta() {
        $tag = get_queried_object();
        if (!$tag) return array();
        
        return array(
            'title' => $tag->name . ' - ' . get_bloginfo('name'),
            'description' => 'Posts tagged with ' . $tag->name,
            'keywords' => $tag->name . ', blog, articles',
            'robots' => 'index, follow'
        );
    }
    
    /**
     * Generate meta tags for author pages
     */
    private function generateAuthorMeta() {
        $author = get_queried_object();
        if (!$author) return array();
        
        return array(
            'title' => 'Author: ' . $author->display_name . ' - ' . get_bloginfo('name'),
            'description' => 'Posts by ' . $author->display_name,
            'keywords' => $author->display_name . ', author, blog',
            'robots' => 'index, follow'
        );
    }
    
    /**
     * Generate meta tags for search results
     */
    private function generateSearchMeta() {
        $search_query = get_search_query();
        
        return array(
            'title' => 'Search Results for: ' . $search_query . ' - ' . get_bloginfo('name'),
            'description' => 'Search results for "' . $search_query . '"',
            'keywords' => $search_query . ', search, results',
            'robots' => 'noindex, follow'
        );
    }
    
    /**
     * Generate meta tags for 404 pages
     */
    private function generate404Meta() {
        return array(
            'title' => 'Page Not Found - ' . get_bloginfo('name'),
            'description' => 'The page you are looking for could not be found.',
            'keywords' => '404, not found, error',
            'robots' => 'noindex, nofollow'
        );
    }
    
    /**
     * Generate default meta tags
     */
    private function generateDefaultMeta() {
        return array(
            'title' => get_bloginfo('name'),
            'description' => get_bloginfo('description'),
            'keywords' => 'website, blog, content',
            'robots' => 'index, follow'
        );
    }
    
    /**
     * Generate OpenGraph meta tags
     */
    private function generateOpenGraphMeta($content) {
        global $post;
        
        $og_meta = array(
            'og:site_name' => get_bloginfo('name'),
            'og:locale' => get_locale(),
            'og:type' => $this->getOpenGraphType(),
            'og:url' => $this->getCurrentUrl(),
            'og:title' => $this->getPageTitle(),
            'og:description' => $this->getPageDescription()
        );
        
        // Add image if available
        $image_url = $this->getPageImage();
        if ($image_url) {
            $og_meta['og:image'] = $image_url;
            $og_meta['og:image:alt'] = $this->getPageTitle();
        }
        
        // Add product-specific OpenGraph data
        if (function_exists('is_product') && is_product() && $post) {
            $product = wc_get_product($post->ID);
            if ($product) {
                $og_meta['product:price:amount'] = $product->get_price();
                $og_meta['product:price:currency'] = get_woocommerce_currency();
                $og_meta['product:availability'] = $product->is_in_stock() ? 'in stock' : 'out of stock';
            }
        }
        
        return $og_meta;
    }
    
    /**
     * Generate Twitter Card meta tags
     */
    private function generateTwitterCardMeta($content) {
        $twitter_meta = array(
            'twitter:card' => 'summary_large_image',
            'twitter:title' => $this->getPageTitle(),
            'twitter:description' => $this->getPageDescription()
        );
        
        // Add image if available
        $image_url = $this->getPageImage();
        if ($image_url) {
            $twitter_meta['twitter:image'] = $image_url;
        }
        
        // Add Twitter handle if configured
        $twitter_handle = get_option('seo_twitter_handle', '');
        if ($twitter_handle) {
            $twitter_meta['twitter:site'] = '@' . ltrim($twitter_handle, '@');
        }
        
        return $twitter_meta;
    }
    
    /**
     * Get OpenGraph type based on current page
     */
    private function getOpenGraphType() {
        if (is_home() || is_front_page()) {
            return 'website';
        } elseif (function_exists('is_product') && is_product()) {
            return 'product';
        } elseif (is_single() || is_page()) {
            return 'article';
        } else {
            return 'website';
        }
    }
    
    /**
     * Get current page URL
     */
    private function getCurrentUrl() {
        global $wp;
        return home_url(add_query_arg(array(), $wp->request));
    }
    
    /**
     * Get page title for meta tags
     */
    private function getPageTitle() {
        if (isset($this->meta_tags['title'])) {
            return $this->meta_tags['title'];
        }
        return get_the_title() . ' - ' . get_bloginfo('name');
    }
    
    /**
     * Get page description for meta tags
     */
    private function getPageDescription() {
        if (isset($this->meta_tags['description'])) {
            return $this->meta_tags['description'];
        }
        
        global $post;
        if ($post) {
            return $this->generateExcerpt($post);
        }
        
        return get_bloginfo('description');
    }
    
    /**
     * Get page image for social sharing
     */
    private function getPageImage() {
        global $post;
        
        // Try to get featured image first
        if ($post && has_post_thumbnail($post->ID)) {
            return get_the_post_thumbnail_url($post->ID, 'large');
        }
        
        // For WooCommerce products, try product gallery
        if (function_exists('is_product') && is_product() && $post) {
            $product = wc_get_product($post->ID);
            if ($product) {
                $image_id = $product->get_image_id();
                if ($image_id) {
                    return wp_get_attachment_image_url($image_id, 'large');
                }
            }
        }
        
        // Fallback to site logo or default image
        $custom_logo_id = get_theme_mod('custom_logo');
        if ($custom_logo_id) {
            return wp_get_attachment_image_url($custom_logo_id, 'large');
        }
        
        return '';
    }
    
    /**
     * Generate excerpt for meta description
     */
    private function generateExcerpt($post) {
        if (!$post) return '';
        
        // Use manual excerpt if available
        if ($post->post_excerpt) {
            return wp_strip_all_tags($post->post_excerpt);
        }
        
        // Generate excerpt from content
        $content = wp_strip_all_tags($post->post_content);
        $content = preg_replace('/\s+/', ' ', $content);
        
        if (strlen($content) > 160) {
            $content = substr($content, 0, 157) . '...';
        }
        
        return trim($content);
    }
    
    /**
     * Generate keywords for content
     */
    private function generateKeywords($post) {
        if (!$post) return '';
        
        $keywords = array();
        
        // Add categories
        $categories = get_the_category($post->ID);
        foreach ($categories as $category) {
            $keywords[] = $category->name;
        }
        
        // Add tags
        $tags = get_the_tags($post->ID);
        if ($tags) {
            foreach ($tags as $tag) {
                $keywords[] = $tag->name;
            }
        }
        
        return implode(', ', array_unique($keywords));
    }
    
    /**
     * Generate product description for meta
     */
    private function generateProductDescription($product) {
        if (!$product) return '';
        
        $description = $product->get_short_description();
        if (!$description) {
            $description = wp_strip_all_tags($product->get_description());
        }
        
        if (strlen($description) > 160) {
            $description = substr($description, 0, 157) . '...';
        }
        
        return trim($description);
    }
    
    /**
     * Generate product keywords
     */
    private function generateProductKeywords($product) {
        if (!$product) return '';
        
        $keywords = array();
        
        // Add product name
        $keywords[] = $product->get_name();
        
        // Add product categories
        $categories = get_the_terms($product->get_id(), 'product_cat');
        if ($categories) {
            foreach ($categories as $category) {
                $keywords[] = $category->name;
            }
        }
        
        // Add product tags
        $tags = get_the_terms($product->get_id(), 'product_tag');
        if ($tags) {
            foreach ($tags as $tag) {
                $keywords[] = $tag->name;
            }
        }
        
        return implode(', ', array_unique($keywords));
    }
    
    /**
     * Set canonical URL for current page
     */
    public function setCanonicalUrl($url) {
        $this->canonical_url = $url;
    }
    
    /**
     * Get canonical URL for current page
     */
    public function getCanonicalUrl() {
        if ($this->canonical_url) {
            return $this->canonical_url;
        }
        
        // Generate canonical URL based on current page
        if (is_home() || is_front_page()) {
            return home_url('/');
        } elseif (is_single() || is_page()) {
            return get_permalink();
        } elseif (function_exists('is_shop') && is_shop()) {
            return get_permalink(wc_get_page_id('shop'));
        } elseif (function_exists('is_product') && is_product()) {
            return get_permalink();
        } elseif (is_category()) {
            return get_category_link(get_queried_object_id());
        } elseif (is_tag()) {
            return get_tag_link(get_queried_object_id());
        } elseif (is_author()) {
            return get_author_posts_url(get_queried_object_id());
        } else {
            return $this->getCurrentUrl();
        }
    }
    
    /**
     * Generate meta tags for current page
     */
    private function generateCurrentPageMeta() {
        $this->meta_tags = $this->generateMetaTags(null);
    }
    
    /**
     * Output meta tags in HTML head
     */
    public function outputMetaTags() {
        if (empty($this->meta_tags)) {
            $this->generateCurrentPageMeta();
        }
        
        foreach ($this->meta_tags as $name => $content) {
            if (empty($content)) continue;
            
            $content = esc_attr($content);
            
            if (strpos($name, 'og:') === 0 || strpos($name, 'twitter:') === 0 || strpos($name, 'product:') === 0) {
                echo '<meta property="' . esc_attr($name) . '" content="' . $content . '">' . "\n";
            } else {
                echo '<meta name="' . esc_attr($name) . '" content="' . $content . '">' . "\n";
            }
        }
    }
    
    /**
     * Output canonical URL in HTML head
     */
    public function outputCanonicalUrl() {
        $canonical_url = $this->getCanonicalUrl();
        if ($canonical_url) {
            echo '<link rel="canonical" href="' . esc_url($canonical_url) . '">' . "\n";
        }
    }
    
    /**
     * Filter WordPress title
     */
    public function filterTitle($title, $sep) {
        if (isset($this->meta_tags['title'])) {
            return $this->meta_tags['title'];
        }
        return $title;
    }
    
    /**
     * Implementation of SEOInterface methods
     */
    public function createStructuredData($product) {
        // This will be implemented in SchemaMarkup class
        return array();
    }
    
    public function updateSitemap($urls) {
        // This will be implemented in SitemapGenerator class
        return true;
    }
}