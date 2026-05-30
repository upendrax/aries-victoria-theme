<?php
/**
 * Aries Victoria — Site Header
 * ──────────────────────────────
 * Sticky header with logo, primary navigation,
 * search trigger, account link, and cart button.
 *
 * States:
 *   - Default: dark transparent (on homepage when transparent enabled)
 *   - .is-scrolled: solid background + backdrop blur (after JS scroll threshold)
 *   - Mobile: collapses nav, shows hamburger
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$transparent = get_theme_mod( 'aries_header_transparent', true ) && is_front_page();
?>
<header
  id="site-header"
  class="site-header<?php echo $transparent ? ' site-header--transparent' : ''; ?>"
  role="banner">

  <div class="site-header__inner av-container">

    <!-- ── Primary Navigation (left) ───────────────────────────────────── -->
    <?php if ( has_nav_menu( 'primary' ) ) : ?>
      <nav
        class="site-nav"
        id="primary-nav"
        aria-label="<?php esc_attr_e( 'Primary navigation', 'aries-victoria' ); ?>">

        <?php wp_nav_menu( [
          'theme_location' => 'primary',
          'menu_class'     => 'site-nav__list',
          'container'      => false,
          'depth'          => 3,
          'walker'         => new Aries_Nav_Walker(),
          'fallback_cb'    => false,
          'items_wrap'     => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
        ] ); ?>

      </nav>
    <?php endif; ?>

    <!-- ── Logo (centre) ─────────────────────────────────────────────────── -->
    <div class="site-header__logo">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' — ' . __( 'Homepage', 'aries-victoria' ) ); ?>">
        <?php if ( has_custom_logo() ) :
          the_custom_logo();
        else : ?>
          <span class="site-logo__text"><?php bloginfo( 'name' ); ?></span>
        <?php endif; ?>
      </a>
    </div>

    <!-- ── Header Actions ────────────────────────────────────────────────── -->
    <div class="site-header__actions">

      <!-- Search trigger -->
      <button
        type="button"
        class="header-action header-action--search"
        aria-label="<?php esc_attr_e( 'Open search', 'aries-victoria' ); ?>"
        aria-expanded="false"
        aria-controls="search-overlay"
        @click="$store.search.openSearch()"
        :aria-expanded="$store.search.open.toString()">
        <?php aries_icon( 'search_24dp_000000_FILL1_wght400_GRAD0_opsz24', [ 'class' => 'icon icon--md' ] ); ?>
      </button>

      <!-- Account link -->
      <a
        href="<?php echo esc_url( function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'dashboard' ) : wp_login_url() ); ?>"
        class="header-action header-action--account"
        aria-label="<?php echo is_user_logged_in() ? esc_attr__( 'My account', 'aries-victoria' ) : esc_attr__( 'Log in', 'aries-victoria' ); ?>">
        <?php aries_icon( 'account_circle_24dp_000000_FILL0_wght400_GRAD0_opsz24', [ 'class' => 'icon icon--md' ] ); ?>
      </a>

      <!-- Cart trigger -->
      <button
        type="button"
        class="header-action header-action--cart"
        aria-label="<?php esc_attr_e( 'Open cart', 'aries-victoria' ); ?>"
        aria-expanded="false"
        aria-controls="cart-drawer"
        @click="$store.cart.openDrawer()"
        :aria-expanded="$store.cart.open.toString()">
        <?php aries_icon( 'local_mall_24dp_000000_FILL0_wght400_GRAD0_opsz24', [ 'class' => 'icon icon--md' ] ); ?>
        <?php aries_global( 'cart-count' ); ?>
      </button>

      <!-- Mobile menu trigger -->
      <button
        type="button"
        class="header-action header-action--menu av-show-mobile"
        aria-label="<?php esc_attr_e( 'Open menu', 'aries-victoria' ); ?>"
        aria-expanded="false"
        aria-controls="mobile-menu"
        @click="$store.menu.toggle()"
        :aria-expanded="$store.menu.open.toString()"
        :aria-label="$store.menu.open ? '<?php esc_attr_e( 'Close menu', 'aries-victoria' ); ?>' : '<?php esc_attr_e( 'Open menu', 'aries-victoria' ); ?>'">
        <?php aries_icon( 'menu_24dp_000000_FILL0_wght400_GRAD0_opsz24', [ 'class' => 'icon icon--md' ] ); ?>
      </button>

    </div><!-- /.site-header__actions -->

  </div><!-- /.site-header__inner -->

</header>
