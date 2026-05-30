/**
 * Aries Victoria — Product Detail Page JS
 * ─────────────────────────────────────────
 * Handles all PDP interactivity:
 *
 *   1. Gallery — Swiper carousel on mobile, CSS grid on desktop.
 *      Initialized/destroyed on resize so the correct layout is always active.
 *
 *   2. Variation Gallery Swap — listens to WooCommerce `found_variation` event
 *      and replaces gallery slides with the variation's gallery[] images.
 *      On `reset_data` it restores the product's default gallery.
 *
 *   3. Variation Selectors — thumbnail buttons (.variation-thumb) and pill
 *      buttons (.variation-pill) sync their value to the hidden WC <select>
 *      elements and trigger `change` so WC's wc-add-to-cart-variation.js picks up.
 *
 *   4. First Variant Auto-Select — on load, clicks the first colour + first
 *      enabled size so the gallery and price/stock are always populated (Option B).
 *
 *   5. Out-of-stock pill disabling — marks unavailable options as .is-disabled
 *      based on the variation data JSON.
 *
 * Depends on:
 *   - Swiper (global, loaded via CDN)
 *   - jQuery (global, WC dependency)
 *   - window.AriesVictoria (localised PHP data)
 *
 * @package AriasVictoria
 */

'use strict';

( function ( $, Swiper ) {

  /* ─── Guard: only run on PDP ─────────────────────────────────────────────── */
  const galleryEl = document.querySelector( '[data-product-gallery]' );
  const form      = document.querySelector( '.variations_form' );

  if ( ! galleryEl ) return;


  /* ═══════════════════════════════════════════════════════════════════════════
   * 1. GALLERY — Swiper (mobile) / CSS grid (desktop)
   * ═════════════════════════════════════════════════════════════════════════ */

  const sliderEl     = galleryEl.querySelector( '[data-gallery-slider]' );
  const paginationEl = galleryEl.querySelector( '[data-gallery-pagination]' );
  const MOBILE_BP    = 768; // px — must match CSS breakpoint

  let swiperInstance = null;

  /**
   * Initialize Swiper for mobile.
   */
  function initSwiper() {
    if ( ! sliderEl || ! window.Swiper ) return;
    if ( swiperInstance ) return; // already initialized

    swiperInstance = new window.Swiper( sliderEl, {
      slidesPerView:  1,
      spaceBetween:   0,
      loop:           false,
      grabCursor:     true,
      pagination: paginationEl
        ? { el: paginationEl, clickable: true, dynamicBullets: true }
        : false,
      a11y: {
        enabled:          true,
        prevSlideMessage: 'Previous image',
        nextSlideMessage: 'Next image',
      },
    } );
  }

  /**
   * Destroy Swiper and let CSS grid take over.
   */
  function destroySwiper() {
    if ( ! swiperInstance ) return;
    swiperInstance.destroy( true, true );
    swiperInstance = null;
  }

  /**
   * Run the correct layout for the current viewport width.
   */
  function syncGalleryLayout() {
    if ( window.innerWidth < MOBILE_BP ) {
      initSwiper();
    } else {
      destroySwiper();
    }
  }

  // Initial layout
  syncGalleryLayout();

  // Respond to resize (debounced)
  let resizeTimer = null;
  window.addEventListener( 'resize', function () {
    clearTimeout( resizeTimer );
    resizeTimer = setTimeout( syncGalleryLayout, 200 );
  } );


  /* ═══════════════════════════════════════════════════════════════════════════
   * 2. VARIATION GALLERY SWAP
   * ═════════════════════════════════════════════════════════════════════════ */

  const gridEl = galleryEl.querySelector( '[data-gallery-grid]' );

  // Default gallery stored as JSON on the container
  let defaultGallery = [];
  try {
    defaultGallery = JSON.parse( galleryEl.dataset.defaultGallery || '[]' );
  } catch ( _ ) {}

  /**
   * Build a <figure class="swiper-slide product-gallery__item"> from an image object.
   *
   * @param {Object} img  { src, srcset, sizes, alt, width, height }
   * @returns {HTMLElement}
   */
  function buildSlide( img ) {
    const fig = document.createElement( 'figure' );
    fig.className = 'swiper-slide product-gallery__item';

    const image = document.createElement( 'img' );
    image.src     = img.src    || '';
    image.alt     = img.alt    || '';
    image.width   = img.width  || '';
    image.height  = img.height || '';
    image.loading = 'lazy';
    image.decoding = 'async';
    image.className = 'product-gallery__img';

    if ( img.srcset ) {
      image.srcset = img.srcset;
      image.sizes  = img.sizes || '';
    }

    fig.appendChild( image );
    return fig;
  }

  /**
   * Replace all slides in the gallery.
   *
   * @param {Array} images  Array of image objects.
   */
  function renderGallery( images ) {
    if ( ! gridEl ) return;

    // Destroy Swiper before mutating the DOM
    if ( swiperInstance ) destroySwiper();

    // Clear existing slides
    gridEl.innerHTML = '';

    if ( ! images || images.length === 0 ) return;

    images.forEach( img => gridEl.appendChild( buildSlide( img ) ) );

    // Re-init Swiper if we're on mobile
    syncGalleryLayout();

    // Scroll gallery back to top on swap
    galleryEl.scrollIntoView( { behavior: 'smooth', block: 'nearest' } );
  }

  if ( form ) {
    // found_variation — WC fires this when a valid variation is matched
    $( form ).on( 'found_variation', function ( _e, variation ) {
      if ( variation.gallery && variation.gallery.length > 0 ) {
        renderGallery( variation.gallery );
      }
    } );

    // reset_data — WC fires this when selection is cleared / no match
    $( form ).on( 'reset_data', function () {
      renderGallery( defaultGallery );
    } );
  }


  /* ═══════════════════════════════════════════════════════════════════════════
   * 3. VARIATION SELECTORS — thumbnail & pill buttons → hidden <select>
   * ═════════════════════════════════════════════════════════════════════════ */

  if ( form ) {

    /**
     * Find the hidden <select> element for a given attribute key.
     *
     * @param {string} attribute  e.g. 'attribute_pa_color'
     * @returns {HTMLSelectElement|null}
     */
    function getSelect( attribute ) {
      return form.querySelector( `select[data-attribute_name="${ attribute }"], select[name="${ attribute }"]` );
    }

    /**
     * Update the value label span ("Color: Midnight Black").
     *
     * @param {string} attribute  Attribute key.
     * @param {string} value      Selected value slug.
     */
    function updateLabel( attribute, value ) {
      const labelEl = form.querySelector( `[data-variation-label="${ attribute }"]` );
      if ( ! labelEl ) return;
      if ( ! value ) { labelEl.textContent = ''; return; }

      const select = getSelect( attribute );
      if ( ! select ) return;

      const option = select.querySelector( `option[value="${ value }"]` );
      labelEl.textContent = option ? option.textContent.trim() : value;
    }

    /**
     * Mark a group's buttons as active/inactive based on current select value.
     *
     * @param {string} attribute  Attribute key.
     */
    function syncButtonStates( attribute ) {
      const select  = getSelect( attribute );
      if ( ! select ) return;

      const current = select.value;
      form.querySelectorAll( `[data-attribute="${ attribute }"]` ).forEach( btn => {
        const isActive = btn.dataset.value === current;
        btn.classList.toggle( 'is-active',   isActive );
        btn.setAttribute( 'aria-pressed', isActive ? 'true' : 'false' );
      } );
    }

    /**
     * Handle click on a variation thumbnail or pill.
     *
     * @param {Event} e
     */
    function onVariationButtonClick( e ) {
      const btn       = e.currentTarget;
      const attribute = btn.dataset.attribute;
      const value     = btn.dataset.value;
      const select    = getSelect( attribute );

      if ( ! select ) return;
      if ( btn.classList.contains( 'is-disabled' ) ) return;

      select.value = value;
      select.dispatchEvent( new Event( 'change', { bubbles: true } ) );

      syncButtonStates( attribute );
      updateLabel( attribute, value );

      // Show the reset link for this group
      const resetLink = form.querySelector( `[data-reset-attribute="${ attribute }"]` );
      if ( resetLink ) resetLink.style.display = '';
    }

    // Bind clicks on all thumbnail/pill buttons
    form.querySelectorAll( '.variation-thumb, .variation-pill' ).forEach( btn => {
      btn.addEventListener( 'click', onVariationButtonClick );
    } );

    // Reset link for individual attributes
    form.querySelectorAll( '[data-reset-attribute]' ).forEach( link => {
      link.addEventListener( 'click', function ( e ) {
        e.preventDefault();
        const attribute = this.dataset.resetAttribute;
        const select    = getSelect( attribute );
        if ( select ) {
          select.value = '';
          select.dispatchEvent( new Event( 'change', { bubbles: true } ) );
          syncButtonStates( attribute );
          updateLabel( attribute, '' );
          this.style.display = 'none';
        }
      } );
    } );

    // ── Availability marking ───────────────────────────────────────────────
    // WC JS fires `woocommerce_update_variation_values` when it updates which
    // options are available. We mark unavailable pills/thumbs as disabled.
    $( form ).on( 'woocommerce_update_variation_values', function () {
      form.querySelectorAll( '.variation-thumb, .variation-pill' ).forEach( btn => {
        const attribute = btn.dataset.attribute;
        const select    = getSelect( attribute );
        if ( ! select ) return;

        const opt = select.querySelector( `option[value="${ btn.dataset.value }"]` );
        const unavailable = opt ? opt.disabled : true;

        btn.classList.toggle( 'is-disabled', unavailable );
        btn.setAttribute( 'aria-disabled', unavailable ? 'true' : 'false' );
      } );
    } );

  } // end if (form)


  /* ═══════════════════════════════════════════════════════════════════════════
   * 4. FIRST VARIANT AUTO-SELECT (Option B)
   * Auto-selects the first colour + first available size on page load.
   * ═════════════════════════════════════════════════════════════════════════ */

  if ( form ) {
    // Use a small delay so WC JS (wc-add-to-cart-variation) has time to init
    window.addEventListener( 'DOMContentLoaded', function () {
      setTimeout( function () {

        // Click the first thumbnail (color)
        const firstThumb = form.querySelector( '.variation-thumb:not(.is-disabled)' );
        if ( firstThumb ) firstThumb.click();

        // Click the first available pill (size) — may need to wait for WC to
        // mark availability, so we do a second deferred check.
        setTimeout( function () {
          const firstPill = form.querySelector( '.variation-pill:not(.is-disabled)' );
          if ( firstPill ) firstPill.click();
        }, 50 );

      }, 100 );
    } );
  }


} )( jQuery, window.Swiper );
