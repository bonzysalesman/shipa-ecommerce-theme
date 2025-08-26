<?php
/**
 * The template for displaying the homepage.
 *
 * This is the template that displays the SHIPA homepage.
 *
 * @package Glauss
 * @since Glauss 1.0
 */

get_header(); 
?>

<main>
    <section id="hero" class="hero-section">
        <div class="hero-content text-center">
            <h1 class="text-white">The Future of Streetwear is Here</h1>
            <p class="subheading text-white">Discover exclusive drops from global and local creators.</p>
            <button class="btn btn-lg cta-button">Shop the Drop</button>
        </div>
    </section>

    <div class="py-5" style="display: block;clear: both;height: 80px;">&nbsp;</div>

    <section id="new-arrivals" class="py-5">
        <div class="container">
            <h2 class="text-center section-heading">New Arrivals</h2>
            <div class="row">
                <!-- Product Card 1 -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/product/hoodie.jpg');"></div>
                        <div class="card-body">
                            <h5 class="card-title">Urban Canvas Hoodie</h5>
                            <p class="card-text product-price">M 1,200.00</p>
                            <button class="btn btn-outline-dark btn-sm quick-add-btn">Quick Add</button>
                        </div>
                    </div>
                </div>
                <!-- Product Card 2 -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/product/pants.jpg');"></div>
                        <div class="card-body">
                            <h5 class="card-title">Reflective Tech Joggers</h5>
                            <p class="card-text product-price">M 950.00</p>
                            <button class="btn btn-outline-dark btn-sm quick-add-btn">Quick Add</button>
                        </div>
                    </div>
                </div>
                <!-- Product Card 3 -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/product/tshirt.png'); background-color: #FFF;"></div>
                        <div class="card-body">
                            <h5 class="card-title">Mono Chrome Tee</h5>
                            <p class="card-text product-price">M 450.00</p>
                            <button class="btn btn-outline-dark btn-sm quick-add-btn">Quick Add</button>
                        </div>
                    </div>
                </div>
                <!-- Product Card 4 -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/product/caps.jpg');"></div>
                        <div class="card-body">
                            <h5 class="card-title">Stealth Cap</h5>
                            <p class="card-text product-price">M 300.00</p>
                            <button class="btn btn-outline-dark btn-sm quick-add-btn">Quick Add</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-4" style="display: block;clear: both;height: 60px;">&nbsp;</div>

    <section id="store-categories" class="py-5">
        <div class="container">
            <h2 class="text-center section-heading">Explore Our Store</h2>
            <div class="row">
                <!-- Category Card 1 -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <a href="#" class="category-card-link-v2">
                        <div class="category-card-v2">
                            <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1551028719-00167b16eac5?ixlib=rb-4.0.3&auto=format&fit=crop&w=870&q=80');"></div>
                            <div class="category-overlay">
                                <h3 class="category-title-v2">Apparel</h3>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Category Card 2 -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <a href="#" class="category-card-link-v2">
                        <div class="category-card-v2">
                            <div class="category-image" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/footwear.png');"></div>
                            <div class="category-overlay">
                                <h3 class="category-title-v2">Footwear</h3>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Category Card 3 -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <a href="#" class="category-card-link-v2">
                        <div class="category-card-v2">
                            <div class="category-image" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/accessories.jpg');"></div>
                            <div class="category-overlay">
                                <h3 class="category-title-v2">Accessories</h3>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Category Card 4 -->
                <div class="col-md-6 col-lg-3 mb-4">
                    <a href="#" class="category-card-link-v2">
                        <div class="category-card-v2">
                            <div class="category-image" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/cap-black.jpg');"></div>
                            <div class="category-overlay">
                                <h3 class="category-title-v2">Headwear</h3>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="py-4" style="display: block;clear: both;height: 60px;">&nbsp;</div>

    <!-- Featured Brands Section -->
    <section id="featured-brands" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 section-heading">Shop By Brand</h2>
            <div class="row align-items-center justify-content-center">
                <!-- Brand Logo 1 -->
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4 text-center">
                    <div class="brand-logo-placeholder"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/brands/BABA-GANOUSH.jpg" style="max-width: 100%;" /></div>
                </div>
                <!-- Brand Logo 2 -->
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4 text-center">
                    <div class="brand-logo-placeholder"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/brands/Ridic-Client.png" style="max-width: 100%;" /></div>
                </div>
                <!-- Brand Logo 3 -->
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4 text-center">
                    <div class="brand-logo-placeholder"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/brands/Cav-De-Combo-Client.png" style="max-width: 100%;" /></div>
                </div>
                <!-- Brand Logo 4 -->
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4 text-center">
                    <div class="brand-logo-placeholder"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/brands/bonono-1-1.png" style="max-width: 100%;" /></div>
                </div>
                <!-- Brand Logo 5 -->
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4 text-center">
                    <div class="brand-logo-placeholder"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/brands/Sqo-Syndicate-logo-Black-1.png" style="max-width: 100%;" /></div>
                </div>
                <!-- Brand Logo 6 -->
                <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-4 text-center">
                    <div class="brand-logo-placeholder"><img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/images/brands/Ifrikiya.jpg" style="max-width: 100%;" /></div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-4" style="display: block;clear: both;height: 60px;">&nbsp;</div>

    <!-- Explore Collections Section -->
    <section id="home-collections" class="py-5">
        <div class="container">
            <h2 class="text-center section-heading">Explore Collections</h2>
            <div class="row">
                <!-- Large Collection Card -->
                <div class="col-lg-6 mb-4">
                    <a href="#" class="collection-card-link-v2">
                        <div class="collection-card-v2 collection-card-large">
                            <div class="collection-image" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/1881.png');"></div>
                            <div class="collection-overlay-v2">
                                <div class="collection-content">
                                    <h3 class="collection-title-v2">Limited Edition Drops</h3>
                                    <p class="collection-tagline">Exclusive pieces, once they're gone, they're gone.</p>
                                    <span class="collection-cta">Shop Now →</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Smaller Collection Cards Column -->
                <div class="col-lg-6">
                    <div class="row">
                        <!-- Small Card 1 -->
                        <div class="col-12 mb-4">
                            <a href="#" class="collection-card-link-v2">
                                <div class="collection-card-v2 collection-card-small">
                                    <div class="collection-image" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/5.jpg');"></div>
                                    <div class="collection-overlay-v2">
                                        <div class="collection-content">
                                            <h3 class="collection-title-v2">Urban Essentials</h3>
                                            <p class="collection-tagline">The city-proof foundation of your wardrobe.</p>
                                            <span class="collection-cta">Discover →</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- Small Card 2 -->
                        <div class="col-12 mb-4">
                            <a href="#" class="collection-card-link-v2">
                                <div class="collection-card-v2 collection-card-small">
                                    <div class="collection-image" style="background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/assets/images/1234.png');"></div>
                                    <div class="collection-overlay-v2">
                                        <div class="collection-content">
                                            <h3 class="collection-title-v2">Summer Vibes</h3>
                                            <p class="collection-tagline">Lightweight fabrics for warm days and hot nights.</p>
                                            <span class="collection-cta">Explore →</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-4" style="display: block;clear: both;height: 60px;">&nbsp;</div>

    <section id="blog-highlights" class="py-5">
        <div class="container">
            <h2 class="text-center mb-5 section-heading">From The Blog</h2>
            <div class="row">
                <!-- Blog Post Preview 1 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="blog-post-card">
                        <div class="blog-post-image-placeholder">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/streetwear.png" style="max-width: 100%;" alt="Streetwear Blog Post">
                        </div>
                        <div class="card-body">
                            <h5 class="blog-post-title card-title">The Rise of Lesotho Streetwear</h5>
                            <p class="blog-post-snippet card-text text-muted">A look into the vibrant local scene and the creators shaping its future...</p>
                            <a href="#" class="btn btn-sm btn-outline-dark">Read More</a>
                        </div>
                    </div>
                </div>
                <!-- Blog Post Preview 2 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="blog-post-card">
                        <div class="blog-post-image-placeholder">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/1.png" style="max-width: 100%;" alt="Sneaker Care Blog Post">
                        </div>
                        <div class="card-body">
                            <h5 class="blog-post-title card-title">Sneaker Care 101: Keep 'Em Fresh</h5>
                            <p class="blog-post-snippet card-text text-muted">Our top tips and tricks for maintaining your prized sneaker collection...</p>
                            <a href="#" class="btn btn-sm btn-outline-dark">Read More</a>
                        </div>
                    </div>
                </div>
                <!-- Blog Post Preview 3 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="blog-post-card">
                        <div class="blog-post-image-placeholder">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/joachim.png" style="max-width: 100%;" alt="Designer Interview Blog Post">
                        </div>
                        <div class="card-body">
                            <h5 class="blog-post-title card-title">Exclusive Interview: Local Designer Spotlight</h5>
                            <p class="blog-post-snippet card-text text-muted">We chat with one of Lesotho's hottest designers about their journey and inspiration...</p>
                            <a href="#" class="btn btn-sm btn-outline-dark">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="py-4" style="display: block;clear: both;height: 60px;">&nbsp;</div>

    <!-- Newsletter Signup Section -->
    <section id="newsletter-signup" class="py-5 text-center">
        <div class="container">
            <h2 class="section-heading mb-3">Join the Movement</h2>
            <p class="lead mb-4">Get early access to drops, exclusive deals, and insider news.</p>
            <form class="row justify-content-center align-items-center g-2">
                <div class="col-md-6 col-lg-4">
                    <label for="emailSignup" class="visually-hidden">Email address</label>
                    <input type="email" class="form-control form-control-lg newsletter-input" id="emailSignup" placeholder="Enter your email">
                </div>
                <div class="col-md-auto">
                    <button type="submit" class="btn btn-lg newsletter-submit-btn">Subscribe</button>
                </div>
            </form>
        </div>
    </section>
</main>

<!-- WhatsApp Chat Bubble -->
<div id="chat-bubble">
    <i class="fab fa-whatsapp"></i>
</div>

<?php get_footer(); ?>
