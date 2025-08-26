# Search Enhancement Documentation

## Overview

The Search Enhancement module provides advanced search functionality for the WooCommerce store, including AJAX-powered search, autocomplete suggestions, filtering, and sorting capabilities.

## Features

### 1. Enhanced Search Algorithm
- Searches product titles, SKUs, descriptions, and categories
- Relevance scoring based on multiple factors
- Caching for improved performance

### 2. AJAX-Powered Search
- Real-time search results without page refresh
- Debounced input to reduce server requests
- Loading states and error handling

### 3. Autocomplete Suggestions
- Product and category suggestions
- Keyboard navigation support
- Image thumbnails for products

### 4. Advanced Filtering
- Price range filtering
- Category filtering
- Stock status filtering
- Product attributes filtering

### 5. Sorting Options
- Relevance (default)
- Price (low to high, high to low)
- Name (alphabetical)
- Date (newest first)
- Popularity (by sales)

## Usage

### Basic Implementation

The search enhancement is automatically initialized when the theme loads. To use the enhanced search form, you can:

1. **Replace existing search forms** - The `searchform.php` template automatically uses the enhanced search
2. **Use the shortcode** - `[enhanced_search_form]` anywhere in your content
3. **Programmatic usage** - Access the SearchEnhancement class directly

### Shortcode Parameters

```php
[enhanced_search_form 
    placeholder="Search products..." 
    show_filters="true" 
    show_sorting="true"
]
```

### Programmatic Usage

```php
use GlaussChild\Search\SearchEnhancement;

$search = SearchEnhancement::getInstance();

// Perform a search
$results = $search->search('query', [
    'posts_per_page' => 12,
    'price_min' => 10,
    'price_max' => 100,
    'categories' => ['clothing', 'accessories']
]);

// Get autocomplete suggestions
$suggestions = $search->getSuggestions('partial query', 10);

// Apply filters to existing results
$filtered = $search->applyFilters($filters, $results);

// Sort results
$sorted = $search->sortResults($results, 'price_low', 'ASC');
```

## AJAX Endpoints

### Search Endpoint
- **Action**: `enhanced_search`
- **Method**: POST
- **Parameters**:
  - `nonce`: Security nonce
  - `query`: Search query string
  - `filters`: Array of filters
  - `page`: Page number for pagination
  - `per_page`: Results per page

### Autocomplete Endpoint
- **Action**: `search_autocomplete`
- **Method**: POST
- **Parameters**:
  - `nonce`: Security nonce
  - `query`: Partial search query
  - `limit`: Maximum suggestions

## Customization

### Styling
The search interface can be customized by modifying `assets/css/enhanced-search.css` or overriding the styles in your theme.

### Templates
The search form template can be customized by copying `templates/enhanced-search-form.php` to your theme directory and modifying it.

### Filters and Hooks
The search enhancement provides several WordPress filters for customization:

```php
// Modify search query
add_filter('enhanced_search_query_args', function($args, $query) {
    // Modify search arguments
    return $args;
}, 10, 2);

// Customize relevance scoring
add_filter('enhanced_search_relevance_score', function($score, $product, $query) {
    // Modify relevance score
    return $score;
}, 10, 3);
```

## Performance

### Caching
- Search results are cached in memory during the request
- Database queries are optimized with proper indexing
- Asset optimization reduces load times

### Optimization Tips
1. Use specific search terms for better performance
2. Limit the number of results per page
3. Enable object caching for better database performance
4. Use CDN for static assets

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+
- Mobile browsers (iOS Safari, Chrome Mobile)

## Accessibility

The search interface follows WCAG 2.1 guidelines:
- Keyboard navigation support
- Screen reader compatibility
- Proper ARIA labels and roles
- Focus management
- High contrast support

## Testing

Run the search enhancement tests:

```bash
# All search tests
./vendor/bin/phpunit tests/search/

# Specific test suites
./vendor/bin/phpunit tests/search/SearchEnhancementTest.php
./vendor/bin/phpunit tests/search/SearchPerformanceTest.php
./vendor/bin/phpunit tests/search/SearchIntegrationTest.php
```

## Troubleshooting

### Common Issues

1. **Search not working**
   - Check if JavaScript is enabled
   - Verify AJAX endpoints are accessible
   - Check browser console for errors

2. **Autocomplete not showing**
   - Ensure minimum 2 characters are typed
   - Check network requests in browser dev tools
   - Verify nonce is valid

3. **Filters not applying**
   - Check filter form structure
   - Verify filter values are being sent
   - Check server-side filter processing

4. **Performance issues**
   - Enable caching
   - Reduce results per page
   - Optimize database queries
   - Check for plugin conflicts

### Debug Mode

Enable debug mode by adding to your wp-config.php:

```php
define('ENHANCED_SEARCH_DEBUG', true);
```

This will log search queries and performance metrics to the debug log.