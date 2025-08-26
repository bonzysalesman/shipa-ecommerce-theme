<?php
/**
 * Product tabs
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/tabs/tabs.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.8.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Filter tabs and allow third parties to add their own.
 *
 * Each tab is an array containing title, callback and priority.
 *
 * @see woocommerce_default_product_tabs()
 */
$product_tabs = apply_filters('woocommerce_product_tabs', array());

if (!empty($product_tabs)) : 
    // Generate unique ID for tabs wrapper
    $tabs_id = 'product-tabs-' . get_the_ID();
    ?>
    
    <div class="shipa-product-tabs-wrapper" id="<?php echo esc_attr($tabs_id); ?>">
        
        <!-- Desktop Tab Navigation -->
        <div class="product-tabs-nav d-none d-md-block" role="tablist" aria-label="<?php esc_attr_e('Product Information Tabs', 'glauss-child'); ?>">
            <ul class="nav nav-tabs product-tabs-list" id="productTabsList" role="tablist">
                <?php 
                $tab_index = 0;
                foreach ($product_tabs as $key => $product_tab) : 
                    $tab_id = esc_attr($tabs_id . '-' . $key);
                    $tab_count = '';
                    
                    // Add count for reviews tab
                    if ($key === 'reviews' && isset($product_tab['count'])) {
                        $tab_count = '<span class="tab-count badge bg-primary ms-2">' . absint($product_tab['count']) . '</span>';
                    }
                    ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link product-tab-link <?php echo $tab_index === 0 ? 'active' : ''; ?>" 
                                id="tab-<?php echo esc_attr($key); ?>-trigger" 
                                data-bs-toggle="tab" 
                                data-bs-target="#tab-<?php echo esc_attr($key); ?>" 
                                type="button" 
                                role="tab" 
                                aria-controls="tab-<?php echo esc_attr($key); ?>" 
                                aria-selected="<?php echo $tab_index === 0 ? 'true' : 'false'; ?>" 
                                data-tab-key="<?php echo esc_attr($key); ?>"
                                <?php echo $tab_index > 0 ? 'tabindex="-1"' : ''; ?>>
                            <span class="tab-title"><?php echo wp_kses_post(apply_filters('woocommerce_product_' . $key . '_tab_title', $product_tab['title'], $key)); ?></span>
                            <?php echo $tab_count; ?>
                        </button>
                    </li>
                    <?php 
                    $tab_index++;
                endforeach; 
                ?>
            </ul>
        </div>

        <!-- Tab Content Panels -->
        <div class="product-tabs-content" id="productTabsContent">
            <?php 
            $panel_index = 0;
            foreach ($product_tabs as $key => $product_tab) : 
                $tab_id = esc_attr($tabs_id . '-' . $key);
                $tab_count = '';
                
                // Add count for reviews tab in mobile
                if ($key === 'reviews' && isset($product_tab['count'])) {
                    $tab_count = '<span class="tab-count badge bg-primary ms-2">' . absint($product_tab['count']) . '</span>';
                }
                ?>
                
                <!-- Mobile Accordion Header -->
                <div class="accordion-header d-md-none" 
                     role="button" 
                     tabindex="0" 
                     aria-expanded="<?php echo $panel_index === 0 ? 'true' : 'false'; ?>" 
                     aria-controls="tab-<?php echo esc_attr($key); ?>" 
                     data-tab-key="<?php echo esc_attr($key); ?>" 
                     id="accordion-<?php echo esc_attr($key); ?>-header">
                    <h3 class="accordion-title">
                        <?php echo wp_kses_post(apply_filters('woocommerce_product_' . $key . '_tab_title', $product_tab['title'], $key)); ?>
                        <?php echo $tab_count; ?>
                    </h3>
                    <span class="accordion-icon" aria-hidden="true">
                        <i class="fas fa-chevron-<?php echo $panel_index === 0 ? 'up' : 'down'; ?>"></i>
                    </span>
                </div>

                <!-- Tab Content Panel -->
                <div class="tab-pane product-tab-panel <?php echo $panel_index === 0 ? 'show active' : ''; ?>" 
                     id="tab-<?php echo esc_attr($key); ?>" 
                     role="tabpanel" 
                     aria-labelledby="tab-<?php echo esc_attr($key); ?>-trigger accordion-<?php echo esc_attr($key); ?>-header" 
                     data-tab-key="<?php echo esc_attr($key); ?>">
                    
                    <div class="tab-content-inner">
                        <?php
                        if (isset($product_tab['callback'])) {
                            call_user_func($product_tab['callback'], $key, $product_tab);
                        }
                        ?>
                    </div>
                </div>
                
                <?php 
                $panel_index++;
            endforeach; 
            ?>
        </div>
        
        <!-- Loading State -->
        <div class="tab-loading d-none" aria-hidden="true">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden"><?php esc_html_e('Loading...', 'glauss-child'); ?></span>
            </div>
        </div>
    </div>
    
    <?php do_action('woocommerce_product_after_tabs'); ?>
    
<?php endif; ?>
