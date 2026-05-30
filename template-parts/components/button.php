<?php
/**
 * Aries Victoria — Button Component
 * ────────────────────────────────────
 * Renders a <button> or <a> element with full variant,
 * size, state, and accessibility support.
 *
 * Usage:
 *   aries_component( 'components/button', [
 *     'label'   => 'Add to Cart',
 *     'variant' => 'primary',
 *     'size'    => 'lg',
 *     'type'    => 'submit',
 *   ] );
 *
 * @param string $label        Button text. Required unless icon_only.
 * @param string $variant      'primary' | 'secondary' | 'accent' | 'ghost' | 'danger'. Default: 'primary'.
 * @param string $size         'sm' | 'md' | 'lg' | 'xl'. Default: 'md'.
 * @param string $type         'button' | 'submit' | 'reset'. Default: 'button'.
 * @param string $href         Renders as <a> when set.
 * @param string $target       Link target (e.g. '_blank'). Only used with $href.
 * @param bool   $disabled     Disabled state.
 * @param bool   $loading      Loading state — shows spinner, disables interaction.
 * @param string $loading_label Screen reader label while loading. Default: 'Loading…'
 * @param string $icon_before  Icon slug rendered before label.
 * @param string $icon_after   Icon slug rendered after label.
 * @param bool   $icon_only    Icon-only button — label becomes sr-only.
 * @param bool   $full_width   Stretches to full container width.
 * @param string $aria_label   Explicit aria-label. Auto-generated for icon_only.
 * @param string $aria_controls For toggle buttons — ID of controlled element.
 * @param string $aria_expanded For toggle buttons — 'true' | 'false'.
 * @param string $class        Additional CSS classes.
 * @param array  $attrs        Additional HTML attributes as key => value pairs.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

// ── Resolve args ──────────────────────────────────────────────────────────────
$label          = aries_arg( $args, 'label',          '' );
$variant        = aries_arg( $args, 'variant',        'primary' );
$size           = aries_arg( $args, 'size',           'md' );
$type           = aries_arg( $args, 'type',           'button' );
$href           = aries_arg( $args, 'href',           '' );
$target         = aries_arg( $args, 'target',         '' );
$disabled       = aries_arg( $args, 'disabled',       false );
$loading        = aries_arg( $args, 'loading',        false );
$loading_label  = aries_arg( $args, 'loading_label',  __( 'Loading…', 'aries-victoria' ) );
$icon_before    = aries_arg( $args, 'icon_before',    '' );
$icon_after     = aries_arg( $args, 'icon_after',     '' );
$icon_only      = aries_arg( $args, 'icon_only',      false );
$full_width     = aries_arg( $args, 'full_width',     false );
$aria_label     = aries_arg( $args, 'aria_label',     '' );
$aria_controls  = aries_arg( $args, 'aria_controls',  '' );
$aria_expanded  = aries_arg( $args, 'aria_expanded',  '' );
$extra_class    = aries_arg( $args, 'class',          '' );
$extra_attrs    = aries_arg( $args, 'attrs',          [] );

// ── Validate variant + size ───────────────────────────────────────────────────
$valid_variants = [ 'primary', 'secondary', 'accent', 'ghost', 'danger' ];
$valid_sizes    = [ 'sm', 'md', 'lg', 'xl' ];

if ( ! in_array( $variant, $valid_variants, true ) ) $variant = 'primary';
if ( ! in_array( $size,    $valid_sizes,    true ) ) $size    = 'md';

// ── Build class list ──────────────────────────────────────────────────────────
$classes = array_filter( [
    'btn',
    "btn--{$variant}",
    "btn--{$size}",
    $icon_only  ? 'btn--icon-only'  : '',
    $full_width ? 'btn--full'       : '',
    $loading    ? 'is-loading'      : '',
    $extra_class,
] );
$classes_str = implode( ' ', $classes );

// ── Build extra attributes string ─────────────────────────────────────────────
$attr_parts = [];

if ( $aria_label ) {
    $attr_parts[] = 'aria-label="' . esc_attr( $aria_label ) . '"';
}
if ( $aria_controls ) {
    $attr_parts[] = 'aria-controls="' . esc_attr( $aria_controls ) . '"';
}
if ( $aria_expanded !== '' ) {
    $attr_parts[] = 'aria-expanded="' . esc_attr( $aria_expanded ) . '"';
}
foreach ( (array) $extra_attrs as $attr_key => $attr_val ) {
    $attr_parts[] = esc_attr( $attr_key ) . '="' . esc_attr( $attr_val ) . '"';
}
$attrs_str = $attr_parts ? ' ' . implode( ' ', $attr_parts ) : '';

// ── Inner content ─────────────────────────────────────────────────────────────
ob_start();

if ( $icon_before ) {
    aries_icon( $icon_before, [ 'class' => "icon icon--{$icon_before} btn__icon btn__icon--before" ] );
}

if ( $label ) {
    if ( $icon_only ) {
        echo '<span class="sr-only">' . esc_html( $label ) . '</span>';
    } else {
        echo '<span class="btn__label">' . esc_html( $label ) . '</span>';
    }
}

if ( $icon_after ) {
    aries_icon( $icon_after, [ 'class' => "icon icon--{$icon_after} btn__icon btn__icon--after" ] );
}

// Spinner — always rendered; CSS hides/shows via .is-loading
?>
<span class="btn__spinner" aria-hidden="true">
    <span class="spinner spinner--sm"></span>
</span>
<?php if ( $loading ) : ?>
<span class="sr-only"><?php echo esc_html( $loading_label ); ?></span>
<?php endif;

$inner = ob_get_clean();

// ── Render ────────────────────────────────────────────────────────────────────
$is_disabled = $disabled || $loading;

if ( $href ) :
    // Render as <a>
    ?>
    <a
        href="<?php echo $is_disabled ? '#' : esc_url( $href ); ?>"
        class="<?php echo esc_attr( $classes_str ); ?>"
        <?php if ( $target ) : ?>target="<?php echo esc_attr( $target ); ?>" rel="noopener noreferrer"<?php endif; ?>
        <?php if ( $is_disabled ) : ?>aria-disabled="true" tabindex="-1"<?php endif; ?>
        <?php echo $attrs_str; // phpcs:ignore WordPress.Security.EscapeOutput ?>
    ><?php echo $inner; // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
    <?php
else :
    // Render as <button>
    ?>
    <button
        type="<?php echo esc_attr( $type ); ?>"
        class="<?php echo esc_attr( $classes_str ); ?>"
        <?php if ( $is_disabled ) : ?>disabled aria-disabled="true"<?php endif; ?>
        <?php if ( $loading ) : ?>aria-busy="true"<?php endif; ?>
        <?php echo $attrs_str; // phpcs:ignore WordPress.Security.EscapeOutput ?>
    ><?php echo $inner; // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
    <?php
endif;
