<?php
/**
 * WooCommerce changes on top of the parent's inc/woocommerce.php.
 *
 * The _s_woocommerce_* functions below replace the parent's pluggable ones;
 * this file loads first because a child's functions.php runs before the parent's.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

/**
 * Larger product images than the parent's 150px / 300px defaults.
 */
function shipa_woocommerce_setup() {
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 4,
				'min_columns'     => 1,
				'max_columns'     => 6,
			),
		)
	);
}
add_action( 'after_setup_theme', 'shipa_woocommerce_setup', 11 );

/**
 * Shop pages are full width: no shop sidebar.
 */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Open WooCommerce's main content (replaces the parent's wrapper).
 */
function _s_woocommerce_wrapper_before() {
	echo '<main id="primary" class="site-main shipa-shop">';
}

/**
 * Close WooCommerce's main content.
 */
function _s_woocommerce_wrapper_after() {
	echo '</main><!-- #primary -->';
}

/**
 * Header cart link with an item count. Keeps the parent's "cart-contents"
 * class, which its cart fragment uses to refresh this link after AJAX
 * add-to-cart.
 */
function _s_woocommerce_cart_link() {
	$count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	$label = sprintf(
		/* translators: %d: number of items in the cart. */
		_n( 'Cart, %d item', 'Cart, %d items', $count, 'shipa' ),
		$count
	);
	?>
	<a class="nav-link cart-contents" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php echo esc_attr( $label ); ?>">
		<?php echo shipa_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
		<span class="cart-count" aria-hidden="true"><?php echo esc_html( number_format_i18n( $count ) ); ?></span>
	</a>
	<?php
}

/**
 * The header cart: just the link (the parent's version adds a mini-cart widget).
 */
function _s_woocommerce_header_cart() {
	echo '<li class="nav-item' . ( is_cart() ? ' current-menu-item' : '' ) . '">';
	_s_woocommerce_cart_link();
	echo '</li>';
}

/**
 * Four related products in one row.
 *
 * @param array $args Related products args.
 * @return array
 */
function shipa_related_products_args( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'shipa_related_products_args', 20 );

/**
 * Show the loti as "M" (maloti), as SHIPA does, instead of WooCommerce's "L".
 *
 * @param string $symbol   Currency symbol.
 * @param string $currency Currency code.
 * @return string
 */
function shipa_currency_symbol( $symbol, $currency ) {
	return 'LSL' === $currency ? 'M' : $symbol;
}
add_filter( 'woocommerce_currency_symbol', 'shipa_currency_symbol', 10, 2 );

/**
 * "Quick Add" on product cards that add straight to the cart. Variable and
 * out-of-stock products keep WooCommerce's "Select options" / "Read more".
 *
 * @param string     $text    Button text.
 * @param WC_Product $product Product.
 * @return string
 */
function shipa_loop_add_to_cart_text( $text, $product ) {
	if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		return __( 'Quick Add', 'shipa' );
	}
	return $text;
}
add_filter( 'woocommerce_product_add_to_cart_text', 'shipa_loop_add_to_cart_text', 10, 2 );

/**
 * Let brands keep their drag-and-drop order (Products > Brands) on the front
 * end too. WooCommerce only registers this in the admin.
 *
 * @param string[] $taxonomies Sortable taxonomies.
 * @return string[]
 */
function shipa_sortable_brands( $taxonomies ) {
	$taxonomies[] = 'product_brand';
	return array_unique( $taxonomies );
}
add_filter( 'woocommerce_sortable_taxonomies', 'shipa_sortable_brands' );
