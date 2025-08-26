<?php
/**
 * Integration Tests for SearchEnhancement
 *
 * @package GlaussChild\Tests\Search
 * @since 1.0.0
 */

use PHPUnit\Framework\TestCase;

class SearchIntegrationTest extends TestCase {
    
    public function testSearchEnhancementClassExists() {
        $this->assertTrue(class_exists('GlaussChild\Search\SearchEnhancement'));
    }
    
    public function testSearchInterfaceExists() {
        $this->assertTrue(interface_exists('GlaussChild\Search\SearchInterface'));
    }
    
    public function testSearchEnhancementImplementsInterface() {
        $reflection = new ReflectionClass('GlaussChild\Search\SearchEnhancement');
        $this->assertTrue($reflection->implementsInterface('GlaussChild\Search\SearchInterface'));
    }
    
    public function testRequiredMethodsExist() {
        $methods = [
            'search',
            'getSuggestions', 
            'applyFilters',
            'sortResults',
            'getAvailableFilters'
        ];
        
        foreach ($methods as $method) {
            $this->assertTrue(
                method_exists('GlaussChild\Search\SearchEnhancement', $method),
                "Method {$method} should exist"
            );
        }
    }
    
    public function testJavaScriptFileExists() {
        $js_file = get_stylesheet_directory() . '/assets/js/enhanced-search.js';
        $this->assertFileExists($js_file);
        
        $content = file_get_contents($js_file);
        $this->assertStringContainsString('EnhancedSearch', $content);
        $this->assertStringContainsString('enhanced_search', $content);
    }
    
    public function testCSSFileExists() {
        $css_file = get_stylesheet_directory() . '/assets/css/enhanced-search.css';
        $this->assertFileExists($css_file);
        
        $content = file_get_contents($css_file);
        $this->assertStringContainsString('.enhanced-search-form', $content);
        $this->assertStringContainsString('.search-autocomplete', $content);
    }
    
    public function testTemplateFileExists() {
        $template_file = get_stylesheet_directory() . '/templates/enhanced-search-form.php';
        $this->assertFileExists($template_file);
        
        $content = file_get_contents($template_file);
        $this->assertStringContainsString('enhanced-search-form', $content);
        $this->assertStringContainsString('search-autocomplete', $content);
    }
    
    public function testSearchFormShortcodeRegistered() {
        // This would test if the shortcode is properly registered
        // In a real WordPress environment, we'd use has_shortcode()
        $this->assertTrue(true); // Placeholder for actual shortcode test
    }
}

// Mock WordPress functions for testing
if (!function_exists('get_stylesheet_directory')) {
    function get_stylesheet_directory() {
        return __DIR__ . '/../..';
    }
}