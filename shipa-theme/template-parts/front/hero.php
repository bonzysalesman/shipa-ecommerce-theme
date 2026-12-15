<?php
/**
 * Front page hero (Customize > SHIPA front page > Hero).
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

$shipa_image   = shipa_mod_image_url( 'hero_image', 'full' );
$shipa_url     = shipa_mod( 'hero_button_url' ) ? shipa_mod( 'hero_button_url' ) : shipa_shop_url();
$shipa_label   = shipa_mod( 'hero_button_label' );
$shipa_heading = shipa_mod( 'hero_heading' );
?>
<section id="hero" class="hero-section<?php echo $shipa_image ? ' has-image' : ''; ?>"
	<?php if ( $shipa_image ) : ?>
		style="--hero-image: url('<?php echo esc_url( $shipa_image ); ?>');"
	<?php endif; ?>
>
	<div class="hero-content container text-center">
		<?php if ( $shipa_heading ) : ?>
			<h1 class="hero-heading"><?php echo esc_html( $shipa_heading ); ?></h1>
		<?php endif; ?>
		<?php if ( shipa_mod( 'hero_text' ) ) : ?>
			<p class="hero-text"><?php echo esc_html( shipa_mod( 'hero_text' ) ); ?></p>
		<?php endif; ?>
		<?php if ( $shipa_label ) : ?>
			<a class="btn btn-lg btn-accent" href="<?php echo esc_url( $shipa_url ); ?>"><?php echo esc_html( $shipa_label ); ?></a>
		<?php endif; ?>
	</div>
</section>
