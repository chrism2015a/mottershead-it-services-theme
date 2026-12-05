<?php
/**
 * Theme Customizer enhancements
 *
 * @package Mottershead_IT_Services
 */

/**
 * Customizer settings
 */
function mottershead_customize_register( $wp_customize ) {
    // Colors Section
    $wp_customize->add_section( 'mottershead_colors', array(
        'title'    => __( 'Colors', 'mottershead' ),
        'priority' => 30,
    ) );
    
    $wp_customize->add_setting( 'mottershead_primary_color', array(
        'default'           => '#1a56db',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'mottershead_primary_color', array(
        'label'   => __( 'Primary Color', 'mottershead' ),
        'section' => 'mottershead_colors',
    ) ) );
    
    // Hero Section
    $wp_customize->add_section( 'mottershead_hero', array(
        'title'    => __( 'Hero Section', 'mottershead' ),
        'priority' => 35,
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
    
    // About Section
    $wp_customize->add_section( 'mottershead_about', array(
        'title'    => __( 'About Section', 'mottershead' ),
        'priority' => 40,
    ) );
    
    $wp_customize->add_setting( 'mottershead_about_image', array(
        'sanitize_callback' => 'esc_url_raw',
    ) );
    
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'mottershead_about_image', array(
        'label'   => __( 'About Section Image', 'mottershead' ),
        'section' => 'mottershead_about',
    ) ) );
    
    // Social Media
    $wp_customize->add_section( 'mottershead_social', array(
        'title'    => __( 'Social Media', 'mottershead' ),
        'priority' => 50,
    ) );
    
    $social_profiles = array(
        'facebook'  => 'Facebook',
        'twitter'   => 'Twitter',
        'linkedin'  => 'LinkedIn',
        'instagram' => 'Instagram',
    );
    
    foreach ( $social_profiles as $key => $label ) {
        $wp_customize->add_setting( 'mottershead_' . $key, array(
            'sanitize_callback' => 'esc_url_raw',
        ) );
        
        $wp_customize->add_control( 'mottershead_' . $key, array(
            'label'   => $label,
            'section' => 'mottershead_social',
            'type'    => 'url',
        ) );
    }
    
    // Contact Info
    $wp_customize->add_section( 'mottershead_contact', array(
        'title'    => __( 'Contact Information', 'mottershead' ),
        'priority' => 55,
    ) );
    
    $wp_customize->add_setting( 'mottershead_phone', array(
        'default'           => '+44 123 456 7890',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    
    $wp_customize->add_control( 'mottershead_phone', array(
        'label'   => __( 'Phone Number', 'mottershead' ),
        'section' => 'mottershead_contact',
        'type'    => 'text',
    ) );
    
    $wp_customize->add_setting( 'mottershead_email', array(
        'default'           => 'info@mottershead.co.uk',
        'sanitize_callback' => 'sanitize_email',
    ) );
    
    $wp_customize->add_control( 'mottershead_email', array(
        'label'   => __( 'Email Address', 'mottershead' ),
        'section' => 'mottershead_contact',
        'type'    => 'email',
    ) );
}
add_action( 'customize_register', 'mottershead_customize_register' );

/**
 * Customizer JS refresh
 */
function mottershead_customize_preview_js() {
    wp_enqueue_script( 'mottershead-customizer', MOTTERSHEAD_URI . '/assets/js/customizer.js', array( 'customize-preview' ), MOTTERSHEAD_VERSION, true );
}
add_action( 'customize_preview_init', 'mottershead_customize_preview_js' );
