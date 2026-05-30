<?php
/**
 * Aries Victoria — Checkout Coupon Form
 * ──────────────────────────────────────
 * Collapsible coupon code field rendered in the order summary column.
 * Alpine.js drives the open/close toggle.
 *
 * @package AriasVictoria
 * @see     WC template: templates/checkout/form-coupon.php
 */

defined( 'ABSPATH' ) || exit;

if ( ! wc_coupons_enabled() ) return;
?>

<div class="checkout-coupon" x-data="{ open: false }">

    <button
        type="button"
        class="checkout-coupon__toggle"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-controls="checkout-coupon-form"
    >
        <?php aries_icon( 'tag', [ 'class' => 'icon icon--sm', 'aria-hidden' => 'true' ] ); ?>
        <?php esc_html_e( 'Have a promo code?', 'aries-victoria' ); ?>
        <?php aries_icon( 'chevron-down', [ 'class' => 'icon icon--xs checkout-coupon__chevron', 'aria-hidden' => 'true', ':class' => "{ 'is-rotated': open }" ] ); ?>
    </button>

    <div
        id="checkout-coupon-form"
        class="checkout-coupon__form"
        x-show="open"
        x-transition:enter="checkout-coupon__form--enter"
        x-transition:enter-start="checkout-coupon__form--enter-start"
        x-transition:enter-end="checkout-coupon__form--enter-end"
        x-transition:leave="checkout-coupon__form--leave"
        x-transition:leave-start="checkout-coupon__form--leave-end"
        x-transition:leave-end="checkout-coupon__form--leave-start"
        x-cloak
    >
        <form class="checkout_coupon woocommerce-form-coupon" method="post">

            <div class="checkout-coupon__fields">
                <label for="coupon_code" class="sr-only">
                    <?php esc_html_e( 'Coupon code', 'woocommerce' ); ?>
                </label>
                <input
                    type="text"
                    name="coupon_code"
                    id="coupon_code"
                    class="input-text"
                    placeholder="<?php esc_attr_e( 'Promo code', 'aries-victoria' ); ?>"
                    autocomplete="off"
                />
                <button
                    type="submit"
                    class="btn btn--outline btn--sm"
                    name="apply_coupon"
                    value="<?php esc_attr_e( 'Apply', 'aries-victoria' ); ?>"
                >
                    <?php esc_html_e( 'Apply', 'aries-victoria' ); ?>
                </button>
            </div>

            <?php do_action( 'woocommerce_coupon_form' ); ?>

        </form>
    </div><!-- /.checkout-coupon__form -->

</div><!-- /.checkout-coupon -->
