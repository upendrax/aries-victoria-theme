<?php
/**
 * Aries Victoria — WooCommerce Setup
 * ─────────────────────────────────────
 * WooCommerce-specific theme configuration.
 * Removes default WC markup we replace with
 * our own templates, and configures core behaviour.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove WooCommerce default styles.
 * We ship our own complete WC stylesheet.
 */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );


/**
 * Disable default WooCommerce wrappers.
 * Our templates wrap content correctly.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper',     10 );
remove_action( 'woocommerce_after_main_content',  'woocommerce_output_content_wrapper_end', 10 );


/**
 * Add our own wrappers.
 */
function aries_wc_wrapper_start(): void {
    echo '<main id="main-content" class="av-main wc-main">';
}

function aries_wc_wrapper_end(): void {
    echo '</main>';
}

add_action( 'woocommerce_before_main_content', 'aries_wc_wrapper_start', 10 );
add_action( 'woocommerce_after_main_content',  'aries_wc_wrapper_end',   10 );


/**
 * Remove WooCommerce sidebar (we have our own filter drawer).
 */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );


/**
 * Move breadcrumbs.
 *
 * On shop/category archives the breadcrumb is rendered directly in
 * archive-product.php's .shop-header section, so we only need the
 * hook for single product pages.
 *
 * We remove WC's default position (woocommerce_before_main_content:20)
 * and place it before the single-product content instead.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
add_action( 'woocommerce_before_single_product',  'woocommerce_breadcrumb',  5 );


/**
 * Set breadcrumb separator.
 *
 * @param  array $defaults  Default breadcrumb args.
 * @return array            Modified args.
 */
function aries_breadcrumb_defaults( array $defaults ): array {
    $defaults['delimiter']   = '<li class="breadcrumb__sep" aria-hidden="true">/</li>';
    $defaults['wrap_before'] = '<nav class="breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'aries-victoria' ) . '"><ol class="breadcrumb__list">';
    $defaults['wrap_after']  = '</ol></nav>';
    $defaults['before']      = '<li class="breadcrumb__item">';
    $defaults['after']       = '</li>';
    return $defaults;
}
add_filter( 'woocommerce_breadcrumb_defaults', 'aries_breadcrumb_defaults' );


/**
 * Adjust number of products per row on shop/archive.
 */
add_filter( 'loop_shop_columns', fn() => 4 );


/**
 * Adjust number of products per page.
 */
add_filter( 'loop_shop_per_page', fn() => 16 );


/**
 * Show product count and ordering on shop page.
 */
add_filter( 'woocommerce_show_page_title', '__return_false' );


/**
 * Custom "added to cart" message.
 *
 * @param  string $message  Default message.
 * @return string           Custom message.
 */
function aries_add_to_cart_message( string $message ): string {
    return esc_html__( 'Added to your cart.', 'aries-victoria' );
}
add_filter( 'wc_add_to_cart_message_html', 'aries_add_to_cart_message' );


/**
 * Remove "added to cart" notice — we show our own toast.
 */
// add_filter( 'wc_add_to_cart_message_html', '__return_empty_string' );


/**
 * Disable WooCommerce's default zoom — we implement our own.
 */
add_filter( 'woocommerce_single_product_zoom_enabled', '__return_false' );
