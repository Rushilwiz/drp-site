<?php
/**
 * Template Part: CTA Section
 *
 * @package Debt_Relief_Project
 */
?>

<section id="signup" class="cta">
    <div class="container">
        <div class="cta-box">
            <!-- Decorative elements -->
            <div class="cta-decoration-1"></div>
            <div class="cta-decoration-2"></div>

            <div class="cta-content">
                <h2 class="cta-title text-balance"><?php esc_html_e( 'Ready to Take the First Step?', 'debt-relief-project' ); ?></h2>
                <p class="cta-subtitle">
                    <?php esc_html_e( 'Join our study and get connected with a licensed insolvency trustee who can help you explore your debt relief options. The eligibility check takes less than a minute.', 'debt-relief-project' ); ?>
                </p>

                <div class="cta-buttons">
                    <a href="<?php echo esc_url( drp_get_url( 'eligibility' ) ); ?>" class="btn btn-secondary btn-lg btn-rounded" target="_blank" rel="noopener noreferrer">
                        <?php esc_html_e( 'Sign Up Now', 'debt-relief-project' ); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="cta-contact">
            <h3><?php esc_html_e( 'Have More Questions?', 'debt-relief-project' ); ?></h3>
            <div class="cta-contact-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                </svg>
                <span><?php esc_html_e( 'Contact us at', 'debt-relief-project' ); ?></span>
                <a href="mailto:<?php echo esc_attr( drp_get_email() ); ?>">
                    <?php echo esc_html( drp_get_email() ); ?>
                </a>
            </div>
        </div>
    </div>
</section>
