<?php
/**
 * CSRF Protection
 * 
 * Handles Cross-Site Request Forgery protection through nonce management
 * 
 * @package GlaussChild\Security
 * @since 1.0.0
 */

namespace GlaussChild\Security;

class CSRFProtection {
    
    /**
     * Nonce action prefix
     * 
     * @var string
     */
    private $nonce_prefix = 'glauss_child_';
    
    /**
     * Nonce lifetime in seconds (default: 12 hours)
     * 
     * @var int
     */
    private $nonce_lifetime = 43200;
    
    /**
     * Constructor
     */
    public function __construct() {
        // Hook into WordPress nonce system
        add_filter('nonce_life', array($this, 'setNonceLifetime'));
    }
    
    /**
     * Generate a nonce for a specific action
     * 
     * @param string $action The action for which to generate the nonce
     * @param int|string $user_id User ID (optional, defaults to current user)
     * @return string The generated nonce
     */
    public function generateNonce($action, $user_id = null) {
        $full_action = $this->nonce_prefix . $action;
        
        if ($user_id !== null) {
            return wp_create_nonce($full_action . '_' . $user_id);
        }
        
        return wp_create_nonce($full_action);
    }
    
    /**
     * Verify a nonce for a specific action
     * 
     * @param string $nonce The nonce to verify
     * @param string $action The action the nonce was generated for
     * @param int|string $user_id User ID (optional, defaults to current user)
     * @return bool True if nonce is valid, false otherwise
     */
    public function verifyNonce($nonce, $action, $user_id = null) {
        $full_action = $this->nonce_prefix . $action;
        
        if ($user_id !== null) {
            $result = wp_verify_nonce($nonce, $full_action . '_' . $user_id);
        } else {
            $result = wp_verify_nonce($nonce, $full_action);
        }
        
        return $result !== false;
    }
    
    /**
     * Verify nonce from AJAX request
     * 
     * @param string $action The action the nonce was generated for
     * @param string $nonce_field The POST field containing the nonce (default: 'security')
     * @return bool True if nonce is valid, false otherwise
     */
    public function verifyAjaxNonce($action, $nonce_field = 'security') {
        if (!isset($_POST[$nonce_field])) {
            return false;
        }
        
        return $this->verifyNonce($_POST[$nonce_field], $action);
    }
    
    /**
     * Create nonce field for forms
     * 
     * @param string $action The action for the nonce
     * @param string $name The name of the nonce field (default: '_wpnonce')
     * @param bool $referer Whether to add referer field (default: true)
     * @param bool $echo Whether to echo the field (default: true)
     * @return string The nonce field HTML
     */
    public function createNonceField($action, $name = '_wpnonce', $referer = true, $echo = true) {
        $full_action = $this->nonce_prefix . $action;
        return wp_nonce_field($full_action, $name, $referer, $echo);
    }
    
    /**
     * Create nonce URL
     * 
     * @param string $actionurl The URL to add nonce to
     * @param string $action The action for the nonce
     * @param string $name The name of the nonce parameter (default: '_wpnonce')
     * @return string The URL with nonce parameter
     */
    public function createNonceUrl($actionurl, $action, $name = '_wpnonce') {
        $full_action = $this->nonce_prefix . $action;
        return wp_nonce_url($actionurl, $full_action, $name);
    }
    
    /**
     * Verify nonce from URL or form
     * 
     * @param string $action The action the nonce was generated for
     * @param string $nonce_field The field name containing the nonce
     * @return bool True if nonce is valid, false otherwise
     */
    public function verifyRequest($action, $nonce_field = '_wpnonce') {
        $nonce = null;
        
        // Check POST data first
        if (isset($_POST[$nonce_field])) {
            $nonce = $_POST[$nonce_field];
        }
        // Then check GET data
        elseif (isset($_GET[$nonce_field])) {
            $nonce = $_GET[$nonce_field];
        }
        
        if ($nonce === null) {
            return false;
        }
        
        return $this->verifyNonce($nonce, $action);
    }
    
    /**
     * Check AJAX referer with nonce verification
     * 
     * @param string $action The action for nonce verification
     * @param string $nonce_field The POST field containing the nonce
     * @param bool $die Whether to die on failure (default: true)
     * @return bool True if verification passes, false otherwise (if $die is false)
     */
    public function checkAjaxReferer($action, $nonce_field = 'security', $die = true) {
        $full_action = $this->nonce_prefix . $action;
        
        if ($die) {
            check_ajax_referer($full_action, $nonce_field);
            return true;
        } else {
            return wp_verify_nonce($_POST[$nonce_field] ?? '', $full_action) !== false;
        }
    }
    
    /**
     * Set nonce lifetime
     * 
     * @param int $lifetime Current lifetime
     * @return int Modified lifetime
     */
    public function setNonceLifetime($lifetime) {
        return $this->nonce_lifetime;
    }
    
    /**
     * Generate admin nonce for admin actions
     * 
     * @param string $action The admin action
     * @return string The generated nonce
     */
    public function generateAdminNonce($action) {
        return $this->generateNonce('admin_' . $action);
    }
    
    /**
     * Verify admin nonce
     * 
     * @param string $nonce The nonce to verify
     * @param string $action The admin action
     * @return bool True if nonce is valid, false otherwise
     */
    public function verifyAdminNonce($nonce, $action) {
        return $this->verifyNonce($nonce, 'admin_' . $action);
    }
    
    /**
     * Create a time-limited token for sensitive operations
     * 
     * @param string $action The action for the token
     * @param int $expiry Expiry time in seconds from now (default: 300 = 5 minutes)
     * @return string The generated token
     */
    public function createTimeLimitedToken($action, $expiry = 300) {
        $data = array(
            'action' => $action,
            'user_id' => get_current_user_id(),
            'expires' => time() + $expiry,
            'nonce' => wp_create_nonce($action . '_token')
        );
        
        return base64_encode(json_encode($data));
    }
    
    /**
     * Verify a time-limited token
     * 
     * @param string $token The token to verify
     * @param string $action The action the token was created for
     * @return bool True if token is valid and not expired, false otherwise
     */
    public function verifyTimeLimitedToken($token, $action) {
        $data = json_decode(base64_decode($token), true);
        
        if (!$data || !isset($data['action'], $data['user_id'], $data['expires'], $data['nonce'])) {
            return false;
        }
        
        // Check if token has expired
        if (time() > $data['expires']) {
            return false;
        }
        
        // Check if action matches
        if ($data['action'] !== $action) {
            return false;
        }
        
        // Check if user matches
        if ($data['user_id'] !== get_current_user_id()) {
            return false;
        }
        
        // Verify nonce
        return wp_verify_nonce($data['nonce'], $action . '_token') !== false;
    }
}