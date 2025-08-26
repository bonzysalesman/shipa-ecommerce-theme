<?php
/**
 * @package Glauss
 * @since Glauss 1.0
 * 
 */
?>

<article id="post-<?php the_ID(); ?>" class="footer-list-article itemtype">
	<div class="row fla">
		<div class="recent-post-image col-md-3 col-sm-6 col-xs-12">
			<?php glauss_post_thumbnail(); ?>
		</div>

		<div class="recent-post-text col-md-9 col-sm-6 col-xs-12">
			<h3 class="page-titles"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<div class="recent-post-content"><?php the_excerpt(); ?> </div>
		</div>
	</div>
</article><!-- #post-## -->
