/**
 * Aries Victoria — Password Toggle JS
 * ──────────────────────────────────────
 * Show/hide password for [data-pw-toggle] buttons.
 *
 * @package AriasVictoria
 */

'use strict';

function initPasswordToggles() {
  document.querySelectorAll( '[data-pw-toggle]' ).forEach( btn => {
    if ( btn._avPwInit ) return;
    btn._avPwInit = true;

    const inputId = btn.dataset.input;
    const input   = inputId ? document.getElementById( inputId ) : null;
    const wrapper = btn.closest( '.input-group' );

    if ( ! input ) return;

    btn.addEventListener( 'click', () => {
      const isVisible  = input.type === 'text';
      input.type       = isVisible ? 'password' : 'text';

      btn.setAttribute( 'aria-pressed',  isVisible ? 'false' : 'true' );
      btn.setAttribute( 'aria-label',
        isVisible
          ? btn.dataset.labelShow || 'Show password'
          : btn.dataset.labelHide || 'Hide password'
      );

      wrapper?.classList.toggle( 'input-group--pw-visible', ! isVisible );
    } );
  } );
}

document.addEventListener( 'DOMContentLoaded', initPasswordToggles );

export { initPasswordToggles };
