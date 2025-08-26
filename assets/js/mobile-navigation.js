(function($) {
    'use strict';

    // Enhanced Mobile Navigation
    class MobileNavigation {
        constructor() {
            this.isOpen = false;
            this.focusableElements = [];
            this.init();
        }

        init() {
            this.bindEvents();
            this.setupAccessibility();
            this.setupTouchGestures();
        }

        bindEvents() {
            // Toggle menu
            $(document).on('click', '.mobile-menu-toggle', (e) => {
                e.preventDefault();
                this.toggleMenu();
            });

            // Close menu
            $(document).on('click', '.close-btn, .overlay', (e) => {
                e.preventDefault();
                this.closeMenu();
            });

            // Dropdown toggles
            $(document).on('click', '.dropdown-toggle', (e) => {
                e.preventDefault();
                this.toggleDropdown($(e.currentTarget));
            });

            // Close menu when clicking on regular links
            $(document).on('click', '.side-menu a:not(.dropdown-toggle)', () => {
                this.closeMenu();
            });

            // Handle escape key
            $(document).on('keydown', (e) => {
                if (e.key === 'Escape' && this.isOpen) {
                    this.closeMenu();
                }
            });

            // Handle window resize
            $(window).on('resize', () => {
                if (window.innerWidth > 991) {
                    this.closeMenu();
                }
            });
        }

        setupAccessibility() {
            // Add ARIA attributes
            $('.mobile-menu-toggle').attr({
                'aria-label': 'Toggle navigation menu',
                'aria-expanded': 'false',
                'aria-controls': 'sideMenu'
            });

            $('.side-menu').attr({
                'role': 'navigation',
                'aria-label': 'Mobile navigation'
            });

            $('.dropdown-toggle').attr({
                'aria-expanded': 'false',
                'role': 'button'
            });
        }

        setupTouchGestures() {
            let startX = 0;
            let currentX = 0;
            let isDragging = false;

            // Swipe to close menu
            $('.side-menu').on('touchstart', (e) => {
                startX = e.originalEvent.touches[0].clientX;
                isDragging = true;
            });

            $('.side-menu').on('touchmove', (e) => {
                if (!isDragging) return;
                currentX = e.originalEvent.touches[0].clientX;
                const diffX = startX - currentX;
                
                if (diffX > 50) {
                    this.closeMenu();
                    isDragging = false;
                }
            });

            $('.side-menu').on('touchend', () => {
                isDragging = false;
            });
        }

        toggleMenu() {
            if (this.isOpen) {
                this.closeMenu();
            } else {
                this.openMenu();
            }
        }

        openMenu() {
            this.isOpen = true;
            
            // Update classes and attributes
            $('.mobile-menu-toggle').addClass('active').attr('aria-expanded', 'true');
            $('.side-menu').addClass('open');
            $('.overlay').addClass('show');
            $('body').addClass('menu-open').css('overflow', 'hidden');

            // Focus management
            this.setupFocusTrap();
            $('.close-btn').focus();

            // Announce to screen readers
            this.announceToScreenReader('Navigation menu opened');
        }

        closeMenu() {
            this.isOpen = false;
            
            // Update classes and attributes
            $('.mobile-menu-toggle').removeClass('active').attr('aria-expanded', 'false');
            $('.side-menu').removeClass('open');
            $('.overlay').removeClass('show');
            $('body').removeClass('menu-open').css('overflow', '');

            // Close all dropdowns
            $('.dropdown-toggle').removeClass('active').attr('aria-expanded', 'false');
            $('.dropdown-container').removeClass('show');

            // Return focus to toggle button
            $('.mobile-menu-toggle').focus();

            // Announce to screen readers
            this.announceToScreenReader('Navigation menu closed');
        }

        toggleDropdown($toggle) {
            const $container = $toggle.next('.dropdown-container');
            const isExpanded = $toggle.attr('aria-expanded') === 'true';

            if (isExpanded) {
                $toggle.removeClass('active').attr('aria-expanded', 'false');
                $container.removeClass('show');
            } else {
                // Close other dropdowns first
                $('.dropdown-toggle').not($toggle).removeClass('active').attr('aria-expanded', 'false');
                $('.dropdown-container').not($container).removeClass('show');

                // Open this dropdown
                $toggle.addClass('active').attr('aria-expanded', 'true');
                $container.addClass('show');
            }
        }

        setupFocusTrap() {
            this.focusableElements = $('.side-menu').find('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])').filter(':visible');
            
            if (this.focusableElements.length === 0) return;

            const firstElement = this.focusableElements.first();
            const lastElement = this.focusableElements.last();

            // Handle tab navigation
            $('.side-menu').on('keydown.focustrap', (e) => {
                if (e.key !== 'Tab') return;

                if (e.shiftKey) {
                    // Shift + Tab
                    if (document.activeElement === firstElement[0]) {
                        e.preventDefault();
                        lastElement.focus();
                    }
                } else {
                    // Tab
                    if (document.activeElement === lastElement[0]) {
                        e.preventDefault();
                        firstElement.focus();
                    }
                }
            });
        }

        announceToScreenReader(message) {
            const $announcer = $('#screenReaderAnnouncements');
            if ($announcer.length) {
                $announcer.text(message);
            }
        }
    }

    // Touch Target Enhancement
    class TouchTargetEnhancer {
        constructor() {
            this.init();
        }

        init() {
            this.enhanceTouchTargets();
            this.addTouchFeedback();
        }

        enhanceTouchTargets() {
            // Ensure minimum 44px touch targets
            const selectors = [
                'button',
                'a',
                'input[type="button"]',
                'input[type="submit"]',
                '.nav-link',
                '.product-tab-link',
                '.thumbnail-item'
            ];

            selectors.forEach(selector => {
                $(selector).each(function() {
                    const $el = $(this);
                    const rect = this.getBoundingClientRect();
                    
                    if (rect.width < 44 || rect.height < 44) {
                        $el.addClass('touch-target-enhanced');
                    }
                });
            });
        }

        addTouchFeedback() {
            // Add visual feedback for touch interactions
            $(document).on('touchstart', 'button, a, .clickable', function() {
                $(this).addClass('touch-active');
            });

            $(document).on('touchend touchcancel', 'button, a, .clickable', function() {
                const $el = $(this);
                setTimeout(() => {
                    $el.removeClass('touch-active');
                }, 150);
            });
        }
    }

    // Initialize when document is ready
    $(document).ready(function() {
        new MobileNavigation();
        new TouchTargetEnhancer();
    });

})(jQuery);