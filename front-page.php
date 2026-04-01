<?php
/**
 * Front Page Template
 *
 * @package Debt_Relief_Project
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <!-- Badge -->
            <div class="hero-badge">
                <span class="hero-badge-dot"></span>
                <span class="hero-badge-text"><?php esc_html_e( 'Research-Backed Debt Relief', 'debt-relief-project' ); ?></span>
            </div>

            <!-- Headline -->
            <h1 class="text-balance">
                <?php esc_html_e( 'Achieve Financial Freedom', 'debt-relief-project' ); ?>
                <span><?php esc_html_e( 'Without the Burden', 'debt-relief-project' ); ?></span>
            </h1>

            <!-- Subtitle -->
            <p class="hero-subtitle">
                <?php esc_html_e( 'Connect with licensed insolvency trustees for a free consultation. Filing fees subsidized up to 80% for eligible Ontario residents.', 'debt-relief-project' ); ?>
            </p>

            <!-- CTA Buttons -->
            <div class="hero-buttons">
                <a href="<?php echo esc_url( drp_get_url( 'eligibility' ) ); ?>" class="btn btn-primary btn-lg">
                    <?php esc_html_e( 'Check Your Eligibility', 'debt-relief-project' ); ?>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                    </svg>
                </a>
                <a href="#how-it-works" class="btn btn-outline btn-lg">
                    <?php esc_html_e( 'Learn More', 'debt-relief-project' ); ?>
                </a>
            </div>

            <!-- Note -->
            <p class="hero-note">
                <?php esc_html_e( '* Currently available for Ontario residents only', 'debt-relief-project' ); ?>
            </p>
        </div>

        <!-- Stats Cards -->
        <div class="hero-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" x2="12" y1="2" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>
                <div>
                    <p class="stat-value">80%</p>
                    <p class="stat-label"><?php esc_html_e( 'Fees Subsidized', 'debt-relief-project' ); ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                    </svg>
                </div>
                <div>
                    <p class="stat-value"><?php esc_html_e( 'Free', 'debt-relief-project' ); ?></p>
                    <p class="stat-label"><?php esc_html_e( 'Consultation', 'debt-relief-project' ); ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <div>
                    <p class="stat-value">&lt;1 Min</p>
                    <p class="stat-label"><?php esc_html_e( 'Eligibility Check', 'debt-relief-project' ); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sponsors -->
<?php get_template_part( 'template-parts/section', 'sponsors' ); ?>

<!-- Problem Section -->
<?php get_template_part( 'template-parts/section', 'problem' ); ?>

<!-- How It Works -->
<?php get_template_part( 'template-parts/section', 'how-it-works' ); ?>

<!-- Eligibility -->
<?php get_template_part( 'template-parts/section', 'eligibility' ); ?>

<!-- Team -->
<?php get_template_part( 'template-parts/section', 'team' ); ?>

<!-- FAQ -->
<?php get_template_part( 'template-parts/section', 'faq' ); ?>

<!-- CTA -->
<?php get_template_part( 'template-parts/section', 'cta' ); ?>

<?php
get_footer();
