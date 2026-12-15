<?php
/**
 * Demo content, part 2: matches the staging site to the homepage mockup.
 * Run with `wp eval-file` after seed.sh (see ../seed-demo.sh); one PHP run,
 * so it takes seconds rather than minutes. Runs once (option
 * shipa_demo_mockup); delete that option to run it again.
 *
 * Adds the logo, hero and collection photos (mockup/img/clean, made by
 * clean-images.py), an Accessories category with a product, the category and
 * brand order, the mockup's menus and the pages they link to.
 */

if ( get_option( 'shipa_demo_mockup' ) ) {
	WP_CLI::log( 'Mockup content is already in place.' );
	return;
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';

/**
 * Import an image from the mounted mockup folder.
 *
 * @param string $file  Path under /seed-img.
 * @param string $title Attachment title.
 * @return int Attachment ID.
 */
$import = static function ( $file, $title ) {
	$tmp = wp_tempnam( basename( $file ) );
	copy( '/seed-img/' . $file, $tmp );
	$id = media_handle_sideload( array( 'name' => basename( $file ), 'tmp_name' => $tmp ), 0, $title );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( "$file: " . $id->get_error_message() );
	}
	return $id;
};

/**
 * Find or create a published page.
 *
 * @param string $title   Page title.
 * @param string $content Page content.
 * @return int Page ID.
 */
$page = static function ( $title, $content ) {
	$found = get_posts( array( 'post_type' => 'page', 'title' => $title, 'post_status' => 'any', 'numberposts' => 1 ) );
	if ( $found ) {
		return $found[0]->ID;
	}
	return wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_content' => $content,
		)
	);
};
$para = static fn( $text ) => "<!-- wp:paragraph --><p>$text</p><!-- /wp:paragraph -->";

WP_CLI::log( 'Logo and photos...' );
set_theme_mod( 'custom_logo', $import( 'shipa-logo.png', 'SHIPA logo' ) );
set_theme_mod( 'shipa_hero_image', $import( 'clean/hero.jpg', 'Hero: RIDIC tee' ) );
set_theme_mod( 'shipa_collection_1_image', $import( 'clean/coll-limited.jpg', 'Limited Edition Drops' ) );
set_theme_mod( 'shipa_collection_2_image', $import( 'clean/coll-urban.jpg', 'Urban Essentials' ) );
set_theme_mod( 'shipa_collection_3_image', $import( 'clean/coll-summer.jpg', 'Summer Vibes' ) );

WP_CLI::log( 'Categories...' );
$cat = static function ( $name ) {
	$term = get_term_by( 'name', $name, 'product_cat' );
	if ( $term ) {
		return $term->term_id;
	}
	return wp_insert_term( $name, 'product_cat' )['term_id'];
};
$order = 0;
foreach ( array( 'Apparel', 'Footwear', 'Accessories', 'Headwear' ) as $name ) {
	$id = $cat( $name );
	update_term_meta( $id, 'order', $order++ );
	update_term_meta( $id, 'thumbnail_id', $import( 'clean/cat-' . strtolower( $name ) . '.jpg', "$name category" ) );
}

// Accessories needs a product to show. The baked crop's backpack can't be
// cleaned well enough for a product photo, so the cap goes in both.
$cap = get_page_by_path( 'stealth-cap', OBJECT, 'product' );
if ( $cap ) {
	wp_set_object_terms( $cap->ID, $cat( 'Accessories' ), 'product_cat', true );
}

WP_CLI::log( 'Brand order...' );
$order = 0;
foreach ( array( 'baba·ganoush', 'RIDIC', 'CAV de COMBO', 'bonono', 'Sqo Syndicate', 'IFRIQIYA' ) as $name ) {
	$term = get_term_by( 'name', $name, 'product_brand' );
	if ( $term ) {
		update_term_meta( $term->term_id, 'order', $order++ );
	}
}

WP_CLI::log( 'Blog posts in mockup order...' );
// WordPress's sample post would be the newest and push one of the three out.
$hello = get_posts( array( 'title' => 'Hello world!', 'numberposts' => 1 ) );
if ( $hello ) {
	wp_trash_post( $hello[0]->ID );
}
$posts = array(
	'The Rise of Lesotho Streetwear'   => array( 'The Rise of Lesotho Streetwear', 'A look into the vibrant local scene and the creators shaping its future.' ),
	"Sneaker Care 101: Keep 'Em Fresh" => array( "Sneaker Care 101: Keep 'Em Fresh", 'Our top tips and tricks for maintaining your prized sneaker collection.' ),
	'Local Designer Spotlight'         => array( 'Exclusive Interview: Local Designer Spotlight', "We chat with one of Lesotho's hottest designers about their journey and inspiration." ),
);
$day = 3;
foreach ( $posts as $old => list( $title, $excerpt ) ) {
	$found = get_posts( array( 'title' => $old, 'numberposts' => 1 ) );
	if ( $found ) {
		wp_update_post(
			array(
				'ID'            => $found[0]->ID,
				'post_title'    => $title,
				'post_excerpt'  => $excerpt,
				'post_date'     => "2026-12-0{$day} 09:00:00",
				'post_date_gmt' => "2026-12-0{$day} 07:00:00",
			)
		);
	}
	--$day;
}

WP_CLI::log( 'Pages...' );
$p_brands      = $page( 'Brands', '<!-- wp:shortcode -->[product_brand_thumbnails columns="6" hide_empty="1"]<!-- /wp:shortcode -->' );
$p_sales       = $page( 'Sales', '<!-- wp:shortcode -->[sale_products columns="4"]<!-- /wp:shortcode -->' );
$p_collections = $page( 'Collections', $para( 'Demo page: limited drops, urban essentials and seasonal edits.' ) );
$p_popups      = $page( 'Pop-Ups', $para( 'Demo page: upcoming SHIPA pop-up stores.' ) );
$p_terms       = $page( 'Terms of Service', $para( 'Demo page.' ) );
$p_faq         = $page( 'FAQs', $para( 'Demo page.' ) );
$p_ship        = $page( 'Shipping &amp; Returns', $para( 'Demo page.' ) );
$p_privacy     = (int) get_option( 'wp_page_for_privacy_policy' );
if ( $p_privacy ) {
	wp_update_post( array( 'ID' => $p_privacy, 'post_status' => 'publish' ) );
} else {
	$p_privacy = $page( 'Privacy Policy', $para( 'Demo page.' ) );
	update_option( 'wp_page_for_privacy_policy', $p_privacy );
}
$p_blog = (int) get_option( 'page_for_posts' );

WP_CLI::log( 'Menus...' );
$shop     = wc_get_page_permalink( 'shop' );
$arrivals = add_query_arg( 'orderby', 'date', $shop );

/**
 * Replace a menu's items and assign it to a location.
 *
 * @param string $name     Menu name.
 * @param string $location Theme location.
 * @param array  $items    Each a page ID or array( title, URL ).
 */
$menu = static function ( $name, $location, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	$id   = $menu ? $menu->term_id : wp_create_nav_menu( $name );
	foreach ( (array) wp_get_nav_menu_items( $id ) as $item ) {
		wp_delete_post( $item->ID, true );
	}
	foreach ( $items as $pos => $item ) {
		$args = is_array( $item )
			? array( 'menu-item-type' => 'custom', 'menu-item-title' => $item[0], 'menu-item-url' => $item[1] )
			: array( 'menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $item );
		wp_update_nav_menu_item( $id, 0, $args + array( 'menu-item-status' => 'publish', 'menu-item-position' => $pos + 1 ) );
	}
	$locations              = get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = $id;
	set_theme_mod( 'nav_menu_locations', $locations );
};
$menu( 'Primary', 'menu-1', array( array( 'Store', $shop ), $p_brands, array( 'New Arrivals', $arrivals ), $p_sales, $p_blog, $p_collections, $p_popups ) );
$menu( 'Shop', 'footer-shop', array( array( 'New Arrivals', $arrivals ), $p_brands, $p_collections, $p_popups ) );
$menu( 'Support', 'footer-support', array( $p_faq, $p_ship, $p_privacy, $p_terms ) );

// Prices as "M 1,200.00", as in the mockup (the theme shows the loti as M).
update_option( 'woocommerce_currency_pos', 'left_space' );

update_option( 'shipa_demo_mockup', 1 );
WP_CLI::success( 'Mockup content added.' );
