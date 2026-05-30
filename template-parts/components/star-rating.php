<?php
/**
 * Aries Victoria — Star Rating Component
 * ─────────────────────────────────────────
 * Two modes:
 *   display  — Read-only stars from a numeric rating (0–5).
 *   input    — Interactive star selector for review forms.
 *
 * Usage (display):
 *   aries_component( 'components/star-rating', [
 *     'rating' => 4.5,
 *     'count'  => 128,
 *   ] );
 *
 * Usage (input):
 *   aries_component( 'components/star-rating', [
 *     'mode' => 'input',
 *     'name' => 'rating',
 *   ] );
 *
 * @param string     $mode       'display' | 'input'. Default: 'display'.
 * @param float      $rating     Numeric rating 0–5. Display mode only.
 * @param int        $count      Number of reviews. Display mode only.
 * @param bool       $show_count Show review count next to stars. Default: true.
 * @param string     $name       Input name. Input mode only. Default: 'rating'.
 * @param int        $selected   Pre-selected value. Input mode only.
 * @param string     $size       'sm' | 'md' | 'lg'. Default: 'md'.
 * @param string     $class      Additional CSS classes.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;

$mode       = aries_arg( $args, 'mode',       'display' );
$rating     = (float) aries_arg( $args, 'rating',     0 );
$count      = (int)   aries_arg( $args, 'count',      0 );
$show_count = aries_arg( $args, 'show_count', true );
$name       = aries_arg( $args, 'name',       'rating' );
$selected   = (int)   aries_arg( $args, 'selected',   0 );
$size       = aries_arg( $args, 'size',       'md' );
$class      = aries_arg( $args, 'class',      '' );

$classes = array_filter( [
    'star-rating',
    "star-rating--{$size}",
    "star-rating--{$mode}",
    $class,
] );
$classes_str = implode( ' ', $classes );

// ── Display Mode ──────────────────────────────────────────────────────────────
if ( 'display' === $mode ) :
    $rating     = max( 0, min( 5, $rating ) );
    $full_stars = (int) floor( $rating );
    $half_star  = ( $rating - $full_stars ) >= 0.5;
    $empty_stars = 5 - $full_stars - ( $half_star ? 1 : 0 );

    $label = sprintf(
        /* translators: %s: rating value out of 5 */
        __( 'Rated %s out of 5', 'aries-victoria' ),
        number_format( $rating, 1 )
    );
?>
  <div
    class="<?php echo esc_attr( $classes_str ); ?>"
    role="img"
    aria-label="<?php echo esc_attr( $label ); ?>">

    <span class="star-rating__stars" aria-hidden="true">
      <?php for ( $i = 0; $i < $full_stars; $i++ ) : ?>
        <span class="star star--full">★</span>
      <?php endfor; ?>

      <?php if ( $half_star ) : ?>
        <span class="star star--half" aria-hidden="true">
          <span class="star__fill">★</span>
          <span class="star__empty">☆</span>
        </span>
      <?php endif; ?>

      <?php for ( $i = 0; $i < $empty_stars; $i++ ) : ?>
        <span class="star star--empty">☆</span>
      <?php endfor; ?>
    </span>

    <?php if ( $show_count && $count > 0 ) : ?>
      <span class="star-rating__count">
        <?php
        printf(
            /* translators: %d: number of reviews */
            _n( '(%d review)', '(%d reviews)', $count, 'aries-victoria' ),
            $count
        );
        ?>
      </span>
    <?php endif; ?>

  </div>

<?php
// ── Input Mode ────────────────────────────────────────────────────────────────
elseif ( 'input' === $mode ) :
    $input_id = 'star-rating-' . uniqid();
?>
  <fieldset
    class="<?php echo esc_attr( $classes_str ); ?>"
    data-star-input>

    <legend class="sr-only">
      <?php esc_html_e( 'Your rating', 'aries-victoria' ); ?>
    </legend>

    <?php for ( $star = 5; $star >= 1; $star-- ) : ?>
      <?php $star_id = "{$input_id}-{$star}"; ?>
      <input
        type="radio"
        id="<?php echo esc_attr( $star_id ); ?>"
        name="<?php echo esc_attr( $name ); ?>"
        value="<?php echo esc_attr( $star ); ?>"
        class="star-rating__input sr-only"
        <?php checked( $selected, $star ); ?>
        aria-label="<?php
          printf(
            /* translators: %d: star count */
            esc_attr( _n( '%d star', '%d stars', $star, 'aries-victoria' ) ),
            $star
          );
        ?>"
      >
      <label
        for="<?php echo esc_attr( $star_id ); ?>"
        class="star-rating__star-label"
        title="<?php
          printf(
            /* translators: %d: star count */
            esc_attr( _n( '%d star', '%d stars', $star, 'aries-victoria' ) ),
            $star
          );
        ?>">
        <span class="star star--input">★</span>
      </label>
    <?php endfor; ?>

  </fieldset>

<?php endif; ?>
