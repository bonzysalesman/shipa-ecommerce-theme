<?php
/**
 * @package Glauss
 * @since Glauss 1.0
 * 
 */
?>


<?php if (get_the_author_meta('description')) : ?>
    <div class="author-bio clearfix">
        <div class="bio-avatar"><?php echo get_avatar(get_the_author_meta('user_email'), '100');?></div>
        <h2 class="bio-name"><?php esc_html(the_author_meta('display_name')); ?></h2>
        <p class="bio-desc"><?php esc_textarea(the_author_meta('description')); ?></p>
    </div>
<?php endif; ?>