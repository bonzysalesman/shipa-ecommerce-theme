<?php

namespace GlaussChild\SEO;

/**
 * SchemaMarkup class for JSON-LD structured data
 * Implements Product, Organization, BreadcrumbList, and LocalBusiness schemas
 */
class SchemaMarkup implements SEOInterface {
    
    private static $instance = null;
    private $schemas = array();
    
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
        add_action('wp_head', array($this, 'outputSchemaMarkup'), 99);
    }
    
    /**
     * Initialize the schema markup
     */
    public function init() {
        // Generate schema markup for current page
        $this->generateCurrentPageSchema();
    }
    
    /**
     * Generate meta tags for content (SEOInterface implementation)
     */
    public function generateMetaTags($content) {
        // This is handled by MetaManager
        return array();
    }
    
    /**
     * Create structured data for products
     * 
     * @param mixed $product The product to create structured data for
     * @return array Structured data
     */
    public function createStructuredData($product) {
        if (!$product || !function_exists('wc_get_product')) {
            return array();
        }
        
        if (is_numeric($product)) {
            $product = wc_get_product($product);
        }
        
        if (!$product) {
            return array();
        }
        
        return $this->generateProductSchema($product);
    }
    
    /**
     * Update sitemap with URLs (SEOInterface implementation)
     */
    public function updateSitemap($urls) {
        // This is handled by SitemapGenerator
        return true;
    }
    
    /**
     * Generate schema markup for current page
     */
    private function generateCurrentPageSchema() {
        global $post;
        
        // Always add organization schema
        $this->schemas[] = $this->generateOrganizationSchema();
        
        // Add breadcrumb schema for all pages except home
        if (!is_home() && !is_front_page()) {
            $breadcrumb_schema = $this->generateBreadcrumbSchema();
            if ($breadcrumb_schema) {
                $this->schemas[] = $breadcrumb_schema;
            }
        }
        
        // Add page-specific schemas
        if (function_exists('is_product') && is_product() && $post) {
            $product = wc_get_product($post->ID);
            if ($product) {
                $this->schemas[] = $this->generateProductSchema($product);
            }
        } elseif (is_single() && $post) {
            $this->schemas[] = $this->generateArticleSchema($post);
        } elseif (is_page() && $post) {
            $this->schemas[] = $this->generateWebPageSchema($post);
        } elseif (function_exists('is_shop') && is_shop()) {
            $this->schemas[] = $this->generateWebPageSchema(null, 'CollectionPage');
        }
        
        // Add local business schema if configured
        $local_business_schema = $this->generateLocalBusinessSchema();
        if ($local_business_schema) {
            $this->schemas[] = $local_business_schema;
        }
    }
    
    /**
     * Generate Organization schema
     */
    private function generateOrganizationSchema() {
        $site_name = get_bloginfo('name');
        $site_url = home_url('/');
        $site_description = get_bloginfo('description');
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $site_name,
            'url' => $site_url,
            'description' => $site_description
        );
        
        // Add logo if available
        $custom_logo_id = get_theme_mod('custom_logo');
        if ($custom_logo_id) {
            $logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
            if ($logo_url) {
                $schema['logo'] = array(
                    '@type' => 'ImageObject',
                    'url' => $logo_url
                );
            }
        }
        
        // Add social media profiles if configured
        $social_profiles = $this->getSocialProfiles();
        if (!empty($social_profiles)) {
            $schema['sameAs'] = $social_profiles;
        }
        
        return $schema;
    }
    
    /**
     * Generate Product schema
     */
    private function generateProductSchema($product) {
        if (!$product) return null;
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->get_name(),
            'description' => wp_strip_all_tags($product->get_short_description() ?: $product->get_description()),
            'url' => get_permalink($product->get_id()),
            'sku' => $product->get_sku(),
            'brand' => array(
                '@type' => 'Brand',
                'name' => get_bloginfo('name')
            )
        );
        
        // Add product image
        $image_id = $product->get_image_id();
        if ($image_id) {
            $image_url = wp_get_attachment_image_url($image_id, 'large');
            if ($image_url) {
                $schema['image'] = $image_url;
            }
        }
        
        // Add offers (price and availability)
        $offers = array(
            '@type' => 'Offer',
            'url' => get_permalink($product->get_id()),
            'priceCurrency' => get_woocommerce_currency(),
            'price' => $product->get_price(),
            'priceValidUntil' => date('Y-m-d', strtotime('+1 year')),
            'availability' => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'seller' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name')
            )
        );
        
        $schema['offers'] = $offers;
        
        // Add product categories
        $categories = get_the_terms($product->get_id(), 'product_cat');
        if ($categories && !is_wp_error($categories)) {
            $category_names = array();
            foreach ($categories as $category) {
                $category_names[] = $category->name;
            }
            $schema['category'] = implode(', ', $category_names);
        }
        
        // Add aggregate rating if reviews exist
        $rating_data = $this->getProductRatingData($product);
        if ($rating_data) {
            $schema['aggregateRating'] = $rating_data;
        }
        
        // Add reviews
        $reviews_data = $this->getProductReviewsData($product);
        if (!empty($reviews_data)) {
            $schema['review'] = $reviews_data;
        }
        
        return $schema;
    }
    
    /**
     * Generate Article schema
     */
    private function generateArticleSchema($post) {
        if (!$post) return null;
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => get_the_title($post->ID),
            'description' => $this->getPostExcerpt($post),
            'url' => get_permalink($post->ID),
            'datePublished' => get_the_date('c', $post->ID),
            'dateModified' => get_the_modified_date('c', $post->ID),
            'author' => array(
                '@type' => 'Person',
                'name' => get_the_author_meta('display_name', $post->post_author)
            ),
            'publisher' => array(
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'url' => home_url('/')
            )
        );
        
        // Add featured image
        if (has_post_thumbnail($post->ID)) {
            $image_url = get_the_post_thumbnail_url($post->ID, 'large');
            if ($image_url) {
                $schema['image'] = $image_url;
            }
        }
        
        // Add article section (category)
        $categories = get_the_category($post->ID);
        if (!empty($categories)) {
            $schema['articleSection'] = $categories[0]->name;
        }
        
        return $schema;
    }
    
    /**
     * Generate WebPage schema
     */
    private function generateWebPageSchema($post = null, $type = 'WebPage') {
        global $post;
        $current_post = $post;
        
        if (!$post) {
            $post = $current_post;
        }
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => $type,
            'url' => $post ? get_permalink($post->ID) : $this->getCurrentUrl()
        );
        
        if ($post) {
            $schema['name'] = get_the_title($post->ID);
            $schema['description'] = $this->getPostExcerpt($post);
            $schema['datePublished'] = get_the_date('c', $post->ID);
            $schema['dateModified'] = get_the_modified_date('c', $post->ID);
        } else {
            $schema['name'] = get_bloginfo('name');
            $schema['description'] = get_bloginfo('description');
        }
        
        $schema['publisher'] = array(
            '@type' => 'Organization',
            'name' => get_bloginfo('name'),
            'url' => home_url('/')
        );
        
        return $schema;
    }
    
    /**
     * Generate BreadcrumbList schema
     */
    private function generateBreadcrumbSchema() {
        $breadcrumbs = $this->getBreadcrumbItems();
        
        if (empty($breadcrumbs)) {
            return null;
        }
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array()
        );
        
        foreach ($breadcrumbs as $position => $breadcrumb) {
            $schema['itemListElement'][] = array(
                '@type' => 'ListItem',
                'position' => $position + 1,
                'name' => $breadcrumb['name'],
                'item' => $breadcrumb['url']
            );
        }
        
        return $schema;
    }
    
    /**
     * Generate LocalBusiness schema
     */
    private function generateLocalBusinessSchema() {
        // Only generate if business information is configured
        $business_name = get_option('seo_business_name', '');
        $business_address = get_option('seo_business_address', '');
        $business_phone = get_option('seo_business_phone', '');
        
        if (!$business_name && !$business_address && !$business_phone) {
            return null;
        }
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => $business_name ?: get_bloginfo('name'),
            'url' => home_url('/'),
            'description' => get_bloginfo('description')
        );
        
        // Add address if provided
        if ($business_address) {
            $schema['address'] = array(
                '@type' => 'PostalAddress',
                'streetAddress' => $business_address
            );
        }
        
        // Add phone if provided
        if ($business_phone) {
            $schema['telephone'] = $business_phone;
        }
        
        // Add opening hours if configured
        $opening_hours = get_option('seo_opening_hours', array());
        if (!empty($opening_hours)) {
            $schema['openingHours'] = $opening_hours;
        }
        
        return $schema;
    }
    
    /**
     * Get breadcrumb items for current page
     */
    private function getBreadcrumbItems() {
        $breadcrumbs = array();
        
        // Always start with home
        $breadcrumbs[] = array(
            'name' => 'Home',
            'url' => home_url('/')
        );
        
        if (function_exists('is_product') && is_product()) {
            global $post;
            
            // Add shop page
            if (function_exists('wc_get_page_id')) {
                $shop_page_id = wc_get_page_id('shop');
                if ($shop_page_id) {
                    $breadcrumbs[] = array(
                        'name' => get_the_title($shop_page_id),
                        'url' => get_permalink($shop_page_id)
                    );
                }
            }
            
            // Add product categories
            $product_cats = get_the_terms($post->ID, 'product_cat');
            if ($product_cats && !is_wp_error($product_cats)) {
                $main_cat = array_shift($product_cats);
                $breadcrumbs[] = array(
                    'name' => $main_cat->name,
                    'url' => get_term_link($main_cat)
                );
            }
            
            // Add current product
            $breadcrumbs[] = array(
                'name' => get_the_title($post->ID),
                'url' => get_permalink($post->ID)
            );
            
        } elseif (is_single()) {
            global $post;
            
            // Add category for blog posts
            $categories = get_the_category($post->ID);
            if (!empty($categories)) {
                $main_cat = $categories[0];
                $breadcrumbs[] = array(
                    'name' => $main_cat->name,
                    'url' => get_category_link($main_cat->term_id)
                );
            }
            
            // Add current post
            $breadcrumbs[] = array(
                'name' => get_the_title($post->ID),
                'url' => get_permalink($post->ID)
            );
            
        } elseif (is_page()) {
            global $post;
            
            // Add parent pages
            if ($post->post_parent) {
                $parent_ids = array_reverse(get_post_ancestors($post->ID));
                foreach ($parent_ids as $parent_id) {
                    $breadcrumbs[] = array(
                        'name' => get_the_title($parent_id),
                        'url' => get_permalink($parent_id)
                    );
                }
            }
            
            // Add current page
            $breadcrumbs[] = array(
                'name' => get_the_title($post->ID),
                'url' => get_permalink($post->ID)
            );
            
        } elseif (is_category()) {
            $category = get_queried_object();
            
            // Add parent categories
            if ($category->parent) {
                $parent_cats = array_reverse(get_ancestors($category->term_id, 'category'));
                foreach ($parent_cats as $parent_id) {
                    $parent_cat = get_category($parent_id);
                    $breadcrumbs[] = array(
                        'name' => $parent_cat->name,
                        'url' => get_category_link($parent_cat->term_id)
                    );
                }
            }
            
            // Add current category
            $breadcrumbs[] = array(
                'name' => $category->name,
                'url' => get_category_link($category->term_id)
            );
        }
        
        return $breadcrumbs;
    }
    
    /**
     * Get product rating data for schema
     */
    private function getProductRatingData($product) {
        if (!$product || !function_exists('wc_get_rating_count_for_product')) {
            return null;
        }
        
        $rating_count = $product->get_rating_count();
        $average_rating = $product->get_average_rating();
        
        if ($rating_count > 0 && $average_rating > 0) {
            return array(
                '@type' => 'AggregateRating',
                'ratingValue' => $average_rating,
                'reviewCount' => $rating_count,
                'bestRating' => '5',
                'worstRating' => '1'
            );
        }
        
        return null;
    }
    
    /**
     * Get product reviews data for schema
     */
    private function getProductReviewsData($product) {
        if (!$product) {
            return array();
        }
        
        $reviews = get_comments(array(
            'post_id' => $product->get_id(),
            'status' => 'approve',
            'type' => 'review',
            'number' => 5 // Limit to 5 most recent reviews
        ));
        
        $reviews_data = array();
        
        foreach ($reviews as $review) {
            $rating = get_comment_meta($review->comment_ID, 'rating', true);
            
            if ($rating) {
                $reviews_data[] = array(
                    '@type' => 'Review',
                    'reviewRating' => array(
                        '@type' => 'Rating',
                        'ratingValue' => $rating,
                        'bestRating' => '5',
                        'worstRating' => '1'
                    ),
                    'author' => array(
                        '@type' => 'Person',
                        'name' => $review->comment_author
                    ),
                    'reviewBody' => $review->comment_content,
                    'datePublished' => get_comment_date('c', $review->comment_ID)
                );
            }
        }
        
        return $reviews_data;
    }
    
    /**
     * Get social media profiles
     */
    private function getSocialProfiles() {
        $profiles = array();
        
        $social_options = array(
            'seo_facebook_url' => '',
            'seo_twitter_url' => '',
            'seo_instagram_url' => '',
            'seo_linkedin_url' => '',
            'seo_youtube_url' => ''
        );
        
        foreach ($social_options as $option => $default) {
            $url = get_option($option, $default);
            if ($url) {
                $profiles[] = $url;
            }
        }
        
        return $profiles;
    }
    
    /**
     * Get post excerpt for schema
     */
    private function getPostExcerpt($post) {
        if (!$post) return '';
        
        if ($post->post_excerpt) {
            return wp_strip_all_tags($post->post_excerpt);
        }
        
        $content = wp_strip_all_tags($post->post_content);
        $content = preg_replace('/\s+/', ' ', $content);
        
        if (strlen($content) > 160) {
            $content = substr($content, 0, 157) . '...';
        }
        
        return trim($content);
    }
    
    /**
     * Get current page URL
     */
    private function getCurrentUrl() {
        global $wp;
        return home_url(add_query_arg(array(), $wp->request));
    }
    
    /**
     * Output schema markup in HTML head
     */
    public function outputSchemaMarkup() {
        if (empty($this->schemas)) {
            $this->generateCurrentPageSchema();
        }
        
        foreach ($this->schemas as $schema) {
            if (!empty($schema)) {
                echo '<script type="application/ld+json">' . "\n";
                echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                echo "\n" . '</script>' . "\n";
            }
        }
    }
    
    /**
     * Add custom schema markup
     */
    public function addSchema($schema) {
        if (is_array($schema) && !empty($schema)) {
            $this->schemas[] = $schema;
        }
    }
    
    /**
     * Get all registered schemas
     */
    public function getSchemas() {
        return $this->schemas;
    }
}