<?php
/**
 * Aries Victoria — ACF Field Groups
 * ────────────────────────────────────
 * Registers ACF field groups in code (version-controlled, no DB dependency).
 * Attached to the WordPress static front page only.
 *
 * Sections:
 *   1. Hero
 *   2. Collection Tiles (2-up)
 *   3. Category Feature
 *   4. Featured Products Carousel
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

add_action( 'acf/init', 'aries_register_homepage_fields' );

/**
 * Register homepage ACF field group.
 */
function aries_register_homepage_fields(): void {

    if ( ! function_exists( 'acf_add_local_field_group' ) ) return;

    acf_add_local_field_group( [
        'key'   => 'group_homepage_sections',
        'title' => 'Homepage Sections',

        'fields' => [

            // ── HERO ──────────────────────────────────────────────────────────

            [
                'key'       => 'field_hero_tab',
                'label'     => '🖼 Hero',
                'type'      => 'tab',
                'placement' => 'left',
            ],
            [
                'key'           => 'field_hero_image',
                'label'         => 'Background Image',
                'name'          => 'hero_image',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'instructions'  => 'Recommended: 1920 × 1080 px or larger. Used as full-bleed background.',
            ],
            [
                'key'         => 'field_hero_heading',
                'label'       => 'Heading',
                'name'        => 'hero_heading',
                'type'        => 'text',
                'placeholder' => 'Built for Champions.',
            ],
            [
                'key'         => 'field_hero_subheading',
                'label'       => 'Subheading',
                'name'        => 'hero_subheading',
                'type'        => 'textarea',
                'rows'        => 2,
                'placeholder' => 'Premium activewear engineered for performance.',
            ],
            [
                'key'         => 'field_hero_cta_label',
                'label'       => 'CTA Button Label',
                'name'        => 'hero_cta_label',
                'type'        => 'text',
                'placeholder' => 'Shop Now',
            ],
            [
                'key'   => 'field_hero_cta_url',
                'label' => 'CTA Button URL',
                'name'  => 'hero_cta_url',
                'type'  => 'url',
            ],


            // ── COLLECTION TILES ──────────────────────────────────────────────

            [
                'key'       => 'field_tiles_tab',
                'label'     => '▦ Collection Tiles',
                'type'      => 'tab',
                'placement' => 'left',
            ],
            [
                'key'           => 'field_tile_1_category',
                'label'         => 'Tile 1 — Category',
                'name'          => 'tile_1_category',
                'type'          => 'taxonomy',
                'taxonomy'      => 'product_cat',
                'field_type'    => 'select',
                'return_format' => 'id',
                'allow_null'    => 1,
                'instructions'  => 'The WooCommerce category image is used as the tile background.',
            ],
            [
                'key'         => 'field_tile_1_cta',
                'label'       => 'Tile 1 — CTA Label',
                'name'        => 'tile_1_cta',
                'type'        => 'text',
                'placeholder' => 'Shop Now',
                'instructions' => 'Leave blank to auto-generate "Shop [Category Name]".',
            ],
            [
                'key'           => 'field_tile_2_category',
                'label'         => 'Tile 2 — Category',
                'name'          => 'tile_2_category',
                'type'          => 'taxonomy',
                'taxonomy'      => 'product_cat',
                'field_type'    => 'select',
                'return_format' => 'id',
                'allow_null'    => 1,
                'instructions'  => 'The WooCommerce category image is used as the tile background.',
            ],
            [
                'key'          => 'field_tile_2_cta',
                'label'        => 'Tile 2 — CTA Label',
                'name'         => 'tile_2_cta',
                'type'         => 'text',
                'placeholder'  => 'Shop Now',
                'instructions' => 'Leave blank to auto-generate "Shop [Category Name]".',
            ],


            // ── CATEGORY FEATURE ─────────────────────────────────────────────

            [
                'key'       => 'field_feature_tab',
                'label'     => '✦ Category Feature',
                'type'      => 'tab',
                'placement' => 'left',
            ],
            [
                'key'           => 'field_feature_image',
                'label'         => 'Background Image',
                'name'          => 'feature_image',
                'type'          => 'image',
                'return_format' => 'array',
                'preview_size'  => 'medium',
                'instructions'  => 'Optional — falls back to the selected category\'s thumbnail if left empty.',
            ],
            [
                'key'         => 'field_feature_heading',
                'label'       => 'Heading',
                'name'        => 'feature_heading',
                'type'        => 'text',
                'placeholder' => 'Shop the Collection',
            ],
            [
                'key'         => 'field_feature_subheading',
                'label'       => 'Subheading',
                'name'        => 'feature_subheading',
                'type'        => 'textarea',
                'rows'        => 2,
                'placeholder' => 'Discover the latest styles.',
            ],
            [
                'key'           => 'field_feature_category',
                'label'         => 'Category',
                'name'          => 'feature_category',
                'type'          => 'taxonomy',
                'taxonomy'      => 'product_cat',
                'field_type'    => 'select',
                'return_format' => 'id',
                'allow_null'    => 1,
                'instructions'  => 'Determines the CTA link. Also used as fallback background image.',
            ],
            [
                'key'         => 'field_feature_cta_label',
                'label'       => 'CTA Button Label',
                'name'        => 'feature_cta_label',
                'type'        => 'text',
                'placeholder' => 'Shop the Collection',
            ],


            // ── FEATURED CAROUSEL ────────────────────────────────────────────

            [
                'key'       => 'field_carousel_tab',
                'label'     => '⟳ Featured Carousel',
                'type'      => 'tab',
                'placement' => 'left',
            ],
            [
                'key'           => 'field_carousel_heading',
                'label'         => 'Section Heading',
                'name'          => 'carousel_heading',
                'type'          => 'text',
                'placeholder'   => 'Featured Products',
                'default_value' => 'Featured Products',
                'instructions'  => 'Products are pulled automatically from items marked as Featured in WooCommerce.',
            ],
            [
                'key'           => 'field_carousel_cta_label',
                'label'         => 'View All Label',
                'name'          => 'carousel_cta_label',
                'type'          => 'text',
                'placeholder'   => 'View All',
                'default_value' => 'View All',
            ],
            [
                'key'   => 'field_carousel_cta_url',
                'label' => 'View All URL',
                'name'  => 'carousel_cta_url',
                'type'  => 'url',
            ],

        ], // end fields

        'location' => [
            [
                [
                    'param'    => 'page_type',
                    'operator' => '==',
                    'value'    => 'front_page',
                ],
            ],
        ],

        'menu_order'            => 0,
        'position'              => 'normal',
        'style'                 => 'seamless',
        'label_placement'       => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen'        => [],
    ] );

}
