<?php
/**
 * Aries Victoria — Spinner / Loader Component
 * ──────────────────────────────────────────────
 * Inline loading indicator. Used standalone or
 * embedded inside other components (Button, Cart, etc.)
 *
 * Usage:
 *   aries_component( 'components/spinner', [
 *     'size'  => 'md',
 *     'label' => 'Loading products…',
 *   ] );
 *
 * @param string $size    'xs' | 'sm' | 'md' | 'lg'. Default: 'md'.
 * @param string $label   Screen reader label. Default: 'Loading…'
 * @param string $class   Additional CSS classes.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$size  = aries_arg( $args, 'size',  'md' );
$label = aries_arg( $args, 'label', __( 'Loading…', 'aries-victoria' ) );
$class = aries_arg( $args, 'class', '' );

$valid_sizes = [ 'xs', 'sm', 'md', 'lg' ];
if ( ! in_array( $size, $valid_sizes, true ) ) $size = 'md';

$classes_str = implode( ' ', array_filter( [ 'spinner', "spinner--{$size}", $class ] ) );
?>
<span
    class="<?php echo esc_attr( $classes_str ); ?>"
    role="status"
    aria-label="<?php echo esc_attr( $label ); ?>">
    <span class="sr-only"><?php echo esc_html( $label ); ?></span>
</span>
