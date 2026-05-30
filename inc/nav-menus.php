<?php
/**
 * Aries Victoria — Navigation Menu Locations
 * ────────────────────────────────────────────
 * Registers all navigation menu positions.
 * Assign menus to these locations via Appearance → Menus
 * or the Customizer.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register nav menu locations.
 */
function aries_register_nav_menus(): void {
    register_nav_menus( [

        // ── Header ────────────────────────────────────────────────────────────
        'primary'          => esc_html__( 'Primary Navigation',       'aries-victoria' ),
        'mobile'           => esc_html__( 'Mobile Navigation',        'aries-victoria' ),

        // ── Footer ────────────────────────────────────────────────────────────
        'footer-col-1'     => esc_html__( 'Footer — Column 1',        'aries-victoria' ),
        'footer-col-2'     => esc_html__( 'Footer — Column 2',        'aries-victoria' ),
        'footer-col-3'     => esc_html__( 'Footer — Column 3',        'aries-victoria' ),
        'footer-legal'     => esc_html__( 'Footer — Legal / Bottom',  'aries-victoria' ),

        // ── Utility ───────────────────────────────────────────────────────────
        'social'           => esc_html__( 'Social Links',             'aries-victoria' ),

    ] );
}
add_action( 'init', 'aries_register_nav_menus' );
