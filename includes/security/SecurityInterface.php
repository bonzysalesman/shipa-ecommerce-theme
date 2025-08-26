<?php
/**
 * Security Interface
 * 
 * Defines the contract for security-related operations
 * 
 * @package GlaussChild\Security
 * @since 1.0.0
 */

namespace GlaussChild\Security;

interface SecurityInterface {
    
    /**
     * Validate input data based on type
     * 
     * @param mixed $input The input to validate
     * @param string $type The type of validation to perform
     * @return mixed Validated input or false on failure
     */
    public function validateInput($input, $type);
    
    /**
     * Sanitize output data based on context
     * 
     * @param mixed $output The output to sanitize
     * @param string $context The context for sanitization
     * @return mixed Sanitized output
     */
    public function sanitizeOutput($output, $context);
    
    /**
     * Check user permissions for a specific action
     * 
     * @param string $action The action to check permissions for
     * @param \WP_User|null $user The user to check (null for current user)
     * @return bool True if user has permission, false otherwise
     */
    public function checkPermissions($action, $user = null);
    
    /**
     * Generate a secure nonce for CSRF protection
     * 
     * @param string $action The action for which to generate the nonce
     * @return string The generated nonce
     */
    public function generateNonce($action);
    
    /**
     * Verify a nonce for CSRF protection
     * 
     * @param string $nonce The nonce to verify
     * @param string $action The action the nonce was generated for
     * @return bool True if nonce is valid, false otherwise
     */
    public function verifyNonce($nonce, $action);
}