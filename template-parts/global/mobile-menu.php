<?php
/**
 * Aries Victoria — Mobile Menu (Drill-Down)
 * ────────────────────────────────────────────
 * Full-height slide-in panel with Nike-style push navigation.
 * Top-level items push to child panels; child items push to
 * grandchild panels. A back button pops back to the previous panel.
 *
 * Driven by:
 *   PHP  — aries_render_mobile_drilldown_nav() builds all panels
 *   CSS  — panel slide transitions (translateX)
 *   JS   — MobileNav class in mobile-nav.js manages the stack
 *   Alpine — $store.menu controls open/close of the whole drawer
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;
?>

<!-- Backdrop -->
<div
  class="mobile-menu-backdrop"
  x-show="$store.menu.open"
  x-transition:enter="mobile-menu-backdrop--enter"
  x-transition:enter-start="mobile-menu-backdrop--enter-start"
  x-transition:enter-end="mobile-menu-backdrop--enter-end"
  x-transition:leave="mobile-menu-backdrop--leave"
  x-transition:leave-start="mobile-menu-backdrop--leave-end"
  x-transition:leave-end="mobile-menu-backdrop--leave-start"
  @click="$store.menu.close()"
  aria-hidden="true"
  x-cloak>
</div>

<!-- Panel -->
<div
  id="mobile-menu"
  class="mobile-menu"
  role="dialog"
  aria-modal="true"
  aria-label="<?php esc_attr_e( 'Navigation menu', 'aries-victoria' ); ?>"
  x-show="$store.menu.open"
  x-transition:enter="mobile-menu--enter"
  x-transition:enter-start="mobile-menu--enter-start"
  x-transition:enter-end="mobile-menu--enter-end"
  x-transition:leave="mobile-menu--leave"
  x-transition:leave-start="mobile-menu--leave-end"
  x-transition:leave-end="mobile-menu--leave-start"
  @keydown.escape.window="$store.menu.close()"
  x-cloak>

  <!-- ── Header ───────────────────────────────────────────────────────────── -->
  <div class="mobile-menu__header">

    <!-- Logo -->
    <a
      href="<?php echo esc_url( home_url( '/' ) ); ?>"
      class="mobile-menu__logo"
      @click="$store.menu.close()"
      aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' — ' . __( 'Homepage', 'aries-victoria' ) ); ?>">
      <?php if ( has_custom_logo() ) :
        the_custom_logo();
      else : ?>
        <span class="site-logo__text"><?php bloginfo( 'name' ); ?></span>
      <?php endif; ?>
    </a>

    <!-- Close -->
    <button
      type="button"
      class="mobile-menu__close"
      aria-label="<?php esc_attr_e( 'Close menu', 'aries-victoria' ); ?>"
      @click="$store.menu.close()">
      <?php aries_icon( 'x', [ 'class' => 'icon icon--md' ] ); ?>
    </button>

  </div><!-- /.mobile-menu__header -->

  <!-- ── Navigation ───────────────────────────────────────────────────────── -->
  <nav
    class="mobile-nav"
    data-mobile-nav
    aria-label="<?php esc_attr_e( 'Mobile navigation', 'aries-victoria' ); ?>">

    <!-- Drill header — hidden at root level, shown when inside a sub-panel -->
    <div class="mobile-nav__drill-header" data-drill-header hidden>

      <button
        type="button"
        class="mobile-nav__back-btn"
        data-nav-pop
        aria-label="<?php esc_attr_e( 'Go back', 'aries-victoria' ); ?>">
        <?php aries_icon( 'chevron-left', [ 'class' => 'icon icon--sm' ] ); ?>
        <span class="mobile-nav__back-label" aria-hidden="true">
          <?php esc_html_e( 'Back', 'aries-victoria' ); ?>
        </span>
      </button>

      <!-- Current panel title — updated by JS, announced to screen readers -->
      <span
        class="mobile-nav__panel-title"
        data-drill-title
        aria-live="polite">
      </span>

    </div><!-- /.mobile-nav__drill-header -->

    <!-- All drill-down panels rendered as flat siblings -->
    <div class="mobile-nav__panels" data-panels-container>
      <?php aries_render_mobile_drilldown_nav(); ?>
    </div><!-- /.mobile-nav__panels -->

  </nav><!-- /.mobile-nav -->

  <!-- ── Footer ───────────────────────────────────────────────────────────── -->
  <div class="mobile-menu__footer">

    <a
      href="<?php echo esc_url( function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'dashboard' ) : wp_login_url() ); ?>"
      class="mobile-menu__account-link"
      @click="$store.menu.close()">
      <?php aries_icon( 'user', [ 'class' => 'icon icon--sm' ] ); ?>
      <?php echo is_user_logged_in()
        ? esc_html__( 'My Account', 'aries-victoria' )
        : esc_html__( 'Log In', 'aries-victoria' ); ?>
    </a>

    <?php
    $social_platforms = [ 'instagram', 'tiktok', 'facebook', 'youtube', 'x' ];
    $social_links     = array_filter( array_map(
        fn( $p ) => get_theme_mod( "aries_social_{$p}", '' ),
        $social_platforms
    ) );

    if ( $social_links ) :
    ?>
      <div class="mobile-menu__social">
        <?php foreach ( $social_platforms as $platform ) :
          $url = get_theme_mod( "aries_social_{$platform}", '' );
          if ( ! $url ) continue;
        ?>
          <a
            href="<?php echo esc_url( $url ); ?>"
            class="mobile-menu__social-link"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="<?php echo esc_attr( ucfirst( $platform ) ); ?>">
            <?php aries_icon( "social-{$platform}", [ 'class' => 'icon icon--md' ] ); ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div><!-- /.mobile-menu__footer -->

</div><!-- /#mobile-menu -->
