<?php
/**
 * Aries Victoria — Simple Product Add to Cart
 * ──────────────────────────────────────────────
 * Renders the quantity input + "Add to cart" button for simple products.
 * Uses the same .product-atc layout as the variable product template.
 *
 * @package AriasVictoria
 * @see     WC template: templates/single-product/add-to-cart/simple.php
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product->is_purchasable() ) return;
?>

<?php do_action( 'woocommerce_before_add_to_cart_form' ); ?>

<form class="cart" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data'>

    <?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>

    <?php if ( $product->is_in_stock() ) : ?>

        <div class="product-atc">

            <input type="hidden" name="quantity" value="1" />

            <button
                type="submit"
                name="add-to-cart"
                value="<?php echo esc_attr( $product->get_id() ); ?>"
                class="single_add_to_cart_button btn btn--primary btn--lg product-atc__button"
                aria-label="<?php echo esc_attr( $product->single_add_to_cart_text() ); ?>"
            >
                <?php echo esc_html( $product->single_add_to_cart_text() ); ?>
            </button>

        </div><!-- /.product-atc -->

    <?php else : ?>

        <p class="product-atc__out-of-stock stock out-of-stock">
            <?php esc_html_e( 'Out of stock', 'woocommerce' ); ?>
        </p>

    <?php endif; ?>

    <?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>


</form>

<?php do_action( 'woocommerce_after_add_to_cart_form' ); ?>
