</main><!-- #main -->

<footer class="site-footer" id="colophon">
    <div class="container">
        <div class="footer-grid">
            <!-- Column 1: About -->
            <div class="footer-col">
                <h3><?php bloginfo( 'name' ); ?></h3>
                <p>Providing expert IT solutions to help your business succeed in the digital age. We're committed to delivering innovative, reliable, and secure technology services.</p>
            </div>

            <!-- Column 2: Quick Links -->
            <div class="footer-col">
                <h3><?php esc_html_e( 'Quick Links', 'mottershead' ); ?></h3>
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'mottershead' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'About Us', 'mottershead' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/services' ) ); ?>"><?php esc_html_e( 'Services', 'mottershead' ); ?></a></li>
                    <li><a href="<?php echo esc_url( home_url( '/contact' ) ); ?>"><?php esc_html_e( 'Contact', 'mottershead' ); ?></a></li>
                </ul>
            </div>

            <!-- Column 3: Services -->
            <div class="footer-col">
                <h3><?php esc_html_e( 'Services', 'mottershead' ); ?></h3>
                <ul class="footer-links">
                    <li><a href="#"><?php esc_html_e( 'Managed IT', 'mottershead' ); ?></a></li>
                    <li><a href="#"><?php esc_html_e( 'Cybersecurity', 'mottershead' ); ?></a></li>
                    <li><a href="#"><?php esc_html_e( 'Cloud Solutions', 'mottershead' ); ?></a></li>
                    <li><a href="#"><?php esc_html_e( 'IT Consulting', 'mottershead' ); ?></a></li>
                </ul>
            </div>

            <!-- Column 4: Contact Info -->
            <div class="footer-col">
                <h3><?php esc_html_e( 'Contact Us', 'mottershead' ); ?></h3>
                <ul class="footer-links">
                    <li>
                        <a href="mailto:info@mottershead.co.uk">
                            <span class="contact-icon">✉</span>
                            info@mottershead.co.uk
                        </a>
                    </li>
                    <li>
                        <a href="tel:+441234567890">
                            <span class="contact-icon">☎</span>
                            +44 123 456 7890
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>&copy; <?php echo date( 'Y' ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'mottershead' ); ?></p>
            
            <div class="social-links">
                <?php if ( get_theme_mod( 'mottershead_facebook' ) ) : ?>
                    <a href="<?php echo esc_url( get_theme_mod( 'mottershead_facebook' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <span>f</span>
                    </a>
                <?php endif; ?>
                
                <?php if ( get_theme_mod( 'mottershead_linkedin' ) ) : ?>
                    <a href="<?php echo esc_url( get_theme_mod( 'mottershead_linkedin' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                        <span>in</span>
                    </a>
                <?php endif; ?>
                
                <?php if ( get_theme_mod( 'mottershead_twitter' ) ) : ?>
                    <a href="<?php echo esc_url( get_theme_mod( 'mottershead_twitter' ) ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                        <span>𝕏</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
