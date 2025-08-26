<?php
/**
 * Security Headers
 * 
 * Manages HTTP security headers and Content Security Policy
 * 
 * @package GlaussChild\Security
 * @since 1.0.0
 */

namespace GlaussChild\Security;

class SecurityHeaders {
    
    /**
     * Default CSP directives
     * 
     * @var array
     */
    private $default_csp_directives = array(
        'default-src' => "'self'",
        'script-src' => "'self' 'unsafe-inline' 'unsafe-eval' https://cdnjs.cloudflare.com https://www.google-analytics.com https://www.googletagmanager.com https://js.stripe.com",
        'style-src' => "'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://fonts.googleapis.com",
        'font-src' => "'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com",
        'img-src' => "'self' data: https: http:",
        'connect-src' => "'self' https://www.google-analytics.com https://api.stripe.com",
        'frame-src' => "'self' https://js.stripe.com https://hooks.stripe.com",
        'object-src' => "'none'",
        'base-uri' => "'self'",
        'form-action' => "'self'",
        'frame-ancestors' => "'none'",
        'upgrade-insecure-requests' => ''
    );
    
    /**
     * Custom CSP directives
     * 
     * @var array
     */
    private $custom_csp_directives = array();
    
    /**
     * Whether to enable HSTS
     * 
     * @var bool
     */
    private $enable_hsts = true;
    
    /**
     * HSTS max age in seconds
     * 
     * @var int
     */
    private $hsts_max_age = 31536000; // 1 year
    
    /**
     * Constructor
     */
    public function __construct() {
        // Hook into WordPress actions
        add_action('send_headers', array($this, 'sendSecurityHeaders'));
        add_action('wp_head', array($this, 'addMetaSecurityHeaders'), 1);
        
        // Filter CSP directives
        add_filter('glauss_child_csp_directives', array($this, 'getCSPDirectives'));
    }
    
    /**
     * Send HTTP security headers
     */
    public function sendSecurityHeaders() {
        if (headers_sent()) {
            return;
        }
        
        // Content Security Policy
        $csp = $this->buildCSP();
        if (!empty($csp)) {
            header('Content-Security-Policy: ' . $csp);
        }
        
        // X-Frame-Options
        header('X-Frame-Options: DENY');
        
        // X-Content-Type-Options
        header('X-Content-Type-Options: nosniff');
        
        // X-XSS-Protection (deprecated but still useful for older browsers)
        header('X-XSS-Protection: 1; mode=block');
        
        // Referrer Policy
        header('Referrer-Policy: strict-origin-when-cross-origin');
        
        // Permissions Policy (formerly Feature Policy)
        header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
        
        // HSTS (only on HTTPS)
        if ($this->enable_hsts && is_ssl()) {
            $hsts_header = 'Strict-Transport-Security: max-age=' . $this->hsts_max_age;
            if ($this->shouldIncludeSubdomains()) {
                $hsts_header .= '; includeSubDomains';
            }
            if ($this->shouldPreload()) {
                $hsts_header .= '; preload';
            }
            header($hsts_header);
        }
        
        // Cross-Origin Embedder Policy
        header('Cross-Origin-Embedder-Policy: require-corp');
        
        // Cross-Origin Opener Policy
        header('Cross-Origin-Opener-Policy: same-origin');
        
        // Cross-Origin Resource Policy
        header('Cross-Origin-Resource-Policy: same-origin');
    }
    
    /**
     * Add meta security headers for browsers that don't support HTTP headers
     */
    public function addMetaSecurityHeaders() {
        echo '<meta http-equiv="X-Content-Type-Options" content="nosniff">' . "\n";
        echo '<meta http-equiv="X-Frame-Options" content="DENY">' . "\n";
        echo '<meta http-equiv="Referrer-Policy" content="strict-origin-when-cross-origin">' . "\n";
        
        // CSP meta tag as fallback
        $csp = $this->buildCSP();
        if (!empty($csp)) {
            echo '<meta http-equiv="Content-Security-Policy" content="' . esc_attr($csp) . '">' . "\n";
        }
    }
    
    /**
     * Build Content Security Policy string
     * 
     * @return string CSP header value
     */
    private function buildCSP() {
        $directives = array_merge($this->default_csp_directives, $this->custom_csp_directives);
        
        // Allow filtering of CSP directives
        $directives = apply_filters('glauss_child_csp_directives', $directives);
        
        $csp_parts = array();
        foreach ($directives as $directive => $value) {
            if (!empty($value)) {
                $csp_parts[] = $directive . ' ' . $value;
            } else {
                $csp_parts[] = $directive;
            }
        }
        
        return implode('; ', $csp_parts);
    }
    
    /**
     * Get CSP directives
     * 
     * @param array $directives Current directives
     * @return array Modified directives
     */
    public function getCSPDirectives($directives) {
        // Add WooCommerce specific directives if WooCommerce is active
        if (class_exists('WooCommerce')) {
            $directives['script-src'] .= ' https://checkout.stripe.com https://maps.googleapis.com';
            $directives['frame-src'] .= ' https://checkout.stripe.com';
            $directives['connect-src'] .= ' https://checkout.stripe.com';
        }
        
        // Add development directives if in development mode
        if (defined('WP_DEBUG') && WP_DEBUG) {
            $directives['script-src'] .= " 'unsafe-eval'";
            $directives['style-src'] .= " 'unsafe-inline'";
        }
        
        return $directives;
    }
    
    /**
     * Add custom CSP directive
     * 
     * @param string $directive The directive name
     * @param string $value The directive value
     */
    public function addCSPDirective($directive, $value) {
        $this->custom_csp_directives[$directive] = $value;
    }
    
    /**
     * Modify existing CSP directive
     * 
     * @param string $directive The directive name
     * @param string $additional_value Additional value to append
     */
    public function modifyCSPDirective($directive, $additional_value) {
        if (isset($this->default_csp_directives[$directive])) {
            $this->custom_csp_directives[$directive] = $this->default_csp_directives[$directive] . ' ' . $additional_value;
        } else {
            $this->custom_csp_directives[$directive] = $additional_value;
        }
    }
    
    /**
     * Enable or disable HSTS
     * 
     * @param bool $enable Whether to enable HSTS
     */
    public function setHSTS($enable) {
        $this->enable_hsts = $enable;
    }
    
    /**
     * Set HSTS max age
     * 
     * @param int $max_age Max age in seconds
     */
    public function setHSTSMaxAge($max_age) {
        $this->hsts_max_age = absint($max_age);
    }
    
    /**
     * Check if subdomains should be included in HSTS
     * 
     * @return bool
     */
    private function shouldIncludeSubdomains() {
        return apply_filters('glauss_child_hsts_include_subdomains', true);
    }
    
    /**
     * Check if HSTS preload should be enabled
     * 
     * @return bool
     */
    private function shouldPreload() {
        return apply_filters('glauss_child_hsts_preload', false);
    }
    
    /**
     * Get security headers for testing
     * 
     * @return array Array of security headers
     */
    public function getSecurityHeaders() {
        $headers = array();
        
        // Build CSP
        $csp = $this->buildCSP();
        if (!empty($csp)) {
            $headers['Content-Security-Policy'] = $csp;
        }
        
        $headers['X-Frame-Options'] = 'DENY';
        $headers['X-Content-Type-Options'] = 'nosniff';
        $headers['X-XSS-Protection'] = '1; mode=block';
        $headers['Referrer-Policy'] = 'strict-origin-when-cross-origin';
        $headers['Permissions-Policy'] = 'camera=(), microphone=(), geolocation=(), payment=()';
        
        if ($this->enable_hsts && is_ssl()) {
            $hsts_header = 'max-age=' . $this->hsts_max_age;
            if ($this->shouldIncludeSubdomains()) {
                $hsts_header .= '; includeSubDomains';
            }
            if ($this->shouldPreload()) {
                $hsts_header .= '; preload';
            }
            $headers['Strict-Transport-Security'] = $hsts_header;
        }
        
        $headers['Cross-Origin-Embedder-Policy'] = 'require-corp';
        $headers['Cross-Origin-Opener-Policy'] = 'same-origin';
        $headers['Cross-Origin-Resource-Policy'] = 'same-origin';
        
        return $headers;
    }
    
    /**
     * Check if current request is from admin area
     * 
     * @return bool
     */
    private function isAdminRequest() {
        return is_admin() || (defined('DOING_AJAX') && DOING_AJAX);
    }
    
    /**
     * Get nonce for inline scripts
     * 
     * @return string Nonce value
     */
    public function getScriptNonce() {
        static $nonce = null;
        
        if ($nonce === null) {
            $nonce = base64_encode(wp_generate_password(16, false));
        }
        
        return $nonce;
    }
    
    /**
     * Add nonce to CSP for inline scripts
     */
    public function enableNonceForInlineScripts() {
        $nonce = $this->getScriptNonce();
        $this->modifyCSPDirective('script-src', "'nonce-" . $nonce . "'");
    }
    
    /**
     * Validate CSP directive
     * 
     * @param string $directive The directive to validate
     * @param string $value The value to validate
     * @return bool True if valid, false otherwise
     */
    public function validateCSPDirective($directive, $value) {
        $valid_directives = array(
            'default-src', 'script-src', 'style-src', 'img-src', 'connect-src',
            'font-src', 'object-src', 'media-src', 'frame-src', 'sandbox',
            'report-uri', 'child-src', 'form-action', 'frame-ancestors',
            'plugin-types', 'base-uri', 'report-to', 'worker-src', 'manifest-src'
        );
        
        if (!in_array($directive, $valid_directives)) {
            return false;
        }
        
        // Basic validation for common dangerous values
        $dangerous_patterns = array(
            'javascript:',
            'data:text/html',
            'unsafe-inline',
            'unsafe-eval'
        );
        
        foreach ($dangerous_patterns as $pattern) {
            if (strpos($value, $pattern) !== false) {
                // Log warning but don't block (might be intentional)
                error_log("Warning: Potentially dangerous CSP directive value: {$directive} {$value}");
            }
        }
        
        return true;
    }
}