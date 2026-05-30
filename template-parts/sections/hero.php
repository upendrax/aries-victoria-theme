<?php
/**
 * Aries Victoria — Hero Section
 * ────────────────────────────────
 * Full-bleed homepage hero with background image, headline,
 * subheading, and CTA button.
 *
 * Content is sourced from ACF fields set on the front page.
 * Renders nothing if no heading and no image are set.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

// Bail gracefully if ACF isn't active
if ( ! function_exists( 'get_field' ) ) return;

$image      = get_field( 'hero_image' );       // array: url, alt, width, height, sizes
$heading    = get_field( 'hero_heading' );
$subheading = get_field( 'hero_subheading' );
$cta_label  = get_field( 'hero_cta_label' );
$cta_url    = get_field( 'hero_cta_url' );

// Nothing to show
if ( ! $heading && ! $image ) return;

$img_src = $image['url']    ?? '';
$img_alt = $image['alt']    ?? '';
$img_w   = $image['width']  ?? 1920;
$img_h   = $image['height'] ?? 1080;

// Build a basic srcset from ACF's sizes array (large + full)
$img_srcset = '';
if ( ! empty( $image['sizes'] ) ) {
    $sizes = $image['sizes'];
    $parts = [];
    if ( ! empty( $sizes['large'] )        ) $parts[] = esc_url( $sizes['large'] )        . ' ' . ( $sizes['large-width']        ?? 1024 ) . 'w';
    if ( ! empty( $sizes['1536x1536'] )    ) $parts[] = esc_url( $sizes['1536x1536'] )    . ' 1536w';
    if ( ! empty( $sizes['2048x2048'] )    ) $parts[] = esc_url( $sizes['2048x2048'] )    . ' 2048w';
    $parts[] = esc_url( $img_src ) . ' ' . (int) $img_w . 'w';
    $img_srcset = implode( ', ', $parts );
}
?>

<section class="hero" aria-label="<?php esc_attr_e( 'Homepage hero', 'aries-victoria' ); ?>">

    <?php if ( $img_src ) : ?>
        <div class="hero__bg" aria-hidden="true">
            <img
                src="<?php echo esc_url( $img_src ); ?>"
                <?php if ( $img_srcset ) : ?>
                    srcset="<?php echo esc_attr( $img_srcset ); ?>"
                    sizes="100vw"
                <?php endif; ?>
                alt="<?php echo esc_attr( $img_alt ); ?>"
                width="<?php echo (int) $img_w; ?>"
                height="<?php echo (int) $img_h; ?>"
                loading="eager"
                fetchpriority="high"
                decoding="async"
            />
        </div>
        <div class="hero__overlay" aria-hidden="true"></div>
    <?php endif; ?>

    <div class="hero__body av-container">
        <div class="hero__content">

            <?php if ( $heading ) : ?>
                <h1 class="hero__heading"><?php echo esc_html( $heading ); ?></h1>
            <?php endif; ?>

            <?php if ( $subheading ) : ?>
                <p class="hero__subheading"><?php echo esc_html( $subheading ); ?></p>
            <?php endif; ?>

            <?php if ( $cta_label && $cta_url ) : ?>
                <div class="hero__actions">
                    <a href="<?php echo esc_url( $cta_url ); ?>" class="btn btn--primary btn--lg">
                        <?php echo esc_html( $cta_label ); ?>
                    </a>
                </div>
            <?php endif; ?>

        </div><!-- /.hero__content -->
    </div><!-- /.hero__body -->

</section><!-- /.hero -->
