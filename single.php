<?php
/**
 * Aries Victoria — Single Post Template
 *
 * @package AriasVictoria
 */

get_header();
?>

<main id="main-content" class="av-main av-main--single">
  <div class="av-container av-container--narrow">

    <?php while ( have_posts() ) : the_post(); ?>

      <article id="post-<?php the_ID(); ?>" <?php post_class( 'single-post' ); ?>>

        <header class="single-post__header">
          <?php the_title( '<h1 class="single-post__title">', '</h1>' ); ?>
          <div class="single-post__meta">
            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
              <?php echo esc_html( get_the_date() ); ?>
            </time>
            <?php if ( get_the_author() ) : ?>
              <span class="single-post__author">
                <?php esc_html_e( 'by', 'aries-victoria' ); ?>
                <?php the_author_posts_link(); ?>
              </span>
            <?php endif; ?>
          </div>
        </header>

        <?php if ( has_post_thumbnail() ) : ?>
          <div class="single-post__thumbnail">
            <?php the_post_thumbnail( 'av-hero', [
              'loading' => 'eager',
              'alt'     => get_the_title(),
            ] ); ?>
          </div>
        <?php endif; ?>

        <div class="entry-content av-prose">
          <?php the_content(); ?>
        </div>

        <?php
        wp_link_pages( [
          'before' => '<div class="page-links">',
          'after'  => '</div>',
        ] );
        ?>

        <footer class="single-post__footer">
          <?php the_tags( '<div class="single-post__tags">', ', ', '</div>' ); ?>
        </footer>

        <?php if ( comments_open() || get_comments_number() ) : ?>
          <?php comments_template(); ?>
        <?php endif; ?>

      </article>

    <?php endwhile; ?>

  </div>
</main>

<?php get_footer(); ?>
