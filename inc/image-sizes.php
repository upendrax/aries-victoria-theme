<?php
/**
 * Aries Victoria — Custom Image Sizes
 * ──────────────────────────────────────
 * Registers all custom image sizes for the theme.
 * Sizes are named with the 'av-' prefix to avoid
 * conflicts with WordPress core and plugins.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom image sizes.
 */
function aries_register_image_sizes(): void {

    // ── Product Images ────────────────────────────────────────────────────────

    /** 4:5 portrait ratio — standard for activewear product cards */
    add_image_size( 'av-product-card',    600,  750, true );

    /** 2x retina version — srcset / high-DPI displays */
    add_image_size( 'av-product-card-2x', 1200, 1500, true );

    /** Full single product image — PDP main display */
    add_image_size( 'av-product-full',    900,  1125, true );

    /** High-res version for zoom behaviour */
    add_image_size( 'av-product-zoom',    1800, 2250, true );

    /** Variation image swatch thumbnail */
    add_image_size( 'av-swatch',          120,  150,  true );

    /** Related/upsell product thumbnails */
    add_image_size( 'av-product-related', 480,  600,  true );


    // ── Hero & Banner ─────────────────────────────────────────────────────────

    /** Full-width desktop hero */
    add_image_size( 'av-hero',            1600, 900,  true );

    /** Hero on mobile — portrait crop */
    add_image_size( 'av-hero-mobile',     768,  1024, true );

    /** Half-width editorial banner */
    add_image_size( 'av-banner',          900,  600,  true );


    // ── Square ────────────────────────────────────────────────────────────────

    /** Lookbook tiles, collection blocks */
    add_image_size( 'av-square',          800,  800,  true );
    add_image_size( 'av-square-sm',       400,  400,  true );


    // ── Team / About ──────────────────────────────────────────────────────────

    add_image_size( 'av-portrait',        600,  800,  true );

}
add_action( 'after_setup_theme', 'aries_register_image_sizes' );


/**
 * Add custom sizes to the Media Library insert dropdown.
 *
 * @param  array $sizes  Existing size list.
 * @return array         Updated size list.
 */
function aries_add_custom_image_sizes_to_admin( array $sizes ): array {
    return array_merge( $sizes, [
        'av-product-card'    => esc_html__( 'AV — Product Card (600×750)',  'aries-victoria' ),
        'av-product-full'    => esc_html__( 'AV — Product Full (900×1125)', 'aries-victoria' ),
        'av-hero'            => esc_html__( 'AV — Hero (1600×900)',         'aries-victoria' ),
        'av-banner'          => esc_html__( 'AV — Banner (900×600)',        'aries-victoria' ),
        'av-square'          => esc_html__( 'AV — Square (800×800)',        'aries-victoria' ),
    ] );
}
add_filter( 'image_size_names_choose', 'aries_add_custom_image_sizes_to_admin' );
