<?php
/**
 * Autoloader for Glauss Child Theme Classes
 * 
 * @package GlaussChild
 * @since 1.0.0
 */

spl_autoload_register(function ($class_name) {
    // Check if the class belongs to our namespace
    if (strpos($class_name, 'GlaussChild\\') !== 0) {
        return;
    }
    
    // Remove the namespace prefix
    $class_name = str_replace('GlaussChild\\', '', $class_name);
    
    // Convert namespace separators to directory separators
    $class_name = str_replace('\\', DIRECTORY_SEPARATOR, $class_name);
    
    // Keep original case for filename and add .php extension
    $file_name = $class_name . '.php';
    
    // Build the full file path
    $file_path = get_stylesheet_directory() . '/includes/' . $file_name;
    
    // Check if file exists and include it
    if (file_exists($file_path)) {
        require_once $file_path;
    }
});

// PSR-4 autoloader handles all class loading automatically