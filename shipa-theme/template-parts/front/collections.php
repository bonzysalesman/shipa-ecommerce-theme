<?php
/**
 * Explore Collections: up to three promo cards (Customize > SHIPA front page
 * > Collections). The first card is large; the others stack beside it.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

$shipa_cards = array();
for ( $shipa_i = 1; $shipa_i <= 3; $shipa_i++ ) {
	$shipa_title = shipa_mod( "collection_{$shipa_i}_title" );
	if ( '' === $shipa_title ) {
		continue;
	}
	$shipa_url     = shipa_mod( "collection_{$shipa_i}_url" );
	$shipa_cards[] = array(
		'title'   => $shipa_title,
		'tagline' => shipa_mod( "collection_{$shipa_i}_tagline" ),
		'cta'     => shipa_mod( "collection_{$shipa_i}_cta" ),
		'url'     => $shipa_url ? $shipa_url : shipa_shop_url(),
		'image'   => shipa_mod_image_url( "collection_{$shipa_i}_image", 'large' ),
	);
}
if ( ! $shipa_cards ) {
	return;
}

/**
 * Print one collection card.
 *
 * @param array  $card  Card data.
 * @param string $size  "large" or "small".
 */
$shipa_render = static function ( $card, $size ) {
	?>
	<a class="collection-card collection-card-<?php echo esc_attr( $size ); ?><?php echo $card['image'] ? '' : ' no-image'; ?>" href="<?php echo esc_url( $card['url'] ); ?>">
		<?php if ( $card['image'] ) : ?>
			<img class="collection-card-image" src="<?php echo esc_url( $card['image'] ); ?>" alt="" loading="lazy">
		<?php endif; ?>
		<span class="collection-card-body">
			<span class="collection-card-title"><?php echo esc_html( $card['title'] ); ?></span>
			<?php if ( $card['tagline'] ) : ?>
				<span class="collection-card-tagline"><?php echo esc_html( $card['tagline'] ); ?></span>
			<?php endif; ?>
			<?php if ( $card['cta'] ) : ?>
				<span class="collection-card-cta"><?php echo esc_html( $card['cta'] ); ?> <span aria-hidden="true">&rarr;</span></span>
			<?php endif; ?>
		</span>
	</a>
	<?php
};
?>
<section id="home-collections" class="front-section py-5">
	<div class="container">
		<h2 class="section-heading text-center"><?php esc_html_e( 'Explore Collections', 'shipa' ); ?></h2>
		<div class="row g-4">
			<div class="<?php echo count( $shipa_cards ) > 1 ? 'col-lg-6' : 'col-12'; ?>">
				<?php $shipa_render( $shipa_cards[0], 'large' ); ?>
			</div>
			<?php if ( count( $shipa_cards ) > 1 ) : ?>
				<div class="col-lg-6 d-flex flex-column gap-4">
					<?php foreach ( array_slice( $shipa_cards, 1 ) as $shipa_card ) : ?>
						<?php $shipa_render( $shipa_card, 'small' ); ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
