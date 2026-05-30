/**
 * Aries Victoria — WooCommerce JS
 * ─────────────────────────────────
 * Loaded only on WooCommerce pages (shop archive, cart, checkout, account).
 * Contains any WC-specific JS that doesn't belong in main.js or product.js.
 *
 * Currently handles:
 *   – Quantity input enhancement for cart page (native WC quantity inputs)
 *   – Update cart on quantity change (auto-update without "Update Cart" button)
 *
 * @package AriasVictoria
 * @todo    Cart page enhancements, checkout step indicator, etc.
 */

'use strict';

( function ( $ ) {

  /* ─── Cart: auto-update quantity ────────────────────────────────────────── */
  // WooCommerce requires clicking "Update Cart" after changing quantities.
  // This auto-triggers the update when quantity changes (with debounce).

  if ( $( 'body' ).hasClass( 'woocommerce-cart' ) ) {

    let updateTimer = null;

    $( document ).on( 'change', '.wc-block-cart .wc-block-cart-item__quantity-update-form input, .woocommerce-cart-form input[name^="cart"][name$="[qty]"]', function () {
      const $form = $( this ).closest( 'form' );

      clearTimeout( updateTimer );
      updateTimer = setTimeout( function () {
        $form.find( '[name="update_cart"]' ).trigger( 'click' );
      }, 800 );
    } );

  }

} )( jQuery );
