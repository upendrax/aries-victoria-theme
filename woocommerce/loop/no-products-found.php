<?php
/**
 * Aries Victoria — No Products Found
 * ──────────────────────────────────────
 * Shown when the loop query returns no products.
 * Provides actionable options: clear filters or browse all.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$shop_url = function_exists( 'wc_get_page_permalink' )
    ? wc_get_page_permalink( 'shop' )
    : home_url( '/' );
?>

<div class="shop-empty-state woocommerce-no-products-found">

  <div class="shop-empty-state__icon" aria-hidden="true">
    <!-- Simple circle with X pattern -->
    <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="shop-empty-state__svg">
      <circle cx="32" cy="32" r="30" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 4"/>
      <path d="M20 20l24 24M44 20L20 44" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
    </svg>
  </div>

  <h2 class="shop-empty-state__title">
    <?php esc_html_e( 'No products found', 'aries-victoria' ); ?>
  </h2>

  <p class="shop-empty-state__desc">
    <?php esc_html_e( 'Try adjusting your filters or browse our full collection.', 'aries-victoria' ); ?>
  </p>

  <div class="shop-empty-state__actions">

    <?php
    // If filters are active, show a clear-filters button
    $has_filters = ! empty( $_GET['filter_color'] )
                || ! empty( $_GET['filter_size'] )
                || ! empty( $_GET['min_price'] )
                || ! empty( $_GET['max_price'] )
                || ! empty( $_GET['instock_only'] );

    if ( $has_filters ) :
      $clear_url = remove_query_arg( [
          'filter_color', 'filter_size',
          'min_price', 'max_price', 'instock_only', 'paged',
      ] );
    ?>
      <?php aries_component( 'components/button', [
          'label'   => __( 'Clear Filters', 'aries-victoria' ),
          'variant' => 'outline',
          'href'    => $clear_url,
          'attrs'   => [ 'class' => 'btn btn--outline' ],
      ] ); ?>
    <?php endif; ?>

    <?php aries_component( 'components/button', [
        'label'   => __( 'Browse All Products', 'aries-victoria' ),
        'variant' => 'primary',
        'href'    => esc_url( $shop_url ),
    ] ); ?>

  </div><!-- /.shop-empty-state__actions -->

</div><!-- /.shop-empty-state -->
