<?php
/**
 * From The Blog: the three latest posts.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

$shipa_posts = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( ! $shipa_posts->have_posts() ) {
	return;
}
?>
<section id="blog-highlights" class="front-section py-5">
	<div class="container">
		<h2 class="section-heading text-center"><?php esc_html_e( 'From The Blog', 'shipa' ); ?></h2>
		<div class="row g-4">
			<?php
			while ( $shipa_posts->have_posts() ) :
				$shipa_posts->the_post();
				?>
				<div class="col-md-6 col-lg-4">
					<article <?php post_class( 'blog-card h-100' ); ?>>
						<a class="blog-card-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php
							if ( has_post_thumbnail() ) {
								the_post_thumbnail( 'shipa-card', array( 'loading' => 'lazy', 'alt' => '' ) );
							}
							?>
						</a>
						<div class="blog-card-body">
							<h3 class="blog-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p class="blog-card-excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
							<a class="btn btn-sm btn-outline-dark" href="<?php the_permalink(); ?>">
								<?php esc_html_e( 'Read more', 'shipa' ); ?><span class="visually-hidden">: <?php the_title(); ?></span>
							</a>
						</div>
					</article>
				</div>
				<?php
			endwhile;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
