<?php
/**
 * Review Order Item Customization
 *
 * This template displays customization details for order items on the checkout review page.
 *
 * @package SHIPA Child Theme
 */

defined('ABSPATH') || exit;

// Check if we have customization data
if (!isset($cart_item['product_customization']) || empty($cart_item['product_customization']['customizations'])) {
    return;
}

$customizations = $cart_item['product_customization']['customizations'];
?>

<div class="review-order-item-customization mt-2">
    <div class="customization-summary">
        <?php if (!empty($customizations['colors']) || !empty($customizations['text']) || !empty($customizations['images'])) : ?>
            <small class="customization-label d-block text-muted mb-1"><?php esc_html_e('Customizations:', 'shipa-child'); ?></small>
            
            <?php if (!empty($customizations['colors'])) : ?>
                <div class="customization-colors mb-1">
                    <?php foreach ($customizations['colors'] as $option_name => $color) : ?>
                        <small class="d-inline-flex align-items-center me-2">
                            <span class="color-label"><?php echo esc_html($option_name); ?>:</span>
                            <span class="color-swatch ms-1" style="display:inline-block;width:10px;height:10px;background-color:<?php echo esc_attr($color['hex']); ?>;border-radius:50%;"></span>
                            <span class="color-name ms-1"><?php echo esc_html($color['name']); ?></span>
                        </small>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($customizations['text'])) : ?>
                <div class="customization-texts mb-1">
                    <?php foreach ($customizations['text'] as $field_name => $text) : ?>
                        <small class="d-block">
                            <span class="text-label"><?php echo esc_html($field_name); ?>:</span>
                            <span class="text-content ms-1">"<?php echo esc_html($text['content']); ?>"</span>
                            <?php if (isset($text['font'])) : ?>
                                <span class="text-font text-muted">(<?php echo esc_html($text['font']); ?>)</span>
                            <?php endif; ?>
                        </small>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($customizations['images'])) : ?>
                <div class="customization-images mb-1">
                    <small class="d-block">
                        <?php 
                        $image_count = count($customizations['images']);
                        echo sprintf(
                            _n('%s custom image', '%s custom images', $image_count, 'shipa-child'),
                            number_format_i18n($image_count)
                        );
                        ?>
                    </small>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($customizations['price_adjustments']['total_adjustment']) && $customizations['price_adjustments']['total_adjustment'] > 0) : ?>
                <div class="customization-price">
                    <small class="d-block">
                        <span class="price-label"><?php esc_html_e('Customization Price:', 'shipa-child'); ?></span>
                        <span class="price-value ms-1 text-primary">+<?php echo wc_price($customizations['price_adjustments']['total_adjustment']); ?></span>
                    </small>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>