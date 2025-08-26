<?php
/**
 * Enhanced Single Product Template - Final Integration
 *
 * This template integrates all enhanced components for the single product page:
 * - Enhanced product gallery with lightbox and touch support
 * - Improved product information layout and styling
 * - Enhanced add to cart functionality with validation
 * - Product tabs with mobile accordion behavior
 * - Related products section
 * - Trust badges and security elements
 * - Performance optimizations and lazy loading
 * - Accessibility enhancements
 * - Responsive design optimizations
 *
 * @package SHIPA Child Theme
 * @version 2.0.0
 */

defined('ABSPATH') || exit;

// Enqueue enhanced single product assets
add_action('wp_enqueue_scripts', function() {
    if (is_product()) {
        // Enhanced CSS
        wp_enqueue_style('shipa-single-product-enhanced', get_stylesheet_directory_uri() . '/css/single-product-enhanced.css', array(), wp_get_theme()->get('Version'));
        
        // Enhanced JavaScript
        wp_enqueue_script('shipa-enhanced-gallery', get_stylesheet_directory_uri() . '/js/enhanced-product-gallery.min.js', array('jquery'), wp_get_theme()->get('Version'), true);
        wp_enqueue_script('shipa-enhanced-add-to-cart', get_stylesheet_directory_uri() . '/js/enhanced-add-to-cart.min.js', array('jquery'), wp_get_theme()->get('Version'), true);
        wp_enqueue_script('shipa-product-tabs', get_stylesheet_directory_uri() . '/js/product-tabs.min.js', array('jquery'), wp_get_theme()->get('Version'), true);
        
        // Localize scripts
        wp_localize_script('shipa-enhanced-gallery', 'shipaGallery', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('shipa_gallery_nonce'),
            'strings' => array(
                'loading' => __('Loading...', 'shipa-child'),
                'error' => __('Error loading image', 'shipa-child'),
                'prevImage' => __('Previous image', 'shipa-child'),
                'nextImage' => __('Next image', 'shipa-child'),
                'closeGallery' => __('Close gallery', 'shipa-child'),
                'imageOf' => __('Image %1$d of %2$d', 'shipa-child')
            )
        ));
        
        wp_localize_script('shipa-enhanced-add-to-cart', 'shipaAddToCart', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('shipa_add_to_cart_nonce'),
            'strings' => array(
                'selectOptions' => __('Please select product options before adding to cart.', 'shipa-child'),
                'addingToCart' => __('Adding to cart...', 'shipa-child'),
                'addedToCart' => __('Added to cart!', 'shipa-child'),
                'error' => __('Error adding to cart. Please try again.', 'shipa-child')
            )
        ));
    }
});

// Preload critical assets
add_action('wp_head', function() {
    if (is_product()) {
        global $post;
        $product = wc_get_product($post->ID);
        
        // Preload main product image
        if ($product && is_a($product, 'WC_Product') && $image_id = $product->get_image_id()) {
            $image_url = wp_get_attachment_image_url($image_id, 'woocommerce_single');
            if ($image_url) {
                echo '<link rel="preload" as="image" href="' . esc_url($image_url) . '">' . "\n";
            }
        }
        
        // Preload critical CSS
        echo '<link rel="preload" href="' . get_stylesheet_directory_uri() . '/css/single-product-enhanced.css?ver=' . wp_get_theme()->get('Version') . '" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n";
        echo '<noscript><link rel="stylesheet" href="' . get_stylesheet_directory_uri() . '/css/single-product-enhanced.css?ver=' . wp_get_theme()->get('Version') . '"></noscript>' . "\n";
    }
}, 1);

// Add structured data
add_action('wp_head', function() {
    if (is_product()) {
        global $post;
        $product = wc_get_product($post->ID);
        
        $structured_data = array(
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => get_the_title(),
            'description' => wp_strip_all_tags(get_the_excerpt()),
            'sku' => $product->get_sku(),
            'brand' => array(
                '@type' => 'Brand',
                'name' => get_bloginfo('name')
            ),
            'offers' => array(
                '@type' => 'Offer',
                'price' => wc_get_price_to_display($product),
                'priceCurrency' => get_woocommerce_currency(),
                'availability' => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'url' => get_permalink()
            )
        );
        
        if ($product->get_image_id()) {
            $structured_data['image'] = wp_get_attachment_image_url($product->get_image_id(), 'full');
        }
        
        if ($product->get_rating_count() > 0) {
            $structured_data['aggregateRating'] = array(
                '@type' => 'AggregateRating',
                'ratingValue' => $product->get_average_rating(),
                'reviewCount' => $product->get_review_count()
            );
        }
        
        echo '<script type="application/ld+json">' . wp_json_encode($structured_data) . '</script>' . "\n";
    }
});

get_header('shop');
?>

<main id="primary" class="site-main single-product-enhanced" role="main">
    
    <?php while (have_posts()) : the_post(); ?>
        
        <?php
        /**
         * Hook: woocommerce_before_single_product
         *
         * @hooked woocommerce_output_all_notices - 10
         */
        do_action('woocommerce_before_single_product');

        if (post_password_required()) {
            echo get_the_password_form();
            return;
        }
        ?>

        <article id="product-<?php the_ID(); ?>" <?php wc_product_class('enhanced-single-product', get_the_ID()); ?> itemscope itemtype="https://schema.org/Product">
            
            <!-- Enhanced Breadcrumb Navigation -->
            <nav class="breadcrumb-wrapper" aria-label="<?php esc_attr_e('Breadcrumb', 'shipa-child'); ?>">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <?php
                            $breadcrumb_args = array(
                                'delimiter'   => '<span class="breadcrumb-separator" aria-hidden="true">/</span>',
                                'wrap_before' => '<ol class="breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">',
                                'wrap_after'  => '</ol>',
                                'before'      => '<li class="breadcrumb-item" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">',
                                'after'       => '</li>',
                                'home'        => _x('Home', 'breadcrumb', 'woocommerce'),
                            );
                            woocommerce_breadcrumb($breadcrumb_args);
                            ?>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Product Content -->
            <div class="product-main-content">
                <div class="container">
                    <div class="row">
                        
                        <!-- Enhanced Product Gallery -->
                        <div class="col-lg-6 mb-5 mb-lg-0">
                            <section class="product-gallery-section" aria-label="<?php esc_attr_e('Product Images', 'shipa-child'); ?>">
                                <?php
                                /**
                                 * Hook: woocommerce_before_single_product_summary.
                                 *
                                 * @hooked woocommerce_show_product_sale_flash - 10
                                 * @hooked woocommerce_show_product_images - 20
                                 */
                                do_action('woocommerce_before_single_product_summary');
                                ?>
                            </section>
                        </div>

                        <!-- Enhanced Product Information -->
                        <div class="col-lg-6">
                            <section class="product-info-section" aria-label="<?php esc_attr_e('Product Information', 'shipa-child'); ?>">
                                <div class="product-summary-enhanced">
                                    
                                    <!-- Product Title and Rating -->
                                    <header class="product-header">
                                        <h1 class="product-title" itemprop="name"><?php the_title(); ?></h1>
                                        
                                        <?php if (wc_review_ratings_enabled()) : ?>
                                            <div class="product-rating-wrapper">
                                                <?php woocommerce_template_single_rating(); ?>
                                            </div>
                                        <?php endif; ?>
                                    </header>

                                    <!-- Enhanced Price Display -->
                                    <div class="product-price-section" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                                        <meta itemprop="priceCurrency" content="<?php echo esc_attr(get_woocommerce_currency()); ?>" />
                                        <meta itemprop="price" content="<?php echo esc_attr(wc_get_price_to_display($product)); ?>" />
                                        <meta itemprop="availability" content="<?php echo $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'; ?>" />
                                        
                                        <?php woocommerce_template_single_price(); ?>
                                    </div>

                                    <!-- Product Short Description -->
                                    <?php if ($product->get_short_description()) : ?>
                                        <div class="product-short-description" itemprop="description">
                                            <?php echo apply_filters('woocommerce_short_description', $product->get_short_description()); ?>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Enhanced Stock Status -->
                                    <div class="stock-status-wrapper" role="status" aria-live="polite">
                                        <?php if ($product->is_in_stock()) : ?>
                                            <div class="stock-status in-stock">
                                                <i class="fas fa-check-circle" aria-hidden="true"></i>
                                                <?php 
                                                if ($product->managing_stock() && $product->get_stock_quantity() <= get_option('woocommerce_notify_low_stock_amount')) {
                                                    echo '<span class="low-stock-text">' . sprintf(__('Only %s left in stock', 'shipa-child'), $product->get_stock_quantity()) . '</span>';
                                                } else {
                                                    echo '<span>' . __('In stock', 'shipa-child') . '</span>';
                                                }
                                                ?>
                                            </div>
                                        <?php else : ?>
                                            <div class="stock-status out-of-stock">
                                                <i class="fas fa-times-circle" aria-hidden="true"></i>
                                                <span><?php esc_html_e('Out of stock', 'shipa-child'); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Enhanced Add to Cart Section -->
                                    <div class="add-to-cart-section">
                                        <?php woocommerce_template_single_add_to_cart(); ?>
                                    </div>

                                    <!-- Trust Badges -->
                                    <div class="trust-badges-section">
                                        <div class="trust-badges-grid">
                                            <div class="trust-badge">
                                                <div class="trust-badge-icon">
                                                    <i class="fas fa-shipping-fast" aria-hidden="true"></i>
                                                </div>
                                                <div class="trust-badge-content">
                                                    <div class="trust-badge-title"><?php esc_html_e('Free Shipping', 'shipa-child'); ?></div>
                                                    <div class="trust-badge-subtitle"><?php esc_html_e('On orders over $50', 'shipa-child'); ?></div>
                                                </div>
                                            </div>
                                            
                                            <div class="trust-badge">
                                                <div class="trust-badge-icon">
                                                    <i class="fas fa-undo" aria-hidden="true"></i>
                                                </div>
                                                <div class="trust-badge-content">
                                                    <div class="trust-badge-title"><?php esc_html_e('30-Day Returns', 'shipa-child'); ?></div>
                                                    <div class="trust-badge-subtitle"><?php esc_html_e('Easy returns', 'shipa-child'); ?></div>
                                                </div>
                                            </div>
                                            
                                            <div class="trust-badge">
                                                <div class="trust-badge-icon">
                                                    <i class="fas fa-shield-alt" aria-hidden="true"></i>
                                                </div>
                                                <div class="trust-badge-content">
                                                    <div class="trust-badge-title"><?php esc_html_e('Secure Payment', 'shipa-child'); ?></div>
                                                    <div class="trust-badge-subtitle"><?php esc_html_e('SSL protected', 'shipa-child'); ?></div>
                                                </div>
                                            </div>
                                            
                                            <div class="trust-badge">
                                                <div class="trust-badge-icon">
                                                    <i class="fas fa-headset" aria-hidden="true"></i>
                                                </div>
                                                <div class="trust-badge-content">
                                                    <div class="trust-badge-title"><?php esc_html_e('24/7 Support', 'shipa-child'); ?></div>
                                                    <div class="trust-badge-subtitle"><?php esc_html_e('Always here to help', 'shipa-child'); ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Enhanced Product Meta -->
                                    <div class="product-meta-section">
                                        <?php if (wc_product_sku_enabled() && ($product->get_sku() || $product->is_type('variable'))) : ?>
                                            <div class="meta-item">
                                                <span class="meta-label"><?php esc_html_e('SKU:', 'shipa-child'); ?></span>
                                                <span class="meta-value" itemprop="sku"><?php echo ($sku = $product->get_sku()) ? $sku : esc_html__('N/A', 'shipa-child'); ?></span>
                                            </div>
                                        <?php endif; ?>

                                        <?php echo wc_get_product_category_list($product->get_id(), ', ', '<div class="meta-item"><span class="meta-label">' . _n('Category:', 'Categories:', count($product->get_category_ids()), 'shipa-child') . '</span> <span class="meta-value">', '</span></div>'); ?>

                                        <?php echo wc_get_product_tag_list($product->get_id(), ', ', '<div class="meta-item"><span class="meta-label">' . _n('Tag:', 'Tags:', count($product->get_tag_ids()), 'shipa-child') . '</span> <span class="meta-value">', '</span></div>'); ?>
                                    </div>

                                    <!-- Enhanced Social Sharing -->
                                    <div class="social-sharing-section">
                                        <div class="social-sharing-header">
                                            <span class="share-label"><?php esc_html_e('Share this product:', 'shipa-child'); ?></span>
                                        </div>
                                        <div class="social-sharing-buttons">
                                            <?php
                                            $product_title = get_the_title();
                                            $product_url = get_permalink();
                                            $product_image = get_the_post_thumbnail_url($product->get_id(), 'full');
                                            
                                            $sharing_links = array(
                                                'facebook' => array(
                                                    'url' => 'https://www.facebook.com/sharer/sharer.php?u=' . urlencode($product_url),
                                                    'icon' => 'fab fa-facebook-f',
                                                    'label' => __('Share on Facebook', 'shipa-child'),
                                                    'color' => '#1877f2'
                                                ),
                                                'twitter' => array(
                                                    'url' => 'https://twitter.com/intent/tweet?url=' . urlencode($product_url) . '&text=' . urlencode($product_title),
                                                    'icon' => 'fab fa-twitter',
                                                    'label' => __('Share on Twitter', 'shipa-child'),
                                                    'color' => '#1da1f2'
                                                ),
                                                'pinterest' => array(
                                                    'url' => 'https://pinterest.com/pin/create/button/?url=' . urlencode($product_url) . '&media=' . urlencode($product_image) . '&description=' . urlencode($product_title),
                                                    'icon' => 'fab fa-pinterest',
                                                    'label' => __('Share on Pinterest', 'shipa-child'),
                                                    'color' => '#bd081c'
                                                ),
                                                'whatsapp' => array(
                                                    'url' => 'https://wa.me/?text=' . urlencode($product_title . ' - ' . $product_url),
                                                    'icon' => 'fab fa-whatsapp',
                                                    'label' => __('Share on WhatsApp', 'shipa-child'),
                                                    'color' => '#25d366'
                                                ),
                                                'email' => array(
                                                    'url' => 'mailto:?subject=' . rawurlencode($product_title) . '&body=' . rawurlencode($product_title . ' - ' . $product_url),
                                                    'icon' => 'fas fa-envelope',
                                                    'label' => __('Share via Email', 'shipa-child'),
                                                    'color' => '#6c757d'
                                                ),
                                            );
                                            
                                            foreach ($sharing_links as $platform => $data) : ?>
                                                <a href="<?php echo esc_url($data['url']); ?>" 
                                                   class="social-share-btn social-share-<?php echo esc_attr($platform); ?>" 
                                                   target="_blank" 
                                                   rel="noopener noreferrer"
                                                   aria-label="<?php echo esc_attr($data['label']); ?>"
                                                   title="<?php echo esc_attr($data['label']); ?>"
                                                   style="--social-color: <?php echo esc_attr($data['color']); ?>">
                                                    <i class="<?php echo esc_attr($data['icon']); ?>" aria-hidden="true"></i>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Enhanced Product Tabs -->
            <div class="product-tabs-section">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <?php
                            /**
                             * Hook: woocommerce_after_single_product_summary.
                             *
                             * @hooked woocommerce_output_product_data_tabs - 10
                             * @hooked woocommerce_upsell_display - 15
                             * @hooked woocommerce_output_related_products - 20
                             */
                            do_action('woocommerce_after_single_product_summary');
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </article>

        <?php do_action('woocommerce_after_single_product'); ?>

    <?php endwhile; ?>

</main>

<!-- Enhanced Lightbox Modal -->
<div class="shipa-lightbox-modal" id="productLightbox" role="dialog" aria-modal="true" aria-labelledby="lightboxTitle" aria-hidden="true">
    <div class="lightbox-overlay" aria-hidden="true"></div>
    <div class="lightbox-container">
        <div class="lightbox-header">
            <h2 id="lightboxTitle" class="lightbox-title"><?php esc_html_e('Product Gallery', 'shipa-child'); ?></h2>
            <button type="button" class="lightbox-close" aria-label="<?php esc_attr_e('Close gallery', 'shipa-child'); ?>">
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <div class="lightbox-content">
            <div class="lightbox-image-container">
                <img class="lightbox-image" src="" alt="" loading="lazy">
                <div class="lightbox-loading" aria-hidden="true">
                    <div class="spinner-border text-light" role="status">
                        <span class="visually-hidden"><?php esc_html_e('Loading...', 'shipa-child'); ?></span>
                    </div>
                </div>
            </div>
            <div class="lightbox-navigation">
                <button type="button" class="lightbox-nav lightbox-prev" aria-label="<?php esc_attr_e('Previous image', 'shipa-child'); ?>">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
                <button type="button" class="lightbox-nav lightbox-next" aria-label="<?php esc_attr_e('Next image', 'shipa-child'); ?>">
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
            <div class="lightbox-counter" aria-live="polite">
                <span class="current-image">1</span> / <span class="total-images">1</span>
            </div>
        </div>
    </div>
</div>

<!-- Screen Reader Announcements -->
<div class="sr-only" aria-live="polite" aria-atomic="true" id="screenReaderAnnouncements"></div>



<?php
get_footer( 'shop' );

/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */