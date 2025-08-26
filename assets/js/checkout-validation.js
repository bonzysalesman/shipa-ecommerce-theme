/**
 * Checkout Real-time Validation
 * 
 * Provides real-time form validation for checkout fields
 * 
 * @package SHIPA Child Theme
 * @since 1.0.0
 */

(function($) {
    'use strict';
    
    const CheckoutValidation = {
        
        /**
         * Initialize validation
         */
        init: function() {
            this.bindEvents();
            this.setupValidationRules();
        },
        
        /**
         * Bind validation events
         */
        bindEvents: function() {
            // Real-time email validation
            $(document).on('blur', '#billing_email', this.validateEmail);
            $(document).on('input', '#billing_email', this.clearEmailError);
            
            // Real-time phone validation
            $(document).on('blur', '#billing_phone', this.validatePhone);
            $(document).on('input', '#billing_phone', this.clearPhoneError);
            
            // Required field validation
            $(document).on('blur', '.required input, .required select', this.validateRequired);
            
            // Postal code validation
            $(document).on('blur', '#billing_postcode', this.validatePostcode);
            
            // Form submission validation
            $(document).on('submit', 'form.checkout', this.validateForm);
        },
        
        /**
         * Setup validation rules
         */
        setupValidationRules: function() {
            // Add visual indicators for required fields
            $('.required label').append(' <span class="required-indicator">*</span>');
            
            // Add validation classes
            $('.form-row input, .form-row select').addClass('validation-field');
        },
        
        /**
         * Validate email field
         */
        validateEmail: function() {
            const $field = $(this);
            const email = $field.val().trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (email && !emailRegex.test(email)) {
                CheckoutValidation.showFieldError($field, checkoutValidation.messages.email_invalid);
                return false;
            } else {
                CheckoutValidation.clearFieldError($field);
                return true;
            }
        },
        
        /**
         * Clear email error on input
         */
        clearEmailError: function() {
            CheckoutValidation.clearFieldError($(this));
        },
        
        /**
         * Validate phone field
         */
        validatePhone: function() {
            const $field = $(this);
            const phone = $field.val().trim();
            const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
            
            if (phone && !phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''))) {
                CheckoutValidation.showFieldError($field, checkoutValidation.messages.phone_invalid);
                return false;
            } else {
                CheckoutValidation.clearFieldError($field);
                return true;
            }
        },
        
        /**
         * Clear phone error on input
         */
        clearPhoneError: function() {
            CheckoutValidation.clearFieldError($(this));
        },
        
        /**
         * Validate required fields
         */
        validateRequired: function() {
            const $field = $(this);
            const $formRow = $field.closest('.form-row');
            
            if ($formRow.hasClass('validate-required') && !$field.val().trim()) {
                CheckoutValidation.showFieldError($field, checkoutValidation.messages.required_field);
                return false;
            } else {
                CheckoutValidation.clearFieldError($field);
                return true;
            }
        },
        
        /**
         * Validate postal code
         */
        validatePostcode: function() {
            const $field = $(this);
            const postcode = $field.val().trim();
            const country = $('#billing_country').val();
            
            if (postcode && !CheckoutValidation.isValidPostcode(postcode, country)) {
                CheckoutValidation.showFieldError($field, checkoutValidation.messages.postcode_invalid);
                return false;
            } else {
                CheckoutValidation.clearFieldError($field);
                return true;
            }
        },
        
        /**
         * Validate entire form before submission
         */
        validateForm: function(e) {
            let isValid = true;
            
            // Validate all fields
            $('.validation-field').each(function() {
                const $field = $(this);
                const fieldType = $field.attr('type') || $field.prop('tagName').toLowerCase();
                
                switch (fieldType) {
                    case 'email':
                        if (!CheckoutValidation.validateEmail.call($field[0])) {
                            isValid = false;
                        }
                        break;
                    case 'tel':
                        if (!CheckoutValidation.validatePhone.call($field[0])) {
                            isValid = false;
                        }
                        break;
                    default:
                        if (!CheckoutValidation.validateRequired.call($field[0])) {
                            isValid = false;
                        }
                }
            });
            
            // Validate postal code
            if (!CheckoutValidation.validatePostcode.call($('#billing_postcode')[0])) {
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
                CheckoutValidation.scrollToFirstError();
                return false;
            }
            
            return true;
        },
        
        /**
         * Show field error
         */
        showFieldError: function($field, message) {
            const $formRow = $field.closest('.form-row');
            
            // Remove existing error
            $formRow.find('.field-error').remove();
            $formRow.removeClass('field-valid').addClass('field-error');
            
            // Add error message
            $field.after('<span class="field-error text-danger small">' + message + '</span>');
            
            // Add error styling
            $field.addClass('error');
        },
        
        /**
         * Clear field error
         */
        clearFieldError: function($field) {
            const $formRow = $field.closest('.form-row');
            
            $formRow.find('.field-error').remove();
            $formRow.removeClass('field-error').addClass('field-valid');
            $field.removeClass('error');
        },
        
        /**
         * Scroll to first error
         */
        scrollToFirstError: function() {
            const $firstError = $('.field-error').first();
            if ($firstError.length) {
                $('html, body').animate({
                    scrollTop: $firstError.offset().top - 100
                }, 500);
            }
        },
        
        /**
         * Validate postal code by country
         */
        isValidPostcode: function(postcode, country) {
            const patterns = {
                'US': /^\d{5}(-\d{4})?$/,
                'CA': /^[A-Za-z]\d[A-Za-z] \d[A-Za-z]\d$/,
                'GB': /^[A-Z]{1,2}\d[A-Z\d]? \d[A-Z]{2}$/,
                'DE': /^\d{5}$/,
                'FR': /^\d{5}$/,
                'AU': /^\d{4}$/,
                'JP': /^\d{3}-\d{4}$/
            };
            
            if (patterns[country]) {
                return patterns[country].test(postcode);
            }
            
            // Default validation for other countries
            return postcode.length >= 3 && postcode.length <= 10;
        }
    };
    
    // Initialize when document is ready
    $(document).ready(function() {
        if (typeof checkoutValidation !== 'undefined') {
            CheckoutValidation.init();
        }
    });
    
})(jQuery);