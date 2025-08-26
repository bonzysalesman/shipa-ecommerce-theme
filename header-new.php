<?php
/**
 * Displays all of the <head> section and everything up till <div id="main">
 *
 * @package Glauss
 * @since Glauss 1.0
 */
?>
    <!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="pingback" href="<?php bloginfo('pingback_url'); ?>">
		<link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/style.css">
        <?php wp_head(); ?>
		<link rel="stylesheet" href="<?php bloginfo('template_url'); ?>/shop.css">
		<style type="text/css">
			html {
    			margin-top: 0px !important;
			}
			body {
				font-family: 'Source Sans Pro' !important;
				line-height: 1.319;
			}
			h1 {
    			color: #000000;
    			font-size: 4.4em;
    			font-family: 'Source Sans Pro', 'TheklaBoldExtended';
    			font-weight: 900;
    			text-transform: uppercase;
			}
			h1, .hentry h1, h1.entry-title {
            	color: #000000; 
            	font-size: 4.4em; 
            	font-family: 'Source Sans Pro', 'TheklaBoldExtended'; 
            	font-weight: 900; 
            	text-transform: uppercase; 
			}
			h2, .h2 {
				font-size: 3.6em;
    			font-family: 'Source Sans Pro';
    			font-weight: 600;
    			margin-top: -30px;
			}
			h4, .h4 {
				font-size: 28px;
    			font-family: 'Fairview', Playfair Display;
    			font-weight: 400;
			}
			p {
				font-family: 'Source Sans Pro';
    			font-weight: 300;
			}
			a, a:hover, a:active a:focus {
    			text-decoration: none;
    			transition: all 500ms ease 0s;
    			color: #33CCFF;
    			text-decoration: none !important;
				font-weight: lighter;
			}
			.btn {
				background: #000000;
				background-image: none !important;
			}
			.btn {
    border-radius: 0px;
    border: 1px solid transparent;
    background-position: 100% 0;
    background-size: 200% 100%;
    transition: all .25s ease-in;
    text-transform: uppercase;
    font-weight: 600;
    font-family: 'Source Sans Pro';
    min-width: 150px;
    max-width: none !important;
    padding: 14px 36px;
    border: 0px solid #eee;
}
h2.woocommerce-loop-product__title {
	font-weight: 900;
}
.woocommerce ul.products li.product .woocommerce-loop-category__title, .woocommerce ul.products li.product .woocommerce-loop-product__title {
    color: #252525;
    display: block;
    font-size: 16px !important;
    font-weight: 500;
    line-height: 28px;
    text-align: center;
    text-transform: capitalize !important;
    transition: all 500ms ease 0s;
    padding-top: 20px;
    font-weight: 900;
}
.woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt {
    background-color: #080808 !important;
	background-image: none !important;
    color: #fff;
    -webkit-font-smoothing: antialiased;
}
.woocommerce #review_form #respond .form-submit input, .checkout-button, .woocommerce .cart .button, .woocommerce .cart input.button {
    border-radius: 0px;
    background: #080808 !important;
    border: 1px solid transparent;
    background-position: 100% 0;
    background-size: 200% 100%;
    transition: all .25s ease-in;
    text-transform: uppercase;
    font-weight: 900;
    font-family: 'Source Sans Pro';
    padding: 14px 36px;
    border: 0px solid #eee;
}
			@media (min-width: 1024px){
				body.admin-bar .sticky-header {
    				top: 0;
    				margin-top: 0px!important;
				}
				body.admin-bar #newclass-trip #site-nav.transparent {
					top: 0px;
					background: #FFF !important;
				}

				#wpadminbar {
					display: none;
				}
				#site-nav.transparent {
    				width: 100%;
    				padding: 0 10px !important;
    				height: 100px !important;
				}
				.navbar-default .navbar-nav > li > a {
    				color: #3D3D3D;
    				font-size: 17px;
    				font-weight: 400;
    				text-transform: uppercase;
    				font-family: 'Source Sans Pro';
    				border-right: 2px dotted #F9F9F9;
    				margin: 0 !important;
				}
				#site-nav .navbar-brand {
    				width: 240px;
    				height: auto;
    				top: 19px;
				}
				#newclass-sec #sub-header {
					padding: 180px 0 100px 0;
				}
				.border-none {
					border: none !important;
				}
				#footer {
					padding: 40px;
				}
				#footer h4 {
    				color: #FFF;
    				font-family: 'Fairview', 'Source Sans Pro';
    				font-size: 2.4em;
    				text-align: left;
				}
				#footer a {
    				color: #D2D2D2;
				}
				.navbar-default .navbar-nav > li > a {
    				color: #FFF;
    				font-size: 17px;
    font-weight: 500;
    text-transform: NONE;
    font-family: 'Source Sans Pro', Playfair Display;
    margin: 8px -5px;
    border-right: none;
				}
			}
			.main-content-area {
    			background: #FFFFFF;
    			padding: 30px 0; 
				margin: 0 0;
			}
			.section-story-overview .image-container.image-right {
    z-index: 2;
}
#cats {
	padding-top: 20px;
}
#cats ul {

}
#cats ul li {
	border-bottom: 2px dotted #fafafa;
	padding: 5px 0;
	
}
@media screen and (min-width: 768px)
.image-container.image-right {
    top: 80px;
    margin-left: -100px;
    margin-bottom: 130px;
}
.section-story-overview .image-container {
    height: 335px;
    position: relative;
    background-position: center center;
    background-size: cover;
    box-shadow: 0px 10px 25px 0px rgba(0, 0, 0, 0.3);
    border-radius: .25rem;
}
.section-story-overview p.blockquote {
    width: 220px;
    min-height: 180px;
    text-align: left;
    position: absolute;
    top: 376px;
    right: 255px;
    z-index: 0;
}
.blockquote.blockquote-primary {
    border-color: #f96332;
    color: #f96332;
}
.blockquote {
    border-left: none;
    border: 1px solid #888888;
    padding: 20px;
    font-size: 1.1em;
    line-height: 1.8;
}
.blockquote {
    margin-bottom: 1rem;
    font-size: 1.25rem;
}
.section-story-overview .image-container.image-left {
    z-index: 1;
}

@media screen and (min-width: 768px)
.image-container.image-left {
    margin-right: -100px;
}
.pager > .active > a, .pager > .active > a:focus, .pager > .active > a:hover, .pager > .active > span, .pager > .active > span:focus, .pager > .active > span:hover, .pager li > a:hover, .pager li > a:focus, #return-to-top, .sidenav2 {
    background: #33ccff !important;
}

.section-story-overview .image-container {
    height: 335px;
    position: relative;
    background-position: center center;
    background-size: cover;
    box-shadow: 0px 10px 25px 0px rgba(0, 0, 0, 0.3);
    border-radius: .25rem;
}
.section-story-overview .image-container:nth-child(2) {
    margin-top: 420px;
    margin-left: -105px;
}
.section-story-overview {
    padding: 50px 0;
}
.text-center {
    text-align: center!important;
}
.ml-auto, .mx-auto {
    margin-left: auto!important;
}
.mr-auto, .mx-auto {
    margin-right: auto!important;
}
.buddypress-wrap.bp-dir-hori-nav:not(.bp-vertical-navs) nav:not(.tabbed-links) {
    border-bottom: 1px solid transparent;
    margin-top: -28px;
}
body #buddypress * a {
    box-shadow: none;
    text-decoration: none;
    color: #FF6633;
}
.bp-navs ul li a {
    background-image: none !important;
    padding: 18px 36px!important;
    color: #fff;
    font-size: 15px;
    font-weight: 500;
    text-decoration: none;
    border-radius: 3px;
    font-family: Playfair Display;
    transition: all 500ms ease 0s!important;
    box-shadow: 0px 15px 25px 0px rgba(0, 0, 0, 0.06);
    margin-right: 20px;
}
#item-nav ul li {
	border-right: 2px solid #FAFAFA;
}
#item-nav ul li a {
	font-weight: 600;
	text-transform: uppercase;
}
#item-body ul li a {
	font-weight: 300;
}
#buddypress .standard-form div.submit input {
    margin-right: 15px;
    background: #FF6633;
    color: #FFF;
    font-family: 'Source Sans Pro';
    font-weight: 800;
    padding: 10px;
    font-size: 1.024em;
}
#footer a, .copyright-message {
	font-weight: 300;
}
@media (min-width: 1024px)
.sticky-header .navbar-default .navbar-nav {
    
}
@media (min-width: 1024px)
.sticky-header .navbar-default .navbar-nav > li > a {
    color: #FFF;
	line-height: 57.2px;
}
@media (min-width: 1024px)
li.menu-item-has-children > a:after {
    content: '' !important;
}
.sub-footer {
	background: #080808;
    border-top: 1px solid rgba(255,255,255,0.05);
    padding: 20px 0;
    margin-top: 0;
}
@media (min-width: 1024px) {
	.navbar-nav > li {
    	float: left;
    	padding: 0;
    	margin: -5px;
	}
	.navbar-default .navbar-nav > li > a {
    	color: #000000;
    	font-size: 17px;
    	font-weight: 500;
    	text-transform: NONE;
    	font-family: 'Source Sans Pro', Playfair Display;
    	margin: 8px -5px;
    	border-right: none;
	}
	li.menu-item-has-children > a:after {
    	content: "" !important;
	}
}
input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button {
    border-radius: 0px;
    background: #080808 !important;
    border: 1px solid transparent;
    background-position: 100% 0;
    background-size: 200% 100%;
    transition: all .25s ease-in;
    text-transform: uppercase;
    font-weight: 600;
    font-family: 'Source Sans Pro';
    padding: 14px 36px;
    border: 0px solid #eee;
    color: #fff;
}
.woocommerce-message {
    border-top-color: #080808;
}
.woocommerce-message::before {
	color: #080808;
}
.container-fluid {
	max-width: 100% !important;
}
@media (max-width: 1023px){
	.sticky-header .navbar-brand > img {
    	padding-top: 5px;
		margin-top: -10px;
		width: 200px !important;
	}
}	
@media (max-width: 768px){
	.sticky-header .navbar-brand > img {
    	padding-top: 15px;
	}
}			
</style>
    </head>

	<body <?php body_class(); ?>>
	
		
			
	<div id="newclass-trip_">
		<div id="header-holder" style="height: 0px;">
		<header id="masthead" class="site-header clearfix">	
		<header>
			<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top border-bottom">
				<div class="container-fluid">
					<a class="navbar-brand" href="<?php bloginfo('url'); ?>" title="Shipa">
						<img src="<?php bloginfo('url'); ?>/wp-content/themes/glauss-child/assets/images/shipa-website-black-logo.png" alt="Shipa Logo" class="img-fluid" style="max-height: 48px;">
					</a>
					<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
						<span class="navbar-toggler-icon"></span>
					</button>
					<div class="collapse navbar-collapse" id="navbarNav">
						<ul class="navbar-nav w-100 mb-2 mb-lg-0">
								<li class="nav-item">
									<a class="nav-link" href="<?php echo esc_url(home_url('/store')); ?>">Store</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo esc_url(home_url('/brands')); ?>">Brands</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo esc_url(home_url('/new-arrivals')); ?>">New Arrivals</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo esc_url(home_url('/sales')); ?>">Sales</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo esc_url(home_url('/blog')); ?>">Blog</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo esc_url(home_url('/collections')); ?>">Collections</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" href="<?php echo esc_url(home_url('/pop-ups')); ?>">Pop-ups</a>
								</li>
								<li class="nav-item ms-lg-auto">
									<a class="nav-link nav-icon-link" href="#" aria-label="Search">
										<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20" height="20">
											<path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"></path>
										</svg>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link nav-icon-link" href="<?php echo esc_url(home_url('/my-account')); ?>" aria-label="Account">
										<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20" height="20">
											<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"></path>
										</svg>
									</a>
								</li>
								<li class="nav-item">
									<a class="nav-link nav-icon-link" href="<?php echo esc_url(wc_get_cart_url()); ?>" aria-label="Cart">
										<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" width="20" height="20">
											<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h9.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"></path>
										</svg>
										<?php if (WC()->cart->get_cart_contents_count() > 0) : ?>
											<span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
										<?php endif; ?>
									</a>
								</li>
						</ul>
					</div>
				</div>
			</nav>
		</header>

                                    <li class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-10 menu-item-12 active"><a title="Contact Us" href="<?php bloginfo('url'); ?>/contact-us/">Contact Us</a></li>
                                </ul>
                            </div>
                        </div>
    
                        <div id="mySidenav2" class="sidenav2">
                            <a href="javascript:void(0)" class="closebtn" onclick="closeNav2()">×</a>
                            <div class="sp-module">
                            <ul id="menu-main-1" class="nav navbar-nav"><li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-home menu-item-14"><a title="Home" href="http://localhost:8888/glauss_/">Home</a></li>
                                    <li class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-10 current_page_item menu-item-12 active"><a title="Contact Us" href="http://localhost:8888/glauss_/contact-us/">Contact Us</a></li>
                                    <li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13"><a title="Sample Page" href="http://localhost:8888/glauss_/sample-page/">Sample Page</a></li>
                                </ul>
                            </div>
                        </div> <!-- site-menu -->
                    </div> <!-- /.col-md-12 --> 
                </div> 
            </div>  <!-- container -->
            </nav>         
        </header>
        </div>
    </div>

									<a title="" href="<?php bloginfo('url'); ?>/contact-us/" class="nav-link border-none"><span style="display: inline-block; margin: 0px; padding: 0 0; display: inline-block; margin: 0px; padding: 0 0;">Contact Us</span></a>
								</li>

								
								<li itemscope="itemscope" itemtype="https://www.schema.org/SiteNavigationElement" id="menu-item-1159" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children current-menu-item current_page_item_ dropdown-submenu active_ menu-item-1159 nav-item">
									<a title="" href="http://localhost:8888/sh/shop/" class="nav-link" style="color: #FF6633;">	
										<img src="https://res.cloudinary.com/dxfq3iotg/image/upload/v1560918647/user.svg" style="border-radius: 0%; max-height: 30px;"> <span style="font-weight: 900; color: #080808;">My Account</span>
									</a>
									<?php if( is_user_logged_in() ){ ?>
									<ul class="dropdown-menu" role="menu">
										<li itemscope="itemscope" itemtype="https://www.schema.org/SiteNavigationElement" id="menu-item-1160" class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item current_page_item active menu-item-1160 nav-item">
											<a title="" href="<?php bloginfo('url'); ?>/my-dashboard/" class="dropdown-item">My Dashboard</a>
											<ul>
												<li><a href="<?php bloginfo('url'); ?>/my-account/">My Account</a></li>
												<li><a href="<?php bloginfo('url'); ?>/my-account/orders/">My Orders</a></li>
												<li><a href="<?php bloginfo('url'); ?>/my-account/edit-account/">Edit Account</a></li>
											</ul>
										</li>
										<li>
											<a href="<?php bloginfo('url'); ?>/wp-login.php?action=logout">Logout</a>
										</li>
									</ul>
									<?php } else { ?>
										<ul class="dropdown-menu" role="menu">
										<li itemscope="itemscope" itemtype="https://www.schema.org/SiteNavigationElement" id="menu-item-1160" class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item current_page_item active menu-item-1160 nav-item">
											<a title="" href="<?php bloginfo('url'); ?>/register/" class="dropdown-item">Register</a>
										</li>
										<li>
											<a href="<?php bloginfo('url'); ?>/login/">Login</a>
										</li>
									</ul>



									<?php } ?>
								</li>
								<?php if( !is_user_logged_in() ){ ?>
								<li itemscope="itemscope" itemtype="https://www.schema.org/SiteNavigationElement" id="menu-item-1107" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1107 nav-item">
									<a title="" href="<?php bloginfo('url'); ?>/login/" class="nav-link border-none">Login</a>
								</li>
								<li itemscope="itemscope" itemtype="https://www.schema.org/SiteNavigationElement" id="menu-item-1107" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1107 nav-item">
									<a title="" href="<?php bloginfo('url'); ?>/register/" class="nav-link border-none">Register</a>
								</li>
								<?php } ?>
								<li itemscope="itemscope" itemtype="https://www.schema.org/SiteNavigationElement" id="menu-item-1107" class="menu-item menu-item-type-post_type menu-item-object-page menu-item-1107 nav-item">
									<?php

										global $woocommerce;
										if ( $woocommerce->cart->cart_contents_count != 0 ) { ?>
    									<a title="" href="<?php bloginfo('url'); ?>/cart/" class="nav-link border-none"><img src="<?php bloginfo('url'); ?>/images/cart-01.png" style="display: inline; max-height: 30px;" />(<?php echo WC()->cart->get_cart_contents_count(); ?> )</a>
									
										<?php 	// cart has content
										} else { ?>
   										
										   <?php	// cart is empty
										}
									?>
								</li>
							</ul>						
						</div> <!-- site-menu -->
						
						<div id="mySidenav" class="sidenav">
							<a href="javascript:void(0)" class="closebtn" onclick="closeNav()">×</a>
							<div class="sp-module">
								<ul id="menu-main-1" class="nav navbar-nav">
									<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-home menu-item-14"><a title="Home" href="<?php bloginfo('url'); ?>/">Home</a></li>
									<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-home menu-item-14"><a title="Home" href="<?php bloginfo('url'); ?>/shop/">Shop</a></li>
									<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13"><a title="Sample Page" href="http://localhost:8888/glauss_/sample-page/">About Us</a></li>
									<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13"><a title="Sample Page" href="http://localhost:8888/glauss_/sample-page/">Become A Reseller</a></li>
									<li class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-10 menu-item-12 active"><a title="Contact Us" href="<?php bloginfo('url'); ?>/contact-us/">Contact Us</a></li>
								</ul>
							</div>
						</div>
	
						<div id="mySidenav2" class="sidenav2">
							<a href="javascript:void(0)" class="closebtn" onclick="closeNav2()">×</a>
							<div class="sp-module">
							<ul id="menu-main-1" class="nav navbar-nav"><li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-home menu-item-14"><a title="Home" href="http://localhost:8888/glauss_/">Home</a></li>
									<li class="menu-item menu-item-type-post_type menu-item-object-page current-menu-item page_item page-item-10 current_page_item menu-item-12 active"><a title="Contact Us" href="http://localhost:8888/glauss_/contact-us/">Contact Us</a></li>
									<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-13"><a title="Sample Page" href="http://localhost:8888/glauss_/sample-page/">Sample Page</a></li>
								</ul>
							</div>
						</div> <!-- site-menu -->
					</div> <!-- /.col-md-12 --> 
				</div> 
			</div>  <!-- container -->
			</nav> 		
		</header>
		</div>
	</div>







	
	<main id="content" class="site-content">
	<?php if (glauss_get_option('new_class_top')) { ?>
	<div id="newclass-sec">
	<?php } ?>
	<?php if (!is_page_template('page-fullwidth.php')) { ?>
		<?php //get_template_part('loop/sub-header'); ?>
	<?php }?>
</div>
<?php if (!is_home()) { ?>
<div style="background: #E8E8E8; min-height: 100px; margin: 80px 0 0 0; padding: 40px 0 0;">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
			<?php echo do_shortcode('[breadcrumb]'); ?>
			</div>
		</div>
	</div>
</div>
<?php } ?>