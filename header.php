<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container">
        <nav class="header-nav">
            <!-- Logo -->
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
                <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
            </a>

            <!-- Desktop Navigation -->
            <div class="nav-links">
                <a href="#how-it-works"><?php esc_html_e( 'How It Works', 'debt-relief-project' ); ?></a>
                <a href="#eligibility"><?php esc_html_e( 'Eligibility', 'debt-relief-project' ); ?></a>
                <a href="#team"><?php esc_html_e( 'Our Team', 'debt-relief-project' ); ?></a>
                <a href="#faq"><?php esc_html_e( 'FAQ', 'debt-relief-project' ); ?></a>
                <a href="<?php echo esc_url( drp_get_url( 'eligibility' ) ); ?>" class="btn btn-accent">
                    <?php esc_html_e( 'Get Started', 'debt-relief-project' ); ?>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button class="mobile-menu-toggle" aria-label="<?php esc_attr_e( 'Toggle menu', 'debt-relief-project' ); ?>">
                <svg class="menu-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" x2="20" y1="12" y2="12"/>
                    <line x1="4" x2="20" y1="6" y2="6"/>
                    <line x1="4" x2="20" y1="18" y2="18"/>
                </svg>
                <svg class="close-icon" style="display: none;" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 6 6 18"/>
                    <path d="m6 6 12 12"/>
                </svg>
            </button>
        </nav>

        <!-- Mobile Navigation -->
        <div class="mobile-nav">
            <a href="#how-it-works"><?php esc_html_e( 'How It Works', 'debt-relief-project' ); ?></a>
            <a href="#eligibility"><?php esc_html_e( 'Eligibility', 'debt-relief-project' ); ?></a>
            <a href="#team"><?php esc_html_e( 'Our Team', 'debt-relief-project' ); ?></a>
            <a href="#faq"><?php esc_html_e( 'FAQ', 'debt-relief-project' ); ?></a>
            <a href="<?php echo esc_url( drp_get_url( 'eligibility' ) ); ?>" class="btn btn-accent" style="margin-top: 0.5rem; text-align: center;">
                <?php esc_html_e( 'Get Started', 'debt-relief-project' ); ?>
            </a>
        </div>
    </div>
</header>

<main class="site-main">
