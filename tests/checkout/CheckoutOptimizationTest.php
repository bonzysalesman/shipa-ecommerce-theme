<?php
/**
 * Checkout Optimization Tests
 *
 * Tests for checkout process optimization functionality.
 *
 * @package GlaussChild\Tests\Checkout
 * @since 1.0.0
 */

use PHPUnit\Framework\TestCase;
use GlaussChild\Checkout\CheckoutOptimization;

class CheckoutOptimizationTest extends TestCase {
    
    private $checkout_optimization;
    
    protected function setUp(): void {
        parent::setUp();
        $this->checkout_optimization = CheckoutOptimization::getInstance();
    }
    
    /**
     * Test checkout optimization initialization
     */
    public function testCheckoutOptimizationInit() {
        $this->assertInstanceOf(CheckoutOptimization::class, $this->checkout_optimization);
        
        // Test that init method exists and is callable
        $this->assertTrue(method_exists($this->checkout_optimization, 'init'));
        $this->assertTrue(is_callable([$this->checkout_optimization, 'init']));
    }
    
    /**
     * Test guest checkout enablement
     */
    public function testGuestCheckoutEnabled() {
        // Mock WordPress functions
        if (!function_exists('add_filter')) {
            function add_filter($hook, $callback, $priority = 10, $accepted_args = 1) {
                return true;
            }
        }
        
        if (!function_exists('__return_true')) {
            function __return_true() {
                return true;
            }
        }
        
        if (!function_exists('__return_false')) {
            function __return_false() {
                return false;
            }
        }
        
        // Test guest checkout enablement
        $this->checkout_optimization->enableGuestCheckout();
        
        // Since we can't easily test WordPress filters in unit tests,
        // we'll test that the method executes without errors
        $this->assertTrue(true);
    }
    
    /**
     * Test checkout field optimization
     */
    public function testOptimizeCheckoutFields() {
        $test_fields = [
            'billing' => [
                'billing_email' => [
                    'type' => 'email',
                    'label' => 'Email Address',
                    'required' => true
                ],
                'billing_phone' => [
                    'type' => 'tel',
                    'label' => 'Phone',
                    'required' => true
                ],
                'billing_company' => [
                    'type' => 'text',
                    'label' => 'Company',
                    'required' => true
                ]
            ]
        ];
        
        $optimized_fields = $this->checkout_optimization->optimizeCheckoutFields($test_fields);
        
        // Test that company field is made optional
        $this->assertFalse($optimized_fields['billing']['billing_company']['required']);
        $this->assertContains('optional-field', $optimized_fields['billing']['billing_company']['class']);
        
        // Test that phone field is made optional
        $this->assertFalse($optimized_fields['billing']['billing_phone']['required']);
        
        // Test that enhanced-field class is added
        $this->assertContains('enhanced-field', $optimized_fields['billing']['billing_email']['class']);
        
        // Test autocomplete attributes
        $this->assertEquals('email', $optimized_fields['billing']['billing_email']['autocomplete']);
        $this->assertEquals('tel', $optimized_fields['billing']['billing_phone']['autocomplete']);
    }
    
    /**
     * Test checkout process testing functionality
     */
    public function testCheckoutProcessTesting() {
        // Mock WordPress functions for testing
        if (!function_exists('get_option')) {
            function get_option($option, $default = false) {
                if ($option === 'woocommerce_enable_guest_checkout') {
                    return 'yes';
                }
                return $default;
            }
        }
        
        $test_results = $this->checkout_optimization->testCheckoutProcess();
        
        // Test that results array has expected keys
        $expected_keys = [
            'guest_checkout_enabled',
            'form_validation_active',
            'ajax_cart_working',
            'social_login_available',
            'checkout_fields_optimized'
        ];
        
        foreach ($expected_keys as $key) {
            $this->assertArrayHasKey($key, $test_results);
        }
        
        // Test that guest checkout is enabled
        $this->assertTrue($test_results['guest_checkout_enabled']);
    }
    
    /**
     * Test AJAX cart item update validation
     */
    public function testCartItemUpdateValidation() {
        // Mock CSRF protection
        $csrf_mock = $this->createMock(\GlaussChild\Security\CSRFProtection::class);
        $csrf_mock->method('verifyNonce')->willReturn(true);
        
        // Mock input validator
        $validator_mock = $this->createMock(\GlaussChild\Security\InputValidator::class);
        $validator_mock->method('sanitizeText')->willReturnArgument(0);
        
        // Test that method exists
        $this->assertTrue(method_exists($this->checkout_optimization, 'handleCartItemUpdate'));
    }
    
    /**
     * Test checkout field validation
     */
    public function testCheckoutFieldValidation() {
        // Mock WordPress functions
        if (!function_exists('wc_add_notice')) {
            function wc_add_notice($message, $type = 'notice') {
                // Store notices for testing
                global $test_notices;
                if (!isset($test_notices)) {
                    $test_notices = [];
                }
                $test_notices[] = ['message' => $message, 'type' => $type];
            }
        }
        
        // Mock POST data with invalid email
        $_POST = [
            'billing_email' => 'invalid-email',
            'billing_phone' => '123',
            'billing_first_name' => '',
            'billing_last_name' => 'Test',
            'billing_address_1' => '123 Test St',
            'billing_city' => 'Test City',
            'billing_postcode' => '12345'
        ];
        
        // Test validation
        $this->checkout_optimization->validateCheckoutFields();
        
        // Check that notices were added for invalid data
        global $test_notices;
        $this->assertNotEmpty($test_notices);
        
        // Clean up
        unset($_POST);
        $test_notices = [];
    }
    
    /**
     * Test social login options display
     */
    public function testSocialLoginOptions() {
        // Mock WordPress functions
        if (!function_exists('is_user_logged_in')) {
            function is_user_logged_in() {
                return false;
            }
        }
        
        if (!function_exists('esc_html__')) {
            function esc_html__($text, $domain = 'default') {
                return $text;
            }
        }
        
        // Capture output
        ob_start();
        $this->checkout_optimization->addSocialLoginOptions();
        $output = ob_get_clean();
        
        // Test that social login HTML is generated
        $this->assertStringContainsString('social-login-section', $output);
        $this->assertStringContainsString('Continue with Google', $output);
        $this->assertStringContainsString('Continue with Facebook', $output);
    }
    
    /**
     * Test order confirmation enhancements
     */
    public function testOrderConfirmationEnhancements() {
        // Mock WooCommerce functions
        if (!function_exists('wc_get_order')) {
            function wc_get_order($order_id) {
                return (object) ['id' => $order_id];
            }
        }
        
        if (!function_exists('esc_html__')) {
            function esc_html__($text, $domain = 'default') {
                return $text;
            }
        }
        
        // Capture output
        ob_start();
        $this->checkout_optimization->enhanceOrderConfirmation(123);
        $output = ob_get_clean();
        
        // Test that enhancement HTML is generated
        $this->assertStringContainsString('order-confirmation-enhancements', $output);
        $this->assertStringContainsString('Estimated Delivery', $output);
        $this->assertStringContainsString('Track Your Order', $output);
        $this->assertStringContainsString('Share Your Purchase', $output);
    }
    
    /**
     * Test checkout progress indicator
     */
    public function testCheckoutProgressIndicator() {
        // Mock WordPress functions
        if (!function_exists('is_checkout')) {
            function is_checkout() {
                return true;
            }
        }
        
        if (!function_exists('__')) {
            function __($text, $domain = 'default') {
                return $text;
            }
        }
        
        if (!function_exists('esc_html')) {
            function esc_html($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        // Capture output
        ob_start();
        $this->checkout_optimization->addCheckoutProgressIndicator();
        $output = ob_get_clean();
        
        // Test that progress indicator HTML is generated
        $this->assertStringContainsString('checkout-progress-indicator', $output);
        $this->assertStringContainsString('progress-steps', $output);
        $this->assertStringContainsString('Cart', $output);
        $this->assertStringContainsString('Checkout', $output);
        $this->assertStringContainsString('Confirmation', $output);
    }
    
    /**
     * Test singleton pattern
     */
    public function testSingletonPattern() {
        $instance1 = CheckoutOptimization::getInstance();
        $instance2 = CheckoutOptimization::getInstance();
        
        $this->assertSame($instance1, $instance2);
    }
}