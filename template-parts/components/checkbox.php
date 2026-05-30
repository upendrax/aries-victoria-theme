<?php
/**
 * Aries Victoria — Checkbox Component
 *
 * @param string $id          Checkbox ID. Required.
 * @param string $name        Checkbox name.
 * @param string $label       Label text. Required.
 * @param string $value       Input value. Default: '1'.
 * @param bool   $checked     Checked state.
 * @param bool   $disabled    Disabled state.
 * @param bool   $indeterminate Indeterminate state (JS-set via data attr).
 * @param string $hint        Helper text.
 * @param string $class       Additional wrapper classes.
 * @param array  $attrs       Additional attributes on <input>.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$id            = aries_arg( $args, 'id',            '' );
$name          = aries_arg( $args, 'name',          $id );
$label         = aries_arg( $args, 'label',         '' );
$value         = aries_arg( $args, 'value',         '1' );
$checked       = aries_arg( $args, 'checked',       false );
$disabled      = aries_arg( $args, 'disabled',      false );
$indeterminate = aries_arg( $args, 'indeterminate', false );
$hint          = aries_arg( $args, 'hint',          '' );
$extra_class   = aries_arg( $args, 'class',         '' );
$extra_attrs   = aries_arg( $args, 'attrs',         [] );

if ( ! $id ) return;

$hint_id = $hint ? "{$id}-hint" : '';

$wrapper_classes = array_filter( [
    'checkbox-group',
    $disabled      ? 'checkbox-group--disabled'      : '',
    $indeterminate ? 'checkbox-group--indeterminate'  : '',
    $extra_class,
] );

$attr_parts = [];
if ( $hint_id )      $attr_parts[] = 'aria-describedby="' . esc_attr( $hint_id ) . '"';
if ( $indeterminate) $attr_parts[] = 'data-indeterminate="true"';
foreach ( (array) $extra_attrs as $k => $v ) {
    $attr_parts[] = esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
}
$attrs_str = $attr_parts ? ' ' . implode( ' ', $attr_parts ) : '';
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">

  <label class="checkbox-label" for="<?php echo esc_attr( $id ); ?>">

    <input
      type="checkbox"
      id="<?php echo esc_attr( $id ); ?>"
      name="<?php echo esc_attr( $name ); ?>"
      value="<?php echo esc_attr( $value ); ?>"
      class="checkbox-input sr-only"
      <?php checked( $checked ); ?>
      <?php if ( $disabled ) : ?>disabled<?php endif; ?>
      <?php echo $attrs_str; // phpcs:ignore WordPress.Security.EscapeOutput ?>
    >

    <span class="checkbox-indicator" aria-hidden="true"></span>

    <span class="checkbox-label__text">
      <?php echo wp_kses_post( $label ); ?>
    </span>

  </label>

  <?php if ( $hint ) : ?>
    <span id="<?php echo esc_attr( $hint_id ); ?>" class="input-group__hint checkbox-group__hint">
      <?php echo esc_html( $hint ); ?>
    </span>
  <?php endif; ?>

</div>
