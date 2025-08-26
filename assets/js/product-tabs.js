(function($) {
    'use strict';

    // Wait for the document to be fully loaded
    $(document).ready(function() {
        // Initialize product tabs
        initProductTabs();
        
        // Handle review form star rating
        initReviewRating();
        
        // Handle review form submission
        handleReviewForm();
        
        // Re-initialize after AJAX content loads (for variations, etc.)
        $(document).on('found_variation', '.variations_form', function() {
            initProductTabs();
        });
    });

    /**
     * Initialize product tabs functionality
     */
    function initProductTabs() {
        const $tabsWrapper = $('.shipa-product-tabs-wrapper');
        if (!$tabsWrapper.length) return;
        
        // Add ARIA attributes if not present
        $tabsWrapper.find('.product-tab-link').each(function() {
            const $tab = $(this);
            if (!$tab.attr('role')) {
                $tab.attr('role', 'tab');
                $tab.attr('aria-selected', $tab.hasClass('active') ? 'true' : 'false');
                
                const targetId = $tab.data('bs-target') || $tab.attr('href');
                $tab.attr('aria-controls', targetId.substring(1));
            }
        });
        
        // Add ARIA attributes to tab panels
        $tabsWrapper.find('.tab-pane').each(function() {
            const $panel = $(this);
            if (!$panel.attr('role')) {
                $panel.attr('role', 'tabpanel');
                $panel.attr('aria-labelledby', $panel.attr('id') + '-trigger');
                $panel.attr('tabindex', '0');
            }
        });

        // Handle desktop tab clicks
        $tabsWrapper.on('click', '.product-tab-link', function(e) {
            e.preventDefault();
            
            const $this = $(this);
            const targetId = $this.data('bs-target') || $this.attr('href');
            const $target = $(targetId);
            
            if (!$target.length) return;
            
            // Update active tab
            $('.product-tab-link')
                .removeClass('active')
                .attr('aria-selected', 'false')
                .attr('tabindex', '-1');
                
            $this.addClass('active')
                 .attr('aria-selected', 'true')
                 .attr('tabindex', '0');
            
            // Show target tab content
            showTabContent($target);
            
            // Update URL hash without scrolling
            if (history.pushState) {
                history.pushState(null, null, '#' + $target.attr('id'));
            }
            
            // Close any open accordion on mobile
            if (window.innerWidth < 768) {
                const $accordionHeader = $('#' + $this.attr('id').replace('-trigger', '-header'));
                if ($accordionHeader.length) {
                    toggleAccordion($accordionHeader);
                }
            }
            
            // Trigger event for other scripts
            $(document).trigger('woocommerce_reviews_tab_shown');
        });
        
        // Handle mobile accordion clicks
        $tabsWrapper.on('click', '.accordion-header', function() {
            if (window.innerWidth < 768) {
                toggleAccordion($(this));
            }
        });
        
        // Handle keyboard navigation for accordion headers
        $tabsWrapper.on('keydown', '.accordion-header', function(e) {
            const $header = $(this);
            
            // Space or Enter toggles the accordion
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                if (window.innerWidth < 768) {
                    toggleAccordion($header);
                } else {
                    // On desktop, trigger the corresponding tab click
                    const tabId = $header.data('tab-key');
                    $(`#tab-${tabId}-trigger`).trigger('click');
                }
            }
            
            // Arrow keys for navigation between accordion headers
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                const $headers = $('.accordion-header');
                const currentIndex = $headers.index(this);
                let nextIndex;
                
                if (e.key === 'ArrowDown') {
                    nextIndex = (currentIndex + 1) % $headers.length;
                } else {
                    nextIndex = (currentIndex - 1 + $headers.length) % $headers.length;
                }
                
                $headers.eq(nextIndex).focus();
            }
        });
        
        // Handle keyboard navigation for tabs
        $tabsWrapper.on('keydown', '.product-tab-link', function(e) {
            const $tabs = $('.product-tab-link');
            const currentIndex = $tabs.index(this);
            let nextIndex;
            
            switch(e.key) {
                case 'ArrowLeft':
                    e.preventDefault();
                    nextIndex = (currentIndex - 1 + $tabs.length) % $tabs.length;
                    $tabs.eq(nextIndex).focus().trigger('click');
                    break;
                    
                case 'ArrowRight':
                    e.preventDefault();
                    nextIndex = (currentIndex + 1) % $tabs.length;
                    $tabs.eq(nextIndex).focus().trigger('click');
                    break;
                    
                case 'Home':
                    e.preventDefault();
                    $tabs.first().focus().trigger('click');
                    break;
                    
                case 'End':
                    e.preventDefault();
                    $tabs.last().focus().trigger('click');
                    break;
            }
        });
        
        // Check URL hash on page load
        if (window.location.hash) {
            const $targetTab = $(window.location.hash);
            if ($targetTab.length && $targetTab.hasClass('tab-pane')) {
                const tabId = $targetTab.data('tab-key');
                const $tabTrigger = $(`#tab-${tabId}-trigger`);
                if ($tabTrigger.length) {
                    $tabTrigger.trigger('click');
                }
            }
        }
        
        // Handle window resize
        let resizeTimer;
        $(window).on('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                // Update aria attributes on resize
                if (window.innerWidth >= 768) {
                    $('.tab-pane').removeAttr('style');
                    $('.accordion-header').attr('aria-expanded', 'true');
                } else {
                    $('.tab-pane').not('.show').css('display', 'none');
                    $('.tab-pane.show').css('display', 'block');
                    $('.accordion-header').each(function() {
                        const $this = $(this);
                        const isExpanded = $this.next('.tab-pane').hasClass('show');
                        $this.attr('aria-expanded', isExpanded.toString());
                    });
                }
            }, 250);
        });
    }
    
    /**
     * Show tab content with animation
     */
    function showTabContent($target) {
        const $tabsWrapper = $target.closest('.shipa-product-tabs-wrapper');
        const $loadingIndicator = $tabsWrapper.find('.tab-loading');
        const tabKey = $target.data('tab-key');
        
        // Show loading indicator
        $loadingIndicator.addClass('active');
        
        // Hide all tab panes and set aria-hidden
        $tabsWrapper.find('.tab-pane')
            .removeClass('show active')
            .attr('aria-hidden', 'true');
        
        // Show the target tab
        $target.attr('aria-hidden', 'false');
        
        // Load content if needed (for lazy loading)
        if ($target.hasClass('needs-loading') || !$target.html().trim()) {
            loadTabContent($target, function() {
                $target.removeClass('needs-loading');
                showTab($target, $loadingIndicator);
                
                // Trigger WooCommerce events if this is the reviews tab
                if (tabKey === 'reviews') {
                    $(document.body).trigger('init_review_scroll');
                    $(document.body).trigger('init_review_rating');
                }
            });
        } else {
            showTab($target, $loadingIndicator);
        }
    }
    
    /**
     * Show tab with animation
     */
    function showTab($target, $loadingIndicator) {
        // Add show class to trigger animation
        $target.addClass('show active');
        
        // Hide loading indicator after a short delay
        setTimeout(function() {
            $loadingIndicator.removeClass('active');
            
            // Set focus to the tab panel for screen readers
            $target.attr('tabindex', '-1').focus();
            
            // Trigger event for any additional initialization
            $(document).trigger('tab-shown', [$target.attr('id')]);
        }, 300);
    }
    
    /**
     * Load tab content via AJAX (for lazy loading)
     */
    function loadTabContent($target, callback) {
        const tabKey = $target.data('tab-key');
        const productId = $('input[name="product_id"]').val() || $('input[name="add-to-cart"]').val();
        const $loadingIndicator = $target.closest('.shipa-product-tabs-wrapper').find('.tab-loading');
        
        // For the reviews tab, we can use WooCommerce's built-in AJAX
        if (tabKey === 'reviews' && typeof wc_reviews_params !== 'undefined') {
            $.ajax({
                url: wc_reviews_params.ajax_url,
                type: 'POST',
                data: {
                    action: 'glauss_get_reviews',
                    product_id: productId,
                    security: wc_reviews_params.review_nonce
                },
                success: function(response) {
                    if (response) {
                        $target.html(response);
                        if (typeof callback === 'function') {
                            callback();
                        }
                    } else {
                        showError($target, $loadingIndicator);
                    }
                },
                error: function() {
                    showError($target, $loadingIndicator);
                }
            });
        } 
        // For other tabs, you can implement custom AJAX loading here
        /*
        else if (tabKey === 'description' || tabKey === 'additional_information') {
            $.ajax({
                url: wc_add_to_cart_params.ajax_url,
                type: 'POST',
                data: {
                    action: 'glauss_get_tab_content',
                    tab: tabKey,
                    product_id: productId,
                    security: wc_add_to_cart_params.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $target.html(response.data.content);
                        if (typeof callback === 'function') {
                            callback();
                        }
                    } else {
                        showError($target, $loadingIndicator);
                    }
                },
                error: function() {
                    showError($target, $loadingIndicator);
                }
            });
        }
        */
        else {
            // If no AJAX needed, just call the callback
            if (typeof callback === 'function') {
                callback();
            }
        }
        
        /**
         * Show error message in tab content
         */
        function showError($target, $loadingIndicator) {
            $loadingIndicator.removeClass('active');
            $target.html(
                '<div class="woocommerce-error">' + 
                    (glaussProductTabs?.i18n?.error || 'Error loading content. Please try again.') + 
                '</div>'
            ).addClass('show active');
        }
    }
    
    /**
     * Toggle accordion state
     */
    function toggleAccordion($header) {
        const $target = $('#' + $header.attr('aria-controls'));
        const isExpanded = $header.attr('aria-expanded') === 'true';
        const tabKey = $header.data('tab-key');
        
        // Toggle aria-expanded attribute
        $header.attr('aria-expanded', (!isExpanded).toString());
        
        // Toggle accordion content
        if (isExpanded) {
            $target.slideUp(300, function() {
                $target.removeClass('show')
                      .attr('aria-hidden', 'true');
            });
        } else {
            // Close other open accordions on mobile
            if (window.innerWidth < 768) {
                $('.tab-pane.show').not($target).slideUp(300, function() {
                    $(this).removeClass('show')
                           .attr('aria-hidden', 'true');
                    $('.accordion-header[aria-expanded="true"]').not($header).attr('aria-expanded', 'false');
                });
            }
            
            // Show the selected accordion
            $target.attr('aria-hidden', 'false')
                  .slideDown(300, function() {
                $target.addClass('show');
                
                // Set focus to the first focusable element in the panel
                const $focusable = $target.find('a, button, input, select, textarea, [tabindex]')
                    .filter(':visible')
                    .not('[tabindex="-1"]')
                    .first();
                
                if ($focusable.length) {
                    $focusable.focus();
                } else {
                    $target.attr('tabindex', '-1').focus();
                }
                
                // Trigger WooCommerce events if this is the reviews tab
                if (tabKey === 'reviews') {
                    $(document.body).trigger('init_review_scroll');
                    $(document.body).trigger('init_review_rating');
                }
            });
        }
    }
    
    /**
     * Initialize star rating for review form
     */
    function initReviewRating() {
        const $stars = $('.stars a');
        
        $stars.on('click', function(e) {
            e.preventDefault();
            const $this = $(this);
            const $parent = $this.parent();
            const rating = $this.text().match(/\d+/)[0];
            
            // Update selected stars
            $parent.addClass('selected')
                .find('a')
                .removeClass('active')
                .filter((index) => index < rating)
                .addClass('active');
            
            // Update hidden input
            $parent.next('select').val(rating).trigger('change');
        });
        
        // Hover effects
        $stars.on('mouseenter', function() {
            const $this = $(this);
            const index = $stars.index(this);
            
            if (!$this.parent().hasClass('selected')) {
                $stars.removeClass('active')
                    .slice(0, index + 1)
                    .addClass('active');
            }
        });
        
        $stars.parent().on('mouseleave', function() {
            const $this = $(this);
            if (!$this.hasClass('selected')) {
                $this.find('a').removeClass('active');
            }
        });
    }
    
    /**
     * Handle review form submission
     */
    function handleReviewForm() {
        const $form = $('#review_form');
        if (!$form.length) return;
        
        $form.on('submit', function(e) {
            const $submitBtn = $form.find('.submit');
            const originalText = $submitBtn.val();
            
            // Disable submit button
            $submitBtn.prop('disabled', true).val('Submitting...');
            
            // Show loading state
            $form.addClass('loading');
            
            // Here you would typically do AJAX form submission
            // For now, we'll just simulate a delay and show success
            setTimeout(function() {
                // Re-enable button
                $submitBtn.prop('disabled', false).val(originalText);
                $form.removeClass('loading');
                
                // Show success message
                $form.before('<div class="woocommerce-message" role="alert">Thank you for your review. It has been submitted.</div>');
                
                // Reset form
                $form[0].reset();
                $('.stars').removeClass('selected').find('a').removeClass('active');
                
                // Scroll to the success message
                $('html, body').animate({
                    scrollTop: $form.prev('.woocommerce-message').offset().top - 100
                }, 500);
                
                // Remove success message after 5 seconds
                setTimeout(function() {
                    $('.woocommerce-message').fadeOut(300, function() {
                        $(this).remove();
                    });
                }, 5000);
                
            }, 1500);
            
            // Prevent default form submission
            e.preventDefault();
            return false;
        });
    }
    
})(jQuery);
