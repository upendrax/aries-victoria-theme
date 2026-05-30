<?php
/**
 * Aries Victoria — Search Results Template
 * ──────────────────────────────────────────
 * Splits results into two groups:
 *   1. Products  — rendered as a product grid using the product-card component
 *   2. Other     — rendered as a list using the search-result-item component
 *
 * @package AriasVictoria
 */

get_header();

$search_query = get_search_query();

// ── Separate products from other content ──────────────────────────────────────
$product_posts = [];
$other_posts   = [];

if ( have_posts() ) {
    while ( have_posts() ) {
        the_post();
        if ( 'product' === get_post_type() ) {
            $product_posts[] = get_the_ID();
        } else {
            $other_posts[] = get_the_ID();
        }
    }
}

$total_results = $wp_query->found_posts;
?>

<main id="main-content" class="site-main" role="main">
    <div class="container">

        <!-- ── Page Header ─────────────────────────────────────────────────── -->
        <header class="search-header">
            <?php if ( $search_query ) : ?>
                <h1 class="search-header__title">
                    <?php if ( $total_results > 0 ) :
                        printf(
                            /* translators: 1: result count, 2: search query */
                            esc_html( _n( '%1$s result for "%2$s"', '%1$s results for "%2$s"', $total_results, 'aries-victoria' ) ),
                            '<span class="search-header__count">' . number_format_i18n( $total_results ) . '</span>',
                            '<span class="search-header__query">' . esc_html( $search_query ) . '</span>'
                        );
                    else :
                        printf(
                            /* translators: %s: search query */
                            esc_html__( 'No results for "%s"', 'aries-victoria' ),
                            '<span class="search-header__query">' . esc_html( $search_query ) . '</span>'
                        );
                    endif; ?>
                </h1>
            <?php else : ?>
                <h1 class="search-header__title">
                    <?php esc_html_e( 'Search', 'aries-victoria' ); ?>
                </h1>
            <?php endif; ?>

            <!-- Inline search refinement form -->
            <form role="search" method="get" class="search-header__form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <label for="search-refine-input" class="sr-only">
                    <?php esc_html_e( 'Refine search', 'aries-victoria' ); ?>
                </label>
                <div class="search-header__form-wrap">
                    <?php aries_icon( 'search', [ 'class' => 'icon icon--sm search-header__form-icon', 'aria-hidden' => 'true' ] ); ?>
                    <input
                        type="search"
                        id="search-refine-input"
                        name="s"
                        value="<?php echo esc_attr( $search_query ); ?>"
                        class="search-header__input"
                        placeholder="<?php esc_attr_e( 'Search again…', 'aries-victoria' ); ?>"
                        autocomplete="off"
                    />
                    <button type="submit" class="btn btn--primary btn--sm">
                        <?php esc_html_e( 'Search', 'aries-victoria' ); ?>
                    </button>
                </div>
            </form>
        </header><!-- /.search-header -->


        <?php if ( $total_results > 0 ) : ?>

            <!-- ── Product Results ─────────────────────────────────────────── -->
            <?php if ( ! empty( $product_posts ) && function_exists( 'wc_get_product' ) ) : ?>

                <section class="search-section" aria-labelledby="search-products-heading">

                    <h2 class="search-section__heading" id="search-products-heading">
                        <?php esc_html_e( 'Products', 'aries-victoria' ); ?>
                        <span class="search-section__count"><?php echo count( $product_posts ); ?></span>
                    </h2>

                    <ul class="products product-grid search-product-grid" data-search-products>
                        <?php foreach ( $product_posts as $product_id ) :
                            $product = wc_get_product( $product_id );
                            if ( ! $product || ! $product->is_visible() ) continue;
                        ?>
                            <?php
                            // Set up global post object so product-card can call the_post() hooks
                            $post_object = get_post( $product_id );
                            setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
                            aries_component( 'components/product-card', [
                                'product'       => $product,
                                'show_swatches' => true,
                                'image_ratio'   => 'portrait',
                                'context'       => 'search',
                            ] );
                            ?>
                        <?php endforeach; wp_reset_postdata(); ?>
                    </ul>

                </section>

            <?php endif; ?>


            <!-- ── Other Results (posts, pages, etc.) ─────────────────────── -->
            <?php if ( ! empty( $other_posts ) ) : ?>

                <section class="search-section" aria-labelledby="search-content-heading">

                    <?php if ( ! empty( $product_posts ) ) : // only show heading if we also had products ?>
                        <h2 class="search-section__heading" id="search-content-heading">
                            <?php esc_html_e( 'Pages &amp; Posts', 'aries-victoria' ); ?>
                            <span class="search-section__count"><?php echo count( $other_posts ); ?></span>
                        </h2>
                    <?php endif; ?>

                    <div class="search-results-list">
                        <?php foreach ( $other_posts as $post_id ) :
                            $post_object = get_post( $post_id );
                            setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
                        ?>
                            <?php aries_component( 'components/search-result-item', [ 'post_id' => $post_id ] ); ?>
                        <?php endforeach; wp_reset_postdata(); ?>
                    </div>

                </section>

            <?php endif; ?>

            <!-- ── Pagination ──────────────────────────────────────────────── -->
            <?php if ( $wp_query->max_num_pages > 1 ) : ?>
                <nav class="search-pagination" aria-label="<?php esc_attr_e( 'Search results pages', 'aries-victoria' ); ?>">
                    <?php
                    the_posts_pagination( [
                        'mid_size'           => 2,
                        'prev_text'          => aries_get_icon( 'chevron-left', [ 'class' => 'icon icon--sm' ] ) . '<span class="sr-only">' . esc_html__( 'Previous', 'aries-victoria' ) . '</span>',
                        'next_text'          => '<span class="sr-only">' . esc_html__( 'Next', 'aries-victoria' ) . '</span>' . aries_get_icon( 'chevron-right', [ 'class' => 'icon icon--sm' ] ),
                        'screen_reader_text' => ' ',
                        'aria_label'         => ' ',
                        'class'              => 'pagination',
                    ] );
                    ?>
                </nav>
            <?php endif; ?>


        <?php else : ?>

            <!-- ── Empty State ─────────────────────────────────────────────── -->
            <div class="search-empty">
                <?php aries_global( 'empty-state', [
                    'icon'      => 'search',
                    'title'     => sprintf(
                        /* translators: %s: search query */
                        __( 'No results for "%s"', 'aries-victoria' ),
                        $search_query
                    ),
                    'message'   => __( 'Try checking your spelling, using more general terms, or browsing our collections.', 'aries-victoria' ),
                    'cta_label' => __( 'Browse All Products', 'aries-victoria' ),
                    'cta_url'   => function_exists( 'wc_get_page_permalink' )
                        ? wc_get_page_permalink( 'shop' )
                        : home_url( '/' ),
                    'context'   => 'page',
                ] ); ?>
            </div>

        <?php endif; ?>

    </div><!-- /.container -->
</main>

<?php get_footer(); ?>
