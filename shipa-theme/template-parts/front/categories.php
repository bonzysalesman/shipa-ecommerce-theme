<?php
/**
 * Explore Our Store: up to four top-level product categories, in the order
 * set under Products > Categories, using each category's thumbnail.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

if ( ! taxonomy_exists( 'product_cat' ) ) {
	return;
}
$shipa_terms = get_terms(
	array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => true,
		'number'     => 4,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		'orderby'    => 'menu_order', // WooCommerce's drag-and-drop category order.
	)
);
if ( is_wp_error( $shipa_terms ) || ! $shipa_terms ) {
	return;
}
?>
<section id="store-categories" class="front-section py-5">
	<div class="container">
		<h2 class="section-heading text-center"><?php esc_html_e( 'Explore Our Store', 'shipa' ); ?></h2>
		<div class="row g-4">
			<?php foreach ( $shipa_terms as $shipa_term ) : ?>
				<?php
				$shipa_thumb = absint( get_term_meta( $shipa_term->term_id, 'thumbnail_id', true ) );
				$shipa_img   = $shipa_thumb ? wp_get_attachment_image_url( $shipa_thumb, 'shipa-card' ) : '';
				?>
				<div class="col-md-6 col-lg-3">
					<a class="category-card<?php echo $shipa_img ? '' : ' no-image'; ?>" href="<?php echo esc_url( get_term_link( $shipa_term ) ); ?>">
						<?php if ( $shipa_img ) : ?>
							<img class="category-card-image" src="<?php echo esc_url( $shipa_img ); ?>" alt="" loading="lazy">
						<?php endif; ?>
						<span class="category-card-title"><?php echo esc_html( $shipa_term->name ); ?></span>
					</a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
