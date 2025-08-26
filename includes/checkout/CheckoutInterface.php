<?php
/**
 * Checkout Interface
 *
 * Defines the contract for checkout optimization functionality.
 *
 * @package GlaussChild\Checkout
 * @since 1.0.0
 */

namespace GlaussChild\Checkout;

interface CheckoutInterface {
    
    /**
     * Initialize checkout optimizations
     *
     * @return void
     */
    public function init();
    
    /**
     * Optimize checkout steps
     *
     * @return void
     */
    public function optimizeCheckoutSteps();
    
    /**
     * Enable guest checkout
     *
     * @return void
     */
    public function enableGuestCheckout();
    
    /**
     * Add real-time form validation
     *
     * @return void
     */
    public function addRealTimeValidation();
    
    /**
     * Optimize cart AJAX functionality
     *
     * @return void
     */
    public function optimizeCartAjax();
    
    /**
     * Test checkout process
     *
     * @return array Test results
     */
    public function testCheckoutProcess();
}