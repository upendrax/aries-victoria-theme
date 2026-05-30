<?php
/**
 * Aries Victoria — 404 Not Found Template
 * ──────────────────────────────────────────
 * @package AriasVictoria
 */

get_header();
?>

<main id="main-content" class="site-main" role="main">
    <div class="container">

        <div class="error-404">

            <!-- Decorative number -->
            <div class="error-404__number" aria-hidden="true">404</div>

            <!-- Icon -->
            <div class="error-404__icon" aria-hidden="true">
                <?php aries_icon( 'search', [ 'class' => 'icon icon--xl' ] ); ?>
            </div>

            <!-- Copy -->
            <h1 class="error-404__title">
                <?php esc_html_e( 'Page not found', 'aries-victoria' ); ?>
            </h1>
            <p class="error-404__message">
                <?php esc_html_e( "The page you're looking for doesn't exist or has been moved. Try searching for what you need.", 'aries-victoria' ); ?>
            </p>

            <!-- Inline search form -->
            <div class="error-404__search">
                <form role="search" method="get" class="error-404__search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <label for="error-search-input" class="sr-only">
                        <?php esc_html_e( 'Search', 'aries-victoria' ); ?>
                    </label>
                    <div class="error-404__search-wrap">
                        <?php aries_icon( 'search', [ 'class' => 'icon icon--sm error-404__search-icon', 'aria-hidden' => 'true' ] ); ?>
                        <input
                            type="search"
                            id="error-search-input"
                            class="error-404__search-input"
                            name="s"
                            placeholder="<?php esc_attr_e( 'Search products, pages…', 'aries-victoria' ); ?>"
                            value="<?php echo esc_attr( get_search_query() ); ?>"
                            autocomplete="off"
                        />
                        <button type="submit" class="btn btn--primary btn--sm error-404__search-btn">
                            <?php esc_html_e( 'Search', 'aries-victoria' ); ?>
                        </button>
                    </div>
                </form>
            </div>

            <!-- CTAs -->
            <div class="error-404__actions">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--outline">
                    <?php aries_icon( 'arrow-right', [ 'class' => 'icon icon--sm error-404__btn-icon', 'aria-hidden' => 'true' ] ); ?>
                    <?php esc_html_e( 'Back to Home', 'aries-victoria' ); ?>
                </a>
                <?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
                    <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn--primary">
                        <?php esc_html_e( 'Shop All', 'aries-victoria' ); ?>
                    </a>
                <?php endif; ?>
            </div>

        </div><!-- /.error-404 -->

    </div><!-- /.container -->
</main>

<?php get_footer(); ?>
