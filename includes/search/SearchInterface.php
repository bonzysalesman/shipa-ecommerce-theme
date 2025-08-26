<?php
/**
 * Search Interface
 *
 * Defines the contract for search functionality implementations
 *
 * @package GlaussChild\Search
 * @since 1.0.0
 */

namespace GlaussChild\Search;

/**
 * Interface SearchInterface
 *
 * Defines methods for search functionality
 */
interface SearchInterface {
    
    /**
     * Perform a search query
     *
     * @param string $query The search query
     * @param array $args Additional search arguments
     * @return array Search results
     */
    public function search($query, $args = []);
    
    /**
     * Get search suggestions for autocomplete
     *
     * @param string $query The partial search query
     * @param int $limit Maximum number of suggestions
     * @return array Search suggestions
     */
    public function getSuggestions($query, $limit = 10);
    
    /**
     * Apply search filters
     *
     * @param array $filters Array of filters to apply
     * @param array $results Current search results
     * @return array Filtered results
     */
    public function applyFilters($filters, $results);
    
    /**
     * Sort search results
     *
     * @param array $results Search results to sort
     * @param string $sort_by Sort criteria
     * @param string $order Sort order (ASC/DESC)
     * @return array Sorted results
     */
    public function sortResults($results, $sort_by = 'relevance', $order = 'DESC');
    
    /**
     * Get available search filters
     *
     * @return array Available filters
     */
    public function getAvailableFilters();
}