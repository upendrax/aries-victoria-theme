/**
 * Aries Victoria — Cart Drawer
 * ──────────────────────────────
 * Handles:
 *  - Qty +/– stepper buttons (AJAX update)
 *  - Item remove (AJAX)
 *  - WC fragment refresh to stay in sync
 *  - Optimistic UI with loading overlay
 *
 * Relies on Alpine $store.cart (open/close) defined in main.js.
 * Does NOT own the open/close logic — that lives in the store.
 *
 * @package AriasVictoria
 */

( function () {

  'use strict';

  /* ── Constants ─────────────────────────────────────────────────────────── */

  const DRAWER_ID   = 'cart-drawer';
  const ITEMS_SEL   = '[data-cart-drawer-items]';
  const LOADING_SEL = '[data-cart-drawer-loading]';
  const EMPTY_SEL   = '[data-cart-drawer-empty]';
  const FOOTER_SEL  = '[data-cart-drawer-footer]';
  const COUNT_SEL   = '[data-cart-drawer-count]';
  const SUBTOTAL_SEL = '[data-cart-subtotal]';

  /* ── AJAX helper ────────────────────────────────────────────────────────── */

  /**
   * Post to WC AJAX endpoint and return parsed JSON.
   */
  async function wcAjax( action, data = {} ) {
    const url    = window.AriesVictoria?.ajax_url || '/wp-admin/admin-ajax.php';
    const body   = new URLSearchParams( { action, ...data } );
    const resp   = await fetch( url, { method: 'POST', body } );
    if ( ! resp.ok ) throw new Error( `HTTP ${ resp.status }` );
    return resp.json();
  }

  /* ── Loading overlay ────────────────────────────────────────────────────── */

  function showLoading() {
    document.querySelector( LOADING_SEL )?.removeAttribute( 'hidden' );
  }

  function hideLoading() {
    const el = document.querySelector( LOADING_SEL );
    if ( el ) el.setAttribute( 'hidden', '' );
  }

  /* ── Update a single cart item quantity ─────────────────────────────────── */

  async function updateQty( cartKey, newQty, nonce ) {
    showLoading();
    try {
      await wcAjax( 'av_update_cart_item', {
        cart_key: cartKey,
        qty:      newQty,
        nonce,
      } );
      // Trigger WC fragment refresh
      jQuery( document.body ).trigger( 'wc_fragment_refresh' );
    } catch ( err ) {
      console.error( '[CartDrawer] updateQty failed:', err );
      hideLoading(); // Fragments will re-hide on success; hide manually on failure
      window.AV?.toast?.show( window.AriesVictoria?.i18n?.error_generic || 'Something went wrong.', 'error' );
    }
  }

  /* ── Remove a cart item ─────────────────────────────────────────────────── */

  async function removeItem( cartKey, nonce, itemEl ) {
    // Optimistic UI
    if ( itemEl ) {
      itemEl.classList.add( 'is-removing' );
    }
    showLoading();
    try {
      await wcAjax( 'av_remove_cart_item', { cart_key: cartKey, nonce } );
      jQuery( document.body ).trigger( 'wc_fragment_refresh' );
    } catch ( err ) {
      console.error( '[CartDrawer] removeItem failed:', err );
      if ( itemEl ) itemEl.classList.remove( 'is-removing' );
      hideLoading();
      window.AV?.toast?.show( window.AriesVictoria?.i18n?.error_generic || 'Something went wrong.', 'error' );
    }
  }

  /* ── Bind events inside the drawer ─────────────────────────────────────── */

  function bindDrawerEvents( drawer ) {

    // ── Qty decrease ──────────────────────────────────────────────────────
    drawer.addEventListener( 'click', e => {
      const btn = e.target.closest( '[data-cart-qty-dec]' );
      if ( ! btn || btn.disabled ) return;

      const cartKey  = btn.dataset.cartKey;
      const wrap     = btn.closest( '[data-cart-item-qty-wrap]' );
      const display  = wrap?.querySelector( '[data-cart-qty-display]' );
      const nonce    = btn.closest( '.cart-item' )?.querySelector( '[data-cart-remove]' )?.dataset.nonce || '';
      const current  = parseInt( display?.textContent || '1', 10 );
      const newQty   = Math.max( 1, current - 1 );

      if ( current <= 1 ) {
        // Remove if going to 0
        const itemEl = btn.closest( '.cart-item' );
        removeItem( cartKey, nonce, itemEl );
      } else {
        updateQty( cartKey, newQty, nonce );
      }
    } );

    // ── Qty increase ──────────────────────────────────────────────────────
    drawer.addEventListener( 'click', e => {
      const btn = e.target.closest( '[data-cart-qty-inc]' );
      if ( ! btn ) return;

      const cartKey  = btn.dataset.cartKey;
      const wrap     = btn.closest( '[data-cart-item-qty-wrap]' );
      const display  = wrap?.querySelector( '[data-cart-qty-display]' );
      const nonce    = btn.closest( '.cart-item' )?.querySelector( '[data-cart-remove]' )?.dataset.nonce || '';
      const current  = parseInt( display?.textContent || '1', 10 );

      updateQty( cartKey, current + 1, nonce );
    } );

    // ── Remove item ───────────────────────────────────────────────────────
    drawer.addEventListener( 'click', e => {
      const btn = e.target.closest( '[data-cart-remove]' );
      if ( ! btn ) return;

      const cartKey = btn.dataset.cartKey;
      const nonce   = btn.dataset.nonce || '';
      const itemEl  = btn.closest( '.cart-item' );

      removeItem( cartKey, nonce, itemEl );
    } );

  }

  /* ── WooCommerce fragment refresh handler ────────────────────────────────── */

  function onFragmentRefresh() {
    hideLoading();
  }

  /* ── Register WP AJAX handlers (inline handlers use wc_ajax) ───────────── */

  // These are registered server-side in inc/woocommerce/hooks.php
  // Here we just listen for body events jQuery triggers after add-to-cart etc.

  function listenForCartEvents() {
    if ( ! window.jQuery ) return;
    const $ = jQuery;

    // WC triggers this after every fragment refresh
    $( document.body ).on( 'wc_fragments_refreshed wc_fragments_loaded', onFragmentRefresh );

    // WC triggers this after adding to cart
    $( document.body ).on( 'added_to_cart', () => {
      // Open drawer when item is added
      if ( window.Alpine ) {
        Alpine.store( 'cart' ).openDrawer();
      }
    } );
  }

  /* ── Init ───────────────────────────────────────────────────────────────── */

  function init() {
    const drawer = document.getElementById( DRAWER_ID );
    if ( ! drawer ) return;

    bindDrawerEvents( drawer );
    listenForCartEvents();
  }

  if ( document.readyState === 'loading' ) {
    document.addEventListener( 'DOMContentLoaded', init );
  } else {
    init();
  }

} )();
