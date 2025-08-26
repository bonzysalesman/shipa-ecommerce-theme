<?php
/**
 * The template for displaying all pages.
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site will use a
 * different template.
 *
 * @package Glauss
 * @since Glauss 1.0
 */

get_header(); 
$col= 'col-md-12';
if ( is_active_sidebar( 'sidebar-2' ) ) {
    $col = 'col-md-9';
} ?>     
<?php if(is_home()){ ?>
<div id="masthead" style="background: #33CC33 url(http://localhost:8888/ls/images/header_white.png) center; min-height: 480px; margin-top: -20px; z-index: -1; min-height: 580px; margin-top: -20px; z-index: -1; background-size: cover;">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    
                </div>
                <div class="col-md-6">
				<h1 style="color: #FFFFFF; margin: 100px 0 0 0;"><?php the_title(); ?></h1>
				<p style="color: #E4E4E4;"><?php the_excerpt();?></p>
				</div>
            </div>

        </div>
</div>
<?php } ?>
<div id="social-proof" style="background: #FFFFFF; padding-top: -20px;  margin-top: -200px; min-height: 400px; z-index: 1800; background: url(http://localhost:8888/rosehip/images/white_bracket.png); background-size: contain; background-repeat: no-repeat;">
&nbsp;		
</div>
<div class="main-content-area" style="margin-top: -200px;">
	<div class="container clearfix">
		<div class="row">
			<div id="primary" class="content-area col-md-12">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php get_template_part( 'loop/content', 'page' ); ?>
					<?php if (glauss_get_option('comments_on_pages') == false) { ?>
					<?php if ( comments_open() || '0' != get_comments_number() )
					comments_template(); ?>
					<?php } ?> 
				<?php endwhile; // end of the loop. ?>
			</div> <!--/#primary -->
			<?php //get_sidebar('page'); ?>
		</div>
	</div>
</div>
<?php get_footer(); ?>