<?php
/**
 * Newsletter band (Customize > SHIPA front page > Newsletter). Uses a
 * newsletter plugin's form when its shortcode is set, otherwise the theme's
 * own sign-up form (inc/newsletter.php).
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

$shipa_shortcode = trim( shipa_mod( 'newsletter_shortcode' ) );
?>
<section id="newsletter-signup" class="front-section newsletter-section py-5 text-center">
	<div class="container">
		<h2 class="section-heading"><?php echo esc_html( shipa_mod( 'newsletter_heading' ) ); ?></h2>
		<?php if ( shipa_mod( 'newsletter_text' ) ) : ?>
			<p class="lead newsletter-lead"><?php echo esc_html( shipa_mod( 'newsletter_text' ) ); ?></p>
		<?php endif; ?>
		<?php
		if ( '' !== $shipa_shortcode ) {
			echo '<div class="newsletter-plugin-form mx-auto">' . do_shortcode( $shipa_shortcode ) . '</div>';
		} else {
			shipa_newsletter_form();
		}
		?>
	</div>
</section>
