<?php
/**
 * Quick View Modal Template
 *
 * This template is used for the quick view modal popup.
 *
 * @package SHIPA Child Theme
 */

defined('ABSPATH') || exit;
?>
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickViewModalLabel">Quick View</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="quick-view-content">
                    <!-- Content will be loaded via AJAX -->
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" class="btn btn-primary view-details-btn">View Full Details</a>
            </div>
        </div>
    </div>
</div>

<script>
    // Quick View functionality
    (function($) {
        'use strict';
        
        $(document).ready(function() {
            // Initialize modal
            var quickViewModal = document.getElementById('quickViewModal');
            var modal = new bootstrap.Modal(quickViewModal);
            
            // Handle quick view button click
            $(document).on('click', '.btn-quick-view', function(e) {
                e.preventDefault();
                
                var productId = $(this).data('product-id');
                var viewDetailsBtn = $('.view-details-btn');
                var productUrl = $(this).closest('.product').find('a.woocommerce-loop-product__link').attr('href');
                
                // Update view details button URL
                viewDetailsBtn.attr('href', productUrl);
                
                // Show loading spinner
                $('.quick-view-content').html('<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>');
                
                // Show modal
                modal.show();
                
                // Load product data via AJAX
                $.ajax({
                    url: shipa_params.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'shipa_quick_view',
                        product_id: productId,
                        security: shipa_params.quick_view_nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            $('.quick-view-content').html(response.data);
                            
                            // Initialize product gallery
                            initQuickViewGallery();
                            
                            // Initialize quantity input
                            initQuantityInput();
                        } else {
                            $('.quick-view-content').html('<div class="alert alert-danger">Error loading product data</div>');
                        }
                    },
                    error: function() {
                        $('.quick-view-content').html('<div class="alert alert-danger">Error loading product data</div>');
                    }
                });
            });
            
            // Initialize quick view gallery
            function initQuickViewGallery() {
                // Handle thumbnail click
                $('.quick-view-thumbnail').on('click', function() {
                    var imgSrc = $(this).find('img').attr('src');
                    $('.quick-view-gallery > img').attr('src', imgSrc);
                });
            }
            
            // Initialize quantity input
            function initQuantityInput() {
                // Quantity buttons
                $(document).on('click', '.quantity-button', function() {
                    var input = $(this).siblings('.qty');
                    var currentVal = parseInt(input.val());
                    
                    if ($(this).hasClass('plus')) {
                        input.val(currentVal + 1).change();
                    } else if (currentVal > 1) {
                        input.val(currentVal - 1).change();
                    }
                });
            }
        });
    })(jQuery);
</script>