<?php
/**
 * Aries Victoria — Select Component
 * ────────────────────────────────────
 * Custom-styled native <select>. Preserves full
 * accessibility and keyboard behaviour of the native
 * element while replacing the visual appearance.
 *
 * Usage:
 *   aries_component( 'components/select', [
 *     'id'      => 'country',
 *     'label'   => 'Country',
 *     'options' => [
 *       ''   => 'Select a country…',
 *       'us' => 'United States',
 *       'uk' => 'United Kingdom',
 *     ],
 *     'selected' => 'us',
 *   ] );
 *
 * @param string $id         Select ID. Required.
 * @param string $name       Select name. Defaults to $id.
 * @param string $label      Label text.
 * @param array  $options    Associative array of value => label pairs.
 * @param string $selected   Currently selected value.
 * @param string $hint       Helper text below select.
 * @param string $error      Error message.
 * @param bool   $required   Required field.
 * @param bool   $disabled   Disabled state.
 * @param string $class      Additional wrapper classes.
 * @param array  $attrs      Additional attributes on <select>.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$id          = aries_arg( $args, 'id',       '' );
$name        = aries_arg( $args, 'name',     $id );
$label       = aries_arg( $args, 'label',    '' );
$options     = aries_arg( $args, 'options',  [] );
$selected    = aries_arg( $args, 'selected', '' );
$hint        = aries_arg( $args, 'hint',     '' );
$error       = aries_arg( $args, 'error',    '' );
$required    = aries_arg( $args, 'required', false );
$disabled    = aries_arg( $args, 'disabled', false );
$extra_class = aries_arg( $args, 'class',    '' );
$extra_attrs = aries_arg( $args, 'attrs',    [] );

if ( ! $id || empty( $options ) ) return;

$has_error  = ! empty( $error );
$hint_id    = $hint      ? "{$id}-hint"  : '';
$error_id   = $has_error ? "{$id}-error" : '';

$wrapper_classes = array_filter( [
    'input-group',
    'input-group--select',
    $has_error ? 'input-group--error'    : '',
    $disabled  ? 'input-group--disabled' : '',
    $extra_class,
] );

$described_by = array_filter( [ $hint_id, $error_id ] );

$attr_parts = [];
if ( $described_by ) $attr_parts[] = 'aria-describedby="' . esc_attr( implode( ' ', $described_by ) ) . '"';
if ( $has_error )    $attr_parts[] = 'aria-invalid="true"';
foreach ( (array) $extra_attrs as $k => $v ) {
    $attr_parts[] = esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
}
$attrs_str = $attr_parts ? ' ' . implode( ' ', $attr_parts ) : '';
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">

  <?php if ( $label ) : ?>
    <label
      class="input-group__label<?php echo $required ? ' input-group__label--required' : ''; ?>"
      for="<?php echo esc_attr( $id ); ?>">
      <?php echo esc_html( $label ); ?>
      <?php if ( $required ) : ?>
        <span class="input-group__required" aria-hidden="true">*</span>
      <?php endif; ?>
    </label>
  <?php endif; ?>

  <div class="input-group__field-wrap select-wrap">

    <select
      id="<?php echo esc_attr( $id ); ?>"
      name="<?php echo esc_attr( $name ); ?>"
      class="input select"
      <?php if ( $required ) : ?>required aria-required="true"<?php endif; ?>
      <?php if ( $disabled ) : ?>disabled<?php endif; ?>
      <?php echo $attrs_str; // phpcs:ignore WordPress.Security.EscapeOutput ?>
    >
      <?php foreach ( $options as $val => $opt_label ) : ?>
        <option
          value="<?php echo esc_attr( $val ); ?>"
          <?php selected( $selected, $val ); ?>>
          <?php echo esc_html( $opt_label ); ?>
        </option>
      <?php endforeach; ?>
    </select>

    <span class="select-wrap__chevron" aria-hidden="true">
      <?php aries_icon( 'chevron-down' ); ?>
    </span>

  </div>

  <?php if ( $hint && ! $has_error ) : ?>
    <span id="<?php echo esc_attr( $hint_id ); ?>" class="input-group__hint">
      <?php echo esc_html( $hint ); ?>
    </span>
  <?php endif; ?>

  <?php if ( $has_error ) : ?>
    <span id="<?php echo esc_attr( $error_id ); ?>" class="input-group__message input-group__message--error" role="alert">
      <?php aries_icon( 'alert-circle', [ 'class' => 'icon icon--xs' ] ); ?>
      <?php echo esc_html( $error ); ?>
    </span>
  <?php endif; ?>

</div>
