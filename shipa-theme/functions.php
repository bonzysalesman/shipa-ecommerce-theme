<?php
/**
 * SHIPA child theme of Underscores (_s).
 *
 * This file loads before the parent's functions.php, so functions defined
 * here replace the parent's pluggable ones (those wrapped in function_exists()).
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

define( 'SHIPA_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'SHIPA_DIR', get_stylesheet_directory() );
define( 'SHIPA_URI', get_stylesheet_directory_uri() );

/** Bootstrap version loaded from jsDelivr (see inc/enqueue.php). */
define( 'SHIPA_BOOTSTRAP_VERSION', '5.3.3' );

require SHIPA_DIR . '/inc/setup.php';
require SHIPA_DIR . '/inc/enqueue.php';
require SHIPA_DIR . '/inc/class-shipa-nav-walker.php';
require SHIPA_DIR . '/inc/template-tags.php';
require SHIPA_DIR . '/inc/customizer.php';
require SHIPA_DIR . '/inc/newsletter.php';

if ( class_exists( 'WooCommerce' ) ) {
	require SHIPA_DIR . '/inc/woocommerce.php';
}
