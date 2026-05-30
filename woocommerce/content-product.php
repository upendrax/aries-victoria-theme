<?php
/**
 * Aries Victoria — Product Loop Item
 * ─────────────────────────────────────
 * Wraps each product card in a valid <li> so it sits correctly
 * inside the <ul class="products"> loop container.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product || ! $product->is_visible() ) return;
?>
<li <?php wc_product_class( '', $product ); ?>>
    <?php aries_component( 'components/product-card', [
        'product'       => $product,
        'show_swatches' => true,
        'image_ratio'   => 'portrait',
        'context'       => wc_get_loop_prop( 'name' ) ?: 'shop',
    ] ); ?>
</li>
