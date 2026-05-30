<?php
/**
 * Aries Victoria — Single Product Page Template
 * ────────────────────────────────────────────────
 * Wraps the WooCommerce single product loop in the Aries Victoria
 * page shell (header + footer), delegating layout to content-single-product.php.
 *
 * @package AriasVictoria
 * @see     WC template: templates/single-product.php
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="main-content" class="site-main" role="main">
    <?php
    while ( have_posts() ) :
        the_post();
        wc_get_template_part( 'content', 'single-product' );
    endwhile;
    ?>
</main>

<?php
get_footer();
