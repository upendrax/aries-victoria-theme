<?php
/**
 * Aries Victoria — Variation Gallery
 * ──────────────────────────────────────
 * Attaches a custom image gallery to each WooCommerce product variation.
 *
 * Each variation post can store an ordered array of attachment IDs under
 * the meta key `_aries_variation_gallery`. On the frontend, those IDs are
 * serialised into the variation JSON so the JS gallery-swap can consume them.
 *
 * Admin UI: a thumbnail strip + "Add Images" button rendered below the
 * standard variation image row inside the WC variation accordion.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;


/**
 * Class Aries_Variation_Gallery
 */
class Aries_Variation_Gallery {

    /** Meta key used to store the ordered array of attachment IDs. */
    const META_KEY = '_aries_variation_gallery';

    /** ────────────────────────────────────────────────────────────────────── */

    public function __construct() {
        // Admin: render the gallery UI inside the variation form
        add_action( 'woocommerce_product_after_variable_attributes', [ $this, 'render_admin_ui' ], 10, 3 );

        // Admin: save the gallery when a variation is saved
        add_action( 'woocommerce_save_product_variation', [ $this, 'save_variation' ], 10, 2 );

        // Frontend: inject gallery array into the variation JSON object
        add_filter( 'woocommerce_available_variation', [ $this, 'add_gallery_to_variation_data' ], 10, 3 );
    }


    // ─── Admin UI ─────────────────────────────────────────────────────────────

    /**
     * Render the variation gallery thumbnail strip in the WP admin
     * variation accordion (after the standard Variation Image row).
     *
     * @param int     $loop       The variation row index (0-based).
     * @param array   $variation_data  Raw post meta for this variation.
     * @param WP_Post $variation  The variation post object.
     */
    public function render_admin_ui( int $loop, array $variation_data, WP_Post $variation ): void {

        $gallery_ids = $this->get_gallery_ids( $variation->ID );
        $field_name  = 'variation_gallery[' . $variation->ID . ']';

        ?>
        <div class="av-variation-gallery" data-variation-id="<?php echo esc_attr( $variation->ID ); ?>">

            <p class="av-variation-gallery__label">
                <strong><?php esc_html_e( 'Variation Gallery Images', 'aries-victoria' ); ?></strong>
                <span class="description">
                    <?php esc_html_e( 'Add extra images that display when this variation is selected.', 'aries-victoria' ); ?>
                </span>
            </p>

            <!-- Hidden input carries the ordered comma-separated IDs -->
            <input
                type="hidden"
                class="av-variation-gallery__ids"
                name="<?php echo esc_attr( $field_name ); ?>"
                value="<?php echo esc_attr( implode( ',', $gallery_ids ) ); ?>"
            />

            <!-- Thumbnail strip -->
            <ul class="av-variation-gallery__thumbs" data-gallery-thumbs>
                <?php foreach ( $gallery_ids as $attachment_id ) : ?>
                    <?php
                    $thumb = wp_get_attachment_image_url( $attachment_id, 'thumbnail' );
                    if ( ! $thumb ) continue;
                    ?>
                    <li class="av-variation-gallery__thumb-item" data-attachment-id="<?php echo esc_attr( $attachment_id ); ?>">
                        <img src="<?php echo esc_url( $thumb ); ?>" alt="" width="60" height="60" />
                        <button
                            type="button"
                            class="av-variation-gallery__remove"
                            aria-label="<?php esc_attr_e( 'Remove image', 'aries-victoria' ); ?>"
                            data-remove-gallery-image
                        >&times;</button>
                    </li>
                <?php endforeach; ?>
            </ul>

            <!-- Trigger button — JS binds wp.media uploader -->
            <button
                type="button"
                class="button av-variation-gallery__add"
                data-add-gallery-images
                data-variation-id="<?php echo esc_attr( $variation->ID ); ?>"
            >
                <?php esc_html_e( 'Add Gallery Images', 'aries-victoria' ); ?>
            </button>

        </div><!-- /.av-variation-gallery -->
        <?php
    }


    // ─── Save ─────────────────────────────────────────────────────────────────

    /**
     * Save the variation gallery IDs when WooCommerce saves the variation.
     *
     * @param int $variation_id  The variation post ID.
     * @param int $loop          The variation row index.
     */
    public function save_variation( int $variation_id, int $loop ): void {

        // phpcs:ignore WordPress.Security.NonceVerification
        if ( ! isset( $_POST['variation_gallery'][ $variation_id ] ) ) {
            // No gallery submitted — clear any stored value
            delete_post_meta( $variation_id, self::META_KEY );
            return;
        }

        // phpcs:ignore WordPress.Security.NonceVerification
        $raw = sanitize_text_field( wp_unslash( $_POST['variation_gallery'][ $variation_id ] ) );

        $ids = array_values(
            array_filter(
                array_map( 'absint', explode( ',', $raw ) )
            )
        );

        if ( empty( $ids ) ) {
            delete_post_meta( $variation_id, self::META_KEY );
        } else {
            update_post_meta( $variation_id, self::META_KEY, $ids );
        }
    }


    // ─── Frontend Data ────────────────────────────────────────────────────────

    /**
     * Inject the gallery data into the variation object that WooCommerce
     * serialises to JSON (used by `found_variation` JS event).
     *
     * Adds:
     *   variation.gallery  — array of { id, src, srcset, sizes, alt, width, height }
     *
     * @param  array                 $data       Existing variation data array.
     * @param  WC_Product_Variable   $product    The parent variable product.
     * @param  WC_Product_Variation  $variation  The specific variation.
     * @return array                             Updated variation data.
     */
    public function add_gallery_to_variation_data(
        array $data,
        WC_Product_Variable $product,
        WC_Product_Variation $variation
    ): array {

        $ids    = $this->get_gallery_ids( $variation->get_id() );
        $images = [];

        foreach ( $ids as $attachment_id ) {
            $src_data = wp_get_attachment_image_src( $attachment_id, 'woocommerce_single' );
            if ( ! $src_data ) continue;

            $images[] = [
                'id'     => $attachment_id,
                'src'    => $src_data[0],
                'width'  => $src_data[1],
                'height' => $src_data[2],
                'srcset' => wp_get_attachment_image_srcset( $attachment_id, 'woocommerce_single' ) ?: '',
                'sizes'  => wp_get_attachment_image_sizes( $attachment_id, 'woocommerce_single' ) ?: '',
                'alt'    => trim( strip_tags( get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) ),
                // Thumbnail-size URL for the variant selector button image
                'thumb'  => wp_get_attachment_image_url( $attachment_id, 'woocommerce_thumbnail' ) ?: $src_data[0],
            ];
        }

        $data['gallery'] = $images;

        // Also include the main variation image as index 0 if it exists and is
        // not already the first gallery item.
        if ( ! empty( $data['image_id'] ) ) {
            $main_id   = (int) $data['image_id'];
            $has_main  = ! empty( array_filter( $images, fn( $img ) => (int) $img['id'] === $main_id ) );

            if ( ! $has_main && $main_id > 0 ) {
                $src_data = wp_get_attachment_image_src( $main_id, 'woocommerce_single' );
                if ( $src_data ) {
                    array_unshift( $data['gallery'], [
                        'id'     => $main_id,
                        'src'    => $src_data[0],
                        'width'  => $src_data[1],
                        'height' => $src_data[2],
                        'srcset' => wp_get_attachment_image_srcset( $main_id, 'woocommerce_single' ) ?: '',
                        'sizes'  => wp_get_attachment_image_sizes( $main_id, 'woocommerce_single' ) ?: '',
                        'alt'    => trim( strip_tags( get_post_meta( $main_id, '_wp_attachment_image_alt', true ) ) ),
                        'thumb'  => wp_get_attachment_image_url( $main_id, 'woocommerce_thumbnail' ) ?: $src_data[0],
                    ] );
                }
            }
        }

        return $data;
    }


    // ─── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Retrieve ordered gallery attachment IDs for a variation.
     *
     * @param  int   $variation_id  The variation post ID.
     * @return int[]                Array of attachment IDs (may be empty).
     */
    public function get_gallery_ids( int $variation_id ): array {
        return self::fetch_gallery_ids( $variation_id );
    }

    /**
     * Static helper — retrieve gallery IDs without needing an instance.
     * Use this from templates to avoid creating a new instance (and re-registering hooks).
     *
     * @param  int   $variation_id  The variation post ID.
     * @return int[]                Array of attachment IDs (may be empty).
     */
    public static function fetch_gallery_ids( int $variation_id ): array {
        $raw = get_post_meta( $variation_id, self::META_KEY, true );
        if ( ! is_array( $raw ) ) return [];
        return array_values( array_filter( array_map( 'absint', $raw ) ) );
    }

}

// Instantiate once — registers all hooks.
new Aries_Variation_Gallery();
