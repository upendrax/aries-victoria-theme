<?php
/**
 * Aries Victoria — Swatch Attribute Color Picker
 * ─────────────────────────────────────────────────
 * Adds a WP Colour Picker field to the pa_color attribute taxonomy so
 * merchants can assign a hex value to each colour term directly in the admin.
 *
 * The colour value is stored in the `swatch_color` term meta key, which is
 * the same key already read by:
 *   • template-parts/components/filter-panel.php  (filter swatches)
 *   • template-parts/components/product-card.php  (card hover swatches)
 *   • woocommerce/single-product/add-to-cart/variable.php (PDP selectors)
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;


// ─────────────────────────────────────────────────────────────────────────────
// ADMIN FIELDS
// ─────────────────────────────────────────────────────────────────────────────

/**
 * "Add new term" form field — rendered below the standard Description field.
 */
function aries_pa_color_add_fields(): void {
    ?>
    <div class="form-field term-swatch-color-wrap">
        <label for="swatch_color">
            <?php esc_html_e( 'Swatch Colour', 'aries-victoria' ); ?>
        </label>
        <input
            type="text"
            name="swatch_color"
            id="swatch_color"
            value=""
            class="av-color-picker"
            data-default-color="#ffffff"
        />
        <p class="description">
            <?php esc_html_e( 'The hex colour that represents this variant on the storefront swatches.', 'aries-victoria' ); ?>
        </p>
    </div>
    <?php
}
add_action( 'pa_color_add_form_fields', 'aries_pa_color_add_fields' );


/**
 * "Edit term" form field — rendered in the existing term edit screen.
 *
 * @param WP_Term $term  The term being edited.
 */
function aries_pa_color_edit_fields( WP_Term $term ): void {
    $value = get_term_meta( $term->term_id, 'swatch_color', true );
    ?>
    <tr class="form-field term-swatch-color-wrap">
        <th scope="row">
            <label for="swatch_color">
                <?php esc_html_e( 'Swatch Colour', 'aries-victoria' ); ?>
            </label>
        </th>
        <td>
            <input
                type="text"
                name="swatch_color"
                id="swatch_color"
                value="<?php echo esc_attr( $value ); ?>"
                class="av-color-picker"
                data-default-color="#ffffff"
            />
            <p class="description">
                <?php esc_html_e( 'The hex colour that represents this variant on the storefront swatches.', 'aries-victoria' ); ?>
            </p>
        </td>
    </tr>
    <?php
}
add_action( 'pa_color_edit_form_fields', 'aries_pa_color_edit_fields' );


// ─────────────────────────────────────────────────────────────────────────────
// SAVE
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Save swatch_color on new term creation.
 *
 * @param int $term_id  Newly created term ID.
 */
function aries_save_pa_color_meta_create( int $term_id ): void {
    aries_save_pa_color_meta( $term_id );
}
add_action( 'created_pa_color', 'aries_save_pa_color_meta_create' );


/**
 * Save swatch_color on existing term update.
 *
 * @param int $term_id  Term ID being updated.
 */
function aries_save_pa_color_meta_update( int $term_id ): void {
    aries_save_pa_color_meta( $term_id );
}
add_action( 'edited_pa_color', 'aries_save_pa_color_meta_update' );


/**
 * Shared save logic for pa_color swatch_color meta.
 *
 * @param int $term_id  The term ID.
 */
function aries_save_pa_color_meta( int $term_id ): void {
    // phpcs:ignore WordPress.Security.NonceVerification
    if ( ! isset( $_POST['swatch_color'] ) ) return;

    $color = sanitize_hex_color( wp_unslash( $_POST['swatch_color'] ) );

    if ( $color ) {
        update_term_meta( $term_id, 'swatch_color', $color );
    } else {
        delete_term_meta( $term_id, 'swatch_color' );
    }
}


// ─────────────────────────────────────────────────────────────────────────────
// ADMIN SCRIPTS — WP Colour Picker
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Load wp-color-picker on the pa_color taxonomy edit screen only.
 *
 * @param string $hook  Current admin page hook.
 */
function aries_enqueue_swatch_color_picker( string $hook ): void {

    // Only on taxonomy term list / edit pages
    if ( ! in_array( $hook, [ 'edit-tags.php', 'term.php' ], true ) ) return;

    // phpcs:ignore WordPress.Security.NonceVerification
    $taxonomy = isset( $_GET['taxonomy'] ) ? sanitize_key( $_GET['taxonomy'] ) : '';

    if ( 'pa_color' !== $taxonomy ) return;

    wp_enqueue_style(  'wp-color-picker' );
    wp_enqueue_script( 'wp-color-picker' );

    // Inline init — activates all .av-color-picker inputs on the page
    wp_add_inline_script(
        'wp-color-picker',
        'jQuery(function($){ $(".av-color-picker").wpColorPicker(); });'
    );
}
add_action( 'admin_enqueue_scripts', 'aries_enqueue_swatch_color_picker' );
