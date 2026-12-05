<?php
/**
 * Template part for displaying no results
 *
 * @package Mottershead_IT_Services
 */
?>

<section class="no-results not-found">
    <div class="container">
        <header class="page-header">
            <h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'mottershead' ); ?></h1>
        </header>

        <div class="page-content">
            <?php if ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
                <p>
                    <?php
                    printf(
                        wp_kses(
                            __( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'mottershead' ),
                            array( 'a' => array( 'href' => array() ) )
                        ),
                        esc_url( admin_url( 'post-new.php' ) )
                    );
                    ?>
                </p>
            <?php elseif ( is_search() ) : ?>
                <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with different keywords.', 'mottershead' ); ?></p>
                <?php get_search_form(); ?>
            <?php else : ?>
                <p><?php esc_html_e( 'It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'mottershead' ); ?></p>
                <?php get_search_form(); ?>
            <?php endif; ?>
        </div>
    </div>
</section>
