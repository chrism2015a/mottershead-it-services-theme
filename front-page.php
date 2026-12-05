<?php
/**
 * Template Name: Front Page
 * The front page template file
 *
 * @package Mottershead_IT_Services
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero-section" id="hero">
    <div class="container">
        <div class="hero-content animate-fade-in-up">
            <h1><?php echo esc_html( get_theme_mod( 'hero_title', 'Expert IT Solutions for Your Business' ) ); ?></h1>
            <p><?php echo esc_html( get_theme_mod( 'hero_description', 'We provide comprehensive IT services to help your business thrive in the digital age.' ) ); ?></p>
            <div class="hero-cta">
                <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-primary">
                    <?php esc_html_e( 'Get Started', 'mottershead' ); ?>
                </a>
                <a href="<?php echo esc_url( home_url( '/services' ) ); ?>" class="btn btn-secondary">
                    <?php esc_html_e( 'Our Services', 'mottershead' ); ?>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section" id="services">
    <div class="container">
        <div class="section-header animate-fade-in-up">
            <h2><?php esc_html_e( 'Our Services', 'mottershead' ); ?></h2>
            <p><?php esc_html_e( 'Comprehensive IT solutions tailored to your business needs', 'mottershead' ); ?></p>
        </div>
        
        <div class="services-grid">
            <!-- Service 1 -->
            <div class="service-card animate-fade-in-up">
                <div class="service-icon">🛡️</div>
                <h3><?php esc_html_e( 'Managed IT Services', 'mottershead' ); ?></h3>
                <p><?php esc_html_e( 'Proactive IT management to keep your systems running smoothly and securely around the clock.', 'mottershead' ); ?></p>
            </div>

            <!-- Service 2 -->
            <div class="service-card animate-fade-in-up">
                <div class="service-icon">🔒</div>
                <h3><?php esc_html_e( 'Cybersecurity', 'mottershead' ); ?></h3>
                <p><?php esc_html_e( 'Protect your business from cyber threats with our comprehensive security solutions and monitoring.', 'mottershead' ); ?></p>
            </div>

            <!-- Service 3 -->
            <div class="service-card animate-fade-in-up">
                <div class="service-icon">☁️</div>
                <h3><?php esc_html_e( 'Cloud Solutions', 'mottershead' ); ?></h3>
                <p><?php esc_html_e( 'Scale your business with flexible cloud infrastructure, migration, and management services.', 'mottershead' ); ?></p>
            </div>

            <!-- Service 4 -->
            <div class="service-card animate-fade-in-up">
                <div class="service-icon">💻</div>
                <h3><?php esc_html_e( 'IT Consulting', 'mottershead' ); ?></h3>
                <p><?php esc_html_e( 'Strategic technology consulting to align your IT infrastructure with your business goals.', 'mottershead' ); ?></p>
            </div>

            <!-- Service 5 -->
            <div class="service-card animate-fade-in-up">
                <div class="service-icon">🌐</div>
                <h3><?php esc_html_e( 'Network Solutions', 'mottershead' ); ?></h3>
                <p><?php esc_html_e( 'Design, implement, and maintain robust network infrastructure for optimal performance.', 'mottershead' ); ?></p>
            </div>

            <!-- Service 6 -->
            <div class="service-card animate-fade-in-up">
                <div class="service-icon">📞</div>
                <h3><?php esc_html_e( 'Help Desk Support', 'mottershead' ); ?></h3>
                <p><?php esc_html_e( 'Fast, reliable technical support to keep your team productive and minimize downtime.', 'mottershead' ); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section section-gray" id="about">
    <div class="container">
        <div class="about-content">
            <div class="about-text animate-slide-in-left">
                <h2><?php esc_html_e( 'Why Choose Mottershead IT Services?', 'mottershead' ); ?></h2>
                <p><?php esc_html_e( 'With years of experience in the IT industry, we deliver innovative solutions that drive business growth. Our team of certified professionals is dedicated to providing exceptional service and support.', 'mottershead' ); ?></p>
                <p><?php esc_html_e( 'We understand that every business is unique. That\'s why we take a personalized approach to IT, crafting solutions that fit your specific needs and budget.', 'mottershead' ); ?></p>
                
                <div class="about-stats">
                    <div class="stat-item">
                        <span class="stat-number">15+</span>
                        <span class="stat-label"><?php esc_html_e( 'Years Experience', 'mottershead' ); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <span class="stat-label"><?php esc_html_e( 'Clients Served', 'mottershead' ); ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">99.9%</span>
                        <span class="stat-label"><?php esc_html_e( 'Uptime Guarantee', 'mottershead' ); ?></span>
                    </div>
                </div>
            </div>
            
            <div class="about-image animate-slide-in-right">
                <?php if ( get_theme_mod( 'mottershead_about_image' ) ) : ?>
                    <img src="<?php echo esc_url( get_theme_mod( 'mottershead_about_image' ) ); ?>" alt="<?php esc_attr_e( 'Mottershead IT Services team', 'mottershead' ); ?>">
                <?php else : ?>
                    <img src="<?php echo esc_url( MOTTERSHEAD_URI . '/assets/images/about-placeholder.jpg' ); ?>" alt="<?php esc_attr_e( 'Mottershead IT Services team', 'mottershead' ); ?>">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section" id="testimonials">
    <div class="container">
        <div class="section-header animate-fade-in-up">
            <h2><?php esc_html_e( 'What Our Clients Say', 'mottershead' ); ?></h2>
            <p><?php esc_html_e( 'Trusted by businesses across the industry', 'mottershead' ); ?></p>
        </div>
        
        <div class="testimonials-grid">
            <!-- Testimonial 1 -->
            <div class="testimonial-card animate-fade-in-up">
                <p class="testimonial-text">"Mottershead IT Services transformed our infrastructure. Their team is professional, responsive, and truly understands our business needs."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar"></div>
                    <div class="testimonial-info">
                        <h4>Sarah Johnson</h4>
                        <p>CEO, TechStart Ltd</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="testimonial-card animate-fade-in-up">
                <p class="testimonial-text">"Outstanding cybersecurity solutions. They helped us implement robust security measures that protect our data and give our clients confidence."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar"></div>
                    <div class="testimonial-info">
                        <h4>David Mitchell</h4>
                        <p>CTO, DataSecure Inc</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="testimonial-card animate-fade-in-up">
                <p class="testimonial-text">"Their managed IT services have reduced our downtime by 95%. We couldn't ask for better support and reliability."</p>
                <div class="testimonial-author">
                    <div class="testimonial-avatar"></div>
                    <div class="testimonial-info">
                        <h4>Emma Thompson</h4>
                        <p>Operations Director, Global Trade Co</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section" id="cta">
    <div class="container">
        <div class="cta-content animate-fade-in-up">
            <h2><?php esc_html_e( 'Ready to Transform Your IT?', 'mottershead' ); ?></h2>
            <p><?php esc_html_e( 'Get in touch today for a free consultation and discover how we can help your business grow.', 'mottershead' ); ?></p>
            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn btn-secondary">
                <?php esc_html_e( 'Contact Us Today', 'mottershead' ); ?>
            </a>
        </div>
    </div>
</section>

<?php
get_footer();
