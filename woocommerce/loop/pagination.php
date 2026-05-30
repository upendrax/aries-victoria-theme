<?php
/**
 * Aries Victoria — Shop Pagination
 * ───────────────────────────────────
 * Custom-styled pagination that overrides WooCommerce's default.
 * Uses paginate_links() with an array return type for full control
 * over the rendered markup.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$total_pages = wc_get_loop_prop( 'total_pages' );
$current     = max( 1, get_query_var( 'paged' ) );

if ( $total_pages <= 1 ) return;

$base = esc_url_raw(
    str_replace(
        999999999,
        '%#%',
        remove_query_arg( 'add-to-cart', get_pagenum_link( 999999999, false ) )
    )
);

$prev_icon = '<span aria-hidden="true">'
           . aries_get_icon( 'chevron-left', [ 'class' => 'icon icon--sm' ] )
           . '</span>';
$next_icon = '<span aria-hidden="true">'
           . aries_get_icon( 'chevron-right', [ 'class' => 'icon icon--sm' ] )
           . '</span>';

$args = apply_filters( 'woocommerce_pagination_args', [
    'base'      => $base,
    'format'    => '',
    'add_args'  => false,
    'current'   => $current,
    'total'     => $total_pages,
    'prev_next' => true,
    'prev_text' => $prev_icon . '<span class="sr-only">' . esc_html__( 'Previous', 'aries-victoria' ) . '</span>',
    'next_text' => '<span class="sr-only">' . esc_html__( 'Next', 'aries-victoria' ) . '</span>' . $next_icon,
    'type'      => 'array',
    'end_size'  => 1,
    'mid_size'  => 2,
] );

$links = paginate_links( $args );
if ( ! $links ) return;
?>

<nav
  class="shop-pagination woocommerce-pagination"
  role="navigation"
  aria-label="<?php esc_attr_e( 'Shop page navigation', 'aries-victoria' ); ?>">

  <ul class="shop-pagination__list page-numbers">
    <?php foreach ( $links as $link ) : ?>
      <li class="shop-pagination__item"><?php echo $link; // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
    <?php endforeach; ?>
  </ul>

  <?php if ( $total_pages > 1 ) : ?>
    <p class="shop-pagination__info sr-only">
      <?php
      printf(
          /* translators: 1: current page 2: total pages */
          esc_html__( 'Page %1$s of %2$s', 'aries-victoria' ),
          '<span>' . esc_html( $current ) . '</span>',
          '<span>' . esc_html( $total_pages ) . '</span>'
      );
      ?>
    </p>
  <?php endif; ?>

</nav><!-- /.shop-pagination -->
