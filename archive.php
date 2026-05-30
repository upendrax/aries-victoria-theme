<?php
/**
 * Aries Victoria — Archive Template (Blog, Categories, Tags)
 *
 * @package AriasVictoria
 */

get_header();
?>

<main id="main-content" class="av-main av-main--archive">
  <div class="av-container">

    <?php if ( have_posts() ) : ?>

      <header class="page-header">
        <?php
        the_archive_title( '<h1 class="page-header__title">', '</h1>' );
        the_archive_description( '<div class="page-header__description av-prose">', '</div>' );
        ?>
      </header>

      <div class="post-grid">
        <?php while ( have_posts() ) : the_post(); ?>
          <?php aries_component( 'components/post-card' ); ?>
        <?php endwhile; ?>
      </div>

      <?php the_posts_pagination(); ?>

    <?php else : ?>

      <?php aries_component( 'global/empty-state', [
        'title'   => __( 'Nothing here yet', 'aries-victoria' ),
        'message' => __( 'No posts found in this archive.', 'aries-victoria' ),
      ] ); ?>

    <?php endif; ?>

  </div>
</main>

<?php get_footer(); ?>
