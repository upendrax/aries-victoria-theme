<?php
/**
 * Aries Victoria — Collection Tiles Section
 * ───────────────────────────────────────────
 * Two full-height category tiles displayed side by side.
 * Each tile uses the WooCommerce category thumbnail as its background.
 *
 * Content sourced from ACF fields on the front page:
 *   tile_1_category, tile_1_cta, tile_2_category, tile_2_cta
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'get_field' ) ) return;

$cat_1_id  = (int) get_field( 'tile_1_category' );
$cat_1_cta = (string) ( get_field( 'tile_1_cta' ) ?? '' );
$cat_2_id  = (int) get_field( 'tile_2_category' );
$cat_2_cta = (string) ( get_field( 'tile_2_cta' ) ?? '' );

if ( ! $cat_1_id && ! $cat_2_id ) return;

/**
 * Build tile data array from a WooCommerce product_cat term ID.
 *
 * @param  int    $cat_id       WC category term ID.
 * @param  string $cta_override Optional CTA label override.
 * @return array|null           Tile data or null if term not found.
 */
function aries_tile_data( int $cat_id, string $cta_override ): ?array {
    $term = get_term( $cat_id, 'product_cat' );
    if ( ! $term || is_wp_error( $term ) ) return null;

    $thumb_id  = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
    $thumb_url = '';
    $thumb_w   = 800;
    $thumb_h   = 1000;

    if ( $thumb_id ) {
        $src = wp_get_attachment_image_src( $thumb_id, 'av-hero' );
        if ( $src ) {
            [ $thumb_url, $thumb_w, $thumb_h ] = $src;
        }
    }

    $term_link = get_term_link( $term );

    return [
        'name'      => $term->name,
        'url'       => is_wp_error( $term_link ) ? '#' : $term_link,
        'image'     => $thumb_url,
        'image_w'   => $thumb_w,
        'image_h'   => $thumb_h,
        'cta_label' => $cta_override ?: sprintf(
            /* translators: %s: category name */
            __( 'Shop %s', 'aries-victoria' ),
            $term->name
        ),
    ];
}

$tiles = [];
if ( $cat_1_id ) $tiles[] = aries_tile_data( $cat_1_id, $cat_1_cta );
if ( $cat_2_id ) $tiles[] = aries_tile_data( $cat_2_id, $cat_2_cta );

// Remove nulls (missing terms)
$tiles = array_filter( $tiles );

if ( empty( $tiles ) ) return;
?>

<section
    class="collection-tiles av-section av-section--sm"
    aria-label="<?php esc_attr_e( 'Shop by collection', 'aries-victoria' ); ?>"
>
    <div class="av-container">
        <div class="collection-tiles__grid">

            <?php foreach ( $tiles as $tile ) : ?>
                <a
                    href="<?php echo esc_url( $tile['url'] ); ?>"
                    class="collection-tile"
                    aria-label="<?php echo esc_attr( $tile['cta_label'] ); ?>"
                >
                    <?php if ( $tile['image'] ) : ?>
                        <div class="collection-tile__bg" aria-hidden="true">
                            <img
                                src="<?php echo esc_url( $tile['image'] ); ?>"
                                alt=""
                                width="<?php echo (int) $tile['image_w']; ?>"
                                height="<?php echo (int) $tile['image_h']; ?>"
                                loading="lazy"
                                decoding="async"
                            />
                        </div>
                    <?php endif; ?>

                    <div class="collection-tile__overlay" aria-hidden="true"></div>

                    <div class="collection-tile__body">
                        <span class="collection-tile__name">
                            <?php echo esc_html( $tile['name'] ); ?>
                        </span>
                        <span class="collection-tile__cta btn btn--outline btn--sm">
                            <?php echo esc_html( $tile['cta_label'] ); ?>
                        </span>
                    </div><!-- /.collection-tile__body -->

                </a><!-- /.collection-tile -->
            <?php endforeach; ?>

        </div><!-- /.collection-tiles__grid -->
    </div><!-- /.av-container -->
</section><!-- /.collection-tiles -->
