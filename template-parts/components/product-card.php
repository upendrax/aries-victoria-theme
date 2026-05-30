<?php
/**
 * Aries Victoria — Product Card Component
 * ─────────────────────────────────────────
 * Clean, minimal product card for shop loops, related products,
 * upsells, and featured sections.
 *
 * Includes:
 *   - Primary image + secondary hover crossfade
 *   - Priority-based badge (Sold Out → % Off → Sale → New → Featured)
 *   - Color swatches with JS image swap
 *   - Product name
 *   - Price (regular / sale / range / free — via price component)
 *
 * @param WC_Product  $args['product']        Required. The product object.
 * @param bool        $args['show_swatches']  Render color swatches. Default true.
 * @param string      $args['image_ratio']    'portrait'|'square'|'landscape'. Default 'portrait'.
 * @param string      $args['context']        'shop'|'related'|'upsell'|'featured'. Default 'shop'.
 * @param string      $args['class']          Extra CSS classes on the <article>.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

// ── Bail early if no product ──────────────────────────────────────────────────
// Fall back to the WooCommerce global $product when args aren't injected
// (older WP or contexts that don't pass args through get_template_part).
if ( ! isset( $args ) || ! is_array( $args ) ) $args = [];
$product = $args['product'] ?? null;
if ( ! $product instanceof WC_Product ) {
    global $product; // fallback for contexts that don't pass args
}
if ( ! $product instanceof WC_Product ) return;

$show_swatches = (bool) ( $args['show_swatches'] ?? true );
$image_ratio   = aries_arg( $args, 'image_ratio', 'portrait' );
$context       = aries_arg( $args, 'context',     'shop' );
$extra_class   = aries_arg( $args, 'class',        '' );

$product_id   = $product->get_id();
$product_url  = $product->get_permalink();
$product_name = $product->get_name();


// ── Images ────────────────────────────────────────────────────────────────────

$primary_id   = $product->get_image_id();
$gallery_ids  = $product->get_gallery_image_ids();
$secondary_id = ! empty( $gallery_ids ) ? $gallery_ids[0] : null;

// Primary
if ( $primary_id ) {
    $primary_src    = wp_get_attachment_image_url( $primary_id, 'av-product-card' );
    $primary_srcset = wp_get_attachment_image_srcset( $primary_id, 'av-product-card' );
    $primary_alt    = trim( strip_tags( get_post_meta( $primary_id, '_wp_attachment_image_alt', true ) ) );
} else {
    $primary_src    = wc_placeholder_img_src( 'av-product-card' );
    $primary_srcset = '';
    $primary_alt    = '';
}
if ( ! $primary_alt ) $primary_alt = $product_name;

// Secondary (hover)
$secondary_src    = null;
$secondary_srcset = null;
if ( $secondary_id ) {
    $secondary_src    = wp_get_attachment_image_url( $secondary_id, 'av-product-card' );
    $secondary_srcset = wp_get_attachment_image_srcset( $secondary_id, 'av-product-card' );
}


// ── Badge — one badge at a time, priority order ───────────────────────────────

$badge_text    = '';
$badge_variant = 'neutral';

if ( ! $product->is_in_stock() ) {
    // Priority 1: Sold out
    $badge_text    = __( 'Sold Out', 'aries-victoria' );
    $badge_variant = 'neutral';

} elseif ( $product->is_on_sale() ) {
    // Priority 2: Sale — show percentage for simple products
    if ( 'simple' === $product->get_type() ) {
        $regular = (float) $product->get_regular_price();
        $sale    = (float) $product->get_price();
        if ( $regular > 0 && $sale > 0 && $regular > $sale ) {
            $pct           = round( ( ( $regular - $sale ) / $regular ) * 100 );
            $badge_text    = "-{$pct}%";
        } else {
            $badge_text    = __( 'Sale', 'aries-victoria' );
        }
    } else {
        // Variable, grouped — can't reliably compute a single %
        $badge_text = __( 'Sale', 'aries-victoria' );
    }
    $badge_variant = 'error';

} else {
    // Priority 3: New (published within N days)
    $new_days  = (int) apply_filters( 'aries_new_product_days', 30 );
    $date_obj  = $product->get_date_created();
    if ( $date_obj && $date_obj->getTimestamp() > strtotime( "-{$new_days} days" ) ) {
        $badge_text    = __( 'New', 'aries-victoria' );
        $badge_variant = 'info';
    } elseif ( $product->is_featured() ) {
        // Priority 4: Featured
        $badge_text    = __( 'Featured', 'aries-victoria' );
        $badge_variant = 'primary';
    }
}

// Allow overriding via filter
$badge_text    = apply_filters( 'aries_product_card_badge_text',    $badge_text,    $product, $context );
$badge_variant = apply_filters( 'aries_product_card_badge_variant', $badge_variant, $product, $context );


// ── Color Swatches ────────────────────────────────────────────────────────────

$swatches         = [];
$variation_images = [];

if ( $show_swatches && 'variable' === $product->get_type() ) {

    $color_attr = apply_filters( 'aries_swatch_attribute', 'pa_color' );
    $all_attrs  = $product->get_variation_attributes();

    if ( isset( $all_attrs[ $color_attr ] ) ) {

        $terms = get_terms( [
            'taxonomy'   => $color_attr,
            'slug'       => $all_attrs[ $color_attr ],
            'hide_empty' => false,
            'orderby'    => 'name',
        ] );

        if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
            // Load available variations once — used to find per-color images
            $available_variations = $product->get_available_variations( 'array' );

            foreach ( $terms as $term ) {
                // Find the first variation that matches this color
                $img_src    = $primary_src;
                $img_srcset = $primary_srcset;

                foreach ( $available_variations as $var_data ) {
                    $attr_key   = 'attribute_' . $color_attr;
                    $term_value = $var_data['attributes'][ $attr_key ] ?? '';

                    // Empty string means "Any" — matches all
                    if ( '' === $term_value || $term_value === $term->slug ) {
                        if ( ! empty( $var_data['image']['url'] ) ) {
                            $img_src    = $var_data['image']['url'];
                            $img_srcset = $var_data['image']['srcset'] ?? '';
                        }
                        break;
                    }
                }

                // Swatch colour — stored as term meta `swatch_color` (hex)
                $color_hex = get_term_meta( $term->term_id, 'swatch_color', true );
                if ( ! $color_hex ) {
                    // Deterministic fallback using the slug so it stays consistent
                    $color_hex = '#' . substr( md5( $term->slug ), 0, 6 );
                }

                $swatches[] = [
                    'slug'    => $term->slug,
                    'label'   => $term->name,
                    'color'   => sanitize_hex_color( $color_hex ) ?: $color_hex,
                    'img_src'    => $img_src,
                    'img_srcset' => $img_srcset,
                    'img_alt'    => $product_name . ' — ' . $term->name,
                ];
            }
        }
    }
}

$max_swatches      = (int) apply_filters( 'aries_product_card_max_swatches', 5 );
$swatch_overflow   = max( 0, count( $swatches ) - $max_swatches );
$visible_swatches  = array_slice( $swatches, 0, $max_swatches );


// ── Card classes ──────────────────────────────────────────────────────────────

$card_classes = array_filter( [
    'product-card',
    'product-card--ratio-' . esc_attr( $image_ratio ),
    'product-card--ctx-' . esc_attr( $context ),
    ! $product->is_in_stock()  ? 'product-card--sold-out'  : '',
    $secondary_src             ? 'product-card--has-alt-img' : '',
    ! empty( $visible_swatches ) ? 'product-card--has-swatches' : '',
    $extra_class,
] );

?>
<article
  class="<?php echo esc_attr( implode( ' ', $card_classes ) ); ?>"
  data-product-card
  data-product-id="<?php echo esc_attr( $product_id ); ?>">

  <!-- ── Image link ──────────────────────────────────────────────────────── -->
  <a
    href="<?php echo esc_url( $product_url ); ?>"
    class="product-card__image-link"
    aria-label="<?php echo esc_attr( $product_name ); ?>"
    tabindex="-1"
    aria-hidden="true">

    <div class="product-card__image-wrap">

      <!-- Primary image -->
      <img
        src="<?php echo esc_url( $primary_src ); ?>"
        <?php if ( $primary_srcset ) : ?>
          srcset="<?php echo esc_attr( $primary_srcset ); ?>"
          sizes="(max-width: 479px) calc(50vw - 28px),
                 (max-width: 767px) calc(50vw - 40px),
                 (max-width: 1023px) calc(33.333vw - 40px),
                 280px"
        <?php endif; ?>
        alt="<?php echo esc_attr( $primary_alt ); ?>"
        class="product-card__img product-card__img--primary"
        width="600"
        height="800"
        loading="lazy"
        decoding="async"
        data-card-primary-img>

      <!-- Secondary / hover image -->
      <?php if ( $secondary_src ) : ?>
        <img
          src="<?php echo esc_url( $secondary_src ); ?>"
          <?php if ( $secondary_srcset ) : ?>
            srcset="<?php echo esc_attr( $secondary_srcset ); ?>"
            sizes="(max-width: 479px) calc(50vw - 28px),
                   (max-width: 767px) calc(50vw - 40px),
                   (max-width: 1023px) calc(33.333vw - 40px),
                   280px"
          <?php endif; ?>
          alt=""
          class="product-card__img product-card__img--secondary"
          width="600"
          height="800"
          loading="lazy"
          decoding="async"
          aria-hidden="true">
      <?php endif; ?>

    </div><!-- /.product-card__image-wrap -->

    <!-- Badge -->
    <?php if ( $badge_text ) : ?>
      <div class="product-card__badge" aria-hidden="true">
        <?php aries_component( 'components/badge', [
          'label'   => $badge_text,
          'variant' => $badge_variant,
          'size'    => 'sm',
        ] ); ?>
      </div>
    <?php endif; ?>

  </a><!-- /.product-card__image-link -->


  <!-- ── Info ────────────────────────────────────────────────────────────── -->
  <div class="product-card__info">

    <!-- Color swatches -->
    <?php if ( ! empty( $visible_swatches ) ) : ?>
      <div
        class="product-card__swatches"
        role="group"
        aria-label="<?php esc_attr_e( 'Available colors', 'aries-victoria' ); ?>">

        <?php foreach ( $visible_swatches as $swatch ) : ?>
          <button
            type="button"
            class="product-card__swatch"
            style="--swatch-color: <?php echo esc_attr( $swatch['color'] ); ?>;"
            aria-label="<?php echo esc_attr( sprintf( __( 'Color: %s', 'aries-victoria' ), $swatch['label'] ) ); ?>"
            aria-pressed="false"
            data-swatch-value="<?php echo esc_attr( $swatch['slug'] ); ?>"
            data-swatch-src="<?php echo esc_url( $swatch['img_src'] ); ?>"
            data-swatch-srcset="<?php echo esc_attr( $swatch['img_srcset'] ); ?>"
            data-swatch-alt="<?php echo esc_attr( $swatch['img_alt'] ); ?>">
          </button>
        <?php endforeach; ?>

        <?php if ( $swatch_overflow > 0 ) : ?>
          <span
            class="product-card__swatch-overflow"
            aria-label="<?php echo esc_attr( sprintf( __( '%d more colors', 'aries-victoria' ), $swatch_overflow ) ); ?>">
            +<?php echo esc_html( $swatch_overflow ); ?>
          </span>
        <?php endif; ?>

      </div><!-- /.product-card__swatches -->
    <?php endif; ?>

    <!-- Product name -->
    <a
      href="<?php echo esc_url( $product_url ); ?>"
      class="product-card__name">
      <?php echo esc_html( $product_name ); ?>
    </a>

    <!-- Price -->
    <div class="product-card__price">
      <?php aries_component( 'components/price', [ 'product' => $product ] ); ?>
    </div>

  </div><!-- /.product-card__info -->

</article>
