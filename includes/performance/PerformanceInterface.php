<?php

namespace GlaussChild\Performance;

/**
 * Performance Interface
 * 
 * Defines the contract for performance optimization components
 */
interface PerformanceInterface {
    
    /**
     * Optimize assets (CSS/JS files)
     * 
     * @param array $assets Array of asset information
     * @return array Optimized asset information
     */
    public function optimizeAssets($assets);
    
    /**
     * Cache content with specified key and expiry
     * 
     * @param mixed $content Content to cache
     * @param string $key Cache key
     * @param int $expiry Cache expiry time in seconds
     * @return bool Success status
     */
    public function cacheContent($content, $key, $expiry);
    
    /**
     * Measure performance metric
     * 
     * @param string $metric Metric name to measure
     * @return mixed Metric value or measurement result
     */
    public function measurePerformance($metric);
}