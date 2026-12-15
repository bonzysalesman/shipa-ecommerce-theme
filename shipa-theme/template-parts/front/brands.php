<?php
/**
 * Shop By Brand: WooCommerce brands (Products > Brands) with their logos.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

if ( ! taxonomy_exists( 'product_brand' ) ) {
	return;
}
$shipa_brands = get_terms(
	array(
		'taxonomy'   => 'product_brand',
		'hide_empty' => true,
		'number'     => 12,
		'orderby'    => 'menu_order', // Products > Brands drag-and-drop order.
	)
);
if ( is_wp_error( $shipa_brands ) || ! $shipa_brands ) {
	return;
}
?>
<section id="featured-brands" class="front-section py-5">
	<div class="container">
		<h2 class="section-heading text-center"><?php esc_html_e( 'Shop By Brand', 'shipa' ); ?></h2>
		<ul class="brand-list row g-4 justify-content-center align-items-center list-unstyled mb-0">
			<?php foreach ( $shipa_brands as $shipa_brand ) : ?>
				<?php $shipa_logo = absint( get_term_meta( $shipa_brand->term_id, 'thumbnail_id', true ) ); ?>
				<li class="col-6 col-sm-4 col-md-3 col-lg-2">
					<a class="brand-logo" href="<?php echo esc_url( get_term_link( $shipa_brand ) ); ?>">
						<?php
						if ( $shipa_logo ) {
							echo wp_get_attachment_image(
								$shipa_logo,
								'medium',
								false,
								array(
									'alt'     => $shipa_brand->name,
									'loading' => 'lazy',
								)
							);
						} else {
							echo '<span class="brand-name">' . esc_html( $shipa_brand->name ) . '</span>';
						}
						?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
