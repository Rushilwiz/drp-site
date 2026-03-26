</main><!-- .site-main -->

<footer class="site-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-logo">
                <div class="footer-logo-icon">
                    <span>DR</span>
                </div>
                <span class="footer-logo-text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
            </div>

            <nav class="footer-nav">
                <a href="#how-it-works"><?php esc_html_e( 'How It Works', 'debt-relief-project' ); ?></a>
                <a href="#eligibility"><?php esc_html_e( 'Eligibility', 'debt-relief-project' ); ?></a>
                <a href="#team"><?php esc_html_e( 'Our Team', 'debt-relief-project' ); ?></a>
                <a href="#faq"><?php esc_html_e( 'FAQ', 'debt-relief-project' ); ?></a>
            </nav>
        </div>

        <div class="footer-bottom">
            <p class="footer-ethics">
                <?php esc_html_e( "This research has been approved by York University's Ethics Review Board and conforms to the Canadian Tri-Council Research Ethics guidelines.", 'debt-relief-project' ); ?>
            </p>
            <p class="footer-copyright">
                &copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'debt-relief-project' ); ?>
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
