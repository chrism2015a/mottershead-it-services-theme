<?php
/**
 * The template for displaying the 404 template
 *
 * @package Mottershead_IT_Services
 */

get_header();
?>

<section class="section">
    <div class="container text-center">
        <h1><?php esc_html_e( 'Page Not Found', 'mottershead' ); ?></h1>
        <p><?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'mottershead' ); ?></p>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary">
            <?php esc_html_e( 'Return Home', 'mottershead' ); ?>
        </a>
    </div>
</section>

<?php
get_footer();
