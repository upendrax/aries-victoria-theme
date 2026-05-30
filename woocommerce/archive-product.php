<?php
/**
 * Aries Victoria — Shop Archive Template
 * ──────────────────────────────────────────
 * Overrides WooCommerce's default archive-product.php.
 *
 * Layout:
 *   1. Shop header  — page title, category description, optional banner.
 *   2. Shop layout  — filter sidebar (inline push on desktop, drawer on mobile)
 *                     + main content area.
 *   3. Main content — toolbar + active filter chips + product grid + pagination.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

// Remove WooCommerce's default toolbar output — we render our own.
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count',    20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

get_header();

// ── Collect active-filter data once so toolbar + chips share it ──────────────
$color_attr  = apply_filters( 'aries_swatch_attribute', 'pa_color' );
$size_attr   = apply_filters( 'aries_size_attribute',   'pa_size' );
$color_key   = 'filter_' . str_replace( 'pa_', '', $color_attr );
$size_key    = 'filter_' . str_replace( 'pa_', '', $size_attr );

$active_colors = isset( $_GET[ $color_key ] )
    ? array_filter( array_map( 'sanitize_text_field', (array) $_GET[ $color_key ] ) )
    : [];
$active_sizes  = isset( $_GET[ $size_key ] )
    ? array_filter( array_map( 'sanitize_text_field', (array) $_GET[ $size_key ] ) )
    : [];
$instock_only  = ! empty( $_GET['instock_only'] ) && '1' === $_GET['instock_only'];
$has_price     = ! empty( $_GET['min_price'] ) || ! empty( $_GET['max_price'] );

$active_count  = count( $active_colors ) + count( $active_sizes )
               + ( $instock_only ? 1 : 0 ) + ( $has_price ? 1 : 0 );
?>

<main id="main-content" class="site-main" role="main">


  <!-- ─────────────────────────────────────────────────────────────────────────
   * SHOP HEADER
   * ───────────────────────────────────────────────────────────────────────── -->
  <section class="shop-header">
    <div class="av-container">

      <?php
      // Category banner image (WooCommerce category thumbnail)
      if ( is_product_category() ) :
        $term      = get_queried_object();
        $thumb_id  = get_term_meta( $term->term_id, 'thumbnail_id', true );
        if ( $thumb_id ) : ?>
          <div class="shop-header__banner" aria-hidden="true">
            <?php echo wp_get_attachment_image( $thumb_id, 'woocommerce_single', false, [
                'class' => 'shop-header__banner-img',
                'alt'   => '',
            ] ); ?>
          </div>
        <?php endif;
      endif;
      ?>

      <?php
      // Breadcrumb (WooCommerce)
      if ( function_exists( 'woocommerce_breadcrumb' ) ) :
        woocommerce_breadcrumb( [
            'wrap_before' => '<nav class="shop-header__breadcrumb woocommerce-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'aries-victoria' ) . '">',
            'wrap_after'  => '</nav>',
            'delimiter'   => '<span class="shop-header__breadcrumb-sep" aria-hidden="true">/</span>',
            'before'      => '',
            'after'       => '',
        ] );
      endif;
      ?>

      <h1 class="shop-header__title">
        <?php woocommerce_page_title(); ?>
      </h1>

      <?php
      // Category description
      if ( is_product_category() ) :
        $cat_desc = term_description();
        if ( $cat_desc ) : ?>
          <div class="shop-header__desc">
            <?php echo wp_kses_post( $cat_desc ); ?>
          </div>
        <?php endif;
      endif;
      ?>

    </div><!-- /.av-container -->
  </section><!-- /.shop-header -->


  <!-- ─────────────────────────────────────────────────────────────────────────
   * SHOP LAYOUT
   * ───────────────────────────────────────────────────────────────────────── -->
  <div class="av-container">
    <div class="shop-layout" data-shop-layout>

      <!-- ── Filter sidebar ────────────────────────────────────────────────── -->
      <?php aries_component( 'components/filter-panel', [
          'context'         => is_product_category() ? 'category' : 'shop',
          'show_categories' => ! is_product_category(),
      ] ); ?>


      <!-- ── Main content ───────────────────────────────────────────────────── -->
      <div class="shop-main" data-shop-main id="shop-main">

        <?php if ( woocommerce_product_loop() ) : ?>

          <!-- ── Toolbar ─────────────────────────────────────────────────── -->
          <div class="shop-toolbar" data-shop-toolbar>

            <div class="shop-toolbar__left">

              <!-- Filter toggle -->
              <button
                type="button"
                class="shop-toolbar__filter-btn"
                @click="$store.filters.toggle()"
                :aria-expanded="$store.filters.open.toString()"
                aria-controls="filter-panel"
                data-filter-trigger>
                <?php aries_icon( 'sliders', [ 'class' => 'icon icon--md' ] ); ?>
                <span class="shop-toolbar__filter-label">
                  <?php esc_html_e( 'Filter', 'aries-victoria' ); ?>
                  <?php if ( $active_count > 0 ) : ?>
                    <span
                      class="shop-toolbar__filter-count"
                      aria-label="<?php echo esc_attr( sprintf(
                          /* translators: %d = number of active filters */
                          _n( '%d active filter', '%d active filters', $active_count, 'aries-victoria' ),
                          $active_count
                      ) ); ?>">
                      (<?php echo esc_html( $active_count ); ?>)
                    </span>
                  <?php endif; ?>
                </span>
              </button>

              <!-- Result count -->
              <div class="shop-toolbar__count">
                <?php woocommerce_result_count(); ?>
              </div>

            </div><!-- /.shop-toolbar__left -->

            <div class="shop-toolbar__right">

              <!-- Grid density toggle (2-col ↔ 4-col) -->
              <div
                class="shop-toolbar__grid-toggle"
                data-grid-toggle
                role="group"
                aria-label="<?php esc_attr_e( 'Product grid view', 'aries-victoria' ); ?>">
                <button
                  type="button"
                  class="shop-toolbar__grid-btn"
                  data-grid-cols="2"
                  aria-label="<?php esc_attr_e( '2-column view', 'aries-victoria' ); ?>"
                  aria-pressed="false">
                  <?php aries_icon( 'grid-2', [ 'class' => 'icon icon--md' ] ); ?>
                </button>
                <button
                  type="button"
                  class="shop-toolbar__grid-btn is-active"
                  data-grid-cols="4"
                  aria-label="<?php esc_attr_e( '4-column view', 'aries-victoria' ); ?>"
                  aria-pressed="true">
                  <?php aries_icon( 'grid-4', [ 'class' => 'icon icon--md' ] ); ?>
                </button>
              </div><!-- /.shop-toolbar__grid-toggle -->

            </div><!-- /.shop-toolbar__right -->

          </div><!-- /.shop-toolbar -->


          <!-- ── Active filter chips ──────────────────────────────────────── -->
          <?php aries_render_active_filter_chips(
              $active_colors, $active_sizes,
              $instock_only,  $has_price,
              $color_key,     $size_key
          ); ?>


          <?php
          /**
           * woocommerce_before_shop_loop fires for third-party plugin hooks.
           * We've already removed woocommerce_result_count and
           * woocommerce_catalog_ordering (rendered above).
           */
          do_action( 'woocommerce_before_shop_loop' );

          woocommerce_product_loop_start();

          while ( have_posts() ) {
              the_post();
              do_action( 'woocommerce_shop_loop' );
              wc_get_template_part( 'content', 'product' );
          }

          woocommerce_product_loop_end();

          do_action( 'woocommerce_after_shop_loop' );

          // Pagination
          woocommerce_pagination();
          ?>

        <?php else : ?>

          <?php do_action( 'woocommerce_no_products_found' ); ?>

        <?php endif; ?>

      </div><!-- /#shop-main -->

    </div><!-- /.shop-layout -->
  </div><!-- /.av-container -->



</main><!-- /#main-content -->

<?php get_footer(); ?>
