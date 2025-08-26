<?php
/**
 * Template Name: Hawker Landing Page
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
<div class="main-content-area">
	<div class="container clearfix">
		<div class="row">
			<div id="primary" class="content-area col-md-12">
			
			</div> <!--/#primary -->
			<?php //get_sidebar('page'); ?>
		</div>
	</div>
</div>
<?php get_footer(); ?>