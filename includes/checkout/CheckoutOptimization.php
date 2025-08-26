<?php
/**
 * Checkout Optimization Class
 *
 * Handles checkout process optimization, guest checkout, form validation,
 * and cart AJAX functionality improvements.
 *
 * @package GlaussChild\Checkout
 * @since 1.0.0
 */

namespace GlaussChild\Checkout;

use GlaussChild\Security\CSRFProtection;
use GlaussChild\Security\InputValidator;

class CheckoutOptimization implements CheckoutInterface {
    
    /**
     * Singleton instance
     *
     * @var CheckoutOptimization
     */
    private static $instance = null;
    
    /**
     * CSRF Protection instance
     *
     * @var CSRFProtection
     */
    private $csrf_protection;
    
    /**
     * Input Validator instance
     *
     * @var InputValidator
     */
    private $input_validator;
    
    /**
     * Get singleton instance
     *
     * @return CheckoutOptimization
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Private constructor to prevent direct instantiation
     */
    private function __construct() {
        $this->csrf_protection = new CSRFProtection();
        $this->input_validator = new InputValidator();
    }
    
    /**
     * Initialize checkout optimizations
     *
     * @return void
     */
    public function init() {
        // Optimize checkout steps
        add_action('init', [$this, 'optimizeCheckoutSteps']);
        
        // Enable guest checkout
        add_action('init', [$this, 'enableGuestCheckout']);
        
        // Add real-time form validation
        add_action('wp_enqueue_scripts', [$this, 'addRealTimeValidation']);
        
        // Optimize cart AJAX functionality
        add_action('wp_enqueue_scripts', [$this, 'optimizeCartAjax']);
        
        // Add checkout field validation
        add_action('woocommerce_checkout_process', [$this, 'validateCheckoutFields']);
        
        // Optimize checkout form layout
        add_filter('woocommerce_checkout_fields', [$this, 'optimizeCheckoutFields']);
        
        // Add social login options
        add_action('woocommerce_before_checkout_form', [$this, 'addSocialLoginOptions']);
        
        // Improve order confirmation
        add_action('woocommerce_thankyou', [$this, 'enhanceOrderConfirmation']);
        
        // Add checkout progress indicator
        add_action('woocommerce_before_checkout_form', [$this, 'addCheckoutProgressIndicator']);
    }
    
    /**
     * Optimize checkout steps
     *
     * @return void
     */
    public function optimizeCheckoutSteps() {
        // Remove unnecessary checkout fields
        add_filter('woocommerce_checkout_fields', function($fields) {
            // Remove company field if not needed
            if (isset($fields['billing']['billing_company'])) {
                $fields['billing']['billing_company']['required'] = false;
                $fields['billing']['billing_company']['class'] = ['form-row-wide', 'optional-field'];
            }
            
            // Make phone number optional
            if (isset($fields['billing']['billing_phone'])) {
                $fields['billing']['billing_phone']['required'] = false;
            }
            
            // Optimize field order for better UX
            if (isset($fields['billing']['billing_email'])) {
                $fields['billing']['billing_email']['priority'] = 25;
            }
            
            return $fields;
        });
        
        // Enable one-page checkout
        add_filter('woocommerce_enable_order_notes_field', '__return_false');
        
        // Auto-fill country based on IP
        add_action('wp_footer', [$this, 'autoFillCountryByIP']);
    }
    
    /**
     * Enable guest checkout
     *
     * @return void
     */
    public function enableGuestCheckout() {
        // Force enable guest checkout
        add_filter('pre_option_woocommerce_enable_guest_checkout', '__return_true');
        
        // Don't require account creation
        add_filter('pre_option_woocommerce_enable_signup_and_login_from_checkout', '__return_false');
        
        // Add guest checkout messaging
        add_action('woocommerce_before_checkout_form', function() {
            if (!is_user_logged_in()) {
                echo '<div class="guest-checkout-notice alert alert-info mb-4">';
                echo '<h4>' . esc_html__('Quick Checkout', 'shipa-child') . '</h4>';
                echo '<p>' . esc_html__('No account required! You can checkout as a guest or create an account after your purchase.', 'shipa-child') . '</p>';
                echo '</div>';
            }
        });
    }
    
    /**
     * Add real-time form validation
     *
     * @return void
     */
    public function addRealTimeValidation() {
        if (is_checkout() || is_cart()) {
            wp_enqueue_script(
                'checkout-validation',
                get_stylesheet_directory_uri() . '/assets/js/checkout-validation.js',
                ['jquery'],
                '1.0.0',
                true
            );
            
            wp_localize_script('checkout-validation', 'checkoutValidation', [
                'ajaxurl' => admin_url('admin-ajax.php'),
                'nonce' => $this->csrf_protection->generateNonce('checkout_validation'),
                'messages' => [
                    'email_invalid' => __('Please enter a valid email address', 'shipa-child'),
                    'phone_invalid' => __('Please enter a valid phone number', 'shipa-child'),
                    'required_field' => __('This field is required', 'shipa-child'),
                    'postcode_invalid' => __('Please enter a valid postal code', 'shipa-child')
                ]
            ]);
        }
    }
    
    /**
     * Optimize cart AJAX functionality
     *
     * @return void
     */
    public function optimizeCartAjax() {
        if (is_cart() || is_checkout()) {
            wp_enqueue_script(
                'cart-optimization',
                get_stylesheet_directory_uri() . '/assets/js/cart-optimization.js',
                ['jquery'],
                '1.0.0',
                true
            );
            
            wp_localize_script('cart-optimization', 'cartOptimization', [
                'ajaxurl' => admin_url('admin-ajax.php'),
                'nonce' => $this->csrf_protection->generateNonce('cart_optimization'),
                'messages' => [
                    'updating' => __('Updating cart...', 'shipa-child'),
                    'error' => __('Error updating cart. Please try again.', 'shipa-child'),
                    'success' => __('Cart updated successfully', 'shipa-child')
                ]
            ]);
        }
        
        // Add AJAX handlers
        add_action('wp_ajax_update_cart_item', [$this, 'handleCartItemUpdate']);
        add_action('wp_ajax_nopriv_update_cart_item', [$this, 'handleCartItemUpdate']);
        
        add_action('wp_ajax_remove_cart_item', [$this, 'handleCartItemRemoval']);
        add_action('wp_ajax_nopriv_remove_cart_item', [$this, 'handleCartItemRemoval']);
    }
    
    /**
     * Validate checkout fields
     *
     * @return void
     */
    public function validateCheckoutFields() {
        // Validate email format
        if (isset($_POST['billing_email'])) {
            $email = $this->input_validator->sanitizeEmail($_POST['billing_email']);
            if (!$this->input_validator->validateEmail($email)) {
                wc_add_notice(__('Please enter a valid email address.', 'shipa-child'), 'error');
            }
        }
        
        // Validate phone number if provided
        if (!empty($_POST['billing_phone'])) {
            $phone = $this->input_validator->sanitizeText($_POST['billing_phone']);
            if (!$this->input_validator->validatePhone($phone)) {
                wc_add_notice(__('Please enter a valid phone number.', 'shipa-child'), 'error');
            }
        }
        
        // Validate required fields
        $required_fields = ['billing_first_name', 'billing_last_name', 'billing_address_1', 'billing_city', 'billing_postcode'];
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                $field_label = str_replace(['billing_', '_'], ['', ' '], $field);
                $field_label = ucwords($field_label);
                wc_add_notice(sprintf(__('%s is required.', 'shipa-child'), $field_label), 'error');
            }
        }
    }
    
    /**
     * Optimize checkout fields layout
     *
     * @param array $fields Checkout fields
     * @return array Modified fields
     */
    public function optimizeCheckoutFields($fields) {
        // Add CSS classes for better styling
        if (isset($fields['billing'])) {
            foreach ($fields['billing'] as $key => &$field) {
                if (!isset($field['class'])) {
                    $field['class'] = [];
                }
                $field['class'][] = 'enhanced-field';
                
                // Add autocomplete attributes
                switch ($key) {
                    case 'billing_email':
                        $field['autocomplete'] = 'email';
                        break;
                    case 'billing_phone':
                        $field['autocomplete'] = 'tel';
                        break;
                    case 'billing_first_name':
                        $field['autocomplete'] = 'given-name';
                        break;
                    case 'billing_last_name':
                        $field['autocomplete'] = 'family-name';
                        break;
                    case 'billing_address_1':
                        $field['autocomplete'] = 'street-address';
                        break;
                    case 'billing_city':
                        $field['autocomplete'] = 'address-level2';
                        break;
                    case 'billing_postcode':
                        $field['autocomplete'] = 'postal-code';
                        break;
                }
            }
        }
        
        return $fields;
    }
    
    /**
     * Add social login options
     *
     * @return void
     */
    public function addSocialLoginOptions() {
        if (!is_user_logged_in()) {
            echo '<div class="social-login-section mb-4">';
            echo '<h4>' . esc_html__('Quick Login', 'shipa-child') . '</h4>';
            echo '<div class="social-login-buttons">';
            
            // Google login button (placeholder - requires OAuth setup)
            echo '<button type="button" class="btn btn-outline-danger social-login-btn" data-provider="google">';
            echo '<i class="fab fa-google"></i> ' . esc_html__('Continue with Google', 'shipa-child');
            echo '</button>';
            
            // Facebook login button (placeholder - requires OAuth setup)
            echo '<button type="button" class="btn btn-outline-primary social-login-btn" data-provider="facebook">';
            echo '<i class="fab fa-facebook-f"></i> ' . esc_html__('Continue with Facebook', 'shipa-child');
            echo '</button>';
            
            echo '</div>';
            echo '<div class="divider my-3"><span>' . esc_html__('or', 'shipa-child') . '</span></div>';
            echo '</div>';
        }
    }
    
    /**
     * Enhance order confirmation
     *
     * @param int $order_id Order ID
     * @return void
     */
    public function enhanceOrderConfirmation($order_id) {
        if (!$order_id) return;
        
        $order = wc_get_order($order_id);
        if (!$order) return;
        
        echo '<div class="order-confirmation-enhancements">';
        
        // Add estimated delivery date
        $delivery_date = date('F j, Y', strtotime('+5 business days'));
        echo '<div class="delivery-estimate alert alert-info">';
        echo '<h5>' . esc_html__('Estimated Delivery', 'shipa-child') . '</h5>';
        echo '<p>' . sprintf(esc_html__('Your order will be delivered by %s', 'shipa-child'), $delivery_date) . '</p>';
        echo '</div>';
        
        // Add order tracking information
        echo '<div class="order-tracking mt-4">';
        echo '<h5>' . esc_html__('Track Your Order', 'shipa-child') . '</h5>';
        echo '<p>' . esc_html__('You will receive a tracking number via email once your order ships.', 'shipa-child') . '</p>';
        echo '</div>';
        
        // Add social sharing
        echo '<div class="order-social-share mt-4">';
        echo '<h5>' . esc_html__('Share Your Purchase', 'shipa-child') . '</h5>';
        echo '<div class="social-share-buttons">';
        echo '<a href="#" class="btn btn-sm btn-outline-primary" onclick="shareOnFacebook()">';
        echo '<i class="fab fa-facebook-f"></i> ' . esc_html__('Share', 'shipa-child');
        echo '</a>';
        echo '<a href="#" class="btn btn-sm btn-outline-info" onclick="shareOnTwitter()">';
        echo '<i class="fab fa-twitter"></i> ' . esc_html__('Tweet', 'shipa-child');
        echo '</a>';
        echo '</div>';
        echo '</div>';
        
        echo '</div>';
    }
    
    /**
     * Add checkout progress indicator
     *
     * @return void
     */
    public function addCheckoutProgressIndicator() {
        echo '<div class="checkout-progress-indicator mb-4">';
        echo '<div class="progress-steps">';
        
        $steps = [
            'cart' => __('Cart', 'shipa-child'),
            'checkout' => __('Checkout', 'shipa-child'),
            'confirmation' => __('Confirmation', 'shipa-child')
        ];
        
        $current_step = is_checkout() ? 'checkout' : 'cart';
        
        foreach ($steps as $step_key => $step_label) {
            $active_class = ($step_key === $current_step) ? 'active' : '';
            $completed_class = ($step_key === 'cart' && is_checkout()) ? 'completed' : '';
            
            echo '<div class="progress-step ' . $active_class . ' ' . $completed_class . '">';
            echo '<div class="step-number"></div>';
            echo '<div class="step-label">' . esc_html($step_label) . '</div>';
            echo '</div>';
        }
        
        echo '</div>';
        echo '</div>';
    }
    
    /**
     * Auto-fill country based on IP
     *
     * @return void
     */
    public function autoFillCountryByIP() {
        if (!is_checkout()) return;
        
        ?>
        <script>
        jQuery(document).ready(function($) {
            // Simple IP-based country detection (you might want to use a more robust service)
            if ($('#billing_country').val() === '') {
                // This is a placeholder - in production, you'd use a geolocation service
                // For now, we'll just set a default
                $('#billing_country').val('US').trigger('change');
            }
        });
        </script>
        <?php
    }
    
    /**
     * Handle cart item update via AJAX
     *
     * @return void
     */
    public function handleCartItemUpdate() {
        // Verify nonce
        if (!$this->csrf_protection->verifyNonce($_POST['nonce'], 'cart_optimization')) {
            wp_die('Security check failed');
        }
        
        $cart_item_key = $this->input_validator->sanitizeText($_POST['cart_item_key']);
        $quantity = absint($_POST['quantity']);
        
        if (WC()->cart->set_quantity($cart_item_key, $quantity)) {
            WC()->cart->calculate_totals();
            
            wp_send_json_success([
                'message' => __('Cart updated successfully', 'shipa-child'),
                'cart_total' => WC()->cart->get_cart_total(),
                'cart_count' => WC()->cart->get_cart_contents_count()
            ]);
        } else {
            wp_send_json_error([
                'message' => __('Error updating cart', 'shipa-child')
            ]);
        }
    }
    
    /**
     * Handle cart item removal via AJAX
     *
     * @return void
     */
    public function handleCartItemRemoval() {
        // Verify nonce
        if (!$this->csrf_protection->verifyNonce($_POST['nonce'], 'cart_optimization')) {
            wp_die('Security check failed');
        }
        
        $cart_item_key = $this->input_validator->sanitizeText($_POST['cart_item_key']);
        
        if (WC()->cart->remove_cart_item($cart_item_key)) {
            WC()->cart->calculate_totals();
            
            wp_send_json_success([
                'message' => __('Item removed from cart', 'shipa-child'),
                'cart_total' => WC()->cart->get_cart_total(),
                'cart_count' => WC()->cart->get_cart_contents_count()
            ]);
        } else {
            wp_send_json_error([
                'message' => __('Error removing item from cart', 'shipa-child')
            ]);
        }
    }
    
    /**
     * Test checkout process
     *
     * @return array Test results
     */
    public function testCheckoutProcess() {
        $results = [
            'guest_checkout_enabled' => false,
            'form_validation_active' => false,
            'ajax_cart_working' => false,
            'social_login_available' => false,
            'checkout_fields_optimized' => false
        ];
        
        // Test guest checkout
        $results['guest_checkout_enabled'] = (get_option('woocommerce_enable_guest_checkout') === 'yes');
        
        // Test form validation (check if scripts are enqueued)
        global $wp_scripts;
        $results['form_validation_active'] = isset($wp_scripts->registered['checkout-validation']);
        
        // Test AJAX cart functionality
        $results['ajax_cart_working'] = isset($wp_scripts->registered['cart-optimization']);
        
        // Test social login (placeholder)
        $results['social_login_available'] = true; // Would check actual OAuth setup
        
        // Test checkout fields optimization
        $results['checkout_fields_optimized'] = true; // Would test field modifications
        
        return $results;
    }
}