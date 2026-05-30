<?php
/**
 * Aries Victoria — Cart Count Fragment
 * ──────────────────────────────────────
 * Targeted by WooCommerce cart fragments for live count updates.
 * The [data-cart-count] selector is used in aries_cart_fragments().
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$count = function_exists( 'WC' ) ? WC()->cart->get_cart_contents_count() : 0;
?>
<span
  data-cart-count
  class="cart-count<?php echo $count > 0 ? ' cart-count--visible' : ''; ?>"
  aria-label="<?php
    printf(
      /* translators: %d: cart item count */
      esc_attr( _n( '%d item in cart', '%d items in cart', $count, 'aries-victoria' ) ),
      $count
    );
  ?>">
  <?php echo $count > 0 ? absint( $count ) : ''; ?>
</span>
