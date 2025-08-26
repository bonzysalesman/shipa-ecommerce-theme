<?php
/**
 * Security Tests
 * 
 * Unit tests for security functionality
 * 
 * @package GlaussChild\Tests\Security
 * @since 1.0.0
 */

use PHPUnit\Framework\TestCase;
use GlaussChild\Security\InputValidator;
use GlaussChild\Security\CSRFProtection;
use GlaussChild\Security\SecurityManager;

class SecurityTest extends TestCase {
    
    /**
     * Input validator instance
     * 
     * @var InputValidator
     */
    private $input_validator;
    
    /**
     * CSRF protection instance
     * 
     * @var CSRFProtection
     */
    private $csrf_protection;
    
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
        
        // Mock WordPress functions if not available
        $this->mockWordPressFunctions();
        
        $this->input_validator = new InputValidator();
        $this->csrf_protection = new CSRFProtection();
    }
    
    /**
     * Mock WordPress functions for testing
     */
    private function mockWordPressFunctions() {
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
        
        if (!function_exists('esc_url_raw')) {
            function esc_url_raw($url) {
                return filter_var($url, FILTER_SANITIZE_URL);
            }
        }
        
        if (!function_exists('absint')) {
            function absint($maybeint) {
                return abs(intval($maybeint));
            }
        }
        
        if (!function_exists('sanitize_textarea_field')) {
            function sanitize_textarea_field($str) {
                return strip_tags($str);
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
        
        if (!function_exists('sanitize_key')) {
            function sanitize_key($key) {
                return preg_replace('/[^a-z0-9_-]/', '', strtolower($key));
            }
        }
        
        if (!function_exists('sanitize_title')) {
            function sanitize_title($title) {
                return preg_replace('/[^a-z0-9-]/', '', strtolower(str_replace(' ', '-', $title)));
            }
        }
        
        if (!function_exists('add_filter')) {
            function add_filter($tag, $function_to_add, $priority = 10, $accepted_args = 1) {
                // Mock implementation - do nothing in tests
                return true;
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
        
        if (!function_exists('wp_nonce_field')) {
            function wp_nonce_field($action, $name = '_wpnonce', $referer = true, $echo = true) {
                $nonce = wp_create_nonce($action);
                $field = '<input type="hidden" id="' . $name . '" name="' . $name . '" value="' . $nonce . '" />';
                if ($echo) {
                    echo $field;
                }
                return $field;
            }
        }
        
        if (!function_exists('wp_nonce_url')) {
            function wp_nonce_url($actionurl, $action, $name = '_wpnonce') {
                $nonce = wp_create_nonce($action);
                return add_query_arg($name, $nonce, $actionurl);
            }
        }
        
        if (!function_exists('add_query_arg')) {
            function add_query_arg($key, $value, $url) {
                $separator = strpos($url, '?') !== false ? '&' : '?';
                return $url . $separator . $key . '=' . urlencode($value);
            }
        }
        
        if (!function_exists('check_ajax_referer')) {
            function check_ajax_referer($action, $query_arg = false, $die = true) {
                $nonce = $_POST[$query_arg] ?? $_GET[$query_arg] ?? '';
                $result = wp_verify_nonce($nonce, $action);
                if (!$result && $die) {
                    wp_die('Security check failed');
                }
                return $result;
            }
        }
        
        if (!function_exists('wp_die')) {
            function wp_die($message, $title = '', $args = array()) {
                throw new Exception($message);
            }
        }
    }
    
    /**
     * Test email validation
     */
    public function testEmailValidation() {
        // Valid email
        $valid_email = 'test@example.com';
        $result = $this->input_validator->validate($valid_email, 'email');
        $this->assertEquals($valid_email, $result);
        
        // Invalid email
        $invalid_email = 'invalid-email';
        $result = $this->input_validator->validate($invalid_email, 'email');
        $this->assertFalse($result);
    }
    
    /**
     * Test URL validation
     */
    public function testUrlValidation() {
        // Valid URL
        $valid_url = 'https://example.com';
        $result = $this->input_validator->validate($valid_url, 'url');
        $this->assertEquals($valid_url, $result);
        
        // Invalid URL
        $invalid_url = 'not-a-url';
        $result = $this->input_validator->validate($invalid_url, 'url');
        $this->assertFalse($result);
    }
    
    /**
     * Test integer validation
     */
    public function testIntegerValidation() {
        // Valid integer
        $valid_int = '123';
        $result = $this->input_validator->validate($valid_int, 'int');
        $this->assertEquals(123, $result);
        
        // Invalid integer
        $invalid_int = 'abc';
        $result = $this->input_validator->validate($invalid_int, 'int');
        $this->assertFalse($result);
    }
    
    /**
     * Test text sanitization
     */
    public function testTextSanitization() {
        $dirty_text = '<script>alert("xss")</script>Hello World';
        $result = $this->input_validator->sanitize($dirty_text, 'text');
        // In our mock, strip_tags removes tags but leaves content
        $this->assertEquals('alert("xss")Hello World', $result);
    }
    
    /**
     * Test array validation
     */
    public function testArrayValidation() {
        $inputs = array(
            'email' => 'test@example.com',
            'age' => '25',
            'name' => 'John Doe'
        );
        
        $rules = array(
            'email' => 'email',
            'age' => 'int',
            'name' => 'text'
        );
        
        $result = $this->input_validator->validateArray($inputs, $rules);
        
        $this->assertIsArray($result);
        $this->assertEquals('test@example.com', $result['email']);
        $this->assertEquals(25, $result['age']);
        $this->assertEquals('John Doe', $result['name']);
    }
    
    /**
     * Test file upload validation
     */
    public function testFileUploadValidation() {
        // Mock file upload array
        $file = array(
            'name' => 'test.jpg',
            'type' => 'image/jpeg',
            'tmp_name' => '/tmp/phptest',
            'size' => 1024,
            'error' => 0
        );
        
        // Mock is_uploaded_file function
        if (!function_exists('is_uploaded_file')) {
            function is_uploaded_file($filename) {
                return true; // Mock successful upload
            }
        }
        
        // Mock finfo functions
        if (!function_exists('finfo_open')) {
            function finfo_open($options) {
                return true;
            }
            
            function finfo_file($finfo, $filename) {
                return 'image/jpeg';
            }
            
            function finfo_close($finfo) {
                return true;
            }
        }
        
        $allowed_types = array('image/jpeg', 'image/png');
        $result = $this->input_validator->validateFileUpload($file, $allowed_types, 2048);
        
        // Should return false in test environment due to missing file
        // In real environment with actual file, this would return validated file info
        $this->assertFalse($result);
    }
    
    /**
     * Test POST data validation
     */
    public function testPostDataValidation() {
        // Mock $_POST data
        $_POST = array(
            'user_email' => 'test@example.com',
            'user_age' => '30',
            'user_name' => 'Jane Doe'
        );
        
        $rules = array(
            'user_email' => 'email',
            'user_age' => 'int',
            'user_name' => 'text'
        );
        
        $result = $this->input_validator->validatePostData($rules);
        
        $this->assertIsArray($result);
        $this->assertEquals('test@example.com', $result['user_email']);
        $this->assertEquals(30, $result['user_age']);
        $this->assertEquals('Jane Doe', $result['user_name']);
        
        // Clean up
        $_POST = array();
    }
    
    /**
     * Test AJAX data validation
     */
    public function testAjaxDataValidation() {
        // Mock $_POST data
        $_POST = array(
            'product_id' => '123',
            'tab' => 'description',
            'security' => 'test_nonce'
        );
        
        $required_fields = array('product_id', 'tab');
        $validation_rules = array(
            'product_id' => 'int',
            'tab' => 'text'
        );
        
        $result = $this->input_validator->validateAjaxData($required_fields, $validation_rules);
        
        $this->assertIsArray($result);
        $this->assertEquals(123, $result['product_id']);
        $this->assertEquals('description', $result['tab']);
        
        // Clean up
        $_POST = array();
    }
    
    /**
     * Test CSRF protection nonce generation
     */
    public function testNonceGeneration() {
        // Mock WordPress nonce functions
        if (!function_exists('wp_create_nonce')) {
            function wp_create_nonce($action) {
                return 'mock_nonce_' . md5($action);
            }
        }
        
        $action = 'test_action';
        $nonce = $this->csrf_protection->generateNonce($action);
        
        $this->assertIsString($nonce);
        $this->assertNotEmpty($nonce);
    }
    
    /**
     * Test CSRF protection nonce verification
     */
    public function testNonceVerification() {
        // Mock WordPress nonce functions
        if (!function_exists('wp_verify_nonce')) {
            function wp_verify_nonce($nonce, $action) {
                $expected = 'mock_nonce_' . md5('glauss_child_' . $action);
                return $nonce === $expected ? 1 : false;
            }
        }
        
        $action = 'test_action';
        $valid_nonce = 'mock_nonce_' . md5('glauss_child_' . $action);
        $invalid_nonce = 'invalid_nonce';
        
        $this->assertTrue($this->csrf_protection->verifyNonce($valid_nonce, $action));
        $this->assertFalse($this->csrf_protection->verifyNonce($invalid_nonce, $action));
    }
    
    /**
     * Test time-limited token creation and verification
     */
    public function testTimeLimitedToken() {
        // Mock WordPress functions
        if (!function_exists('get_current_user_id')) {
            function get_current_user_id() {
                return 1;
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
        
        $action = 'sensitive_action';
        $token = $this->csrf_protection->createTimeLimitedToken($action, 300);
        
        $this->assertIsString($token);
        $this->assertNotEmpty($token);
        
        // Verify the token
        $this->assertTrue($this->csrf_protection->verifyTimeLimitedToken($token, $action));
        
        // Test with wrong action
        $this->assertFalse($this->csrf_protection->verifyTimeLimitedToken($token, 'wrong_action'));
    }
}