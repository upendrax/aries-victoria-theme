<?php
/**
 * Aries Victoria — Variable Product Add to Cart
 * ────────────────────────────────────────────────
 * Custom variation picker UI:
 *   – pa_color attribute → image thumbnail buttons (.variation-thumb)
 *   – pa_size attribute  → pill buttons (.variation-pill)
 *   – Other attributes   → pill buttons (fallback)
 *
 * WooCommerce JS (wc-add-to-cart-variation.js) requires:
 *   1. .variations_form on the <form> with data-product_id + data-product_variations
 *   2. <div class="variations"> containing hidden <select> elements
 *   3. .single_variation_wrap > .woocommerce-variation.single_variation
 *   4. .woocommerce-variation-add-to-cart.variations_button with .variation_id hidden input
 *   5. .single_add_to_cart_button submit button
 *
 * @package AriasVictoria
 * @see     WC template: templates/single-product/add-to-cart/variable.php
 * @see     assets/js/product.js — JS that syncs thumbnail/pill clicks → selects
 */

defined( 'ABSPATH' ) || exit;

global $product;

$attribute_keys       = array_keys( $attributes );
$color_attribute_slug = apply_filters( 'aries_color_attribute', 'pa_color' );
$size_attribute_slug  = apply_filters( 'aries_size_attribute',  'pa_size'  );

// ── Build a per-colour thumbnail map ────────────────────────────────────────
// Loops through available variations once to get the first image for each
// colour option — used for the thumbnail selector buttons.
$color_thumb_map = []; // [ 'slug' => 'url' ]

foreach ( $available_variations as $variation_data ) {
    $attr_key   = 'attribute_' . $color_attribute_slug;
    $color_slug = $variation_data['attributes'][ $attr_key ] ?? '';

    if ( $color_slug && ! isset( $color_thumb_map[ $color_slug ] ) ) {
        $vid  = (int) $variation_data['variation_id'];
        // Static call — no new instance, no extra hooks
        $gids = Aries_Variation_Gallery::fetch_gallery_ids( $vid );

        if ( ! empty( $gids ) ) {
            $color_thumb_map[ $color_slug ] = wp_get_attachment_image_url( $gids[0], 'woocommerce_thumbnail' );
        } elseif ( ! empty( $variation_data['image']['thumb_src'] ) ) {
            $color_thumb_map[ $color_slug ] = $variation_data['image']['thumb_src'];
        }
    }
}

// Fallback: use term swatch_color if no image found
?>

<form
    class="variations_form cart"
    action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>"
    method="post"
    enctype="multipart/form-data"
    data-product_id="<?php echo absint( $product->get_id() ); ?>"
    data-product_variations="<?php echo htmlspecialchars( wp_json_encode( $available_variations ) ); // phpcs:ignore ?>"
>
    <?php do_action( 'woocommerce_before_variations_form' ); ?>

    <?php if ( empty( $available_variations ) && false !== $available_variations ) : ?>

        <p class="stock out-of-stock">
            <?php esc_html_e( 'This product is currently out of stock and unavailable.', 'woocommerce' ); ?>
        </p>

    <?php else : ?>

        <!-- ─── REQUIRED: Hidden selects — WC JS reads/writes these ─── -->
        <!-- Do NOT remove or change the structure of this block.          -->
        <div class="variations" style="display:none" aria-hidden="true">
            <?php foreach ( $attributes as $attribute_name => $options ) : ?>
                <div class="variation-row">
                    <?php
                    wc_dropdown_variation_attribute_options( [
                        'options'          => $options,
                        'attribute'        => $attribute_name,
                        'product'          => $product,
                        'show_option_none' => wc_attribute_label( $attribute_name ),
                    ] );
                    ?>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- /hidden selects -->


        <!-- ─── Custom Variation Picker UI ─── -->
        <div class="product-variations" data-product-variations>

            <?php foreach ( $attributes as $attribute_name => $options ) :

                $is_color     = ( sanitize_title( $attribute_name ) === sanitize_title( $color_attribute_slug ) );
                $is_size      = ( sanitize_title( $attribute_name ) === sanitize_title( $size_attribute_slug ) );
                $label        = wc_attribute_label( $attribute_name );
                $select_id    = 'attribute_' . sanitize_title( $attribute_name );

                // Collect term objects — only possible if this is a registered taxonomy attribute
                // (pa_color, pa_size, etc.). Custom/local attributes have no taxonomy terms.
                if ( taxonomy_exists( $attribute_name ) ) {
                    $taxonomy_terms = wc_get_product_terms( $product->get_id(), $attribute_name, [ 'fields' => 'all' ] );
                } else {
                    $taxonomy_terms = [];
                }

                // Build option list (slug → display name + meta)
                $term_map = [];
                foreach ( $taxonomy_terms as $term ) {
                    $term_map[ $term->slug ] = $term;
                }

                // Fallback for custom (non-taxonomy) attributes
                $display_options = array_filter( $options );
            ?>

            <div
                class="product-variation-group<?php echo $is_color ? ' product-variation-group--color' : ''; ?><?php echo $is_size ? ' product-variation-group--size' : ''; ?>"
                data-attribute="<?php echo esc_attr( $select_id ); ?>"
            >
                <!-- Label row: "Color: Midnight Black" or "Size: M" -->
                <div class="product-variation-group__header">
                    <span class="product-variation-group__label">
                        <?php echo esc_html( $label ); ?>:
                    </span>
                    <span
                        class="product-variation-group__value"
                        data-variation-label="<?php echo esc_attr( $select_id ); ?>"
                    >
                        <!-- JS fills this in on selection -->
                    </span>
                </div>

                <!-- Option buttons -->
                <div class="product-variation-group__options" role="group" aria-label="<?php echo esc_attr( $label ); ?>">

                    <?php foreach ( $display_options as $option ) :

                        $term    = $term_map[ $option ] ?? null;
                        $name    = $term ? $term->name : $option;
                        $slug    = $term ? $term->slug : $option;

                        if ( $is_color ) :
                            // ── Thumbnail button ──────────────────────────────
                            $thumb_url    = $color_thumb_map[ $slug ] ?? '';
                            $swatch_color = $term ? get_term_meta( $term->term_id, 'swatch_color', true ) : '';
                    ?>
                            <button
                                type="button"
                                class="variation-thumb"
                                data-attribute="<?php echo esc_attr( $select_id ); ?>"
                                data-value="<?php echo esc_attr( $slug ); ?>"
                                aria-label="<?php echo esc_attr( $name ); ?>"
                                title="<?php echo esc_attr( $name ); ?>"
                            >
                                <?php if ( $thumb_url ) : ?>
                                    <img
                                        src="<?php echo esc_url( $thumb_url ); ?>"
                                        alt="<?php echo esc_attr( $name ); ?>"
                                        width="60"
                                        height="60"
                                        loading="lazy"
                                    />
                                <?php elseif ( $swatch_color ) : ?>
                                    <span
                                        class="variation-thumb__swatch"
                                        style="background-color: <?php echo esc_attr( $swatch_color ); ?>;"
                                        aria-hidden="true"
                                    ></span>
                                <?php else : ?>
                                    <span class="variation-thumb__label"><?php echo esc_html( $name ); ?></span>
                                <?php endif; ?>
                            </button>

                        <?php else : // ── Pill button (size + other attributes) ── ?>

                            <button
                                type="button"
                                class="variation-pill"
                                data-attribute="<?php echo esc_attr( $select_id ); ?>"
                                data-value="<?php echo esc_attr( $slug ); ?>"
                                aria-label="<?php echo esc_attr( $name ); ?>"
                            >
                                <?php echo esc_html( strtoupper( $name ) ); ?>
                            </button>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </div><!-- /.product-variation-group__options -->

                <!-- Clear selection link for this attribute -->
                <a
                    href="#"
                    class="product-variation-group__reset"
                    data-reset-attribute="<?php echo esc_attr( $select_id ); ?>"
                    style="display:none"
                >
                    <?php esc_html_e( 'Clear', 'woocommerce' ); ?>
                </a>

            </div><!-- /.product-variation-group -->

            <?php endforeach; ?>

        </div><!-- /.product-variations -->

        <!-- ─── Variation Details + Add to Cart ─────────────────────────── -->
        <?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>

        <div class="single_variation_wrap">

            <?php do_action( 'woocommerce_before_single_variation' ); ?>

            <!-- WC JS writes variation price/stock details into this div -->
            <div class="woocommerce-variation single_variation"></div>

            <!-- ATC area — WC JS toggles .woocommerce-variation-add-to-cart
                 visibility based on whether a valid variation is matched -->
            <div class="woocommerce-variation-add-to-cart variations_button product-atc">

                <input type="hidden" name="quantity" value="1" />

                <!-- Add to Cart button -->
                <button
                    type="submit"
                    class="single_add_to_cart_button btn btn--primary btn--lg product-atc__button"
                    aria-label="<?php esc_attr_e( 'Add to cart', 'woocommerce' ); ?>"
                >
                    <?php echo esc_html( $product->single_add_to_cart_text() ); ?>
                </button>

                <!-- Required hidden inputs — WC JS reads and writes these -->
                <input type="hidden" name="add-to-cart"  value="<?php echo absint( $product->get_id() ); ?>" />
                <input type="hidden" name="product_id"   value="<?php echo absint( $product->get_id() ); ?>" />
                <input type="hidden" name="variation_id" class="variation_id" value="0" />

            </div><!-- /.product-atc -->

            <?php do_action( 'woocommerce_after_single_variation' ); ?>

        </div><!-- /.single_variation_wrap -->

        <?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>


    <?php endif; ?>

    <?php do_action( 'woocommerce_after_variations_form' ); ?>

</form><!-- /.variations_form -->
