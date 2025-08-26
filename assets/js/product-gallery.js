(function($) {
    'use strict';

    // Document ready
    $(document).ready(function() {
        initProductGallery();
    });

    // Initialize product gallery
    function initProductGallery() {
        const $gallery = $('.woocommerce-product-gallery');
        
        if (!$gallery.length) return;
        
        const $mainImage = $gallery.find('.gallery-main-image');
        const $thumbnails = $gallery.find('.thumbnail-item');
        const $thumbContainer = $gallery.find('.thumbnails-container');
        const $prevBtn = $gallery.find('.thumb-prev');
        const $nextBtn = $gallery.find('.thumb-next');
        
        // Handle thumbnail click
        $thumbnails.on('click', function(e) {
            e.preventDefault();
            const $this = $(this);
            const index = $this.data('index');
            
            updateActiveThumbnail($this);
            updateMainImage($this);
            centerThumbnail($this);
        });
        
        // Handle keyboard navigation
        $thumbnails.on('keydown', function(e) {
            const $this = $(this);
            const currentIndex = $this.data('index');
            let newIndex = currentIndex;
            
            switch(e.key) {
                case 'ArrowLeft':
                    e.preventDefault();
                    newIndex = Math.max(0, currentIndex - 1);
                    break;
                case 'ArrowRight':
                    e.preventDefault();
                    newIndex = Math.min($thumbnails.length - 1, currentIndex + 1);
                    break;
                case 'Enter':
                case ' ':
                    e.preventDefault();
                    $this.trigger('click');
                    return;
                default:
                    return;
            }
            
            if (newIndex !== currentIndex) {
                const $newThumb = $thumbnails.eq(newIndex);
                updateActiveThumbnail($newThumb);
                updateMainImage($newThumb);
                centerThumbnail($newThumb);
                $newThumb.focus();
            }
        });
        
        // Handle navigation buttons
        $prevBtn.on('click', function(e) {
            e.preventDefault();
            const $active = $gallery.find('.thumbnail-item.active');
            const prevIndex = $active.data('index') - 1;
            
            if (prevIndex >= 0) {
                const $prevThumb = $thumbnails.eq(prevIndex);
                updateActiveThumbnail($prevThumb);
                updateMainImage($prevThumb);
                centerThumbnail($prevThumb);
                $prevThumb.focus();
            }
        });
        
        $nextBtn.on('click', function(e) {
            e.preventDefault();
            const $active = $gallery.find('.thumbnail-item.active');
            const nextIndex = $active.data('index') + 1;
            
            if (nextIndex < $thumbnails.length) {
                const $nextThumb = $thumbnails.eq(nextIndex);
                updateActiveThumbnail($nextThumb);
                updateMainImage($nextThumb);
                centerThumbnail($nextThumb);
                $nextThumb.focus();
            }
        });
        
        // Initialize zoom if available
        if (typeof $.fn.zoom === 'function') {
            $gallery.find('.woocommerce-product-gallery__image img').each(function() {
                const zoomUrl = $(this).data('large_image') || $(this).attr('src');
                $(this).wrap('<div class="zoom-img-container"></div>')
                    .parent()
                    .zoom({
                        url: zoomUrl,
                        touch: true,
                        on: 'click',
                        duration: 200
                    });
            });
        }
        
        // Update active thumbnail
        function updateActiveThumbnail($thumb) {
            $thumbnails.removeClass('active')
                .attr('aria-selected', 'false')
                .attr('tabindex', '-1');
                
            $thumb.addClass('active')
                .attr('aria-selected', 'true')
                .attr('tabindex', '0');
        }
        
        // Update main image
        function updateMainImage($thumb) {
            const $img = $thumb.find('img');
            const $mainImg = $mainImage.find('img');
            const $mainLink = $mainImage.find('a');
            
            // Fade out current image
            $mainImg.css('opacity', 0);
            
            // Update image source after fade out
            setTimeout(() => {
                $mainImg.attr({
                    'src': $img.data('large_image') || $img.attr('src'),
                    'srcset': $img.attr('srcset') || '',
                    'sizes': $img.attr('sizes') || '',
                    'alt': $img.attr('alt'),
                    'title': $img.attr('title'),
                    'data-large_image': $img.data('large_image'),
                    'data-large_image_width': $img.data('large_image_width'),
                    'data-large_image_height': $img.data('large_image_height')
                });
                
                // Update zoom URL if zoom is enabled
                if (typeof $.fn.zoom === 'function') {
                    const zoomUrl = $img.data('large_image') || $img.attr('src');
                    $mainLink.attr('href', zoomUrl);
                    $mainImg.trigger('zoom.destroy');
                    $mainImg.zoom({
                        url: zoomUrl,
                        touch: true,
                        on: 'click',
                        duration: 200
                    });
                }
                
                // Fade in new image
                $mainImg.css('opacity', 1);
            }, 200);
            
            // Update main image container
            $mainImage.attr('data-current-index', $thumb.data('index'));
        }
        
        // Center thumbnail in container
        function centerThumbnail($thumb) {
            if (!$thumb.length) return;
            
            const containerWidth = $thumbContainer.width();
            const thumbOffset = $thumb.position().left;
            const thumbWidth = $thumb.outerWidth();
            const scrollLeft = thumbOffset - (containerWidth / 2) + (thumbWidth / 2);
            
            $thumbContainer.stop().animate({
                scrollLeft: scrollLeft
            }, 300);
        }
        
        // Handle touch events for mobile swipe
        let touchStartX = 0;
        let touchEndX = 0;
        
        $gallery.on('touchstart', function(e) {
            touchStartX = e.originalEvent.touches[0].clientX;
        });
        
        $gallery.on('touchend', function(e) {
            if (!touchStartX) return;
            
            touchEndX = e.originalEvent.changedTouches[0].clientX;
            handleSwipe();
            touchStartX = 0;
            touchEndX = 0;
        });
        
        function handleSwipe() {
            const swipeThreshold = 50;
            const swipeDistance = touchEndX - touchStartX;
            
            if (Math.abs(swipeDistance) < swipeThreshold) return;
            
            const $active = $gallery.find('.thumbnail-item.active');
            const currentIndex = $active.data('index');
            
            if (swipeDistance < 0 && currentIndex < $thumbnails.length - 1) {
                // Swipe left - go to next
                const $nextThumb = $thumbnails.eq(currentIndex + 1);
                updateActiveThumbnail($nextThumb);
                updateMainImage($nextThumb);
            } else if (swipeDistance > 0 && currentIndex > 0) {
                // Swipe right - go to previous
                const $prevThumb = $thumbnails.eq(currentIndex - 1);
                updateActiveThumbnail($prevThumb);
                updateMainImage($prevThumb);
            }
        }
    }
    
    // Handle window resize
    let resizeTimer;
    $(window).on('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            const $active = $('.woocommerce-product-gallery').find('.thumbnail-item.active');
            if ($active.length) {
                centerThumbnail($active);
            }
        }, 250);
    });
    
})(jQuery);
