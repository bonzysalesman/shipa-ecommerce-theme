<?php
/**
 * Enhanced Product Tabs Template
 *
 * This template displays product tabs with enhanced styling and accessibility features.
 * Converts to accordion on mobile devices for better UX.
 *
 * @package SHIPA Child Theme
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

global $product, $woocommerce, $post;

/**
 * Filter tabs and allow third parties to add their own.
 *
 * Each tab is an array containing title, callback and priority.
 *
 * @see woocommerce_default_product_tabs()
 */
$product_tabs = apply_filters( 'woocommerce_product_tabs', array() );

if ( ! empty( $product_tabs ) ) : ?>

    <div class="shipa-product-tabs-wrapper" id="product-tabs">
        
        <!-- Desktop Tab Navigation -->
        <div class="product-tabs-nav d-none d-md-block" role="tablist" aria-label="<?php esc_attr_e( 'Product Information Tabs', 'shipa-child' ); ?>">
            <ul class="nav nav-tabs product-tabs-list" id="productTabsList">
                <?php $tab_index = 0; foreach ( $product_tabs as $key => $product_tab ) : ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link product-tab-link <?php echo $tab_index === 0 ? 'active' : ''; ?>" 
                                id="tab-<?php echo esc_attr( $key ); ?>-trigger"
                                data-bs-toggle="tab" 
                                data-bs-target="#tab-<?php echo esc_attr( $key ); ?>" 
                                type="button" 
                                role="tab" 
                                aria-controls="tab-<?php echo esc_attr( $key ); ?>" 
                                aria-selected="<?php echo $tab_index === 0 ? 'true' : 'false'; ?>"
                                data-tab-key="<?php echo esc_attr( $key ); ?>">
                            <span class="tab-title"><?php echo wp_kses_post( apply_filters( 'woocommerce_product_' . $key . '_tab_title', $product_tab['title'], $key ) ); ?></span>
                            <?php if ( $key === 'reviews' && $product->get_review_count() > 0 ) : ?>
                                <span class="tab-count badge bg-primary ms-2"><?php echo esc_html( $product->get_review_count() ); ?></span>
                            <?php endif; ?>
                        </button>
                    </li>
                <?php $tab_index++; endforeach; ?>
            </ul>
        </div>

        <!-- Tab Content Panels -->
        <div class="product-tabs-content" id="productTabsContent">
            <?php $tab_index = 0; foreach ( $product_tabs as $key => $product_tab ) : ?>
                
                <!-- Mobile Accordion Header -->
                <div class="accordion-header d-md-none" 
                     role="button"
                     tabindex="0"
                     aria-expanded="<?php echo $tab_index === 0 ? 'true' : 'false'; ?>"
                     aria-controls="tab-<?php echo esc_attr( $key ); ?>"
                     data-tab-key="<?php echo esc_attr( $key ); ?>"
                     id="accordion-<?php echo esc_attr( $key ); ?>-header">
                    <h3 class="accordion-title">
                        <?php echo wp_kses_post( apply_filters( 'woocommerce_product_' . $key . '_tab_title', $product_tab['title'], $key ) ); ?>
                        <?php if ( $key === 'reviews' && $product->get_review_count() > 0 ) : ?>
                            <span class="tab-count badge bg-primary ms-2"><?php echo esc_html( $product->get_review_count() ); ?></span>
                        <?php endif; ?>
                    </h3>
                    <span class="accordion-icon" aria-hidden="true">
                        <i class="fas fa-chevron-down"></i>
                    </span>
                </div>

                <!-- Tab Content Panel -->
                <div class="tab-pane product-tab-panel <?php echo $tab_index === 0 ? 'show active' : ''; ?>" 
                     id="tab-<?php echo esc_attr( $key ); ?>" 
                     role="tabpanel" 
                     aria-labelledby="tab-<?php echo esc_attr( $key ); ?>-trigger accordion-<?php echo esc_attr( $key ); ?>-header"
                     data-tab-key="<?php echo esc_attr( $key ); ?>">
                    
                    <div class="tab-content-inner">
                        <?php
                        if ( isset( $product_tab['callback'] ) ) {
                            call_user_func( $product_tab['callback'], $key, $product_tab );
                        }
                        ?>
                    </div>
                </div>
                
            <?php $tab_index++; endforeach; ?>
        </div>
        
        <!-- Loading State -->
        <div class="tab-loading d-none" aria-hidden="true">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden"><?php esc_html_e( 'Loading...', 'shipa-child' ); ?></span>
            </div>
        </div>
    </div>

<?php endif; ?>