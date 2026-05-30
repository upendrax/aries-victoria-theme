<?php
/**
 * Aries Victoria — Product Loop Start
 * ──────────────────────────────────────
 * Opens the product grid list. Column count is read from
 * WooCommerce's loop prop so it can be overridden per context
 * (related products, upsells, etc. use smaller counts).
 * The CSS uses --shop-cols custom property set on [data-shop-main]
 * for the primary shop grid; the columns-N class is preserved for
 * context-specific grids (e.g. related products).
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

// Set total so wc_get_loop_prop('total') works in archive templates.
wc_set_loop_prop( 'loop', 0 );
if ( ! wc_get_loop_prop( 'is_shortcode' ) ) {
    global $wp_query;
    wc_set_loop_prop( 'total',       $wp_query->found_posts ?? 0 );
    wc_set_loop_prop( 'total_pages', $wp_query->max_num_pages ?? 1 );
}

$cols = wc_get_loop_prop( 'columns' )
      ?: absint( apply_filters( 'loop_shop_columns', wc_get_default_products_per_row() ) );
?>
<ul <?php wc_product_class( 'products product-grid columns-' . $cols ); ?> data-product-grid>
