<?php
/**
 * The main template file
 *
 * @package Mottershead_IT_Services
 */

get_header();
?>

<div class="container">
    <?php if ( have_posts() ) : ?>
        
        <?php if ( is_home() && ! is_front_page() ) : ?>
            <header class="page-header">
                <h1><?php single_post_title(); ?></h1>
            </header>
        <?php endif; ?>

        <div class="blog-grid">
            <?php
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail( 'large', array( 'class' => 'blog-image' ) ); ?>
                        </a>
                    <?php endif; ?>
                    
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span class="post-date">
                                <?php echo esc_html( get_the_date() ); ?>
                            </span>
                            <span class="post-author">
                                <?php echo esc_html( get_the_author() ); ?>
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
        
        <?php get_template_part( 'template-parts/sections/none' ); ?>

    <?php endif; ?>
</div>

<?php
get_footer();
