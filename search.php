<?php
/**
 * The template for displaying search results
 *
 * @package Mottershead_IT_Services
 */

get_header();
?>

<section class="section">
    <div class="container">
        <header class="archive-header">
            <h1>
                <?php
                printf(
                    esc_html__( 'Search Results for: %s', 'mottershead' ),
                    '<span>' . esc_html( get_search_query() ) . '</span>'
                );
                ?>
            </h1>
            <p>
                <?php 
                $count = $wp_query->found_posts;
                printf(
                    _n( 'Found %d result', 'Found %d results', $count, 'mottershead' ),
                    $count
                );
                ?>
            </p>
        </header>

        <?php if ( have_posts() ) : ?>
            <div class="blog-grid">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail( 'medium', array( 'class' => 'blog-image' ) ); ?>
                            </a>
                        <?php endif; ?>
                        
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span class="post-date">
                                    <?php echo esc_html( get_the_date() ); ?>
                                </span>
                            </div>
                            
                            <h3>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>
                            
                            <p class="blog-excerpt">
                                <?php the_excerpt(); ?>
                            </p>
                            
                            <a href="<?php the_permalink(); ?>" class="read-more">
                                <?php esc_html_e( 'Read More', 'mottershead' ); ?> →
                            </a>
                        </div>
                    </article>
                    <?php
                endwhile;
                ?>
            </div>

            <?php the_posts_pagination( array(
                'mid_size'  => 2,
                'prev_text' => __( '← Previous', 'mottershead' ),
                'next_text' => __( 'Next →', 'mottershead' ),
            ) ); ?>

        <?php else : ?>
            
            <div class="text-center" style="padding: var(--spacing-3xl) 0;">
                <h2><?php esc_html_e( 'No Results Found', 'mottershead' ); ?></h2>
                <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with different keywords.', 'mottershead' ); ?></p>
                <?php get_search_form(); ?>
            </div>

        <?php endif; ?>
    </div>
</section>

<?php
get_footer();
