<?php
/**
 * Template part for displaying results in the search loop
 *
 * @package Mottershead_IT_Services
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <a href="<?php the_permalink(); ?>">
            <?php the_post_thumbnail( 'medium', array( 'class' => 'blog-image' ) ); ?>
        </a>
    <?php endif; ?>

    <div class="blog-content">
        <header class="entry-header">
            <h3>
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h3>

            <div class="blog-meta">
                <span class="post-date">
                    <?php echo esc_html( get_the_date() ); ?>
                </span>
            </div>
        </header>

        <div class="entry-content">
            <p class="blog-excerpt">
                <?php the_excerpt(); ?>
            </p>
            <a href="<?php the_permalink(); ?>" class="read-more">
                <?php esc_html_e( 'Read More', 'mottershead' ); ?> →
            </a>
        </div>
    </div>
</article>
