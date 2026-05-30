<?php
/**
 * Aries Victoria — Single Product Gallery
 * ──────────────────────────────────────────
 * Desktop: pure 2-column CSS grid, all images equal — no hero/featured image.
 * Mobile : Swiper horizontal carousel (initialized in assets/js/product.js).
 *
 * The same markup serves both behaviors:
 *   – Desktop: CSS overrides .swiper-wrapper → display:grid, .swiper-slide → auto width
 *   – Mobile : Swiper JS is initialized and takes over
 *
 * When a variation is selected the JS gallery-swap replaces all slides with
 * the variation's gallery[] images (injected via the woocommerce_available_variation filter).
 *
 * @package AriasVictoria
 * @see     WC template: templates/single-product/product-image.php
 * @see     assets/js/product.js
 */

defined( 'ABSPATH' ) || exit;

global $product;

// ─── Collect default gallery images ───────────────────────────────────────────
$gallery_ids    = $product->get_gallery_image_ids();
$featured_id    = (int) $product->get_image_id();
$all_image_ids  = array_merge( array_filter( [ $featured_id ] ), $gallery_ids );
$all_image_ids  = array_unique( array_filter( $all_image_ids ) );

// Build the default gallery data array (also stored as JSON for JS reset)
$default_gallery = [];
foreach ( $all_image_ids as $attachment_id ) {
    $src_data = wp_get_attachment_image_src( $attachment_id, 'woocommerce_single' );
    if ( ! $src_data ) continue;

    $default_gallery[] = [
        'id'     => $attachment_id,
        'src'    => $src_data[0],
        'width'  => $src_data[1],
        'height' => $src_data[2],
        'srcset' => wp_get_attachment_image_srcset( $attachment_id, 'woocommerce_single' ) ?: '',
        'sizes'  => wp_get_attachment_image_sizes( $attachment_id, 'woocommerce_single' ) ?: '',
        'alt'    => trim( strip_tags( get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) )
                    ?: $product->get_name(),
    ];
}

// ─── Sale badge ───────────────────────────────────────────────────────────────
$is_on_sale = $product->is_on_sale();
$badge_html = '';
if ( $is_on_sale ) {
    $badge_html = '<span class="product-gallery__badge product-gallery__badge--sale">'
                . esc_html__( 'Sale', 'aries-victoria' )
                . '</span>';
} elseif ( ! $product->is_in_stock() ) {
    $badge_html = '<span class="product-gallery__badge product-gallery__badge--sold-out">'
                . esc_html__( 'Sold Out', 'aries-victoria' )
                . '</span>';
}
?>

<div
    class="product-gallery"
    data-product-gallery
    data-default-gallery="<?php echo esc_attr( wp_json_encode( $default_gallery ) ); ?>"
>

    <?php if ( $badge_html ) : ?>
        <div class="product-gallery__badges" aria-hidden="true">
            <?php echo $badge_html; // phpcs:ignore WordPress.Security.EscapeOutput ?>
        </div>
    <?php endif; ?>

    <?php if ( ! empty( $default_gallery ) ) : ?>

        <!-- Swiper container — CSS grid on desktop, carousel on mobile -->
        <div class="product-gallery__slider swiper" data-gallery-slider>
            <div class="swiper-wrapper product-gallery__grid" data-gallery-grid>

                <?php foreach ( $default_gallery as $img ) : ?>
                    <figure class="swiper-slide product-gallery__item">
                        <img
                            src="<?php echo esc_url( $img['src'] ); ?>"
                            <?php if ( ! empty( $img['srcset'] ) ) : ?>
                                srcset="<?php echo esc_attr( $img['srcset'] ); ?>"
                                sizes="<?php echo esc_attr( $img['sizes'] ); ?>"
                            <?php endif; ?>
                            alt="<?php echo esc_attr( $img['alt'] ); ?>"
                            width="<?php echo esc_attr( $img['width'] ); ?>"
                            height="<?php echo esc_attr( $img['height'] ); ?>"
                            loading="lazy"
                            decoding="async"
                            class="product-gallery__img"
                        />
                    </figure>
                <?php endforeach; ?>

            </div><!-- /.swiper-wrapper -->

            <!-- Mobile pagination dots (hidden on desktop via CSS) -->
            <div class="swiper-pagination product-gallery__pagination" data-gallery-pagination></div>

        </div><!-- /.product-gallery__slider -->

    <?php else : ?>

        <!-- Fallback: no images uploaded -->
        <figure class="product-gallery__placeholder">
            <?php aries_icon( 'image', [ 'class' => 'icon icon--xl', 'aria-hidden' => 'true' ] ); ?>
            <figcaption class="sr-only"><?php esc_html_e( 'No product image', 'aries-victoria' ); ?></figcaption>
        </figure>

    <?php endif; ?>

</div><!-- /.product-gallery -->
