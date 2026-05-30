/**
 * Aries Victoria — Mobile Drill-Down Navigation
 * ────────────────────────────────────────────────
 * Manages a stack-based push/pop navigation for the mobile menu.
 *
 * Stack states:
 *   is-active  — visible, on screen (translateX 0)
 *   is-prev    — partially visible behind (translateX -25%) — depth cue
 *   is-exiting — sliding back off to the right (translateX 100%)
 *
 * The stack tracks { panelId, title } objects. Pushing adds a new entry;
 * popping removes the top entry and reveals the one below.
 *
 * Reset is triggered when the menu closes so the user always starts
 * from the root panel on next open.
 *
 * @package AriasVictoria
 */

( function () {

  'use strict';

  class MobileNav {

    constructor( navEl ) {
      this.nav             = navEl;
      this.panelsContainer = navEl.querySelector( '[data-panels-container]' );
      this.drillHeader     = navEl.querySelector( '[data-drill-header]' );
      this.backBtn         = navEl.querySelector( '[data-nav-pop]' );
      this.titleEl         = navEl.querySelector( '[data-drill-title]' );

      if ( ! this.panelsContainer ) return;

      /** Navigation stack — each entry is { id: string, title: string } */
      this.stack = [ { id: 'root', title: '' } ];

      this._bind();
    }

    /* ── Event binding ─────────────────────────────────────────────────────── */

    _bind() {
      // Forward (push) — delegated from panels container
      this.panelsContainer.addEventListener( 'click', e => {
        const btn = e.target.closest( '[data-nav-push]' );
        if ( btn ) {
          this.push( btn.dataset.navPush, btn.dataset.panelTitle || '' );
        }
      } );

      // Back (pop)
      if ( this.backBtn ) {
        this.backBtn.addEventListener( 'click', () => this.pop() );
      }

      // Reset when the drawer closes
      // Listens for the custom event emitted by AV.emit('menu:close') in main.js
      document.addEventListener( 'av:menu:close', () => this.reset() );

      // Also listen for Alpine store changes as a fallback
      document.addEventListener( 'alpine:initialized', () => {
        const menu = window.Alpine?.store( 'menu' );
        if ( ! menu ) return;
        Alpine.effect( () => {
          if ( ! menu.open ) this.reset();
        } );
      } );
    }

    /* ── Getters ───────────────────────────────────────────────────────────── */

    get current() {
      return this.stack[ this.stack.length - 1 ];
    }

    getPanel( id ) {
      return this.panelsContainer.querySelector( `[data-panel="${ id }"]` );
    }

    /* ── Push — navigate deeper ────────────────────────────────────────────── */

    push( panelId, title ) {
      const currentPanel = this.getPanel( this.current.id );
      const nextPanel    = this.getPanel( panelId );

      if ( ! nextPanel ) {
        console.warn( `[MobileNav] Panel not found: ${ panelId }` );
        return;
      }

      // Current panel slides behind (partial left offset = depth cue)
      if ( currentPanel ) {
        currentPanel.classList.remove( 'is-active' );
        currentPanel.classList.add( 'is-prev' );
        currentPanel.setAttribute( 'aria-hidden', 'true' );
      }

      // New panel slides in from the right
      nextPanel.classList.add( 'is-active' );
      nextPanel.removeAttribute( 'aria-hidden' );

      this.stack.push( { id: panelId, title } );
      this._updateHeader();

      // Move focus to first focusable element in the new panel
      this._focusFirst( nextPanel );
    }

    /* ── Pop — go back ─────────────────────────────────────────────────────── */

    pop() {
      if ( this.stack.length <= 1 ) return;

      const currentPanel = this.getPanel( this.current.id );
      this.stack.pop();
      const prevPanel = this.getPanel( this.current.id );

      // Current panel exits to the right
      if ( currentPanel ) {
        currentPanel.classList.remove( 'is-active' );
        currentPanel.classList.add( 'is-exiting' );
        currentPanel.setAttribute( 'aria-hidden', 'true' );

        // Clean up exiting class after transition completes
        const cleanup = () => currentPanel.classList.remove( 'is-exiting' );
        currentPanel.addEventListener( 'transitionend', cleanup, { once: true } );
      }

      // Previous panel comes back to full visibility
      if ( prevPanel ) {
        prevPanel.classList.remove( 'is-prev' );
        prevPanel.classList.add( 'is-active' );
        prevPanel.removeAttribute( 'aria-hidden' );
      }

      this._updateHeader();

      // Return focus to the forward button that opened this panel
      if ( prevPanel ) {
        const forwardBtn = prevPanel.querySelector(
          `[data-nav-push="${ this.stack.length > 1 ? this.current.id : '' }"]`
        );
        // If can't find exact btn, focus back button or first item
        ( forwardBtn || this.backBtn || prevPanel.querySelector( 'a, button' ) )?.focus();
      }
    }

    /* ── Reset — restore root state ────────────────────────────────────────── */

    reset() {
      if ( this.stack.length <= 1 ) return; // already at root

      const allPanels = this.panelsContainer.querySelectorAll( '.mobile-nav__panel' );

      allPanels.forEach( panel => {
        panel.classList.remove( 'is-active', 'is-prev', 'is-exiting' );
        panel.setAttribute( 'aria-hidden', 'true' );
      } );

      const rootPanel = this.getPanel( 'root' );
      if ( rootPanel ) {
        rootPanel.classList.add( 'is-active' );
        rootPanel.removeAttribute( 'aria-hidden' );
      }

      this.stack = [ { id: 'root', title: '' } ];
      this._updateHeader();
    }

    /* ── Internal helpers ──────────────────────────────────────────────────── */

    _updateHeader() {
      const isRoot = this.stack.length === 1;
      const title  = this.current.title;

      if ( this.drillHeader ) {
        this.drillHeader.hidden = isRoot;
      }

      if ( this.titleEl ) {
        this.titleEl.textContent = isRoot ? '' : title;
      }
    }

    _focusFirst( panel ) {
      // Slight delay to let the CSS transition start first
      setTimeout( () => {
        const firstFocusable = panel.querySelector(
          'a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])'
        );
        firstFocusable?.focus( { preventScroll: true } );
      }, 50 );
    }
  }

  /* ── Bootstrap ─────────────────────────────────────────────────────────────── */

  function init() {
    const nav = document.querySelector( '[data-mobile-nav]' );
    if ( nav && ! nav._mobileNavInit ) {
      nav._mobileNavInit = new MobileNav( nav );
    }
  }

  if ( document.readyState === 'loading' ) {
    document.addEventListener( 'DOMContentLoaded', init );
  } else {
    init();
  }

} )();
