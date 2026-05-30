<?php
/**
 * Aries Victoria — Announcement Bar
 * ────────────────────────────────────
 * Full-width bar above the header.
 * Supports single or rotating messages.
 * Dismissible with localStorage persistence.
 * Driven by Theme Customizer settings.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

// ── Guard: disabled in Customizer ────────────────────────────────────────────
if ( ! get_theme_mod( 'aries_announcement_enabled', true ) ) return;

$text     = get_theme_mod( 'aries_announcement_text', __( 'Free shipping on orders over $100 — Use code FREESHIP', 'aries-victoria' ) );
$link     = get_theme_mod( 'aries_announcement_link', '' );

if ( ! $text ) return;

/**
 * Filter: allow child themes / plugins to inject multiple messages.
 * Each item: [ 'text' => string, 'link' => string ]
 *
 * @param array $messages
 */
$messages = apply_filters( 'aries_announcement_messages', [
    [ 'text' => $text, 'link' => $link ],
] );

$has_multiple = count( $messages ) > 1;
$bar_id       = 'announcement-bar';
?>
<div
  id="<?php echo esc_attr( $bar_id ); ?>"
  class="announcement-bar<?php echo $has_multiple ? ' announcement-bar--rotating' : ''; ?>"
  role="region"
  aria-label="<?php esc_attr_e( 'Announcement', 'aries-victoria' ); ?>"
  data-announcement-bar
  data-interval="4000"
  x-data="{ visible: true }"
  x-show="visible"
  x-cloak>

  <div class="announcement-bar__inner av-container">

    <?php if ( $has_multiple ) : ?>
      <?php /* Prev arrow */ ?>
      <button
        type="button"
        class="announcement-bar__nav announcement-bar__nav--prev"
        aria-label="<?php esc_attr_e( 'Previous announcement', 'aries-victoria' ); ?>"
        data-direction="prev">
        <?php aries_icon( 'chevron-left', [ 'class' => 'icon icon--sm' ] ); ?>
      </button>
    <?php endif; ?>

    <div
      class="announcement-bar__messages"
      aria-live="<?php echo $has_multiple ? 'polite' : 'off'; ?>"
      aria-atomic="true">

      <?php foreach ( $messages as $index => $msg ) :
        $is_first  = 0 === $index;
        $msg_text  = wp_kses_post( $msg['text'] ?? '' );
        $msg_link  = esc_url( $msg['link'] ?? '' );
        if ( ! $msg_text ) continue;
      ?>
        <div
          class="announcement-bar__item<?php echo $is_first ? ' is-active' : ''; ?>"
          aria-hidden="<?php echo $is_first ? 'false' : 'true'; ?>">

          <?php if ( $msg_link ) : ?>
            <a href="<?php echo $msg_link; ?>" class="announcement-bar__link">
              <?php echo $msg_text; ?>
            </a>
          <?php else : ?>
            <span class="announcement-bar__text"><?php echo $msg_text; ?></span>
          <?php endif; ?>

        </div>
      <?php endforeach; ?>

    </div>

    <?php if ( $has_multiple ) : ?>
      <button
        type="button"
        class="announcement-bar__nav announcement-bar__nav--next"
        aria-label="<?php esc_attr_e( 'Next announcement', 'aries-victoria' ); ?>"
        data-direction="next">
        <?php aries_icon( 'chevron-right', [ 'class' => 'icon icon--sm' ] ); ?>
      </button>
    <?php endif; ?>

    <button
      type="button"
      class="announcement-bar__close"
      aria-label="<?php esc_attr_e( 'Dismiss announcement', 'aries-victoria' ); ?>"
      @click="visible = false; localStorage.setItem('av_announcement_dismissed', '1')"
      x-init="if (localStorage.getItem('av_announcement_dismissed') === '1') visible = false">
      <?php aries_icon( 'x', [ 'class' => 'icon icon--sm' ] ); ?>
    </button>

  </div>

</div>
