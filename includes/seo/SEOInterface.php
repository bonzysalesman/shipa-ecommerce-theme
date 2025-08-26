<?php

namespace GlaussChild\SEO;

/**
 * Interface for SEO functionality
 */
interface SEOInterface {
    /**
     * Generate meta tags for content
     * 
     * @param mixed $content The content to generate meta tags for
     * @return array Generated meta tags
     */
    public function generateMetaTags($content);
    
    /**
     * Create structured data for products
     * 
     * @param mixed $product The product to create structured data for
     * @return array Structured data
     */
    public function createStructuredData($product);
    
    /**
     * Update sitemap with URLs
     * 
     * @param array $urls URLs to include in sitemap
     * @return bool Success status
     */
    public function updateSitemap($urls);
}