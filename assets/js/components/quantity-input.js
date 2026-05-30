/**
 * Aries Victoria — Quantity Input JS
 * ─────────────────────────────────────
 * Handles increment/decrement, min/max enforcement,
 * and button disabled state updates.
 *
 * Initialised automatically for all [data-quantity-input] elements.
 * Re-initialises on WooCommerce cart/checkout updates.
 *
 * @package AriasVictoria
 */

'use strict';

class QuantityInput {

  /**
   * @param {HTMLElement} el  The .quantity-input wrapper element.
   */
  constructor( el ) {
    this.el      = el;
    this.field   = el.querySelector( '.quantity-input__field' );
    this.btnMinus = el.querySelector( '[data-action="decrement"]' );
    this.btnPlus  = el.querySelector( '[data-action="increment"]' );

    if ( ! this.field ) return;

    this.min  = parseInt( el.dataset.min  ?? '1',  10 );
    this.max  = el.dataset.max !== '' ? parseInt( el.dataset.max, 10 ) : Infinity;
    this.step = parseInt( el.dataset.step ?? '1',  10 );

    this.bindEvents();
    this.updateButtonStates();
  }

  get value() {
    return parseInt( this.field.value, 10 ) || this.min;
  }

  set value( val ) {
    // Clamp to min/max
    val = Math.max( this.min, Math.min( this.max, val ) );
    this.field.value = val;
    this.updateButtonStates();
    this.dispatch( 'change', val );
  }

  bindEvents() {
    // Decrement button
    this.btnMinus?.addEventListener( 'click', () => {
      this.value = this.value - this.step;
    } );

    // Increment button
    this.btnPlus?.addEventListener( 'click', () => {
      this.value = this.value + this.step;
    } );

    // Direct field input
    this.field.addEventListener( 'change', () => {
      this.value = parseInt( this.field.value, 10 ) || this.min;
    } );

    // Prevent non-numeric keyboard input
    this.field.addEventListener( 'keydown', ( e ) => {
      const allowed = [
        'Backspace', 'Delete', 'Tab', 'Escape', 'Enter',
        'ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight',
        'Home', 'End',
      ];
      if ( allowed.includes( e.key ) ) return;
      if ( /^[0-9]$/.test( e.key ) ) return;
      e.preventDefault();
    } );

    // Arrow key increments
    this.field.addEventListener( 'keydown', ( e ) => {
      if ( e.key === 'ArrowUp' ) {
        e.preventDefault();
        this.value = this.value + this.step;
      }
      if ( e.key === 'ArrowDown' ) {
        e.preventDefault();
        this.value = this.value - this.step;
      }
    } );
  }

  updateButtonStates() {
    const val = this.value;

    if ( this.btnMinus ) {
      const atMin = val <= this.min;
      this.btnMinus.disabled          = atMin;
      this.btnMinus.setAttribute( 'aria-disabled', atMin ? 'true' : 'false' );
    }

    if ( this.btnPlus ) {
      const atMax = val >= this.max;
      this.btnPlus.disabled           = atMax;
      this.btnPlus.setAttribute( 'aria-disabled', atMax ? 'true' : 'false' );
    }
  }

  dispatch( eventName, value ) {
    this.el.dispatchEvent( new CustomEvent( `av:quantity:${ eventName }`, {
      detail:  { value, input: this.field },
      bubbles: true,
    } ) );
  }

}

/**
 * Initialise all quantity inputs on the page.
 */
function initQuantityInputs() {
  document.querySelectorAll( '[data-quantity-input]' ).forEach( el => {
    if ( el._avQuantityInput ) return; // Already initialised
    el._avQuantityInput = new QuantityInput( el );
  } );
}

// Init on DOM ready
document.addEventListener( 'DOMContentLoaded', initQuantityInputs );

// Re-init after WooCommerce fragment/cart updates
document.addEventListener( 'av:cart:updated',            initQuantityInputs );
jQuery?.( document ).on( 'wc_fragment_refresh',           initQuantityInputs );
jQuery?.( document ).on( 'updated_cart_totals',           initQuantityInputs );
jQuery?.( document ).on( 'updated_checkout',              initQuantityInputs );

export { QuantityInput, initQuantityInputs };
