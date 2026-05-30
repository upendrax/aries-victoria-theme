<?php
/**
 * Aries Victoria — Theme Setup
 * ──────────────────────────────
 * Registers all theme supports, content width,
 * and core WordPress feature declarations.
 *
 * Hooked to: after_setup_theme (priority 10)
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports and initial configuration.
 */
function aries_victoria_setup(): void {

    // ── Translations ──────────────────────────────────────────────────────────
    load_theme_textdomain( 'aries-victoria', AV_DIR . '/languages' );


    // ── Core WordPress Supports ───────────────────────────────────────────────

    /** Delegate <title> to WordPress — never hardcode in header.php */
    add_theme_support( 'title-tag' );

    /** Enable featured images (post thumbnails) globally */
    add_theme_support( 'post-thumbnails' );

    /** Clean HTML5 markup for WP-generated elements */
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
        'navigation-widgets',
    ] );

    /** Custom logo in the Customizer */
    add_theme_support( 'custom-logo', [
        'height'               => 60,
        'width'                => 200,
        'flex-height'          => true,
        'flex-width'           => true,
        'header-text'          => [ 'site-title', 'site-description' ],
        'unlink-homepage-logo' => false,
    ] );

    /** Selective refresh for Customizer widgets */
    add_theme_support( 'customize-selective-refresh-widgets' );

    /** Block editor: support wide and full-width alignment */
    add_theme_support( 'align-wide' );

    /** Responsive oEmbed containers */
    add_theme_support( 'responsive-embeds' );

    /** Feed links in <head> */
    add_theme_support( 'automatic-feed-links' );

    /** Editor stylesheet */
    add_theme_support( 'editor-styles' );
    add_editor_style( 'assets/css/editor.css' );

    /** Starter content (optional — remove if not needed) */
    // add_theme_support( 'starter-content', [] );


    // ── WooCommerce Supports ──────────────────────────────────────────────────

    add_theme_support( 'woocommerce', [
        'thumbnail_image_width' => 600,
        'single_image_width'    => 900,
        'product_grid'          => [
            'default_rows'    => 4,
            'min_rows'        => 1,
            'default_columns' => 4,
            'min_columns'     => 2,
            'max_columns'     => 5,
        ],
    ] );

    /** Native WooCommerce product gallery features */
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    /** Declare HPOS (High-Performance Order Storage) compatibility */
    add_action( 'before_woocommerce_init', function (): void {
        if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
            \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
                'custom_order_tables',
                AV_DIR . '/functions.php',
                true
            );
        }
    } );


    // ── Navigation ────────────────────────────────────────────────────────────

    // Registered separately in nav-menus.php


    // ── Content Width ─────────────────────────────────────────────────────────

    /** Used by WordPress for embedded media max-width */
    $GLOBALS['content_width'] = 1280;

}
add_action( 'after_setup_theme', 'aries_victoria_setup' );
