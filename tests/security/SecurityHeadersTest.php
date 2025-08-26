<?php
/**
 * Security Headers Tests
 * 
 * Unit tests for SecurityHeaders functionality
 * 
 * @package GlaussChild\Tests\Security
 * @since 1.0.0
 */

use PHPUnit\Framework\TestCase;
use GlaussChild\Security\SecurityHeaders;

class SecurityHeadersTest extends TestCase {
    
    /**
     * Security headers instance
     * 
     * @var SecurityHeaders
     */
    private $security_headers;
    
    /**
     * Set up test environment
     */
    protected function setUp(): void {
        parent::setUp();
        
        // Mock WordPress functions
        $this->mockWordPressFunctions();
        
        $this->security_headers = new SecurityHeaders();
    }
    
    /**
     * Mock WordPress functions for testing
     */
    private function mockWordPressFunctions() {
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
        
        if (!function_exists('is_ssl')) {
            function is_ssl() {
                return true; // Mock HTTPS for testing
            }
        }
        
        if (!function_exists('esc_attr')) {
            function esc_attr($text) {
                return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
            }
        }
        
        if (!function_exists('absint')) {
            function absint($maybeint) {
                return abs(intval($maybeint));
            }
        }
        
        if (!function_exists('is_admin')) {
            function is_admin() {
                return false;
            }
        }
        
        if (!function_exists('wp_generate_password')) {
            function wp_generate_password($length = 12, $special_chars = true, $extra_special_chars = false) {
                return bin2hex(random_bytes($length / 2));
            }
        }
        
        if (!defined('DOING_AJAX')) {
            define('DOING_AJAX', false);
        }
        
        if (!defined('WP_DEBUG')) {
            define('WP_DEBUG', false);
        }
    }
    
    /**
     * Test security headers generation
     */
    public function testGetSecurityHeaders() {
        $headers = $this->security_headers->getSecurityHeaders();
        
        $this->assertIsArray($headers);
        
        // Check required headers
        $this->assertArrayHasKey('Content-Security-Policy', $headers);
        $this->assertArrayHasKey('X-Frame-Options', $headers);
        $this->assertArrayHasKey('X-Content-Type-Options', $headers);
        $this->assertArrayHasKey('X-XSS-Protection', $headers);
        $this->assertArrayHasKey('Referrer-Policy', $headers);
        
        // Check header values
        $this->assertEquals('DENY', $headers['X-Frame-Options']);
        $this->assertEquals('nosniff', $headers['X-Content-Type-Options']);
        $this->assertEquals('1; mode=block', $headers['X-XSS-Protection']);
        $this->assertEquals('strict-origin-when-cross-origin', $headers['Referrer-Policy']);
    }
    
    /**
     * Test HSTS header generation
     */
    public function testHSTSHeader() {
        $headers = $this->security_headers->getSecurityHeaders();
        
        // Should include HSTS when SSL is enabled
        $this->assertArrayHasKey('Strict-Transport-Security', $headers);
        $this->assertStringContainsString('max-age=', $headers['Strict-Transport-Security']);
    }
    
    /**
     * Test CSP directive addition
     */
    public function testAddCSPDirective() {
        $this->security_headers->addCSPDirective('worker-src', "'self'");
        
        $headers = $this->security_headers->getSecurityHeaders();
        $csp = $headers['Content-Security-Policy'];
        
        $this->assertStringContainsString('worker-src', $csp);
        $this->assertStringContainsString("'self'", $csp);
    }
    
    /**
     * Test CSP directive modification
     */
    public function testModifyCSPDirective() {
        $this->security_headers->modifyCSPDirective('script-src', 'https://example.com');
        
        $headers = $this->security_headers->getSecurityHeaders();
        $csp = $headers['Content-Security-Policy'];
        
        $this->assertStringContainsString('https://example.com', $csp);
    }
    
    /**
     * Test HSTS configuration
     */
    public function testHSTSConfiguration() {
        // Test disabling HSTS
        $this->security_headers->setHSTS(false);
        $headers = $this->security_headers->getSecurityHeaders();
        $this->assertArrayNotHasKey('Strict-Transport-Security', $headers);
        
        // Test enabling HSTS with custom max age
        $this->security_headers->setHSTS(true);
        $this->security_headers->setHSTSMaxAge(86400); // 1 day
        
        $headers = $this->security_headers->getSecurityHeaders();
        $this->assertArrayHasKey('Strict-Transport-Security', $headers);
        $this->assertStringContainsString('max-age=86400', $headers['Strict-Transport-Security']);
    }
    
    /**
     * Test script nonce generation
     */
    public function testScriptNonce() {
        $nonce1 = $this->security_headers->getScriptNonce();
        $nonce2 = $this->security_headers->getScriptNonce();
        
        $this->assertIsString($nonce1);
        $this->assertNotEmpty($nonce1);
        $this->assertEquals($nonce1, $nonce2); // Should be same within same request
    }
    
    /**
     * Test nonce for inline scripts
     */
    public function testEnableNonceForInlineScripts() {
        $this->security_headers->enableNonceForInlineScripts();
        
        $headers = $this->security_headers->getSecurityHeaders();
        $csp = $headers['Content-Security-Policy'];
        
        $this->assertStringContainsString("'nonce-", $csp);
    }
    
    /**
     * Test CSP directive validation
     */
    public function testValidateCSPDirective() {
        // Valid directive
        $this->assertTrue($this->security_headers->validateCSPDirective('script-src', "'self'"));
        
        // Invalid directive name
        $this->assertFalse($this->security_headers->validateCSPDirective('invalid-src', "'self'"));
        
        // Valid but potentially dangerous directive (should still return true but log warning)
        $this->assertTrue($this->security_headers->validateCSPDirective('script-src', "'unsafe-eval'"));
    }
    
    /**
     * Test CSP building
     */
    public function testCSPBuilding() {
        $headers = $this->security_headers->getSecurityHeaders();
        $csp = $headers['Content-Security-Policy'];
        
        // Check that CSP contains expected directives
        $this->assertStringContainsString('default-src', $csp);
        $this->assertStringContainsString('script-src', $csp);
        $this->assertStringContainsString('style-src', $csp);
        $this->assertStringContainsString('img-src', $csp);
        
        // Check that directives are properly formatted
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
    }
    
    /**
     * Test Cross-Origin headers
     */
    public function testCrossOriginHeaders() {
        $headers = $this->security_headers->getSecurityHeaders();
        
        $this->assertArrayHasKey('Cross-Origin-Embedder-Policy', $headers);
        $this->assertArrayHasKey('Cross-Origin-Opener-Policy', $headers);
        $this->assertArrayHasKey('Cross-Origin-Resource-Policy', $headers);
        
        $this->assertEquals('require-corp', $headers['Cross-Origin-Embedder-Policy']);
        $this->assertEquals('same-origin', $headers['Cross-Origin-Opener-Policy']);
        $this->assertEquals('same-origin', $headers['Cross-Origin-Resource-Policy']);
    }
    
    /**
     * Test Permissions Policy header
     */
    public function testPermissionsPolicy() {
        $headers = $this->security_headers->getSecurityHeaders();
        
        $this->assertArrayHasKey('Permissions-Policy', $headers);
        $this->assertStringContainsString('camera=()', $headers['Permissions-Policy']);
        $this->assertStringContainsString('microphone=()', $headers['Permissions-Policy']);
        $this->assertStringContainsString('geolocation=()', $headers['Permissions-Policy']);
    }
}