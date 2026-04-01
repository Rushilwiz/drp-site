<?php
/**
 * Sponsors Carousel Section
 *
 * @package Debt_Relief_Project
 */

$logos = drp_get_sponsor_logos();

if ( empty( $logos ) ) {
    return;
}
?>

<section class="sponsors" aria-label="<?php esc_attr_e( 'Project sponsors', 'debt-relief-project' ); ?>">
    <div class="container">
        <p class="sponsors-title"><?php esc_html_e( 'Supported by trusted organizations', 'debt-relief-project' ); ?></p>

        <div class="sponsors-track-wrapper">
            <div class="sponsors-track">
                <div class="sponsors-group">
                    <?php foreach ( $logos as $index => $logo ) : ?>
                        <div class="sponsor-logo-card">
                            <img
                                src="<?php echo esc_url( $logo ); ?>"
                                alt="<?php echo esc_attr( sprintf( __( 'Sponsor logo %d', 'debt-relief-project' ), $index + 1 ) ); ?>"
                                loading="lazy"
                                decoding="async"
                            />
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
