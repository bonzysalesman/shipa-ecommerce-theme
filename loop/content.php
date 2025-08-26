<?php
/**
 * @package Glauss
 * @since Glauss 1.0
 * 
 */
?>
<div class="blog-onecol col-md-12">
<div class="post">
<?php glauss_post_thumbnail(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php if ( is_sticky() && is_home() && ! is_paged() ) {
		printf( '<span class="sticky-pin"></span>' );
	} ?>

<header class="entry-header">
	<h3 class="entry-title" ><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
</header><!-- .entry-header -->

<div class="entry-content clearfix">
	<?php echo the_excerpt();?>
</div>

<footer class="entry-footer">
	<?php glauss_entry_footer(); ?>
	<div class="entry-meta">
		<?php glauss_posted_on(); ?>
	</div>
</footer> <!-- entry-footer -->			

</article>
</div>
</div>
