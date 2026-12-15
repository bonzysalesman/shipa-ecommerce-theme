<?php
/**
 * Enhanced Search Form Template
 *
 * @package GlaussChild
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$search_enhancement = \GlaussChild\Search\SearchEnhancement::getInstance();
$available_filters = $search_enhancement->getAvailableFilters();
?>

<div class="enhanced-search-container">
    <form class="enhanced-search-form" role="search">
        <div class="enhanced-search-wrapper">
            <div class="search-input-wrapper">
                <input 
                    type="text" 
                    id="enhanced-search-input" 
                    name="search" 
                    placeholder="<?php echo esc_attr($atts['placeholder']); ?>"
                    autocomplete="off"
                    aria-label="<?php esc_attr_e('Search products', 'glauss-child'); ?>"
                >
                <div id="search-autocomplete" class="search-autocomplete" aria-live="polite"></div>
            </div>
            <button type="submit" class="search-submit">
                <?php esc_html_e('Search', 'glauss-child'); ?>
            </button>
        </div>
    </form>

    <?php if ($atts['show_filters'] || $atts['show_sorting']): ?>
    <div class="search-controls">
        <button class="toggle-filters" type="button" aria-expanded="false">
            <?php esc_html_e('Filters', 'glauss-child'); ?>
        </button>
        
        <?php if ($atts['show_filters']): ?>
        <div id="search-filters" class="search-filters">
            <button class="close-filters" type="button" aria-label="<?php esc_attr_e('Close filters', 'glauss-child'); ?>">
                &times;
            </button>
            
            <!-- Price Range Filter -->
            <div class="filter-group">
                <label><?php esc_html_e('Price Range', 'glauss-child'); ?></label>
                <div class="price-range-inputs">
                    <input 
                        type="number" 
                        id="price-min" 
                        name="price_min" 
                        placeholder="<?php esc_attr_e('Min', 'glauss-child'); ?>"
                        min="0"
                        step="0.01"
                    >
                    <span>-</span>
                    <input 
                        type="number" 
                        id="price-max" 
                        name="price_max" 
                        placeholder="<?php esc_attr_e('Max', 'glauss-child'); ?>"
                        min="0"
                        step="0.01"
                    >
                </div>
            </div>

            <!-- Categories Filter -->
            <?php if (!empty($available_filters['categories'])): ?>
            <div class="filter-group">
                <label><?php esc_html_e('Categories', 'glauss-child'); ?></label>
                <div class="checkbox-group">
                    <?php foreach ($available_filters['categories'] as $category): ?>
                    <div class="checkbox-item">
                        <input 
                            type="checkbox" 
                            id="cat-<?php echo esc_attr($category['slug']); ?>" 
                            name="categories[]" 
                            value="<?php echo esc_attr($category['slug']); ?>"
                        >
                        <label for="cat-<?php echo esc_attr($category['slug']); ?>">
                            <?php echo esc_html($category['name']); ?> 
                            <span class="count">(<?php echo intval($category['count']); ?>)</span>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Stock Status Filter -->
            <div class="filter-group">
                <label><?php esc_html_e('Availability', 'glauss-child'); ?></label>
                <div class="checkbox-item">
                    <input type="checkbox" id="in-stock" name="in_stock" value="1">
                    <label for="in-stock"><?php esc_html_e('In Stock Only', 'glauss-child'); ?></label>
                </div>
                <div class="checkbox-item">
                    <input type="checkbox" id="on-sale" name="on_sale" value="1">
                    <label for="on-sale"><?php esc_html_e('On Sale Only', 'glauss-child'); ?></label>
                </div>
            </div>

            <!-- Product Attributes -->
            <?php if (!empty($available_filters['attributes'])): ?>
            <?php foreach ($available_filters['attributes'] as $attr_name => $attribute): ?>
            <div class="filter-group">
                <label><?php echo esc_html($attribute['label']); ?></label>
                <div class="checkbox-group">
                    <?php foreach ($attribute['terms'] as $term): ?>
                    <div class="checkbox-item">
                        <input 
                            type="checkbox" 
                            id="attr-<?php echo esc_attr($attr_name . '-' . $term['slug']); ?>" 
                            name="attributes[<?php echo esc_attr($attr_name); ?>][]" 
                            value="<?php echo esc_attr($term['slug']); ?>"
                        >
                        <label for="attr-<?php echo esc_attr($attr_name . '-' . $term['slug']); ?>">
                            <?php echo esc_html($term['name']); ?>
                            <span class="count">(<?php echo intval($term['count']); ?>)</span>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($atts['show_sorting']): ?>
        <div id="search-sorting" class="search-sorting">
            <label for="sort-by"><?php esc_html_e('Sort by:', 'glauss-child'); ?></label>
            <select id="sort-by" name="sort_by">
                <option value="relevance"><?php esc_html_e('Relevance', 'glauss-child'); ?></option>
                <option value="date"><?php esc_html_e('Newest', 'glauss-child'); ?></option>
                <option value="price_low"><?php esc_html_e('Price: Low to High', 'glauss-child'); ?></option>
                <option value="price_high"><?php esc_html_e('Price: High to Low', 'glauss-child'); ?></option>
                <option value="name"><?php esc_html_e('Name', 'glauss-child'); ?></option>
                <option value="popularity"><?php esc_html_e('Popularity', 'glauss-child'); ?></option>
            </select>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div id="search-results" class="search-results" aria-live="polite"></div>
    
    <button id="load-more-results" class="load-more-button" style="display: none;">
        <?php esc_html_e('Load More Products', 'glauss-child'); ?>
    </button>
</div>