<?php
/**
 * Aries Victoria — Radio Component
 * ───────────────────────────────────
 * Single radio button. Group multiple radios with the
 * same $name and wrap in a <fieldset> + <legend>.
 *
 * @param string $id        Radio ID. Required.
 * @param string $name      Radio group name. Required.
 * @param string $label     Label text. Required.
 * @param string $value     Radio value. Required.
 * @param bool   $checked   Selected state.
 * @param bool   $disabled  Disabled state.
 * @param string $hint      Helper text (typically on first item only).
 * @param string $class     Additional wrapper classes.
 * @param array  $attrs     Additional attributes on <input>.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$id          = aries_arg( $args, 'id',       '' );
$name        = aries_arg( $args, 'name',     '' );
$label       = aries_arg( $args, 'label',    '' );
$value       = aries_arg( $args, 'value',    '' );
$checked     = aries_arg( $args, 'checked',  false );
$disabled    = aries_arg( $args, 'disabled', false );
$hint        = aries_arg( $args, 'hint',     '' );
$extra_class = aries_arg( $args, 'class',    '' );
$extra_attrs = aries_arg( $args, 'attrs',    [] );

if ( ! $id || ! $name ) return;

$hint_id = $hint ? "{$id}-hint" : '';

$wrapper_classes = array_filter( [
    'radio-group',
    $disabled ? 'radio-group--disabled' : '',
    $extra_class,
] );

$attr_parts = [];
if ( $hint_id ) $attr_parts[] = 'aria-describedby="' . esc_attr( $hint_id ) . '"';
foreach ( (array) $extra_attrs as $k => $v ) {
    $attr_parts[] = esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
}
$attrs_str = $attr_parts ? ' ' . implode( ' ', $attr_parts ) : '';
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">

  <label class="radio-label" for="<?php echo esc_attr( $id ); ?>">

    <input
      type="radio"
      id="<?php echo esc_attr( $id ); ?>"
      name="<?php echo esc_attr( $name ); ?>"
      value="<?php echo esc_attr( $value ); ?>"
      class="radio-input sr-only"
      <?php checked( $checked ); ?>
      <?php if ( $disabled ) : ?>disabled<?php endif; ?>
      <?php echo $attrs_str; // phpcs:ignore WordPress.Security.EscapeOutput ?>
    >

    <span class="radio-indicator" aria-hidden="true"></span>

    <span class="radio-label__text">
      <?php echo wp_kses_post( $label ); ?>
    </span>

  </label>

  <?php if ( $hint ) : ?>
    <span id="<?php echo esc_attr( $hint_id ); ?>" class="input-group__hint">
      <?php echo esc_html( $hint ); ?>
    </span>
  <?php endif; ?>

</div>
