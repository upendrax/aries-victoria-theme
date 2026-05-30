<?php
/**
 * Aries Victoria — Theme Functions
 * ──────────────────────────────────
 * Entry point for all theme logic. Loads modular
 * include files — each file owns one concern.
 *
 * @package    AriasVictoria
 * @version    1.0.0
 * @author     One100 Marketing
 */

defined( 'ABSPATH' ) || exit;

// ─── Constants ────────────────────────────────────────────────────────────────

/** Theme version — bump on every release for cache busting. */
define( 'AV_VERSION',  '1.0.0' );

/** Absolute path to the theme root directory (no trailing slash). */
define( 'AV_DIR',      get_template_directory() );

/** URI to the theme root (no trailing slash). */
define( 'AV_URI',      get_template_directory_uri() );

/** URI to the assets directory. */
define( 'AV_ASSETS',   AV_URI . '/assets' );

/** Absolute path to the inc/ directory. */
define( 'AV_INC',      AV_DIR . '/inc' );

/** Absolute path to the template-parts/ directory. */
define( 'AV_PARTS',    AV_DIR . '/template-parts' );


// ─── Core Includes ────────────────────────────────────────────────────────────

require_once AV_INC . '/theme-setup.php';        // Theme supports + after_setup_theme
require_once AV_INC . '/enqueue.php';            // Scripts & styles registration
require_once AV_INC . '/nav-menus.php';          // Navigation menu locations
require_once AV_INC . '/image-sizes.php';        // Custom image sizes
require_once AV_INC . '/widget-areas.php';       // Sidebar & widget area registration
require_once AV_INC . '/template-functions.php'; // Global helper / utility functions
require_once AV_INC . '/customizer.php';         // Theme Customizer settings
require_once AV_INC . '/nav-walker.php';          // Custom navigation walker
require_once AV_INC . '/acf.php';                // ACF field group definitions


// ─── WooCommerce ──────────────────────────────────────────────────────────────

if ( class_exists( 'WooCommerce' ) ) {
    require_once AV_INC . '/woocommerce/setup.php';
    require_once AV_INC . '/woocommerce/hooks.php';
    require_once AV_INC . '/woocommerce/swatch-attributes.php';
    require_once AV_INC . '/woocommerce/variation-gallery/class-variation-gallery.php';
}
