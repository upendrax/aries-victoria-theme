<?php
/**
 * Aries Victoria — Checkout Form
 * ─────────────────────────────────
 * Two-column layout:
 *   Left  — customer details (billing, shipping) + payment + Place Order
 *   Right — order summary (products, totals) + coupon code (sticky)
 *
 * The payment section is removed from the woocommerce_checkout_order_review hook
 * in inc/woocommerce/hooks.php and called directly here in the left column.
 *
 * @package AriasVictoria
 * @see     WC template: templates/checkout/form-checkout.php
 * @see     inc/woocommerce/hooks.php — payment hook removal
 */

defined( 'ABSPATH' ) || exit;

// Redirect to shop if cart is empty
if ( WC()->cart->is_empty() ) {
    /* translators: %s: shop URL */
    wc_add_notice( sprintf( __( 'Your cart is empty. <a href="%s">Continue shopping</a>.', 'woocommerce' ), esc_url( wc_get_page_permalink( 'shop' ) ) ) );
    wp_safe_redirect( wc_get_page_permalink( 'shop' ) );
    exit;
}

/**
 * Hook: woocommerce_before_checkout_form.
 * — Outputs WC notices, login prompts, etc.
 */
do_action( 'woocommerce_before_checkout_form', $checkout );
?>

<div class="checkout-page">
    <div class="container">

        <form
            name="checkout"
            method="post"
            class="checkout woocommerce-checkout checkout-layout"
            action="<?php echo esc_url( wc_get_checkout_url() ); ?>"
            enctype="multipart/form-data"
        >

            <!-- ───────────────────────────────────────────────────────────────
                 LEFT COLUMN — Customer details + Payment
                 ─────────────────────────────────────────────────────────────── -->
            <div class="checkout-col checkout-col--details">

                <?php if ( $checkout->get_checkout_fields() ) : ?>

                    <?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

                    <div id="customer_details">

                        <!-- ── Billing / Contact ────────────────────────── -->
                        <div class="checkout-section" id="checkout-billing">
                            <?php do_action( 'woocommerce_checkout_billing' ); ?>
                        </div>

                        <!-- ── Shipping Address ─────────────────────────── -->
                        <?php if ( WC()->cart->needs_shipping_address() ) : ?>
                        <div class="checkout-section" id="checkout-shipping">
                            <?php do_action( 'woocommerce_checkout_shipping' ); ?>
                        </div>
                        <?php endif; ?>

                    </div><!-- /#customer_details -->

                    <?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

                <?php endif; ?>

                <!-- ── Payment Methods ───────────────────────────────────── -->
                <!-- Rendered here (not inside order_review hook) so payment  -->
                <!-- stays alongside customer details in the left column.     -->
                <div class="checkout-section checkout-section--payment" id="checkout-payment">
                    <?php woocommerce_checkout_payment(); ?>
                </div>

            </div><!-- /.checkout-col--details -->


            <!-- ───────────────────────────────────────────────────────────────
                 RIGHT COLUMN — Order Summary (sticky)
                 ─────────────────────────────────────────────────────────────── -->
            <div class="checkout-col checkout-col--summary">

                <div class="checkout-order-review" id="order_review">

                    <!-- Coupon form fires here via hook (see hooks.php) -->
                    <?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>

                    <h2 class="checkout-order-review__heading">
                        <?php esc_html_e( 'Your order', 'aries-victoria' ); ?>
                    </h2>

                    <?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

                    <!-- woocommerce_checkout_order_review now only fires the
                         order table (payment removed via hooks.php). -->
                    <?php do_action( 'woocommerce_checkout_order_review' ); ?>

                    <?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

                </div><!-- /.checkout-order-review -->

            </div><!-- /.checkout-col--summary -->

        </form><!-- /.woocommerce-checkout -->

    </div><!-- /.container -->
</div><!-- /.checkout-page -->
