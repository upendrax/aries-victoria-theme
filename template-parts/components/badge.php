<?php
/**
 * Aries Victoria — Badge Component
 * ───────────────────────────────────
 * Compact label for product status, promotions,
 * and system tags.
 *
 * Usage:
 *   aries_component( 'components/badge', [
 *     'label'   => 'New',
 *     'variant' => 'new',
 *   ] );
 *
 * @param string $label    Text displayed inside the badge. Required.
 * @param string $variant  'new' | 'sale' | 'sold-out' | 'low-stock' |
 *                         'success' | 'error' | 'warning' | 'info' |
 *                         'neutral' | 'outline'. Default: 'neutral'.
 * @param string $size     'sm' | 'md'. Default: 'md'.
 * @param string $class    Additional CSS classes.
 * @param string $tag      HTML tag to use. Default: 'span'.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$label   = aries_arg( $args, 'label',   '' );
$variant = aries_arg( $args, 'variant', 'neutral' );
$size    = aries_arg( $args, 'size',    'md' );
$class   = aries_arg( $args, 'class',   '' );
$tag     = aries_arg( $args, 'tag',     'span' );

if ( ! $label ) return;

$valid_variants = [
    'new', 'sale', 'sold-out', 'low-stock',
    'success', 'error', 'warning', 'info',
    'neutral', 'outline',
];
if ( ! in_array( $variant, $valid_variants, true ) ) $variant = 'neutral';

$classes = array_filter( [
    'badge',
    "badge--{$variant}",
    'sm' === $size ? 'badge--sm' : '',
    $class,
] );
$classes_str = implode( ' ', $classes );

// ── ARIA role based on context ────────────────────────────────────────────────
// 'sold-out' and 'low-stock' communicate product availability — use status role.
$role = in_array( $variant, [ 'sold-out', 'low-stock', 'success', 'error', 'warning' ], true )
    ? ' role="status"'
    : '';

printf(
    '<%1$s class="%2$s"%3$s>%4$s</%1$s>',
    esc_attr( $tag ),
    esc_attr( $classes_str ),
    $role, // phpcs:ignore WordPress.Security.EscapeOutput
    esc_html( $label )
);
