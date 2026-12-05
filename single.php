<?php
/**
 * The template for displaying single posts
 *
 * @package Mottershead_IT_Services
 */

get_header();
?>

<section class="section">
    <div class="container">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                    
                    <div class="blog-meta">
                        <span class="post-date">
                            <?php echo esc_html( get_the_date() ); ?>
                        </span>
                        <span class="post-author">
                            <?php echo esc_html( get_the_author() ); ?>
                        </span>
                        <?php if ( has_category() ) : ?>
                            <span class="post-category">
                                <?php echo esc_html( get_the_category_list( ', ' ) ); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="entry-thumbnail">
                        <?php the_post_thumbnail( 'large', array( 'class' => 'entry-featured-image' ) ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php the_content(); ?>
                    
                    <?php
                    wp_link_pages( array(
                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'mottershead' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>

                <footer class="entry-footer">
                    <?php
                    $tags_list = get_the_tag_list( '', ', ' );
                    if ( $tags_list ) :
                        ?>
                        <div class="entry-tags">
                            <?php echo esc_html( $tags_list ); ?>
                        </div>
                    <?php endif; ?>
                </footer>
            </article>

            <?php
            // Post navigation
            the_post_navigation( array(
                'prev_text' => '<span class="nav-label">' . esc_html__( 'Previous', 'mottershead' ) . '</span><span class="nav-title">%title</span>',
                'next_text' => '<span class="nav-label">' . esc_html__( 'Next', 'mottershead' ) . '</span><span class="nav-title">%title</span>',
            ) );

            // Comments template
            if ( comments_open() || get_comments_number() ) :
                comments_template();
            endif;

            endwhile; // end of the loop.
            ?>
    </div>
</section>

<?php
get_footer();
