<?php
/**
 * Aries Victoria — Desktop Nav Walker
 * ─────────────────────────────────────
 * Extends Walker_Nav_Menu to produce two types of dropdown:
 *
 *   1. Standard dropdown  — simple vertical list (depth 1 children only)
 *   2. Mega menu          — multi-column panel (depth 1 = headings,
 *                           depth 2 = links) triggered by adding the
 *                           CSS class "mega-menu" to a top-level item
 *                           in the WP Appearance → Menus editor.
 *
 * Mobile navigation is handled separately via a PHP panel renderer
 * (see inc/template-functions.php → aries_render_mobile_drilldown_nav).
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;


/* ─────────────────────────────────────────────────────────────────────────────
 * DESKTOP WALKER
 * ───────────────────────────────────────────────────────────────────────────── */

class Aries_Nav_Walker extends Walker_Nav_Menu {

    /** Whether the current depth-0 item is a mega-menu item. */
    private bool $in_mega = false;

    /**
     * Whether the current depth-1 column (inside a mega menu) has
     * grandchild items — used to decide where to close the column <div>.
     */
    private bool $mega_col_has_children = false;


    // ── start_lvl ─────────────────────────────────────────────────────────────

    public function start_lvl( &$output, $depth = 0, $args = null ): void {

        if ( 0 === $depth ) {

            if ( $this->in_mega ) {
                // ── Mega-menu panel ──────────────────────────────────────────
                $output .= '<div class="mega-menu"'
                         . ' x-show="open"'
                         . ' x-transition:enter="mega-menu--enter"'
                         . ' x-transition:enter-start="mega-menu--enter-start"'
                         . ' x-transition:enter-end="mega-menu--enter-end"'
                         . ' x-transition:leave="mega-menu--leave"'
                         . ' x-transition:leave-start="mega-menu--leave-end"'
                         . ' x-transition:leave-end="mega-menu--leave-start"'
                         . ' @click.outside="open = false"'
                         . ' @keydown.escape.window="open = false"'
                         . ' role="region">';
                $output .= '<div class="mega-menu__inner">';
                $output .= '<div class="mega-menu__cols">';

            } else {
                // ── Standard dropdown panel ──────────────────────────────────
                $output .= '<div class="nav-dropdown"'
                         . ' x-show="open"'
                         . ' x-transition:enter="nav-dropdown--enter"'
                         . ' x-transition:enter-start="nav-dropdown--enter-start"'
                         . ' x-transition:enter-end="nav-dropdown--enter-end"'
                         . ' x-transition:leave="nav-dropdown--leave"'
                         . ' x-transition:leave-start="nav-dropdown--leave-end"'
                         . ' x-transition:leave-end="nav-dropdown--leave-start"'
                         . ' @click.outside="open = false"'
                         . ' @keydown.escape.window="open = false"'
                         . ' role="region">';
                $output .= '<ul class="nav-dropdown__list" role="list">';
            }

        } elseif ( 1 === $depth && $this->in_mega ) {
            // ── Mega column: start link list ─────────────────────────────────
            $this->mega_col_has_children = true;
            $output .= '<ul class="mega-menu__col-links" role="list">';

        } else {
            // ── Nested sub-list inside a regular dropdown ────────────────────
            $output .= '<ul class="nav-dropdown__sub-list">';
        }
    }


    // ── end_lvl ───────────────────────────────────────────────────────────────

    public function end_lvl( &$output, $depth = 0, $args = null ): void {

        if ( 0 === $depth ) {

            if ( $this->in_mega ) {
                $output .= '</div>'; // .mega-menu__cols
                $output .= '</div>'; // .mega-menu__inner
                $output .= '</div>'; // .mega-menu
                $this->in_mega = false;
            } else {
                $output .= '</ul></div>'; // .nav-dropdown__list + .nav-dropdown
            }

        } elseif ( 1 === $depth && $this->in_mega ) {
            $output .= '</ul>';  // .mega-menu__col-links
            $output .= '</div>'; // .mega-menu__col  (column had children)

        } else {
            $output .= '</ul>';
        }
    }


    // ── start_el ──────────────────────────────────────────────────────────────

    public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ): void {

        $item         = $data_object;
        $has_children = in_array( 'menu-item-has-children', (array) $item->classes, true );
        $is_mega_item = in_array( 'mega-menu', (array) $item->classes, true );
        $is_current   = in_array( 'current-menu-item',     (array) $item->classes, true )
                     || in_array( 'current-menu-parent',   (array) $item->classes, true )
                     || in_array( 'current-menu-ancestor', (array) $item->classes, true );

        $title      = apply_filters( 'the_title', $item->title, $item->ID );
        $url        = $item->url;
        $target     = $item->target
            ? ' target="' . esc_attr( $item->target ) . '" rel="noopener noreferrer"'
            : '';
        $attr_title = $item->attr_title
            ? ' title="' . esc_attr( $item->attr_title ) . '"'
            : '';
        $aria_cur   = $is_current && 0 === $depth ? ' aria-current="page"' : '';


        /* ── Depth 0: top-level nav items ──────────────────────────────────── */

        if ( 0 === $depth ) {

            if ( $is_mega_item && $has_children ) {
                $this->in_mega = true;
            }

            // Build <li> classes
            $li_classes = [ 'nav-item' ];
            if ( $has_children )  $li_classes[] = 'nav-item--has-dropdown';
            if ( $is_current )    $li_classes[] = 'nav-item--current';
            if ( $is_mega_item )  $li_classes[] = 'nav-item--mega';

            // Preserve any custom classes set in WP menu editor
            $admin_classes = array_filter( (array) $item->classes, fn( $c ) =>
                ! in_array( $c, [
                    'menu-item', 'menu-item-has-children', 'current-menu-item',
                    'current-menu-parent', 'current-menu-ancestor', 'page_item',
                    'current_page_item', 'current_page_parent', 'current_page_ancestor',
                    'mega-menu',
                ], true )
                && ! str_starts_with( $c, 'menu-item-' )
            );
            $li_classes = array_merge( $li_classes, array_values( $admin_classes ) );

            $x_data   = $has_children ? ' x-data="{ open: false }"' : '';
            $x_hover  = $has_children
                ? ' @mouseenter="open = true" @mouseleave="open = false"'
                : '';
            $output .= '<li class="' . esc_attr( implode( ' ', $li_classes ) ) . '"' . $x_data . $x_hover . '>';

            if ( $has_children ) {
                $has_url = $url && '#' !== $url;
                if ( $has_url ) {
                    // Link + separate chevron toggle
                    $output .= '<div class="nav-item__inner">';
                    $output .= '<a href="' . esc_url( $url ) . '" class="nav-link"' . $target . $attr_title . $aria_cur . '>'
                             . esc_html( $title ) . '</a>';
                    $output .= '<button type="button" class="nav-item__dropdown-trigger"'
                             . ' @click="open = !open"'
                             . ' :aria-expanded="open.toString()"'
                             . ' aria-haspopup="true"'
                             . ' aria-label="' . esc_attr( sprintf( __( 'Open %s submenu', 'aries-victoria' ), $title ) ) . '">';
                    $output .= '<span class="nav-item__chevron" aria-hidden="true">'
                             . aries_get_icon( 'chevron-down', [ 'class' => 'icon icon--sm' ] )
                             . '</span>';
                    $output .= '</button>';
                    $output .= '</div>';
                } else {
                    // Button-only trigger (no real URL)
                    $output .= '<button type="button" class="nav-link nav-item__trigger"'
                             . ' @click="open = !open"'
                             . ' :aria-expanded="open.toString()"'
                             . ' aria-haspopup="true">';
                    $output .= esc_html( $title );
                    $output .= '<span class="nav-item__chevron" :class="{\'is-open\': open}" aria-hidden="true">'
                             . aries_get_icon( 'chevron-down', [ 'class' => 'icon icon--sm' ] )
                             . '</span>';
                    $output .= '</button>';
                }
            } else {
                // Plain link
                $output .= '<a href="' . esc_url( $url ) . '" class="nav-link"'
                         . $target . $attr_title . $aria_cur . '>'
                         . esc_html( $title )
                         . '</a>';
            }


        /* ── Depth 1 inside a mega menu: column heading ────────────────────── */

        } elseif ( 1 === $depth && $this->in_mega ) {

            $this->mega_col_has_children = false; // Reset — set to true in start_lvl
            $output .= '<div class="mega-menu__col">';

            if ( $url && '#' !== $url ) {
                $is_cur = in_array( 'current-menu-item', (array) $item->classes, true );
                $output .= '<a href="' . esc_url( $url ) . '" class="mega-menu__col-heading"'
                         . ( $is_cur ? ' aria-current="page"' : '' ) . '>'
                         . esc_html( $title ) . '</a>';
            } else {
                $output .= '<span class="mega-menu__col-heading">' . esc_html( $title ) . '</span>';
            }


        /* ── Depth 2 inside a mega menu: column link ───────────────────────── */

        } elseif ( 2 === $depth && $this->in_mega ) {

            $is_cur = in_array( 'current-menu-item', (array) $item->classes, true );
            $output .= '<li class="mega-menu__col-item' . ( $is_cur ? ' is-current' : '' ) . '">';
            $output .= '<a href="' . esc_url( $url ) . '" class="mega-menu__col-link"'
                     . ( $is_cur ? ' aria-current="page"' : '' ) . '>'
                     . esc_html( $title ) . '</a>';


        /* ── Depth 1 in a regular dropdown ─────────────────────────────────── */

        } elseif ( 1 === $depth ) {

            $output .= '<li class="nav-dropdown__item">';
            $output .= '<a href="' . esc_url( $url ) . '" class="nav-dropdown__link"'
                     . $target . $attr_title . '>'
                     . esc_html( $title ) . '</a>';


        /* ── Depth 2+ in a regular dropdown ────────────────────────────────── */

        } else {

            $output .= '<li class="nav-dropdown__sub-item">';
            $output .= '<a href="' . esc_url( $url ) . '" class="nav-dropdown__link nav-dropdown__link--sub"'
                     . $target . $attr_title . '>'
                     . esc_html( $title ) . '</a>';
        }
    }


    // ── end_el ────────────────────────────────────────────────────────────────

    public function end_el( &$output, $data_object, $depth = 0, $args = null ): void {

        if ( 0 === $depth ) {
            // Top-level <li> always closes here
            $output .= '</li>';

        } elseif ( 1 === $depth && $this->in_mega ) {
            // Column <div>:
            // — if it had grandchildren, it was already closed by end_lvl(depth=1)
            // — if it had no grandchildren, close it now
            if ( ! $this->mega_col_has_children ) {
                $output .= '</div>'; // .mega-menu__col (no children case)
            }

        } elseif ( 2 === $depth && $this->in_mega ) {
            $output .= '</li>'; // .mega-menu__col-item

        } else {
            $output .= '</li>';
        }
    }
}
