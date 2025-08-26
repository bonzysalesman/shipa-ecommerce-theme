<?php
/**
 * @package Glauss
 * @since Glauss 1.0
 */
?>

<div id="sub-header" style="background: transparent url(<?php echo bloginfo('url'); ?>/images/header_white.png') no-repeat top center;">
    <div class="container clearfix">
        <div class="row">
            <div class="col-md-12">
				<div class="subheader-container">
					<?php glauss_page_title(); ?>
				</div>
            </div>
        </div>
    </div>
</div>

<div class="row-full">
<?php glauss_breadcrumb(); ?>
</div>
