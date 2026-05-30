<?php
/**
 * Aries Victoria — Price Component
 * ───────────────────────────────────
 * Renders product pricing in all states:
 * regular, on-sale, price range, and free.
 *
 * Can accept a WC_Product object or raw price values.
 *
 * Usage with WC_Product:
 *   aries_component( 'components/price', [
 *     'product' => $product,
 *   ] );
 *
 * Usage with raw values:
 *   aries_component( 'components/price', [
 *     'regular' => 89.00,
 *     'sale'    => 59.00,
 *   ] );
 *
 * @param WC_Product|null $product    WooCommerce product object.
 * @param float|null      $regular    Regular price (raw float). Used if $product absent.
 * @param float|null      $sale       Sale price (raw float).
 * @param float|null      $range_min  Min price for variable products.
 * @param float|null      $range_max  Max price for variable products.
 * @param string          $size       'sm' | 'md' | 'lg'. Default: 'md'.
 * @param string          $class      Additional CSS classes.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$product   = aries_arg( $args, 'product',   null );
$regular   = aries_arg( $args, 'regular',   null );
$sale      = aries_arg( $args, 'sale',      null );
$range_min = aries_arg( $args, 'range_min', null );
$range_max = aries_arg( $args, 'range_max', null );
$size      = aries_arg( $args, 'size',      'md' );
$class     = aries_arg( $args, 'class',     '' );

// ── Resolve from WC_Product ───────────────────────────────────────────────────
if ( $product instanceof WC_Product ) {

    if ( $product->is_type( 'variable' ) ) {
        $min_price = (float) $product->get_variation_price( 'min', true );
        $max_price = (float) $product->get_variation_price( 'max', true );
        $range_min = $min_price;
        $range_max = $max_price !== $min_price ? $max_price : null;
    } else {
        $regular = (float) $product->get_regular_price();
        $sale    = $product->is_on_sale() ? (float) $product->get_sale_price() : null;
    }
}

// ── Determine display mode ────────────────────────────────────────────────────
$is_range   = null !== $range_min;
$is_on_sale = null !== $sale && $sale < $regular;
$is_free    = ( ! $is_range && $regular === 0.0 ) || ( $is_range && $range_min === 0.0 );

// ── Build classes ─────────────────────────────────────────────────────────────
$classes = array_filter( [
    'price',
    "price--{$size}",
    $is_on_sale ? 'price--sale'  : '',
    $is_range   ? 'price--range' : '',
    $is_free    ? 'price--free'  : '',
    $class,
] );
?>
<span
  class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
  aria-label="<?php
    if ( $is_free ) {
        esc_attr_e( 'Free', 'aries-victoria' );
    } elseif ( $is_range ) {
        printf(
            /* translators: 1: min price, 2: max price */
            esc_attr__( 'Price from %1$s to %2$s', 'aries-victoria' ),
            strip_tags( wc_price( $range_min ) ),
            strip_tags( $range_max ? wc_price( $range_max ) : wc_price( $range_min ) )
        );
    } elseif ( $is_on_sale ) {
        printf(
            /* translators: 1: sale price, 2: regular price */
            esc_attr__( 'Sale price %1$s, was %2$s', 'aries-victoria' ),
            strip_tags( wc_price( $sale ) ),
            strip_tags( wc_price( $regular ) )
        );
    } else {
        echo strip_tags( wc_price( $regular ) );
    }
  ?>">

  <?php if ( $is_free ) : ?>
    <span class="price__amount price__amount--free">
      <?php esc_html_e( 'Free', 'aries-victoria' ); ?>
    </span>

  <?php elseif ( $is_range ) : ?>
    <span class="price__amount">
      <?php echo wc_price( $range_min ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    </span>
    <?php if ( $range_max ) : ?>
      <span class="price__range-sep" aria-hidden="true">–</span>
      <span class="price__amount">
        <?php echo wc_price( $range_max ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
      </span>
    <?php endif; ?>

  <?php elseif ( $is_on_sale ) : ?>
    <span class="price__amount price__amount--sale">
      <?php echo wc_price( $sale ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    </span>
    <del class="price__amount price__amount--was" aria-hidden="true">
      <?php echo wc_price( $regular ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    </del>

  <?php else : ?>
    <span class="price__amount">
      <?php echo wc_price( $regular ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    </span>

  <?php endif; ?>

</span>
