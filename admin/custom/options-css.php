<?php
/**
 * Child theme options CSS overrides
 * Fixes array offset warnings by adding proper checks
 */

// Get theme options with proper defaults
function glauss_child_get_safe_option($option, $default = '') {
    $value = glauss_get_option($option, $default);
    return $value ?: $default;
}

// Get media option with proper defaults
function glauss_child_get_safe_media($option, $default = '') {
    $media = glauss_get_option($option, array('url' => $default));
    return is_array($media) && !empty($media['url']) ? $media['url'] : $default;
}

// Get background style with proper defaults
function glauss_child_get_bg_style($option, $default = array()) {
    $style = glauss_get_option($option, $default);
    if (!is_array($style)) {
        $style = $default;
    }
    return wp_parse_args($style, array(
        'background-color' => '',
        'background-repeat' => 'no-repeat',
        'background-size' => 'auto',
        'background-attachment' => 'scroll',
        'background-position' => 'center center'
    ));
}

// Get font with proper defaults
function glauss_child_get_font($option, $default = array()) {
    $font = glauss_get_option($option, $default);
    if (!is_array($font)) {
        $font = $default;
    }
    return wp_parse_args($font, array(
        'font-family' => 'Arial, sans-serif',
        'font-weight' => '400',
        'font-size' => '14px',
        'color' => '#333333'
    ));
}

// Get theme options with safe defaults
$main_font = glauss_child_get_font('main_font');
$h1_font = glauss_child_get_font('h1_font');
$h2_font = glauss_child_get_font('h2_font');
$h3_font = glauss_child_get_font('h3_font');
$h4_font = glauss_child_get_font('h4_font');
$h5_font = glauss_child_get_font('h5_font');
$h6_font = glauss_child_get_font('h6_font');
$nav_font = glauss_child_get_font('nav_font');

// Get colors with safe defaults
$menu_bg_style = glauss_child_get_bg_style('menu_bg_style');
$menu_bg_img = glauss_child_get_safe_media('menu_bg_img');

// Add your custom CSS rules below with proper checks
?>

#site-nav.transparent {
    background: <?php echo esc_attr($menu_bg_style['background-color']); ?>;
}

#site-nav {
    <?php if (!empty($menu_bg_img)): ?>
    background-image: url('<?php echo esc_url($menu_bg_img); ?>');
    background-repeat: <?php echo esc_attr($menu_bg_style['background-repeat']); ?>;
    background-size: <?php echo esc_attr($menu_bg_style['background-size']); ?>;
    background-attachment: <?php echo esc_attr($menu_bg_style['background-attachment']); ?>;
    background-position: <?php echo esc_attr($menu_bg_style['background-position']); ?>;
    <?php else: ?>
    background-color: <?php echo esc_attr($menu_bg_style['background-color']); ?>;
    <?php endif; ?>
    color: <?php echo esc_attr($main_font['color']); ?>;
    font-weight: <?php echo esc_attr($main_font['font-weight']); ?>;
    font-size: <?php echo esc_attr($main_font['font-size']); ?>;
}

/* Add other CSS rules with proper checks */
#top-bar small {
    color: <?php echo esc_attr(glauss_child_get_safe_option('a_color_header_txt', '#ffffff')); ?>;
}

/* Add more CSS rules as needed */
