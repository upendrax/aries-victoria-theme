<?php
/**
 * Aries Victoria — Single Product Content
 * ──────────────────────────────────────────
 * Two-column product layout:
 *   Left  — gallery column (2-col CSS grid desktop, Swiper carousel mobile)
 *   Right — product summary (sticky, scrolls independently)
 *
 * @package AriasVictoria
 * @see     WC template: templates/content-single-product.php
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product || ! $product->is_visible() ) return;

/**
 * Hook: woocommerce_before_single_product.
 * Outputs WC notices (archived products, purchase restrictions, etc.)
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
    echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput
    return;
}
?>

<article <?php wc_product_class( 'product-single', $product ); ?>>

    <div class="product-layout container">

        <!-- ── Gallery Column ──────────────────────────────────────────────── -->
        <div class="product-gallery-col">
            <?php
            /**
             * woocommerce_show_product_images() renders our overridden
             * woocommerce/single-product/product-image.php template.
             * It is called directly here so we can place it inside our
             * custom two-column flex layout. The default hook on
             * woocommerce_before_single_product_summary is removed in
             * inc/woocommerce/hooks.php so images don't render twice.
             */
            woocommerce_show_product_images();
            ?>
        </div>

        <!-- ── Summary Column ─────────────────────────────────────────────── -->
        <div class="product-summary-col">
            <div class="product-summary">
                <?php
                /**
                 * Hook: woocommerce_single_product_summary.
                 * Priorities reordered in inc/woocommerce/hooks.php:
                 *   10 — title
                 *   20 — rating
                 *   30 — price
                 *   40 — excerpt (short description)
                 *   50 — add to cart
                 *   60 — meta (SKU, categories, tags)
                 */
                do_action( 'woocommerce_single_product_summary' );
                ?>
            </div><!-- /.product-summary -->
        </div><!-- /.product-summary-col -->

    </div><!-- /.product-layout -->

    <?php
    /**
     * Hook: woocommerce_after_single_product_summary.
     * — Tabs at priority 10
     * — Upsells at priority 15
     * — Related products at priority 20
     */
    do_action( 'woocommerce_after_single_product_summary' );
    ?>

</article><!-- /.product-single -->

<?php
do_action( 'woocommerce_after_single_product' );
