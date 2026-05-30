<?php
/**
 * Aries Victoria — Generic Page Template
 *
 * @package AriasVictoria
 */

get_header();
?>

<main id="main-content" class="site-main">
    <div class="av-container av-section">

        <?php while ( have_posts() ) : the_post(); ?>

            <article id="page-<?php the_ID(); ?>" <?php post_class( 'page-content' ); ?>>

                <?php if ( ! is_front_page() ) : ?>
                    <header class="page-header">
                        <?php the_title( '<h1 class="page-header__title">', '</h1>' ); ?>
                    </header>
                <?php endif; ?>

                <div class="entry-content av-prose">
                    <?php the_content(); ?>
                </div>

            </article>

        <?php endwhile; ?>

    </div>
</main>

<?php get_footer(); ?>
