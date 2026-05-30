/**
 * Aries Victoria — Homepage JS
 * ──────────────────────────────
 * Initialises the Swiper carousel for the Featured Products section.
 *
 * Slide counts per breakpoint:
 *   Mobile  (<480px)  : 1.25 cards — strong peek on right
 *   Small   (≥480px)  : 2.2  cards
 *   Tablet  (≥768px)  : 3.2  cards
 *   Desktop (≥1024px) : 4.2  cards — 4 full + partial 5th
 *
 * @package AriasVictoria
 */

( function () {
    'use strict';

    /* ── Featured Products Carousel ─────────────────────────────────────────── */

    const carouselEl = document.querySelector( '[data-featured-carousel]' );

    if ( ! carouselEl || typeof Swiper === 'undefined' ) return;

    new Swiper( carouselEl, {
        slidesPerView:  1.25,
        spaceBetween:   12,
        grabCursor:     true,
        watchOverflow:  true,

        // Accessibility
        a11y: {
            enabled:          true,
            prevSlideMessage: 'Previous product',
            nextSlideMessage: 'Next product',
        },

        // Keyboard navigation
        keyboard: {
            enabled: true,
            onlyInViewport: true,
        },

        breakpoints: {
            // ≥ 480px — 2 cards + peek
            480: {
                slidesPerView: 2.2,
                spaceBetween:  16,
            },
            // ≥ 768px — 3 cards + peek
            768: {
                slidesPerView: 3.2,
                spaceBetween:  20,
            },
            // ≥ 1024px — 4 full + partial 5th
            1024: {
                slidesPerView: 4.2,
                spaceBetween:  24,
            },
        },
    } );

} )();
