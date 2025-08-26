<?php
/**
 * Template Name: Hawker Landing Page 
 * The template for the hawker landing page.
 *
 * @package Glauss
 * @since Glauss 1.0
 */

get_header(); ?>    

<div id="primary" class="content-area-with-title">
	<?php if ( have_posts() ) :  while ( have_posts() ) : the_post(); ?>
	<?php get_template_part( 'loop/content', 'title' ); ?>
	<?php endwhile; ?>
	<?php endif; ?>
</div> 
<section style="background: url('<?php bloginfo('url'); ?>/images/about_bg-1.png') no-repeat top center rgba(124, 124, 124, 0.184); padding: 20px 0;">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
            <div style="background: rgba(124, 124, 124, 0.0841); min-height: 480px;">
                
                <p style="color: #ff6633; font-weight: 900; font-size: 2.6em;">GROW. LEARN. REACH</p>
                <h4 style="color: #FFF; font-size: 2.4em;">Join a Growing Community of Like-minded producers like yourself - and a vibrant, thriving market that's looking for your product. </h4>
                <div style="">
                <div style="padding: 30px 20px; margin-top: 50px;">
                            
                             <div class="row">
                                <div class="col-md-5">
                                    <div style="background-color: #FF6633; color: #E90F0F; border-radius: 20px; display: inline-block; padding: 10px 15px; text-transform: uppercase;">
                                        <a href="http://localhost:8888/sh/start-selling/" style="color: #FFF;">Start Selling</a>
                                    </div>
                                </div>
                               
                            </div>
                        </div>
                </div>
            </div>
            </div>
    
        </div>
    </div>
</section>
<div class="section section-about-us" style="background: #FFFFFF; min-height: 200px; margin: 20px 0; padding: 20px;">
    <div class="container">
        <div class="row">
            <div class="col-md-2">&nbsp;</div>
            <div class="col-md-8">
                <h1 style="text-align: center; color: #33CCFF; text-transform: uppercase;">WELCOME TO STREETHAWKER</h1>
                <p style="color: #282828; font-size: 1.1em; text-align: center;">StreetHawker is a (vibrant) e-commerce platform designed and built for black industrialists. With StreetHawker, makers, crafters and producers can automate and simplify the selling process so that they can focus on what they do best.</p>
            </div>
            <div class="col-md-2">&nbsp;</div>
        </div>
        <div class="clear">&nbsp;</div>
		<div class="row">      
			<div class="col-md-3">
                <div>
                    <img src="http://localhost:8888/sh/images/street_hawker-02.png" class="img-responsive" style="border: 1px solid #EEE;">
                    <div style="background: #FFF;">
                        <h4><a href="http://localhost:8888/sh/members/admin/profile/">Merchant One</a></h4>
                        <p>
                            This is a summarry of this merchant.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div>
                    <img src="http://localhost:8888/sh/images/street_hawker-01.png" class="img-responsive" style="border: 1px solid #EEE;">
                    <div style="background: #FFF;">
                        <h4><a href="http://localhost:8888/sh/members/admin/profile/">Merchant One</a></h4>
                        <p>
                            This is a summarry of this merchant.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div>
                    <img src="http://localhost:8888/sh/images/street_hawker-01.png" class="img-responsive" style="border: 1px solid #EEE;">
                    <div style="background: #FFF;">
                        <h4><a href="http://localhost:8888/sh/members/admin/profile/">Merchant One</a></h4>
                        <p>
                            This is a summarry of this merchant.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div>
                    <img src="http://localhost:8888/sh/images/street_hawker-02.png" class="img-responsive" style="border: 1px solid #EEE;">
                    <div style="background: #FFF;">
                        <h4><a href="http://localhost:8888/sh/members/admin/profile/">Merchant One</a></h4>
                        <p>
                            This is a summarry of this merchant.
                        </p>
                    </div>
                </div>
			</div>
		</div>
	</div>
</div>

<section style="background: rgba(255, 255, 255, 0.841); min-height: 440px; padding: 40px 0;">
    <div class="container">
      
        <div class="row">
        <h1 style="text-align: center; color: #33CCFF; text-transform: uppercase;">POWERFUL TOOLS</h1>
                <h3 style="font-family: 'Source Sans Pro' ; font-weight: 900; text-align: center;">AT YOUR FINGERTIPS</h3>
                <h4 style="color: #888; text-align: center;"> Automate and simplify the selling process with simple and powerful tools - so that you can focus on what you do best. </h4>
                
            <div class="col-md-3">
            <img src="http://localhost:8888/sh/images/config_x.png" style="border-radius: 50%; max-width: 200px; height: auto; margin: 0 auto; text-align: center;"> <h4 style="text-align: center;">Quickly Setup Your Store</h4>
                        <p style="text-align: center;">Set up your online store in three easy step. Start selling and receive payments immediately. 
                        </p>
            </div>
            <div class="col-md-3">
            <img src="http://localhost:8888/sh/images/global_x.png" style="border-radius: 50%; max-width: 200px; height: auto; margin: 0 auto; text-align: center;"> <h4 style="text-align: center;">Access A Global Marketplace</h4>
                        <p style="text-align: center;">Access and benefit from being a part of a growing and thriving global community.</p>
                   
            </div>
            <div class="col-md-3">
            <img src="http://localhost:8888/sh/images/group_x.png" style="border-radius: 50%; max-width: 200px; height: auto; margin: 0 auto; text-align: center;"><h4 style="text-align: center;">Learn From Peers</h4>
                        <p style="text-align: center;">Learn from a like-minded community of peers with a passion for growing innovative black businesses.</p>
                    
            </div>
            <div class="col-md-3">
            <img src="http://localhost:8888/sh/images/payments_x.png" style="border-radius: 50%; max-width: 200px; height: auto; margin: 0 auto; text-align: center;">
                <h4 style="text-align: center;">Receive Payments Immediately</h4>
                        <p style="text-align: center;">Our secure platform ensures hat your money gets to you a soon as you make a sale.</p>
                    
            </div>
        </div>
    </div>
</section>
<section style="background: url('<?php bloginfo('url'); ?>/images/macbook_bg.png') no-repeat top left; min-height: 440px;">
    <div class="container">
        <div class="row">
            <div class="col-md-6">

            </div>
            <div class="col-md-6">
            <div style="background: rgba(124, 124, 124, 0.0841); min-height: 400px; padding: 30px;">
                
                <h1 style="color: #ff6633; font-weight: 900; font-size: 2.6em;">TAKE THE NEXT STEP</h1>
                <p style="color: #8F8F8F; font-size: 1.4em;">
                1. Register to Start Selling
                <br />2. Get An Automated Store 
                <br />3. Start Receiving Payments Immediately </p>
                <div style="">
                <div style="margin-top: 50px;">
                            
                             <div class="row">
                                <div class="col-md-5">
                                    <div style="background-color: #FF6633; color: #E90F0F; border-radius: 20px; display: inline-block; padding: 10px 15px; text-transform: uppercase;">
                                        <a href="http://localhost:8888/sh/start-selling/" style="color: #FFF;">Start Now!</a>
                                    </div>
                                </div>
                               
                            </div>
                        </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</section>
<div id="footer_" style="background: #f8f8f8; padding: 40px;">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h4 style="color: initial; font-family: 'Fairview'; font-size: 3em; text-align: center;">Subscribe to Our Newsletter</h4>
                        <p class="lead" style="text-align: center;">And receive daily updates in your inbox.</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-2">
                        
                    </div>
                    <div class="col-md-8">
                        <div style="padding: 10px">
                            <!--
                            <img src="http://localhost:4444/NED/wp-content/themes/kolla-theme/assets/images/alter-natives.png" class="img-responsive">
                            <p class="padded">Artillektualz is a blog that exists to connect thinkers (intellects) and doers (artists)....</p>
                            -->
                            
                            <form role="search" method="get" class="search-form form-inline" action="http://localhost:4444/NED/" style="background: #3CF; border: 2px solid #33CCFF; border-radius: 20px;">
                                <div class="form-group">
                                    <input class="search-field form-control" placeholder="Email..." value="" name="s" title="Search for:" type="search" style="min-height: 50px; width: 440px; margin: 10px; border: none;">
                                    <input class="search-submit btn btn-default" value="Subscribe" style="background: #33ccff; border-color: transparent; color: #FFF; font-family: 'Source Sans Pro'; font-weight: 800; font-size: 1.024em;" type="submit">
                                </div>
                            </form>
                            
                            
                        </div>
                    </div>
                    <div class="col-md-2">
                        
                    </div>
                </div>
                <div class="clear">&nbsp;</div>
            </div>
    </div>

<?php get_footer(); ?>