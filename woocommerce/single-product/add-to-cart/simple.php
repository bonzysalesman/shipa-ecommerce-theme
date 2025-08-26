<?php
/**
 * Simple product add to cart
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/add-to-cart/simple.php.
 *
 * @package SHIPA Child Theme
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product->is_purchasable() ) {
	return;
}

echo wc_get_stock_html( $product ); // WPCS: XSS ok.

if ( $product->is_in_stock() ) : ?>

	<?php do_action( 'woocommerce_before_add_to_cart_form' ); ?>

	<form class="cart" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data'>
		
		<!-- Enhanced Stock Status Display -->
		<?php
		$stock_status_class = 'in-stock';
		$stock_message = __( 'In stock', 'shipa-child' );
		
		if ( ! $product->is_in_stock() ) {
			$stock_status_class = 'out-of-stock';
			$stock_message = __( 'Out of stock', 'shipa-child' );
		} elseif ( $product->get_stock_quantity() && $product->get_stock_quantity() <= 5 ) {
			$stock_status_class = 'low-stock';
			$stock_message = sprintf( 
				_n( 'Only %s left in stock', 'Only %s left in stock', $product->get_stock_quantity(), 'shipa-child' ), 
				$product->get_stock_quantity() 
			);
		}
		?>
		<div class="stock-status <?php echo esc_attr( $stock_status_class ); ?>">
			<span><?php echo esc_html( $stock_message ); ?></span>
		</div>

		<?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>

		<?php
		do_action( 'woocommerce_before_add_to_cart_quantity' );

		woocommerce_quantity_input(
			array(
				'min_value'   => apply_filters( 'woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product ),
				'max_value'   => apply_filters( 'woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product ),
				'input_value' => isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : $product->get_min_purchase_quantity(), // WPCS: CSRF ok, input var ok.
			)
		);

		do_action( 'woocommerce_after_add_to_cart_quantity' );
		?>

		<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="single_add_to_cart_button button alt<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>"<?php echo $product->is_in_stock() ? '' : ' disabled'; ?>>
			<span class="button-text"><?php echo esc_html( $product->single_add_to_cart_text() ); ?></span>
		</button>

		<?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>
	</form>

	<?php do_action( 'woocommerce_after_add_to_cart_form' ); ?>

<?php else : ?>
	
	<!-- Out of Stock Display -->
	<div class="stock-status out-of-stock">
		<span><?php esc_html_e( 'This product is currently out of stock and unavailable.', 'shipa-child' ); ?></span>
	</div>
	
	<button type="button" class="single_add_to_cart_button button alt disabled out-of-stock" disabled>
		<span class="button-text"><?php esc_html_e( 'Out of Stock', 'shipa-child' ); ?></span>
	</button>

<?php endif; ?>