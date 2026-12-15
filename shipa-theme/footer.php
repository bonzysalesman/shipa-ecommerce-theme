<?php
/**
 * Site footer. Replaces the parent's footer.php.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;
?>
	</div><!-- #content -->

	<footer id="colophon" class="site-footer">
		<div class="container">
			<div class="row">
				<div class="col-md-6 mb-4">
					<?php shipa_brand(); ?>
					<?php $shipa_tagline = shipa_mod( 'footer_tagline' ); ?>
					<?php if ( $shipa_tagline ) : ?>
						<p class="footer-tagline mt-2"><?php echo esc_html( $shipa_tagline ); ?></p>
					<?php endif; ?>
				</div>
				<?php
				shipa_footer_menu( 'footer-shop' );
				shipa_footer_menu( 'footer-support' );
				?>
			</div>
			<hr>
			<p class="site-info text-center mb-0">
				<?php
				/* translators: 1: year, 2: site name. */
				printf( esc_html__( '&copy; %1$s %2$s. All rights reserved.', 'shipa' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
				?>
			</p>
		</div>
	</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
