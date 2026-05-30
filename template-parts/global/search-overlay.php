<?php
/**
 * Aries Victoria — Search Overlay
 * ──────────────────────────────────
 * Full-screen search panel with live results via WP AJAX.
 * Driven by Alpine.js $store.search.
 * Focus trapped while open; Escape closes.
 *
 * @package AriasVictoria
 */

defined( 'ABSPATH' ) || exit;
?>

<!-- Backdrop -->
<div
  class="search-overlay-backdrop"
  x-show="$store.search.open"
  x-transition:enter="search-overlay-backdrop--enter"
  x-transition:enter-start="search-overlay-backdrop--enter-start"
  x-transition:enter-end="search-overlay-backdrop--enter-end"
  x-transition:leave="search-overlay-backdrop--leave"
  x-transition:leave-start="search-overlay-backdrop--leave-end"
  x-transition:leave-end="search-overlay-backdrop--leave-start"
  @click="$store.search.close()"
  aria-hidden="true"
  x-cloak>
</div>

<!-- Panel -->
<div
  id="search-overlay"
  class="search-overlay"
  role="dialog"
  aria-modal="true"
  aria-label="<?php esc_attr_e( 'Search', 'aries-victoria' ); ?>"
  x-show="$store.search.open"
  x-transition:enter="search-overlay--enter"
  x-transition:enter-start="search-overlay--enter-start"
  x-transition:enter-end="search-overlay--enter-end"
  x-transition:leave="search-overlay--leave"
  x-transition:leave-start="search-overlay--leave-end"
  x-transition:leave-end="search-overlay--leave-start"
  @keydown.escape.window="$store.search.close()"
  x-data="searchOverlay()"
  x-cloak>

  <!-- Inner (max-width container) -->
  <div class="search-overlay__inner av-container">

    <!-- Input row -->
    <div class="search-overlay__input-row">
      <label for="search-overlay-input" class="sr-only">
        <?php esc_html_e( 'Search products', 'aries-victoria' ); ?>
      </label>
      <div class="search-overlay__input-wrap">
        <span class="search-overlay__input-icon" aria-hidden="true">
          <?php aries_icon( 'search', [ 'class' => 'icon icon--md' ] ); ?>
        </span>
        <input
          id="search-overlay-input"
          type="search"
          class="search-overlay__input"
          placeholder="<?php esc_attr_e( 'Search products, collections…', 'aries-victoria' ); ?>"
          autocomplete="off"
          autocorrect="off"
          autocapitalize="off"
          spellcheck="false"
          aria-autocomplete="list"
          aria-controls="search-results-list"
          aria-activedescendant=""
          x-model.debounce.300ms="query"
          @input="onInput()"
          @keydown.arrow-down.prevent="navigateResults(1)"
          @keydown.arrow-up.prevent="navigateResults(-1)"
          @keydown.enter.prevent="submitSearch()"
          x-ref="input"
          x-effect="$store.search.open && $nextTick(() => $refs.input?.focus())">

        <!-- Clear button -->
        <button
          type="button"
          class="search-overlay__clear"
          aria-label="<?php esc_attr_e( 'Clear search', 'aries-victoria' ); ?>"
          x-show="query.length > 0"
          @click="clearSearch()">
          <?php aries_icon( 'x', [ 'class' => 'icon icon--sm' ] ); ?>
        </button>
      </div>

      <!-- Close -->
      <button
        type="button"
        class="search-overlay__close"
        aria-label="<?php esc_attr_e( 'Close search', 'aries-victoria' ); ?>"
        @click="$store.search.close()">
        <?php aries_icon( 'x', [ 'class' => 'icon icon--md' ] ); ?>
        <span class="search-overlay__close-hint" aria-hidden="true">ESC</span>
      </button>
    </div><!-- /.search-overlay__input-row -->

    <!-- Results area -->
    <div
      class="search-overlay__results"
      aria-live="polite"
      aria-atomic="false">

      <!-- Loading state -->
      <div class="search-overlay__loading" x-show="isLoading" aria-hidden="true">
        <?php aries_component( 'components/spinner', [ 'size' => 'sm' ] ); ?>
        <span class="sr-only"><?php esc_html_e( 'Searching…', 'aries-victoria' ); ?></span>
      </div>

      <!-- No results -->
      <div
        class="search-overlay__no-results"
        x-show="!isLoading && query.length >= 2 && results.length === 0 && hasSearched"
        aria-live="polite">
        <p class="search-overlay__no-results-text">
          <?php esc_html_e( 'No results for', 'aries-victoria' ); ?>
          <strong x-text="`&quot;` + query + `&quot;`"></strong>
        </p>
        <a
          :href="'<?php echo esc_url( home_url( '/?s=' ) ); ?>' + encodeURIComponent(query) + '&post_type=product'"
          class="search-overlay__all-link">
          <?php esc_html_e( 'Search the full store', 'aries-victoria' ); ?>
          <?php aries_icon( 'arrow-right', [ 'class' => 'icon icon--sm' ] ); ?>
        </a>
      </div>

      <!-- Results list -->
      <ul
        id="search-results-list"
        class="search-overlay__list"
        role="listbox"
        aria-label="<?php esc_attr_e( 'Search results', 'aries-victoria' ); ?>"
        x-show="!isLoading && results.length > 0">

        <template x-for="(result, index) in results" :key="result.id">
          <li
            :id="'search-result-' + result.id"
            class="search-result"
            :class="{ 'is-focused': focusedIndex === index }"
            role="option"
            :aria-selected="focusedIndex === index">
            <a
              :href="result.url"
              class="search-result__link"
              @click="$store.search.close()"
              @mouseenter="focusedIndex = index">
              <div class="search-result__image-wrap">
                <img
                  :src="result.thumbnail"
                  :alt="result.name"
                  class="search-result__image"
                  width="56"
                  height="56"
                  loading="lazy"
                  x-show="result.thumbnail">
                <div class="search-result__image-placeholder" x-show="!result.thumbnail" aria-hidden="true">
                  <?php aries_icon( 'image', [ 'class' => 'icon icon--sm' ] ); ?>
                </div>
              </div>
              <div class="search-result__details">
                <span class="search-result__name" x-html="result.name_highlighted || result.name"></span>
                <span class="search-result__category" x-text="result.category" x-show="result.category"></span>
                <span class="search-result__price" x-html="result.price_html"></span>
              </div>
              <template x-if="result.badge">
                <span class="search-result__badge" x-text="result.badge"></span>
              </template>
            </a>
          </li>
        </template>

      </ul><!-- /.search-overlay__list -->

      <!-- View all results link -->
      <div
        class="search-overlay__view-all"
        x-show="!isLoading && results.length > 0">
        <a
          :href="'<?php echo esc_url( home_url( '/?s=' ) ); ?>' + encodeURIComponent(query) + '&post_type=product'"
          class="search-overlay__all-link">
          <?php esc_html_e( 'View all results for', 'aries-victoria' ); ?>
          <strong x-text="query"></strong>
          <?php aries_icon( 'arrow-right', [ 'class' => 'icon icon--sm' ] ); ?>
        </a>
      </div>

    </div><!-- /.search-overlay__results -->

    <!-- Popular searches (shown when input is empty) -->
    <?php
    $popular = apply_filters( 'aries_search_popular_terms', [] );
    if ( ! empty( $popular ) ) : ?>
      <div class="search-overlay__popular" x-show="query.length === 0">
        <p class="search-overlay__popular-label"><?php esc_html_e( 'Popular', 'aries-victoria' ); ?></p>
        <ul class="search-overlay__popular-list" role="list">
          <?php foreach ( $popular as $term ) : ?>
            <li>
              <a
                href="<?php echo esc_url( add_query_arg( [ 's' => $term, 'post_type' => 'product' ], home_url( '/' ) ) ); ?>"
                class="search-overlay__popular-term"
                @click="$store.search.close()">
                <?php aries_icon( 'trending-up', [ 'class' => 'icon icon--xs' ] ); ?>
                <?php echo esc_html( $term ); ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

  </div><!-- /.search-overlay__inner -->

</div><!-- /#search-overlay -->

<script>
function searchOverlay() {
  return {
    query:        '',
    results:      [],
    isLoading:    false,
    hasSearched:  false,
    focusedIndex: -1,
    _controller:  null,

    onInput() {
      this.focusedIndex = -1;
      if ( this.query.length < 2 ) {
        this.results     = [];
        this.hasSearched = false;
        return;
      }
      this.search( this.query );
    },

    async search( q ) {
      if ( this._controller ) this._controller.abort();
      this._controller = new AbortController();

      this.isLoading = true;
      try {
        const url    = new URL( window.AriesVictoria?.ajax_url || '/wp-admin/admin-ajax.php', location.origin );
        const body   = new URLSearchParams( {
          action:   'av_live_search',
          query:    q,
          nonce:    window.AriesVictoria?.nonce || '',
        } );
        const resp = await fetch( url.href, {
          method:  'POST',
          body,
          signal:  this._controller.signal,
        } );
        const data = await resp.json();
        this.results     = data.results || [];
        this.hasSearched = true;
      } catch ( err ) {
        if ( err.name !== 'AbortError' ) {
          console.error( '[Search]', err );
          this.results     = [];
          this.hasSearched = true;
        }
      } finally {
        this.isLoading = false;
      }
    },

    navigateResults( dir ) {
      if ( this.results.length === 0 ) return;
      const max = this.results.length - 1;
      this.focusedIndex = Math.max( -1, Math.min( max, this.focusedIndex + dir ) );
      if ( this.focusedIndex >= 0 ) {
        document.getElementById( 'search-result-' + this.results[ this.focusedIndex ]?.id )
          ?.scrollIntoView( { block: 'nearest' } );
      }
    },

    submitSearch() {
      if ( this.focusedIndex >= 0 && this.results[ this.focusedIndex ] ) {
        location.href = this.results[ this.focusedIndex ].url;
      } else if ( this.query.trim().length > 0 ) {
        location.href = <?php echo json_encode( home_url( '/' ) ); ?>
          + '?s=' + encodeURIComponent( this.query )
          + '&post_type=product';
      }
    },

    clearSearch() {
      this.query        = '';
      this.results      = [];
      this.hasSearched  = false;
      this.focusedIndex = -1;
      this.$nextTick( () => this.$refs.input?.focus() );
    },
  };
}
</script>
