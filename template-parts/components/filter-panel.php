<?php
/**
 * Aries Victoria — Filter Panel Component
 * ─────────────────────────────────────────
 * Off-canvas filter drawer. Renders all filter sections:
 * categories, price range, color swatches, size pills, availability.
 *
 * State is currently self-contained (local x-data).
 * When wired, replace with $store.filters or your chosen mechanism.
 *
 * @param string $args['context']            'shop'|'category'|'search'. Default 'shop'.
 * @param bool   $args['show_categories']    Show category filter. Default true.
 * @param bool   $args['show_price']         Show price range filter. Default true.
 * @param bool   $args['show_colors']        Show color swatch filter. Default true.
 * @param bool   $args['show_sizes']         Show size pill filter. Default true.
 * @param bool   $args['show_availability']  Show in-stock filter. Default true.
 * @param string $args['class']              Extra CSS classes on root element.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$context            = aries_arg( $args, 'context',            'shop' );
$show_categories    = (bool) aries_arg( $args, 'show_categories',   true );
$show_price         = (bool) aries_arg( $args, 'show_price',        true );
$show_colors        = (bool) aries_arg( $args, 'show_colors',       true );
$show_sizes         = (bool) aries_arg( $args, 'show_sizes',        true );
$show_availability  = (bool) aries_arg( $args, 'show_availability', true );
$extra_class        = aries_arg( $args, 'class', '' );


// ─────────────────────────────────────────────────────────────────────────────
// ACTIVE FILTER VALUES FROM URL
// ─────────────────────────────────────────────────────────────────────────────

$color_attr_slug = apply_filters( 'aries_swatch_attribute', 'pa_color' );
$size_attr_slug  = apply_filters( 'aries_size_attribute',   'pa_size' );

// Param keys (without [] — PHP receives arrays from name="filter_color[]")
$color_key = 'filter_' . str_replace( 'pa_', '', $color_attr_slug );
$size_key  = 'filter_' . str_replace( 'pa_', '', $size_attr_slug );

// Current filter values from URL — handle both array [] and scalar formats
$active_colors = isset( $_GET[ $color_key ] )
    ? array_filter( array_map( 'sanitize_text_field', (array) $_GET[ $color_key ] ) )
    : [];
$active_sizes  = isset( $_GET[ $size_key ] )
    ? array_filter( array_map( 'sanitize_text_field', (array) $_GET[ $size_key ] ) )
    : [];
$instock_only    = ! empty( $_GET['instock_only'] ) && '1' === $_GET['instock_only'];
$url_min_price   = isset( $_GET['min_price'] ) ? (float) $_GET['min_price'] : null;
$url_max_price   = isset( $_GET['max_price'] ) ? (float) $_GET['max_price'] : null;
$current_orderby = sanitize_text_field( $_GET['orderby'] ?? '' );

// Count active filters (for badge)
$active_count = 0;
if ( ! empty( $active_colors ) )           $active_count += count( $active_colors );
if ( ! empty( $active_sizes ) )            $active_count += count( $active_sizes );
if ( $instock_only )                       $active_count++;
if ( null !== $url_min_price || null !== $url_max_price ) $active_count++;


// ─────────────────────────────────────────────────────────────────────────────
// FORM ACTION URL
// ─────────────────────────────────────────────────────────────────────────────

if ( 'category' === $context && is_tax( 'product_cat' ) ) {
    $form_action = get_term_link( get_queried_object() );
} elseif ( function_exists( 'wc_get_page_permalink' ) ) {
    $form_action = wc_get_page_permalink( 'shop' );
} else {
    $form_action = home_url( '/' );
}

// Fallback to string on error
if ( is_wp_error( $form_action ) ) {
    $form_action = home_url( '/' );
}


// ─────────────────────────────────────────────────────────────────────────────
// CATEGORIES
// ─────────────────────────────────────────────────────────────────────────────

$categories      = [];
$current_cat_id  = 0;

if ( $show_categories ) {
    $categories = get_terms( [
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'parent'     => 0,
        'orderby'    => 'name',
    ] );

    if ( is_wp_error( $categories ) ) $categories = [];

    if ( is_tax( 'product_cat' ) ) {
        $current_cat_id = get_queried_object_id();
    }
}


// ─────────────────────────────────────────────────────────────────────────────
// PRICE RANGE
// ─────────────────────────────────────────────────────────────────────────────

$abs_min_price = 0;
$abs_max_price = 1000;

if ( $show_price && function_exists( 'WC' ) ) {
    global $wpdb;

    // Get the absolute min/max prices from published products
    $prices = $wpdb->get_row(
        "SELECT MIN( CAST( meta_value AS DECIMAL(10,2) ) ) AS min_price,
                MAX( CAST( meta_value AS DECIMAL(10,2) ) ) AS max_price
         FROM {$wpdb->postmeta} pm
         INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
         WHERE pm.meta_key  = '_price'
           AND pm.meta_value != ''
           AND p.post_status = 'publish'
           AND p.post_type   = 'product'"
    );

    if ( $prices ) {
        $abs_min_price = (int) floor( (float) $prices->min_price );
        $abs_max_price = (int) ceil( (float) $prices->max_price );
    }

    // Cache buster for heavy sites — wrap in transient
    $abs_max_price = (int) apply_filters( 'aries_filter_max_price', $abs_max_price );
}

$current_min_price = $url_min_price ?? $abs_min_price;
$current_max_price = $url_max_price ?? $abs_max_price;

// Percentages for the visual range fill
$price_range       = max( 1, $abs_max_price - $abs_min_price );
$pct_min           = round( ( ( $current_min_price - $abs_min_price ) / $price_range ) * 100, 2 );
$pct_max           = round( ( ( $current_max_price - $abs_min_price ) / $price_range ) * 100, 2 );


// ─────────────────────────────────────────────────────────────────────────────
// COLOR SWATCHES
// ─────────────────────────────────────────────────────────────────────────────

$color_terms = [];
if ( $show_colors ) {
    $color_terms = get_terms( [
        'taxonomy'   => $color_attr_slug,
        'hide_empty' => true,
        'orderby'    => 'name',
    ] );
    if ( is_wp_error( $color_terms ) ) $color_terms = [];
}


// ─────────────────────────────────────────────────────────────────────────────
// SIZE OPTIONS
// ─────────────────────────────────────────────────────────────────────────────

$size_terms = [];
if ( $show_sizes ) {
    $size_terms = get_terms( [
        'taxonomy'   => $size_attr_slug,
        'hide_empty' => true,
        'orderby'    => 'menu_order',
        'order'      => 'ASC',
    ] );
    if ( is_wp_error( $size_terms ) ) $size_terms = [];
}


// ─────────────────────────────────────────────────────────────────────────────
// CLEAR URL (removes all filter params, preserves category / shop path)
// ─────────────────────────────────────────────────────────────────────────────

$clear_url = remove_query_arg(
    [ 'min_price', 'max_price', 'instock_only', $color_key, $size_key, 'paged' ],
    $form_action
);

?>

<!-- ── Backdrop (mobile / tablet only — CSS hides it on desktop) ─────────── -->
<div
  class="filter-panel-backdrop"
  :class="{ 'is-visible': $store.filters.open }"
  @click="$store.filters.close()"
  aria-hidden="true">
</div>

<!-- ── Panel ─────────────────────────────────────────────────────────────── -->
<!--
  role="region" works for both mobile (drawer) and desktop (inline sidebar).
  Transitions are CSS-class-driven — no x-show / x-transition so the element
  stays in the document flow on desktop (required for the push-layout effect).
-->
<aside
  id="filter-panel"
  class="filter-panel<?php echo $extra_class ? ' ' . esc_attr( $extra_class ) : ''; ?>"
  role="region"
  aria-label="<?php esc_attr_e( 'Product filters', 'aries-victoria' ); ?>"
  data-filter-panel
  data-context="<?php echo esc_attr( $context ); ?>"
  :class="{ 'is-open': $store.filters.open }"
  :aria-hidden="(!$store.filters.open).toString()"
  @keydown.escape.window="$store.filters.close()"
  x-cloak>

  <!-- ── Inner wrapper (carries fixed width on desktop during width animation) -->
  <div class="filter-panel__inner">

  <!-- ── Panel header ──────────────────────────────────────────────────── -->
  <div class="filter-panel__header">
    <div class="filter-panel__title-row">
      <h2 class="filter-panel__title">
        <?php esc_html_e( 'Filters', 'aries-victoria' ); ?>
      </h2>
      <?php if ( $active_count > 0 ) : ?>
        <span class="filter-panel__active-count" aria-label="<?php echo esc_attr( sprintf( __( '%d active filters', 'aries-victoria' ), $active_count ) ); ?>">
          <?php echo esc_html( $active_count ); ?>
        </span>
      <?php endif; ?>
    </div>
  </div><!-- /.filter-panel__header -->


  <!-- ── Scrollable body ───────────────────────────────────────────────── -->
  <div class="filter-panel__body">

    <form
      id="filter-form"
      class="filter-form"
      method="get"
      action="<?php echo esc_url( $form_action ); ?>"
      data-filter-form>

      <!-- ── Sort by ───────────────────────────────────────────────────── -->
      <?php
      $sort_options = apply_filters( 'aries_filter_sort_options', [
          ''           => __( 'Default',             'aries-victoria' ),
          'popularity' => __( 'Most Popular',        'aries-victoria' ),
          'rating'     => __( 'Top Rated',           'aries-victoria' ),
          'date'       => __( 'Newest',              'aries-victoria' ),
          'price'      => __( 'Price: Low to High',  'aries-victoria' ),
          'price-desc' => __( 'Price: High to Low',  'aries-victoria' ),
      ] );
      ?>
      <div class="filter-section" x-data="{ open: true }">
        <button
          type="button"
          class="filter-section__toggle"
          :aria-expanded="open.toString()"
          @click="open = !open"
          aria-controls="filter-section-sort">
          <span><?php esc_html_e( 'Sort By', 'aries-victoria' ); ?></span>
          <span class="filter-section__chevron" :class="{ 'is-open': open }" aria-hidden="true">
            <?php aries_icon( 'chevron-down', [ 'class' => 'icon icon--sm' ] ); ?>
          </span>
        </button>

        <div id="filter-section-sort" class="filter-section__content" x-show="open" x-collapse>
          <div class="filter-sort-list" role="group" aria-label="<?php esc_attr_e( 'Sort by', 'aries-victoria' ); ?>">
            <?php foreach ( $sort_options as $value => $label ) :
              $id = 'sort-' . ( $value ?: 'default' );
            ?>
              <label class="radio-label filter-sort-option" for="<?php echo esc_attr( $id ); ?>">
                <input
                  type="radio"
                  id="<?php echo esc_attr( $id ); ?>"
                  name="orderby"
                  value="<?php echo esc_attr( $value ); ?>"
                  class="radio-input sr-only"
                  <?php checked( $current_orderby, $value ); ?>>
                <span class="radio-indicator" aria-hidden="true"></span>
                <span class="radio-label__text"><?php echo esc_html( $label ); ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        </div><!-- /#filter-section-sort -->
      </div><!-- /.filter-section -->


      <?php
      // ── Categories ────────────────────────────────────────────────────
      if ( $show_categories && ! empty( $categories ) ) : ?>

        <div class="filter-section" x-data="{ open: true }">
          <button
            type="button"
            class="filter-section__toggle"
            :aria-expanded="open.toString()"
            @click="open = !open"
            aria-controls="filter-section-categories">
            <span><?php esc_html_e( 'Category', 'aries-victoria' ); ?></span>
            <span class="filter-section__chevron" :class="{ 'is-open': open }" aria-hidden="true">
              <?php aries_icon( 'chevron-down', [ 'class' => 'icon icon--sm' ] ); ?>
            </span>
          </button>

          <div id="filter-section-categories" class="filter-section__content" x-show="open" x-collapse>
            <ul class="filter-category-list" role="list">

              <!-- All products link -->
              <li class="filter-category-item<?php echo 0 === $current_cat_id ? ' is-active' : ''; ?>">
                <a
                  href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>"
                  class="filter-category-link"
                  <?php echo 0 === $current_cat_id ? 'aria-current="page"' : ''; ?>>
                  <?php esc_html_e( 'All', 'aries-victoria' ); ?>
                </a>
              </li>

              <?php foreach ( $categories as $cat ) :
                $is_active = ( (int) $cat->term_id === $current_cat_id );
                $cat_url   = get_term_link( $cat );
                if ( is_wp_error( $cat_url ) ) continue;
              ?>
                <li class="filter-category-item<?php echo $is_active ? ' is-active' : ''; ?>">
                  <a
                    href="<?php echo esc_url( $cat_url ); ?>"
                    class="filter-category-link"
                    <?php echo $is_active ? 'aria-current="page"' : ''; ?>>
                    <?php echo esc_html( $cat->name ); ?>
                    <span class="filter-category-count" aria-hidden="true">
                      (<?php echo esc_html( $cat->count ); ?>)
                    </span>
                  </a>
                </li>
              <?php endforeach; ?>

            </ul>
          </div><!-- /#filter-section-categories -->
        </div><!-- /.filter-section -->

      <?php endif; // categories


      // ── Price range ───────────────────────────────────────────────────
      if ( $show_price && $abs_max_price > $abs_min_price ) : ?>

        <div
          class="filter-section"
          x-data="{
            open:    true,
            minVal:  <?php echo (int) $current_min_price; ?>,
            maxVal:  <?php echo (int) $current_max_price; ?>,
            absMin:  <?php echo (int) $abs_min_price; ?>,
            absMax:  <?php echo (int) $abs_max_price; ?>,
            get pctMin() { return Math.round(((this.minVal - this.absMin) / (this.absMax - this.absMin)) * 100); },
            get pctMax() { return Math.round(((this.maxVal - this.absMin) / (this.absMax - this.absMin)) * 100); },
            clampMin() { this.minVal = Math.min(Math.max(this.minVal, this.absMin), this.maxVal - 1); },
            clampMax() { this.maxVal = Math.max(Math.min(this.maxVal, this.absMax), this.minVal + 1); },
          }">

          <button
            type="button"
            class="filter-section__toggle"
            :aria-expanded="open.toString()"
            @click="open = !open"
            aria-controls="filter-section-price">
            <span><?php esc_html_e( 'Price', 'aries-victoria' ); ?></span>
            <span class="filter-section__chevron" :class="{ 'is-open': open }" aria-hidden="true">
              <?php aries_icon( 'chevron-down', [ 'class' => 'icon icon--sm' ] ); ?>
            </span>
          </button>

          <div id="filter-section-price" class="filter-section__content" x-show="open" x-collapse>

            <!-- Visual range track -->
            <div
              class="price-range-track"
              :style="`--fill-left: ${pctMin}%; --fill-right: ${pctMax}%;`"
              aria-hidden="true">
              <div class="price-range-fill"></div>
            </div>

            <!-- Min / Max inputs -->
            <div class="price-range-inputs">
              <div class="price-range-input-wrap">
                <label for="filter-price-min" class="price-range-label">
                  <?php echo esc_html( get_woocommerce_currency_symbol() ); ?>
                </label>
                <input
                  type="number"
                  id="filter-price-min"
                  name="min_price"
                  class="price-range-input"
                  :value="minVal"
                  :min="absMin"
                  :max="maxVal - 1"
                  @input="minVal = parseInt($event.target.value) || absMin; clampMin()"
                  @blur="clampMin()"
                  aria-label="<?php esc_attr_e( 'Minimum price', 'aries-victoria' ); ?>">
              </div>
              <span class="price-range-sep" aria-hidden="true">–</span>
              <div class="price-range-input-wrap">
                <label for="filter-price-max" class="price-range-label">
                  <?php echo esc_html( get_woocommerce_currency_symbol() ); ?>
                </label>
                <input
                  type="number"
                  id="filter-price-max"
                  name="max_price"
                  class="price-range-input"
                  :value="maxVal"
                  :min="minVal + 1"
                  :max="absMax"
                  @input="maxVal = parseInt($event.target.value) || absMax; clampMax()"
                  @blur="clampMax()"
                  aria-label="<?php esc_attr_e( 'Maximum price', 'aries-victoria' ); ?>">
              </div>
            </div>

          </div><!-- /#filter-section-price -->
        </div><!-- /.filter-section -->

      <?php endif; // price


      // ── Colors ────────────────────────────────────────────────────────
      if ( $show_colors && ! empty( $color_terms ) ) :
        $color_input_name = 'filter_' . str_replace( 'pa_', '', $color_attr_slug );
      ?>

        <div class="filter-section" x-data="{ open: true }">
          <button
            type="button"
            class="filter-section__toggle"
            :aria-expanded="open.toString()"
            @click="open = !open"
            aria-controls="filter-section-colors">
            <span><?php esc_html_e( 'Color', 'aries-victoria' ); ?></span>
            <?php if ( ! empty( $active_colors ) ) : ?>
              <span class="filter-section__active-dot" aria-hidden="true"></span>
            <?php endif; ?>
            <span class="filter-section__chevron" :class="{ 'is-open': open }" aria-hidden="true">
              <?php aries_icon( 'chevron-down', [ 'class' => 'icon icon--sm' ] ); ?>
            </span>
          </button>

          <div id="filter-section-colors" class="filter-section__content" x-show="open" x-collapse>
            <div
              class="filter-swatches"
              role="group"
              aria-label="<?php esc_attr_e( 'Filter by color', 'aries-victoria' ); ?>">

              <?php foreach ( $color_terms as $term ) :
                $is_active = in_array( $term->slug, $active_colors, true );
                $color_hex = get_term_meta( $term->term_id, 'swatch_color', true )
                          ?: '#' . substr( md5( $term->slug ), 0, 6 );
              ?>
                <label
                  class="filter-swatch<?php echo $is_active ? ' is-active' : ''; ?>"
                  style="--swatch-color: <?php echo esc_attr( $color_hex ); ?>;"
                  title="<?php echo esc_attr( $term->name ); ?>">
                  <input
                    type="checkbox"
                    name="<?php echo esc_attr( $color_input_name ); ?>[]"
                    value="<?php echo esc_attr( $term->slug ); ?>"
                    class="sr-only"
                    <?php checked( $is_active ); ?>
                    data-filter-checkbox>
                  <span class="filter-swatch__circle" aria-hidden="true"></span>
                  <span class="sr-only"><?php echo esc_html( $term->name ); ?></span>
                </label>
              <?php endforeach; ?>

            </div>
          </div><!-- /#filter-section-colors -->
        </div><!-- /.filter-section -->

      <?php endif; // colors


      // ── Sizes ──────────────────────────────────────────────────────────
      if ( $show_sizes && ! empty( $size_terms ) ) :
        $size_input_name = 'filter_' . str_replace( 'pa_', '', $size_attr_slug );
      ?>

        <div class="filter-section" x-data="{ open: true }">
          <button
            type="button"
            class="filter-section__toggle"
            :aria-expanded="open.toString()"
            @click="open = !open"
            aria-controls="filter-section-sizes">
            <span><?php esc_html_e( 'Size', 'aries-victoria' ); ?></span>
            <?php if ( ! empty( $active_sizes ) ) : ?>
              <span class="filter-section__active-dot" aria-hidden="true"></span>
            <?php endif; ?>
            <span class="filter-section__chevron" :class="{ 'is-open': open }" aria-hidden="true">
              <?php aries_icon( 'chevron-down', [ 'class' => 'icon icon--sm' ] ); ?>
            </span>
          </button>

          <div id="filter-section-sizes" class="filter-section__content" x-show="open" x-collapse>
            <div
              class="filter-sizes"
              role="group"
              aria-label="<?php esc_attr_e( 'Filter by size', 'aries-victoria' ); ?>">

              <?php foreach ( $size_terms as $term ) :
                $is_active = in_array( $term->slug, $active_sizes, true );
              ?>
                <label class="filter-size-pill<?php echo $is_active ? ' is-active' : ''; ?>">
                  <input
                    type="checkbox"
                    name="<?php echo esc_attr( $size_input_name ); ?>[]"
                    value="<?php echo esc_attr( $term->slug ); ?>"
                    class="sr-only"
                    <?php checked( $is_active ); ?>
                    data-filter-checkbox>
                  <span class="filter-size-pill__label">
                    <?php echo esc_html( strtoupper( $term->name ) ); ?>
                  </span>
                </label>
              <?php endforeach; ?>

            </div>
          </div><!-- /#filter-section-sizes -->
        </div><!-- /.filter-section -->

      <?php endif; // sizes


      // ── Availability ──────────────────────────────────────────────────
      if ( $show_availability ) : ?>

        <div class="filter-section" x-data="{ open: true }">
          <button
            type="button"
            class="filter-section__toggle"
            :aria-expanded="open.toString()"
            @click="open = !open"
            aria-controls="filter-section-availability">
            <span><?php esc_html_e( 'Availability', 'aries-victoria' ); ?></span>
            <span class="filter-section__chevron" :class="{ 'is-open': open }" aria-hidden="true">
              <?php aries_icon( 'chevron-down', [ 'class' => 'icon icon--sm' ] ); ?>
            </span>
          </button>

          <div id="filter-section-availability" class="filter-section__content" x-show="open" x-collapse>
            <label class="filter-availability">
              <input
                type="checkbox"
                name="instock_only"
                value="1"
                class="sr-only"
                <?php checked( $instock_only ); ?>
                data-filter-checkbox>
              <span class="filter-availability__track" role="switch" aria-checked="<?php echo esc_attr( $instock_only ? 'true' : 'false' ); ?>">
                <span class="filter-availability__thumb" aria-hidden="true"></span>
              </span>
              <span class="filter-availability__label">
                <?php esc_html_e( 'In Stock Only', 'aries-victoria' ); ?>
              </span>
            </label>
          </div><!-- /#filter-section-availability -->
        </div><!-- /.filter-section -->

      <?php endif; // availability ?>

    </form><!-- /#filter-form -->

  </div><!-- /.filter-panel__body -->



  </div><!-- /.filter-panel__inner -->

</aside><!-- /#filter-panel -->
