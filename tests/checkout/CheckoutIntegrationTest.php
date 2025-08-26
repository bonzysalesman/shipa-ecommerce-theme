<?php
/**
 * Checkout Integration Test
 *
 * End-to-end tests for checkout functionality that can be run in WordPress context.
 *
 * @package GlaussChild\Tests\Checkout
 * @since 1.0.0
 */

/**
 * Checkout Integration Test Class
 * 
 * This test should be run in a WordPress environment with WooCommerce active.
 * Run via: wp eval-file tests/checkout/CheckoutIntegrationTest.php
 */
class CheckoutIntegrationTest {
    
    private $results = [];
    
    /**
     * Run all checkout tests
     */
    public function runAllTests() {
        echo "=== CHECKOUT OPTIMIZATION INTEGRATION TESTS ===\n\n";
        
        $this->testGuestCheckoutEnabled();
        $this->testCheckoutFieldsOptimized();
        $this->testScriptsEnqueued();
        $this->testStylesEnqueued();
        $this->testAjaxHandlersRegistered();
        $this->testCheckoutProcessFlow();
        $this->testCartFunctionality();
        $this->testPaymentMethods();
        $this->testOrderConfirmation();
        $this->testMobileResponsiveness();
        
        $this->displayResults();
    }
    
    /**
     * Test guest checkout is enabled
     */
    private function testGuestCheckoutEnabled() {
        echo "Testing guest checkout enablement...\n";
        
        $guest_checkout = get_option('woocommerce_enable_guest_checkout');
        $signup_login = get_option('woocommerce_enable_signup_and_login_from_checkout');
        
        $this->results['guest_checkout_enabled'] = ($guest_checkout === 'yes');
        $this->results['signup_not_required'] = ($signup_login !== 'yes');
        
        echo "✓ Guest checkout: " . ($this->results['guest_checkout_enabled'] ? 'ENABLED' : 'DISABLED') . "\n";
        echo "✓ Signup requirement: " . ($this->results['signup_not_required'] ? 'NOT REQUIRED' : 'REQUIRED') . "\n\n";
    }
    
    /**
     * Test checkout fields are optimized
     */
    private function testCheckoutFieldsOptimized() {
        echo "Testing checkout field optimization...\n";
        
        // Simulate checkout fields
        $fields = apply_filters('woocommerce_checkout_fields', [
            'billing' => [
                'billing_email' => ['type' => 'email', 'required' => true],
                'billing_phone' => ['type' => 'tel', 'required' => true],
                'billing_company' => ['type' => 'text', 'required' => true]
            ]
        ]);
        
        $has_enhanced_classes = false;
        $has_autocomplete = false;
        $company_optional = false;
        
        if (isset($fields['billing'])) {
            foreach ($fields['billing'] as $key => $field) {
                if (isset($field['class']) && in_array('enhanced-field', $field['class'])) {
                    $has_enhanced_classes = true;
                }
                if (isset($field['autocomplete'])) {
                    $has_autocomplete = true;
                }
            }
            
            if (isset($fields['billing']['billing_company']) && 
                !$fields['billing']['billing_company']['required']) {
                $company_optional = true;
            }
        }
        
        $this->results['fields_have_enhanced_classes'] = $has_enhanced_classes;
        $this->results['fields_have_autocomplete'] = $has_autocomplete;
        $this->results['company_field_optional'] = $company_optional;
        
        echo "✓ Enhanced field classes: " . ($has_enhanced_classes ? 'PRESENT' : 'MISSING') . "\n";
        echo "✓ Autocomplete attributes: " . ($has_autocomplete ? 'PRESENT' : 'MISSING') . "\n";
        echo "✓ Company field optional: " . ($company_optional ? 'YES' : 'NO') . "\n\n";
    }
    
    /**
     * Test JavaScript files are enqueued
     */
    private function testScriptsEnqueued() {
        echo "Testing JavaScript enqueuing...\n";
        
        // Simulate checkout page
        global $wp_query;
        $wp_query->is_checkout = true;
        
        do_action('wp_enqueue_scripts');
        
        global $wp_scripts;
        
        $validation_script = isset($wp_scripts->registered['checkout-validation']);
        $cart_script = isset($wp_scripts->registered['cart-optimization']);
        
        $this->results['validation_script_enqueued'] = $validation_script;
        $this->results['cart_script_enqueued'] = $cart_script;
        
        echo "✓ Checkout validation script: " . ($validation_script ? 'ENQUEUED' : 'NOT ENQUEUED') . "\n";
        echo "✓ Cart optimization script: " . ($cart_script ? 'ENQUEUED' : 'NOT ENQUEUED') . "\n\n";
    }
    
    /**
     * Test CSS files are enqueued
     */
    private function testStylesEnqueued() {
        echo "Testing CSS enqueuing...\n";
        
        global $wp_styles;
        
        $checkout_styles = isset($wp_styles->registered['checkout-optimization']);
        
        $this->results['checkout_styles_enqueued'] = $checkout_styles;
        
        echo "✓ Checkout optimization styles: " . ($checkout_styles ? 'ENQUEUED' : 'NOT ENQUEUED') . "\n\n";
    }
    
    /**
     * Test AJAX handlers are registered
     */
    private function testAjaxHandlersRegistered() {
        echo "Testing AJAX handler registration...\n";
        
        global $wp_filter;
        
        $update_handler = isset($wp_filter['wp_ajax_update_cart_item']);
        $remove_handler = isset($wp_filter['wp_ajax_remove_cart_item']);
        $update_nopriv = isset($wp_filter['wp_ajax_nopriv_update_cart_item']);
        $remove_nopriv = isset($wp_filter['wp_ajax_nopriv_remove_cart_item']);
        
        $this->results['ajax_update_handler'] = $update_handler;
        $this->results['ajax_remove_handler'] = $remove_handler;
        $this->results['ajax_nopriv_handlers'] = $update_nopriv && $remove_nopriv;
        
        echo "✓ Update cart AJAX handler: " . ($update_handler ? 'REGISTERED' : 'NOT REGISTERED') . "\n";
        echo "✓ Remove cart AJAX handler: " . ($remove_handler ? 'REGISTERED' : 'NOT REGISTERED') . "\n";
        echo "✓ No-privilege AJAX handlers: " . ($update_nopriv && $remove_nopriv ? 'REGISTERED' : 'NOT REGISTERED') . "\n\n";
    }
    
    /**
     * Test checkout process flow
     */
    private function testCheckoutProcessFlow() {
        echo "Testing checkout process flow...\n";
        
        // Test checkout page exists
        $checkout_page_id = wc_get_page_id('checkout');
        $checkout_page_exists = ($checkout_page_id > 0);
        
        // Test cart page exists
        $cart_page_id = wc_get_page_id('cart');
        $cart_page_exists = ($cart_page_id > 0);
        
        // Test payment gateways available
        $available_gateways = WC()->payment_gateways->get_available_payment_gateways();
        $payment_methods_available = !empty($available_gateways);
        
        $this->results['checkout_page_exists'] = $checkout_page_exists;
        $this->results['cart_page_exists'] = $cart_page_exists;
        $this->results['payment_methods_available'] = $payment_methods_available;
        
        echo "✓ Checkout page: " . ($checkout_page_exists ? 'EXISTS' : 'MISSING') . "\n";
        echo "✓ Cart page: " . ($cart_page_exists ? 'EXISTS' : 'MISSING') . "\n";
        echo "✓ Payment methods: " . ($payment_methods_available ? 'AVAILABLE' : 'NONE AVAILABLE') . "\n\n";
    }
    
    /**
     * Test cart functionality
     */
    private function testCartFunctionality() {
        echo "Testing cart functionality...\n";
        
        // Test cart initialization
        $cart_initialized = (WC()->cart !== null);
        
        // Test cart methods exist
        $cart_methods_exist = (
            method_exists(WC()->cart, 'add_to_cart') &&
            method_exists(WC()->cart, 'set_quantity') &&
            method_exists(WC()->cart, 'remove_cart_item') &&
            method_exists(WC()->cart, 'calculate_totals')
        );
        
        $this->results['cart_initialized'] = $cart_initialized;
        $this->results['cart_methods_exist'] = $cart_methods_exist;
        
        echo "✓ Cart initialized: " . ($cart_initialized ? 'YES' : 'NO') . "\n";
        echo "✓ Cart methods available: " . ($cart_methods_exist ? 'YES' : 'NO') . "\n\n";
    }
    
    /**
     * Test payment methods
     */
    private function testPaymentMethods() {
        echo "Testing payment methods...\n";
        
        $payment_gateways = WC()->payment_gateways->payment_gateways();
        $gateway_count = count($payment_gateways);
        
        $enabled_gateways = array_filter($payment_gateways, function($gateway) {
            return $gateway->enabled === 'yes';
        });
        $enabled_count = count($enabled_gateways);
        
        $this->results['total_payment_gateways'] = $gateway_count;
        $this->results['enabled_payment_gateways'] = $enabled_count;
        
        echo "✓ Total payment gateways: {$gateway_count}\n";
        echo "✓ Enabled payment gateways: {$enabled_count}\n\n";
    }
    
    /**
     * Test order confirmation
     */
    private function testOrderConfirmation() {
        echo "Testing order confirmation...\n";
        
        // Test thank you page exists
        $thankyou_hooks = isset($GLOBALS['wp_filter']['woocommerce_thankyou']);
        
        // Test order confirmation enhancements are hooked
        $enhancement_hooked = false;
        if ($thankyou_hooks) {
            foreach ($GLOBALS['wp_filter']['woocommerce_thankyou']->callbacks as $priority => $callbacks) {
                foreach ($callbacks as $callback) {
                    if (is_array($callback['function']) && 
                        isset($callback['function'][1]) && 
                        $callback['function'][1] === 'enhanceOrderConfirmation') {
                        $enhancement_hooked = true;
                        break 2;
                    }
                }
            }
        }
        
        $this->results['thankyou_hooks_exist'] = $thankyou_hooks;
        $this->results['order_enhancements_hooked'] = $enhancement_hooked;
        
        echo "✓ Thank you page hooks: " . ($thankyou_hooks ? 'EXIST' : 'MISSING') . "\n";
        echo "✓ Order enhancements hooked: " . ($enhancement_hooked ? 'YES' : 'NO') . "\n\n";
    }
    
    /**
     * Test mobile responsiveness
     */
    private function testMobileResponsiveness() {
        echo "Testing mobile responsiveness...\n";
        
        // Check if responsive CSS classes are available
        $css_file = get_stylesheet_directory() . '/assets/css/checkout-optimization.css';
        $css_exists = file_exists($css_file);
        
        $has_mobile_styles = false;
        if ($css_exists) {
            $css_content = file_get_contents($css_file);
            $has_mobile_styles = (strpos($css_content, '@media (max-width: 768px)') !== false);
        }
        
        $this->results['checkout_css_exists'] = $css_exists;
        $this->results['has_mobile_styles'] = $has_mobile_styles;
        
        echo "✓ Checkout CSS file: " . ($css_exists ? 'EXISTS' : 'MISSING') . "\n";
        echo "✓ Mobile responsive styles: " . ($has_mobile_styles ? 'PRESENT' : 'MISSING') . "\n\n";
    }
    
    /**
     * Display test results summary
     */
    private function displayResults() {
        echo "=== TEST RESULTS SUMMARY ===\n\n";
        
        $passed = 0;
        $total = count($this->results);
        
        foreach ($this->results as $test => $result) {
            $status = $result ? '✅ PASS' : '❌ FAIL';
            echo "{$status}: {$test}\n";
            if ($result) $passed++;
        }
        
        $percentage = round(($passed / $total) * 100, 1);
        
        echo "\n=== SUMMARY ===\n";
        echo "Tests Passed: {$passed}/{$total} ({$percentage}%)\n";
        
        if ($percentage >= 90) {
            echo "🎉 EXCELLENT! Checkout optimization is working great!\n";
        } elseif ($percentage >= 75) {
            echo "✅ GOOD! Most checkout features are working properly.\n";
        } elseif ($percentage >= 50) {
            echo "⚠️  NEEDS WORK! Some checkout features need attention.\n";
        } else {
            echo "❌ CRITICAL! Major checkout issues need to be resolved.\n";
        }
        
        echo "\n=== NEXT STEPS ===\n";
        if ($percentage < 100) {
            echo "1. Review failed tests above\n";
            echo "2. Check WordPress/WooCommerce configuration\n";
            echo "3. Verify all files are properly uploaded\n";
            echo "4. Test checkout process manually\n";
        } else {
            echo "1. Test checkout process with real products\n";
            echo "2. Test payment processing in sandbox mode\n";
            echo "3. Verify email notifications work\n";
            echo "4. Test on mobile devices\n";
        }
    }
}

// Run tests if called directly
if (defined('WP_CLI') || (defined('ABSPATH') && function_exists('wp_loaded'))) {
    $test = new CheckoutIntegrationTest();
    $test->runAllTests();
} else {
    echo "This test must be run in WordPress context.\n";
    echo "Use: wp eval-file tests/checkout/CheckoutIntegrationTest.php\n";
}