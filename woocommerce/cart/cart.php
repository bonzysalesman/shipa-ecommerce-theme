<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * @package SHIPA Child Theme
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' ); ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            
            <div class="cart-page-header mb-5">
                <h1 class="page-title display-2 text-center mb-3">
                    <?php esc_html_e( 'Shopping Cart', 'shipa-child' ); ?>
                </h1>
                <p class="lead text-center text-gray-600">
                    <?php esc_html_e( 'Review your items before checkout', 'shipa-child' ); ?>
                </p>
            </div>

            <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
                <?php do_action( 'woocommerce_before_cart_table' ); ?>

                <div class="cart-content-wrapper">
                    <div class="row">
                        
                        <!-- Cart Items -->
                        <div class="col-lg-8 col-md-7 mb-4">
                            <div class="cart-items-container bg-white p-4 rounded shadow-sm">
                                
                                <div class="cart-items-header mb-4">
                                    <h3 class="h4 mb-0"><?php esc_html_e( 'Your Items', 'shipa-child' ); ?></h3>
                                </div>

                                <table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th class="product-thumbnail"><?php esc_html_e( 'Product', 'shipa-child' ); ?></th>
                                            <th class="product-name">&nbsp;</th>
                                            <th class="product-price"><?php esc_html_e( 'Price', 'shipa-child' ); ?></th>
                                            <th class="product-quantity"><?php esc_html_e( 'Quantity', 'shipa-child' ); ?></th>
                                            <th class="product-subtotal"><?php esc_html_e( 'Subtotal', 'shipa-child' ); ?></th>
                                            <th class="product-remove">&nbsp;</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php do_action( 'woocommerce_before_cart_contents' ); ?>

                                        <?php
                                        foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
                                            $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
                                            $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

                                            if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
                                                $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                                                ?>
                                                <tr class="woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">

                                                    <td class="product-thumbnail">
                                                        <?php
                                                        $thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );

                                                        if ( ! $product_permalink ) {
                                                            echo $thumbnail; // PHPCS: XSS ok.
                                                        } else {
                                                            printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail ); // PHPCS: XSS ok.
                                                        }
                                                        ?>
                                                    </td>

                                                    <td class="product-name" data-title="<?php esc_attr_e( 'Product', 'shipa-child' ); ?>">
                                                        <div class="product-info">
                                                            <?php
                                                            if ( ! $product_permalink ) {
                                                                echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) . '&nbsp;' );
                                                            } else {
                                                                echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s" class="product-title">%s</a>', esc_url( $product_permalink ), $_product->get_name() ), $cart_item, $cart_item_key ) );
                                                            }

                                                            do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );

                                                            // Meta data (like variations)
                                                            echo wc_get_formatted_cart_item_data( $cart_item ); // PHPCS: XSS ok.
                                                            
                                                            // Backorder notification.
                                                            if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
                                                                echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'shipa-child' ) . '</p>', $product_id ) );
                                                            }
                                                            ?>
                                                            
                                                            <?php
                                                            // Display customization details
                                                            if (isset($cart_item['product_customization'])) {
                                                                wc_get_template('cart/cart-item-customization.php', array('cart_item' => $cart_item), '', get_stylesheet_directory() . '/woocommerce/');
                                                            }
                                                            ?>
                                                        </div>
                                                    </td>

                                                    <td class="product-price" data-title="<?php esc_attr_e( 'Price', 'shipa-child' ); ?>">
                                                        <?php
                                                            echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
                                                        ?>
                                                    </td>

                                                    <td class="product-quantity" data-title="<?php esc_attr_e( 'Quantity', 'shipa-child' ); ?>">
                                                        <?php
                                                        if ( $_product->is_sold_individually() ) {
                                                            $product_quantity = sprintf( '1 <input type="hidden" name="cart[%s][qty]" value="1" />', $cart_item_key );
                                                        } else {
                                                            $product_quantity = woocommerce_quantity_input(
                                                                array(
                                                                    'input_name'   => "cart[{$cart_item_key}][qty]",
                                                                    'input_value'  => $cart_item['quantity'],
                                                                    'max_value'    => $_product->get_max_purchase_quantity(),
                                                                    'min_value'    => '0',
                                                                    'product_name' => $_product->get_name(),
                                                                ),
                                                                $_product,
                                                                false
                                                            );
                                                        }

                                                        echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // PHPCS: XSS ok.
                                                        ?>
                                                    </td>

                                                    <td class="product-subtotal" data-title="<?php esc_attr_e( 'Subtotal', 'shipa-child' ); ?>">
                                                        <?php
                                                            echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
                                                        ?>
                                                    </td>

                                                    <td class="product-remove">
                                                        <?php
                                                            echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                                                'woocommerce_cart_item_remove_link',
                                                                sprintf(
                                                                    '<a href="%s" class="remove btn btn-outline-danger btn-sm" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times;</a>',
                                                                    esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
                                                                    esc_html__( 'Remove this item', 'shipa-child' ),
                                                                    esc_attr( $product_id ),
                                                                    esc_attr( $_product->get_sku() )
                                                                ),
                                                                $cart_item_key
                                                            );
                                                        ?>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>

                                        <?php do_action( 'woocommerce_cart_contents' ); ?>

                                        <tr>
                                            <td colspan="6" class="actions">
                                                <div class="cart-actions d-flex justify-content-between align-items-center">
                                                    <div class="coupon-section">
                                                        <?php if ( wc_coupons_enabled() ) { ?>
                                                            <div class="coupon d-flex">
                                                                <label for="coupon_code" class="sr-only"><?php esc_html_e( 'Coupon:', 'shipa-child' ); ?></label>
                                                                <input type="text" name="coupon_code" class="form-control me-2" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Coupon code', 'shipa-child' ); ?>" />
                                                                <button type="submit" class="btn btn-outline-primary" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'shipa-child' ); ?>"><?php esc_html_e( 'Apply coupon', 'shipa-child' ); ?></button>
                                                            </div>
                                                        <?php } ?>
                                                    </div>

                                                    <button type="submit" class="btn btn-secondary" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'shipa-child' ); ?>"><?php esc_html_e( 'Update cart', 'shipa-child' ); ?></button>
                                                </div>

                                                <?php do_action( 'woocommerce_cart_actions' ); ?>

                                                <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
                                            </td>
                                        </tr>

                                        <?php do_action( 'woocommerce_after_cart_contents' ); ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Cart Totals -->
                        <div class="col-lg-4 col-md-5">
                            <div class="cart-collaterals">
                                <?php
                                    /**
                                     * Cart collaterals hook.
                                     *
                                     * @hooked woocommerce_cross_sell_display
                                     * @hooked woocommerce_cart_totals - 10
                                     */
                                    do_action( 'woocommerce_cart_collaterals' );
                                ?>
                            </div>
                        </div>

                    </div>
                </div>

                <?php do_action( 'woocommerce_after_cart_table' ); ?>
            </form>

            <?php do_action( 'woocommerce_before_cart_collaterals' ); ?>

            <?php do_action( 'woocommerce_after_cart_collaterals' ); ?>

        </div>
    </div>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>