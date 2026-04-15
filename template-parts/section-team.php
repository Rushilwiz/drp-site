<?php
/**
 * Template Part: Team Section
 *
 * @package Debt_Relief_Project
 */

$team_query = new WP_Query( array(
    'post_type'      => 'drp_team_member',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
    'post_status'    => 'publish',
) );

if ( ! $team_query->have_posts() ) {
    return;
}
?>

<section id="team" class="team">
    <div class="container">
        <div class="section-header">
            <span class="section-label"><?php esc_html_e( 'Our Researchers', 'debt-relief-project' ); ?></span>
            <h2 class="section-title text-balance"><?php esc_html_e( 'Meet the Team', 'debt-relief-project' ); ?></h2>
            <p class="section-subtitle"><?php esc_html_e( 'Leading academics dedicated to understanding and improving debt relief outcomes.', 'debt-relief-project' ); ?></p>
        </div>

        <div class="team-grid">
            <?php while ( $team_query->have_posts() ) : $team_query->the_post(); ?>
                <?php
                $name        = get_the_title();
                $role        = get_post_meta( get_the_ID(), '_drp_team_role', true );
                $institution = get_post_meta( get_the_ID(), '_drp_team_institution', true );
                $bio         = get_post_meta( get_the_ID(), '_drp_team_bio', true );
                $photo_url   = get_the_post_thumbnail_url( get_the_ID(), 'medium' );

                // Auto-derive initials from name (up to 2 words).
                $words    = preg_split( '/\s+/', trim( $name ) );
                $initials = '';
                if ( count( $words ) >= 2 ) {
                    $initials = mb_strtoupper( mb_substr( $words[0], 0, 1 ) . mb_substr( $words[ count( $words ) - 1 ], 0, 1 ) );
                } elseif ( count( $words ) === 1 ) {
                    $initials = mb_strtoupper( mb_substr( $words[0], 0, 2 ) );
                }
                ?>
                <div class="team-card">
                    <div class="team-avatar<?php echo $photo_url ? ' team-avatar--photo' : ''; ?>">
                        <?php if ( $photo_url ) : ?>
                            <img src="<?php echo esc_url( $photo_url ); ?>" alt="<?php echo esc_attr( $name ); ?>">
                        <?php else : ?>
                            <span><?php echo esc_html( $initials ); ?></span>
                        <?php endif; ?>
                    </div>
                    <h3 class="team-name"><?php echo esc_html( $name ); ?></h3>
                    <?php if ( $role ) : ?>
                        <p class="team-role"><?php echo esc_html( $role ); ?></p>
                    <?php endif; ?>
                    <?php if ( $institution ) : ?>
                        <p class="team-institution"><?php echo esc_html( $institution ); ?></p>
                    <?php endif; ?>
                    <?php if ( $bio ) : ?>
                        <p class="team-bio"><?php echo esc_html( $bio ); ?></p>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
            <?php wp_reset_postdata(); ?>
        </div>
    </div>
</section>
