<?php
/**
 * Aries Victoria — Widget Areas
 * ───────────────────────────────
 * Registers sidebar and widget area locations.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register widget areas (sidebars).
 */
function aries_register_widget_areas(): void {

    $defaults = [
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget__title">',
        'after_title'   => '</h3>',
    ];

    // Shop filter sidebar
    register_sidebar( array_merge( $defaults, [
        'name'        => esc_html__( 'Shop Sidebar — Filters', 'aries-victoria' ),
        'id'          => 'shop-filters',
        'description' => esc_html__( 'Widgets appear in the shop/collection filter sidebar.', 'aries-victoria' ),
    ] ) );

    // Blog sidebar
    register_sidebar( array_merge( $defaults, [
        'name'        => esc_html__( 'Blog Sidebar', 'aries-victoria' ),
        'id'          => 'blog-sidebar',
        'description' => esc_html__( 'Widgets appear in the blog archive and single post sidebar.', 'aries-victoria' ),
    ] ) );

    // Footer columns
    for ( $i = 1; $i <= 4; $i++ ) {
        register_sidebar( array_merge( $defaults, [
            /* translators: %d: Column number */
            'name'        => sprintf( esc_html__( 'Footer — Column %d', 'aries-victoria' ), $i ),
            'id'          => "footer-col-{$i}",
            /* translators: %d: Column number */
            'description' => sprintf( esc_html__( 'Widgets in footer column %d.', 'aries-victoria' ), $i ),
        ] ) );
    }

}
add_action( 'widgets_init', 'aries_register_widget_areas' );
