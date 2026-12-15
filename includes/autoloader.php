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
    
    // Remove the namespace prefix, e.g. "SEO\MetaManager"
    $relative = substr($class_name, strlen('GlaussChild\\'));
    $parts = explode('\\', $relative);

    // Folders under includes/ are lowercase (seo/, security/, ...) while the
    // namespaces are not (SEO, Security, ...). Lowercase the folder part so the
    // path also resolves on case-sensitive filesystems (most Linux hosts);
    // the file name keeps the class name's case.
    $class_file = array_pop($parts);
    $dirs = array_map('strtolower', $parts);
    $dirs[] = $class_file;
    $file_name = implode(DIRECTORY_SEPARATOR, $dirs) . '.php';

    // Build the full file path
    $file_path = get_stylesheet_directory() . '/includes/' . $file_name;
    
    // Check if file exists and include it
    if (file_exists($file_path)) {
        require_once $file_path;
    }
});

// Composer (tests) loads the same classes through the classmap in composer.json.