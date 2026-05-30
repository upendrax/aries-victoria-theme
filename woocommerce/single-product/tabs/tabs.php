<?php
/**
 * Aries Victoria — Product Tabs
 * ────────────────────────────────
 * Renders Description, Additional Information, and Reviews tabs.
 * Alpine.js drives the tab state — no page reload needed.
 *
 * @package AriasVictoria
 * @see     WC template: templates/single-product/tabs/tabs.php
 */

defined( 'ABSPATH' ) || exit;

/**
 * Filter tabs.
 * @see woocommerce_default_product_tabs()
 * @see woocommerce_sort_product_tabs()
 */
$product_tabs = apply_filters( 'woocommerce_product_tabs', [] );

if ( empty( $product_tabs ) ) return;
?>

<section class="product-tabs-section" aria-label="<?php esc_attr_e( 'Product information', 'aries-victoria' ); ?>">

    <div class="container">
        <div
            class="product-tabs"
            x-data="{ activeTab: '<?php echo esc_attr( array_key_first( $product_tabs ) ); ?>' }"
        >

            <!-- ── Tab List ─────────────────────────────────────────────── -->
            <div class="product-tabs__nav" role="tablist">
                <?php foreach ( $product_tabs as $key => $product_tab ) : ?>
                    <button
                        role="tab"
                        class="product-tabs__trigger"
                        :class="{ 'is-active': activeTab === '<?php echo esc_attr( $key ); ?>' }"
                        :aria-selected="activeTab === '<?php echo esc_attr( $key ); ?>'"
                        :tabindex="activeTab === '<?php echo esc_attr( $key ); ?>' ? 0 : -1"
                        @click="activeTab = '<?php echo esc_attr( $key ); ?>'"
                        @keydown.arrow-right.prevent="
                            let tabs = $el.parentElement.querySelectorAll('[role=tab]');
                            let idx  = Array.from(tabs).indexOf($el);
                            tabs[(idx + 1) % tabs.length].focus();
                            tabs[(idx + 1) % tabs.length].click();
                        "
                        @keydown.arrow-left.prevent="
                            let tabs = $el.parentElement.querySelectorAll('[role=tab]');
                            let idx  = Array.from(tabs).indexOf($el);
                            tabs[(idx - 1 + tabs.length) % tabs.length].focus();
                            tabs[(idx - 1 + tabs.length) % tabs.length].click();
                        "
                        id="tab-<?php echo esc_attr( $key ); ?>"
                        aria-controls="tabpanel-<?php echo esc_attr( $key ); ?>"
                    >
                        <?php echo wp_kses_post( apply_filters( 'woocommerce_product_' . $key . '_tab_title', $product_tab['title'], $key ) ); ?>
                    </button>
                <?php endforeach; ?>
            </div><!-- /.product-tabs__nav -->

            <!-- ── Tab Panels ──────────────────────────────────────────── -->
            <div class="product-tabs__panels">
                <?php foreach ( $product_tabs as $key => $product_tab ) : ?>

                    <div
                        role="tabpanel"
                        id="tabpanel-<?php echo esc_attr( $key ); ?>"
                        aria-labelledby="tab-<?php echo esc_attr( $key ); ?>"
                        class="product-tabs__panel woocommerce-Tabs-panel woocommerce-Tabs-panel--<?php echo esc_attr( $key ); ?>"
                        x-show="activeTab === '<?php echo esc_attr( $key ); ?>'"
                        x-transition:enter="product-tabs__panel-enter"
                        x-transition:enter-start="product-tabs__panel-enter-start"
                        x-transition:enter-end="product-tabs__panel-enter-end"
                    >
                        <?php
                        if ( isset( $product_tab['callback'] ) ) {
                            call_user_func( $product_tab['callback'], $key, $product_tab );
                        }
                        ?>
                    </div>

                <?php endforeach; ?>
            </div><!-- /.product-tabs__panels -->

        </div><!-- /.product-tabs -->
    </div><!-- /.container -->

</section><!-- /.product-tabs-section -->

<?php do_action( 'woocommerce_product_after_tabs' ); ?>
