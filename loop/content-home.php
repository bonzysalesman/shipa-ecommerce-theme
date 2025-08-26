<?php
/**
 * @package Glauss
 * @since Glauss 1.0
 * 
 */
?>

<?php glauss_post_thumbnail(); ?>
<div class="entry-meta">
	<?php glauss_posted_on(); ?>
</div>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	
	<?php if ( is_sticky() && is_home() && ! is_paged() ) {
		printf( '<span class="sticky-pin"></span>' );
	} ?>

	

	<header class="entry-header">
		<h3 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
	</header><!-- .entry-header -->

	<div class="entry-content clearfix">
		<?php
			echo wp_trim_words( get_the_content(), 25, '...' );
		?>
	</div>
		

</article>
