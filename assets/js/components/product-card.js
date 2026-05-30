/**
 * Aries Victoria — Product Card
 * ───────────────────────────────
 * Handles color swatch interaction:
 *   - Click a swatch → swap the card's primary image (src + srcset + alt)
 *   - Tracks active swatch state (aria-pressed + .is-active)
 *   - Restores original image when no swatch is active
 *   - Re-initialises after WC fragment refreshes or dynamic AJAX loads
 *
 * @package AriasVictoria
 */

( function () {

  'use strict';

  /* ── Per-card initialisation ──────────────────────────────────────────────── */

  function initCard( card ) {
    const swatches   = card.querySelectorAll( '.product-card__swatch[data-swatch-value]' );
    const primaryImg = card.querySelector( '[data-card-primary-img]' );

    if ( ! swatches.length || ! primaryImg ) return;

    // Capture the original image data once so we can restore it
    const original = {
      src:    primaryImg.getAttribute( 'src' ),
      srcset: primaryImg.getAttribute( 'srcset' ) || '',
      alt:    primaryImg.getAttribute( 'alt' )    || '',
    };

    // Track which swatch is currently active (null = none)
    let activeSwatch = null;

    swatches.forEach( swatch => {
      swatch.addEventListener( 'click', () => {
        const isAlreadyActive = swatch === activeSwatch;

        // Deactivate all swatches
        swatches.forEach( s => {
          s.setAttribute( 'aria-pressed', 'false' );
          s.classList.remove( 'is-active' );
        } );

        if ( isAlreadyActive ) {
          // Clicking the active swatch again → restore original image
          restoreImage( primaryImg, original );
          activeSwatch = null;
        } else {
          // Activate this swatch and swap image
          swatch.setAttribute( 'aria-pressed', 'true' );
          swatch.classList.add( 'is-active' );
          swapImage( primaryImg, swatch );
          activeSwatch = swatch;
        }
      } );
    } );
  }

  /* ── Image swap helpers ───────────────────────────────────────────────────── */

  function swapImage( img, swatch ) {
    const src    = swatch.dataset.swatchSrc;
    const srcset = swatch.dataset.swatchSrcset || '';
    const alt    = swatch.dataset.swatchAlt    || img.getAttribute( 'alt' );

    if ( ! src ) return;

    // Brief opacity dip to signal the swap (respects reduced-motion via CSS)
    img.style.opacity = '0.5';

    // Use requestAnimationFrame to ensure the dip is painted before restore
    requestAnimationFrame( () => {
      img.setAttribute( 'src', src );
      if ( srcset ) {
        img.setAttribute( 'srcset', srcset );
      } else {
        img.removeAttribute( 'srcset' );
      }
      img.setAttribute( 'alt', alt );

      img.style.opacity = '';
    } );
  }

  function restoreImage( img, original ) {
    img.style.opacity = '0.5';
    requestAnimationFrame( () => {
      img.setAttribute( 'src', original.src );
      if ( original.srcset ) {
        img.setAttribute( 'srcset', original.srcset );
      } else {
        img.removeAttribute( 'srcset' );
      }
      img.setAttribute( 'alt', original.alt );
      img.style.opacity = '';
    } );
  }

  /* ── Global initialisation ────────────────────────────────────────────────── */

  function init( root ) {
    const scope = root instanceof Element ? root : document;
    scope.querySelectorAll( '[data-product-card]' ).forEach( card => {
      // Avoid double-binding
      if ( card.dataset.cardInit ) return;
      card.dataset.cardInit = '1';
      initCard( card );
    } );
  }

  /* ── Bootstrap ────────────────────────────────────────────────────────────── */

  if ( document.readyState === 'loading' ) {
    document.addEventListener( 'DOMContentLoaded', () => init() );
  } else {
    init();
  }

  // Re-init after WooCommerce fragment refresh (cart drawer updates page)
  if ( window.jQuery ) {
    jQuery( document.body ).on(
      'wc_fragments_refreshed wc_fragments_loaded',
      () => init()
    );
  }

  // Re-init after custom AJAX product loads (e.g. infinite scroll, filters)
  // Emit `av:products:loaded` from any AJAX handler that injects new cards
  document.addEventListener( 'av:products:loaded', e => {
    init( e.detail?.container || document );
  } );

} )();
