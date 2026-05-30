<?php
/**
 * Aries Victoria — Order Confirmation (Thank You) Page
 * ──────────────────────────────────────────────────────
 * Displayed after a successful order is placed.
 * Shows order confirmation message, order details, and addresses.
 *
 * @package AriasVictoria
 * @see     WC template: templates/checkout/thankyou.php
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="thankyou-page">
    <div class="container">

        <?php if ( $order ) :

            do_action( 'woocommerce_before_thankyou', $order->get_id() );
        ?>

            <!-- ── Success Banner ─────────────────────────────────────────── -->
            <div class="thankyou-banner">
                <div class="thankyou-banner__icon" aria-hidden="true">
                    <?php aries_icon( 'check-circle', [ 'class' => 'icon icon--2xl' ] ); ?>
                </div>

                <?php if ( $order->has_status( 'failed' ) ) : ?>
                    <h1 class="thankyou-banner__title thankyou-banner__title--failed">
                        <?php esc_html_e( 'Payment failed', 'woocommerce' ); ?>
                    </h1>
                    <p class="thankyou-banner__message">
                        <?php esc_html_e( 'Unfortunately your order cannot be processed. Please attempt your purchase again.', 'woocommerce' ); ?>
                    </p>
                    <div class="thankyou-banner__actions">
                        <a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="btn btn--primary">
                            <?php esc_html_e( 'Pay for this order', 'woocommerce' ); ?>
                        </a>
                        <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn--outline">
                            <?php esc_html_e( 'Continue shopping', 'aries-victoria' ); ?>
                        </a>
                    </div>
                <?php else : ?>
                    <h1 class="thankyou-banner__title">
                        <?php esc_html_e( 'Order confirmed!', 'aries-victoria' ); ?>
                    </h1>
                    <p class="thankyou-banner__message">
                        <?php
                        printf(
                            /* translators: %s: customer email */
                            esc_html__( 'Thank you for your purchase. A confirmation has been sent to %s.', 'aries-victoria' ),
                            '<strong>' . esc_html( $order->get_billing_email() ) . '</strong>'
                        );
                        ?>
                    </p>
                    <div class="thankyou-banner__actions">
                        <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn--outline">
                            <?php esc_html_e( 'Continue shopping', 'aries-victoria' ); ?>
                        </a>
                        <?php if ( is_user_logged_in() ) : ?>
                            <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>" class="btn btn--ghost">
                                <?php esc_html_e( 'View my orders', 'aries-victoria' ); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div><!-- /.thankyou-banner -->


            <!-- ── Order Details ──────────────────────────────────────────── -->
            <div class="thankyou-details">

                <!-- Meta grid: order number, date, email, payment method, total -->
                <div class="thankyou-meta">

                    <div class="thankyou-meta__item">
                        <span class="thankyou-meta__label"><?php esc_html_e( 'Order number', 'woocommerce' ); ?></span>
                        <span class="thankyou-meta__value">#<?php echo esc_html( $order->get_order_number() ); ?></span>
                    </div>

                    <div class="thankyou-meta__item">
                        <span class="thankyou-meta__label"><?php esc_html_e( 'Date', 'woocommerce' ); ?></span>
                        <span class="thankyou-meta__value"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></span>
                    </div>

                    <div class="thankyou-meta__item">
                        <span class="thankyou-meta__label"><?php esc_html_e( 'Email', 'woocommerce' ); ?></span>
                        <span class="thankyou-meta__value"><?php echo esc_html( $order->get_billing_email() ); ?></span>
                    </div>

                    <div class="thankyou-meta__item">
                        <span class="thankyou-meta__label"><?php esc_html_e( 'Payment', 'woocommerce' ); ?></span>
                        <span class="thankyou-meta__value"><?php echo esc_html( $order->get_payment_method_title() ); ?></span>
                    </div>

                    <div class="thankyou-meta__item thankyou-meta__item--total">
                        <span class="thankyou-meta__label"><?php esc_html_e( 'Total', 'woocommerce' ); ?></span>
                        <span class="thankyou-meta__value"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></span>
                    </div>

                </div><!-- /.thankyou-meta -->

                <?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
                <?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>


                <!-- ── Order Items ─────────────────────────────────────────── -->
                <div class="thankyou-items">
                    <h2 class="thankyou-section__heading">
                        <?php esc_html_e( 'Order summary', 'aries-victoria' ); ?>
                    </h2>

                    <ul class="thankyou-items__list">
                        <?php foreach ( $order->get_items() as $item_id => $item ) :

                            $product      = $item->get_product();
                            $thumb_id     = $product ? $product->get_image_id() : 0;
                            $thumb_url    = $thumb_id
                                ? wp_get_attachment_image_url( $thumb_id, 'av-cart-thumb' )
                                : wc_placeholder_img_src( 'av-cart-thumb' );
                        ?>
                            <li class="thankyou-items__item">
                                <div class="thankyou-items__thumb">
                                    <img
                                        src="<?php echo esc_url( $thumb_url ); ?>"
                                        alt="<?php echo esc_attr( $item->get_name() ); ?>"
                                        width="64"
                                        height="64"
                                        loading="lazy"
                                    />
                                    <span class="thankyou-items__qty"><?php echo esc_html( $item->get_quantity() ); ?></span>
                                </div>
                                <div class="thankyou-items__info">
                                    <span class="thankyou-items__name"><?php echo esc_html( $item->get_name() ); ?></span>
                                    <?php if ( $meta = wc_display_item_meta( $item, [ 'echo' => false ] ) ) : ?>
                                        <span class="thankyou-items__meta"><?php echo wp_kses_post( $meta ); ?></span>
                                    <?php endif; ?>
                                </div>
                                <div class="thankyou-items__price">
                                    <?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?>
                                </div>
                            </li>

                        <?php endforeach; ?>
                    </ul><!-- /.thankyou-items__list -->

                    <!-- Totals -->
                    <div class="thankyou-totals">
                        <div class="thankyou-totals__row">
                            <span><?php esc_html_e( 'Subtotal', 'woocommerce' ); ?></span>
                            <span><?php echo wp_kses_post( $order->get_subtotal_to_display() ); ?></span>
                        </div>
                        <?php if ( $order->get_total_discount() ) : ?>
                            <div class="thankyou-totals__row thankyou-totals__row--discount">
                                <span><?php esc_html_e( 'Discount', 'woocommerce' ); ?></span>
                                <span>-<?php echo wp_kses_post( wc_price( $order->get_total_discount() ) ); ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if ( $order->get_shipping_total() > 0 ) : ?>
                            <div class="thankyou-totals__row">
                                <span><?php esc_html_e( 'Shipping', 'woocommerce' ); ?></span>
                                <span><?php echo wp_kses_post( $order->get_shipping_to_display() ); ?></span>
                            </div>
                        <?php endif; ?>
                        <?php foreach ( $order->get_tax_totals() as $tax ) : ?>
                            <div class="thankyou-totals__row">
                                <span><?php echo esc_html( $tax->label ); ?></span>
                                <span><?php echo wp_kses_post( $tax->formatted_amount ); ?></span>
                            </div>
                        <?php endforeach; ?>
                        <div class="thankyou-totals__row thankyou-totals__row--total">
                            <span><?php esc_html_e( 'Total', 'woocommerce' ); ?></span>
                            <span><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></span>
                        </div>
                    </div><!-- /.thankyou-totals -->

                </div><!-- /.thankyou-items -->


                <!-- ── Addresses ──────────────────────────────────────────── -->
                <div class="thankyou-addresses">

                    <div class="thankyou-address">
                        <h3 class="thankyou-section__heading"><?php esc_html_e( 'Billing address', 'woocommerce' ); ?></h3>
                        <address class="thankyou-address__body">
                            <?php echo wp_kses_post( $order->get_formatted_billing_address( esc_html__( 'N/A', 'woocommerce' ) ) ); ?>
                        </address>
                    </div>

                    <?php if ( $order->needs_shipping_address() ) : ?>
                    <div class="thankyou-address">
                        <h3 class="thankyou-section__heading"><?php esc_html_e( 'Shipping address', 'woocommerce' ); ?></h3>
                        <address class="thankyou-address__body">
                            <?php echo wp_kses_post( $order->get_formatted_shipping_address( esc_html__( 'N/A', 'woocommerce' ) ) ); ?>
                        </address>
                    </div>
                    <?php endif; ?>

                </div><!-- /.thankyou-addresses -->

            </div><!-- /.thankyou-details -->

        <?php else : ?>

            <!-- ── No order found ─────────────────────────────────────────── -->
            <div class="thankyou-banner">
                <div class="thankyou-banner__icon" aria-hidden="true">
                    <?php aries_icon( 'check-circle', [ 'class' => 'icon icon--2xl' ] ); ?>
                </div>
                <h1 class="thankyou-banner__title">
                    <?php esc_html_e( 'Thank you for your order!', 'woocommerce' ); ?>
                </h1>
                <div class="thankyou-banner__actions">
                    <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn--primary">
                        <?php esc_html_e( 'Continue shopping', 'aries-victoria' ); ?>
                    </a>
                </div>
            </div>

        <?php endif; ?>

    </div><!-- /.container -->
</div><!-- /.thankyou-page -->
