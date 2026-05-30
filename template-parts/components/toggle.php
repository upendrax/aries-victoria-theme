<?php
/**
 * Aries Victoria — Toggle / Switch Component
 * ─────────────────────────────────────────────
 * A pill-shaped on/off toggle. Uses a native checkbox
 * underneath for full keyboard and screen reader support.
 * Alpine.js handles dynamic state when needed.
 *
 * Usage:
 *   aries_component( 'components/toggle', [
 *     'id'      => 'notifications',
 *     'label'   => 'Email notifications',
 *     'checked' => true,
 *   ] );
 *
 * @param string $id           Toggle ID. Required.
 * @param string $name         Input name. Defaults to $id.
 * @param string $label        Label text. Required.
 * @param string $label_on     Optional label shown when ON. Default: 'On'.
 * @param string $label_off    Optional label shown when OFF. Default: 'Off'.
 * @param bool   $checked      Initial on/off state.
 * @param bool   $disabled     Disabled state.
 * @param bool   $show_status  Show on/off text status label. Default: false.
 * @param string $class        Additional wrapper classes.
 * @param array  $attrs        Additional attributes on <input>.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$id          = aries_arg( $args, 'id',          '' );
$name        = aries_arg( $args, 'name',        $id );
$label       = aries_arg( $args, 'label',       '' );
$label_on    = aries_arg( $args, 'label_on',    __( 'On',  'aries-victoria' ) );
$label_off   = aries_arg( $args, 'label_off',   __( 'Off', 'aries-victoria' ) );
$checked     = aries_arg( $args, 'checked',     false );
$disabled    = aries_arg( $args, 'disabled',    false );
$show_status = aries_arg( $args, 'show_status', false );
$extra_class = aries_arg( $args, 'class',       '' );
$extra_attrs = aries_arg( $args, 'attrs',       [] );

if ( ! $id ) return;

$status_id = $show_status ? "{$id}-status" : '';

$wrapper_classes = array_filter( [
    'toggle-group',
    $disabled ? 'toggle-group--disabled' : '',
    $extra_class,
] );

$attr_parts = [];
if ( $status_id ) $attr_parts[] = 'aria-describedby="' . esc_attr( $status_id ) . '"';
foreach ( (array) $extra_attrs as $k => $v ) {
    $attr_parts[] = esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
}
$attrs_str = $attr_parts ? ' ' . implode( ' ', $attr_parts ) : '';
?>
<div class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>">

  <label class="toggle-label" for="<?php echo esc_attr( $id ); ?>">

    <input
      type="checkbox"
      id="<?php echo esc_attr( $id ); ?>"
      name="<?php echo esc_attr( $name ); ?>"
      value="1"
      class="toggle-input sr-only"
      role="switch"
      aria-checked="<?php echo $checked ? 'true' : 'false'; ?>"
      <?php checked( $checked ); ?>
      <?php if ( $disabled ) : ?>disabled<?php endif; ?>
      <?php echo $attrs_str; // phpcs:ignore WordPress.Security.EscapeOutput ?>
    >

    <span class="toggle-track" aria-hidden="true">
      <span class="toggle-thumb"></span>
    </span>

    <span class="toggle-label__text">
      <?php echo esc_html( $label ); ?>
    </span>

  </label>

  <?php if ( $show_status ) : ?>
    <span
      id="<?php echo esc_attr( $status_id ); ?>"
      class="toggle-status"
      data-label-on="<?php echo esc_attr( $label_on ); ?>"
      data-label-off="<?php echo esc_attr( $label_off ); ?>"
      aria-live="polite">
      <?php echo esc_html( $checked ? $label_on : $label_off ); ?>
    </span>
  <?php endif; ?>

</div>
