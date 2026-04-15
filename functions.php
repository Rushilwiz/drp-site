<?php
/**
 * Debt Relief Project Theme Functions
 *
 * @package Debt_Relief_Project
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! defined( 'DRP_LOGO_COUNT' ) ) {
    define( 'DRP_LOGO_COUNT', 10 );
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
        'default'           => '/eligibility',
        'sanitize_callback' => 'esc_url_raw',
    ) );

    $wp_customize->add_control( 'drp_eligibility_url', array(
        'label'   => __( 'Eligibility Form URL', 'debt-relief-project' ),
        'section' => 'drp_contact',
        'type'    => 'url',
    ) );

    // Sponsors section.
    $wp_customize->add_section( 'drp_sponsors', array(
        'title'       => __( 'Sponsor Logos', 'debt-relief-project' ),
        'priority'    => 35,
        'description' => __( 'Upload sponsor logos shown in the carousel below the hero section.', 'debt-relief-project' ),
    ) );

    for ( $i = 1; $i <= DRP_LOGO_COUNT; $i++ ) {
        $setting_id = 'drp_sponsor_logo_' . $i;

        $wp_customize->add_setting( $setting_id, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $setting_id, array(
            'label'   => sprintf( __( 'Sponsor Logo %d', 'debt-relief-project' ), $i ),
            'section' => 'drp_sponsors',
        ) ) );
    }

}
add_action( 'customize_register', 'drp_customize_register' );

/**
 * Helper function to get customizer URLs
 */
function drp_get_url( $key ) {
    $defaults = array(
        'eligibility' => '/eligibility',
    );

    switch ( $key ) {
        case 'eligibility':
            return get_theme_mod( 'drp_eligibility_url', $defaults['eligibility'] );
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

/**
 * Team Member Custom Post Type
 */
function drp_register_team_member_cpt() {
    register_post_type( 'drp_team_member', array(
        'labels'              => array(
            'name'               => __( 'Team Members', 'debt-relief-project' ),
            'singular_name'      => __( 'Team Member', 'debt-relief-project' ),
            'add_new'            => __( 'Add New Member', 'debt-relief-project' ),
            'add_new_item'       => __( 'Add New Team Member', 'debt-relief-project' ),
            'edit_item'          => __( 'Edit Team Member', 'debt-relief-project' ),
            'all_items'          => __( 'All Team Members', 'debt-relief-project' ),
        ),
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_icon'           => 'dashicons-groups',
        'supports'            => array( 'title', 'thumbnail', 'page-attributes' ),
        'rewrite'             => false,
        'has_archive'         => false,
    ) );
}
add_action( 'init', 'drp_register_team_member_cpt' );

/**
 * Team Member Meta Box
 */
function drp_team_member_meta_box() {
    add_meta_box(
        'drp_team_member_details',
        __( 'Member Details', 'debt-relief-project' ),
        'drp_team_member_meta_box_html',
        'drp_team_member',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'drp_team_member_meta_box' );

function drp_team_member_meta_box_html( $post ) {
    wp_nonce_field( 'drp_team_member_save', 'drp_team_member_nonce' );

    $role        = get_post_meta( $post->ID, '_drp_team_role', true );
    $institution = get_post_meta( $post->ID, '_drp_team_institution', true );
    $bio         = get_post_meta( $post->ID, '_drp_team_bio', true );
    ?>
    <p>
        <label for="drp_team_role"><strong><?php esc_html_e( 'Role / Title', 'debt-relief-project' ); ?></strong></label><br>
        <input type="text" id="drp_team_role" name="drp_team_role" value="<?php echo esc_attr( $role ); ?>" style="width:100%">
    </p>
    <p>
        <label for="drp_team_institution"><strong><?php esc_html_e( 'Institution', 'debt-relief-project' ); ?></strong></label><br>
        <input type="text" id="drp_team_institution" name="drp_team_institution" value="<?php echo esc_attr( $institution ); ?>" style="width:100%">
    </p>
    <p>
        <label for="drp_team_bio"><strong><?php esc_html_e( 'Bio', 'debt-relief-project' ); ?></strong></label><br>
        <textarea id="drp_team_bio" name="drp_team_bio" rows="4" style="width:100%"><?php echo esc_textarea( $bio ); ?></textarea>
    </p>
    <?php
}

function drp_team_member_save_meta( $post_id ) {
    if ( ! isset( $_POST['drp_team_member_nonce'] ) ) {
        return;
    }
    if ( ! wp_verify_nonce( $_POST['drp_team_member_nonce'], 'drp_team_member_save' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['drp_team_role'] ) ) {
        update_post_meta( $post_id, '_drp_team_role', sanitize_text_field( $_POST['drp_team_role'] ) );
    }
    if ( isset( $_POST['drp_team_institution'] ) ) {
        update_post_meta( $post_id, '_drp_team_institution', sanitize_text_field( $_POST['drp_team_institution'] ) );
    }
    if ( isset( $_POST['drp_team_bio'] ) ) {
        update_post_meta( $post_id, '_drp_team_bio', sanitize_textarea_field( $_POST['drp_team_bio'] ) );
    }
}
add_action( 'save_post_drp_team_member', 'drp_team_member_save_meta' );

/**
 * Helper function to get sponsor logos from customizer.
 *
 * @return array<string>
 */
function drp_get_sponsor_logos() {
    $logos = array();

    for ( $i = 1; $i <= DRP_LOGO_COUNT; $i++ ) {
        $logo = get_theme_mod( 'drp_sponsor_logo_' . $i, '' );

        if ( ! empty( $logo ) ) {
            $logos[] = esc_url( $logo );
        }
    }

    return $logos;
}
