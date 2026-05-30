<?php
/**
 * Aries Victoria — Template Helper Functions
 * ────────────────────────────────────────────
 * Global utility functions available in all template files.
 * Keep functions small, single-purpose, and well-documented.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;


// ─────────────────────────────────────────────────────────────────────────────
// TEMPLATE PARTS
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Wrapper for get_template_part() with typed $args support.
 * Provides a cleaner DX than calling get_template_part() directly.
 *
 * @param string $slug  Template slug relative to template-parts/ (e.g. 'components/button').
 * @param array  $args  Data passed into the template part via $args.
 */
function aries_component( string $slug, array $args = [] ): void {
    get_template_part( 'template-parts/' . $slug, null, $args );
}

/**
 * Render a section template part.
 *
 * @param string $slug  Section slug relative to template-parts/sections/.
 * @param array  $args  Data passed into the section.
 */
function aries_section( string $slug, array $args = [] ): void {
    get_template_part( 'template-parts/sections/' . $slug, null, $args );
}

/**
 * Render a global template part (header, footer, drawers).
 *
 * @param string $slug  Global part slug relative to template-parts/global/.
 * @param array  $args  Data passed into the part.
 */
function aries_global( string $slug, array $args = [] ): void {
    get_template_part( 'template-parts/global/' . $slug, null, $args );
}


// ─────────────────────────────────────────────────────────────────────────────
// SVG ICONS
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Output an inline SVG icon from assets/images/icons/.
 * Using inline SVG allows CSS currentColor targeting.
 *
 * @param string $name   Icon filename without .svg extension.
 * @param array  $attrs  Optional HTML attributes (class, aria-hidden, etc.).
 */
function aries_icon( string $name, array $attrs = [] ): void {
    // Check custom icons folder first, fall back to bundled icons
    $path = AV_DIR . "/assets/icons/{$name}.svg";
    if ( ! file_exists( $path ) ) {
        $path = AV_DIR . "/assets/images/icons/{$name}.svg";
    }

    if ( ! file_exists( $path ) ) {
        if ( WP_DEBUG ) {
            echo "<!-- [Aries Victoria] Icon not found: {$name} -->";
        }
        return;
    }

    $svg = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions

    // Inject attributes into the root <svg> tag
    $defaults = [
        'aria-hidden' => 'true',
        'focusable'   => 'false',
        'class'       => "icon icon--{$name}",
    ];

    $attrs = array_merge( $defaults, $attrs );

    $attr_str = '';
    foreach ( $attrs as $key => $value ) {
        $attr_str .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
    }

    // Replace opening <svg> tag to inject attributes
    $svg = preg_replace( '/<svg/', '<svg' . $attr_str, $svg, 1 );

    echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput
}

/**
 * Return (not echo) an inline SVG icon.
 *
 * @param string $name   Icon filename without .svg extension.
 * @param array  $attrs  Optional HTML attributes.
 * @return string        SVG markup.
 */
function aries_get_icon( string $name, array $attrs = [] ): string {
    ob_start();
    aries_icon( $name, $attrs );
    return ob_get_clean();
}


// ─────────────────────────────────────────────────────────────────────────────
// BODY CLASSES
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Add custom body classes.
 *
 * @param  array $classes  Existing body classes.
 * @return array           Modified body classes.
 */
function aries_body_classes( array $classes ): array {

    // Light theme
    $classes[] = 'theme-light';

    // No sidebar class
    if ( ! is_active_sidebar( 'shop-filters' ) || ! is_shop() ) {
        $classes[] = 'no-sidebar';
    }

    // WooCommerce page detection
    if ( function_exists( 'is_woocommerce' ) ) {
        if ( is_woocommerce() )    $classes[] = 'is-woocommerce';
        if ( is_shop() )           $classes[] = 'is-shop';
        if ( is_product() )        $classes[] = 'is-product';
        if ( is_product_category() ) $classes[] = 'is-product-category';
        if ( is_cart() )           $classes[] = 'is-cart';
        if ( is_checkout() )       $classes[] = 'is-checkout';
        if ( is_account_page() )   $classes[] = 'is-account';
    }

    return array_unique( $classes );
}
add_filter( 'body_class', 'aries_body_classes' );


// ─────────────────────────────────────────────────────────────────────────────
// HEAD / META
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Output Open Graph / Twitter Card meta tags.
 * Basic implementation — extend or replace with an SEO plugin.
 */
function aries_output_social_meta(): void {

    if ( is_singular() ) {
        global $post;

        $title       = get_the_title();
        $description = has_excerpt( $post ) ? get_the_excerpt() : wp_trim_words( get_the_content(), 30 );
        $image       = get_the_post_thumbnail_url( $post, 'av-hero' );
        $url         = get_permalink();
        $site_name   = get_bloginfo( 'name' );

        echo '<meta property="og:type"        content="article">' . "\n";
        echo '<meta property="og:site_name"   content="' . esc_attr( $site_name ) . '">' . "\n";
        echo '<meta property="og:title"       content="' . esc_attr( $title ) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr( $description ) . '">' . "\n";
        echo '<meta property="og:url"         content="' . esc_url( $url ) . '">' . "\n";

        if ( $image ) {
            echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
        }

        echo '<meta name="twitter:card"        content="summary_large_image">' . "\n";
        echo '<meta name="twitter:title"       content="' . esc_attr( $title ) . '">' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr( $description ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'aries_output_social_meta' );


// ─────────────────────────────────────────────────────────────────────────────
// ACCESSIBILITY
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Output a visually-hidden skip navigation link.
 * Must be the first focusable element in <body>.
 */
function aries_skip_link(): void {
    echo '<a href="#main-content" class="skip-link sr-only sr-only--focusable">'
        . esc_html__( 'Skip to main content', 'aries-victoria' )
        . '</a>';
}
add_action( 'aries_before_header', 'aries_skip_link' );


// ─────────────────────────────────────────────────────────────────────────────
// MISC UTILITIES
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Format a price value with the WooCommerce currency.
 * Falls back gracefully if WooCommerce is not active.
 *
 * @param  float  $price  Raw price value.
 * @return string         Formatted price HTML (e.g. "$89.00").
 */
function aries_format_price( float $price ): string {
    if ( function_exists( 'wc_price' ) ) {
        return wc_price( $price );
    }
    return number_format( $price, 2 );
}

/**
 * Check if the current request is an AJAX call from the theme.
 *
 * @return bool
 */
function aries_is_ajax(): bool {
    return wp_doing_ajax()
        && isset( $_REQUEST['nonce'] )
        && wp_verify_nonce( sanitize_text_field( wp_unslash( $_REQUEST['nonce'] ) ), 'aries_nonce' );
}

/**
 * Sanitise and return an integer from $args with a fallback default.
 *
 * @param  array  $args     Data array (typically from get_template_part $args).
 * @param  string $key      Array key to retrieve.
 * @param  mixed  $default  Default value if key is absent.
 * @return mixed            Sanitised value or default.
 */
function aries_arg( array $args, string $key, mixed $default = null ): mixed {
    return isset( $args[ $key ] ) ? $args[ $key ] : $default;
}


// ─────────────────────────────────────────────────────────────────────────────
// SHOP — ACTIVE FILTER CHIPS
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Build a "remove one value" URL for a filter chip.
 * Removes $value from the array-format param $key and returns a clean URL.
 *
 * @param  string   $key        URL param name (e.g. 'filter_color').
 * @param  string   $value      The specific slug to remove.
 * @param  string[] $all_values All currently-active values for this param.
 * @return string               URL with the value removed.
 */
function aries_filter_chip_remove_url( string $key, string $value, array $all_values ): string {
    $remaining = array_values( array_diff( $all_values, [ $value ] ) );
    if ( empty( $remaining ) ) {
        return remove_query_arg( [ $key, 'paged' ] );
    }

    // Build clean URL: start from current page URL minus paged, minus this key,
    // then add back the remaining values via http_build_query.
    $base   = remove_query_arg( [ $key, 'paged' ] );
    $params = http_build_query( [ $key => $remaining ] );
    return $base . ( strpos( $base, '?' ) !== false ? '&' : '?' ) . $params;
}


/**
 * Render active filter chips above the product grid.
 * Each chip is a link that removes that single filter from the URL.
 *
 * Called from archive-product.php with pre-computed values so the data is
 * not fetched twice (archive template already collects it for the toolbar).
 *
 * @param  string[] $active_colors  Active color slugs.
 * @param  string[] $active_sizes   Active size slugs.
 * @param  bool     $instock_only   Whether in-stock filter is active.
 * @param  bool     $has_price      Whether a price range is active.
 * @param  string   $color_key      URL param key for colors.
 * @param  string   $size_key       URL param key for sizes.
 */
function aries_render_active_filter_chips(
    array  $active_colors,
    array  $active_sizes,
    bool   $instock_only,
    bool   $has_price,
    string $color_key,
    string $size_key
): void {

    $chips = [];

    // ── Color chips ──────────────────────────────────────────────────────────
    $color_attr = apply_filters( 'aries_swatch_attribute', 'pa_color' );
    foreach ( $active_colors as $slug ) {
        $term  = get_term_by( 'slug', $slug, $color_attr );
        $label = $term ? $term->name : ucfirst( str_replace( '-', ' ', $slug ) );
        $chips[] = [
            'label'      => $label,
            'remove_url' => aries_filter_chip_remove_url( $color_key, $slug, $active_colors ),
            'group'      => 'color',
        ];
    }

    // ── Size chips ───────────────────────────────────────────────────────────
    $size_attr = apply_filters( 'aries_size_attribute', 'pa_size' );
    foreach ( $active_sizes as $slug ) {
        $term  = get_term_by( 'slug', $slug, $size_attr );
        $label = $term ? strtoupper( $term->name ) : strtoupper( $slug );
        $chips[] = [
            'label'      => $label,
            'remove_url' => aries_filter_chip_remove_url( $size_key, $slug, $active_sizes ),
            'group'      => 'size',
        ];
    }

    // ── In-stock chip ─────────────────────────────────────────────────────────
    if ( $instock_only ) {
        $chips[] = [
            'label'      => __( 'In Stock', 'aries-victoria' ),
            'remove_url' => remove_query_arg( [ 'instock_only', 'paged' ] ),
            'group'      => 'availability',
        ];
    }

    // ── Price range chip ──────────────────────────────────────────────────────
    if ( $has_price ) {
        $min    = isset( $_GET['min_price'] ) ? (float) sanitize_text_field( $_GET['min_price'] ) : null;
        $max    = isset( $_GET['max_price'] ) ? (float) sanitize_text_field( $_GET['max_price'] ) : null;
        $symbol = function_exists( 'get_woocommerce_currency_symbol' )
                ? html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' )
                : '$';

        $parts = [];
        if ( null !== $min ) $parts[] = $symbol . number_format( $min );
        if ( null !== $max ) $parts[] = $symbol . number_format( $max );
        $label = implode( ' – ', $parts );

        $chips[] = [
            'label'      => $label,
            'remove_url' => remove_query_arg( [ 'min_price', 'max_price', 'paged' ] ),
            'group'      => 'price',
        ];
    }

    if ( empty( $chips ) ) return;

    // ── Render ────────────────────────────────────────────────────────────────
    echo '<div class="active-filters" aria-label="' . esc_attr__( 'Active filters', 'aries-victoria' ) . '">';

    foreach ( $chips as $chip ) {
        echo '<a'
           . ' href="' . esc_url( $chip['remove_url'] ) . '"'
           . ' class="active-filter-chip"'
           . ' data-filter-group="' . esc_attr( $chip['group'] ) . '">'
           . '<span class="active-filter-chip__label">' . esc_html( $chip['label'] ) . '</span>'
           . aries_get_icon( 'x', [ 'class' => 'icon icon--xs', 'aria-hidden' => 'true' ] )
           . '</a>';
    }

    // "Clear all" link
    $clear_all = remove_query_arg( [ $color_key, $size_key, 'min_price', 'max_price', 'instock_only', 'paged' ] );
    echo '<a href="' . esc_url( $clear_all ) . '" class="active-filters__clear-all">'
       . esc_html__( 'Clear all', 'aries-victoria' )
       . '</a>';

    echo '</div><!-- /.active-filters -->';
}


// ─────────────────────────────────────────────────────────────────────────────
// MOBILE DRILL-DOWN NAVIGATION
// ─────────────────────────────────────────────────────────────────────────────

/**
 * Build a nested tree from a flat array of WP nav menu item objects.
 *
 * @param  WP_Post[] $items      Flat array of menu item objects.
 * @param  int       $parent_id  ID of the parent item to build children for.
 * @return WP_Post[]             Nested array with a ->children property on each item.
 */
function aries_build_nav_tree( array $items, int $parent_id = 0 ): array {
    $tree = [];
    foreach ( $items as $item ) {
        if ( (int) $item->menu_item_parent === $parent_id ) {
            $item->children = aries_build_nav_tree( $items, $item->ID );
            $tree[]         = $item;
        }
    }
    return $tree;
}


/**
 * Recursively collect all drill-down panel HTML strings.
 *
 * All panels are rendered as flat siblings in the DOM — not nested —
 * so the JS can slide between them without layout side-effects.
 *
 * @param string[]  &$panels   Accumulator (passed by reference).
 * @param WP_Post[]  $items    Tree level to render (items with ->children).
 * @param string     $panel_id Value for the data-panel attribute.
 * @param bool       $is_root  Whether this is the top-level (root) panel.
 */
function aries_collect_drilldown_panels( array &$panels, array $items, string $panel_id, bool $is_root = false ): void {
    $items_html = '';

    foreach ( $items as $item ) {
        $has_children  = ! empty( $item->children );
        $is_current    = in_array( 'current-menu-item',     (array) $item->classes, true )
                      || in_array( 'current-menu-ancestor', (array) $item->classes, true );
        $title         = apply_filters( 'the_title', $item->title, $item->ID );
        $url           = $item->url;
        $aria_current  = $is_current ? ' aria-current="page"' : '';
        $child_panel   = 'panel-' . $item->ID;

        $li_class = 'mobile-nav__item';
        if ( $is_current )    $li_class .= ' mobile-nav__item--current';
        if ( $has_children )  $li_class .= ' mobile-nav__item--has-children';

        $items_html .= '<li class="' . esc_attr( $li_class ) . '">';

        if ( $has_children ) {
            $has_url = $url && '#' !== $url;
            $items_html .= '<div class="mobile-nav__item-row">';

            if ( $has_url ) {
                // Real URL + separate forward chevron button
                $items_html .= '<a href="' . esc_url( $url ) . '" class="mobile-nav__link"'
                             . $aria_current . '>' . esc_html( $title ) . '</a>';
                $items_html .= '<button type="button" class="mobile-nav__forward-btn"'
                             . ' data-nav-push="' . esc_attr( $child_panel ) . '"'
                             . ' data-panel-title="' . esc_attr( $title ) . '"'
                             . ' aria-label="' . esc_attr( sprintf( __( 'Open %s', 'aries-victoria' ), $title ) ) . '">'
                             . aries_get_icon( 'chevron-right', [ 'class' => 'icon icon--sm' ] )
                             . '</button>';
            } else {
                // No real URL — the entire row is the drill-forward button
                $items_html .= '<button type="button" class="mobile-nav__forward-btn mobile-nav__forward-btn--full"'
                             . ' data-nav-push="' . esc_attr( $child_panel ) . '"'
                             . ' data-panel-title="' . esc_attr( $title ) . '">'
                             . '<span class="mobile-nav__forward-label">' . esc_html( $title ) . '</span>'
                             . '<span class="mobile-nav__forward-icon" aria-hidden="true">'
                             . aries_get_icon( 'chevron-right', [ 'class' => 'icon icon--sm' ] )
                             . '</span>'
                             . '</button>';
            }

            $items_html .= '</div>';

            // Recurse: build child panel at same DOM level
            aries_collect_drilldown_panels( $panels, $item->children, $child_panel, false );

        } else {
            // Leaf item — just a link
            $items_html .= '<a href="' . esc_url( $url ) . '" class="mobile-nav__link"'
                         . $aria_current . '>' . esc_html( $title ) . '</a>';
        }

        $items_html .= '</li>';
    }

    // Build the panel element
    $panels[] = '<div class="mobile-nav__panel' . ( $is_root ? ' is-active' : '' ) . '"'
              . ' data-panel="' . esc_attr( $panel_id ) . '"'
              . ' role="group"'
              . ( $is_root ? '' : ' aria-hidden="true"' ) . '>'
              . '<ul class="mobile-nav__list" role="list">'
              . $items_html
              . '</ul>'
              . '</div>';
}


/**
 * Render the complete mobile drill-down navigation (all panels).
 *
 * Attempts the 'mobile' menu location first, falls back to 'primary'.
 * Outputs all panels as flat siblings inside the panels container.
 */
function aries_render_mobile_drilldown_nav(): void {
    $locations = get_nav_menu_locations();
    $menu_obj  = null;

    foreach ( [ 'mobile', 'primary' ] as $location ) {
        if ( ! empty( $locations[ $location ] ) ) {
            $candidate = wp_get_nav_menu_object( $locations[ $location ] );
            if ( $candidate ) {
                $menu_obj = $candidate;
                break;
            }
        }
    }

    if ( ! $menu_obj ) return;

    $raw_items = wp_get_nav_menu_items(
        $menu_obj->term_id,
        [ 'update_post_term_cache' => false ]
    );

    if ( ! $raw_items ) return;

    // Let WordPress annotate items with current-page / ancestor classes
    _wp_menu_item_classes_by_context( $raw_items );

    $tree   = aries_build_nav_tree( $raw_items );
    $panels = [];
    aries_collect_drilldown_panels( $panels, $tree, 'root', true );

    foreach ( $panels as $panel_html ) {
        echo $panel_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}
