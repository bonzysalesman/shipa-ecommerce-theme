<?php
/**
 * Enhanced Security Tests
 * 
 * Tests for enhanced AJAX and form security
 * 
 * @package GlaussChild\Tests\Security
 * @since 1.0.0
 */

use PHPUnit\Framework\TestCase;
use GlaussChild\Security\SecurityManager;

class EnhancedSecurityTest extends TestCase {
    
    /**
     * Security manager instance
     * 
     * @var SecurityManager
     */
    private $security_manager;
    
    /**
     * Set up test environment
     */
    protected function setUp(): void {
        parent::setUp();
        
        // Mock WordPress functions
        $this->mockWordPressFunctions();
        
        $this->security_manager = SecurityManager::getInstance();
    }
    
    /**
     * Mock WordPress functions for testing
     */
    private function mockWordPressFunctions() {
        // Mock all necessary WordPress functions
        if (!function_exists('add_action')) {
            function add_action($tag, $function_to_add, $priority = 10, $accepted_args = 1) {
                return true;
            }
        }
        
        if (!function_exists('add_filter')) {
            function add_filter($tag, $function_to_add, $priority = 10, $accepted_args = 1) {
                return true;
            }
        }
        
        if (!function_exists('apply_filters')) {
            function apply_filters($tag, $value) {
                return $value;
            }
        }
        
        if (!function_exists('wp_create_nonce')) {
            function wp_create_nonce($action) {
                return 'mock_nonce_' . md5($action);
            }
        }
        
        if (!function_exists('wp_verify_nonce')) {
            function wp_verify_nonce($nonce, $action) {
                $expected = 'mock_nonce_' . md5($action);
                return $nonce === $expected ? 1 : false;
            }
        }
        
        if (!function_exists('get_current_user_id')) {
            function get_current_user_id() {
                return 1;
            }
        }
        
        if (!function_exists('wp_get_current_user')) {
            function wp_get_current_user() {
                return (object) array('ID' => 1);
            }
        }
        
        if (!function_exists('user_can')) {
            function user_can($user, $capability) {
                return true; // Mock all permissions as granted
            }
        }
        
        if (!function_exists('get_transient')) {
            function get_transient($transient) {
                return false; // Mock no existing transients
            }
        }
        
        if (!function_exists('set_transient')) {
            function set_transient($transient, $value, $expiration) {
                return true;
            }
        }
        
        if (!function_exists('is_ssl')) {
            function is_ssl() {
                return true;
            }
        }
        
        if (!function_exists('headers_sent')) {
            function headers_sent() {
                return false;
            }
        }
        
        if (!function_exists('sanitize_text_field')) {
            function sanitize_text_field($str) {
                return trim(strip_tags($str));
            }
        }
        
        if (!function_exists('sanitize_email')) {
            function sanitize_email($email) {
                return filter_var($email, FILTER_SANITIZE_EMAIL);
            }
        }
        
        if (!function_exists('sanitize_key')) {
            function sanitize_key($key) {
                return preg_replace('/[^a-z0-9_-]/', '', strtolower($key));
            }
        }
        
        if (!function_exists('absint')) {
            function absint($maybeint) {
                return abs(intval($maybeint));
            }
        }
        
        if (!function_exists('wp_kses_post')) {
            function wp_kses_post($data) {
                return strip_tags($data, '<p><br><strong><em><ul><ol><li><a><h1><h2><h3><h4><h5><h6>');
            }
        }
        
        if (!function_exists('sanitize_file_name')) {
            function sanitize_file_name($filename) {
                return preg_replace('/[^a-zA-Z0-9._-]/', '', $filename);
            }
        }
        
        if (!function_exists('sanitize_title')) {
            function sanitize_title($title) {
                return preg_replace('/[^a-z0-9-]/', '', strtolower(str_replace(' ', '-', $title)));
            }
        }
        
        if (!function_exists('sanitize_textarea_field')) {
            function sanitize_textarea_field($str) {
                return trim(strip_tags($str));
            }
        }
        
        // Mock $_SERVER if not set
        if (!isset($_SERVER['REMOTE_ADDR'])) {
            $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        }
    }
    
    /**
     * Test AJAX data validation
     */
    public function testAjaxDataValidation() {
        // Mock valid AJAX data
        $_POST = array(
            'product_id' => '123',
            'tab' => 'description',
            'security' => 'test_nonce'
        );
        
        $result = $this->security_manager->validateInput($_POST, 'ajax_data');
        
        $this->assertIsArray($result);
        $this->assertEquals(123, $result['product_id']);
        $this->assertEquals('description', $result['tab']);
        
        // Clean up
        $_POST = array();
    }
    
    /**
     * Test file upload validation
     */
    public function testFileUploadValidation() {
        // Mock file upload array
        $file = array(
            'name' => 'test.pdf',
            'type' => 'application/pdf',
            'tmp_name' => '/tmp/phptest',
            'size' => 1024,
            'error' => 0
        );
        
        // Mock file functions
        if (!function_exists('is_uploaded_file')) {
            function is_uploaded_file($filename) {
                return true;
            }
        }
        
        if (!function_exists('finfo_open')) {
            function finfo_open($options) {
                return true;
            }
            
            function finfo_file($finfo, $filename) {
                return 'application/pdf';
            }
            
            function finfo_close($finfo) {
                return true;
            }
        }
        
        $result = $this->security_manager->validateInput($file, 'file_upload');
        
        // Should return false in test environment due to missing actual file
        $this->assertFalse($result);
    }
    
    /**
     * Test rate limiting functionality
     */
    public function testRateLimiting() {
        // Test that rate limiting check returns true initially
        $reflection = new ReflectionClass($this->security_manager);
        $method = $reflection->getMethod('checkRateLimit');
        $method->setAccessible(true);
        
        $result = $method->invoke($this->security_manager);
        $this->assertTrue($result);
    }
    
    /**
     * Test IP address retrieval
     */
    public function testGetRealIpAddress() {
        $ip = $this->security_manager->getRealIpAddress();
        $this->assertIsString($ip);
        $this->assertNotEmpty($ip);
    }
    
    /**
     * Test permission checking
     */
    public function testPermissionChecking() {
        $result = $this->security_manager->checkPermissions('view_products');
        $this->assertTrue($result);
        
        $result = $this->security_manager->checkPermissions('manage_products');
        $this->assertTrue($result);
    }
    
    /**
     * Test nonce generation and verification
     */
    public function testNonceOperations() {
        $action = 'product_tabs';
        $nonce = $this->security_manager->generateNonce($action);
        
        $this->assertIsString($nonce);
        $this->assertNotEmpty($nonce);
        
        $verification = $this->security_manager->verifyNonce($nonce, $action);
        $this->assertTrue($verification);
        
        // Test with wrong nonce
        $wrong_verification = $this->security_manager->verifyNonce('wrong_nonce', $action);
        $this->assertFalse($wrong_verification);
    }
    
    /**
     * Test input validation for different types
     */
    public function testInputValidation() {
        // Test email validation
        $valid_email = 'test@example.com';
        $result = $this->security_manager->validateInput($valid_email, 'email');
        $this->assertEquals($valid_email, $result);
        
        // Test integer validation
        $valid_int = '123';
        $result = $this->security_manager->validateInput($valid_int, 'int');
        $this->assertEquals(123, $result);
        
        // Test text validation
        $text = 'Hello World';
        $result = $this->security_manager->validateInput($text, 'text');
        $this->assertEquals($text, $result);
    }
    
    /**
     * Test output sanitization
     */
    public function testOutputSanitization() {
        $dirty_html = '<script>alert("xss")</script><p>Safe content</p>';
        $result = $this->security_manager->sanitizeOutput($dirty_html, 'html');
        
        // Should remove script tags but keep safe HTML
        $this->assertStringNotContainsString('<script>', $result);
        $this->assertStringContainsString('<p>Safe content</p>', $result);
    }
}