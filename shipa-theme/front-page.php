<?php
/**
 * Front page: hero, then the storefront sections in template-parts/front/.
 * Each section hides itself when it has nothing to show.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="site-main front-page">
	<?php
	get_template_part( 'template-parts/front/hero' );

	// A static front page's own content, if it has any.
	if ( 'page' === get_option( 'show_on_front' ) ) {
		while ( have_posts() ) {
			the_post();
			if ( '' !== trim( get_the_content() ) ) {
				echo '<section class="front-page-content py-5"><div class="container entry-content">';
				the_content();
				echo '</div></section>';
			}
		}
	}

	$shipa_sections = apply_filters(
		'shipa_front_page_sections',
		array( 'new-arrivals', 'categories', 'brands', 'collections', 'blog', 'newsletter' )
	);
	foreach ( $shipa_sections as $shipa_section ) {
		get_template_part( 'template-parts/front/' . $shipa_section );
	}
	?>
</main><!-- #primary -->

<?php
get_footer();
