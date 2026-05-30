/**
 * Aries Victoria — Main JS Entry Point
 * ──────────────────────────────────────
 * Initialises all global theme modules after DOM is ready.
 *
 * Architecture:
 *   - Vanilla JS + Alpine.js for UI reactivity
 *   - Swiper.js for carousels / galleries
 *   - No jQuery dependency in theme JS (WooCommerce brings its own)
 *
 * Module files are imported / registered as they are built.
 *
 * @package AriasVictoria
 */

'use strict';

/* ─────────────────────────────────────────────────────────────────────────────
 * CONSTANTS
 * ───────────────────────────────────────────────────────────────────────────── */

const AV = window.AriesVictoria || {};


/* ─────────────────────────────────────────────────────────────────────────────
 * UTILITY: DOM ready helper
 * ───────────────────────────────────────────────────────────────────────────── */

function onReady( fn ) {
  if ( document.readyState !== 'loading' ) {
    fn();
  } else {
    document.addEventListener( 'DOMContentLoaded', fn );
  }
}


/* ─────────────────────────────────────────────────────────────────────────────
 * UTILITY: Emit a custom event
 * ───────────────────────────────────────────────────────────────────────────── */

function emit( name, detail = {}, target = document ) {
  target.dispatchEvent( new CustomEvent( `av:${ name }`, { detail, bubbles: true } ) );
}


/* ─────────────────────────────────────────────────────────────────────────────
 * UTILITY: Trap focus inside an element (a11y — drawers/modals)
 * ───────────────────────────────────────────────────────────────────────────── */

function trapFocus( container ) {
  const focusable = container.querySelectorAll(
    'a[href], button:not([disabled]), input:not([disabled]), ' +
    'select:not([disabled]), textarea:not([disabled]), ' +
    '[tabindex]:not([tabindex="-1"])'
  );

  if ( ! focusable.length ) return;

  const first = focusable[0];
  const last  = focusable[ focusable.length - 1 ];

  function handleTab( e ) {
    if ( e.key !== 'Tab' ) return;

    if ( e.shiftKey ) {
      if ( document.activeElement === first ) {
        e.preventDefault();
        last.focus();
      }
    } else {
      if ( document.activeElement === last ) {
        e.preventDefault();
        first.focus();
      }
    }
  }

  container.addEventListener( 'keydown', handleTab );
  first.focus();

  return function removeTrap() {
    container.removeEventListener( 'keydown', handleTab );
  };
}


/* ─────────────────────────────────────────────────────────────────────────────
 * UTILITY: Lock / unlock body scroll (drawers, modals)
 * ───────────────────────────────────────────────────────────────────────────── */

let scrollLockCount = 0;

function lockScroll() {
  scrollLockCount++;
  if ( scrollLockCount === 1 ) {
    const scrollY = window.scrollY;
    document.body.style.position   = 'fixed';
    document.body.style.top        = `-${ scrollY }px`;
    document.body.style.width      = '100%';
    document.body.dataset.scrollY  = scrollY;
  }
}

function unlockScroll() {
  scrollLockCount = Math.max( 0, scrollLockCount - 1 );
  if ( scrollLockCount === 0 ) {
    const scrollY = parseInt( document.body.dataset.scrollY || '0', 10 );
    document.body.style.position = '';
    document.body.style.top      = '';
    document.body.style.width    = '';
    window.scrollTo( 0, scrollY );
  }
}


/* ─────────────────────────────────────────────────────────────────────────────
 * HEADER: Scroll-triggered solid state
 * Adds .is-scrolled when user scrolls past header height.
 * ───────────────────────────────────────────────────────────────────────────── */

function initHeaderScroll() {
  const header = document.querySelector( '.site-header' );
  if ( ! header ) return;

  const threshold = header.offsetHeight;

  function update() {
    header.classList.toggle( 'is-scrolled', window.scrollY > threshold );
  }

  window.addEventListener( 'scroll', update, { passive: true } );
  update();
}


/* ─────────────────────────────────────────────────────────────────────────────
 * ANNOUNCEMENT BAR: Auto-rotate messages
 * ───────────────────────────────────────────────────────────────────────────── */

function initAnnouncementBar() {
  const bar = document.querySelector( '.announcement-bar[data-rotate]' );
  if ( ! bar ) return;

  const items    = bar.querySelectorAll( '.announcement-bar__item' );
  const interval = parseInt( bar.dataset.interval || '4000', 10 );

  if ( items.length <= 1 ) return;

  let current    = 0;
  let paused     = false;
  let timer;

  function showItem( index ) {
    items.forEach( ( item, i ) => {
      item.setAttribute( 'aria-hidden', i !== index ? 'true' : 'false' );
      item.classList.toggle( 'is-active', i === index );
    } );
  }

  function next() {
    current = ( current + 1 ) % items.length;
    showItem( current );
  }

  function start() {
    timer = setInterval( next, interval );
  }

  function pause() {
    clearInterval( timer );
  }

  showItem( 0 );
  start();

  // Pause on hover or focus (accessibility)
  bar.addEventListener( 'mouseenter', pause );
  bar.addEventListener( 'focusin',    pause );
  bar.addEventListener( 'mouseleave', () => { if ( ! paused ) start(); } );
  bar.addEventListener( 'focusout',   () => { if ( ! paused ) start(); } );
}


/* ─────────────────────────────────────────────────────────────────────────────
 * TOAST NOTIFICATIONS
 * ───────────────────────────────────────────────────────────────────────────── */

const ToastManager = {

  container: null,

  init() {
    this.container = document.getElementById( 'av-toast-container' );
    if ( ! this.container ) {
      this.container = document.createElement( 'div' );
      this.container.id            = 'av-toast-container';
      this.container.className     = 'toast-container';
      this.container.setAttribute( 'aria-live',   'polite' );
      this.container.setAttribute( 'aria-atomic', 'false' );
      this.container.setAttribute( 'role',        'status' );
      document.body.appendChild( this.container );
    }
  },

  /**
   * Show a toast notification.
   *
   * @param {string} message   Toast message text.
   * @param {string} type      'success' | 'error' | 'warning' | 'info'
   * @param {number} duration  Auto-dismiss duration in ms (0 = no auto-dismiss).
   */
  show( message, type = 'success', duration = 4000 ) {
    if ( ! this.container ) this.init();

    const toast = document.createElement( 'div' );
    toast.className   = `toast toast--${ type }`;
    toast.setAttribute( 'role', 'alert' );
    toast.innerHTML = `
      <span class="toast__message">${ message }</span>
      <button class="toast__close" aria-label="${ AV.strings?.removeItem || 'Dismiss' }">
        <span aria-hidden="true">×</span>
      </button>
    `;

    const close = toast.querySelector( '.toast__close' );
    close.addEventListener( 'click', () => this.dismiss( toast ) );

    this.container.appendChild( toast );

    // Trigger enter animation
    requestAnimationFrame( () => {
      requestAnimationFrame( () => toast.classList.add( 'is-visible' ) );
    } );

    if ( duration > 0 ) {
      setTimeout( () => this.dismiss( toast ), duration );
    }

    return toast;
  },

  dismiss( toast ) {
    toast.classList.remove( 'is-visible' );
    toast.addEventListener( 'transitionend', () => toast.remove(), { once: true } );
  },

};


/* ─────────────────────────────────────────────────────────────────────────────
 * ALPINE.JS STORE METHODS — Patch with utilities once main.js is ready
 *
 * Stub stores (open/close booleans) are registered in an inline <script> that
 * is output BEFORE the Alpine CDN <script defer> tag — see inc/enqueue.php.
 * This ensures stores exist before Alpine.start() processes the DOM, so
 * x-show="$store.cart.open" never evaluates against an undefined store and
 * Alpine's reactive effect is correctly subscribed to the property.
 *
 * This function then PATCHES the full methods (openDrawer, closeDrawer, etc.)
 * onto the already-reactive store objects.  We never replace the object — we
 * add/overwrite only the function properties so Alpine's existing Proxy
 * subscriptions on the data properties (open, count…) remain intact.
 * ───────────────────────────────────────────────────────────────────────────── */

function patchAlpineStores() {

  if ( ! window.Alpine ) return;

  // ── Cart ──────────────────────────────────────────────────────────────────
  const cart = Alpine.store( 'cart' );
  if ( cart ) {
    cart.openDrawer  = function() { this.open = true;  lockScroll();   emit( 'cart:opened' ); };
    cart.closeDrawer = function() { this.open = false; unlockScroll(); emit( 'cart:closed' ); };
  }

  // ── Menu ──────────────────────────────────────────────────────────────────
  const menu = Alpine.store( 'menu' );
  if ( menu ) {
    menu.toggle = function() { this.open = ! this.open; this.open ? lockScroll() : unlockScroll(); };
    menu.close  = function() { this.open = false; unlockScroll(); emit( 'menu:close' ); };
  }

  // ── Filters ───────────────────────────────────────────────────────────────
  const filters = Alpine.store( 'filters' );
  if ( filters ) {
    filters.openFilters = function() {
      this.open = true;
      // Only lock body scroll on mobile/tablet — desktop uses an inline push layout
      if ( window.innerWidth < 1024 ) { lockScroll(); this._scrollLocked = true; }
      emit( 'filters:opened' );
    };
    filters.close = function() {
      this.open = false;
      if ( this._scrollLocked ) { unlockScroll(); this._scrollLocked = false; }
      emit( 'filters:closed' );
    };
    filters.toggle = function() { this.open ? this.close() : this.openFilters(); };
  }

  // ── Search ────────────────────────────────────────────────────────────────
  const search = Alpine.store( 'search' );
  if ( search ) {
    search.openSearch = function() { this.open = true;  lockScroll();   emit( 'search:opened' ); };
    search.close      = function() { this.open = false; unlockScroll(); };
  }

}


/* ─────────────────────────────────────────────────────────────────────────────
 * KEYBOARD: Global Escape key handler
 * Closes any open overlays in priority order.
 * ───────────────────────────────────────────────────────────────────────────── */

function initEscapeKey() {
  document.addEventListener( 'keydown', ( e ) => {
    if ( e.key !== 'Escape' ) return;

    if ( ! window.Alpine ) return;

    if ( Alpine.store( 'cart' ).open )    { Alpine.store( 'cart' ).closeDrawer();  return; }
    if ( Alpine.store( 'search' ).open ) { Alpine.store( 'search' ).close();      return; }
    if ( Alpine.store( 'filters' ).open ){ Alpine.store( 'filters' ).close();     return; }
    if ( Alpine.store( 'menu' ).open )   { Alpine.store( 'menu' ).close();        return; }
  } );
}


/* ─────────────────────────────────────────────────────────────────────────────
 * INIT
 * ───────────────────────────────────────────────────────────────────────────── */

onReady( function () {
  initHeaderScroll();
  initAnnouncementBar();
  ToastManager.init();
  initEscapeKey();

  // Patch Alpine stores with full methods that need lockScroll / emit.
  // Stores are already registered (via inline script before Alpine CDN),
  // this just replaces the stub open/close functions with the real ones.
  patchAlpineStores();

  // Expose utilities for use in component modules
  window.AV = Object.assign( AV, {
    emit,
    trapFocus,
    lockScroll,
    unlockScroll,
    toast: ToastManager,
  } );

  emit( 'ready' );
} );
