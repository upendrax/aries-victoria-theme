<?php
/**
 * Aries Victoria — Search Result Item
 * ──────────────────────────────────────
 * Renders a single non-product search result (post, page, etc.).
 * Used by search.php for posts and pages — products use product-card instead.
 *
 * @param int $post_id  The post ID to render. Defaults to current post in loop.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$post_id   = aries_arg( $args, 'post_id', get_the_ID() );
$post_obj  = get_post( $post_id );

if ( ! $post_obj ) return;

setup_postdata( $post_obj );

$title     = get_the_title( $post_id );
$permalink = get_permalink( $post_id );
$excerpt   = get_the_excerpt();
$date      = get_the_date( '', $post_id );
$post_type = get_post_type( $post_id );
$thumb_id  = get_post_thumbnail_id( $post_id );
$thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium' ) : '';

// Human-readable post type label
$post_type_obj   = get_post_type_object( $post_type );
$post_type_label = $post_type_obj ? $post_type_obj->labels->singular_name : $post_type;
?>

<article class="search-result-item" aria-labelledby="sri-title-<?php echo esc_attr( $post_id ); ?>">

    <?php if ( $thumb_url ) : ?>
        <a href="<?php echo esc_url( $permalink ); ?>" class="search-result-item__thumb" tabindex="-1" aria-hidden="true">
            <img
                src="<?php echo esc_url( $thumb_url ); ?>"
                alt=""
                width="80"
                height="80"
                loading="lazy"
                class="search-result-item__thumb-img"
            />
        </a>
    <?php endif; ?>

    <div class="search-result-item__body">

        <div class="search-result-item__meta">
            <span class="search-result-item__type"><?php echo esc_html( $post_type_label ); ?></span>
            <span class="search-result-item__sep" aria-hidden="true">·</span>
            <time class="search-result-item__date" datetime="<?php echo esc_attr( get_the_date( 'c', $post_id ) ); ?>">
                <?php echo esc_html( $date ); ?>
            </time>
        </div>

        <h3 class="search-result-item__title" id="sri-title-<?php echo esc_attr( $post_id ); ?>">
            <a href="<?php echo esc_url( $permalink ); ?>" class="search-result-item__link">
                <?php echo esc_html( $title ); ?>
            </a>
        </h3>

        <?php if ( $excerpt ) : ?>
            <p class="search-result-item__excerpt">
                <?php echo esc_html( wp_trim_words( $excerpt, 20 ) ); ?>
            </p>
        <?php endif; ?>

    </div><!-- /.search-result-item__body -->

    <div class="search-result-item__arrow" aria-hidden="true">
        <?php aries_icon( 'arrow-right', [ 'class' => 'icon icon--sm' ] ); ?>
    </div>

</article><!-- /.search-result-item -->
