<?php
/**
 * The Template for displaying all single posts.
 *
 * Please note that this is the WordPress construct of posts
 * and that other 'posts' on your WordPress site will use a
 * different template.
 *
 * @package Glauss
 * @since Glauss 1.0
 *
 */

get_header(); 
$col= 'col-md-12';
if ( is_active_sidebar( 'sidebar' ) ) {
    $col = 'col-md-9';
} ?>   
<div id="masthead" style="background: #33CC33 url(<?php bloginfo('url'); ?>/images/hero_background.png) center; min-height: 480px; margin-top: -20px; z-index: -1; min-height: 580px; margin-top: -20px; z-index: -1; background-size: cover;">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    
                </div>
                <div class="col-md-6">
                    
				</div>
            </div>

        </div>
</div>
<div id="social-proof" style="background: #FFFFFF; padding-top: -20px;  margin-top: -200px; min-height: 400px; z-index: 1800; background: url(http://localhost:8888/rosehip/images/white_bracket.png); background-size: contain; background-repeat: no-repeat;">
&nbsp;		
</div>
<div class="main-content-area" style="margin-top: -200px;">
<div class="main-content-area">
	<div class="container clearfix">
		<div class="row">
			<div id="primary" class="content-area <?php echo esc_attr( $col ); ?>">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'loop/content', 'single', get_post_format() ); ?>
					<?php if (glauss_get_option('post_navigation')) { ?>
					<?php glauss_content_nav( 'nav-below' ); ?>
					<?php } ?>
					<?php
						if ( comments_open() || get_comments_number() ) :
							comments_template();
						endif;
					?>
				<?php endwhile; // end of the loop. ?>
			</div> <!-- #primary -->
			<?php get_sidebar(); ?>
		</div>
	</div>
</div>
<?php get_footer(); ?>