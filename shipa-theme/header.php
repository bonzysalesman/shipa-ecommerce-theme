<?php
/**
 * Site header: Bootstrap 5 navbar. Replaces the parent's header.php but keeps
 * its #page, #masthead and #primary landmarks.
 *
 * @package Shipa
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link visually-hidden-focusable" href="#primary"><?php esc_html_e( 'Skip to content', 'shipa' ); ?></a>

	<header id="masthead" class="site-header sticky-top">
		<nav id="site-navigation" class="navbar navbar-expand-lg" aria-label="<?php esc_attr_e( 'Main', 'shipa' ); ?>">
			<div class="container">
				<?php shipa_brand(); ?>

				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#shipa-navbar" aria-controls="shipa-navbar" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'shipa' ); ?>">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse" id="shipa-navbar">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'menu-1',
							'menu_id'        => 'primary-menu',
							'container'      => false,
							'menu_class'     => 'navbar-nav ms-lg-auto align-items-lg-center',
							'depth'          => 2,
							'walker'         => new Shipa_Nav_Walker(),
							'fallback_cb'    => 'shipa_primary_menu_fallback',
						)
					);
					?>
					<ul class="navbar-nav navbar-actions align-items-lg-center">
						<li class="nav-item">
							<a class="nav-link" href="<?php echo esc_url( shipa_account_url() ); ?>">
								<?php echo shipa_icon( 'account' ); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
								<span><?php is_user_logged_in() ? esc_html_e( 'My Account', 'shipa' ) : esc_html_e( 'Log in', 'shipa' ); ?></span>
							</a>
						</li>
						<?php
						if ( function_exists( '_s_woocommerce_header_cart' ) && class_exists( 'WooCommerce' ) ) {
							_s_woocommerce_header_cart();
						}
						?>
					</ul>
				</div>
			</div>
		</nav>
	</header><!-- #masthead -->

	<div id="content" class="site-content<?php echo is_front_page() ? '' : ' container'; ?>">
