<?php
/**
 * Aries Victoria — Script & Style Enqueue
 * ─────────────────────────────────────────
 * Registers and enqueues all CSS and JavaScript.
 * Assets are loaded conditionally where possible.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;


/**
 * Enqueue global theme assets — loaded on every frontend page.
 */
function aries_enqueue_global_assets(): void {

    // ── Google Fonts ──────────────────────────────────────────────────────────
    wp_enqueue_style(
        'aries-google-fonts',
        'https://fonts.googleapis.com/css2?family=Archivo+Black&display=swap',
        [],
        null
    );


    // ── Main Stylesheet ───────────────────────────────────────────────────────
    wp_enqueue_style(
        'aries-victoria',
        AV_ASSETS . '/css/main.css',
        [ 'aries-google-fonts' ],
        AV_VERSION
    );


    // ── Swiper.js (Carousel / Gallery) ───────────────────────────────────────
    wp_enqueue_style(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        [],
        '11.0.0'
    );

    wp_enqueue_script(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        [],
        '11.0.0',
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );


    // ── Alpine.js plugins — MUST be declared before (and as deps of) Alpine ────
    // With defer, scripts execute in document order. Plugins register their
    // 'alpine:init' listeners before Alpine.start() fires, so by the time
    // Alpine processes the DOM all directives (x-collapse, etc.) are available.
    wp_enqueue_script(
        'alpinejs-collapse',
        'https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.14.1/dist/cdn.min.js',
        [],
        '3.14.1',
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

    // ── Alpine.js (Reactive UI) ───────────────────────────────────────────────
    // Depends on plugins so WordPress outputs plugin scripts first.
    wp_enqueue_script(
        'alpinejs',
        'https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js',
        [ 'alpinejs-collapse' ],
        '3.14.1',
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

    /*
     * Stub Alpine stores — MUST run before Alpine.start() processes the DOM.
     *
     * wp_add_inline_script with 'before' outputs an inline <script> tag that
     * executes synchronously (not deferred) before the Alpine <script defer> tag.
     * The 'alpine:init' listener is therefore registered in advance, and when
     * Alpine eventually fires the event (deferred, after HTML parsing) the stores
     * already exist — so x-show="$store.cart.open" never evaluates against an
     * undefined store.
     *
     * main.js then patches these stubs with the full methods that need
     * lockScroll() / emit(), which aren't available until main.js runs.
     */
    $alpine_stub_stores = <<<'JS'
document.addEventListener("alpine:init", function () {
    Alpine.store("cart", {
        open: false, count: 0,
        openDrawer:  function() { this.open = true;  },
        closeDrawer: function() { this.open = false; }
    });
    Alpine.store("menu", {
        open: false,
        toggle: function() { this.open = !this.open; },
        close:  function() { this.open = false; }
    });
    Alpine.store("filters", {
        open: false, _scrollLocked: false,
        openFilters: function() { this.open = true; },
        close:       function() { this.open = false; },
        toggle:      function() { this.open ? this.close() : this.openFilters(); }
    });
    Alpine.store("search", {
        open: false,
        openSearch: function() { this.open = true;  },
        close:      function() { this.open = false; }
    });
});
JS;
    wp_add_inline_script( 'alpinejs', $alpine_stub_stores, 'before' );


    // ── Main Theme JS ─────────────────────────────────────────────────────────
    wp_enqueue_script(
        'aries-victoria',
        AV_ASSETS . '/js/main.js',
        [ 'swiper', 'alpinejs' ],
        AV_VERSION,
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

    // ── Component JS — Cart Drawer ────────────────────────────────────────────
    wp_enqueue_script(
        'aries-cart-drawer',
        AV_ASSETS . '/js/components/cart-drawer.js',
        [ 'aries-victoria', 'jquery', 'wc-cart-fragments' ],
        AV_VERSION,
        [ 'in_footer' => true ]
    );

    // ── Component JS — Quantity Input ─────────────────────────────────────────
    wp_enqueue_script(
        'aries-quantity-input',
        AV_ASSETS . '/js/components/quantity-input.js',
        [ 'aries-victoria' ],
        AV_VERSION,
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

    // ── Component JS — Password Toggle ────────────────────────────────────────
    wp_enqueue_script(
        'aries-password-toggle',
        AV_ASSETS . '/js/components/password-toggle.js',
        [ 'aries-victoria' ],
        AV_VERSION,
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

    // ── Component JS — Toggle (switch) ────────────────────────────────────────
    wp_enqueue_script(
        'aries-toggle',
        AV_ASSETS . '/js/components/toggle.js',
        [ 'aries-victoria' ],
        AV_VERSION,
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

    // ── Component JS — Product Card ───────────────────────────────────────────
    wp_enqueue_script(
        'aries-product-card',
        AV_ASSETS . '/js/components/product-card.js',
        [ 'aries-victoria' ],
        AV_VERSION,
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

    // ── Component JS — Mobile Drill-Down Navigation ───────────────────────────
    wp_enqueue_script(
        'aries-mobile-nav',
        AV_ASSETS . '/js/components/mobile-nav.js',
        [ 'aries-victoria' ],
        AV_VERSION,
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

    // ── Component JS — Shop Filter Panel ─────────────────────────────────────
    wp_enqueue_script(
        'aries-shop-filters',
        AV_ASSETS . '/js/components/shop-filters.js',
        [ 'aries-victoria' ],
        AV_VERSION,
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

    // Pass global PHP data to JS
    wp_localize_script( 'aries-victoria', 'AriesVictoria', [
        'ajax_url'   => admin_url( 'admin-ajax.php' ),
        'nonce'      => wp_create_nonce( 'av_nonce' ),
        'cart_nonce' => wp_create_nonce( 'av-cart-nonce' ),
        'isLoggedIn' => is_user_logged_in(),
        'currency'   => function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '$',
        'i18n'       => [
            'added'         => esc_html__( 'Added to cart',    'aries-victoria' ),
            'adding'        => esc_html__( 'Adding…',          'aries-victoria' ),
            'soldOut'       => esc_html__( 'Sold Out',         'aries-victoria' ),
            'viewCart'      => esc_html__( 'View Cart',        'aries-victoria' ),
            'removeItem'    => esc_html__( 'Remove item',      'aries-victoria' ),
            'updateCart'    => esc_html__( 'Update cart',      'aries-victoria' ),
            'processing'    => esc_html__( 'Processing…',      'aries-victoria' ),
            'error_generic' => esc_html__( 'Something went wrong. Please try again.', 'aries-victoria' ),
        ],
    ] );

}
add_action( 'wp_enqueue_scripts', 'aries_enqueue_global_assets' );


/**
 * Enqueue WooCommerce-specific assets.
 * Only loaded on WooCommerce pages — keeps non-shop pages lean.
 */
function aries_enqueue_woocommerce_assets(): void {

    if ( ! function_exists( 'is_woocommerce' ) ) return;

    $is_wc_page = is_woocommerce() || is_cart() || is_checkout() || is_account_page();

    if ( ! $is_wc_page ) return;

    wp_enqueue_style(
        'aries-woocommerce',
        AV_ASSETS . '/css/woocommerce.css',
        [ 'aries-victoria' ],
        AV_VERSION
    );

    wp_enqueue_script(
        'aries-woocommerce',
        AV_ASSETS . '/js/woocommerce.js',
        [ 'aries-victoria', 'jquery', 'wc-cart-fragments' ],
        AV_VERSION,
        [ 'in_footer' => true ]
    );

}
add_action( 'wp_enqueue_scripts', 'aries_enqueue_woocommerce_assets' );


/**
 * Enqueue single product page assets.
 * CSS and JS are conditionally loaded only on product pages.
 */
function aries_enqueue_product_assets(): void {

    if ( ! is_singular( 'product' ) ) return;

    // PDP-specific stylesheet (gallery, variations, tabs)
    wp_enqueue_style(
        'aries-pdp',
        AV_ASSETS . '/css/sections/pdp.css',
        [ 'aries-victoria' ],
        AV_VERSION
    );

    // PDP JS: Swiper gallery, variation gallery swap, variation selectors
    wp_enqueue_script(
        'aries-product',
        AV_ASSETS . '/js/product.js',
        [ 'aries-victoria', 'swiper', 'jquery' ],
        AV_VERSION,
        [ 'in_footer' => true ]
    );

}
add_action( 'wp_enqueue_scripts', 'aries_enqueue_product_assets' );


/**
 * Enqueue homepage-specific assets.
 * Only loaded on the static front page — keeps all other pages lean.
 */
function aries_enqueue_homepage_assets(): void {

    if ( ! is_front_page() ) return;

    wp_enqueue_script(
        'aries-homepage',
        AV_ASSETS . '/js/homepage.js',
        [ 'aries-victoria', 'swiper' ],
        AV_VERSION,
        [ 'strategy' => 'defer', 'in_footer' => true ]
    );

}
add_action( 'wp_enqueue_scripts', 'aries_enqueue_homepage_assets' );


/**
 * Admin: Enqueue variation gallery admin scripts.
 * Only loads on the product edit screen.
 *
 * @param string $hook Current admin page hook.
 */
function aries_enqueue_admin_assets( string $hook ): void {

    global $post;

    if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) return;
    if ( ! isset( $post ) || 'product' !== $post->post_type ) return;

    wp_enqueue_media();

    wp_enqueue_style(
        'aries-admin',
        AV_ASSETS . '/css/admin.css',
        [],
        AV_VERSION
    );

    wp_enqueue_script(
        'aries-admin',
        AV_ASSETS . '/js/admin.js',
        [ 'jquery', 'media-upload' ],
        AV_VERSION,
        true
    );

    wp_localize_script( 'aries-admin', 'AriesAdmin', [
        'strings' => [
            'addImages'    => esc_html__( 'Add Variation Gallery Images', 'aries-victoria' ),
            'useImages'    => esc_html__( 'Use these images',             'aries-victoria' ),
            'removeImage'  => esc_html__( 'Remove',                       'aries-victoria' ),
        ],
    ] );

}
add_action( 'admin_enqueue_scripts', 'aries_enqueue_admin_assets' );


/**
 * Remove the WordPress version query string from asset URLs in production.
 * Prevents version fingerprinting — cache busting is handled via AV_VERSION.
 */
function aries_remove_wp_version_from_assets( string $src ): string {
    return $src ? remove_query_arg( 'ver', $src ) : $src;
}
// Uncomment for production:
// add_filter( 'style_loader_src',  'aries_remove_wp_version_from_assets' );
// add_filter( 'script_loader_src', 'aries_remove_wp_version_from_assets' );
