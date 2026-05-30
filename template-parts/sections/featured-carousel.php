<?php
/**
 * Aries Victoria — Featured Products Carousel
 * ─────────────────────────────────────────────
 * Horizontal Swiper carousel showing WooCommerce featured products.
 * 4 full cards visible on desktop; the 5th card is intentionally
 * partially visible to indicate scrollability.
 *
 * Products are queried via the 'featured' product_visibility term —
 * mark products as Featured from the WooCommerce product edit screen.
 *
 * Content sourced from ACF fields on the front page:
 *   carousel_heading, carousel_cta_label, carousel_cta_url
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

// Requires WooCommerce
if ( ! function_exists( 'wc_get_product' ) ) return;

// ── ACF fields ────────────────────────────────────────────────────────────
$heading   = function_exists( 'get_field' )
    ? ( (string) get_field( 'carousel_heading' )   ?: __( 'Featured Products', 'aries-victoria' ) )
    : __( 'Featured Products', 'aries-victoria' );

$cta_label = function_exists( 'get_field' )
    ? ( (string) get_field( 'carousel_cta_label' ) ?: __( 'View All', 'aries-victoria' ) )
    : __( 'View All', 'aries-victoria' );

$cta_url = function_exists( 'get_field' ) ? (string) ( get_field( 'carousel_cta_url' ) ?? '' ) : '';

// ── Query featured products ───────────────────────────────────────────────
$featured_query = new WP_Query( [
    'post_type'           => 'product',
    'posts_per_page'      => 12,
    'post_status'         => 'publish',
    'orderby'             => 'date',
    'order'               => 'DESC',
    'ignore_sticky_posts' => true,
    'tax_query'           => [ // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
        [
            'taxonomy' => 'product_visibility',
            'field'    => 'name',
            'terms'    => 'featured',
        ],
    ],
] );

if ( ! $featured_query->have_posts() ) return;

$products = [];
while ( $featured_query->have_posts() ) {
    $featured_query->the_post();
    $product = wc_get_product( get_the_ID() );
    if ( $product && $product->is_visible() ) {
        $products[] = $product;
    }
}
wp_reset_postdata();

if ( empty( $products ) ) return;
?>

<section
    class="featured-carousel av-section"
    aria-label="<?php esc_attr_e( 'Featured products', 'aries-victoria' ); ?>"
>
    <div class="av-container">

        <div class="featured-carousel__header">

            <h2 class="featured-carousel__heading">
                <?php echo esc_html( $heading ); ?>
            </h2>

            <?php if ( $cta_url ) : ?>
                <a
                    href="<?php echo esc_url( $cta_url ); ?>"
                    class="featured-carousel__view-all btn btn--outline btn--sm"
                >
                    <?php echo esc_html( $cta_label ); ?>
                    <?php aries_icon( 'arrow-right', [ 'class' => 'icon icon--sm', 'aria-hidden' => 'true' ] ); ?>
                </a>
            <?php endif; ?>

        </div><!-- /.featured-carousel__header -->

        <div
            class="swiper featured-carousel__swiper"
            data-featured-carousel
            aria-label="<?php esc_attr_e( 'Featured products carousel', 'aries-victoria' ); ?>"
        >
            <ul class="swiper-wrapper featured-carousel__list products" role="list">

                <?php foreach ( $products as $product ) :
                    $post_object = get_post( $product->get_id() );
                    setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
                ?>
                    <li class="swiper-slide featured-carousel__slide">
                        <?php aries_component( 'components/product-card', [
                            'product'       => $product,
                            'show_swatches' => true,
                            'image_ratio'   => 'portrait',
                            'context'       => 'carousel',
                        ] ); ?>
                    </li>
                <?php endforeach; wp_reset_postdata(); ?>

            </ul><!-- /.swiper-wrapper -->
        </div><!-- /.swiper -->

    </div><!-- /.av-container -->

</section><!-- /.featured-carousel -->
