<?php
/**
 * Aries Victoria — Breadcrumb Component
 * ─────────────────────────────────────────
 * Semantic <nav> breadcrumb. Accepts manual items
 * or auto-builds from WooCommerce breadcrumb data.
 *
 * Usage (manual):
 *   aries_component( 'components/breadcrumb', [
 *     'items' => [
 *       [ 'label' => 'Home',    'url' => '/' ],
 *       [ 'label' => 'Shop',    'url' => '/shop' ],
 *       [ 'label' => 'Jackets', 'url' => '' ], // empty url = current page
 *     ],
 *   ] );
 *
 * Usage (auto from WooCommerce):
 *   aries_component( 'components/breadcrumb' );
 *
 * @param array  $items  Manual breadcrumb items. Each: [ 'label', 'url' ].
 * @param string $class  Additional CSS classes.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$items       = aries_arg( $args, 'items', [] );
$extra_class = aries_arg( $args, 'class', '' );

// ── Auto-build from WooCommerce if no manual items ────────────────────────────
if ( empty( $items ) && function_exists( 'woocommerce_breadcrumb' ) ) {
    $wc_crumbs = wc_get_breadcrumb();

    foreach ( $wc_crumbs as $crumb ) {
        $items[] = [
            'label' => $crumb[0],
            'url'   => $crumb[1],
        ];
    }
}

// ── Fallback: Home + current page ─────────────────────────────────────────────
if ( empty( $items ) ) {
    $items[] = [ 'label' => __( 'Home', 'aries-victoria' ), 'url' => home_url( '/' ) ];
    $items[] = [ 'label' => get_the_title(), 'url' => '' ];
}

if ( count( $items ) <= 1 ) return; // No point showing a 1-item breadcrumb

$classes_str = implode( ' ', array_filter( [ 'breadcrumb', $extra_class ] ) );
$total = count( $items );
?>
<nav class="<?php echo esc_attr( $classes_str ); ?>" aria-label="<?php esc_attr_e( 'Breadcrumb', 'aries-victoria' ); ?>">
  <ol class="breadcrumb__list" itemscope itemtype="https://schema.org/BreadcrumbList">

    <?php foreach ( $items as $index => $item ) :
      $is_last  = ( $index === $total - 1 );
      $position = $index + 1;
      $label    = wp_strip_all_tags( $item['label'] ?? '' );
      $url      = $item['url'] ?? '';
    ?>

      <li
        class="breadcrumb__item<?php echo $is_last ? ' breadcrumb__item--current' : ''; ?>"
        itemprop="itemListElement"
        itemscope
        itemtype="https://schema.org/ListItem">

        <?php if ( $url && ! $is_last ) : ?>
          <a
            href="<?php echo esc_url( $url ); ?>"
            class="breadcrumb__link"
            itemprop="item">
            <span itemprop="name"><?php echo esc_html( $label ); ?></span>
          </a>
        <?php else : ?>
          <span
            class="breadcrumb__current"
            itemprop="name"
            aria-current="page">
            <?php echo esc_html( $label ); ?>
          </span>
        <?php endif; ?>

        <meta itemprop="position" content="<?php echo esc_attr( $position ); ?>">

        <?php if ( ! $is_last ) : ?>
          <span class="breadcrumb__sep" aria-hidden="true">/</span>
        <?php endif; ?>

      </li>

    <?php endforeach; ?>

  </ol>
</nav>
