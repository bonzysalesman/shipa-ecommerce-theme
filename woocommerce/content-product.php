<?php
/**
 * The template for displaying product content within loops
 * Updated to match NEW ARRIVALS section styling from mockup
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * @package SHIPA Child Theme
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}

// Get product data
$product_id = $product->get_id();
$product_name = $product->get_name();
$product_permalink = get_permalink( $product_id );
$is_on_sale = $product->is_on_sale();
$product_image_url = wp_get_attachment_image_url( $product->get_image_id(), 'woocommerce_thumbnail' );
if ( ! $product_image_url ) {
    $product_image_url = wc_placeholder_img_src();
}
?>

<div class="col-md-6 col-lg-3 mb-4">
    <div class="product-card">
        <!-- Product Image -->
        <div class="product-image" style="background-image: url('<?php echo esc_url( $product_image_url ); ?>');"></div>
        
        <!-- Product Info -->
        <div class="card-body">
            <h5 class="card-title">
                <a href="<?php echo esc_url( $product_permalink ); ?>" class="text-decoration-none text-dark">
                    <?php echo esc_html( $product_name ); ?>
                </a>
            </h5>
            
            <p class="card-text product-price">
                <?php echo $product->get_price_html(); ?>
            </p>
            
            <?php if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) : ?>
                <button class="btn btn-outline-dark btn-sm quick-add-btn" 
                        data-product-id="<?php echo esc_attr( $product_id ); ?>"
                        data-product-url="<?php echo esc_url( $product->add_to_cart_url() ); ?>">
                    Quick Add
                </button>
            <?php else : ?>
                <a href="<?php echo esc_url( $product_permalink ); ?>" class="btn btn-outline-dark btn-sm">
                    View Options
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>