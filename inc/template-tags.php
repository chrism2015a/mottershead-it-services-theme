<?php
/**
 * Custom helper functions and utilities
 *
 * @package Mottershead_IT_Services
 */

/**
 * Get the theme's font family
 */
function mottershead_font_family() {
    return apply_filters( 'mottershead_font_family', 'Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif' );
}

/**
 * Get the theme's primary color
 */
function mottershead_primary_color() {
    return get_theme_mod( 'mottershead_primary_color', '#1a56db' );
}

/**
 * Display post date
 */
function mottershead_posted_on() {
    $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
    
    if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
        $time_string = '<time class="updated" datetime="%3$s">%4$s</time>';
    }
    
    $time_string = sprintf(
        $time_string,
        esc_attr( get_the_date( 'c' ) ),
        esc_html( get_the_date() ),
        esc_attr( get_the_modified_date( 'c' ) ),
        esc_html( get_the_modified_date() )
    );
    
    printf(
        '<span class="posted-on">%s</span>',
        $time_string
    );
}

/**
 * Display post author
 */
function mottershead_posted_by() {
    printf(
        '<span class="author">%s</span>',
        sprintf(
            '<a href="%1$s">%2$s</a>',
            esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
            esc_html( get_the_author() )
        )
    );
}

/**
 * Display post footer
 */
function mottershead_entry_footer() {
    // Hide entry footer on page view
    if ( is_page() ) {
        return;
    }
    
    // Hide entry footer on attachment view
    if ( is_attachment() ) {
        return;
    }
    
    // Tags
    $tags_list = get_the_tag_list( '', __( ', ', 'mottershead' ) );
    if ( $tags_list ) {
        printf(
            '<div class="tags-links">%s</div>',
            $tags_list
        );
    }
    
    // Categories
    $categories_list = get_the_category_list( __( ', ', 'mottershead' ) );
    if ( $categories_list ) {
        printf(
            '<div class="categories-links">%s</div>',
            $categories_list
        );
    }
}

/**
 * Convert a RGB color to HEX
 */
function mottershead_rgb_to_hex( $rgb ) {
    if ( is_string( $rgb ) && strpos( $rgb, '#' ) === 0 ) {
        return $rgb;
    }
    
    if ( is_array( $rgb ) ) {
        $hex = '#';
        foreach ( $rgb as $value ) {
            $hex .= str_pad( dechex( max( 0, min( 255, $value ) ) ), 2, '0', STR_PAD_LEFT );
        }
        return $hex;
    }
    
    return '#000000';
}

/**
 * Get custom CSS output
 */
function mottershead_custom_css() {
    $primary_color = mottershead_primary_color();
    
    if ( $primary_color ) :
        ?>
        <style type="text/css">
            :root {
                --color-primary: <?php echo esc_attr( $primary_color ); ?>;
            }
        </style>
        <?php
    endif;
}
add_action( 'wp_head', 'mottershead_custom_css' );

/**
 * Check if current page is the front page
 */
function mottershead_is_front_page() {
    return is_front_page();
}

/**
 * Check if current page is the home page
 */
function mottershead_is_home() {
    return is_home();
}

/**
 * Get page URL by slug
 */
function mottershead_get_page_by_slug( $slug ) {
    $page = get_page_by_path( $slug );
    
    if ( $page ) {
        return get_permalink( $page->ID );
    }
    
    return home_url( '/' . $slug );
}

/**
 * Get all service pages
 */
function mottershead_get_services() {
    $services = array();
    
    $args = array(
        'post_type'      => 'page',
        'posts_per_page' => -1,
        'meta_key'       => 'service_page',
        'meta_value'     => '1',
    );
    
    $query = new WP_Query( $args );
    
    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $services[] = array(
                'title'   => get_the_title(),
                'url'     => get_permalink(),
                'excerpt' => get_the_excerpt(),
                'image'   => has_post_thumbnail() ? get_the_post_thumbnail_url() : '',
            );
        }
        wp_reset_postdata();
    }
    
    return $services;
}

/**
 * Get testimonials from custom post type or meta
 */
function mottershead_get_testimonials( $limit = 3 ) {
    $testimonials = array();
    
    $args = array(
        'post_type'      => 'testimonial',
        'posts_per_page' => $limit,
        'post_status'    => 'publish',
    );
    
    $query = new WP_Query( $args );
    
    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $testimonials[] = array(
                'text'     => get_the_content(),
                'author'   => get_the_title(),
                'position' => get_post_meta( get_the_ID(), 'testimonial_position', true ),
                'company'  => get_post_meta( get_the_ID(), 'testimonial_company', true ),
                'avatar'   => get_the_post_thumbnail_url(),
            );
        }
        wp_reset_postdata();
    }
    
    return $testimonials;
}

/**
 * Check if WooCommerce is active
 */
function mottershead_is_woocommerce_active() {
    return class_exists( 'WooCommerce' );
}

/**
 * Get breadcrumbs
 */
function mottershead_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }
    
    echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
    echo '<ul>';
    
    // Home
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'mottershead' ) . '</a></li>';
    
    // Categories
    if ( is_category() || is_single() ) {
        $category = get_the_category();
        if ( ! empty( $category ) ) {
            $main_category = $category[0];
            echo '<li>' . esc_html( get_cat_name( $main_category->term_id ) ) . '</li>';
        }
    }
    
    // Current page/post title
    if ( is_single() ) {
        if ( is_page() ) {
            echo '<li>' . get_the_title() . '</li>';
        } else {
            echo '<li>' . get_the_title() . '</li>';
        }
    } elseif ( is_archive() ) {
        echo '<li>' . get_the_archive_title() . '</li>';
    } elseif ( is_search() ) {
        echo '<li>' . __( 'Search Results', 'mottershead' ) . '</li>';
    } elseif ( is_404() ) {
        echo '<li>' . __( 'Not Found', 'mottershead' ) . '</li>';
    }
    
    echo '</ul>';
    echo '</nav>';
}

/**
 * Sanitize checkbox input
 */
function mottershead_sanitize_checkbox( $checked ) {
    return ( isset( $checked ) && $checked ) ? true : false;
}

/**
 * Sanitize select input
 */
function mottershead_sanitize_select( $selected, $choices ) {
    return array_key_exists( $selected, $choices ) ? $selected : array_keys( $choices )[0];
}

/**
 * Format phone number
 */
function mottershead_format_phone( $phone ) {
    $phone = preg_replace( '/[^0-9+]/', '', $phone );
    return $phone;
}

/**
 * Truncate text
 */
function mottershead_truncate( $text, $length = 100, $suffix = '...' ) {
    if ( strlen( $text ) <= $length ) {
        return $text;
    }
    
    return substr( trim( $text ), 0, $length ) . $suffix;
}

/**
 * Get excerpt
 */
function mottershead_get_excerpt( $length = 30 ) {
    $excerpt = get_the_excerpt();
    
    if ( strlen( $excerpt ) > $length ) {
        $excerpt = substr( $excerpt, 0, $length ) . '...';
    }
    
    return $excerpt;
}

/**
 * Get featured image URL
 */
function mottershead_get_featured_image() {
    if ( has_post_thumbnail() ) {
        return get_the_post_thumbnail_url( 'large' );
    }
    
    return false;
}

/**
 * Get social media links
 */
function mottershead_get_social_links() {
    $social_links = array();
    
    if ( get_theme_mod( 'mottershead_facebook' ) ) {
        $social_links['facebook'] = get_theme_mod( 'mottershead_facebook' );
    }
    
    if ( get_theme_mod( 'mottershead_twitter' ) ) {
        $social_links['twitter'] = get_theme_mod( 'mottershead_twitter' );
    }
    
    if ( get_theme_mod( 'mottershead_linkedin' ) ) {
        $social_links['linkedin'] = get_theme_mod( 'mottershead_linkedin' );
    }
    
    if ( get_theme_mod( 'mottershead_instagram' ) ) {
        $social_links['instagram'] = get_theme_mod( 'mottershead_instagram' );
    }
    
    return $social_links;
}
