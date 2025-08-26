<?php
/**
 * Enhanced Single Product Content Template
 *
 * This template provides enhanced product information layout with improved
 * semantic markup, visual hierarchy, and responsive design.
 *
 * @package SHIPA Child Theme
 * @version 1.0.0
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
    echo get_the_password_form();
    return;
}
?>

<article id="product-<?php the_ID(); ?>" <?php wc_product_class( 'single-product-wrapper enhanced-product-layout', $product ); ?> itemscope itemtype="http://schema.org/Product">
    
    <!-- Structured Data -->
    <meta itemprop="name" content="<?php the_title_attribute(); ?>">
    <meta itemprop="url" content="<?php the_permalink(); ?>">
    <?php if ($product->get_image_id()) : ?>
        <meta itemprop="image" content="<?php echo wp_get_attachment_image_url($product->get_image_id(), 'full'); ?>">
    <?php endif; ?>
    <meta itemprop="description" content="<?php echo esc_attr(wp_strip_all_tags(get_the_excerpt())); ?>">
    <meta itemprop="brand" content="<?php echo esc_attr(get_bloginfo('name')); ?>">
    <meta itemprop="sku" content="<?php echo esc_attr($product->get_sku()); ?>">

    <div class="product-main-content">
        <div class="container">
            <div class="row">
                
                <!-- Enhanced Product Gallery Section -->
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <section class="product-gallery-section" aria-label="<?php esc_attr_e( 'Product Images', 'shipa-child' ); ?>">
                        <div class="shipa-enhanced-product-gallery position-relative" id="product-gallery">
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
                    </section>
                </div>

                <!-- Enhanced Product Information Section -->
                <div class="col-lg-6">
                    <section class="product-info-section" aria-label="<?php esc_attr_e( 'Product Information', 'shipa-child' ); ?>">
                        <div class="shipa-product-summary" id="product-summary">
                            
                            <!-- Product Title and Rating Section -->
                            <header class="product-title-section">
                                <h1 class="product_title entry-title" itemprop="name"><?php the_title(); ?></h1>
                                
                                <?php if ( wc_review_ratings_enabled() ) : ?>
                                    <div class="woocommerce-product-rating" itemprop="aggregateRating" itemscope itemtype="http://schema.org/AggregateRating">
                                        <?php 
                                        $rating_count = $product->get_rating_count();
                                        $review_count = $product->get_review_count();
                                        $average = $product->get_average_rating();
                                        ?>
                                        
                                        <?php if ( $rating_count > 0 ) : ?>
                                            <div class="star-rating" title="<?php printf( __( 'Rated %s out of 5', 'woocommerce' ), $average ); ?>">
                                                <span style="width:<?php echo ( ( $average / 5 ) * 100 ); ?>%">
                                                    <strong class="rating"><?php echo esc_html( $average ); ?></strong> <?php printf( __( 'out of %s5%s', 'woocommerce' ), '<span>', '</span>' ); ?>
                                                    <?php printf( _n( 'based on %s customer rating', 'based on %s customer ratings', $rating_count, 'woocommerce' ), '<span class="rating">' . $rating_count . '</span>' ); ?>
                                                </span>
                                            </div>
                                            
                                            <meta itemprop="ratingValue" content="<?php echo esc_attr( $average ); ?>" />
                                            <meta itemprop="reviewCount" content="<?php echo esc_attr( $review_count ); ?>" />
                                            
                                            <?php if ( comments_open() ) : ?>
                                                <a href="#reviews" class="woocommerce-review-link" rel="nofollow">
                                                    <span class="rating-count"><?php printf( _n( '%s review', '%s reviews', $review_count, 'woocommerce' ), '<span class="count">' . esc_html( $review_count ) . '</span>' ); ?></span>
                                                </a>
                                            <?php endif; ?>
                                        <?php else : ?>
                                            <div class="no-rating">
                                                <span class="star-rating">
                                                    <span style="width:0%"></span>
                                                </span>
                                                <?php if ( comments_open() ) : ?>
                                                    <a href="#reviews" class="woocommerce-review-link" rel="nofollow">
                                                        <?php esc_html_e( 'Be the first to review', 'shipa-child' ); ?>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Enhanced Price Display -->
                                <div class="price-section" itemprop="offers" itemscope itemtype="http://schema.org/Offer">
                                    <meta itemprop="priceCurrency" content="<?php echo esc_attr( get_woocommerce_currency() ); ?>" />
                                    <meta itemprop="price" content="<?php echo esc_attr( wc_get_price_to_display( $product ) ); ?>" />
                                    <meta itemprop="availability" content="<?php echo $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'; ?>" />
                                    
                                    <?php echo $product->get_price_html(); ?>
                                </div>
                                
                                <!-- Short Description -->
                                <?php if ( $product->get_short_description() ) : ?>
                                    <div class="woocommerce-product-details__short-description" itemprop="description">
                                        <?php echo apply_filters( 'woocommerce_short_description', $product->get_short_description() ); ?>
                                    </div>
                                <?php endif; ?>
                            </header>
                            
                            <!-- Enhanced Stock Status -->
                            <?php if ( $product->is_in_stock() ) : ?>
                                <div class="stock-status in-stock" role="status" aria-live="polite">
                                    <?php 
                                    if ( $product->managing_stock() && $product->get_stock_quantity() <= get_option( 'woocommerce_notify_low_stock_amount' ) ) {
                                        echo '<span class="low-stock">' . sprintf( __( 'Only %s left in stock', 'shipa-child' ), $product->get_stock_quantity() ) . '</span>';
                                    } else {
                                        echo '<span>' . __( 'In stock', 'shipa-child' ) . '</span>';
                                    }
                                    ?>
                                </div>
                            <?php else : ?>
                                <div class="stock-status out-of-stock" role="status" aria-live="polite">
                                    <span><?php esc_html_e( 'Out of stock', 'shipa-child' ); ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Enhanced Add to Cart Form -->
                            <div class="product-add-to-cart-section">
                                <?php woocommerce_template_single_add_to_cart(); ?>
                            </div>
                            
                            <!-- Trust Badges Section -->
                            <div class="trust-badges-section mt-4">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="trust-badge d-flex align-items-center">
                                            <i class="fas fa-shipping-fast text-primary me-2" aria-hidden="true"></i>
                                            <div>
                                                <div class="badge-title"><?php esc_html_e( 'Free Shipping', 'shipa-child' ); ?></div>
                                                <div class="badge-subtitle"><?php esc_html_e( 'On orders over $50', 'shipa-child' ); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="trust-badge d-flex align-items-center">
                                            <i class="fas fa-undo text-primary me-2" aria-hidden="true"></i>
                                            <div>
                                                <div class="badge-title"><?php esc_html_e( '30-Day Returns', 'shipa-child' ); ?></div>
                                                <div class="badge-subtitle"><?php esc_html_e( 'Easy returns', 'shipa-child' ); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="trust-badge d-flex align-items-center">
                                            <i class="fas fa-shield-alt text-primary me-2" aria-hidden="true"></i>
                                            <div>
                                                <div class="badge-title"><?php esc_html_e( 'Secure Payment', 'shipa-child' ); ?></div>
                                                <div class="badge-subtitle"><?php esc_html_e( 'SSL protected', 'shipa-child' ); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="trust-badge d-flex align-items-center">
                                            <i class="fas fa-headset text-primary me-2" aria-hidden="true"></i>
                                            <div>
                                                <div class="badge-title"><?php esc_html_e( '24/7 Support', 'shipa-child' ); ?></div>
                                                <div class="badge-subtitle"><?php esc_html_e( 'Always here to help', 'shipa-child' ); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Enhanced Product Meta -->
                            <div class="product-meta-section mt-4 pt-4 border-top">
                                <div class="row">
                                    <div class="col-md-6">
                                        <?php if ( wc_product_sku_enabled() && ( $product->get_sku() || $product->is_type( 'variable' ) ) ) : ?>
                                            <div class="meta-item mb-2">
                                                <span class="meta-label"><?php esc_html_e( 'SKU:', 'shipa-child' ); ?></span>
                                                <span class="meta-value" itemprop="sku"><?php echo ( $sku = $product->get_sku() ) ? $sku : esc_html__( 'N/A', 'shipa-child' ); ?></span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ( $product->get_weight() ) : ?>
                                            <div class="meta-item mb-2" itemprop="weight" itemscope itemtype="http://schema.org/QuantitativeValue">
                                                <span class="meta-label"><?php esc_html_e( 'Weight:', 'shipa-child' ); ?></span>
                                                <span class="meta-value">
                                                    <span itemprop="value"><?php echo esc_html( $product->get_weight() ); ?></span>
                                                    <span itemprop="unitCode"><?php echo esc_html( get_option( 'woocommerce_weight_unit' ) ); ?></span>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ( $product->get_dimensions( false ) ) : ?>
                                            <div class="meta-item mb-2">
                                                <span class="meta-label"><?php esc_html_e( 'Dimensions:', 'shipa-child' ); ?></span>
                                                <span class="meta-value"><?php echo esc_html( $product->get_dimensions( false ) ); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <?php echo wc_get_product_category_list( $product->get_id(), ', ', '<div class="meta-item mb-2"><span class="meta-label">' . _n( 'Category:', 'Categories:', count( $product->get_category_ids() ), 'shipa-child' ) . '</span> <span class="meta-value">', '</span></div>' ); ?>
                                        
                                        <?php echo wc_get_product_tag_list( $product->get_id(), ', ', '<div class="meta-item mb-2"><span class="meta-label">' . _n( 'Tag:', 'Tags:', count( $product->get_tag_ids() ), 'shipa-child' ) . '</span> <span class="meta-value">', '</span></div>' ); ?>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Enhanced Social Sharing -->
                            <div class="social-sharing-section mt-4 pt-4 border-top">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <span class="share-label"><?php esc_html_e( 'Share this product:', 'shipa-child' ); ?></span>
                                    <div class="social-links d-flex gap-2">
                                        <?php
                                        $product_title = get_the_title();
                                        $product_url = get_permalink();
                                        $product_image = get_the_post_thumbnail_url( $product->get_id(), 'full' );
                                        
                                        $sharing_links = array(
                                            'facebook'  => array(
                                                'url' => 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode( $product_url ),
                                                'icon' => 'fab fa-facebook-f',
                                                'label' => __( 'Share on Facebook', 'shipa-child' )
                                            ),
                                            'twitter'   => array(
                                                'url' => 'https://twitter.com/intent/tweet?url=' . urlencode( $product_url ) . '&text=' . urlencode( $product_title ),
                                                'icon' => 'fab fa-twitter',
                                                'label' => __( 'Share on Twitter', 'shipa-child' )
                                            ),
                                            'pinterest' => array(
                                                'url' => 'https://pinterest.com/pin/create/button/?url=' . urlencode( $product_url ) . '&media=' . urlencode( $product_image ) . '&description=' . urlencode( $product_title ),
                                                'icon' => 'fab fa-pinterest',
                                                'label' => __( 'Share on Pinterest', 'shipa-child' )
                                            ),
                                            'whatsapp'  => array(
                                                'url' => 'https://wa.me/?text=' . urlencode( $product_title . ' - ' . $product_url ),
                                                'icon' => 'fab fa-whatsapp',
                                                'label' => __( 'Share on WhatsApp', 'shipa-child' )
                                            ),
                                            'email'     => array(
                                                'url' => 'mailto:?subject=' . rawurlencode( $product_title ) . '&body=' . rawurlencode( $product_title . ' - ' . $product_url ),
                                                'icon' => 'fas fa-envelope',
                                                'label' => __( 'Share via Email', 'shipa-child' )
                                            ),
                                        );
                                        
                                        foreach ( $sharing_links as $platform => $data ) : ?>
                                            <a href="<?php echo esc_url( $data['url'] ); ?>" 
                                               class="social-link btn btn-outline-secondary btn-sm" 
                                               target="_blank" 
                                               rel="noopener noreferrer"
                                               aria-label="<?php echo esc_attr( $data['label'] ); ?>"
                                               title="<?php echo esc_attr( $data['label'] ); ?>">
                                                <i class="<?php echo esc_attr( $data['icon'] ); ?>" aria-hidden="true"></i>
                                            </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Additional Content -->
    <div class="product-additional-content mt-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <?php
                    /**
                     * Hook: woocommerce_after_single_product_summary.
                     *
                     * @hooked woocommerce_output_product_data_tabs - 10
                     * @hooked woocommerce_upsell_display - 15
                     * @hooked woocommerce_output_related_products - 20
                     */
                    do_action( 'woocommerce_after_single_product_summary' );
                    ?>
                </div>
            </div>
        </div>
    </div>

</article>

<?php do_action( 'woocommerce_after_single_product' ); ?>