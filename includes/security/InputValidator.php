<?php
/**
 * Input Validator
 * 
 * Handles input validation and sanitization
 * 
 * @package GlaussChild\Security
 * @since 1.0.0
 */

namespace GlaussChild\Security;

class InputValidator {
    
    /**
     * Validation rules
     * 
     * @var array
     */
    private $validation_rules = array();
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->setupValidationRules();
    }
    
    /**
     * Setup validation rules
     */
    private function setupValidationRules() {
        $this->validation_rules = array(
            'email' => array(
                'filter' => FILTER_VALIDATE_EMAIL,
                'sanitize' => 'sanitize_email'
            ),
            'url' => array(
                'filter' => FILTER_VALIDATE_URL,
                'sanitize' => 'esc_url_raw'
            ),
            'int' => array(
                'filter' => FILTER_VALIDATE_INT,
                'sanitize' => 'absint'
            ),
            'float' => array(
                'filter' => FILTER_VALIDATE_FLOAT,
                'sanitize' => 'floatval'
            ),
            'text' => array(
                'filter' => null,
                'sanitize' => 'sanitize_text_field'
            ),
            'textarea' => array(
                'filter' => null,
                'sanitize' => 'sanitize_textarea_field'
            ),
            'html' => array(
                'filter' => null,
                'sanitize' => 'wp_kses_post'
            ),
            'filename' => array(
                'filter' => null,
                'sanitize' => 'sanitize_file_name'
            ),
            'key' => array(
                'filter' => null,
                'sanitize' => 'sanitize_key'
            ),
            'slug' => array(
                'filter' => null,
                'sanitize' => 'sanitize_title'
            )
        );
    }
    
    /**
     * Validate input based on type
     * 
     * @param mixed $input The input to validate
     * @param string $type The validation type
     * @param array $options Additional validation options
     * @return mixed Validated input or false on failure
     */
    public function validate($input, $type, $options = array()) {
        if (!isset($this->validation_rules[$type])) {
            return false;
        }
        
        $rule = $this->validation_rules[$type];
        
        // Apply filter validation if available
        if ($rule['filter'] !== null) {
            $validated = filter_var($input, $rule['filter'], $options);
            if ($validated === false) {
                return false;
            }
            return $validated;
        }
        
        // For types without filter validation, just sanitize
        return $this->sanitize($input, $type);
    }
    
    /**
     * Sanitize input based on context
     * 
     * @param mixed $input The input to sanitize
     * @param string $context The sanitization context
     * @return mixed Sanitized input
     */
    public function sanitize($input, $context) {
        if (!isset($this->validation_rules[$context])) {
            // Default sanitization for unknown contexts
            return sanitize_text_field($input);
        }
        
        $rule = $this->validation_rules[$context];
        $sanitize_function = $rule['sanitize'];
        
        if (function_exists($sanitize_function)) {
            return call_user_func($sanitize_function, $input);
        }
        
        return sanitize_text_field($input);
    }
    
    /**
     * Validate array of inputs
     * 
     * @param array $inputs Array of inputs to validate
     * @param array $rules Array of validation rules (key => type)
     * @return array|false Validated inputs or false on failure
     */
    public function validateArray($inputs, $rules) {
        $validated = array();
        
        foreach ($rules as $key => $type) {
            if (!isset($inputs[$key])) {
                continue;
            }
            
            $validated_input = $this->validate($inputs[$key], $type);
            if ($validated_input === false && isset($inputs[$key])) {
                // Validation failed for a required field
                return false;
            }
            
            if ($validated_input !== false) {
                $validated[$key] = $validated_input;
            }
        }
        
        return $validated;
    }
    
    /**
     * Validate file upload
     * 
     * @param array $file $_FILES array element
     * @param array $allowed_types Allowed MIME types
     * @param int $max_size Maximum file size in bytes
     * @return bool|array False on failure, file info on success
     */
    public function validateFileUpload($file, $allowed_types = array(), $max_size = 2097152) {
        // Check if file was uploaded
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return false;
        }
        
        // Check file size
        if ($file['size'] > $max_size) {
            return false;
        }
        
        // Check MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!empty($allowed_types) && !in_array($mime_type, $allowed_types)) {
            return false;
        }
        
        // Additional security checks
        if (!$this->isSecureFile($file['tmp_name'], $file['name'])) {
            return false;
        }
        
        return array(
            'name' => sanitize_file_name($file['name']),
            'type' => $mime_type,
            'tmp_name' => $file['tmp_name'],
            'size' => $file['size']
        );
    }
    
    /**
     * Check if file is secure (basic malware detection)
     * 
     * @param string $file_path Path to the file
     * @param string $filename Original filename
     * @return bool True if file appears secure, false otherwise
     */
    private function isSecureFile($file_path, $filename) {
        // Check file extension
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'txt');
        $file_extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (!in_array($file_extension, $allowed_extensions)) {
            return false;
        }
        
        // Check for executable signatures
        $handle = fopen($file_path, 'rb');
        if ($handle) {
            $first_bytes = fread($handle, 1024);
            fclose($handle);
            
            // Check for common executable signatures
            $dangerous_signatures = array(
                "\x4D\x5A", // PE executable
                "\x7F\x45\x4C\x46", // ELF executable
                "<?php", // PHP code
                "<script", // JavaScript
                "#!/bin/", // Shell script
            );
            
            foreach ($dangerous_signatures as $signature) {
                if (strpos($first_bytes, $signature) !== false) {
                    return false;
                }
            }
        }
        
        return true;
    }
    
    /**
     * Validate and sanitize POST data
     * 
     * @param array $rules Validation rules
     * @return array Validated and sanitized POST data
     */
    public function validatePostData($rules) {
        $validated = array();
        
        foreach ($rules as $key => $rule) {
            if (!isset($_POST[$key])) {
                continue;
            }
            
            $value = $_POST[$key];
            
            // Handle arrays
            if (is_array($value)) {
                $validated[$key] = array_map(function($item) use ($rule) {
                    return $this->validate($item, $rule);
                }, $value);
            } else {
                $validated[$key] = $this->validate($value, $rule);
            }
        }
        
        return $validated;
    }
    
    /**
     * Validate AJAX request data
     * 
     * @param array $required_fields Required fields
     * @param array $validation_rules Validation rules for fields
     * @return array|false Validated data or false on failure
     */
    public function validateAjaxData($required_fields, $validation_rules = array()) {
        $data = array();
        
        // Check required fields
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || empty($_POST[$field])) {
                return false;
            }
        }
        
        // Validate and sanitize data
        foreach ($_POST as $key => $value) {
            if (isset($validation_rules[$key])) {
                $validated = $this->validate($value, $validation_rules[$key]);
                if ($validated === false) {
                    return false;
                }
                $data[$key] = $validated;
            } else {
                // Default sanitization
                $data[$key] = sanitize_text_field($value);
            }
        }
        
        return $data;
    }
}