<?php
/**
 * Mottershead IT Services Theme Functions
 *
 * @package Mottershead_IT_Services
 * @version 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme version
 */
define( 'MOTTERSHEAD_VERSION', '1.0.0' );

/**
 * Theme directory path
 */
define( 'MOTTERSHEAD_DIR', get_template_directory() );

/**
 * Theme directory URI
 */
define( 'MOTTERSHEAD_URI', get_template_directory_uri() );

/**
 * Enqueue theme scripts and styles
 */
function mottershead_enqueue_scripts() {
    // Main stylesheet
    wp_enqueue_style( 'mottershead-style', get_stylesheet_uri(), array(), MOTTERSHEAD_VERSION );
    
    // Custom CSS
    wp_enqueue_style( 'mottershead-custom', MOTTERSHEAD_URI . '/assets/css/custom.css', array(), MOTTERSHEAD_VERSION );
    
    // Google Fonts - Inter for headings, Open Sans for body (per brand guidelines)
    wp_enqueue_style( 'mottershead-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Open+Sans:wght@300;400;500;600;700&display=swap', array(), MOTTERSHEAD_VERSION );
    
    // Main JavaScript
    wp_enqueue_script( 'mottershead-main', MOTTERSHEAD_URI . '/assets/js/main.js', array(), MOTTERSHEAD_VERSION, true );
    
    // Navigation JavaScript
    wp_enqueue_script( 'mottershead-navigation', MOTTERSHEAD_URI . '/assets/js/navigation.js', array(), MOTTERSHEAD_VERSION, true );
    
    // Localization
    wp_localize_script( 'mottershead-main', 'mottersheadAjax', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'mottershead-nonce' ),
    ) );
    
    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'mottershead_enqueue_scripts' );

/**
 * Theme setup
 */
function mottershead_setup() {
    // Title tag
    add_theme_support( 'title-tag' );
    
    // Post thumbnails
    add_theme_support( 'post-thumbnails' );
    
    // Register menu locations
    register_nav_menus( array(
        'primary'   => __( 'Primary Menu', 'mottershead' ),
        'footer'    => __( 'Footer Menu', 'mottershead' ),
    ) );
    
    // HTML5 support
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ) );
    
    // Custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 50,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ) );
    
    // Editor styles
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/custom.css' );
    
    // Responsive embeds
    add_theme_support( 'responsive-embeds' );
    
    // Selective refresh
    add_theme_support( 'customize-selective-refresh-widgets' );
    
    // Wide alignment support
    add_theme_support( 'align-wide' );
    
    // Block styles
    add_theme_support( 'wp-block-styles' );
}
add_action( 'after_setup_theme', 'mottershead_setup' );

/**
 * Register widget areas
 */
function mottershead_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'mottershead' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Add widgets here to appear in your sidebar.', 'mottershead' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
    
    register_sidebar( array(
        'name'          => __( 'Footer', 'mottershead' ),
        'id'            => 'footer-1',
        'description'   => __( 'Add widgets here to appear in your footer.', 'mottershead' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'mottershead_widgets_init' );

/**
 * Content width
 */
function mottershead_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'mottershead_content_width', 1200 );
}
add_action( 'after_setup_theme', 'mottershead_content_width', 0 );

/**
 * Custom excerpt length
 */
function mottershead_excerpt_length( $length ) {
    return 30;
}
add_filter( 'excerpt_length', 'mottershead_excerpt_length', 999 );

/**
 * Custom excerpt more
 */
function mottershead_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'mottershead_excerpt_more' );

/**
 * Add custom body classes
 */
function mottershead_body_classes( $classes ) {
    if ( is_singular() ) {
        $classes[] = 'singular';
    } elseif ( is_404() ) {
        $classes[] = 'error404';
    }
    
    return $classes;
}
add_filter( 'body_class', 'mottershead_body_classes' );

/**
 * Customizer settings
 */
function mottershead_customize_register( $wp_customize ) {
    // Hero Section
    $wp_customize->add_section( 'mottershead_hero', array(
        'title'    => __( 'Hero Section', 'mottershead' ),
        'priority' => 30,
    ) );
    
    $wp_customize->add_setting( 'hero_title', array(
        'default'           => 'Expert IT Solutions for Your Business',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'hero_title', array(
        'label'   => __( 'Hero Title', 'mottershead' ),
        'section' => 'mottershead_hero',
        'type'    => 'text',
    ) );
    
    $wp_customize->add_setting( 'hero_description', array(
        'default'           => 'We provide comprehensive IT services to help your business thrive in the digital age.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ) );
    
    $wp_customize->add_control( 'hero_description', array(
        'label'   => __( 'Hero Description', 'mottershead' ),
        'section' => 'mottershead_hero',
        'type'    => 'textarea',
    ) );
}
add_action( 'customize_register', 'mottershead_customize_register' );

/**
 * Template parts helper
 */
function mottershead_get_template_part( $slug, $name = null ) {
    load_template( MOTTERSHEAD_DIR . '/template-parts/' . $slug . '.php', false, $name );
}
