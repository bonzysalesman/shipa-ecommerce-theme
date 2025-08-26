<?php
/**
 * The Template for displaying product archives, including the main shop page
 * Enhanced with Glauss-child styling patterns
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * @package SHIPA Child Theme
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>

<div class="site-content shipa-glauss-shop" id="content">
    <?php
    /**
     * Enhanced Page Header using template part
     * Implements the enhanced page header structure with improved gradients, typography, and accessibility
     * Requirements: 1.2, 2.1
     */
    get_template_part( 'template-parts/navigation/page-header' );
    ?>

    <!-- Main Content with enhanced layout -->
    <main class="shop-content py-5" id="main-content" role="main" aria-labelledby="page-title">
        <div class="container">
            <div class="row">
                <!-- Enhanced Products Grid (Full Width) -->
                <div class="col-12">


                    <!-- Enhanced Shop Controls -->
                    <div class="shop-controls mb-4">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <?php
                                /**
                                 * Hook: woocommerce_before_shop_loop
                                 *
                                 * @hooked woocommerce_output_all_notices - 10
                                 * @hooked woocommerce_result_count - 20
                                 */
                                remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
                                do_action( 'woocommerce_before_shop_loop' );
                                ?>
                            </div>
                            <div class="col-md-6">
                                <div class="shop-ordering d-flex align-items-center justify-content-md-end">
                                    <label class="me-2 small text-muted"><?php esc_html_e( 'Sort by:', 'shipa-child' ); ?></label>
                                    <?php woocommerce_catalog_ordering(); ?>
                                    
                                    <!-- View Toggle -->
                                    <div class="view-toggle ms-3">
                                        <button class="btn btn-sm btn-outline-secondary active" data-view="grid" title="<?php esc_attr_e( 'Grid View', 'shipa-child' ); ?>">
                                            <i class="fas fa-th"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary" data-view="list" title="<?php esc_attr_e( 'List View', 'shipa-child' ); ?>">
                                            <i class="fas fa-list"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Products Container -->
                    <div class="products-container">
                        <?php
                        // Debug: Show that this template is being used
                        if (current_user_can('manage_options')) {
                            echo '<div style="background: yellow; padding: 10px; margin: 10px;">DEBUG: Custom archive-product.php template is being used</div>';
                        }
                        ?><?php
                        // Force use WooCommerce product query instead of WordPress query
                        $products_args = array(
                            'status' => 'publish',
                            'limit' => 12,
                            'paginate' => true
                        );
                        
                        // If this is a category page, filter by category
                        if (is_product_category()) {
                            $current_cat = get_queried_object();
                            if ($current_cat && isset($current_cat->slug)) {
                                $products_args['category'] = array($current_cat->slug);
                            }
                        }
                        
                        $products_query = wc_get_products($products_args);
                        $products = $products_query->products;
                        $total_products = $products_query->total;
                        
                        if ( !empty($products) ) {
                            // Enhanced product loop with glauss styling
                            echo '<div class="products-grid" data-columns="3">';
                            
                            foreach ($products as $product) {
                                echo '<div class="product-item">';
                                
                                // Set up global post data for the product
                                $GLOBALS['post'] = get_post($product->get_id());
                                setup_postdata($GLOBALS['post']);
                                
                                // Load the product content template
                                wc_get_template_part( 'content', 'product' );
                                
                                echo '</div>';
                            }
                            
                            wp_reset_postdata();
                            
                            echo '</div>'; // Close products-grid
                            
                            // Show pagination if needed
                            if ($products_query->max_num_pages > 1) {
                                echo '<nav class="woocommerce-pagination">';
                                echo paginate_links(array(
                                    'total' => $products_query->max_num_pages,
                                    'current' => max(1, get_query_var('paged')),
                                    'format' => '?paged=%#%',
                                    'prev_text' => '&laquo; Previous',
                                    'next_text' => 'Next &raquo;'
                                ));
                                echo '</nav>';
                            }
                        } else {
                            /**
                             * Enhanced no products found section
                             */
                            echo '<div class="no-products-found text-center py-5">';
                            echo '<div class="no-products-icon mb-4">';
                            echo '<i class="fas fa-search fa-3x text-muted"></i>';
                            echo '</div>';
                            echo '<h3 class="mb-3">' . esc_html__( 'No products found', 'shipa-child' ) . '</h3>';
                            echo '<p class="text-muted mb-4">' . esc_html__( 'Sorry, no products match your current selection.', 'shipa-child' ) . '</p>';
                            
                            // Suggestions
                            echo '<div class="suggestions">';
                            echo '<h5 class="mb-3">' . esc_html__( 'Try:', 'shipa-child' ) . '</h5>';
                            echo '<ul class="list-unstyled">';
                            echo '<li>' . esc_html__( 'Removing some filters', 'shipa-child' ) . '</li>';
                            echo '<li>' . esc_html__( 'Using different keywords', 'shipa-child' ) . '</li>';
                            echo '<li>' . esc_html__( 'Browsing our categories', 'shipa-child' ) . '</li>';
                            echo '</ul>';
                            echo '</div>';
                            
                            // Show featured products as alternatives
                            $featured_products = shipa_get_featured_products( 4 );
                            if ( ! empty( $featured_products ) ) {
                                echo '<div class="featured-alternatives mt-5">';
                                echo '<h4 class="mb-4">' . esc_html__( 'Featured Products', 'shipa-child' ) . '</h4>';
                                echo '<div class="row">';
                                foreach ( $featured_products as $featured_product ) {
                                    echo '<div class="col-md-3 col-sm-6 mb-4">';
                                    $GLOBALS['post'] = get_post( $featured_product->get_id() );
                                    setup_postdata( $GLOBALS['post'] );
                                    wc_get_template_part( 'content', 'product' );
                                    echo '</div>';
                                }
                                wp_reset_postdata();
                                echo '</div>';
                                echo '</div>';
                            }
                            
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </main>


</div>

<!-- Enhanced CSS for glauss styling -->
<style>
.bg-gradient {
    background: linear-gradient(135deg, #2c5aa0 0%, #39FF14 100%);
}

.products-grid {
    display: grid;
    gap: 30px;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
}

.products-grid[data-columns="2"] {
    grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
}

.products-grid[data-columns="4"] {
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
}

.products-grid.list-view {
    grid-template-columns: 1fr;
}

.products-grid.list-view .product-item {
    display: flex;
    align-items: center;
    padding: 20px;
    border: 1px solid #f5f5f5;
    border-radius: 8px;
    background: #fff;
}

.view-toggle .btn {
    border-radius: 0;
}

.view-toggle .btn:first-child {
    border-radius: 4px 0 0 4px;
}

.view-toggle .btn:last-child {
    border-radius: 0 4px 4px 0;
    border-left: 0;
}

.shop-controls .woocommerce-ordering select {
    border: 1px solid #ddd;
    border-radius: 4px;
    padding: 8px 12px;
    background: #fff;
}

.no-products-found {
    background: #f8f9fa;
    border-radius: 8px;
    margin: 2rem 0;
}

@media (max-width: 768px) {
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }
    
    .shop-controls .row {
        flex-direction: column;
        gap: 1rem;
    }
    
    .shop-ordering {
        justify-content: center !important;
    }
}
</style>

<?php
get_footer( 'shop' );

/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */