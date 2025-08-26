<?php
/**
 * The top header area including text, phone, link and socials
 *
 * @package Glauss
 * @since Glauss 1.0
 */
?>
<div id="top-bar"> 
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="subnav-contact">
                    <?php $phone_text = glauss_get_option('phone_text');
                    if (!empty ($phone_text) && glauss_get_option('phone_text')) { ?>
                    <div class="phone-contact">
                        <i class="fa fa-phone"></i> 
						<a href="#!">
							<?php echo ( esc_html( glauss_get_option ('phone_text') ) );?>
						</a>
					</div> 
                    <?php } ?>
					
                    <?php $email_text = glauss_get_option('email_text');
                    if (!empty ($email_text) && glauss_get_option('email_text')) { ?>
                    <div class="email-contact">
                        <i class="fa fa-envelope"></i>
						<a href="mailto:<?php echo ( esc_html( glauss_get_option ('email_text') ) );?>"><?php echo ( esc_html( glauss_get_option ('email_text') ) );?>
						</a> 
                    </div>
					
                    <?php } ?>
                    
					 
                </div><!-- header-contact -->
             </div>
           
            <div class="col-md-6 col-sm-6 col-xs-12 loginmember">
				<div class="subnav-contact">
					<?php if ( is_user_logged_in() ) { ?>
						<li><a href="<?php echo esc_url( wp_logout_url() ); ?>"><i class="fa fa-power-off" aria-hidden="true"></i><?php esc_html_e( 'Logout', 'glauss' ); ?></a></li>
					<?php } else { ?>
						<ul>
							<li><a href="<?php echo esc_url( wp_login_url() ); ?>"><i class="fa fa-sign-in" aria-hidden="true"></i><?php esc_html_e( 'Log In', 'glauss' ); ?></a></li>
							<li><span><?php esc_html_e( '/', 'glauss' ); ?> </span></li>
							<li><a href="<?php echo esc_url( wp_registration_url() ); ?>"><i class="fa fa-user-plus" aria-hidden="true"></i><?php esc_html_e( 'Register', 'glauss' ); ?></a></li>
						</ul>
					<?php } ?>
				 </div> 
				 	<div class="subnav-contact lang-before">
						<i class="fa fa-globe" aria-hidden="true"></i> <?php echo wp_kses_post(glauss_get_option('language_code_top')); ?>
					
					</div>
          
			</div>
            
        </div> <!-- row-fouid -->
    </div> <!-- .container -->
</div> <!-- top-bar -->
