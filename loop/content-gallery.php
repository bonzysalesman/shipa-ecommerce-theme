<?php
/**
 * @package Glauss
 * @since Glauss 1.0
 *
 */
?>
<div class="fixccl">
<div class="post">
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<div class="entry-content">
		<div class="entry-attachment">
			<div class="attachment">
				<?php glauss_the_attached_image(); ?>
			</div><!-- .attachment -->

			<?php if ( has_excerpt() ) : ?>
			<div class="entry-caption">
				<?php the_excerpt(); ?>
			</div><!-- .entry-caption -->
		<?php endif; ?>
		</div><!-- .entry-attachment -->

		<?php
			the_content();
			wp_link_pages(
				array(
					'before'      => '<div class="page-links"><span class="page-links-title">' . esc_html__( 'Pages:', 'glauss' ) . '</span>',
					'after'       => '</div>',
					'link_before' => '<span>',
					'link_after'  => '</span>',
						)
					);
				?>
	</div><!-- .entry-content -->
</article><!-- #post-## -->
</div>
</div>