<?php
/**
 * @package Glauss
 * @since Glauss 1.0
 * 
 */
?>


<article class="grid-list-article">
	<ul class="blog">
		<li class="grid-news">
			<div class="grid-post-image">
			<?php glauss_post_thumbnail(); ?>
			</div>

			<div class="grid-title">
				<div class="date">
					<?php the_time( get_option( 'date_format' ) ); ?>
				</div>	 
				<ul class="grid-post-text">
					<li>
						<h3 class="page-titles"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
					</li>	
				</ul>
			</div>

		</li>
	</ul>	
</article>

  


