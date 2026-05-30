<?php
/**
 * Aries Victoria — Front Page (Homepage) Template
 * ──────────────────────────────────────────────────
 * Renders the static homepage via ACF-powered section templates.
 *
 * Sections (in order):
 *   1. Hero                   — full-bleed banner
 *   2. Collection Tiles       — 2-column category tiles
 *   3. Category Feature       — full-bleed category spotlight
 *   4. Featured Products Carousel
 *
 * Content is managed via ACF fields on the front page edit screen.
 * Field group is registered in inc/acf.php.
 *
 * @package AriasVictoria
 */

get_header();
?>

<main id="main-content" class="site-main site-main--home" role="main">

    <?php aries_section( 'hero' ); ?>
    <?php aries_section( 'collection-tiles' ); ?>
    <?php aries_section( 'category-feature' ); ?>
    <?php aries_section( 'featured-carousel' ); ?>

</main><!-- /#main-content -->

<?php get_footer(); ?>
