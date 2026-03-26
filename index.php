<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 *
 * @package Debt_Relief_Project
 */

get_header();
?>

<div class="container" style="padding: 8rem 1.5rem 4rem;">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <?php the_title( '<h1 class="entry-title" style="font-size: 2.5rem; margin-bottom: 1rem;">', '</h1>' ); ?>
                </header>

                <div class="entry-content" style="line-height: 1.7;">
                    <?php the_content(); ?>
                </div>
            </article>
            <?php
        endwhile;
    else :
        ?>
        <p><?php esc_html_e( 'No content found.', 'debt-relief-project' ); ?></p>
        <?php
    endif;
    ?>
</div>

<?php
get_footer();
