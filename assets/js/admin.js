/**
 * Aries Victoria — Admin JS
 * ──────────────────────────
 * Handles the variation gallery media uploader in the WP admin product edit screen.
 *
 * For each variation accordion row, a "Add Gallery Images" button opens the
 * WordPress media library (multi-select). Selected attachment IDs are stored
 * in the hidden .av-variation-gallery__ids input and previewed as thumbnails.
 *
 * Depends on:
 *   - wp.media  (WordPress media uploader — enqueued via wp_enqueue_media())
 *   - jQuery    (global, WP admin)
 *   - AriesAdmin.strings  (localised from PHP)
 *
 * @package AriasVictoria
 */

/* global wp, AriesAdmin, jQuery */

( function ( $ ) {
  'use strict';

  const strings = window.AriesAdmin?.strings ?? {
    addImages:   'Add Variation Gallery Images',
    useImages:   'Use these images',
    removeImage: 'Remove',
  };


  /* ─── Media Frame ─────────────────────────────────────────────────────────
   * One shared frame instance, re-opened with a new callback each time.
   * ─────────────────────────────────────────────────────────────────────── */

  let mediaFrame = null;

  /**
   * Open the WP media library for the given variation gallery container.
   *
   * @param {jQuery} $gallery  The .av-variation-gallery wrapper element.
   */
  function openMediaLibrary( $gallery ) {
    // Destroy and recreate so the selection callback is fresh each time
    if ( mediaFrame ) {
      mediaFrame.off( 'select' );
    }

    mediaFrame = wp.media( {
      title:    strings.addImages,
      button:   { text: strings.useImages },
      multiple: 'add',
      library:  { type: 'image' },
    } );

    // Pre-select already-attached IDs
    mediaFrame.on( 'open', function () {
      const ids     = getCurrentIds( $gallery );
      const select  = mediaFrame.state().get( 'selection' );
      ids.forEach( function ( id ) {
        const attach = wp.media.attachment( id );
        attach.fetch();
        select.add( attach );
      } );
    } );

    // Handle selection
    mediaFrame.on( 'select', function () {
      const selection = mediaFrame.state().get( 'selection' );
      const ids       = [];

      selection.each( function ( attachment ) {
        const id   = attachment.id;
        const url  = attachment.attributes.sizes?.thumbnail?.url
                  ?? attachment.attributes.url;

        ids.push( id );

        // Add thumbnail if not already present
        if ( ! $gallery.find( `[data-attachment-id="${ id }"]` ).length ) {
          $gallery.find( '[data-gallery-thumbs]' ).append( buildThumb( id, url ) );
        }
      } );

      setIds( $gallery, ids );
    } );

    mediaFrame.open();
  }


  /* ─── Thumbnail helpers ───────────────────────────────────────────────────── */

  /**
   * Build a thumbnail list-item element.
   *
   * @param {number} id   Attachment ID.
   * @param {string} url  Thumbnail URL.
   * @returns {jQuery}
   */
  function buildThumb( id, url ) {
    return $( `
      <li class="av-variation-gallery__thumb-item" data-attachment-id="${ id }">
        <img src="${ url }" alt="" width="60" height="60" />
        <button type="button" class="av-variation-gallery__remove" aria-label="${ strings.removeImage }" data-remove-gallery-image>&times;</button>
      </li>
    ` );
  }

  /**
   * Read the current ordered IDs from the hidden input.
   *
   * @param {jQuery} $gallery
   * @returns {number[]}
   */
  function getCurrentIds( $gallery ) {
    const raw = $gallery.find( '.av-variation-gallery__ids' ).val();
    if ( ! raw ) return [];
    return raw.split( ',' ).map( Number ).filter( Boolean );
  }

  /**
   * Rebuild the hidden input value from the current thumb DOM order.
   *
   * @param {jQuery} $gallery
   * @param {number[]} [overrideIds]  Optional explicit ID list (used on fresh select).
   */
  function setIds( $gallery, overrideIds ) {
    let ids;
    if ( overrideIds ) {
      ids = overrideIds;
    } else {
      ids = [];
      $gallery.find( '[data-gallery-thumbs] [data-attachment-id]' ).each( function () {
        ids.push( parseInt( $( this ).data( 'attachment-id' ), 10 ) );
      } );
    }
    $gallery.find( '.av-variation-gallery__ids' ).val( ids.join( ',' ) );
  }


  /* ─── Event Delegation ────────────────────────────────────────────────────── */

  /**
   * "Add Gallery Images" button click.
   */
  $( document ).on( 'click', '[data-add-gallery-images]', function () {
    const $gallery = $( this ).closest( '.av-variation-gallery' );
    openMediaLibrary( $gallery );
  } );

  /**
   * "Remove" (×) button on a thumbnail.
   */
  $( document ).on( 'click', '[data-remove-gallery-image]', function () {
    const $item    = $( this ).closest( '[data-attachment-id]' );
    const $gallery = $item.closest( '.av-variation-gallery' );

    $item.remove();
    setIds( $gallery ); // Rebuild from remaining thumbs
  } );


  /* ─── Drag-to-Reorder (HTML5 native) ─────────────────────────────────────── */
  // Allows merchants to reorder gallery images by dragging thumbnails.

  $( document ).on( 'dragstart', '.av-variation-gallery__thumb-item', function ( e ) {
    $( this ).addClass( 'is-dragging' );
    e.originalEvent.dataTransfer.effectAllowed = 'move';
    e.originalEvent.dataTransfer.setData( 'text/plain', $( this ).data( 'attachment-id' ) );
  } );

  $( document ).on( 'dragend', '.av-variation-gallery__thumb-item', function () {
    $( this ).removeClass( 'is-dragging' );
  } );

  $( document ).on( 'dragover', '.av-variation-gallery__thumb-item', function ( e ) {
    e.preventDefault();
    e.originalEvent.dataTransfer.dropEffect = 'move';
    const $list = $( this ).closest( '[data-gallery-thumbs]' );
    $( this ).addClass( 'is-drop-target' );
    $list.find( '.is-drop-target' ).not( this ).removeClass( 'is-drop-target' );
  } );

  $( document ).on( 'dragleave', '.av-variation-gallery__thumb-item', function () {
    $( this ).removeClass( 'is-drop-target' );
  } );

  $( document ).on( 'drop', '.av-variation-gallery__thumb-item', function ( e ) {
    e.preventDefault();
    const draggedId = parseInt( e.originalEvent.dataTransfer.getData( 'text/plain' ), 10 );
    const $target   = $( this );
    const $gallery  = $target.closest( '.av-variation-gallery' );
    const $list     = $target.closest( '[data-gallery-thumbs]' );
    const $dragged  = $list.find( `[data-attachment-id="${ draggedId }"]` );

    $target.removeClass( 'is-drop-target' );

    if ( ! $dragged.length || $dragged.is( $target ) ) return;

    $dragged.detach().insertBefore( $target );

    setIds( $gallery ); // Persist new order
  } );

  // Make thumbnails draggable
  $( document ).on( 'mouseenter', '.av-variation-gallery__thumb-item', function () {
    this.setAttribute( 'draggable', 'true' );
  } );

} )( jQuery );
