<?php
/*
Theme Name: Glauss
Theme URI: https://payo-themes.com
Description: Child theme only for Glauss WordPress Theme
Author: Payo Themes
Author URI: https://themeforest.net/user/payothemes
License: GNU General Public License
License URI: license.txt
Text Domain: glauss
*/

// Include autoloader for custom classes
require_once get_stylesheet_directory() . '/includes/autoloader.php';

// Initialize security system
use GlaussChild\Security\SecurityManager;
use GlaussChild\Performance\AssetOptimizer;
use GlaussChild\Performance\ImageOptimizer;
use GlaussChild\Performance\CacheManager;
use GlaussChild\SEO\MetaManager;
use GlaussChild\SEO\SchemaMarkup;
use GlaussChild\SEO\SitemapGenerator;
use GlaussChild\Search\SearchEnhancement;

// Initialize security manager on WordPress init
add_action('init', function() {
    $security_manager = SecurityManager::getInstance();
    $security_manager->init();
}, 1);

// Initialize asset optimizer
add_action('init', function() {
    $asset_optimizer = AssetOptimizer::getInstance();
    $asset_optimizer->init();
}, 2);

// Initialize image optimizer
add_action('init', function() {
    $image_optimizer = ImageOptimizer::getInstance();
    $image_optimizer->init();
}, 3);

// Initialize cache manager
add_action('init', function() {
    $cache_manager = CacheManager::getInstance();
    $cache_manager->init();
}, 4);

// Initialize SEO meta manager
add_action('init', function() {
    $meta_manager = MetaManager::getInstance();
    $meta_manager->init();
}, 5);

// Initialize schema markup
add_action('init', function() {
    $schema_markup = SchemaMarkup::getInstance();
    $schema_markup->init();
}, 6);

// Initialize sitemap generator
add_action('init', function() {
    $sitemap_generator = SitemapGenerator::getInstance();
    $sitemap_generator->init();
}, 7);

// Initialize search enhancement
add_action('init', function() {
    $search_enhancement = SearchEnhancement::getInstance();
    $search_enhancement->init();
}, 8);

// Initialize checkout optimization
use GlaussChild\Checkout\CheckoutOptimization;
add_action('init', function() {
    $checkout_optimization = CheckoutOptimization::getInstance();
    $checkout_optimization->init();
}, 9);

// Enqueue checkout optimization styles
add_action('wp_enqueue_scripts', function() {
    if (is_checkout() || is_cart()) {
        wp_enqueue_style(
            'checkout-optimization',
            get_stylesheet_directory_uri() . '/assets/css/checkout-optimization.css',
            [],
            '1.0.0'
        );
    }
});
add_action('init', function() {
    $meta_manager = MetaManager::getInstance();
    $meta_manager->init();
}, 5);

// Initialize SEO schema markup
add_action('init', function() {
    $schema_markup = SchemaMarkup::getInstance();
    $schema_markup->init();
}, 6);

// Initialize SEO sitemap generator
add_action('init', function() {
    $sitemap_generator = SitemapGenerator::getInstance();
    $sitemap_generator->init();
}, 7);

// Initialize search enhancement
add_action('init', function() {
    $search_enhancement = SearchEnhancement::getInstance();
}, 8);

function glauss_child_enqueue_child_styles() {
$parent_style = 'parent-style'; 
	wp_enqueue_style($parent_style, get_template_directory_uri() . '/style.css' );
	wp_enqueue_style( 
		'child-style', 
		get_stylesheet_directory_uri() . '/style.css',
		array( $parent_style ),
		wp_get_theme()->get('Version') );
	}
add_action( 'wp_enqueue_scripts', 'glauss_child_enqueue_child_styles' );

/*
 * Handle theme options CSS properly in the child theme
 */
function glauss_child_enqueue_options_css() {
    // Dequeue parent theme's options CSS if it's enqueued
    wp_dequeue_style('glauss-options-css');
    
    // Enqueue our fixed version of options CSS
    wp_enqueue_style(
        'glauss-child-options-css',
        get_stylesheet_directory_uri() . '/admin/custom/options-css.php',
        array(),
        filemtime(get_stylesheet_directory() . '/admin/custom/options-css.php')
    );
}
add_action('wp_enqueue_scripts', 'glauss_child_enqueue_options_css', 20);

/*Write here your own functions */
add_post_type_support( 'page', 'excerpt' );

/**
 * Add WooCommerce support
 */
add_action('after_setup_theme', 'glauss_child_woocommerce_support');
function glauss_child_woocommerce_support() {
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}

/**
 * AJAX handler for loading product tab content (Enhanced Security)
 */
add_action('wp_ajax_glauss_get_tab_content', 'glauss_get_tab_content');
add_action('wp_ajax_nopriv_glauss_get_tab_content', 'glauss_get_tab_content');
function glauss_get_tab_content() {
    // Get security manager instance
    $security_manager = \GlaussChild\Security\SecurityManager::getInstance();
    
    // Enhanced nonce verification
    if (!$security_manager->verifyNonce($_POST['security'] ?? '', 'product_tabs')) {
        wp_send_json_error('Security verification failed', 403);
    }
    
    // Validate required fields
    $required_fields = array('product_id', 'tab');
    $validation_rules = array(
        'product_id' => 'int',
        'tab' => 'key'
    );
    
    $validated_data = $security_manager->validateInput($_POST, 'ajax_data');
    if (!$validated_data) {
        wp_send_json_error('Invalid request data', 400);
    }
    
    $product_id = $validated_data['product_id'] ?? 0;
    $tab = $validated_data['tab'] ?? '';
    
    // Additional validation
    if (!$product_id || !$tab) {
        wp_send_json_error('Missing required parameters', 400);
    }
    
    // Validate tab name against allowed tabs
    $allowed_tabs = array('description', 'additional_information', 'reviews');
    $allowed_tabs = apply_filters('glauss_allowed_product_tabs', $allowed_tabs);
    
    if (!in_array($tab, $allowed_tabs)) {
        wp_send_json_error('Invalid tab requested', 400);
    }
    
    // Get the product with additional validation
    $product = wc_get_product($product_id);
    if (!$product || $product->get_status() !== 'publish') {
        wp_send_json_error('Product not found or not available', 404);
    }
    
    // Check if user has permission to view this product
    if (!$security_manager->checkPermissions('view_products')) {
        wp_send_json_error('Insufficient permissions', 403);
    }
    
    // Buffer the output
    ob_start();
    
    try {
        // Load the appropriate template based on the tab
        switch ($tab) {
            case 'description':
                wc_get_template('single-product/tabs/description.php');
                break;
                
            case 'additional_information':
                wc_get_template('single-product/tabs/additional-information.php', array(
                    'product' => $product,
                    'product_attributes' => $product->get_attributes(),
                ));
                break;
                
            case 'reviews':
                comments_template('woocommerce/single-product-reviews.php');
                break;
                
            default:
                // Allow custom tabs to be loaded via this AJAX handler
                do_action('glauss_product_tab_content_' . $tab, $product);
                break;
        }
        
        $content = ob_get_clean();
        
        // Sanitize output content
        $content = $security_manager->sanitizeOutput($content, 'html');
        
        // Return the content with additional security headers
        wp_send_json_success(array(
            'content' => $content,
            'tab' => $tab,
            'product_id' => $product_id,
            'timestamp' => current_time('timestamp')
        ));
        
    } catch (Exception $e) {
        ob_end_clean();
        error_log('Product tab content error: ' . $e->getMessage());
        wp_send_json_error('Failed to load content', 500);
    }
}

/**
 * AJAX handler for loading reviews (Enhanced Security)
 */
add_action('wp_ajax_glauss_get_reviews', 'glauss_get_reviews');
add_action('wp_ajax_nopriv_glauss_get_reviews', 'glauss_get_reviews');
function glauss_get_reviews() {
    // Get security manager instance
    $security_manager = \GlaussChild\Security\SecurityManager::getInstance();
    
    // Enhanced nonce verification
    if (!$security_manager->verifyNonce($_POST['security'] ?? '', 'product_reviews')) {
        wp_die('Security verification failed', 'Security Error', array('response' => 403));
    }
    
    // Validate and sanitize input
    $product_id = $security_manager->validateInput($_POST['product_id'] ?? '', 'int');
    
    if (!$product_id) {
        wp_die('Invalid product ID', 'Invalid Request', array('response' => 400));
    }
    
    // Validate product exists and is published
    $product = wc_get_product($product_id);
    if (!$product || $product->get_status() !== 'publish') {
        wp_die('Product not found', 'Not Found', array('response' => 404));
    }
    
    // Check permissions
    if (!$security_manager->checkPermissions('view_products')) {
        wp_die('Insufficient permissions', 'Forbidden', array('response' => 403));
    }
    
    try {
        // Set up the post data
        global $post;
        $post = get_post($product_id);
        
        if (!$post) {
            wp_die('Post not found', 'Not Found', array('response' => 404));
        }
        
        setup_postdata($post);
        
        // Buffer the output
        ob_start();
        
        // Include the reviews template
        comments_template('woocommerce/single-product-reviews.php');
        
        $content = ob_get_clean();
        
        // Reset post data
        wp_reset_postdata();
        
        // Sanitize output content
        $content = $security_manager->sanitizeOutput($content, 'html');
        
        // Set proper content type header
        header('Content-Type: text/html; charset=UTF-8');
        
        // Return the content
        echo $content;
        
    } catch (Exception $e) {
        ob_end_clean();
        wp_reset_postdata();
        error_log('Product reviews error: ' . $e->getMessage());
        wp_die('Failed to load reviews', 'Server Error', array('response' => 500));
    }
    
    wp_die();
}

/**
 * Filter the product tabs to add our custom classes and data attributes
 */
add_filter('woocommerce_product_tabs', 'glauss_custom_product_tabs', 99);
function glauss_custom_product_tabs($tabs) {
    if (!empty($tabs)) {
        foreach ($tabs as $key => $tab) {
            // Add a data attribute for the tab key
            $tabs[$key]['data-tab-key'] = $key;
            
            // Add a class for lazy loading
            $tabs[$key]['class'][] = 'tab-needs-loading';
        }
    }
    
    return $tabs;
}


/**
 * Enqueue custom styles and scripts for WooCommerce
 */
function glauss_child_woocommerce_scripts() {
    // Enqueue Font Awesome
    wp_enqueue_style('font-awesome', 
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(),
        '6.4.0'
    );
    
    // Enqueue custom WooCommerce styles
    wp_enqueue_style('glauss-child-woocommerce', 
        get_stylesheet_directory_uri() . '/assets/css/woocommerce.css',
        array('font-awesome'),
        wp_get_theme()->get('Version')
    );
    
    // Enqueue navigation styles
    wp_enqueue_style('glauss-child-navigation', 
        get_stylesheet_directory_uri() . '/assets/css/navigation.css',
        array(),
        wp_get_theme()->get('Version')
    );
    
    // Enqueue mobile navigation styles
    wp_enqueue_style('glauss-child-mobile-navigation', 
        get_stylesheet_directory_uri() . '/assets/css/mobile-navigation.css',
        array('glauss-child-navigation'),
        wp_get_theme()->get('Version')
    );
    
    // Enqueue mobile product gallery styles
    wp_enqueue_style('glauss-child-mobile-gallery', 
        get_stylesheet_directory_uri() . '/assets/css/mobile-product-gallery.css',
        array(),
        wp_get_theme()->get('Version')
    );
    
    // Enqueue mobile navigation JavaScript
    wp_enqueue_script('glauss-child-mobile-navigation',
        get_stylesheet_directory_uri() . '/assets/js/mobile-navigation.js',
        array('jquery'),
        wp_get_theme()->get('Version'),
        true
    );
    
    // Enqueue PWA initialization
    wp_enqueue_script('glauss-child-pwa-init',
        get_stylesheet_directory_uri() . '/assets/js/pwa-init.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );
    
    // Enqueue product tabs styles
    if (is_product()) {
        // Main product tabs styles
        wp_enqueue_style('glauss-child-product-tabs',
            get_stylesheet_directory_uri() . '/assets/css/woocommerce/product-tabs.css',
            array('font-awesome'),
            wp_get_theme()->get('Version')
        );
        
        // Enqueue product tabs script
        wp_enqueue_script('glauss-child-product-tabs',
            get_stylesheet_directory_uri() . '/assets/js/product-tabs.js',
            array('jquery', 'wc-single-product'),
            wp_get_theme()->get('Version'),
            true
        );
        
        // Localize script for AJAX functionality
        $security_manager = \GlaussChild\Security\SecurityManager::getInstance();
        wp_localize_script('glauss-child-product-tabs', 'glaussProductTabs', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'product_tabs_nonce' => $security_manager->generateNonce('product_tabs'),
            'product_reviews_nonce' => $security_manager->generateNonce('product_reviews'),
            'i18n' => array(
                'loading' => esc_html__('Loading...', 'glauss-child'),
                'error' => esc_html__('Error loading content. Please try again.', 'glauss-child')
            )
        ));
    }
    
    // Remove default WooCommerce styles if needed
    // add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
}
add_action( 'wp_enqueue_scripts', 'glauss_child_woocommerce_scripts', 20 );

/**
 * Fix 404 errors for missing images by ensuring they're loaded from the child theme
 */
function glauss_child_fix_missing_images() {
    // Get the child theme directory URI
    $child_theme_uri = get_stylesheet_directory_uri() . '/assets/images/';
    
    // Output JavaScript to fix image paths
    ?>
    <script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        // Fix image paths when the document is loaded
        var images = document.querySelectorAll('img[src*="glauss/img/"]');
        images.forEach(function(img) {
            var src = img.getAttribute('src');
            var filename = src.split('/').pop();
            img.src = '<?php echo esc_js($child_theme_uri); ?>' + filename;
        });
        
        // Also fix background images
        var elements = document.querySelectorAll('*[style*="glauss/img/"]');
        elements.forEach(function(el) {
            var style = el.getAttribute('style');
            var matches = style.match(/url\(['"]?(.*?glauss\/img\/(.*?))['"]?\)/);
            if (matches && matches[2]) {
                var newUrl = 'url(\'' + '<?php echo esc_js($child_theme_uri); ?>' + matches[2] + '\')';
                el.style.backgroundImage = newUrl;
            }
        });
    });
    </script>
    <?php
}
add_action('wp_footer', 'glauss_child_fix_missing_images', 99);

/**
 * Register navigation menus
 */
function glauss_child_register_menus() {
    register_nav_menus(
        array(
            'mobile-menu' => __( 'Mobile Menu', 'glauss' ),
        )
    );
}
add_action( 'init', 'glauss_child_register_menus' );

/**
 * Fallback function for mobile menu if no menu is assigned
 */
function glauss_default_mobile_menu() {
    ?>
    <ul id="mobile-menu" class="nav navbar-nav">
        <li class="menu-item"><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'glauss'); ?></a></li>
        <li class="menu-item"><a href="<?php echo esc_url(home_url('/shop/')); ?>"><?php esc_html_e('Shop', 'glauss'); ?></a></li>
        <li class="menu-item"><a href="<?php echo esc_url(home_url('/about-us/')); ?>"><?php esc_html_e('About Us', 'glauss'); ?></a></li>
        <li class="menu-item"><a href="<?php echo esc_url(home_url('/resellers/')); ?>"><?php esc_html_e('Become A Reseller', 'glauss'); ?></a></li>
        <li class="menu-item"><a href="<?php echo esc_url(home_url('/contact-us/')); ?>"><?php esc_html_e('Contact Us', 'glauss'); ?></a></li>
        <?php if (is_user_logged_in()) : ?>
            <li class="menu-item"><a href="<?php echo esc_url(wc_get_account_endpoint_url('dashboard')); ?>"><?php esc_html_e('My Account', 'glauss'); ?></a></li>
            <li class="menu-item"><a href="<?php echo esc_url(wp_logout_url(home_url())); ?>"><?php esc_html_e('Logout', 'glauss'); ?></a></li>
        <?php else : ?>
            <li class="menu-item"><a href="<?php echo esc_url(wp_login_url()); ?>"><?php esc_html_e('Login', 'glauss'); ?></a></li>
            <li class="menu-item"><a href="<?php echo esc_url(wp_registration_url()); ?>"><?php esc_html_e('Register', 'glauss'); ?></a></li>
        <?php endif; ?>
    </ul>
    <?php
}

/**
 * Replace image URLs in the page content
 */
function glauss_child_replace_image_urls($content) {
    if (is_admin()) {
        return $content;
    }
    
    // Get the child theme images directory URL
    $child_theme_uri = get_stylesheet_directory_uri() . '/assets/images/';
    
    // Define the patterns to search for
    $patterns = array(
        '/wp-content\/themes\/glauss\/img\//',
        '/streethawker\/wp-content\/themes\/glauss\/img\//'
    );
    
    // Replace the patterns with the correct path
    foreach ($patterns as $pattern) {
        $content = preg_replace($pattern, 'wp-content/themes/glauss-child/assets/images/', $content);
    }
    
    return $content;
}
add_filter('the_content', 'glauss_child_replace_image_urls', 20);
add_filter('widget_text_content', 'glauss_child_replace_image_urls', 20);

/**
 * Filter the template directory URI to use child theme images
 */
function glauss_child_theme_uri($template_dir_uri, $template, $theme_root_uri) {
    // Only modify the URI for the parent theme
    if (strpos($template, 'glauss/') !== false) {
        $template_dir_uri = str_replace('glauss/', 'glauss-child/', $template_dir_uri);
    }
    return $template_dir_uri;
}
add_filter('template_directory_uri', 'glauss_child_theme_uri', 10, 3);

/**
 * Filter the stylesheet directory URI to use child theme images
 */
function glauss_child_stylesheet_uri($stylesheet_dir_uri, $stylesheet, $theme_root_uri) {
    // Only modify the URI for the parent theme
    if (strpos($stylesheet, 'glauss/') !== false) {
        $stylesheet_dir_uri = str_replace('glauss/', 'glauss-child/', $stylesheet_dir_uri);
    }
    return $stylesheet_dir_uri;
}
add_filter('stylesheet_directory_uri', 'glauss_child_stylesheet_uri', 10, 3);

function register_loan_post_type() {
    $args = array(
        'label' => 'Loans',
        'public' => true,
        'show_in_menu' => true,
        'supports' => array('title', 'editor'),
        'capability_type' => 'post',
        'show_in_rest' => true,
    );
    register_post_type('loan', $args);
}
add_action('init', 'register_loan_post_type');

function loan_application_form_shortcode() {
    // Get security manager instance
    $security_manager = \GlaussChild\Security\SecurityManager::getInstance();
    
    ob_start(); 
    
    // Process form submission with enhanced security
    if (isset($_POST['submit_loan'])) {
        $result = process_secure_loan_application();
        if (is_wp_error($result)) {
            echo '<div class="loan-error">' . esc_html($result->get_error_message()) . '</div>';
        } else {
            echo '<div class="loan-success">Your loan application has been submitted successfully. Reference ID: ' . esc_html($result) . '</div>';
            // Don't show the form again after successful submission
            return ob_get_clean();
        }
    }
    ?>

    <form method="post" id="loan-form" enctype="multipart/form-data" class="secure-loan-form">
        <?php 
        // Add CSRF protection
        $security_manager->generateNonce('loan_application');
        wp_nonce_field('glauss_child_loan_application', 'loan_nonce');
        ?>
        
        <div class="form-group">
            <label for="applicant_name">Full Name: <span class="required">*</span></label>
            <input type="text" 
                   id="applicant_name" 
                   name="applicant_name" 
                   required 
                   maxlength="100"
                   pattern="[A-Za-z\s]+"
                   title="Please enter a valid name (letters and spaces only)">
        </div>

        <div class="form-group">
            <label for="email">Email Address: <span class="required">*</span></label>
            <input type="email" 
                   id="email" 
                   name="email" 
                   required 
                   maxlength="255">
        </div>

        <div class="form-group">
            <label for="phone">Phone Number: <span class="required">*</span></label>
            <input type="tel" 
                   id="phone" 
                   name="phone" 
                   required 
                   pattern="[0-9+\-\s\(\)]+"
                   maxlength="20"
                   title="Please enter a valid phone number">
        </div>

        <div class="form-group">
            <label for="loan_amount">Loan Amount: <span class="required">*</span></label>
            <input type="number" 
                   id="loan_amount" 
                   name="loan_amount" 
                   required 
                   min="1000" 
                   max="1000000"
                   step="100">
        </div>

        <div class="form-group">
            <label for="identity_document">Identity Document (PDF, JPG, PNG only): <span class="required">*</span></label>
            <input type="file" 
                   id="identity_document" 
                   name="identity_document" 
                   required 
                   accept=".pdf,.jpg,.jpeg,.png"
                   data-max-size="5242880">
            <small>Maximum file size: 5MB</small>
        </div>

        <div class="form-group">
            <label>
                <input type="checkbox" name="terms_accepted" required>
                I agree to the <a href="/terms-and-conditions/" target="_blank">Terms and Conditions</a> <span class="required">*</span>
            </label>
        </div>

        <div class="form-group">
            <input type="submit" name="submit_loan" value="Submit Loan Application" class="btn btn-primary">
        </div>
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Client-side file validation
        const fileInput = document.getElementById('identity_document');
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const maxSize = parseInt(this.dataset.maxSize);
                    if (file.size > maxSize) {
                        alert('File size must be less than 5MB');
                        this.value = '';
                        return;
                    }
                    
                    const allowedTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
                    if (!allowedTypes.includes(file.type)) {
                        alert('Please select a PDF, JPG, or PNG file');
                        this.value = '';
                        return;
                    }
                }
            });
        }
    });
    </script>

    <?php
    return ob_get_clean();
}

/**
 * Process secure loan application with enhanced validation
 */
function process_secure_loan_application() {
    // Get security manager instance
    $security_manager = \GlaussChild\Security\SecurityManager::getInstance();
    
    // Verify nonce
    if (!wp_verify_nonce($_POST['loan_nonce'] ?? '', 'glauss_child_loan_application')) {
        return new WP_Error('security_error', 'Security verification failed');
    }
    
    // Check user permissions
    if (!$security_manager->checkPermissions('upload_files')) {
        return new WP_Error('permission_error', 'Insufficient permissions');
    }
    
    // Validate and sanitize form data
    $validation_rules = array(
        'applicant_name' => 'text',
        'email' => 'email',
        'phone' => 'text',
        'loan_amount' => 'int'
    );
    
    $validated_data = array();
    foreach ($validation_rules as $field => $type) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            return new WP_Error('validation_error', "Field {$field} is required");
        }
        
        $validated_value = $security_manager->validateInput($_POST[$field], $type);
        if ($validated_value === false) {
            return new WP_Error('validation_error', "Invalid {$field} format");
        }
        
        $validated_data[$field] = $validated_value;
    }
    
    // Additional validation
    if ($validated_data['loan_amount'] < 1000 || $validated_data['loan_amount'] > 1000000) {
        return new WP_Error('validation_error', 'Loan amount must be between $1,000 and $1,000,000');
    }
    
    if (!isset($_POST['terms_accepted'])) {
        return new WP_Error('validation_error', 'You must accept the terms and conditions');
    }
    
    // Validate file upload
    if (!isset($_FILES['identity_document']) || $_FILES['identity_document']['error'] !== UPLOAD_ERR_OK) {
        return new WP_Error('file_error', 'Identity document is required');
    }
    
    $allowed_types = array('application/pdf', 'image/jpeg', 'image/png');
    $validated_file = $security_manager->validateInput($_FILES['identity_document'], 'file_upload');
    
    if (!$validated_file) {
        return new WP_Error('file_error', 'Invalid file format. Please upload PDF, JPG, or PNG files only');
    }
    
    try {
        // Create loan application post
        $post_id = wp_insert_post(array(
            'post_title' => 'Loan Application - ' . $validated_data['applicant_name'],
            'post_type' => 'loan',
            'post_status' => 'private', // Changed to private for security
            'post_content' => 'Loan application submitted on ' . current_time('mysql'),
        ));
        
        if (is_wp_error($post_id)) {
            return new WP_Error('database_error', 'Failed to create loan application');
        }
        
        // Save meta data with additional security
        update_post_meta($post_id, 'applicant_name', $validated_data['applicant_name']);
        update_post_meta($post_id, 'email', $validated_data['email']);
        update_post_meta($post_id, 'phone', $validated_data['phone']);
        update_post_meta($post_id, 'loan_amount', $validated_data['loan_amount']);
        update_post_meta($post_id, 'application_date', current_time('mysql'));
        update_post_meta($post_id, 'application_ip', $security_manager->getRealIpAddress());
        update_post_meta($post_id, 'user_agent', sanitize_text_field($_SERVER['HTTP_USER_AGENT'] ?? ''));
        
        // Handle secure file upload
        $upload_result = handle_secure_file_upload($_FILES['identity_document'], $post_id);
        if (is_wp_error($upload_result)) {
            // Delete the post if file upload fails
            wp_delete_post($post_id, true);
            return $upload_result;
        }
        
        update_post_meta($post_id, 'identity_document_path', $upload_result);
        
        // Log the application for audit trail
        error_log("Loan application submitted: ID {$post_id}, Email: {$validated_data['email']}");
        
        // Send notification email to admin (implement as needed)
        // wp_mail(...);
        
        return $post_id;
        
    } catch (Exception $e) {
        error_log('Loan application error: ' . $e->getMessage());
        return new WP_Error('system_error', 'System error occurred. Please try again later.');
    }
}

/**
 * Handle secure file upload for loan applications
 */
function handle_secure_file_upload($file, $post_id) {
    // Get security manager instance
    $security_manager = \GlaussChild\Security\SecurityManager::getInstance();
    
    $allowed_types = array('application/pdf', 'image/jpeg', 'image/png');
    $max_size = 5 * 1024 * 1024; // 5MB
    
    $validated_file = $security_manager->validateInput($file, 'file_upload');
    if (!$validated_file) {
        return new WP_Error('file_error', 'File validation failed');
    }
    
    // Create secure upload directory
    $upload_dir = wp_upload_dir();
    $secure_dir = $upload_dir['basedir'] . '/loan-documents/' . date('Y/m');
    
    if (!wp_mkdir_p($secure_dir)) {
        return new WP_Error('upload_error', 'Failed to create upload directory');
    }
    
    // Generate secure filename
    $file_extension = pathinfo($validated_file['name'], PATHINFO_EXTENSION);
    $secure_filename = 'loan_' . $post_id . '_' . wp_generate_password(12, false) . '.' . $file_extension;
    $secure_path = $secure_dir . '/' . $secure_filename;
    
    // Move uploaded file
    if (!move_uploaded_file($validated_file['tmp_name'], $secure_path)) {
        return new WP_Error('upload_error', 'Failed to save uploaded file');
    }
    
    // Set secure file permissions
    chmod($secure_path, 0644);
    
    // Create .htaccess to protect the directory
    $htaccess_path = dirname($secure_path) . '/.htaccess';
    if (!file_exists($htaccess_path)) {
        file_put_contents($htaccess_path, "deny from all\n");
    }
    
    return $secure_path;
}
add_shortcode('loan_application_form', 'loan_application_form_shortcode');

/**
 * Debug function to check WooCommerce products
 */
function shipa_debug_products() {
    if (!class_exists('WooCommerce')) {
        return 'WooCommerce not active';
    }
    
    $products = wc_get_products(array(
        'limit' => -1,
        'status' => array('publish', 'draft', 'private')
    ));
    
    return 'Total products found: ' . count($products);
}

/**
 * Create sample products for testing (run once)
 */
function shipa_create_sample_products() {
    if (!class_exists('WooCommerce')) {
        return;
    }
    
    // Check if we already have products
    $existing_products = wc_get_products(array('limit' => 1));
    if (!empty($existing_products)) {
        return; // Products already exist
    }
    
    // Sample products data
    $sample_products = array(
        array(
            'name' => 'Urban Canvas Hoodie',
            'price' => '1200.00',
            'description' => 'Premium streetwear hoodie with urban design.',
            'short_description' => 'Comfortable and stylish hoodie for everyday wear.',
            'sku' => 'UCH-001'
        ),
        array(
            'name' => 'Reflective Tech Joggers',
            'price' => '950.00',
            'description' => 'High-tech joggers with reflective elements.',
            'short_description' => 'Perfect for night runs and urban adventures.',
            'sku' => 'RTJ-001'
        ),
        array(
            'name' => 'Mono Chrome Tee',
            'price' => '450.00',
            'description' => 'Minimalist design tee in monochrome style.',
            'short_description' => 'Clean and simple design for any occasion.',
            'sku' => 'MCT-001'
        ),
        array(
            'name' => 'Stealth Cap',
            'price' => '300.00',
            'description' => 'Sleek cap with stealth design elements.',
            'short_description' => 'Complete your streetwear look.',
            'sku' => 'SC-001'
        )
    );
    
    foreach ($sample_products as $product_data) {
        $product = new WC_Product_Simple();
        $product->set_name($product_data['name']);
        $product->set_status('publish');
        $product->set_catalog_visibility('visible');
        $product->set_description($product_data['description']);
        $product->set_short_description($product_data['short_description']);
        $product->set_sku($product_data['sku']);
        $product->set_price($product_data['price']);
        $product->set_regular_price($product_data['price']);
        $product->set_manage_stock(false);
        $product->set_stock_status('instock');
        $product->save();
    }
}

// Hook to create sample products on theme activation
add_action('after_switch_theme', 'shipa_create_sample_products');

// Add admin notice to show product count
add_action('admin_notices', function() {
    if (current_user_can('manage_options')) {
        $debug_info = shipa_debug_products();
        echo '<div class="notice notice-info"><p>SHIPA Debug: ' . esc_html($debug_info) . '</p></div>';
    }
});/**
 
* Manual trigger for creating sample products (for testing)
 * Add ?create_products=1 to any admin page URL to trigger
 */
add_action('init', function() {
    if (isset($_GET['create_products']) && $_GET['create_products'] == '1' && current_user_can('manage_options')) {
        shipa_create_sample_products();
        wp_redirect(admin_url('edit.php?post_type=product&products_created=1'));
        exit;
    }
});

/**
 * Show success message after creating products
 */
add_action('admin_notices', function() {
    if (isset($_GET['products_created']) && $_GET['products_created'] == '1') {
        echo '<div class="notice notice-success is-dismissible"><p>Sample products have been created successfully!</p></div>';
    }
});/**

 * Enhanced debug function to check product details
 */
function shipa_debug_products_detailed() {
    if (!class_exists('WooCommerce')) {
        return 'WooCommerce not active';
    }
    
    $products = wc_get_products(array(
        'limit' => -1,
        'status' => array('publish', 'draft', 'private')
    ));
    
    $debug_info = array();
    $debug_info[] = 'Total products found: ' . count($products);
    
    foreach ($products as $product) {
        $status = $product->get_status();
        $visibility = $product->get_catalog_visibility();
        $categories = wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'names'));
        
        $debug_info[] = sprintf(
            'Product: %s | Status: %s | Visibility: %s | Categories: %s',
            $product->get_name(),
            $status,
            $visibility,
            implode(', ', $categories)
        );
    }
    
    return implode('<br>', $debug_info);
}

// Update admin notice to show detailed info
remove_all_actions('admin_notices');
add_action('admin_notices', function() {
    if (current_user_can('manage_options')) {
        $debug_info = shipa_debug_products_detailed();
        echo '<div class="notice notice-info"><p>SHIPA Debug:<br>' . $debug_info . '</p></div>';
    }
});

/**
 * Fix product visibility and categories
 */
function shipa_fix_product_visibility() {
    if (!class_exists('WooCommerce')) {
        return;
    }
    
    $products = wc_get_products(array(
        'limit' => -1,
        'status' => array('publish', 'draft', 'private')
    ));
    
    foreach ($products as $product) {
        // Ensure product is published and visible
        $product->set_status('publish');
        $product->set_catalog_visibility('visible');
        
        // Get or create "uncategorized" category
        $uncategorized_term = get_term_by('slug', 'uncategorized', 'product_cat');
        if (!$uncategorized_term) {
            $uncategorized_term = wp_insert_term('Uncategorized', 'product_cat', array('slug' => 'uncategorized'));
            if (!is_wp_error($uncategorized_term)) {
                $uncategorized_term = get_term($uncategorized_term['term_id'], 'product_cat');
            }
        }
        
        // Assign to uncategorized if no categories
        $current_categories = wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'ids'));
        if (empty($current_categories) && $uncategorized_term && !is_wp_error($uncategorized_term)) {
            wp_set_post_terms($product->get_id(), array($uncategorized_term->term_id), 'product_cat');
        }
        
        $product->save();
    }
    
    // Clear WooCommerce caches
    if (function_exists('wc_delete_product_transients')) {
        wc_delete_product_transients();
    }
    
    // Clear WordPress object cache
    wp_cache_flush();
}

// Add manual trigger for fixing products
add_action('init', function() {
    if (isset($_GET['fix_products']) && $_GET['fix_products'] == '1' && current_user_can('manage_options')) {
        shipa_fix_product_visibility();
        wp_redirect(admin_url('edit.php?post_type=product&products_fixed=1'));
        exit;
    }
});

add_action('admin_notices', function() {
    if (isset($_GET['products_fixed']) && $_GET['products_fixed'] == '1') {
        echo '<div class="notice notice-success is-dismissible"><p>Product visibility and categories have been fixed!</p></div>';
    }
});/**

 * Debug WooCommerce queries on shop/category pages
 */
function shipa_debug_wc_query() {
    if (!is_admin() && (is_shop() || is_product_category())) {
        global $wp_query;
        
        // Get current query details
        $debug_info = array();
        $debug_info[] = 'Page Type: ' . (is_shop() ? 'Shop' : 'Category');
        $debug_info[] = 'Query Vars: ' . print_r($wp_query->query_vars, true);
        $debug_info[] = 'Found Posts: ' . $wp_query->found_posts;
        $debug_info[] = 'Post Count: ' . $wp_query->post_count;
        
        if (is_product_category()) {
            $current_cat = get_queried_object();
            $debug_info[] = 'Current Category: ' . $current_cat->name . ' (ID: ' . $current_cat->term_id . ')';
            
            // Check products in this category
            $products_in_cat = wc_get_products(array(
                'category' => array($current_cat->slug),
                'limit' => -1,
                'status' => 'publish'
            ));
            $debug_info[] = 'Products in category: ' . count($products_in_cat);
        }
        
        // Add debug info to page (only for admins)
        if (current_user_can('manage_options')) {
            echo '<div style="background: #f0f0f0; padding: 10px; margin: 10px; border: 1px solid #ccc;">';
            echo '<strong>WooCommerce Debug:</strong><br>';
            echo implode('<br>', $debug_info);
            echo '</div>';
        }
    }
}
add_action('wp_head', 'shipa_debug_wc_query');

/**
 * Force WooCommerce to recognize shop and category pages
 */
function shipa_fix_wc_queries($query) {
    if (!is_admin() && $query->is_main_query()) {
        if (is_shop() || is_product_category()) {
            // Ensure WooCommerce handles the query
            $query->set('post_type', 'product');
            $query->set('posts_per_page', wc_get_default_products_per_row() * wc_get_default_product_rows_per_page());
            
            // For category pages, ensure proper taxonomy query
            if (is_product_category()) {
                $current_cat = get_queried_object();
                if ($current_cat) {
                    $query->set('product_cat', $current_cat->slug);
                }
            }
        }
    }
}
add_action('pre_get_posts', 'shipa_fix_wc_queries');

/**
 * Clear all WooCommerce and WordPress caches
 */
function shipa_clear_all_caches() {
    // Clear WooCommerce transients
    if (function_exists('wc_delete_product_transients')) {
        wc_delete_product_transients();
    }
    
    // Clear WordPress object cache
    wp_cache_flush();
    
    // Clear any page caches
    if (function_exists('wp_cache_clear_cache')) {
        wp_cache_clear_cache();
    }
    
    // Flush rewrite rules
    flush_rewrite_rules();
}

// Add manual cache clearing
add_action('init', function() {
    if (isset($_GET['clear_cache']) && $_GET['clear_cache'] == '1' && current_user_can('manage_options')) {
        shipa_clear_all_caches();
        wp_redirect(admin_url('?cache_cleared=1'));
        exit;
    }
});

add_action('admin_notices', function() {
    if (isset($_GET['cache_cleared']) && $_GET['cache_cleared'] == '1') {
        echo '<div class="notice notice-success is-dismissible"><p>All caches have been cleared and rewrite rules flushed!</p></div>';
    }
});/**
 * 
Ensure WooCommerce permalinks are properly set
 */
function shipa_fix_wc_permalinks() {
    // Make sure WooCommerce permalinks are flushed
    if (class_exists('WooCommerce')) {
        // Get WooCommerce instance
        $woocommerce = WC();
        
        // Flush rewrite rules
        flush_rewrite_rules();
        
        // Ensure shop page is set
        $shop_page_id = wc_get_page_id('shop');
        if ($shop_page_id == -1) {
            // Create shop page if it doesn't exist
            $shop_page = array(
                'post_title' => 'Shop',
                'post_content' => '',
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_slug' => 'shop'
            );
            $shop_page_id = wp_insert_post($shop_page);
            update_option('woocommerce_shop_page_id', $shop_page_id);
        }
    }
}

// Run on theme activation
add_action('after_switch_theme', 'shipa_fix_wc_permalinks');

// Manual trigger
add_action('init', function() {
    if (isset($_GET['fix_permalinks']) && $_GET['fix_permalinks'] == '1' && current_user_can('manage_options')) {
        shipa_fix_wc_permalinks();
        wp_redirect(admin_url('?permalinks_fixed=1'));
        exit;
    }
});

add_action('admin_notices', function() {
    if (isset($_GET['permalinks_fixed']) && $_GET['permalinks_fixed'] == '1') {
        echo '<div class="notice notice-success is-dismissible"><p>WooCommerce permalinks have been fixed!</p></div>';
    }
});/**

 * Simple WooCommerce test function
 */
function shipa_wc_test() {
    if (!class_exists('WooCommerce')) {
        return 'WooCommerce not active';
    }
    
    // Test basic WooCommerce functions
    $tests = array();
    $tests[] = 'WooCommerce Version: ' . WC()->version;
    $tests[] = 'Shop Page ID: ' . wc_get_page_id('shop');
    $tests[] = 'Is Shop: ' . (is_shop() ? 'Yes' : 'No');
    $tests[] = 'Is Product Category: ' . (is_product_category() ? 'Yes' : 'No');
    
    // Test product query
    $args = array(
        'post_type' => 'product',
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'meta_query' => array(
            array(
                'key' => '_visibility',
                'value' => array('catalog', 'visible'),
                'compare' => 'IN'
            )
        )
    );
    
    $products = new WP_Query($args);
    $tests[] = 'Direct Product Query Found: ' . $products->found_posts;
    
    // Test WooCommerce product query
    $wc_products = wc_get_products(array(
        'status' => 'publish',
        'limit' => -1
    ));
    $tests[] = 'WC Get Products Found: ' . count($wc_products);
    
    return implode('<br>', $tests);
}

// Add to admin notices
add_action('admin_notices', function() {
    if (current_user_can('manage_options')) {
        $test_info = shipa_wc_test();
        echo '<div class="notice notice-warning"><p><strong>WooCommerce Test:</strong><br>' . $test_info . '</p></div>';
    }
});

/**
 * Override WooCommerce product loop query
 */
function shipa_force_product_display($query) {
    // Only on frontend, main query, and WooCommerce pages
    if (!is_admin() && $query->is_main_query()) {
        if (is_shop() || is_product_category() || is_product_tag()) {
            // Force product post type
            $query->set('post_type', 'product');
            $query->set('post_status', 'publish');
            
            // Remove any problematic meta queries
            $query->set('meta_query', array());
            
            // For category pages
            if (is_product_category()) {
                $current_cat = get_queried_object();
                if ($current_cat && isset($current_cat->slug)) {
                    $query->set('tax_query', array(
                        array(
                            'taxonomy' => 'product_cat',
                            'field' => 'slug',
                            'terms' => $current_cat->slug
                        )
                    ));
                }
            }
            
            // Set reasonable posts per page
            $query->set('posts_per_page', 12);
        }
    }
}
add_action('pre_get_posts', 'shipa_force_product_display', 20);

/**
 * Fix product visibility for WooCommerce 10.0+
 */
function shipa_fix_product_visibility_meta() {
    $products = wc_get_products(array(
        'limit' => -1,
        'status' => 'publish'
    ));
    
    foreach ($products as $product) {
        $product_id = $product->get_id();
        
        // Update visibility meta for older WordPress queries
        update_post_meta($product_id, '_visibility', 'visible');
        update_post_meta($product_id, '_stock_status', 'instock');
        update_post_meta($product_id, '_manage_stock', 'no');
        
        // Ensure product is properly published
        wp_update_post(array(
            'ID' => $product_id,
            'post_status' => 'publish'
        ));
    }
    
    // Clear all caches
    wp_cache_flush();
    if (function_exists('wc_delete_product_transients')) {
        wc_delete_product_transients();
    }
}

// Manual trigger
add_action('init', function() {
    if (isset($_GET['fix_visibility']) && $_GET['fix_visibility'] == '1' && current_user_can('manage_options')) {
        shipa_fix_product_visibility_meta();
        wp_redirect(admin_url('?visibility_fixed=1'));
        exit;
    }
});

add_action('admin_notices', function() {
    if (isset($_GET['visibility_fixed']) && $_GET['visibility_fixed'] == '1') {
        echo '<div class="notice notice-success is-dismissible"><p>Product visibility meta has been fixed for WooCommerce 10.0+!</p></div>';
    }
});

/**
 * Ensure WooCommerce pages are properly detected
 */
function shipa_fix_wc_page_detection($query) {
    if (!is_admin() && $query->is_main_query()) {
        // Force WooCommerce to recognize shop pages
        if (is_page() && get_the_ID() == wc_get_page_id('shop')) {
            $query->set('post_type', 'product');
            $query->set('is_shop', true);
        }
        
        // Fix product category pages
        if (is_tax('product_cat')) {
            $query->set('post_type', 'product');
            $query->set('is_product_category', true);
        }
    }
}
add_action('pre_get_posts', 'shipa_fix_wc_page_detection', 5);

/**
 * Override the problematic product query completely
 */
function shipa_override_product_query($query) {
    if (!is_admin() && $query->is_main_query()) {
        if (is_shop() || is_product_category() || is_product_tag() || 
            (is_page() && get_the_ID() == wc_get_page_id('shop')) ||
            is_tax('product_cat')) {
            
            // Set basic query vars
            $query->set('post_type', 'product');
            $query->set('post_status', 'publish');
            $query->set('posts_per_page', 12);
            
            // Remove problematic meta queries
            $query->set('meta_query', array());
            
            // For category pages, set taxonomy query
            if (is_tax('product_cat') || is_product_category()) {
                $current_cat = get_queried_object();
                if ($current_cat && isset($current_cat->slug)) {
                    $query->set('tax_query', array(
                        array(
                            'taxonomy' => 'product_cat',
                            'field' => 'slug',
                            'terms' => $current_cat->slug,
                            'operator' => 'IN'
                        )
                    ));
                }
            }
        }
    }
}
add_action('pre_get_posts', 'shipa_override_product_query', 25);/**

 * Debug which template is being loaded
 */
function shipa_debug_template($template) {
    if (current_user_can('manage_options') && !is_admin()) {
        $template_name = basename($template);
        echo '<div style="background: red; color: white; padding: 5px; position: fixed; top: 0; left: 0; z-index: 9999;">Template: ' . $template_name . '</div>';
    }
    return $template;
}
add_filter('template_include', 'shipa_debug_template', 99);/*
*
 * Manual WooCommerce page setup and product display fix
 */
function shipa_manual_wc_setup() {
    // Ensure WooCommerce pages exist and are properly configured
    if (class_exists('WooCommerce')) {
        // Check if shop page exists
        $shop_page_id = wc_get_page_id('shop');
        if ($shop_page_id == -1) {
            // Create shop page
            $shop_page = wp_insert_post(array(
                'post_title' => 'Shop',
                'post_content' => '[woocommerce_shop]',
                'post_status' => 'publish',
                'post_type' => 'page',
                'post_name' => 'shop'
            ));
            update_option('woocommerce_shop_page_id', $shop_page);
        }
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
}

// Run setup
add_action('init', function() {
    if (isset($_GET['setup_wc']) && $_GET['setup_wc'] == '1' && current_user_can('manage_options')) {
        shipa_manual_wc_setup();
        wp_redirect(admin_url('?wc_setup_done=1'));
        exit;
    }
});

add_action('admin_notices', function() {
    if (isset($_GET['wc_setup_done']) && $_GET['wc_setup_done'] == '1') {
        echo '<div class="notice notice-success is-dismissible"><p>WooCommerce setup completed! Try visiting the shop page now.</p></div>';
    }
});/**

 * Display plugin update information
 */
function shipa_show_plugin_updates() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    // Get plugin updates
    $updates = get_site_transient('update_plugins');
    $plugins = get_plugins();
    
    $update_info = array();
    $update_info[] = '<strong>Plugin Update Status:</strong>';
    
    if (!empty($updates->response)) {
        $update_info[] = 'Plugins needing updates: ' . count($updates->response);
        foreach ($updates->response as $plugin_file => $plugin_data) {
            if (isset($plugins[$plugin_file])) {
                $plugin_name = $plugins[$plugin_file]['Name'];
                $current_version = $plugins[$plugin_file]['Version'];
                $new_version = $plugin_data->new_version;
                $update_info[] = "- {$plugin_name}: {$current_version} → {$new_version}";
            }
        }
    } else {
        $update_info[] = 'All plugins are up to date!';
    }
    
    // Check WooCommerce specifically
    if (class_exists('WooCommerce')) {
        $wc_version = WC()->version;
        $update_info[] = "Current WooCommerce version: {$wc_version}";
    }
    
    return implode('<br>', $update_info);
}

// Add to admin notices
add_action('admin_notices', function() {
    if (current_user_can('manage_options')) {
        $update_info = shipa_show_plugin_updates();
        echo '<div class="notice notice-warning"><p>' . $update_info . '</p></div>';
    }
});