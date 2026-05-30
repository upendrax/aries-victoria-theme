<?php
/**
 * Aries Victoria — Related Products
 * ────────────────────────────────────
 * Renders the "You may also like" related products section below the PDP tabs.
 * Uses the same product-card component as the shop archive.
 *
 * @package AriasVictoria
 * @see     WC template: templates/single-product/related.php
 */

defined( 'ABSPATH' ) || exit;

if ( ! $related_products ) return;

$heading = apply_filters(
    'woocommerce_product_related_products_heading',
    __( 'You may also like', 'woocommerce' )
);
?>

<section class="product-related" aria-labelledby="related-products-heading">

    <div class="container">

        <h2 class="product-related__heading" id="related-products-heading">
            <?php echo esc_html( $heading ); ?>
        </h2>

        <?php woocommerce_product_loop_start(); ?>

        <?php foreach ( $related_products as $related_product ) : ?>
            <?php
            $post_object = get_post( $related_product->get_id() );
            setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
            wc_get_template_part( 'content', 'product' );
            ?>
        <?php endforeach; ?>

        <?php woocommerce_product_loop_end(); ?>

    </div><!-- /.container -->

</section><!-- /.product-related -->

<?php wp_reset_postdata(); ?>
