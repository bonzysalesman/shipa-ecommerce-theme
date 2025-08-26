<?php

/**
 * Header template with static navigation
 *
 * @package Glauss Child
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <link rel="profile" href="https://gmpg.org/xfn/11">

    <!-- PWA Meta Tags -->
    <link rel="manifest" href="<?php echo get_stylesheet_directory_uri(); ?>/manifest.json">
    <meta name="theme-color" content="#000000">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SHIPA">
    <meta name="msapplication-TileColor" content="#000000">
    <meta name="msapplication-config" content="<?php echo get_stylesheet_directory_uri(); ?>/browserconfig.xml">

    <!-- Apple Touch Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icons/favicon-16x16.png">
    <link rel="mask-icon" href="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/icons/safari-pinned-tab.svg" color="#000000">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        /* Mobile Menu Toggle Button */
        .mobile-menu-toggle {
            display: none;
            cursor: pointer;
            padding: 15px;
            position: fixed;
            top: 20px;
            left: 15px;
            z-index: 1001;
            background: #fff;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .mobile-menu-toggle span {
            display: block;
            width: 25px;
            height: 3px;
            background: #333;
            margin: 5px 0;
            transition: 0.3s;
        }

        /* Side Menu Styles */
        .side-menu {
            height: 100%;
            width: 0;
            position: fixed;
            z-index: 1000;
            top: 0;
            left: 0;
            background-color: #fff;
            overflow-x: hidden;
            transition: 0.5s;
            padding-top: 60px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .side-menu a {
            padding: 15px 25px;
            text-decoration: none;
            font-size: 16px;
            color: #333;
            display: block;
            transition: 0.3s;
            border-bottom: 1px solid #f5f5f5;
        }

        .side-menu a:hover {
            background-color: #f8f9fa;
            color: #000;
        }

        .side-menu .close-btn {
            position: absolute;
            top: 0;
            right: 25px;
            font-size: 36px;
            margin-left: 50px;
            border: none;
            background: none;
        }

        /* Dropdown styles */
        .dropdown-container {
            display: none;
            background-color: #f9f9f9;
            padding-left: 20px;
        }

        .dropdown-toggle {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dropdown-arrow {
            font-size: 12px;
            transition: transform 0.3s;
        }

        .dropdown-toggle.active .dropdown-arrow {
            transform: rotate(180deg);
        }

        /* Overlay */
        .overlay {
            display: none;
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s;
        }

        /* Responsive styles */
        @media (max-width: 991px) {
            .mobile-menu-toggle {
                display: block;
            }

            #site-nav {
                padding-left: 70px !important;
            }

            .navbar-header {
                margin-left: 0 !important;
            }

            .side-menu {
                padding-top: 70px;
            }
        }

        @media (min-width: 992px) {
            .side-menu {
                display: none;
            }
        }
    </style>
    <script>
        // Toggle side menu
        function toggleSideMenu() {
            const sideMenu = document.getElementById('sideMenu');
            const overlay = document.getElementById('overlay');
            const body = document.body;

            if (sideMenu.style.width === '250px') {
                sideMenu.style.width = '0';
                overlay.style.opacity = '0';
                setTimeout(() => {
                    overlay.style.display = 'none';
                }, 300);
                body.style.overflow = 'auto';
            } else {
                sideMenu.style.width = '250px';
                overlay.style.display = 'block';
                setTimeout(() => {
                    overlay.style.opacity = '1';
                }, 10);
                body.style.overflow = 'hidden';
            }
        }
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            const sideMenu = document.getElementById('sideMenu');
            const menuToggle = document.querySelector('.mobile-menu-toggle');
            const overlay = document.getElementById('overlay');

            if (event.target === overlay) {
                toggleSideMenu();
            }
        });

        // Dropdown functionality
        document.addEventListener('DOMContentLoaded', function() {
            const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

            dropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    this.classList.toggle('active');
                    const dropdown = this.nextElementSibling;
                    if (dropdown.style.display === 'block') {
                        dropdown.style.display = 'none';
                    } else {
                        dropdown.style.display = 'block';
                    }
                });
            });

            // Close menu when clicking on a link
            const menuLinks = document.querySelectorAll('.side-menu a:not(.dropdown-toggle)');
            menuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    const sideMenu = document.getElementById('sideMenu');
                    if (window.innerWidth <= 991) {
                        toggleSideMenu();
                    }
                });
            });
        });
    </script>
    <?php wp_head(); ?>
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

        h1,
        .hentry h1,
        h1.entry-title {
            color: #000000;
            font-size: 4.4em;
            font-family: 'Source Sans Pro', 'TheklaBoldExtended';
            font-weight: 900;
            text-transform: uppercase;
        }

        h2,
        .h2 {
            font-size: 3.6em;
            font-family: 'Source Sans Pro';
            font-weight: 600;
            margin-top: -30px;
        }

        h4,
        .h4 {
            font-size: 28px;
            font-family: 'Fairview', Playfair Display;
            font-weight: 400;
        }

        p {
            font-family: 'Source Sans Pro';
            font-weight: 300;
        }

        a,
        a:hover,
        a:active a:focus {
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

        .woocommerce ul.products li.product .woocommerce-loop-category__title,
        .woocommerce ul.products li.product .woocommerce-loop-product__title {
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

        .woocommerce #respond input#submit.alt,
        .woocommerce a.button.alt,
        .woocommerce button.button.alt,
        .woocommerce input.button.alt {
            background-color: #080808 !important;
            background-image: none !important;
            color: #fff;
            -webkit-font-smoothing: antialiased;
        }

        .woocommerce #review_form #respond .form-submit input,
        .checkout-button,
        .woocommerce .cart .button,
        .woocommerce .cart input.button {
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

        @media (min-width: 1024px) {
            body.admin-bar .sticky-header {
                top: 0;
                margin-top: 0px !important;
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

            .navbar-default .navbar-nav>li>a {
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

            .navbar-default .navbar-nav>li>a {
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

        #cats ul {}

        #cats ul li {
            border-bottom: 2px dotted #fafafa;
            padding: 5px 0;

        }

        @media screen and (min-width: 768px) .image-container.image-right {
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

        @media screen and (min-width: 768px) .image-container.image-left {
            margin-right: -100px;
        }

        .pager>.active>a,
        .pager>.active>a:focus,
        .pager>.active>a:hover,
        .pager>.active>span,
        .pager>.active>span:focus,
        .pager>.active>span:hover,
        .pager li>a:hover,
        .pager li>a:focus,
        #return-to-top,
        .sidenav2 {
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
            text-align: center !important;
        }

        .ml-auto,
        .mx-auto {
            margin-left: auto !important;
        }

        .mr-auto,
        .mx-auto {
            margin-right: auto !important;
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
            padding: 18px 36px !important;
            color: #fff;
            font-size: 15px;
            font-weight: 500;
            text-decoration: none;
            border-radius: 3px;
            font-family: Playfair Display;
            transition: all 500ms ease 0s !important;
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

        #footer a,
        .copyright-message {
            font-weight: 300;
        }

        @media (min-width: 1024px) .sticky-header .navbar-default .navbar-nav {}

        @media (min-width: 1024px) .sticky-header .navbar-default .navbar-nav>li>a {
            color: #FFF;
            line-height: 57.2px;
        }

        @media (min-width: 1024px) li.menu-item-has-children>a:after {
            content: '' !important;
        }

        .sub-footer {
            background: #080808;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding: 20px 0;
            margin-top: 0;
        }

        @media (min-width: 1024px) {
            .navbar-nav>li {
                float: left;
                padding: 0;
                margin: -5px;
            }

            .navbar-default .navbar-nav>li>a {
                color: #000000;
                font-size: 17px;
                font-weight: 500;
                text-transform: NONE;
                font-family: 'Source Sans Pro', Playfair Display;
                margin: 8px -5px;
                border-right: none;
            }

            li.menu-item-has-children>a:after {
                content: "" !important;
            }
        }

        input#submit,
        .woocommerce a.button,
        .woocommerce button.button,
        .woocommerce input.button {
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

        @media (max-width: 1023px) {
            .sticky-header .navbar-brand>img {
                padding-top: 5px;
                margin-top: -10px;
                width: 200px !important;
            }
        }

        @media (max-width: 768px) {
            .sticky-header .navbar-brand>img {
                padding-top: 15px;
            }
        }
    </style>
</head>

<body <?php body_class(); ?>>
    <div id="page" class="site">
        <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'glauss'); ?></a>





        <header id="masthead" class="site-header">
            <!-- Mobile Menu Button -->
            <div class="mobile-menu-toggle" onclick="toggleSideMenu()">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <!-- Side Menu -->
            <div id="sideMenu" class="side-menu">
                <a href="javascript:void(0)" class="close-btn" onclick="toggleSideMenu()">&times;</a>
                <div class="side-menu-content">
                    <a href="http://localhost:8888/ls/">Home</a>
                    <a href="http://localhost:8888/ls/shop/">Shop</a>
                    <a href="#" class="dropdown-toggle">Categories <span class="dropdown-arrow">▼</span></a>
                    <div class="dropdown-container">
                        <a href="http://localhost:8888/ls/shop/">All Products</a>
                        <a href="http://localhost:8888/ls/product-category/specials/">Specials</a>
                        <a href="http://localhost:8888/ls/index.php/product-category/uncategorized/">Uncategorized</a>
                        <a href="http://localhost:8888/ls/index.php/product-category/clothing/">Clothing</a>
                    </div>
                    <a href="http://localhost:8888/ls/resellers/">Become A Reseller</a>
                    <a href="http://localhost:8888/ls/contact-us/">Contact Us</a>
                    <a href="http://localhost:8888/ls/index.php/my-account/">My Account</a>
                    <a href="http://localhost:8888/ls/wp-login.php?action=logout&redirect_to=http%3A%2F%2Flocalhost%3A8888%2Fls%2Findex.php%2Fmy-account%2F&_wpnonce=e8a5ba7d52">Logout</a>
                </div>
            </div>

            <div id="overlay" class="overlay" onclick="toggleSideMenu()"></div>

            <nav id="site-nav" class="transparent navbar navbar-default navbar-top" style="padding: 10px 0px; top: 0px; background: rgb(255, 255, 255) !important; height: 90px !important;">
                <div class="container-fluid" style="max-width: 1360px;">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="navbar-header">
                                <a class="navbar-brand" href="http://localhost:8888/ls" title="Street Hawker">
                                    <img width="" height="" src="http://localhost:8888/ls/wp-content/themes/glauss-child/assets/images/shipa-website-black-logo.png" alt="lesotho.ls" style="height: 90px !important; width: auto; margin-top: -15px;">
                                </a>
                            </div> <!-- navbar-header -->

                            <div class="collapse navbar-collapse navbar-right">
                                <ul id="main-navigation" class="nav navbar-nav">
                                    <!-- Store Menu Item -->
                                    <li class="menu-item nav-item">
                                        <a href="<?php echo esc_url(home_url('/store')); ?>" class="nav-link">STORE</a>
                                    </li>

                                    <!-- Brands Menu Item -->
                                    <li class="menu-item nav-item">
                                        <a href="<?php echo esc_url(home_url('/brands')); ?>" class="nav-link">BRANDS</a>
                                    </li>

                                    <!-- New Arrivals Menu Item -->
                                    <li class="menu-item nav-item">
                                        <a href="<?php echo esc_url(home_url('/new-arrivals')); ?>" class="nav-link">NEW ARRIVALS</a>
                                    </li>

                                    <!-- Sales Menu Item -->
                                    <li class="menu-item nav-item">
                                        <a href="<?php echo esc_url(home_url('/sales')); ?>" class="nav-link">SALES</a>
                                    </li>

                                    <!-- Blog Menu Item -->
                                    <li class="menu-item nav-item">
                                        <a href="<?php echo esc_url(home_url('/blog')); ?>" class="nav-link">BLOG</a>
                                    </li>

                                    <!-- Collections Menu Item -->
                                    <li class="menu-item nav-item">
                                        <a href="<?php echo esc_url(home_url('/collections')); ?>" class="nav-link">COLLECTIONS</a>
                                    </li>

                                    <!-- Pop-ups Menu Item -->
                                    <li class="menu-item nav-item">
                                        <a href="<?php echo esc_url(home_url('/pop-ups')); ?>" class="nav-link">POP-UPS</a>
                                    </li>

                                    <li class="menu-item menu-item-has-children dropdown-submenu nav-item">
                                        <a href="http://localhost:8888/ls/index.php/my-account/" class="nav-link">
                                            <i class="fas fa-user" style="font-size: 22px; color: #080808; margin-right: 6px;" aria-hidden="true"></i>
                                            <span style="font-weight: 900; color: #080808;">My Account</span>
                                        </a>
                                        <ul class="dropdown-menu" role="menu">
                                            <li><a href="http://localhost:8888/ls/index.php/my-account/">Dashboard</a></li>
                                            <li><a href="http://localhost:8888/ls/index.php/my-account/orders/">My Orders</a></li>
                                            <li><a href="http://localhost:8888/ls/index.php/my-account/edit-account/">Account Details</a></li>
                                            <li><a href="http://localhost:8888/ls/wp-login.php?action=logout&amp;redirect_to=http%3A%2F%2Flocalhost%3A8888%2Fls%2Findex.php%2Fmy-account%2F&amp;_wpnonce=e8a5ba7d52">Logout</a></li>
                                        </ul>
                                    </li>

                                    <li class="menu-item nav-item menu-item-cart">
                                        <a href="http://localhost:8888/ls/index.php/cart/" class="nav-link border-none" title="View your shopping cart">
                                            <img src="http://localhost:8888/ls/images/cart-01.png" style="display: inline; max-height: 30px;" alt="Cart">
                                            <span class="cart-count">26</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div> <!-- /.col-md-12 -->
                    </div>
                </div> <!-- container -->
            </nav>
        </header>
    </div>
    <?php if (!is_home()) : ?>
        <div style="background: #E8E8E8; min-height: 100px; margin: 80px 0 0 0; padding: 40px 0 0;">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-title"><?php the_title(); ?></h1>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="container-fluid">
        <div class="row">
            <div id="primary" class="content-area">
                <main id="main" class="site-main">