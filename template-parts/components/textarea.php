<?php
/**
 * Aries Victoria — Textarea Component
 *
 * @param string $id          Textarea ID. Required.
 * @param string $name        Textarea name. Defaults to $id.
 * @param string $label       Label text.
 * @param string $value       Current value.
 * @param string $placeholder Placeholder text.
 * @param string $hint        Helper text.
 * @param string $error       Error message.
 * @param int    $rows        Number of visible rows. Default: 4.
 * @param bool   $required    Required field.
 * @param bool   $disabled    Disabled state.
 * @param string $class       Additional wrapper classes.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$id          = aries_arg( $args, 'id',          '' );
$name        = aries_arg( $args, 'name',        $id );
$label       = aries_arg( $args, 'label',       '' );
$value       = aries_arg( $args, 'value',       '' );
$placeholder = aries_arg( $args, 'placeholder', '' );
$hint        = aries_arg( $args, 'hint',        '' );
$error       = aries_arg( $args, 'error',       '' );
$rows        = aries_arg( $args, 'rows',        4 );
$required    = aries_arg( $args, 'required',    false );
$disabled    = aries_arg( $args, 'disabled',    false );
$extra_class = aries_arg( $args, 'class',       '' );

if ( ! $id ) return;

$has_error = ! empty( $error );
$hint_id   = $hint      ? "{$id}-hint"  : '';
$error_id  = $has_error ? "{$id}-error" : '';

$wrapper_classes = array_filter( [
    'input-group',
    'input-group--textarea',
    $has_error ? 'input-group--error'    : '',
    $disabled  ? 'input-group--disabled' : '',
    $extra_class,
] );

$described_by = array_filter( [ $hint_id, $error_id ] );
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

  <textarea
    id="<?php echo esc_attr( $id ); ?>"
    name="<?php echo esc_attr( $name ); ?>"
    class="input input--textarea"
    rows="<?php echo absint( $rows ); ?>"
    <?php if ( $placeholder ) : ?>placeholder="<?php echo esc_attr( $placeholder ); ?>"<?php endif; ?>
    <?php if ( $required )    : ?>required aria-required="true"<?php endif; ?>
    <?php if ( $disabled )    : ?>disabled<?php endif; ?>
    <?php if ( $described_by ) : ?>aria-describedby="<?php echo esc_attr( implode( ' ', $described_by ) ); ?>"<?php endif; ?>
    <?php if ( $has_error )   : ?>aria-invalid="true"<?php endif; ?>
  ><?php echo esc_textarea( $value ); ?></textarea>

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
