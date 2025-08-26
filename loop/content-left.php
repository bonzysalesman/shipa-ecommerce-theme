<?php
/**
 * @package Glauss
 * @since Glauss 1.0
 * 
 */
?>

<div class="style-left-news">
	<ul>
		<li>						
			<div class="thumb">
				<?php glauss_post_thumbnail(); ?>
			</div>
			
			<div class="element-content">
				<h2 class="title-text"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			</div>
		</li>

	</ul>		
</div>
