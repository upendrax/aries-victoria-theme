<?php
/**
 * Aries Victoria — Category Feature Section
 * ───────────────────────────────────────────
 * Full-bleed banner spotlighting a single product category.
 * Centred text composition — contrasts with the left-aligned hero.
 *
 * Background priority: custom image field → WC category thumbnail.
 * CTA link always points to the selected category archive.
 *
 * Content sourced from ACF fields on the front page:
 *   feature_image, feature_heading, feature_subheading,
 *   feature_category, feature_cta_label
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'get_field' ) ) return;

$custom_image = get_field( 'feature_image' );    // ACF image array or null
$heading      = (string) ( get_field( 'feature_heading' )    ?? '' );
$subheading   = (string) ( get_field( 'feature_subheading' ) ?? '' );
$cat_id       = (int)    ( get_field( 'feature_category' )   ?? 0 );
$cta_label    = (string) ( get_field( 'feature_cta_label' )  ?? '' );

// Nothing meaningful to render
if ( ! $heading && ! $custom_image && ! $cat_id ) return;

// ── Resolve background image ───────────────────────────────────────────────
$img_src    = $custom_image['url']    ?? '';
$img_alt    = $custom_image['alt']    ?? '';
$img_w      = $custom_image['width']  ?? 1920;
$img_h      = $custom_image['height'] ?? 800;
$img_srcset = '';

if ( $img_src && ! empty( $custom_image['sizes'] ) ) {
    $s     = $custom_image['sizes'];
    $parts = [];
    if ( ! empty( $s['large'] )     ) $parts[] = esc_url( $s['large'] )     . ' ' . ( $s['large-width']     ?? 1024 ) . 'w';
    if ( ! empty( $s['1536x1536'] ) ) $parts[] = esc_url( $s['1536x1536'] ) . ' 1536w';
    $parts[] = esc_url( $img_src ) . ' ' . (int) $img_w . 'w';
    $img_srcset = implode( ', ', $parts );
}

// Fall back to WC category thumbnail if no custom image
if ( ! $img_src && $cat_id ) {
    $thumb_id = (int) get_term_meta( $cat_id, 'thumbnail_id', true );
    if ( $thumb_id ) {
        $src_arr = wp_get_attachment_image_src( $thumb_id, 'av-hero' );
        if ( $src_arr ) {
            [ $img_src, $img_w, $img_h ] = $src_arr;
            $img_alt = '';
        }
    }
}

// ── Resolve CTA URL + default label from the category ─────────────────────
$cta_url = '';
if ( $cat_id ) {
    $cat_term = get_term( $cat_id, 'product_cat' );
    if ( $cat_term && ! is_wp_error( $cat_term ) ) {
        $term_link = get_term_link( $cat_term );
        $cta_url   = is_wp_error( $term_link ) ? '' : $term_link;

        if ( ! $cta_label ) {
            $cta_label = sprintf(
                /* translators: %s: category name */
                __( 'Shop %s', 'aries-victoria' ),
                $cat_term->name
            );
        }
    }
}
?>

<section
    class="cat-feature"
    aria-label="<?php esc_attr_e( 'Featured collection', 'aries-victoria' ); ?>"
>
    <?php if ( $img_src ) : ?>
        <div class="cat-feature__bg" aria-hidden="true">
            <img
                src="<?php echo esc_url( $img_src ); ?>"
                <?php if ( $img_srcset ) : ?>
                    srcset="<?php echo esc_attr( $img_srcset ); ?>"
                    sizes="100vw"
                <?php endif; ?>
                alt="<?php echo esc_attr( $img_alt ); ?>"
                width="<?php echo (int) $img_w; ?>"
                height="<?php echo (int) $img_h; ?>"
                loading="lazy"
                decoding="async"
            />
        </div>
        <div class="cat-feature__overlay" aria-hidden="true"></div>
    <?php endif; ?>

    <div class="cat-feature__body av-container">
        <div class="cat-feature__content">

            <?php if ( $heading ) : ?>
                <h2 class="cat-feature__heading"><?php echo esc_html( $heading ); ?></h2>
            <?php endif; ?>

            <?php if ( $subheading ) : ?>
                <p class="cat-feature__subheading"><?php echo esc_html( $subheading ); ?></p>
            <?php endif; ?>

            <?php if ( $cta_label && $cta_url ) : ?>
                <div class="cat-feature__actions">
                    <a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--primary btn--lg">
                        <?php echo esc_html( $cta_label ); ?>
                    </a>
                </div>
            <?php endif; ?>

        </div><!-- /.cat-feature__content -->
    </div><!-- /.cat-feature__body -->

</section><!-- /.cat-feature -->
