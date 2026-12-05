<?php
/**
 * The template for displaying comments
 *
 * @package Mottershead_IT_Services
 */

if ( post_type_supports( get_post_type(), 'comments' ) && comments_open() ) :
    ?>
    <div class="comments-area" id="comments">
        <?php if ( have_comments() ) : ?>
            <h2 class="comments-title">
                <?php
                $comment_count = get_comments_number();
                if ( '1' === $comment_count ) {
                    printf(
                        esc_html__( 'One Response', 'mottershead' ),
                        number_format_i18n( $comment_count )
                    );
                } else {
                    printf(
                        esc_html__( '%s Responses', 'mottershead' ),
                        '<strong>' . number_format_i18n( $comment_count ) . '</strong>'
                    );
                }
                ?>
            </h2>

            <ol class="comment-list">
                <?php
                wp_list_comments( array(
                    'style'      => 'ol',
                    'short_ping' => true,
                    'callback'   => 'mottershead_comment_callback',
                ) );
                ?>
            </ol>

            <?php
            the_comments_pagination( array(
                'before_page_number' => __( 'Page', 'mottershead' ) . ' ',
                'max_pages'          => get_comments_pages(),
            ) );
            ?>
        <?php endif; ?>

        <?php
        comment_form( array(
            'title_reply'        => __( 'Leave a Response', 'mottershead' ),
            'title_reply_to'     => __( 'Leave a Response to %s', 'mottershead' ),
            'cancel_reply_link'  => __( 'Cancel Response', 'mottershead' ),
            'label_submit'       => __( 'Post Response', 'mottershead' ),
            'class_submit'       => 'btn btn-primary',
        ) );
        ?>
    </div>
    <?php
endif;

/**
 * Custom comment callback
 */
function mottershead_comment_callback( $comment, $args, $depth ) {
    $tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
    ?>
    <<?php echo $tag; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( $depth > 1 ? 'comment-child' : 'comment-parent' ); ?>>
        <div class="comment-body">
            <div class="comment-author">
                <?php if ( $args['avatar_size'] != 0 ) : ?>
                    <?php echo get_avatar( $comment, $args['avatar_size'] ); ?>
                <?php endif; ?>
                <div class="comment-author-info">
                    <?php
                    printf(
                        '<cite>%s</cite>',
                        get_comment_author_link( $comment )
                    );
                    ?>
                </div>
            </div>
            <?php if ( $comment->comment_approved == '0' ) : ?>
                <em class="comment-awaiting-moderation">
                    <?php esc_html_e( 'Your comment is awaiting moderation.', 'mottershead' ); ?>
                </em>
                <br>
            <?php endif; ?>
            <div class="comment-meta">
                <a href="<?php echo esc_url( get_comment_link( $comment->comment_ID ) ); ?>">
                    <?php printf(
                        esc_html__( '%s at %s', 'mottershead' ),
                        get_comment_date(),
                        get_comment_time()
                    ); ?>
                </a>
            </div>
            <div class="comment-content">
                <?php comment_text(); ?>
            </div>
            <div class="comment-reply">
                <?php
                comment_reply_link( array_merge( $args, array(
                    'add_below' => 'comment',
                    'depth'     => $depth,
                    'max_depth' => $args['max_depth'],
                    'before'    => '<div class="reply">',
                    'after'     => '</div>',
                ) ) );
                edit_comment_link( __( 'Edit', 'mottershead' ), '<span class="edit-link">', '</span>' );
                ?>
            </div>
        </div>
    <?php
}
