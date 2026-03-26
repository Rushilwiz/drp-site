<?php
/**
 * Template Part: Team Section
 *
 * @package Debt_Relief_Project
 */

$team_members = array(
    array(
        'name'        => 'Stephanie Ben-Ishai',
        'role'        => 'Distinguished Research Professor',
        'institution' => 'Osgoode Hall Law School',
        'bio'         => 'Full Professor at Osgoode Hall Law School, where she engages in research and teaching on contract, commercial law, and financial crises.',
        'initials'    => 'SB',
    ),
    array(
        'name'        => 'Zac Irving',
        'role'        => 'Associate Professor',
        'institution' => 'University of Virginia',
        'bio'         => 'Associate Professor at the University of Virginia\'s Corcoran Department of Philosophy, where he works in the philosophy of cognitive science.',
        'initials'    => 'ZI',
    ),
    array(
        'name'        => 'Sheisha Kulkarni',
        'role'        => 'Assistant Professor',
        'institution' => 'University of Virginia',
        'bio'         => 'Assistant Professor at the University of Virginia\'s McIntire School of Commerce. Previously a postdoctoral researcher in household finance at the NBER. PhD in finance from UC Berkeley\'s Haas School of Business.',
        'initials'    => 'SK',
    ),
);
?>

<section id="team" class="team">
    <div class="container">
        <div class="section-header">
            <span class="section-label"><?php esc_html_e( 'Our Researchers', 'debt-relief-project' ); ?></span>
            <h2 class="section-title text-balance"><?php esc_html_e( 'Meet the Team', 'debt-relief-project' ); ?></h2>
            <p class="section-subtitle"><?php esc_html_e( 'Leading academics dedicated to understanding and improving debt relief outcomes.', 'debt-relief-project' ); ?></p>
        </div>

        <div class="team-grid">
            <?php foreach ( $team_members as $member ) : ?>
                <div class="team-card">
                    <div class="team-avatar">
                        <span><?php echo esc_html( $member['initials'] ); ?></span>
                    </div>
                    <h3 class="team-name"><?php echo esc_html( $member['name'] ); ?></h3>
                    <p class="team-role"><?php echo esc_html( $member['role'] ); ?></p>
                    <p class="team-institution"><?php echo esc_html( $member['institution'] ); ?></p>
                    <p class="team-bio"><?php echo esc_html( $member['bio'] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
