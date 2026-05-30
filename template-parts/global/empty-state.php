<?php
/**
 * Aries Victoria — Empty State
 * ──────────────────────────────
 * Reusable empty state block for cart, search results,
 * shop archives, wishlists, order history, etc.
 *
 * @param string $title      Heading text. Required.
 * @param string $message    Supporting description.
 * @param string $icon       Icon slug to display above title.
 * @param string $cta_label  CTA button label.
 * @param string $cta_url    CTA button URL.
 * @param string $context    'page' | 'drawer' | 'inline'. Default: 'page'.
 * @param string $class      Additional wrapper classes.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$title     = aries_arg( $args, 'title',     '' );
$message   = aries_arg( $args, 'message',   '' );
$icon      = aries_arg( $args, 'icon',      '' );
$cta_label = aries_arg( $args, 'cta_label', '' );
$cta_url   = aries_arg( $args, 'cta_url',   '' );
$context   = aries_arg( $args, 'context',   'page' );
$class     = aries_arg( $args, 'class',     '' );

if ( ! $title ) return;

$classes = array_filter( [
    'empty-state',
    "empty-state--{$context}",
    $class,
] );
?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">

  <?php if ( $icon ) : ?>
    <div class="empty-state__icon" aria-hidden="true">
      <?php aries_icon( $icon, [ 'class' => "icon icon--xl" ] ); ?>
    </div>
  <?php endif; ?>

  <h2 class="empty-state__title"><?php echo esc_html( $title ); ?></h2>

  <?php if ( $message ) : ?>
    <p class="empty-state__message"><?php echo esc_html( $message ); ?></p>
  <?php endif; ?>

  <?php if ( $cta_label && $cta_url ) : ?>
    <div class="empty-state__action">
      <?php aries_component( 'components/button', [
        'label'   => $cta_label,
        'href'    => $cta_url,
        'variant' => 'primary',
        'size'    => 'md',
      ] ); ?>
    </div>
  <?php endif; ?>

</div>
