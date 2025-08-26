<?php
/**
 * The template for displaying search forms in Glauss
 *
 * @package Glauss
 * @since Glauss 1.0
 */

// Check if enhanced search is available
if (class_exists('GlaussChild\Search\SearchEnhancement')) {
    // Use enhanced search form
    echo do_shortcode('[enhanced_search_form show_filters="true" show_sorting="true"]');
} else {
    // Fallback to basic search form
    ?>
    <form method="get" id="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
        <label for="s" class="assistive-text"><?php _e( 'Search', 'glauss' ); ?></label>
        <input type="text" class="field" name="s" id="s" placeholder="<?php esc_attr_e( 'Search &hellip;', 'glauss' ); ?>" />
        <input type="submit" class="submit" name="submit" id="searchsubmit" value="<?php esc_attr_e( 'Search', 'glauss' ); ?>" />
    </form>
    <?php
}
