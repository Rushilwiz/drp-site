<?php
/**
 * Template Part: Eligibility Section
 *
 * @package Debt_Relief_Project
 */
?>

<section id="eligibility" class="eligibility">
    <div class="container">
        <div class="eligibility-grid">
            <div class="eligibility-content">
                <span class="section-label"><?php esc_html_e( 'Eligibility', 'debt-relief-project' ); ?></span>
                <h2 class="section-title text-balance"><?php esc_html_e( 'You Should Be Eligible If...', 'debt-relief-project' ); ?></h2>
                <p class="section-subtitle">
                    <?php esc_html_e( 'Our study is designed to help Ontarians who are struggling with debt. Check if you meet the basic criteria below.', 'debt-relief-project' ); ?>
                </p>

                <ul class="eligibility-list">
                    <li class="eligibility-item">
                        <div class="eligibility-check">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </div>
                        <span class="eligibility-text"><?php esc_html_e( 'You live in Ontario or the district.', 'debt-relief-project' ); ?></span>
                    </li>
                    <li class="eligibility-item">
                        <div class="eligibility-check">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </div>
                        <span class="eligibility-text"><?php esc_html_e( "You haven't previously filed for bankruptcy or insolvency.", 'debt-relief-project' ); ?></span>
                    </li>
                    <li class="eligibility-item">
                        <div class="eligibility-check">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </div>
                        <span class="eligibility-text"><?php esc_html_e( 'You owe less than $200K in taxes to the Canada Revenue Agency.', 'debt-relief-project' ); ?></span>
                    </li>
                </ul>

                <div class="eligibility-cta">
                    <a href="#signup" class="btn btn-secondary btn-lg btn-rounded">
                        <?php esc_html_e( 'Check Your Eligibility', 'debt-relief-project' ); ?>
                    </a>
                </div>
            </div>

            <div class="eligibility-cards">
                <div class="eligibility-card">
                    <h3 class="eligibility-card-title"><?php esc_html_e( 'What is a LIT?', 'debt-relief-project' ); ?></h3>
                    <p class="eligibility-card-text">
                        <?php esc_html_e( 'A Licensed Insolvency Trustee (LIT) is a licensed professional who can provide advice and assistance to individuals with debt. LITs are the only professionals authorized to administer insolvency proceedings like bankruptcy or consumer proposals.', 'debt-relief-project' ); ?>
                    </p>
                </div>

                <div class="eligibility-card">
                    <h3 class="eligibility-card-title"><?php esc_html_e( 'What Can I Expect?', 'debt-relief-project' ); ?></h3>
                    <p class="eligibility-card-text">
                        <?php esc_html_e( "If eligible, your filing fees could be subsidized by up to 80%. Whether eligible or not, you'll be connected with an LIT who will give you a free consultation and offer advice on debt relief.", 'debt-relief-project' ); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
