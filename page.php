<?php
/**
 * The template for displaying pages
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
                </header>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <?php
                comments_template();
                endwhile; // end of the loop.
                ?>
            </article>
    </div>
</section>

<?php
get_footer();
