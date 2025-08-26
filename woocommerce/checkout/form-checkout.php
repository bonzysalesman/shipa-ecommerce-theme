<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * @package SHIPA Child Theme
 */

defined( 'ABSPATH' ) || exit;

// Check if cart is empty
if ( ! WC()->cart->is_empty() ) : ?>

<div class="checkout-header mb-5">
    <h1 class="page-title text-center"><?php esc_html_e( 'Checkout', 'shipa-child' ); ?></h1>
    <div class="checkout-steps">
        <div class="step active">
            <div class="step-number">1</div>
            <div class="step-title"><?php esc_html_e( 'Shipping', 'shipa-child' ); ?></div>
        </div>
        <div class="step">
            <div class="step-number">2</div>
            <div class="step-title"><?php esc_html_e( 'Payment', 'shipa-child' ); ?></div>
        </div>
        <div class="step">
            <div class="step-number">3</div>
            <div class="step-title"><?php esc_html_e( 'Confirmation', 'shipa-child' ); ?></div>
        </div>
    </div>
</div>

<?php
// Show notices
do_action( 'woocommerce_before_checkout_form', $checkout );

// If checkout registration is disabled and not logged in, the user cannot checkout.
if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
    echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
    return;
}
?>

<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">

    <div class="row">
        <?php if ( $checkout->get_checkout_fields() ) : ?>
            
            <div class="col-lg-7 col-md-6">
                
                <?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
                
                <div id="customer_details">
                    <?php do_action( 'woocommerce_checkout_billing' ); ?>
                    <?php do_action( 'woocommerce_checkout_shipping' ); ?>
                </div>
                
                <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
                
            </div>
            
        <?php endif; ?>
        
        <div class="col-lg-5 col-md-6">
            <div class="order-review-wrapper">
                
                <h3 id="order_review_heading"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h3>
                
                <?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
                
                <div id="order_review" class="woocommerce-checkout-review-order">
                    <?php do_action( 'woocommerce_checkout_order_review' ); ?>
                </div>
                
                <?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
                
            </div>
        </div>
        
    </div>

</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>

<?php else : ?>

<div class="cart-empty-wrapper text-center py-5">
    <div class="cart-empty-icon">
        <i class="fas fa-shopping-cart"></i>
    </div>
    <h2 class="cart-empty-title"><?php esc_html_e( 'Your cart is empty', 'shipa-child' ); ?></h2>
    <p class="cart-empty-text"><?php esc_html_e( 'Looks like you haven\'t added any items to your cart yet.', 'shipa-child' ); ?></p>
    <div class="return-to-shop">
        <a class="button btn btn-primary" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
            <?php esc_html_e( 'Return to shop', 'woocommerce' ); ?>
        </a>
    </div>
</div>

<?php endif; ?>