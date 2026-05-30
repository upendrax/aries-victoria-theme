/**
 * Aries Victoria — Shop Filters JS
 * ──────────────────────────────────
 * Handles all client-side filter panel interactions:
 *   - Dual-handle price range visual sync (CSS custom properties)
 *   - URL param read-back → active state restoration on load
 *   - Active filter badge count updates
 *   - Filter form submit interception (SPA-style AJAX load, if enabled)
 *
 * Depends on:
 *   - Alpine.js  (x-data priceRange component defined in filter-panel.php)
 *   - window.AV  (emit, toast)
 *
 * @package AriasVictoria
 */

'use strict';

( function () {

  /* ─── Bail if no filter panel on this page ──────────────────────────────── */
  const panel = document.getElementById( 'filter-panel' );
  if ( ! panel ) return;


  /* ─────────────────────────────────────────────────────────────────────────
   * PRICE RANGE — Visual track fill
   * The CSS custom properties --fill-left / --fill-right are set by Alpine's
   * x-data component (priceRange) defined inline in filter-panel.php.
   * This module handles the fallback calculation for browsers that render
   * before Alpine initialises, and also enforces min-gap between handles.
   * ───────────────────────────────────────────────────────────────────────── */

  const track = panel.querySelector( '.price-range-track' );

  if ( track ) {
    const minInput  = panel.querySelector( '.price-range-input--min' );
    const maxInput  = panel.querySelector( '.price-range-input--max' );
    const MIN_GAP   = 5; // minimum distance between handles (in price units)

    /**
     * Sync CSS custom properties on the track element based on current
     * input values. Mirrors what Alpine's priceRange x-data does, so the
     * track is always filled correctly even during rapid drag.
     */
    function syncTrack() {
      const absMin = parseFloat( minInput?.min ?? 0 );
      const absMax = parseFloat( maxInput?.max ?? 100 );
      const range  = absMax - absMin || 1;

      const minVal = parseFloat( minInput?.value ?? absMin );
      const maxVal = parseFloat( maxInput?.value ?? absMax );

      const pctMin = ( ( minVal - absMin ) / range ) * 100;
      const pctMax = ( ( maxVal - absMin ) / range ) * 100;

      track.style.setProperty( '--fill-left',  `${ pctMin }%` );
      track.style.setProperty( '--fill-right', `${ pctMax }%` );
    }

    /**
     * Clamp min handle — prevent it crossing maxInput minus MIN_GAP.
     */
    function clampMin() {
      if ( ! minInput || ! maxInput ) return;
      const maxVal = parseFloat( maxInput.value );
      const minVal = parseFloat( minInput.value );
      if ( minVal > maxVal - MIN_GAP ) {
        minInput.value = maxVal - MIN_GAP;
      }
      syncTrack();
    }

    /**
     * Clamp max handle — prevent it crossing minInput plus MIN_GAP.
     */
    function clampMax() {
      if ( ! minInput || ! maxInput ) return;
      const minVal = parseFloat( minInput.value );
      const maxVal = parseFloat( maxInput.value );
      if ( maxVal < minVal + MIN_GAP ) {
        maxInput.value = minVal + MIN_GAP;
      }
      syncTrack();
    }

    if ( minInput ) minInput.addEventListener( 'input', clampMin );
    if ( maxInput ) maxInput.addEventListener( 'input', clampMax );

    // Initial sync on load
    syncTrack();
  }


  /* ─────────────────────────────────────────────────────────────────────────
   * ACTIVE FILTER COUNT — badge on trigger button
   * Re-counts active checkboxes + non-default price range on every change.
   * ───────────────────────────────────────────────────────────────────────── */

  const form          = document.getElementById( 'filter-form' );
  const countBadge    = document.querySelector( '[data-filter-count]' );

  /**
   * Returns the number of currently active filter choices.
   */
  function countActiveFilters() {
    if ( ! form ) return 0;

    let count = 0;

    // Checked checkboxes (colors, sizes, availability)
    form.querySelectorAll( 'input[type="checkbox"]:checked' ).forEach( () => count++ );

    // Price range — counts as 1 if either handle has moved from its default
    const minInput = form.querySelector( '.price-range-input--min' );
    const maxInput = form.querySelector( '.price-range-input--max' );

    if ( minInput && maxInput ) {
      const minMoved = parseFloat( minInput.value ) !== parseFloat( minInput.min );
      const maxMoved = parseFloat( maxInput.value ) !== parseFloat( maxInput.max );
      if ( minMoved || maxMoved ) count++;
    }

    return count;
  }

  /**
   * Update the badge text and visibility.
   */
  function updateBadge() {
    if ( ! countBadge ) return;
    const n = countActiveFilters();
    countBadge.textContent = n > 0 ? `(${ n })` : '';
    countBadge.hidden = n === 0;
  }

  if ( form ) {
    form.addEventListener( 'change', updateBadge );
    form.addEventListener( 'input',  updateBadge );
    // Initial
    updateBadge();
  }


  /* ─────────────────────────────────────────────────────────────────────────
   * FILTER APPLY — loading state
   * Shows a spinner on the Apply button when the form submits.
   * Prevents double-submit.
   * ───────────────────────────────────────────────────────────────────────── */

  if ( form ) {
    const applyBtn = form.querySelector( '[data-filter-apply]' );

    form.addEventListener( 'submit', function ( e ) {

      // Prevent empty price-range params polluting the URL
      const minInput = form.querySelector( '.price-range-input--min' );
      const maxInput = form.querySelector( '.price-range-input--max' );

      if ( minInput && parseFloat( minInput.value ) === parseFloat( minInput.min ) ) {
        minInput.disabled = true;
      }
      if ( maxInput && parseFloat( maxInput.value ) === parseFloat( maxInput.max ) ) {
        maxInput.disabled = true;
      }

      // Prevent unchecked checkboxes from polluting URL — handled by form
      // naturally (unchecked inputs aren't submitted), so no action needed.

      // Show loading state
      if ( applyBtn ) {
        applyBtn.disabled = true;
        applyBtn.setAttribute( 'aria-busy', 'true' );
      }

      // Close the drawer after form navigation begins
      if ( window.Alpine ) {
        Alpine.store( 'filters' ).close();
      }
    } );
  }


  /* ─────────────────────────────────────────────────────────────────────────
   * SWATCH KEYBOARD SUPPORT
   * Color swatch checkboxes should be fully keyboard-navigable.
   * Ensures Enter key on label toggles the checkbox (browser default is OK
   * but some browsers need explicit help).
   * ───────────────────────────────────────────────────────────────────────── */

  panel.querySelectorAll( '.filter-swatch__label' ).forEach( label => {
    label.addEventListener( 'keydown', function ( e ) {
      if ( e.key === 'Enter' || e.key === ' ' ) {
        e.preventDefault();
        const input = document.getElementById( label.getAttribute( 'for' ) );
        if ( input ) {
          input.checked = ! input.checked;
          input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
        }
      }
    } );
  } );


  /* ─────────────────────────────────────────────────────────────────────────
   * FOCUS TRAP — mobile / tablet drawer only
   * On desktop the filter is inline — tabbing freely between the panel and
   * products is the correct behaviour, so no trap is applied.
   * ───────────────────────────────────────────────────────────────────────── */

  let removeTrap = null;

  document.addEventListener( 'av:filters:opened', () => {
    // Only trap focus when the panel is acting as a modal drawer (mobile)
    if ( window.innerWidth < 1024 && window.AV?.trapFocus ) {
      removeTrap = window.AV.trapFocus( panel );
    }
  } );

  document.addEventListener( 'av:filters:closed', () => {
    if ( typeof removeTrap === 'function' ) {
      removeTrap();
      removeTrap = null;
    }
    // Return focus to the trigger button that opened the panel (mobile only)
    if ( window.innerWidth < 1024 ) {
      const trigger = document.querySelector( '[data-filter-trigger]' );
      trigger?.focus();
    }
  } );

} )();


/* ─────────────────────────────────────────────────────────────────────────────
 * GRID DENSITY TOGGLE
 * Switches the product grid between compact (2-col) and default (4-col) by
 * toggling .is-compact on [data-shop-main]. CSS handles all column counts
 * responsively based on that class + breakpoints.
 * ───────────────────────────────────────────────────────────────────────────── */

( function () {

  const shopMain   = document.querySelector( '[data-shop-main]' );
  const gridToggle = document.querySelector( '[data-grid-toggle]' );

  if ( ! shopMain || ! gridToggle ) return;

  const buttons = gridToggle.querySelectorAll( '[data-grid-cols]' );

  /**
   * Activate the button matching targetCols, update aria-pressed,
   * and apply/remove .is-compact on shopMain.
   *
   * @param {string} targetCols  '2' or '4' (matches data-grid-cols attribute).
   */
  function setGrid( targetCols ) {
    buttons.forEach( btn => {
      const isActive = btn.dataset.gridCols === targetCols;
      btn.classList.toggle( 'is-active', isActive );
      btn.setAttribute( 'aria-pressed', isActive ? 'true' : 'false' );
    } );

    shopMain.classList.toggle( 'is-compact', targetCols === '2' );

    // Persist preference in sessionStorage so it survives pagination
    try {
      sessionStorage.setItem( 'av-grid-cols', targetCols );
    } catch ( _ ) { /* storage not available — ignore */ }
  }

  // Restore persisted preference
  try {
    const saved = sessionStorage.getItem( 'av-grid-cols' );
    if ( saved ) setGrid( saved );
  } catch ( _ ) { /* ignore */ }

  // Bind button clicks
  buttons.forEach( btn => {
    btn.addEventListener( 'click', () => setGrid( btn.dataset.gridCols ) );
  } );

} )();
