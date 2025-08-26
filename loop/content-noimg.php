<?php
/**
 * @package Glauss
 * @since Glauss 1.0
 * 
 */
?>

<article id="post-<?php the_ID(); ?>" class="list-article itemtype">
 
	<div class="date">
		<?php the_time( get_option( 'date_format' ) ); ?>
	</div>	 
		 
	<ul class="noimg-post-text">
		<li>
			<h3 class="page-titles"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		</li>		     
	</ul>
</article><!-- #post-## -->
