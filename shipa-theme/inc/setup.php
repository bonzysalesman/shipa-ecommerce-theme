<?php
/**
 * Theme setup on top of the parent's _s_setup().
 *
 * The parent already adds title-tag, feed links, post thumbnails, HTML5
 * markup, custom logo, custom background, selective refresh and the
 * "menu-1" (Primary) menu location.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

/**
 * Extra features, menus and editor settings. Runs after the parent's setup.
 */
function shipa_setup() {
	load_child_theme_textdomain( 'shipa', SHIPA_DIR . '/languages' );

	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Brand palette in the block editor, matching the CSS custom properties.
	add_theme_support(
		'editor-color-palette',
		array(
			array( 'name' => __( 'Black', 'shipa' ), 'slug' => 'black', 'color' => '#000000' ),
			array( 'name' => __( 'White', 'shipa' ), 'slug' => 'white', 'color' => '#ffffff' ),
			array( 'name' => __( 'Neon green', 'shipa' ), 'slug' => 'accent', 'color' => '#39ff14' ),
			array( 'name' => __( 'Light grey', 'shipa' ), 'slug' => 'surface', 'color' => '#f8f9fa' ),
			array( 'name' => __( 'Dark grey', 'shipa' ), 'slug' => 'text', 'color' => '#212529' ),
		)
	);

	add_image_size( 'shipa-card', 800, 600, true );

	register_nav_menus(
		array(
			'footer-shop'    => __( 'Footer: Shop', 'shipa' ),
			'footer-support' => __( 'Footer: Support', 'shipa' ),
		)
	);
}
add_action( 'after_setup_theme', 'shipa_setup', 11 );

/**
 * Content width for embeds and images (the parent sets 640).
 */
function shipa_content_width() {
	$GLOBALS['content_width'] = 860;
}
add_action( 'after_setup_theme', 'shipa_content_width', 1 );

/**
 * Shorter excerpts for the blog cards.
 *
 * @return int
 */
function shipa_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'shipa_excerpt_length' );

/**
 * Replace "[...]" with an ellipsis.
 *
 * @return string
 */
function shipa_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'shipa_excerpt_more' );

/**
 * The blog sidebar belongs to the blog: pages (including cart, checkout and
 * account) are full width. Reports sidebar-1 as empty there; the parent's
 * sidebar.php and its "no-sidebar" body class both go by this check.
 *
 * @param bool       $is_active Whether the sidebar has widgets.
 * @param int|string $index     Sidebar ID.
 * @return bool
 */
function shipa_hide_sidebar_on_pages( $is_active, $index ) {
	if ( 'sidebar-1' === $index && is_page() ) {
		return false;
	}
	return $is_active;
}
add_filter( 'is_active_sidebar', 'shipa_hide_sidebar_on_pages', 10, 2 );
