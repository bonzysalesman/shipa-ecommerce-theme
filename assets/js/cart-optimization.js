/**
 * Cart Optimization
 * 
 * Provides AJAX cart functionality and optimizations
 * 
 * @package SHIPA Child Theme
 * @since 1.0.0
 */

(function($) {
    'use strict';
    
    const CartOptimization = {
        
        /**
         * Initialize cart optimization
         */
        init: function() {
            this.bindEvents();
            this.setupCartUpdates();
            this.initQuantityControls();
        },
        
        /**
         * Bind cart events
         */
        bindEvents: function() {
            // Quantity change events
            $(document).on('change', '.qty', this.handleQuantityChange);
            $(document).on('click', '.quantity-plus', this.increaseQuantity);
            $(document).on('click', '.quantity-minus', this.decreaseQuantity);
            
            // Remove item events
            $(document).on('click', '.remove-item', this.handleItemRemoval);
            
            // Add to cart events
            $(document).on('click', '.add_to_cart_button', this.handleAddToCart);
            
            // Cart update events
            $(document).on('click', '[name="update_cart"]', this.handleCartUpdate);
        },
        
        /**
         * Setup cart updates
         */
        setupCartUpdates: function() {
            // Auto-update cart on quantity change (with debounce)
            let updateTimeout;
            $(document).on('input', '.qty', function() {
                clearTimeout(updateTimeout);
                updateTimeout = setTimeout(function() {
                    CartOptimization.updateCartTotals();
                }, 1000);
            });
        },
        
        /**
         * Initialize quantity controls
         */
        initQuantityControls: function() {
            // Add plus/minus buttons to quantity inputs
            $('.qty').each(function() {
                const $qty = $(this);
                if (!$qty.siblings('.quantity-controls').length) {
                    $qty.wrap('<div class="quantity-wrapper"></div>');
                    $qty.before('<button type="button" class="quantity-minus btn btn-sm btn-outline-secondary">-</button>');
                    $qty.after('<button type="button" class="quantity-plus btn btn-sm btn-outline-secondary">+</button>');
                }
            });
        },
        
        /**
         * Handle quantity change
         */
        handleQuantityChange: function(e) {
            e.preventDefault();
            
            const $qty = $(this);
            const cartItemKey = $qty.data('cart-item-key');
            const quantity = parseInt($qty.val());
            
            if (quantity < 0) {
                $qty.val(0);
                return;
            }
            
            CartOptimization.updateCartItem(cartItemKey, quantity);
        },
        
        /**
         * Increase quantity
         */
        increaseQuantity: function(e) {
            e.preventDefault();
            
            const $qty = $(this).siblings('.qty');
            const currentQty = parseInt($qty.val()) || 0;
            const maxQty = parseInt($qty.attr('max')) || 999;
            
            if (currentQty < maxQty) {
                $qty.val(currentQty + 1).trigger('change');
            }
        },
        
        /**
         * Decrease quantity
         */
        decreaseQuantity: function(e) {
            e.preventDefault();
            
            const $qty = $(this).siblings('.qty');
            const currentQty = parseInt($qty.val()) || 0;
            const minQty = parseInt($qty.attr('min')) || 0;
            
            if (currentQty > minQty) {
                $qty.val(currentQty - 1).trigger('change');
            }
        },
        
        /**
         * Handle item removal
         */
        handleItemRemoval: function(e) {
            e.preventDefault();
            
            const $removeBtn = $(this);
            const cartItemKey = $removeBtn.data('cart-item-key');
            
            // Show confirmation
            if (!confirm(cartOptimization.messages.confirm_remove || 'Remove this item from cart?')) {
                return;
            }
            
            CartOptimization.removeCartItem(cartItemKey, $removeBtn);
        },
        
        /**
         * Handle add to cart
         */
        handleAddToCart: function(e) {
            const $button = $(this);
            
            // Show loading state
            $button.addClass('loading').prop('disabled', true);
            
            // Add loading text
            const originalText = $button.text();
            $button.text(cartOptimization.messages.adding || 'Adding...');
            
            // Reset after a delay (WooCommerce will handle the actual add to cart)
            setTimeout(function() {
                $button.removeClass('loading').prop('disabled', false).text(originalText);
            }, 2000);
        },
        
        /**
         * Handle cart update
         */
        handleCartUpdate: function(e) {
            e.preventDefault();
            
            const $button = $(this);
            $button.prop('disabled', true).text(cartOptimization.messages.updating);
            
            // Let WooCommerce handle the update, then refresh
            setTimeout(function() {
                location.reload();
            }, 1000);
        },
        
        /**
         * Update cart item via AJAX
         */
        updateCartItem: function(cartItemKey, quantity) {
            const $cartRow = $('[data-cart-item-key="' + cartItemKey + '"]').closest('tr');
            
            // Show loading state
            $cartRow.addClass('updating');
            CartOptimization.showMessage(cartOptimization.messages.updating, 'info');
            
            $.ajax({
                url: cartOptimization.ajaxurl,
                type: 'POST',
                data: {
                    action: 'update_cart_item',
                    cart_item_key: cartItemKey,
                    quantity: quantity,
                    nonce: cartOptimization.nonce
                },
                success: function(response) {
                    if (response.success) {
                        // Update cart totals
                        CartOptimization.updateCartDisplay(response.data);
                        CartOptimization.showMessage(response.data.message, 'success');
                        
                        // Remove item if quantity is 0
                        if (quantity === 0) {
                            $cartRow.fadeOut(300, function() {
                                $(this).remove();
                            });
                        }
                    } else {
                        CartOptimization.showMessage(response.data.message, 'error');
                    }
                },
                error: function() {
                    CartOptimization.showMessage(cartOptimization.messages.error, 'error');
                },
                complete: function() {
                    $cartRow.removeClass('updating');
                }
            });
        },
        
        /**
         * Remove cart item via AJAX
         */
        removeCartItem: function(cartItemKey, $removeBtn) {
            const $cartRow = $removeBtn.closest('tr');
            
            // Show loading state
            $cartRow.addClass('removing');
            CartOptimization.showMessage(cartOptimization.messages.removing || 'Removing item...', 'info');
            
            $.ajax({
                url: cartOptimization.ajaxurl,
                type: 'POST',
                data: {
                    action: 'remove_cart_item',
                    cart_item_key: cartItemKey,
                    nonce: cartOptimization.nonce
                },
                success: function(response) {
                    if (response.success) {
                        // Remove row with animation
                        $cartRow.fadeOut(300, function() {
                            $(this).remove();
                            
                            // Check if cart is empty
                            if ($('.cart_item').length === 0) {
                                location.reload();
                            }
                        });
                        
                        // Update cart display
                        CartOptimization.updateCartDisplay(response.data);
                        CartOptimization.showMessage(response.data.message, 'success');
                    } else {
                        CartOptimization.showMessage(response.data.message, 'error');
                    }
                },
                error: function() {
                    CartOptimization.showMessage(cartOptimization.messages.error, 'error');
                },
                complete: function() {
                    $cartRow.removeClass('removing');
                }
            });
        },
        
        /**
         * Update cart display elements
         */
        updateCartDisplay: function(data) {
            // Update cart total
            if (data.cart_total) {
                $('.cart-total, .order-total').html(data.cart_total);
            }
            
            // Update cart count in header
            if (data.cart_count !== undefined) {
                $('.cart-count').text(data.cart_count);
                
                // Hide cart count if empty
                if (data.cart_count === 0) {
                    $('.cart-count').hide();
                } else {
                    $('.cart-count').show();
                }
            }
        },
        
        /**
         * Update cart totals
         */
        updateCartTotals: function() {
            // Trigger WooCommerce cart update
            $('[name="update_cart"]').prop('disabled', false);
            
            // Show updating message
            CartOptimization.showMessage(cartOptimization.messages.updating, 'info');
        },
        
        /**
         * Show message to user
         */
        showMessage: function(message, type) {
            // Remove existing messages
            $('.cart-message').remove();
            
            // Create message element
            const alertClass = type === 'error' ? 'alert-danger' : 
                              type === 'success' ? 'alert-success' : 'alert-info';
            
            const $message = $('<div class="cart-message alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
                              message +
                              '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                              '</div>');
            
            // Insert message
            $('.woocommerce-cart-form').prepend($message);
            
            // Auto-hide after 3 seconds
            setTimeout(function() {
                $message.fadeOut(300, function() {
                    $(this).remove();
                });
            }, 3000);
        },
        
        /**
         * Initialize cart animations
         */
        initAnimations: function() {
            // Add smooth transitions
            $('.cart_item').css('transition', 'all 0.3s ease');
            $('.qty').css('transition', 'border-color 0.2s ease');
        }
    };
    
    // Initialize when document is ready
    $(document).ready(function() {
        if (typeof cartOptimization !== 'undefined') {
            CartOptimization.init();
            CartOptimization.initAnimations();
        }
    });
    
    // Update cart on page load if needed
    $(window).on('load', function() {
        // Refresh cart fragments
        if (typeof wc_cart_fragments_params !== 'undefined') {
            $(document.body).trigger('wc_fragment_refresh');
        }
    });
    
})(jQuery);