<?php
/**
 * Template helpers. The parent's _s_posted_on(), _s_entry_footer() etc. are
 * used as they are for posts.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for the theme's Customizer settings.
 *
 * @return array<string, string>
 */
function shipa_defaults() {
	return array(
		'hero_heading'         => __( 'The Future of Streetwear is Here', 'shipa' ),
		'hero_text'            => __( 'Discover exclusive drops from global and local creators.', 'shipa' ),
		'hero_button_label'    => __( 'Shop the Drop', 'shipa' ),
		'hero_button_url'      => '',
		'hero_image'           => '',
		'collection_1_title'   => __( 'Limited Edition Drops', 'shipa' ),
		'collection_1_tagline' => __( "Exclusive pieces, once they're gone, they're gone.", 'shipa' ),
		'collection_1_cta'     => __( 'Shop Now', 'shipa' ),
		'collection_1_url'     => '',
		'collection_1_image'   => '',
		'collection_2_title'   => __( 'Urban Essentials', 'shipa' ),
		'collection_2_tagline' => __( 'The city-proof foundation of your wardrobe.', 'shipa' ),
		'collection_2_cta'     => __( 'Discover', 'shipa' ),
		'collection_2_url'     => '',
		'collection_2_image'   => '',
		'collection_3_title'   => __( 'Summer Vibes', 'shipa' ),
		'collection_3_tagline' => __( 'Lightweight fabrics for warm days and hot nights.', 'shipa' ),
		'collection_3_cta'     => __( 'Explore', 'shipa' ),
		'collection_3_url'     => '',
		'collection_3_image'   => '',
		'newsletter_heading'   => __( 'Join the Movement', 'shipa' ),
		'newsletter_text'      => __( 'Get early access to drops, exclusive deals, and insider news.', 'shipa' ),
		'newsletter_shortcode' => '',
		'footer_tagline'       => __( 'Streetwear from Lesotho and beyond.', 'shipa' ),
	);
}

/**
 * A theme setting, falling back to its default.
 *
 * @param string $key Setting key without the "shipa_" prefix.
 * @return string
 */
function shipa_mod( $key ) {
	$defaults = shipa_defaults();
	return (string) get_theme_mod( 'shipa_' . $key, $defaults[ $key ] ?? '' );
}

/**
 * The shop page URL, or the home page without WooCommerce.
 *
 * @return string
 */
function shipa_shop_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	return home_url( '/' );
}

/**
 * The account page URL (WooCommerce My Account, else the login page).
 *
 * @return string
 */
function shipa_account_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'myaccount' );
	}
	return wp_login_url();
}

/**
 * Inline SVG icons used in the header.
 *
 * @param string $name Icon name: account, cart or search.
 * @return string SVG markup (static, safe to echo).
 */
function shipa_icon( $name ) {
	$icons = array(
		'account' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><circle cx="12" cy="7" r="5"/><path d="M2 22c0-5.5 4.5-9 10-9s10 3.5 10 9z"/></svg>',
		'cart'    => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true" focusable="false"><path d="M1 2h4l2.7 12.4a2 2 0 0 0 2 1.6h8.6a2 2 0 0 0 2-1.6L22 6H6"/><circle cx="10" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/></svg>',
	);
	return $icons[ $name ] ?? '';
}

/**
 * Print the logo, or the site name as a wordmark.
 */
function shipa_brand() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf(
		'<a class="navbar-brand shipa-wordmark" href="%1$s" rel="home">%2$s</a>',
		esc_url( home_url( '/' ) ),
		esc_html( get_bloginfo( 'name' ) )
	);
}

/**
 * Primary menu fallback until a menu is assigned: Shop, Blog and pages.
 */
function shipa_primary_menu_fallback() {
	$links = array();
	if ( function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 ) {
		$links[] = array( shipa_shop_url(), __( 'Store', 'shipa' ) );
	}
	$posts_page = (int) get_option( 'page_for_posts' );
	if ( $posts_page ) {
		$links[] = array( get_permalink( $posts_page ), __( 'Blog', 'shipa' ) );
	}

	echo '<ul id="primary-menu" class="navbar-nav ms-lg-auto align-items-lg-center">';
	foreach ( $links as $link ) {
		printf(
			'<li class="nav-item"><a class="nav-link" href="%1$s">%2$s</a></li>',
			esc_url( $link[0] ),
			esc_html( $link[1] )
		);
	}
	echo '</ul>';
}

/**
 * Print a footer menu column with its menu name as the heading.
 *
 * @param string $location Menu location.
 */
function shipa_footer_menu( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return;
	}
	$menu = wp_get_nav_menu_object( $locations[ $location ] );
	if ( ! $menu ) {
		return;
	}
	echo '<div class="col-6 col-md-3 mb-4">';
	echo '<h2 class="footer-heading">' . esc_html( $menu->name ) . '</h2>';
	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => 'footer-links list-unstyled',
			'depth'          => 1,
			'fallback_cb'    => false,
		)
	);
	echo '</div>';
}

/**
 * Image URL for an attachment ID stored in a theme setting.
 *
 * @param string $key  Setting key without the "shipa_" prefix.
 * @param string $size Image size.
 * @return string Empty when no image is set.
 */
function shipa_mod_image_url( $key, $size = 'large' ) {
	$id = absint( shipa_mod( $key ) );
	if ( ! $id ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $id, $size );
	return $url ? $url : '';
}
