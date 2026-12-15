<?php
/**
 * Styles and scripts.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

/**
 * Front-end assets. Runs after the parent's _s_scripts() (priority 10).
 */
function shipa_enqueue_assets() {
	// The parent enqueues the active theme's style.css (only this child's header
	// comment) and its own menu-toggle script; Bootstrap handles the menu here.
	wp_dequeue_style( '_s-style' );
	wp_dequeue_script( '_s-navigation' );

	$bootstrap = 'https://cdn.jsdelivr.net/npm/bootstrap@' . SHIPA_BOOTSTRAP_VERSION . '/dist';

	wp_enqueue_style(
		'shipa-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'bootstrap', $bootstrap . '/css/bootstrap.min.css', array(), SHIPA_BOOTSTRAP_VERSION );
	wp_enqueue_style(
		'shipa-theme',
		SHIPA_URI . '/assets/css/theme.css',
		array( 'bootstrap' ),
		filemtime( SHIPA_DIR . '/assets/css/theme.css' )
	);

	if ( class_exists( 'WooCommerce' ) ) {
		// Builds on the parent's woocommerce.css (_s turns off WooCommerce's own styles).
		wp_enqueue_style(
			'shipa-woocommerce',
			SHIPA_URI . '/assets/css/woocommerce.css',
			array( 'shipa-theme', '_s-woocommerce-style' ),
			filemtime( SHIPA_DIR . '/assets/css/woocommerce.css' )
		);
		// Keeps the header cart count current after AJAX add-to-cart.
		wp_enqueue_script( 'wc-cart-fragments' );
	}

	wp_enqueue_script(
		'bootstrap',
		$bootstrap . '/js/bootstrap.bundle.min.js',
		array(),
		SHIPA_BOOTSTRAP_VERSION,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
	wp_enqueue_script(
		'shipa-theme',
		SHIPA_URI . '/assets/js/theme.js',
		array( 'bootstrap' ),
		filemtime( SHIPA_DIR . '/assets/js/theme.js' ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'shipa_enqueue_assets', 20 );

/**
 * Connect early to the font and CDN hosts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array
 */
function shipa_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
		$urls[] = 'https://cdn.jsdelivr.net';
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'shipa_resource_hints', 10, 2 );
