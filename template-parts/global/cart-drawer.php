<?php
/**
 * Aries Victoria — Cart Drawer
 * ──────────────────────────────
 * Slide-in cart panel driven by Alpine.js $store.cart.
 * Content is loaded/refreshed via WooCommerce AJAX fragments.
 * Focus is trapped inside while open.
 * Escape key and backdrop click close the drawer.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;
?>

<!-- Backdrop -->
<div
  class="cart-drawer-backdrop"
  x-show="$store.cart.open"
  x-transition:enter="cart-drawer-backdrop--enter"
  x-transition:enter-start="cart-drawer-backdrop--enter-start"
  x-transition:enter-end="cart-drawer-backdrop--enter-end"
  x-transition:leave="cart-drawer-backdrop--leave"
  x-transition:leave-start="cart-drawer-backdrop--leave-end"
  x-transition:leave-end="cart-drawer-backdrop--leave-start"
  @click="$store.cart.closeDrawer()"
  aria-hidden="true"
  x-cloak>
</div>

<!-- Drawer panel -->
<div
  id="cart-drawer"
  class="cart-drawer"
  role="dialog"
  aria-modal="true"
  aria-label="<?php esc_attr_e( 'Shopping cart', 'aries-victoria' ); ?>"
  x-show="$store.cart.open"
  x-transition:enter="cart-drawer--enter"
  x-transition:enter-start="cart-drawer--enter-start"
  x-transition:enter-end="cart-drawer--enter-end"
  x-transition:leave="cart-drawer--leave"
  x-transition:leave-start="cart-drawer--leave-end"
  x-transition:leave-end="cart-drawer--leave-start"
  @keydown.escape.window="$store.cart.closeDrawer()"
  x-cloak>

  <!-- ── Header ───────────────────────────────────────────────────────────── -->
  <div class="cart-drawer__header">
    <h2 class="cart-drawer__title">
      <?php esc_html_e( 'Your Cart', 'aries-victoria' ); ?>
      <span class="cart-drawer__item-count" data-cart-drawer-count>
        <?php
        $cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
        echo $cart_count > 0
          ? '<span class="cart-drawer__count-badge">' . esc_html( $cart_count ) . '</span>'
          : '';
        ?>
      </span>
    </h2>
    <button
      type="button"
      class="cart-drawer__close"
      aria-label="<?php esc_attr_e( 'Close cart', 'aries-victoria' ); ?>"
      @click="$store.cart.closeDrawer()">
      <?php aries_icon( 'x', [ 'class' => 'icon icon--md' ] ); ?>
    </button>
  </div><!-- /.cart-drawer__header -->

  <!-- ── Body ─────────────────────────────────────────────────────────────── -->
  <div class="cart-drawer__body">

    <?php if ( WC()->cart && ! WC()->cart->is_empty() ) : ?>

      <!-- Cart items list -->
      <ul class="cart-drawer__items" aria-label="<?php esc_attr_e( 'Cart items', 'aries-victoria' ); ?>" data-cart-drawer-items>
        <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
          $product   = $cart_item['data'];
          $product_id = $cart_item['product_id'];
          $variation_id = $cart_item['variation_id'] ?? 0;
          $quantity  = $cart_item['quantity'];

          if ( ! $product || ! $product->exists() ) continue;

          $product_name  = $product->get_name();
          $product_url   = $product->get_permalink();
          $thumbnail_id  = $product->get_image_id();
          $thumbnail_url = $thumbnail_id
            ? wp_get_attachment_image_url( $thumbnail_id, 'av-cart-thumb' )
            : wc_placeholder_img_src( 'av-cart-thumb' );
          $price_html    = WC()->cart->get_product_subtotal( $product, $quantity );
          $remove_url    = wc_get_cart_remove_url( $cart_item_key );

          // Variation attributes display
          $variation_data = [];
          if ( ! empty( $cart_item['variation'] ) ) {
            foreach ( $cart_item['variation'] as $attr_key => $attr_value ) {
              $attr_name     = wc_attribute_label( str_replace( 'attribute_', '', $attr_key ) );
              $attr_term     = wc_get_product_terms( $product_id, str_replace( 'attribute_', '', $attr_key ), [ 'fields' => 'names' ] );
              $display_value = $attr_value;
              if ( ! empty( $attr_term ) && is_array( $attr_term ) ) {
                $display_value = ucfirst( $attr_value );
              }
              $variation_data[] = [ 'label' => $attr_name, 'value' => $display_value ];
            }
          }
        ?>
          <li class="cart-item" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>">

            <!-- Thumbnail -->
            <a href="<?php echo esc_url( $product_url ); ?>" class="cart-item__image-link" tabindex="-1" aria-hidden="true" @click="$store.cart.closeDrawer()">
              <img
                src="<?php echo esc_url( $thumbnail_url ); ?>"
                alt="<?php echo esc_attr( $product_name ); ?>"
                class="cart-item__image"
                width="80"
                height="80"
                loading="lazy">
            </a>

            <!-- Details -->
            <div class="cart-item__details">
              <a
                href="<?php echo esc_url( $product_url ); ?>"
                class="cart-item__name"
                @click="$store.cart.closeDrawer()">
                <?php echo esc_html( $product_name ); ?>
              </a>

              <?php if ( ! empty( $variation_data ) ) : ?>
                <ul class="cart-item__meta" aria-label="<?php esc_attr_e( 'Product options', 'aries-victoria' ); ?>">
                  <?php foreach ( $variation_data as $meta ) : ?>
                    <li class="cart-item__meta-item">
                      <span class="cart-item__meta-label"><?php echo esc_html( $meta['label'] ); ?>:</span>
                      <span class="cart-item__meta-value"><?php echo esc_html( $meta['value'] ); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>

              <div class="cart-item__row">
                <!-- Quantity -->
                <div class="cart-item__qty" data-cart-item-qty-wrap>
                  <button
                    type="button"
                    class="cart-item__qty-btn"
                    aria-label="<?php esc_attr_e( 'Decrease quantity', 'aries-victoria' ); ?>"
                    data-cart-qty-dec
                    data-cart-key="<?php echo esc_attr( $cart_item_key ); ?>"
                    <?php echo $quantity <= 1 ? 'disabled aria-disabled="true"' : ''; ?>>
                    <?php aries_icon( 'minus', [ 'class' => 'icon icon--xs' ] ); ?>
                  </button>
                  <span class="cart-item__qty-value" aria-live="polite" data-cart-qty-display><?php echo esc_html( $quantity ); ?></span>
                  <button
                    type="button"
                    class="cart-item__qty-btn"
                    aria-label="<?php esc_attr_e( 'Increase quantity', 'aries-victoria' ); ?>"
                    data-cart-qty-inc
                    data-cart-key="<?php echo esc_attr( $cart_item_key ); ?>">
                    <?php aries_icon( 'plus', [ 'class' => 'icon icon--xs' ] ); ?>
                  </button>
                </div>

                <!-- Price -->
                <div class="cart-item__price" aria-label="<?php echo esc_attr( sprintf( __( 'Subtotal: %s', 'aries-victoria' ), wp_strip_all_tags( $price_html ) ) ); ?>">
                  <?php echo $price_html; // Already escaped by WC ?>
                </div>
              </div>
            </div><!-- /.cart-item__details -->

            <!-- Remove -->
            <button
              type="button"
              class="cart-item__remove"
              aria-label="<?php echo esc_attr( sprintf( __( 'Remove %s from cart', 'aries-victoria' ), $product_name ) ); ?>"
              data-cart-remove
              data-cart-key="<?php echo esc_attr( $cart_item_key ); ?>"
              data-nonce="<?php echo esc_attr( wp_create_nonce( 'av-cart-nonce' ) ); ?>">
              <?php aries_icon( 'x', [ 'class' => 'icon icon--sm' ] ); ?>
            </button>

          </li>
        <?php endforeach; ?>
      </ul><!-- /.cart-drawer__items -->

    <?php else : ?>

      <!-- Empty state -->
      <div class="cart-drawer__empty" data-cart-drawer-empty>
        <?php aries_global( 'empty-state', [
          'icon'    => 'shopping-bag',
          'title'   => __( 'Your cart is empty', 'aries-victoria' ),
          'message' => __( 'Looks like you haven\'t added anything yet.', 'aries-victoria' ),
          'cta'     => [
            'label' => __( 'Continue Shopping', 'aries-victoria' ),
            'url'   => wc_get_page_permalink( 'shop' ),
          ],
          'context' => 'cart',
        ] ); ?>
      </div>

    <?php endif; ?>

    <!-- Loading overlay (shown during AJAX updates) -->
    <div class="cart-drawer__loading" aria-hidden="true" data-cart-drawer-loading hidden>
      <?php aries_component( 'components/spinner', [ 'size' => 'md', 'label' => __( 'Updating cart…', 'aries-victoria' ) ] ); ?>
    </div>

  </div><!-- /.cart-drawer__body -->

  <!-- ── Footer ───────────────────────────────────────────────────────────── -->
  <?php if ( WC()->cart && ! WC()->cart->is_empty() ) : ?>
    <div class="cart-drawer__footer" data-cart-drawer-footer>

      <!-- Free shipping progress -->
      <?php
      $free_shipping_threshold = (float) apply_filters( 'aries_free_shipping_threshold', 0 );
      $cart_subtotal           = WC()->cart->get_subtotal();
      if ( $free_shipping_threshold > 0 ) :
        $progress   = min( 100, round( ( $cart_subtotal / $free_shipping_threshold ) * 100 ) );
        $remaining  = max( 0, $free_shipping_threshold - $cart_subtotal );
        $unlocked   = $remaining <= 0;
      ?>
        <div class="cart-drawer__shipping-progress" aria-label="<?php esc_attr_e( 'Free shipping progress', 'aries-victoria' ); ?>">
          <?php if ( $unlocked ) : ?>
            <p class="cart-drawer__shipping-msg cart-drawer__shipping-msg--unlocked">
              <?php aries_icon( 'check-circle', [ 'class' => 'icon icon--sm' ] ); ?>
              <?php esc_html_e( "You've unlocked free shipping!", 'aries-victoria' ); ?>
            </p>
          <?php else : ?>
            <p class="cart-drawer__shipping-msg">
              <?php printf(
                /* translators: %s: remaining amount formatted with currency */
                esc_html__( 'Add %s more for free shipping', 'aries-victoria' ),
                '<strong>' . wc_price( $remaining ) . '</strong>'
              ); ?>
            </p>
          <?php endif; ?>
          <div class="cart-drawer__progress-bar" role="progressbar" aria-valuenow="<?php echo esc_attr( $progress ); ?>" aria-valuemin="0" aria-valuemax="100">
            <div class="cart-drawer__progress-fill" style="width: <?php echo esc_attr( $progress ); ?>%"></div>
          </div>
        </div>
      <?php endif; ?>

      <!-- Totals -->
      <div class="cart-drawer__totals">
        <div class="cart-drawer__subtotal">
          <span class="cart-drawer__subtotal-label"><?php esc_html_e( 'Subtotal', 'aries-victoria' ); ?></span>
          <span class="cart-drawer__subtotal-value" data-cart-subtotal>
            <?php echo WC()->cart->get_cart_subtotal(); // Already escaped by WC ?>
          </span>
        </div>
        <p class="cart-drawer__taxes-note">
          <?php
          if ( wc_tax_enabled() && WC()->cart->display_prices_including_tax() ) {
            echo '<span class="cart-drawer__taxes-incl">' . esc_html__( 'Tax included', 'aries-victoria' ) . '</span>';
          }
          ?>
          <?php esc_html_e( 'Shipping calculated at checkout.', 'aries-victoria' ); ?>
        </p>
      </div>

      <!-- CTAs -->
      <div class="cart-drawer__ctas">
        <?php aries_component( 'components/button', [
          'label'      => __( 'View Cart', 'aries-victoria' ),
          'variant'    => 'outline',
          'href'       => wc_get_cart_url(),
          'full_width' => true,
          'attrs'      => [ 'data-cart-view-link', '@click' => '$store.cart.closeDrawer()' ],
        ] ); ?>
        <?php aries_component( 'components/button', [
          'label'      => __( 'Checkout', 'aries-victoria' ),
          'variant'    => 'primary',
          'href'       => wc_get_checkout_url(),
          'full_width' => true,
          'attrs'      => [ 'data-cart-checkout-link' ],
        ] ); ?>
      </div>

    </div><!-- /.cart-drawer__footer -->
  <?php endif; ?>

</div><!-- /#cart-drawer -->
