<?php
/**
 * Debt Relief Project Theme Functions
 *
 * @package Debt_Relief_Project
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme Setup
 */
function drp_theme_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails
    add_theme_support( 'post-thumbnails' );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'debt-relief-project' ),
        'footer'  => esc_html__( 'Footer Menu', 'debt-relief-project' ),
    ) );

    // Add HTML5 markup support
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Add support for custom logo
    add_theme_support( 'custom-logo', array(
        'height'      => 50,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ) );
}
add_action( 'after_setup_theme', 'drp_theme_setup' );

/**
 * Enqueue Scripts and Styles
 */
function drp_enqueue_assets() {
    // Google Fonts
    wp_enqueue_style(
        'drp-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    // Theme stylesheet
    wp_enqueue_style(
        'drp-style',
        get_stylesheet_uri(),
        array( 'drp-google-fonts' ),
        wp_get_theme()->get( 'Version' )
    );

    // Theme scripts
    wp_enqueue_script(
        'drp-scripts',
        get_template_directory_uri() . '/assets/js/scripts.js',
        array(),
        wp_get_theme()->get( 'Version' ),
        true
    );
}
add_action( 'wp_enqueue_scripts', 'drp_enqueue_assets' );

/**
 * Custom Walker for Navigation Menu
 */
class DRP_Nav_Walker extends Walker_Nav_Menu {
    public function start_el( &$output, $item, $depth = 0, $args = array(), $id = 0 ) {
        $classes = empty( $item->classes ) ? array() : (array) $item->classes;
        $class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );
        
        $output .= '<a href="' . esc_url( $item->url ) . '" class="' . esc_attr( $class_names ) . '">';
        $output .= esc_html( $item->title );
        $output .= '</a>';
    }
    
    public function end_el( &$output, $item, $depth = 0, $args = array() ) {
        // No closing tag needed
    }
}

/**
 * Theme Customizer Settings
 */
function drp_customize_register( $wp_customize ) {
    // Contact Section
    $wp_customize->add_section( 'drp_contact', array(
        'title'    => __( 'Contact Information', 'debt-relief-project' ),
        'priority' => 30,
    ) );

    // Email
    $wp_customize->add_setting( 'drp_email', array(
        'default'           => 'debtreliefproject@gmail.com',
        'sanitize_callback' => 'sanitize_email',
    ) );

    $wp_customize->add_control( 'drp_email', array(
        'label'   => __( 'Contact Email', 'debt-relief-project' ),
        'section' => 'drp_contact',
        'type'    => 'email',
    ) );

    // Eligibility Form URL
    $wp_customize->add_setting( 'drp_eligibility_url', array(
        'default'           => 'https://forms.gle/LZLc7gDvxJQSVANe8',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'drp_eligibility_url', array(
        'label'   => __( 'Eligibility Form URL', 'debt-relief-project' ),
        'section' => 'drp_contact',
        'type'    => 'url',
    ) );

    // Signup Form URL
    $wp_customize->add_setting( 'drp_signup_url', array(
        'default'           => 'https://survey.alchemer.com/s3/7625896/The-Debt-Relief-Project',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'drp_signup_url', array(
        'label'   => __( 'Sign Up Form URL', 'debt-relief-project' ),
        'section' => 'drp_contact',
        'type'    => 'url',
    ) );
}
add_action( 'customize_register', 'drp_customize_register' );

/**
 * Helper function to get customizer URLs
 */
function drp_get_url( $key ) {
    $defaults = array(
        'eligibility' => 'https://forms.gle/LZLc7gDvxJQSVANe8',
        'signup'      => 'https://survey.alchemer.com/s3/7625896/The-Debt-Relief-Project',
    );

    switch ( $key ) {
        case 'eligibility':
            return get_theme_mod( 'drp_eligibility_url', $defaults['eligibility'] );
        case 'signup':
            return get_theme_mod( 'drp_signup_url', $defaults['signup'] );
        default:
            return '#';
    }
}

/**
 * Helper function to get contact email
 */
function drp_get_email() {
    return get_theme_mod( 'drp_email', 'debtreliefproject@gmail.com' );
}
