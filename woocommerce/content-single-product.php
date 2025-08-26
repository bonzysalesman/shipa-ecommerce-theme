<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * @package SHIPA Child Theme
 */

defined( 'ABSPATH' ) || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
    echo get_the_password_form(); // WPCS: XSS ok.
    return;
}
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'single-product-wrapper', $product ); ?>>

    <div class="product-main-content">
        <div class="container-fluid">
            <div class="row">
                
                <!-- Product Images Column -->
                <div class="col-lg-6 col-md-6 mb-4">
                    <div class="product-images-container">
                        <?php
                        /**
                         * Hook: woocommerce_before_single_product_summary.
                         *
                         * @hooked woocommerce_show_product_sale_flash - 10
                         * @hooked woocommerce_show_product_images - 20
                         */
                        do_action( 'woocommerce_before_single_product_summary' );
                        ?>
                    </div>
                </div>

                <!-- Product Summary Column -->
                <div class="col-lg-6 col-md-6">
                    <div class="product-summary shipa-product-summary p-4">
                        
                        <!-- Product Title -->
                        <header class="product-title-section">
                            <h1 class="product_title entry-title h2 mb-3"><?php the_title(); ?></h1>

                            <!-- Product Rating -->
                            <?php if ( wc_review_ratings_enabled() ) : ?>
                                <div class="woocommerce-product-rating mb-3">
                                    <?php echo wc_get_rating_html( $product->get_average_rating() ); ?>
                                    <span class="rating-count text-gray-600 ms-2">
                                        (<?php echo $product->get_review_count(); ?> <?php esc_html_e( 'reviews', 'shipa-child' ); ?>)
                                    </span>
                                </div>
                            <?php endif; ?>

                            <!-- Product Price -->
                            <div class="price-section mb-4">
                                <?php echo $product->get_price_html(); ?>
                            </div>
                        </header>

                        <!-- Product Short Description -->
                        <?php if ( $product->get_short_description() ) : ?>
                            <div class="product-short-description mb-4">
                                <?php echo apply_filters( 'woocommerce_short_description', $product->get_short_description() ); ?>
                            </div>
                        <?php endif; ?>

                        <!-- Add to Cart Form -->
                        <div class="product-add-to-cart mb-4">
                            <?php woocommerce_template_single_add_to_cart(); ?>
                        </div>

                        <!-- Product Meta -->
                        <div class="product-meta">
                            <?php woocommerce_template_single_meta(); ?>
                        </div>

                        <!-- Social Sharing -->
                        <?php if ( function_exists( 'woocommerce_template_single_sharing' ) ) : ?>
                            <div class="product-sharing mt-4">
                                <?php woocommerce_template_single_sharing(); ?>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Enhanced Product Tabs -->
    <div class="product-additional-content mt-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <?php
                    // Remove default WooCommerce tabs and replace with our enhanced version
                    remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
                    
                    // Include our custom tabs template
                    wc_get_template( 'single-product/tabs.php' );
                    
                    /**
                     * Hook: woocommerce_after_single_product_summary.
                     *
                     * @hooked woocommerce_upsell_display - 15
                     * @hooked woocommerce_output_related_products - 20
                     */
                    do_action( 'woocommerce_after_single_product_summary' );
                    ?>
                </div>
            </div>
        </div>
    </div>

</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>