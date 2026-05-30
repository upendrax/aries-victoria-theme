<?php
/**
 * Aries Victoria — Index (Fallback Template)
 * The main template file — lowest priority in the template hierarchy.
 * Only used if no other template matches.
 *
 * @package AriasVictoria
 */

get_header();
?>

<main id="main-content" class="site-main">
    <div class="av-container av-section">

        <?php if ( have_posts() ) : ?>

            <?php while ( have_posts() ) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <header class="entry-header">
                        <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
                    </header>
                    <div class="entry-content av-prose">
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; ?>

            <?php the_posts_pagination(); ?>

        <?php else : ?>

            <?php aries_component( 'global/empty-state', [
                'title'   => __( 'Nothing found', 'aries-victoria' ),
                'message' => __( 'It looks like nothing was found at this location.', 'aries-victoria' ),
            ] ); ?>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
