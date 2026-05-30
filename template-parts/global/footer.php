<?php
/**
 * Aries Victoria — Site Footer
 * ──────────────────────────────
 * Four-column editorial footer:
 *   Col 1 — Brand + tagline + social links (from Customizer)
 *   Col 2-4 — Widget areas (footer-col-2, footer-col-3, footer-col-4)
 *             or nav menu fallbacks (footer-col-1/2/3 locations)
 *
 * Bottom bar — legal links menu + copyright text
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$tagline   = get_theme_mod( 'aries_footer_tagline',   get_bloginfo( 'description' ) );
$copyright = get_theme_mod( 'aries_footer_copyright', sprintf( '&copy; %s %s', date( 'Y' ), get_bloginfo( 'name' ) ) );

// Social platforms
$social_platforms = [ 'instagram', 'tiktok', 'facebook', 'youtube', 'x' ];
$social_links     = [];
foreach ( $social_platforms as $platform ) {
    $url = get_theme_mod( "aries_social_{$platform}", '' );
    if ( $url ) {
        $social_links[ $platform ] = $url;
    }
}
?>
<footer id="site-footer" class="site-footer" role="contentinfo">

  <!-- ── Main footer grid ─────────────────────────────────────────────────── -->
  <div class="site-footer__main">
    <div class="site-footer__inner av-container">

      <div class="site-footer__grid">

        <!-- ── Brand column ──────────────────────────────────────────────── -->
        <div class="site-footer__brand">

          <!-- Logo / wordmark -->
          <a
            href="<?php echo esc_url( home_url( '/' ) ); ?>"
            class="footer-logo"
            aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) . ' — ' . __( 'Homepage', 'aries-victoria' ) ); ?>">
            <?php if ( has_custom_logo() ) :
              the_custom_logo();
            else : ?>
              <span class="footer-logo__text"><?php bloginfo( 'name' ); ?></span>
            <?php endif; ?>
          </a>

          <?php if ( $tagline ) : ?>
            <p class="site-footer__tagline">
              <?php echo wp_kses_post( $tagline ); ?>
            </p>
          <?php endif; ?>

          <!-- Social links -->
          <?php if ( ! empty( $social_links ) ) : ?>
            <div class="site-footer__social" aria-label="<?php esc_attr_e( 'Social media links', 'aries-victoria' ); ?>">
              <?php foreach ( $social_links as $platform => $url ) : ?>
                <a
                  href="<?php echo esc_url( $url ); ?>"
                  class="footer-social-link"
                  target="_blank"
                  rel="noopener noreferrer"
                  aria-label="<?php echo esc_attr( ucfirst( $platform ) ); ?>">
                  <?php aries_icon( "social-{$platform}", [ 'class' => 'icon icon--md' ] ); ?>
                </a>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

        </div><!-- /.site-footer__brand -->

        <!-- ── Navigation columns ────────────────────────────────────────── -->
        <?php
        // Three nav/widget columns
        $footer_cols = [
            1 => [ 'menu_location' => 'footer-col-1', 'widget_area' => 'footer-col-2' ],
            2 => [ 'menu_location' => 'footer-col-2', 'widget_area' => 'footer-col-3' ],
            3 => [ 'menu_location' => 'footer-col-3', 'widget_area' => 'footer-col-4' ],
        ];

        foreach ( $footer_cols as $col_num => $col ) :
        ?>
          <div class="site-footer__col site-footer__col--<?php echo esc_attr( $col_num ); ?>">
            <?php
            // Prefer widget area content; fall back to nav menu
            if ( is_active_sidebar( $col['widget_area'] ) ) {
                dynamic_sidebar( $col['widget_area'] );
            } elseif ( has_nav_menu( $col['menu_location'] ) ) {
                wp_nav_menu( [
                    'theme_location' => $col['menu_location'],
                    'container'      => false,
                    'menu_class'     => 'footer-nav__list',
                    'depth'          => 1,
                    'fallback_cb'    => false,
                    'items_wrap'     => '<nav class="footer-nav" aria-label="%2$s"><ul class="footer-nav__list" role="list">%3$s</ul></nav>',
                ] );
            }
            ?>
          </div>
        <?php endforeach; ?>

      </div><!-- /.site-footer__grid -->

    </div><!-- /.site-footer__inner -->
  </div><!-- /.site-footer__main -->

  <!-- ── Bottom bar ───────────────────────────────────────────────────────── -->
  <div class="site-footer__bottom">
    <div class="site-footer__bottom-inner av-container">

      <!-- Copyright -->
      <p class="site-footer__copyright">
        <?php echo wp_kses_post( $copyright ); ?>
      </p>

      <!-- Legal nav -->
      <?php if ( has_nav_menu( 'footer-legal' ) ) : ?>
        <nav class="footer-legal-nav" aria-label="<?php esc_attr_e( 'Legal navigation', 'aries-victoria' ); ?>">
          <?php wp_nav_menu( [
            'theme_location' => 'footer-legal',
            'container'      => false,
            'menu_class'     => 'footer-legal-nav__list',
            'depth'          => 1,
            'fallback_cb'    => false,
          ] ); ?>
        </nav>
      <?php endif; ?>

      <!-- Payment icons (filter to add/remove) -->
      <?php
      $payment_icons = apply_filters( 'aries_footer_payment_icons', [
          'visa', 'mastercard', 'amex', 'paypal', 'apple-pay', 'google-pay',
      ] );
      if ( ! empty( $payment_icons ) ) :
      ?>
        <div class="footer-payment-icons" aria-label="<?php esc_attr_e( 'Accepted payment methods', 'aries-victoria' ); ?>">
          <?php foreach ( $payment_icons as $icon ) : ?>
            <span class="footer-payment-icon" aria-label="<?php echo esc_attr( ucwords( str_replace( '-', ' ', $icon ) ) ); ?>">
              <?php aries_icon( "payment-{$icon}", [ 'class' => 'icon' ] ); ?>
            </span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

    </div><!-- /.site-footer__bottom-inner -->
  </div><!-- /.site-footer__bottom -->

</footer><!-- /#site-footer -->
