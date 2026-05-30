<?php
/**
 * Aries Victoria — Theme Customizer
 * ────────────────────────────────────
 * Registers Customizer sections, settings, and controls
 * for editable theme options.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize  Customizer instance.
 */
function aries_customizer_register( WP_Customize_Manager $wp_customize ): void {

    // ── Panel: Aries Victoria ─────────────────────────────────────────────────
    $wp_customize->add_panel( 'aries_victoria', [
        'title'       => esc_html__( 'Aries Victoria', 'aries-victoria' ),
        'priority'    => 10,
        'description' => esc_html__( 'Theme-specific options for Aries Victoria.', 'aries-victoria' ),
    ] );


    // ── Section: Announcement Bar ─────────────────────────────────────────────
    $wp_customize->add_section( 'aries_announcement', [
        'title'    => esc_html__( 'Announcement Bar', 'aries-victoria' ),
        'panel'    => 'aries_victoria',
        'priority' => 10,
    ] );

    $wp_customize->add_setting( 'aries_announcement_enabled', [
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'aries_announcement_enabled', [
        'label'   => esc_html__( 'Show announcement bar', 'aries-victoria' ),
        'section' => 'aries_announcement',
        'type'    => 'checkbox',
    ] );

    $wp_customize->add_setting( 'aries_announcement_text', [
        'default'           => esc_html__( 'Free shipping on orders over $100 — Use code FREESHIP', 'aries-victoria' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'aries_announcement_text', [
        'label'   => esc_html__( 'Announcement text', 'aries-victoria' ),
        'section' => 'aries_announcement',
        'type'    => 'text',
    ] );

    $wp_customize->add_setting( 'aries_announcement_link', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'aries_announcement_link', [
        'label'       => esc_html__( 'Link URL (optional)', 'aries-victoria' ),
        'section'     => 'aries_announcement',
        'type'        => 'url',
    ] );


    // ── Section: Header ───────────────────────────────────────────────────────
    $wp_customize->add_section( 'aries_header', [
        'title'    => esc_html__( 'Header', 'aries-victoria' ),
        'panel'    => 'aries_victoria',
        'priority' => 20,
    ] );

    $wp_customize->add_setting( 'aries_header_transparent', [
        'default'           => true,
        'sanitize_callback' => 'rest_sanitize_boolean',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'aries_header_transparent', [
        'label'       => esc_html__( 'Transparent header on homepage', 'aries-victoria' ),
        'description' => esc_html__( 'Header transitions to solid on scroll.', 'aries-victoria' ),
        'section'     => 'aries_header',
        'type'        => 'checkbox',
    ] );


    // ── Section: Footer ───────────────────────────────────────────────────────
    $wp_customize->add_section( 'aries_footer', [
        'title'    => esc_html__( 'Footer', 'aries-victoria' ),
        'panel'    => 'aries_victoria',
        'priority' => 30,
    ] );

    $wp_customize->add_setting( 'aries_footer_tagline', [
        'default'           => esc_html__( 'Engineered for performance. Built to last.', 'aries-victoria' ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'aries_footer_tagline', [
        'label'   => esc_html__( 'Brand tagline', 'aries-victoria' ),
        'section' => 'aries_footer',
        'type'    => 'text',
    ] );

    $wp_customize->add_setting( 'aries_footer_copyright', [
        'default'           => sprintf(
            /* translators: %d: Current year */
            esc_html__( '© %d Aries Victoria. All rights reserved.', 'aries-victoria' ),
            (int) gmdate( 'Y' )
        ),
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ] );
    $wp_customize->add_control( 'aries_footer_copyright', [
        'label'   => esc_html__( 'Copyright text', 'aries-victoria' ),
        'section' => 'aries_footer',
        'type'    => 'text',
    ] );


    // ── Section: Social Links ─────────────────────────────────────────────────
    $wp_customize->add_section( 'aries_social', [
        'title'    => esc_html__( 'Social Links', 'aries-victoria' ),
        'panel'    => 'aries_victoria',
        'priority' => 40,
    ] );

    $social_platforms = [
        'instagram' => esc_html__( 'Instagram URL', 'aries-victoria' ),
        'tiktok'    => esc_html__( 'TikTok URL',    'aries-victoria' ),
        'facebook'  => esc_html__( 'Facebook URL',  'aries-victoria' ),
        'youtube'   => esc_html__( 'YouTube URL',   'aries-victoria' ),
        'x'         => esc_html__( 'X (Twitter) URL', 'aries-victoria' ),
    ];

    foreach ( $social_platforms as $platform => $label ) {
        $wp_customize->add_setting( "aries_social_{$platform}", [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'postMessage',
        ] );
        $wp_customize->add_control( "aries_social_{$platform}", [
            'label'   => $label,
            'section' => 'aries_social',
            'type'    => 'url',
        ] );
    }

}
add_action( 'customize_register', 'aries_customizer_register' );
