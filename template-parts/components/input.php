<?php
/**
 * Aries Victoria — Input Component
 * ───────────────────────────────────
 * Renders a labelled input field with hint,
 * error message, optional icon, and all states.
 *
 * Usage:
 *   aries_component( 'components/input', [
 *     'id'          => 'email',
 *     'label'       => 'Email Address',
 *     'type'        => 'email',
 *     'placeholder' => 'you@example.com',
 *     'required'    => true,
 *   ] );
 *
 * @param string $id           Input ID (links label). Required.
 * @param string $name         Input name attribute. Defaults to $id.
 * @param string $label        Label text. Required.
 * @param string $type         Input type. Default: 'text'.
 * @param string $value        Current value.
 * @param string $placeholder  Placeholder text.
 * @param string $hint         Helper text below input.
 * @param string $error        Error message (also sets error state).
 * @param string $success      Success message.
 * @param bool   $required     Marks field as required.
 * @param bool   $disabled     Disabled state.
 * @param bool   $readonly     Read-only state.
 * @param string $autocomplete Autocomplete attribute value.
 * @param string $icon_before  Icon slug rendered inside input on left.
 * @param bool   $password_toggle Show/hide password toggle (type=password only).
 * @param string $class        Additional wrapper CSS classes.
 * @param array  $input_attrs  Additional attributes on the <input> element.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$id               = aries_arg( $args, 'id',               '' );
$name             = aries_arg( $args, 'name',             $id );
$label            = aries_arg( $args, 'label',            '' );
$type             = aries_arg( $args, 'type',             'text' );
$value            = aries_arg( $args, 'value',            '' );
$placeholder      = aries_arg( $args, 'placeholder',      '' );
$hint             = aries_arg( $args, 'hint',             '' );
$error            = aries_arg( $args, 'error',            '' );
$success          = aries_arg( $args, 'success',          '' );
$required         = aries_arg( $args, 'required',         false );
$disabled         = aries_arg( $args, 'disabled',         false );
$readonly         = aries_arg( $args, 'readonly',         false );
$autocomplete     = aries_arg( $args, 'autocomplete',     '' );
$icon_before      = aries_arg( $args, 'icon_before',      '' );
$password_toggle  = aries_arg( $args, 'password_toggle',  false );
$extra_class      = aries_arg( $args, 'class',            '' );
$input_attrs      = aries_arg( $args, 'input_attrs',      [] );

if ( ! $id ) return;

// ── State resolution ──────────────────────────────────────────────────────────
$has_error   = ! empty( $error );
$has_success = ! empty( $success ) && ! $has_error;
$hint_id     = $hint    ? "{$id}-hint"    : '';
$error_id    = $has_error ? "{$id}-error" : '';
$success_id  = $has_success ? "{$id}-success" : '';

// ── Wrapper classes ───────────────────────────────────────────────────────────
$wrapper_classes = array_filter( [
    'input-group',
    $has_error   ? 'input-group--error'   : '',
    $has_success ? 'input-group--success' : '',
    $disabled    ? 'input-group--disabled': '',
    $icon_before ? 'input-group--has-icon': '',
    'password' === $type && $password_toggle ? 'input-group--password' : '',
    $extra_class,
] );

// ── aria-describedby ──────────────────────────────────────────────────────────
$described_by = array_filter( [ $hint_id, $error_id, $success_id ] );
$describedby  = $described_by ? implode( ' ', $described_by ) : '';

// ── Extra input attrs ─────────────────────────────────────────────────────────
$extra_attr_parts = [];
if ( $autocomplete )  $extra_attr_parts[] = 'autocomplete="' . esc_attr( $autocomplete ) . '"';
if ( $describedby )   $extra_attr_parts[] = 'aria-describedby="' . esc_attr( $describedby ) . '"';
if ( $has_error )     $extra_attr_parts[] = 'aria-invalid="true"';
foreach ( (array) $input_attrs as $k => $v ) {
    $extra_attr_parts[] = esc_attr( $k ) . '="' . esc_attr( $v ) . '"';
}
$extra_attrs_str = $extra_attr_parts ? ' ' . implode( ' ', $extra_attr_parts ) : '';

// ── Password toggle type — actual rendered type changes via JS ────────────────
$render_type = $type;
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

  <div class="input-group__field-wrap">

    <?php if ( $icon_before ) : ?>
      <span class="input-group__icon" aria-hidden="true">
        <?php aries_icon( $icon_before ); ?>
      </span>
    <?php endif; ?>

    <input
      id="<?php echo esc_attr( $id ); ?>"
      name="<?php echo esc_attr( $name ); ?>"
      type="<?php echo esc_attr( $render_type ); ?>"
      class="input"
      <?php if ( $value !== '' ) : ?>value="<?php echo esc_attr( $value ); ?>"<?php endif; ?>
      <?php if ( $placeholder ) : ?>placeholder="<?php echo esc_attr( $placeholder ); ?>"<?php endif; ?>
      <?php if ( $required )    : ?>required aria-required="true"<?php endif; ?>
      <?php if ( $disabled )    : ?>disabled<?php endif; ?>
      <?php if ( $readonly )    : ?>readonly aria-readonly="true"<?php endif; ?>
      <?php echo $extra_attrs_str; // phpcs:ignore WordPress.Security.EscapeOutput ?>
    >

    <?php if ( 'password' === $type && $password_toggle ) : ?>
      <button
        type="button"
        class="input-group__pw-toggle"
        aria-label="<?php esc_attr_e( 'Show password', 'aries-victoria' ); ?>"
        aria-pressed="false"
        data-pw-toggle
        data-input="<?php echo esc_attr( $id ); ?>">
        <?php aries_icon( 'eye',     [ 'class' => 'icon input-group__pw-icon input-group__pw-icon--show' ] ); ?>
        <?php aries_icon( 'eye-off', [ 'class' => 'icon input-group__pw-icon input-group__pw-icon--hide' ] ); ?>
      </button>
    <?php endif; ?>

  </div>

  <?php if ( $hint && ! $has_error && ! $has_success ) : ?>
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

  <?php if ( $has_success ) : ?>
    <span id="<?php echo esc_attr( $success_id ); ?>" class="input-group__message input-group__message--success">
      <?php aries_icon( 'check-circle', [ 'class' => 'icon icon--xs' ] ); ?>
      <?php echo esc_html( $success ); ?>
    </span>
  <?php endif; ?>

</div>
