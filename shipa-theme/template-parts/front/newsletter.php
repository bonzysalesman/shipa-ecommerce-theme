<?php
/**
 * Newsletter band. Shows only when a sign-up form shortcode is set
 * (Customize > SHIPA front page > Newsletter), so there is never a form
 * that goes nowhere.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

$shipa_shortcode = trim( shipa_mod( 'newsletter_shortcode' ) );
if ( '' === $shipa_shortcode ) {
	return;
}
?>
<section id="newsletter-signup" class="front-section newsletter-section py-5 text-center">
	<div class="container">
		<h2 class="section-heading"><?php echo esc_html( shipa_mod( 'newsletter_heading' ) ); ?></h2>
		<?php if ( shipa_mod( 'newsletter_text' ) ) : ?>
			<p class="lead mb-4"><?php echo esc_html( shipa_mod( 'newsletter_text' ) ); ?></p>
		<?php endif; ?>
		<div class="newsletter-form mx-auto"><?php echo do_shortcode( $shipa_shortcode ); ?></div>
	</div>
</section>
