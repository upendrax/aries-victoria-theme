<?php
/**
 * Aries Victoria — WooCommerce Hook Modifications
 * ──────────────────────────────────────────────────
 * Removes, moves, and replaces WooCommerce
 * default hook callbacks with theme-specific versions.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;


// ─────────────────────────────────────────────────────────────────────────────
// SHOP / ARCHIVE
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Remove default WC "result count" and "ordering" positions.
 * We render these inside our own shop header component.
 */
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_counts',  20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );


/**
 * Apply filter panel GET params to the WooCommerce product archive query.
 *
 * Handles:
 *  - filter_color[]  → tax_query on pa_color (or filtered slug)
 *  - filter_size[]   → tax_query on pa_size  (or filtered slug)
 *  - instock_only=1  → meta_query on _stock_status
 *  - min_price       → meta_query on _price (>=)
 *  - max_price       → meta_query on _price (<=)
 *
 * Hooked to 'woocommerce_product_query' which passes the WP_Query that drives
 * the product loop — so changes only affect the product archive, not other queries.
 *
 * @param WP_Query $q  The product loop WP_Query.
 */
function aries_apply_filter_query( WP_Query $q ): void {

    if ( empty( $_GET ) ) return;

    $color_attr = apply_filters( 'aries_swatch_attribute', 'pa_color' );
    $size_attr  = apply_filters( 'aries_size_attribute',   'pa_size'  );
    $color_key  = 'filter_' . str_replace( 'pa_', '', $color_attr );
    $size_key   = 'filter_' . str_replace( 'pa_', '', $size_attr );

    $active_colors = isset( $_GET[ $color_key ] )
        ? array_filter( array_map( 'sanitize_title', (array) $_GET[ $color_key ] ) )
        : [];

    $active_sizes = isset( $_GET[ $size_key ] )
        ? array_filter( array_map( 'sanitize_title', (array) $_GET[ $size_key ] ) )
        : [];

    $instock_only = ! empty( $_GET['instock_only'] ) && '1' === sanitize_text_field( $_GET['instock_only'] );
    $min_price    = isset( $_GET['min_price'] ) && is_numeric( $_GET['min_price'] )
        ? (float) $_GET['min_price'] : null;
    $max_price    = isset( $_GET['max_price'] ) && is_numeric( $_GET['max_price'] )
        ? (float) $_GET['max_price'] : null;

    // Nothing active — bail early so we don't set empty clauses
    if (
        empty( $active_colors ) &&
        empty( $active_sizes )  &&
        ! $instock_only         &&
        null === $min_price     &&
        null === $max_price
    ) {
        return;
    }

    // ── Tax query (attributes) ────────────────────────────────────────────────
    $tax_query = (array) ( $q->get( 'tax_query' ) ?: [] );

    if ( ! empty( $active_colors ) && taxonomy_exists( $color_attr ) ) {
        $tax_query[] = [
            'taxonomy' => $color_attr,
            'field'    => 'slug',
            'terms'    => $active_colors,
            'operator' => 'IN',
        ];
    }

    if ( ! empty( $active_sizes ) && taxonomy_exists( $size_attr ) ) {
        $tax_query[] = [
            'taxonomy' => $size_attr,
            'field'    => 'slug',
            'terms'    => $active_sizes,
            'operator' => 'IN',
        ];
    }

    if ( count( $tax_query ) > 1 ) {
        $tax_query['relation'] = 'AND';
    }

    if ( ! empty( $tax_query ) ) {
        $q->set( 'tax_query', $tax_query );
    }

    // ── Meta query (stock + price) ────────────────────────────────────────────
    $meta_query = (array) ( $q->get( 'meta_query' ) ?: [] );

    if ( $instock_only ) {
        $meta_query[] = [
            'key'     => '_stock_status',
            'value'   => 'instock',
            'compare' => '=',
        ];
    }

    if ( null !== $min_price && null !== $max_price ) {
        $meta_query[] = [
            'key'     => '_price',
            'value'   => [ $min_price, $max_price ],
            'compare' => 'BETWEEN',
            'type'    => 'DECIMAL(10,2)',
        ];
    } elseif ( null !== $min_price ) {
        $meta_query[] = [
            'key'     => '_price',
            'value'   => $min_price,
            'compare' => '>=',
            'type'    => 'DECIMAL(10,2)',
        ];
    } elseif ( null !== $max_price ) {
        $meta_query[] = [
            'key'     => '_price',
            'value'   => $max_price,
            'compare' => '<=',
            'type'    => 'DECIMAL(10,2)',
        ];
    }

    if ( count( $meta_query ) > 1 ) {
        $meta_query['relation'] = 'AND';
    }

    if ( ! empty( $meta_query ) ) {
        $q->set( 'meta_query', $meta_query );
    }
}
add_action( 'woocommerce_product_query', 'aries_apply_filter_query' );


/**
 * Remove default WC sale flash from archive loop.
 * Our product card component handles badges.
 */
remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );


/**
 * Remove default loop item link wrappers.
 * Our product-card.php manages its own linking.
 */
remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open',  10 );
remove_action( 'woocommerce_after_shop_loop_item',  'woocommerce_template_loop_product_link_close', 5  );


// ─────────────────────────────────────────────────────────────────────────────
// SINGLE PRODUCT
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Remove default sale flash from PDP — badge handled in gallery component.
 */
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );

/**
 * Remove default product images from the before_summary hook.
 * We call woocommerce_show_product_images() directly inside our two-column
 * layout in content-single-product.php so we control its placement.
 */
remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );


/**
 * Reorder single product summary actions.
 * Default priorities are spread inconsistently — normalise them.
 */
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title',       5  );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating',      10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price',       10 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt',     20 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta',        40 );
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing',     50 );

// Re-add in correct order for Aries Victoria layout
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title',       10 );
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating',      20 );
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price',       30 );
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt',     40 );
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 50 );
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta',        60 );


// ─────────────────────────────────────────────────────────────────────────────
// CART
// ─────────────────────────────────────────────────────────────────────────────

/**
 * AJAX: Add to cart response — return updated cart fragment data
 * used by the cart drawer to refresh without page reload.
 *
 * @param  array $fragments  Existing cart fragments.
 * @return array             Updated cart fragments.
 */
function aries_cart_fragments( array $fragments ): array {

    ob_start();
    aries_component( 'global/cart-count' );
    $fragments['[data-cart-count]'] = ob_get_clean();

    $fragments['cart_count'] = WC()->cart->get_cart_contents_count();
    $fragments['cart_total'] = WC()->cart->get_cart_total();

    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'aries_cart_fragments' );


// ─────────────────────────────────────────────────────────────────────────────
// CHECKOUT
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Remove default checkout login reminder — we have a cleaner inline version.
 * Remove default coupon form position — we render it in the order summary column.
 */
remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form',  10 );
remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );

/**
 * Move coupon form into the order summary column (right side).
 * Rendered via do_action('woocommerce_checkout_before_order_review_heading')
 * inside form-checkout.php.
 */
add_action( 'woocommerce_checkout_before_order_review_heading', 'woocommerce_checkout_coupon_form', 10 );

/**
 * Remove the payment section from the woocommerce_checkout_order_review hook.
 * We call woocommerce_checkout_payment() directly in the left column of
 * form-checkout.php so billing/payment stays together on the left side.
 */
remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );


// ─────────────────────────────────────────────────────────────────────────────
// ACCOUNT
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Custom account navigation order.
 *
 * @param  array $items  Default nav items.
 * @return array         Reordered items.
 */
function aries_account_menu_items( array $items ): array {
    $logout = $items['customer-logout'] ?? null;
    unset( $items['customer-logout'] );

    $reordered = [
        'dashboard'       => esc_html__( 'Dashboard',      'aries-victoria' ),
        'orders'          => esc_html__( 'Orders',         'aries-victoria' ),
        'edit-address'    => esc_html__( 'Addresses',      'aries-victoria' ),
        'edit-account'    => esc_html__( 'Account Details','aries-victoria' ),
        'payment-methods' => esc_html__( 'Payment',        'aries-victoria' ),
    ];

    if ( $logout ) {
        $reordered['customer-logout'] = $logout;
    }

    return $reordered;
}
add_filter( 'woocommerce_account_menu_items', 'aries_account_menu_items' );


// ─────────────────────────────────────────────────────────────────────────────
// CART DRAWER — AJAX HANDLERS
// ─────────────────────────────────────────────────────────────────────────────

/**
 * AJAX: Update cart item quantity.
 * Accepts: cart_key, qty, nonce
 */
function aries_ajax_update_cart_item(): void {
    check_ajax_referer( 'av-cart-nonce', 'nonce' );

    $cart_key = sanitize_text_field( $_POST['cart_key'] ?? '' );
    $qty      = max( 0, (int) ( $_POST['qty'] ?? 0 ) );

    if ( ! $cart_key || $qty < 0 ) {
        wp_send_json_error( [ 'message' => __( 'Invalid request.', 'aries-victoria' ) ], 400 );
    }

    if ( $qty === 0 ) {
        WC()->cart->remove_cart_item( $cart_key );
    } else {
        WC()->cart->set_quantity( $cart_key, $qty );
    }

    WC()->cart->calculate_totals();

    wp_send_json_success( [
        'cart_count'   => WC()->cart->get_cart_contents_count(),
        'cart_total'   => WC()->cart->get_cart_total(),
        'cart_subtotal' => WC()->cart->get_cart_subtotal(),
    ] );
}
add_action( 'wp_ajax_av_update_cart_item',        'aries_ajax_update_cart_item' );
add_action( 'wp_ajax_nopriv_av_update_cart_item', 'aries_ajax_update_cart_item' );


/**
 * AJAX: Remove a cart item entirely.
 * Accepts: cart_key, nonce
 */
function aries_ajax_remove_cart_item(): void {
    check_ajax_referer( 'av-cart-nonce', 'nonce' );

    $cart_key = sanitize_text_field( $_POST['cart_key'] ?? '' );

    if ( ! $cart_key ) {
        wp_send_json_error( [ 'message' => __( 'Invalid request.', 'aries-victoria' ) ], 400 );
    }

    WC()->cart->remove_cart_item( $cart_key );
    WC()->cart->calculate_totals();

    wp_send_json_success( [
        'cart_count' => WC()->cart->get_cart_contents_count(),
        'is_empty'   => WC()->cart->is_empty(),
    ] );
}
add_action( 'wp_ajax_av_remove_cart_item',        'aries_ajax_remove_cart_item' );
add_action( 'wp_ajax_nopriv_av_remove_cart_item', 'aries_ajax_remove_cart_item' );


// ─────────────────────────────────────────────────────────────────────────────
// SEARCH — AJAX LIVE SEARCH
// ─────────────────────────────────────────────────────────────────────────────

/**
 * AJAX: Live product search returning JSON results.
 * Accepts: query, nonce
 * Returns: { results: [ { id, name, name_highlighted, url, thumbnail, price_html, category, badge } ] }
 */
function aries_ajax_live_search(): void {
    check_ajax_referer( 'av_nonce', 'nonce' );

    $query = sanitize_text_field( trim( $_POST['query'] ?? '' ) );

    if ( strlen( $query ) < 2 ) {
        wp_send_json_success( [ 'results' => [] ] );
    }

    $args = [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => apply_filters( 'aries_live_search_limit', 8 ),
        's'              => $query,
        'meta_query'     => [ // phpcs:ignore WordPress.DB.SlowDBQuery
            [
                'key'     => '_visibility',
                'value'   => [ 'catalog', 'visible' ],
                'compare' => 'IN',
            ],
        ],
    ];

    // Use WC product query which respects stock status, visibility etc.
    $products = new WP_Query( apply_filters( 'aries_live_search_args', $args, $query ) );

    $results = [];

    if ( $products->have_posts() ) {
        while ( $products->have_posts() ) {
            $products->the_post();
            $product = wc_get_product( get_the_ID() );
            if ( ! $product || ! $product->is_visible() ) continue;

            // Thumbnail
            $thumb_id  = $product->get_image_id();
            $thumb_url = $thumb_id
                ? wp_get_attachment_image_url( $thumb_id, 'av-cart-thumb' )
                : '';

            // Category
            $terms       = get_the_terms( $product->get_id(), 'product_cat' );
            $category    = '';
            if ( $terms && ! is_wp_error( $terms ) ) {
                // Use the deepest (last) non-uncategorised term
                foreach ( array_reverse( $terms ) as $term ) {
                    if ( 'uncategorized' !== $term->slug ) {
                        $category = $term->name;
                        break;
                    }
                }
            }

            // Badge
            $badge = '';
            if ( $product->is_on_sale() ) {
                $badge = __( 'Sale', 'aries-victoria' );
            } elseif ( $product->is_featured() ) {
                $badge = __( 'Featured', 'aries-victoria' );
            } elseif ( 'instock' !== $product->get_stock_status() ) {
                $badge = __( 'Sold Out', 'aries-victoria' );
            }

            // Highlight matched query in name
            $name = $product->get_name();
            $name_highlighted = preg_replace(
                '/(' . preg_quote( $query, '/' ) . ')/iu',
                '<mark>$1</mark>',
                esc_html( $name )
            );

            $results[] = [
                'id'               => $product->get_id(),
                'name'             => $name,
                'name_highlighted' => $name_highlighted,
                'url'              => get_permalink( $product->get_id() ),
                'thumbnail'        => $thumb_url,
                'price_html'       => $product->get_price_html(),
                'category'         => $category,
                'badge'            => $badge,
            ];
        }
        wp_reset_postdata();
    }

    wp_send_json_success( [ 'results' => $results ] );
}
add_action( 'wp_ajax_av_live_search',        'aries_ajax_live_search' );
add_action( 'wp_ajax_nopriv_av_live_search', 'aries_ajax_live_search' );
