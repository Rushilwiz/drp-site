<?php
/**
 * Template Part: FAQ Section
 *
 * @package Debt_Relief_Project
 */

$faqs = array(
    array(
        'question' => 'Is my data secure?',
        'answer'   => 'The researchers have a number of data security protocols in place to prevent data breaches and to ensure that only the research team is able to view this data, which will be stripped of personal identifiable information. The licensed insolvency trustee is under professional obligations to protect your data. Your data will be safely stored in an encrypted and password protected database that only the research team will have access to. Your data will be stored for three years and then will be securely archived. Confidentiality will be provided to the fullest extent possible by law.',
    ),
    array(
        'question' => 'Has this study received the appropriate ethics approvals?',
        'answer'   => "Yes. This research has been approved by the Human Participants Review Sub-Committee, York University's Ethics Review Board, and conforms to the standards of the Canadian Tri-Council Research Ethics guidelines.",
    ),
    array(
        'question' => 'How will participating in this study help me?',
        'answer'   => 'If you are eligible for the study, your filing fees could be subsidized by up to 80%. Whether you are eligible for the study or not, you will still be connected with an LIT who will give you a free consultation and can offer you advice and assistance with debt relief.',
    ),
    array(
        'question' => 'How long will the process take?',
        'answer'   => 'The eligibility check will only take one minute to complete! If you are eligible, you will be directed to an initial questionnaire that will take less than 15 minutes to complete. A link to the initial questionnaire will also be sent to your email in case you need to complete it later. A research associate will reach out to you to schedule a free phone consultation (approximately 30 minutes) with the LIT within two business days of your submission.',
    ),
    array(
        'question' => 'How should I prepare for the process?',
        'answer'   => 'If you are eligible, you will be contacted via the email address and phone number you provide, so make sure to keep an eye on your email inbox and messages! You may want to prepare in advance any questions or concerns you want to discuss with the LIT during your free consultation.',
    ),
    array(
        'question' => 'Is the initial consultation free?',
        'answer'   => 'Yes! The trustee will meet with you for an initial consultation to go over your debt relief options with you and answer any questions you have.',
    ),
    array(
        'question' => 'If I participate in the study, do I have to file for bankruptcy or use this trustee?',
        'answer'   => 'No. You do not have to file or, if you choose to file, you do not have to file with the LIT.',
    ),
);
?>

<section id="faq" class="faq">
    <div class="container-narrow">
        <div class="section-header">
            <span class="section-label"><?php esc_html_e( 'Support', 'debt-relief-project' ); ?></span>
            <h2 class="section-title text-balance"><?php esc_html_e( 'Frequently Asked Questions', 'debt-relief-project' ); ?></h2>
            <p class="section-subtitle"><?php esc_html_e( 'Everything you need to know about participating in our study.', 'debt-relief-project' ); ?></p>
        </div>

        <div class="faq-list">
            <?php foreach ( $faqs as $index => $faq ) : ?>
                <div class="faq-item" data-faq-index="<?php echo esc_attr( $index ); ?>">
                    <button class="faq-question" aria-expanded="false">
                        <?php echo esc_html( $faq['question'] ); ?>
                        <svg class="faq-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m6 9 6 6 6-6"/>
                        </svg>
                    </button>
                    <div class="faq-answer">
                        <?php echo esc_html( $faq['answer'] ); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
