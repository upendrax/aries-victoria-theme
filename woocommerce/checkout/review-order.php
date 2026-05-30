<?php
/**
 * Aries Victoria — Checkout Order Review Table
 * ──────────────────────────────────────────────
 * Renders the order summary in the right column of the checkout page.
 * Displays cart items, subtotal, shipping, taxes, and total.
 *
 * NOTE: The payment section is NOT rendered here — it is placed in the
 * left column via woocommerce_checkout_payment() in form-checkout.php,
 * with the callback removed from this hook in inc/woocommerce/hooks.php.
 *
 * @package AriasVictoria
 * @see     WC template: templates/checkout/review-order.php
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="checkout-review-table woocommerce-checkout-review-order-table">

    <!-- ── Cart Items ──────────────────────────────────────────────────────── -->
    <ul class="checkout-review__items" aria-label="<?php esc_attr_e( 'Order items', 'aries-victoria' ); ?>">

        <?php do_action( 'woocommerce_review_order_before_cart_contents' ); ?>

        <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :

            $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
            $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

            if ( ! $_product || ! $_product->exists() || 0 === $cart_item['quantity'] ) continue;
            if ( ! apply_filters( 'woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key ) ) continue;

            $thumbnail_id  = $_product->get_image_id();
            $thumbnail_url = $thumbnail_id
                ? wp_get_attachment_image_url( $thumbnail_id, 'av-cart-thumb' )
                : wc_placeholder_img_src( 'av-cart-thumb' );

            $product_name = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
        ?>

            <li class="checkout-review__item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">

                <div class="checkout-review__item-image">
                    <img
                        src="<?php echo esc_url( $thumbnail_url ); ?>"
                        alt="<?php echo esc_attr( $product_name ); ?>"
                        width="56"
                        height="56"
                        loading="lazy"
                    />
                    <span class="checkout-review__item-qty" aria-label="<?php echo esc_attr( sprintf( __( 'Quantity: %d', 'woocommerce' ), $cart_item['quantity'] ) ); ?>">
                        <?php echo esc_html( $cart_item['quantity'] ); ?>
                    </span>
                </div>

                <div class="checkout-review__item-details">
                    <span class="checkout-review__item-name">
                        <?php echo wp_kses_post( $product_name ); ?>
                        <?php echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore ?>
                    </span>
                </div>

                <div class="checkout-review__item-price">
                    <?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // phpcs:ignore ?>
                </div>

            </li>

        <?php endforeach; ?>

        <?php do_action( 'woocommerce_review_order_after_cart_contents' ); ?>

    </ul><!-- /.checkout-review__items -->


    <!-- ── Totals ──────────────────────────────────────────────────────────── -->
    <div class="checkout-review__totals">

        <!-- Subtotal -->
        <?php do_action( 'woocommerce_review_order_before_subtotal' ); ?>
        <div class="checkout-review__row">
            <span class="checkout-review__label"><?php esc_html_e( 'Subtotal', 'woocommerce' ); ?></span>
            <span class="checkout-review__value"><?php wc_cart_totals_subtotal_html(); ?></span>
        </div>
        <?php do_action( 'woocommerce_review_order_after_subtotal' ); ?>

        <!-- Coupons -->
        <?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
            <div class="checkout-review__row checkout-review__row--coupon">
                <span class="checkout-review__label">
                    <?php wc_cart_totals_coupon_label( $coupon ); ?>
                </span>
                <span class="checkout-review__value checkout-review__value--discount">
                    <?php wc_cart_totals_coupon_html( $coupon ); ?>
                </span>
            </div>
        <?php endforeach; ?>

        <!-- Shipping -->
        <?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
            <?php do_action( 'woocommerce_review_order_before_shipping' ); ?>
            <?php wc_cart_totals_shipping_html(); ?>
            <?php do_action( 'woocommerce_review_order_after_shipping' ); ?>
        <?php endif; ?>

        <!-- Fees -->
        <?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
            <div class="checkout-review__row">
                <span class="checkout-review__label"><?php echo esc_html( $fee->name ); ?></span>
                <span class="checkout-review__value"><?php wc_cart_totals_fee_html( $fee ); ?></span>
            </div>
        <?php endforeach; ?>

        <!-- Tax (if displayed separately) -->
        <?php if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) : ?>
            <?php if ( 'itemized' === get_option( 'woocommerce_tax_total_display' ) ) : ?>
                <?php foreach ( WC()->cart->get_tax_totals() as $code => $tax ) : ?>
                    <div class="checkout-review__row">
                        <span class="checkout-review__label"><?php echo esc_html( $tax->label ); ?></span>
                        <span class="checkout-review__value"><?php echo wp_kses_post( $tax->formatted_amount ); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="checkout-review__row">
                    <span class="checkout-review__label"><?php echo esc_html( WC()->countries->tax_or_vat() ); ?></span>
                    <span class="checkout-review__value"><?php wc_cart_totals_taxes_total_html(); ?></span>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php do_action( 'woocommerce_review_order_before_order_total' ); ?>

        <!-- Total -->
        <div class="checkout-review__row checkout-review__row--total">
            <span class="checkout-review__label"><?php esc_html_e( 'Total', 'woocommerce' ); ?></span>
            <span class="checkout-review__value"><?php wc_cart_totals_order_total_html(); ?></span>
        </div>

        <?php do_action( 'woocommerce_review_order_after_order_total' ); ?>

    </div><!-- /.checkout-review__totals -->

</div><!-- /.checkout-review-table -->
