<?php
/**
 * Template part for displaying posts
 *
 * @package Mottershead_IT_Services
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <a href="<?php the_permalink(); ?>" class="post-thumbnail">
            <?php the_post_thumbnail( 'medium', array( 'class' => 'blog-image' ) ); ?>
        </a>
    <?php endif; ?>

    <div class="blog-content">
        <header class="entry-header">
            <?php
            if ( is_singular() ) :
                the_title( '<h1 class="entry-title">', '</h1>' );
            else :
                the_title( '<h3><a href="' . esc_url( get_permalink() ) . '">', '</a></h3>' );
            endif;

            if ( in_array( get_post_type(), array( 'post', 'attachment' ), true ) ) :
                ?>
                <div class="blog-meta">
                    <span class="post-date">
                        <?php echo esc_html( get_the_date() ); ?>
                    </span>
                    <?php if ( has_category() ) : ?>
                        <span class="post-category">
                            <?php echo esc_html( get_the_category_list( ', ' ) ); ?>
                        </span>
                    <?php endif; ?>
                </div>
                <?php
            endif;
            ?>
        </header>

        <?php if ( is_singular() ) : ?>
            <div class="entry-content">
                <?php the_content(); ?>
            </div>
        <?php else : ?>
            <div class="entry-content">
                <p class="blog-excerpt">
                    <?php the_excerpt(); ?>
                </p>
                <a href="<?php the_permalink(); ?>" class="read-more">
                    <?php esc_html_e( 'Read More', 'mottershead' ); ?> →
                </a>
            </div>
        <?php endif; ?>
    </div>
</article>
