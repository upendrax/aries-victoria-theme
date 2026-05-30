/**
 * Aries Victoria — Toggle Switch JS
 * ─────────────────────────────────────
 * Keeps aria-checked and status label in sync
 * with the underlying checkbox state.
 *
 * @package AriasVictoria
 */

'use strict';

function initToggles() {
  document.querySelectorAll( '.toggle-input[role="switch"]' ).forEach( input => {
    if ( input._avToggleInit ) return;
    input._avToggleInit = true;

    const statusEl = input
      .closest( '.toggle-group' )
      ?.querySelector( '.toggle-status' );

    function sync() {
      const isOn = input.checked;
      input.setAttribute( 'aria-checked', isOn ? 'true' : 'false' );

      if ( statusEl ) {
        statusEl.textContent = isOn
          ? ( statusEl.dataset.labelOn  || 'On' )
          : ( statusEl.dataset.labelOff || 'Off' );
      }
    }

    input.addEventListener( 'change', sync );
    sync(); // Initial sync
  } );
}

document.addEventListener( 'DOMContentLoaded', initToggles );

export { initToggles };
