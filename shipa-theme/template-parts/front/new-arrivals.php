<?php
/**
 * New Arrivals: the four newest published products.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
$shipa_has_products = wc_get_products(
	array(
		'limit'  => 1,
		'status' => 'publish',
		'return' => 'ids',
	)
);
if ( ! $shipa_has_products ) {
	return;
}
?>
<section id="new-arrivals" class="front-section py-5">
	<div class="container">
		<h2 class="section-heading text-center"><?php esc_html_e( 'New Arrivals', 'shipa' ); ?></h2>
		<?php echo do_shortcode( '[products limit="4" columns="4" orderby="date" order="DESC" visibility="visible"]' ); ?>
		<p class="text-center mt-2 mb-0">
			<a class="btn btn-outline-dark" href="<?php echo esc_url( shipa_shop_url() ); ?>"><?php esc_html_e( 'Shop all', 'shipa' ); ?></a>
		</p>
	</div>
</section>
