<?php
/**
 * Aries Victoria — Quantity Input Component
 * ────────────────────────────────────────────
 * Stepper input with decrement/increment buttons.
 * Used on PDP, cart line items, and mini-cart.
 * JS handles min/max enforcement and button disabled states.
 *
 * Usage:
 *   aries_component( 'components/quantity-input', [
 *     'id'    => 'quantity',
 *     'value' => 1,
 *     'min'   => 1,
 *     'max'   => 10,
 *   ] );
 *
 * @param string     $id       Input ID. Required.
 * @param string     $name     Input name. Default: 'quantity'.
 * @param int        $value    Current quantity. Default: 1.
 * @param int        $min      Minimum value. Default: 1.
 * @param int|string $max      Maximum value. Default: '' (unlimited).
 * @param int        $step     Step amount. Default: 1.
 * @param bool       $disabled Fully disabled state.
 * @param string     $size     'sm' | 'md'. Default: 'md'.
 * @param string     $class    Additional wrapper classes.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$id       = aries_arg( $args, 'id',       '' );
$name     = aries_arg( $args, 'name',     'quantity' );
$value    = (int) aries_arg( $args, 'value',    1 );
$min      = (int) aries_arg( $args, 'min',      1 );
$max      = aries_arg( $args, 'max',      '' );
$step     = (int) aries_arg( $args, 'step',     1 );
$disabled = aries_arg( $args, 'disabled', false );
$size     = aries_arg( $args, 'size',     'md' );
$class    = aries_arg( $args, 'class',    '' );

if ( ! $id ) return;

// Clamp initial value
if ( $value < $min ) $value = $min;
if ( $max !== '' && $value > (int) $max ) $value = (int) $max;

$is_at_min = $value <= $min;
$is_at_max = $max !== '' && $value >= (int) $max;

$wrapper_classes = array_filter( [
    'quantity-input',
    "quantity-input--{$size}",
    $disabled ? 'quantity-input--disabled' : '',
    $class,
] );
?>
<div
  class="<?php echo esc_attr( implode( ' ', $wrapper_classes ) ); ?>"
  data-quantity-input
  data-min="<?php echo esc_attr( $min ); ?>"
  data-max="<?php echo esc_attr( $max ); ?>"
  data-step="<?php echo esc_attr( $step ); ?>">

  <button
    type="button"
    class="quantity-input__btn quantity-input__btn--minus"
    aria-label="<?php esc_attr_e( 'Decrease quantity', 'aries-victoria' ); ?>"
    data-action="decrement"
    <?php if ( $is_at_min || $disabled ) : ?>disabled aria-disabled="true"<?php endif; ?>>
    <span aria-hidden="true">−</span>
  </button>

  <input
    type="number"
    id="<?php echo esc_attr( $id ); ?>"
    name="<?php echo esc_attr( $name ); ?>"
    class="quantity-input__field"
    value="<?php echo esc_attr( $value ); ?>"
    min="<?php echo esc_attr( $min ); ?>"
    <?php if ( $max !== '' ) : ?>max="<?php echo esc_attr( $max ); ?>"<?php endif; ?>
    step="<?php echo esc_attr( $step ); ?>"
    inputmode="numeric"
    pattern="[0-9]*"
    aria-label="<?php esc_attr_e( 'Quantity', 'aries-victoria' ); ?>"
    <?php if ( $disabled ) : ?>disabled<?php endif; ?>
  >

  <button
    type="button"
    class="quantity-input__btn quantity-input__btn--plus"
    aria-label="<?php esc_attr_e( 'Increase quantity', 'aries-victoria' ); ?>"
    data-action="increment"
    <?php if ( $is_at_max || $disabled ) : ?>disabled aria-disabled="true"<?php endif; ?>>
    <span aria-hidden="true">+</span>
  </button>

</div>
