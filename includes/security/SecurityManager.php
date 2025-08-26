<?php
/**
 * Security Manager
 * 
 * Base security manager class that implements core security functionality
 * 
 * @package GlaussChild\Security
 * @since 1.0.0
 */

namespace GlaussChild\Security;

class SecurityManager implements SecurityInterface {
    
    /**
     * Instance of the security manager
     * 
     * @var SecurityManager|null
     */
    private static $instance = null;
    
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
     * Security headers instance
     * 
     * @var SecurityHeaders
     */
    private $security_headers;
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->input_validator = new InputValidator();
        $this->csrf_protection = new CSRFProtection();
        $this->security_headers = new SecurityHeaders();
    }
    
    /**
     * Get singleton instance
     * 
     * @return SecurityManager
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Initialize security features
     */
    public function init() {
        // Hook into WordPress actions
        add_action('wp_ajax_nopriv_glauss_get_tab_content', array($this, 'validateAjaxRequest'), 1);
        add_action('wp_ajax_glauss_get_tab_content', array($this, 'validateAjaxRequest'), 1);
        add_action('wp_ajax_nopriv_glauss_get_reviews', array($this, 'validateAjaxRequest'), 1);
        add_action('wp_ajax_glauss_get_reviews', array($this, 'validateAjaxRequest'), 1);
        
        // Add security filters
        add_filter('wp_die_handler', array($this, 'customDieHandler'));
        
        // Security headers are initialized automatically in their constructor
    }
    
    /**
     * Validate input data based on type
     * 
     * @param mixed $input The input to validate
     * @param string $type The type of validation to perform
     * @return mixed Validated input or false on failure
     */
    public function validateInput($input, $type) {
        // Handle special cases
        if ($type === 'ajax_data') {
            $required_fields = array('product_id', 'tab');
            $validation_rules = array(
                'product_id' => 'int',
                'tab' => 'key'
            );
            return $this->input_validator->validateAjaxData($required_fields, $validation_rules);
        }
        
        if ($type === 'file_upload') {
            $allowed_types = array('application/pdf', 'image/jpeg', 'image/png');
            $max_size = 5 * 1024 * 1024; // 5MB
            return $this->input_validator->validateFileUpload($input, $allowed_types, $max_size);
        }
        
        return $this->input_validator->validate($input, $type);
    }
    
    /**
     * Sanitize output data based on context
     * 
     * @param mixed $output The output to sanitize
     * @param string $context The context for sanitization
     * @return mixed Sanitized output
     */
    public function sanitizeOutput($output, $context) {
        return $this->input_validator->sanitize($output, $context);
    }
    
    /**
     * Check user permissions for a specific action
     * 
     * @param string $action The action to check permissions for
     * @param \WP_User|null $user The user to check (null for current user)
     * @return bool True if user has permission, false otherwise
     */
    public function checkPermissions($action, $user = null) {
        if ($user === null) {
            $user = wp_get_current_user();
        }
        
        // Define permission mappings
        $permission_map = array(
            'view_products' => 'read',
            'manage_products' => 'manage_woocommerce',
            'edit_loan_applications' => 'edit_posts',
            'view_loan_applications' => 'read_private_posts',
            'upload_files' => 'upload_files'
        );
        
        $capability = isset($permission_map[$action]) ? $permission_map[$action] : $action;
        
        return user_can($user, $capability);
    }
    
    /**
     * Generate a secure nonce for CSRF protection
     * 
     * @param string $action The action for which to generate the nonce
     * @return string The generated nonce
     */
    public function generateNonce($action) {
        return $this->csrf_protection->generateNonce($action);
    }
    
    /**
     * Verify a nonce for CSRF protection
     * 
     * @param string $nonce The nonce to verify
     * @param string $action The action the nonce was generated for
     * @return bool True if nonce is valid, false otherwise
     */
    public function verifyNonce($nonce, $action) {
        return $this->csrf_protection->verifyNonce($nonce, $action);
    }
    
    /**
     * Get security headers instance
     * 
     * @return SecurityHeaders
     */
    public function getSecurityHeaders() {
        return $this->security_headers;
    }
    
    /**
     * Validate AJAX requests
     */
    public function validateAjaxRequest() {
        // Rate limiting check
        if (!$this->checkRateLimit()) {
            wp_die('Rate limit exceeded', 'Rate Limit', array('response' => 429));
        }
        
        // Additional security checks can be added here
    }
    
    /**
     * Check rate limiting for requests
     * 
     * @return bool True if within rate limit, false otherwise
     */
    private function checkRateLimit() {
        $ip = $this->getRealIpAddress();
        $transient_key = 'rate_limit_' . md5($ip);
        
        $requests = get_transient($transient_key);
        
        if ($requests === false) {
            // First request in this time window
            set_transient($transient_key, 1, 60); // 1 minute window
            return true;
        }
        
        if ($requests >= 60) { // Max 60 requests per minute
            return false;
        }
        
        set_transient($transient_key, $requests + 1, 60);
        return true;
    }
    
    /**
     * Get real IP address
     * 
     * @return string IP address
     */
    public function getRealIpAddress() {
        $ip_keys = array(
            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        );
        
        foreach ($ip_keys as $key) {
            if (array_key_exists($key, $_SERVER) && !empty($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                if (strpos($ip, ',') !== false) {
                    $ip = explode(',', $ip)[0];
                }
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
        
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
    
    /**
     * Custom die handler for security events
     * 
     * @param callable $handler Current die handler
     * @return callable Modified die handler
     */
    public function customDieHandler($handler) {
        return function($message, $title = '', $args = array()) use ($handler) {
            // Log security events
            if (isset($args['response']) && $args['response'] === 429) {
                error_log('Rate limit exceeded for IP: ' . $this->getRealIpAddress());
            }
            
            return call_user_func($handler, $message, $title, $args);
        };
    }
}